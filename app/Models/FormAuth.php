<?php
declare(strict_types=1);

class FreshRSS_FormAuth {
	public const MIN_PASSWORD_LENGTH = 7; // Only to be enforced when setting new passwords.
	public const MAX_PASSWORD_LENGTH = 72; // Bcrypt limits password lengths to 72 bytes.
	/** Name of the long-term login cookie before it was specific to each instance (FreshRSS < 1.31.1) */
	private const LEGACY_COOKIE_NAME = 'FreshRSS_login';

	/**
	 * @param array{enforceMinLength?: bool} $options
	 */
	public static function passwordRequirementsMet(#[\SensitiveParameter] string $passwordPlain, array $options = []): bool {
		$enforceMinLength = ($options['enforceMinLength'] ?? true) === true;
		if (strlen($passwordPlain) > self::MAX_PASSWORD_LENGTH) {
			return false;
		}
		if ($enforceMinLength && strlen($passwordPlain) < self::MIN_PASSWORD_LENGTH) {
			return false;
		}
		if (trim($passwordPlain) === '') {
			return false;
		}
		return true;
	}

	public static function checkCredentials(string $username, #[\SensitiveParameter] string $hash, #[\SensitiveParameter] string $passwordPlain): bool {
		if (!FreshRSS_user_Controller::checkUsername($username) || !ctype_graph($hash)) {
			Minz_Log::debug("Invalid credential parameters: user={$username}");
			return false;
		}

		// Expecting bcrypt format, see: https://en.wikipedia.org/wiki/Bcrypt#Description
		// FreshRSS has not historically used any other algorithm for password hash generation,
		// so no upgrades are required.
		if (!preg_match('/^\$2[aby]\$(0[4-9]|10)\$[.\/0-9A-Za-z]{53}$/', $hash)) {
			Minz_Log::debug("Invalid hash format: user={$username}");
			return false;
		}

		$byteLen = strlen($passwordPlain);
		$utf8Prefix = mb_check_encoding($passwordPlain, 'UTF-8')
			? mb_strcut($passwordPlain, 0, self::MAX_PASSWORD_LENGTH, 'UTF-8')
			: '';

		$cutOffUtf8Character = $byteLen > self::MAX_PASSWORD_LENGTH &&
			strlen($utf8Prefix) < self::MAX_PASSWORD_LENGTH &&
			mb_strlen($passwordPlain, 'UTF-8') === mb_strlen($utf8Prefix, 'UTF-8') + 1;

		// Only reject logging in with a password longer than 72 bytes if the limit does not
		// cut off a valid UTF-8 character, since this may be an existing bcrypt password.
		if (!$cutOffUtf8Character && $byteLen > self::MAX_PASSWORD_LENGTH) {
			Minz_Log::warning("Exceeded maximum allowed password length during authentication: user={$username}");
			return false;
		}

		// https://www.php.net/manual/function.password-verify.php
		if (password_verify($passwordPlain, $hash)) {
			if (trim($passwordPlain) === '') {
				Minz_Log::warning("Refusing authentication with empty zero-length password: user={$username}");
				return false;
			}
			return true;
		}

		return false;
	}

	/**
	 * The value given by an extension (`Minz_HookType::AutofillField`) for a field of a form, not escaped, or an empty string
	 */
	public static function getAutofilledField(string $field): string {
		$value = Minz_ExtensionManager::callHook(Minz_HookType::AutofillField, $field);
		return is_string($value) || is_bool($value) ? (string)$value : '';
	}

	/**
	 * @return array{username: string, password: string}
	 */
	public static function getAutofilledFields(bool $raw = false): array {
		$fields = [
			'username' => self::getAutofilledField('username'),
			'password' => self::getAutofilledField('password'),
		];

		if (!$raw) {
			foreach ($fields as $k => $v) {
				$fields[$k] = htmlspecialchars($v, ENT_COMPAT, 'UTF-8');
			}
		}

		return $fields;
	}

	public static function cookieName(): string {
		return FreshRSS_Auth::cookieName(self::LEGACY_COOKIE_NAME);
	}

