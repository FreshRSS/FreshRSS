<?php
declare(strict_types=1);

/**
 * The Minz_Session class handles user’s session
 */
class Minz_Session {

	private static bool $volatile = false;

	/**
	 * For mutual exclusion.
	 */
	private static bool $locked = false;

	public static function lock(): bool {
		if (!self::$volatile && !self::$locked) {
			self::$locked = session_start();
		}
		return self::$locked;
	}

	public static function unlock(): bool {
		if (!self::$volatile) {
			session_write_close();
			self::$locked = false;
		}
		return self::$locked;
	}

	/**
	 * Initialize and start the session, with a name
	 * The session name is used as the name for cookies and URLs (i.e. PHPSESSID).
	 * It should contain only alphanumeric characters; it should be short and descriptive
	 * If the volatile parameter is true, then no cookie and not session storage are used.
	 * Volatile is especially useful for API calls without cookie / Web session.
	 */
	public static function init(string $name, bool $volatile = false): void {
		self::$volatile = $volatile;
		if (self::$volatile) {
			$_SESSION = [];
			return;
		}

		$params = session_get_cookie_params();
		// Sanitize lifetime of session cookies from PHP ini `session.cookie_lifetime` (default 0)
		$params['lifetime'] = ($params['lifetime'] <= 0 || $params['lifetime'] > 86400) ? 0 : $params['lifetime'];
		$params['path'] = '';	// Current directory
		$params['domain'] = '';	// Current domain
		$params['secure'] = Minz_Request::isHttps();
		$params['httponly'] = true;
		$params['samesite'] = 'Lax';
		session_set_cookie_params($params);

		session_name($name);

		// A browser session from before FreshRSS 1.29.0
		$hasDuplicatedCookie = self::hasDuplicatedSessionCookie($name);

		// Reject an uninitialized (e.g. attacker-supplied) session ID
		ini_set('session.use_strict_mode', '1');

		// When using cookies (default value), session_start() sends HTTP headers
		session_start();
		session_write_close();
		// Use cookie only the first time the session is started to avoid resending HTTP headers
		ini_set('session.use_cookies', '0');

		if ($hasDuplicatedCookie) {
			// Must be done after session_start(), which replaces the pending Set-Cookie header
			self::deleteLegacyCookie($name);
		}
	}

	/**
	 * Allows you to retrieve a session variable
	 * @param string $p the parameter to retrieve
	 * @param mixed|false $default the default value if the parameter doesn’t exist
	 * @return mixed|false the value of the session variable, false if doesn’t exist
	 */
	#[Deprecated('Use typed versions instead')]
	public static function param(string $p, $default = false): mixed {
		return $_SESSION[$p] ?? $default;
	}

	/** @return array<string|int,string|array<string,mixed>> */
	public static function paramArray(string $key): array {
		if (empty($_SESSION[$key]) || !is_array($_SESSION[$key])) {
			return [];
		}
		$result = [];
		foreach ($_SESSION[$key] as $k => $v) {
			if (is_string($v) || (is_array($v) && is_array_keys_string($v))) {
				$result[$k] = $v;
			}
		}
		return $result;
	}

	public static function paramTernary(string $key): ?bool {
		if (isset($_SESSION[$key])) {
			$p = $_SESSION[$key];
			$tp = is_string($p) ? trim($p) : true;
			if ($tp === '' || $tp === 'null') {
				return null;
			} elseif ($p == false || $tp == '0' || $tp === 'false' || $tp === 'no') {
				return false;
			}
			return true;
		}
		return null;
	}

	public static function paramBoolean(string $key): bool {
		if (null === $value = self::paramTernary($key)) {
			return false;
		}
		return $value;
	}

	public static function paramInt(string $key): int {
		return empty($_SESSION[$key]) || !is_numeric($_SESSION[$key]) ? 0 : (int)$_SESSION[$key];
	}

	public static function paramString(string $key): string {
		if (isset($_SESSION[$key])) {
			$s = $_SESSION[$key];
			if (is_string($s)) {
				return $s;
			}
			if (is_int($s) || is_bool($s)) {
				return (string)$s;
			}
		}
		return '';
	}