	/**
	 * Token of a long-term login cookie of the name from before FreshRSS 1.31.1, which other instances on the same host had too,
	 * only if it is a token of this instance.
	 */
	private static function getLegacyToken(): string {
		if (self::cookieName() === self::LEGACY_COOKIE_NAME) {
			return '';
		}
		$token = Minz_Session::getLongTermCookie(self::LEGACY_COOKIE_NAME);
		return ctype_alnum($token) && is_file(DATA_PATH . '/tokens/' . $token . '.txt') ? $token : '';
	}

	/** @return list<string> */
	public static function getCredentialsFromCookie(): array {
		$token = Minz_Session::getLongTermCookie(self::cookieName());
		if ($token === '') {
			$token = self::getLegacyToken();
			if ($token !== '') {
				// Continued with the cookie name of this instance (see `renewCookie()`)
				Minz_Session::deleteLongTermCookie(self::LEGACY_COOKIE_NAME);
			}
		}
		if (!ctype_alnum($token)) {
			return [];
		}

		$token_file = DATA_PATH . '/tokens/' . $token . '.txt';
		$mtime = @filemtime($token_file) ?: 0;
		$limits = FreshRSS_Context::systemConf()->limits;
		$cookie_duration = empty($limits['cookie_duration']) ? FreshRSS_Auth::DEFAULT_COOKIE_DURATION : $limits['cookie_duration'];
		if ($mtime + $cookie_duration < time()) {
			// Token has expired (> cookie_duration) or does not exist.
			@unlink($token_file);
			return [];
		}

		$credentials = @file_get_contents($token_file);
		if ($credentials !== false && self::renewCookie($token) != false) {
			return explode("\t", $credentials, 2);
		}
		return [];
	}

	private static function renewCookie(string $token): string|false {
		$token_file = DATA_PATH . '/tokens/' . $token . '.txt';
		if (touch($token_file)) {
			$limits = FreshRSS_Context::systemConf()->limits;
			$cookie_duration = empty($limits['cookie_duration']) ? FreshRSS_Auth::DEFAULT_COOKIE_DURATION : $limits['cookie_duration'];
			$expire = time() + $cookie_duration;
			Minz_Session::setLongTermCookie(self::cookieName(), $token, $expire);
			return $token;
		}
		return false;
	}

	public static function makeCookie(string $username, #[\SensitiveParameter] string $password_hash): string|false {
		do {
			$token = hash('sha256', FreshRSS_Context::systemConf()->salt . $username . random_bytes(32));
			$token_file = DATA_PATH . '/tokens/' . $token . '.txt';
		} while (file_exists($token_file));

		if (@file_put_contents($token_file, $username . "\t" . $password_hash) === false) {
			return false;
		}

		return self::renewCookie($token);
	}

	public static function deleteCookie(): void {
		$tokens = [self::cookieName() => Minz_Session::getLongTermCookie(self::cookieName())];
		$legacyToken = self::getLegacyToken();
		if ($legacyToken !== '') {
			$tokens[self::LEGACY_COOKIE_NAME] = $legacyToken;
		}
		foreach ($tokens as $name => $token) {
			if (ctype_alnum($token)) {
				Minz_Session::deleteLongTermCookie($name);
				@unlink(DATA_PATH . '/tokens/' . $token . '.txt');
			}
		}

		if (rand(0, 10) === 1) {
			self::purgeTokens();
		}
	}

	public static function purgeTokens(): void {
		$limits = FreshRSS_Context::systemConf()->limits;
		$cookie_duration = empty($limits['cookie_duration']) ? FreshRSS_Auth::DEFAULT_COOKIE_DURATION : $limits['cookie_duration'];
		$oldest = time() - $cookie_duration;
		foreach (new DirectoryIterator(DATA_PATH . '/tokens/') as $file_info) {
			$extension = $file_info->getExtension();
			if ($extension === 'txt' && $file_info->getMTime() < $oldest) {
				@unlink($file_info->getPathname());
			}
		}
	}
}