	/**
	 * Allows you to create or update a session variable
	 * @param string $parameter the parameter to create or modify
	 * @param mixed|false $value the value to assign, false to delete
	 */
	public static function _param(string $parameter, $value = false): void {
		if (!self::$volatile && !self::$locked) {
			session_start();
		}
		if ($value === false) {
			unset($_SESSION[$parameter]);
		} else {
			$_SESSION[$parameter] = $value;
		}
		if (!self::$volatile && !self::$locked) {
			session_write_close();
		}
	}

	/**
	 * @param array<string,string|bool|int|array<string>> $keyValues
	 */
	public static function _params(array $keyValues): void {
		if (!self::$volatile && !self::$locked) {
			session_start();
		}
		foreach ($keyValues as $key => $value) {
			if ($value === false) {
				unset($_SESSION[$key]);
			} else {
				$_SESSION[$key] = $value;
			}
		}
		if (!self::$volatile && !self::$locked) {
			session_write_close();
		}
	}

	/**
	 * Allows to delete a session
	 * @param bool $force if false, does not clear the language parameter
	 */
	public static function unset_session(bool $force = false): void {
		$language = self::paramString('language');

		if (!self::$volatile) {
			session_destroy();
		}
		$_SESSION = [];

		if (!$force) {
			self::_param('language', $language);
			Minz_Translate::reset($language);
		}
	}

	/**
	 * Kept only to delete legacy cookies from before 1.29.0
	 */
	protected static function getLegacyCookieDir(): string {
		// Get the script_name (e.g. /p/i/index.php) and keep only the path.
		$cookie_dir = '';
		if (!empty($_SERVER['HTTP_X_FORWARDED_PREFIX']) && is_string($_SERVER['HTTP_X_FORWARDED_PREFIX'])) {
			$cookie_dir .= rtrim($_SERVER['HTTP_X_FORWARDED_PREFIX'], '/ ');
		}
		$cookie_dir .= empty($_SERVER['REQUEST_URI']) || !is_string($_SERVER['REQUEST_URI']) ? '/' : $_SERVER['REQUEST_URI'];
		if (substr($cookie_dir, -1) !== '/') {
			$cookie_dir = dirname($cookie_dir) . '/';
		}
		return $cookie_dir;
	}

	/**
	 * Delete legacy cookie (before 1.29.0) if it exists
	 * @return bool true if the cookie has been expired
	 */
	public static function deleteLegacyCookie(string $name): bool {
		if (isset($_COOKIE[$name])) {
			$legacyDir = self::getLegacyCookieDir();
			if ($legacyDir !== '' && $legacyDir !== '/') {
				setcookie($name, '', ['expires' => 1, 'path' => $legacyDir]);
				return true;
			}
		}
		return false;
	}

	/**
	 * Whether the request carries the session cookie twice, which happens when a browser profile
	 * has the legacy cookie next to the current one with two different paths.
	 */
	protected static function hasDuplicatedSessionCookie(string $name): bool {
		$header = $_SERVER['HTTP_COOKIE'] ?? null;
		return is_string($header) && substr_count($header, $name . '=') > 1;
	}

	/**
	 * Regenerate a session id.
	 *
	 * @param bool $delete_old_session `true` to delete the old session file; set to `false` if it is known
	 * not to contain authenticated data, to avoid breaking concurrent in-flight requests
	 * @throws RuntimeException if the session could not be regenerated (e.g. unwritable session storage)
	 */
	public static function regenerateID(string $name, bool $delete_old_session = true): void {
		if (self::$volatile) {
			return;
		}
		if (self::$locked) {
			throw new RuntimeException('Session is locked!');
		}
		// Ensure that regenerating the session won't send multiple cookies so we can send one ourselves instead
		ini_set('session.use_cookies', '0');
		if (session_name($name) === false || !@session_start()) {
			throw new RuntimeException("Session {$name} could not be started!");
		}
		if (!session_regenerate_id(delete_old_session: $delete_old_session)) {
			throw new RuntimeException('Session could not be regenerated!');
		}
		session_write_close();
		$newId = session_id();
		if ($newId === false) {
			throw new RuntimeException('Session ID could not be retrieved!');
		}
		$params = session_get_cookie_params();
		$params['expires'] = $params['lifetime'] > 0 ? time() + $params['lifetime'] : 0;
		unset($params['lifetime']);

		// session_start() may already have queued a cookie when there was no session
		// cookie in the request (e.g. during remember-me auto-login).
		$setCookieHeaders = [];
		foreach (headers_list() as $header) {
			if (stripos($header, 'Set-Cookie:') === 0) {
				$setCookieHeaders[] = $header;
			}
		}
		if ($setCookieHeaders !== []) {
			header_remove('Set-Cookie');
			$prefixLength = strlen('Set-Cookie:');
			foreach ($setCookieHeaders as $header) {
				$cookie = ltrim(substr($header, $prefixLength));
				if (!str_starts_with($cookie, $name . '=')) {
					header($header, replace: false);
				}
			}
		}
		if (!setcookie($name, $newId, $params)) {
			throw new RuntimeException('Failed to set session cookie!');
		}
		if (self::hasDuplicatedSessionCookie($name)) {
			self::deleteLegacyCookie($name);
		}
	}

	/**
	 * Continue in the current session a session that the browser has under another cookie name (e.g. a former name),
	 * if that session exists and `$accept` agrees with its data, and then expire the cookie of the other name.
	 * The other session is only read: it may belong to another application sharing the session storage,
	 * and concurrent requests may still use it until it expires.
	 * To be called just after `init()`; does nothing if the browser already has a cookie with the current name.
	 * @param callable(array<mixed>):bool $accept
	 * @return bool true if the data of the other session has been copied into the current session (which keeps its own ID)
	 */
	public static function importSession(string $otherName, callable $accept): bool {
		$name = session_name();
		$id = session_id();
		$otherId = $_COOKIE[$otherName] ?? null;
		if (self::$volatile || self::$locked || $name === false || $name === $otherName || isset($_COOKIE[$name]) ||
			$id === false || $id === '' || !is_string($otherId) || !preg_match('/^[0-9a-zA-Z,-]{22,256}$/', $otherId)) {
			return false;
		}

		$data = $_SESSION;
		// Read the other session without writing it. With `session.use_strict_mode`, an unknown ID gives another (empty) session.
		session_id($otherId);
		$otherData = @session_start(['read_and_close' => true]) && session_id() === $otherId ? $_SESSION : [];
		session_id($id);
		$_SESSION = $data;
		if ($otherData === [] || !$accept($otherData)) {
			return false;
		}

		self::lock();
		$_SESSION = array_merge($_SESSION, $otherData);
		self::unlock();
		if (self::hasDuplicatedSessionCookie($otherName)) {
			self::deleteLegacyCookie($otherName);
		}
		self::deleteCookie($otherName);
		return true;
	}

	/**
	 * Move the current session to another cookie name, with a new session ID, and expire the cookie of the former name.
	 * @throws RuntimeException if the session could not be regenerated
	 */
	public static function rename(string $name): void {
		$formerName = session_name();
		if (self::$volatile || $formerName === $name) {
			return;
		}
		self::regenerateID($name);
		if ($formerName !== false) {
			self::deleteCookie($formerName);
		}
	}

	/**
	 * Expire a cookie that has been set with the same parameters as the session cookie
	 */
	public static function deleteCookie(string $name): void {
		$params = session_get_cookie_params();
		$params['expires'] = 1;
		unset($params['lifetime']);
		setcookie($name, '', $params);
	}

	public static function deleteLongTermCookie(string $name): void {
		self::deleteCookie($name);
	}

	public static function setLongTermCookie(string $name, string $value, int $expire): void {
		$params = session_get_cookie_params();
		$params['expires'] = $expire;
		unset($params['lifetime']);
		setcookie($name, $value, $params);
	}

	public static function getLongTermCookie(string $name): string {
		return is_string($_COOKIE[$name] ?? null) ? $_COOKIE[$name] : '';
	}
}
