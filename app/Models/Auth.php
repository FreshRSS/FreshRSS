<?php
declare(strict_types=1);

/**
 * This class handles all authentication process.
 */
class FreshRSS_Auth {
	/**
	 * Determines if user is connected.
	 */
	public const DEFAULT_COOKIE_DURATION = 7_776_000;

	private static bool $login_ok = false;

	/**
	 * This method initializes authentication system.
	 */
	public static function init(): bool {
		if (isset($_SESSION['REMOTE_USER']) && $_SESSION['REMOTE_USER'] !== FreshRSS_http_Util::httpAuthUser()) {
			//HTTP REMOTE_USER has changed
			self::removeAccess();
			Minz_Session::_param('csrf', false);
		}
		if (FreshRSS_Context::systemConf()->auth_type === 'oidc') {
			FreshRSS_OpenIDConnect::handleCallback();
		}

		if (FreshRSS_Context::systemConf()->auth_type === 'none' && !self::$login_ok &&
			Minz_User::name() !== FreshRSS_Context::systemConf()->default_user) {
			// Without authentication, everyone is the default user, also in a session from before a change of `auth_type` or `default_user`.
			// Not when access was already given in this process: `actualize_script.php` does it for each user.
			Minz_Session::_params([
				Minz_User::CURRENT_USER => FreshRSS_Context::systemConf()->default_user,
				'csrf' => false,
				'lastReauth' => false,
			]);
		}

		self::$login_ok = Minz_Session::paramBoolean('loginOk');
		$current_user = Minz_User::name();
		if ($current_user === null) {
			$current_user = FreshRSS_Context::systemConf()->default_user;
			Minz_Session::_params([
				Minz_User::CURRENT_USER => $current_user,
			]);
		}

		if (self::$login_ok && self::giveAccess()) {
			return self::$login_ok;
		}
		if (self::accessControl()) {
			// Rotate the PHP session ID on the unauthenticated->authenticated transition.
			// Keep the old session (not authenticated) to not break concurrent in-flight requests.
			// Already done by the callback of OpenID Connect, whose session is authenticated and would survive a logout.
			if (!in_array(FreshRSS_Context::systemConf()->auth_type, ['none', 'oidc'], true)) {
				try {
					Minz_Session::regenerateID('FreshRSS', delete_old_session: false);
				} catch (RuntimeException $e) {
					Minz_Log::error('Session could not be regenerated during access restoration: ' . $e->getMessage());
				}
			}
			if (self::giveAccess()) {
				Minz_Session::_param('csrf', false);
				FreshRSS_UserDAO::touch();
				return self::$login_ok;
			}
		}
		// Be sure all accesses are removed!
		self::removeAccess();
		// Browsers do not send `Sec-Fetch-Mode` over plain HTTP
		$accept = is_string($_SERVER['HTTP_ACCEPT'] ?? null) ? $_SERVER['HTTP_ACCEPT'] : '';
		$fetchMode = $_SERVER['HTTP_SEC_FETCH_MODE'] ?? (str_contains($accept, 'text/html') ? 'navigate' : '');
		if (FreshRSS_Context::systemConf()->auth_type === 'oidc' &&
				Minz_Session::paramString('oidc_user') !== '' && FreshRSS_OpenIDConnect::sessionUser() === '' &&
				($_SERVER['REQUEST_METHOD'] ?? '') === 'GET' && $fetchMode === 'navigate' &&
				!Minz_Request::paramBoolean('ajax') && Minz_Request::controllerName() !== 'error' &&
				!(self::allowAnonymous() && Minz_Request::controllerName() === 'index')) {
			// Expired session: log in again and come back, which only works when navigating to a page
			FreshRSS_OpenIDConnect::authorizeAndExit();
		}
		return false;
	}

	/**
	 * This method checks if user is allowed to connect.
	 *
	 * Required session parameters are also set in this method (such as
	 * currentUser).
	 *
	 * @return bool true if user can be connected, false otherwise.
	 */
	private static function accessControl(): bool {
		$auth_type = FreshRSS_Context::systemConf()->auth_type;
		switch ($auth_type) {
			case 'form':
				$credentials = FreshRSS_FormAuth::getCredentialsFromCookie();
				$current_user = '';
				if (isset($credentials[1])) {
					$current_user = trim($credentials[0]);
					Minz_Session::_params([
					Minz_User::CURRENT_USER => $current_user,
					'passwordHash' => trim($credentials[1]),
					'csrf' => false,
					]);
				}
				return $current_user != '';
			case 'http_auth':
				$current_user = FreshRSS_http_Util::httpAuthUser();
				if ($current_user == '') {
					return false;
				}
				$email = null;
				if (FreshRSS_Context::systemConf()->http_auth_auto_register_email_field !== '' &&
					is_string($_SERVER[FreshRSS_Context::systemConf()->http_auth_auto_register_email_field] ?? null)) {
					$email = $_SERVER[FreshRSS_Context::systemConf()->http_auth_auto_register_email_field];
				}
				return self::checkUserAccess($current_user, $email, FreshRSS_Context::systemConf()->http_auth_auto_register);
			case 'oidc':
				$current_user = FreshRSS_OpenIDConnect::sessionUser();
				if ($current_user == '') {
					return false;
				}
				$email = Minz_Session::paramString('oidc_email');
				$sub = Minz_Session::paramString('oidc_sub');
				return self::checkUserAccess($current_user, $email !== '' ? $email : null,
					FreshRSS_OpenIDConnect::autoRegisterEnabled(), $sub !== '' ? $sub : null);
			case 'none':
				return true;
			default:
				// TODO load extension
				return false;
		}
	}

	/**
	 * Checks that the authenticated remote user is known, auto-registering if needed, and sets up the session.
	 * When `$oidcSub` is given, the local account is bound to that identity-provider subject (`sub`) on first login,
	 * so that a later user renamed to the same claim at the provider cannot take over an existing account.
	 */
	private static function checkUserAccess(string $current_user, ?string $email, bool $autoRegister, ?string $oidcSub = null): bool {
		// Restores a missing configuration from its backup, before it is saved below
		$login_ok = FreshRSS_UserDAO::exists($current_user) && FreshRSS_user_Controller::userExists($current_user);
		if ($login_ok && $oidcSub !== null) {
			$userConfig = FreshRSS_UserConfiguration::getForUser($current_user);
			$boundSub = $userConfig?->attributeString('oidc_sub') ?? '';
			if ($boundSub !== '' && !hash_equals($boundSub, $oidcSub)) {
				Minz_Log::warning('OpenID Connect: user ' . $current_user . ' is bound to another identity-provider subject.');
				return false;
			}
			if ($boundSub === '' && $userConfig !== null) {
				$userConfig->_attribute('oidc_sub', $oidcSub);
				if (!$userConfig->save()) {
					Minz_Log::warning('OpenID Connect: unable to persist the subject binding of user ' . $current_user . '.');
				}
			}
		}
		if (!$login_ok && $autoRegister) {
			if ($email !== null && $email !== '' && !FreshRSS_user_Controller::validateEmailAddress($email)) {
				Minz_Log::warning('Ignoring an invalid email address for user ' . $current_user . '.');
				$email = null;
			}
			$language = Minz_Translate::getLanguage(null, Minz_Request::getPreferredLanguages(), FreshRSS_Context::systemConf()->language);
			Minz_Translate::init($language);
			$userConfigOverride = ['language' => $language];
			if ($oidcSub !== null) {
				$userConfigOverride['oidc_sub'] = $oidcSub;
			}
			$login_ok = FreshRSS_user_Controller::createUser($current_user, $email, '', $userConfigOverride);
		}
		if ($login_ok) {
			Minz_Session::_param(Minz_User::CURRENT_USER, $current_user);
		}
		return $login_ok;
	}

	/**
	 * Gives access to the current user.
	 */
	public static function giveAccess(): bool {
		FreshRSS_Context::initUser();
		if (!FreshRSS_Context::hasUserConf() || !FreshRSS_Context::userConf()->enabled) {
			self::$login_ok = false;
			Minz_Session::_param('loginOk', false);
			return false;
		}

		switch (FreshRSS_Context::systemConf()->auth_type) {
			case 'form':
				$passwordHash = FreshRSS_Context::userConf()->passwordHash;
				self::$login_ok = Minz_Session::paramString('passwordHash') === $passwordHash && $passwordHash !== '';
				break;
			case 'http_auth':
				$current_user = Minz_User::name() ?? '';
				self::$login_ok = strcasecmp($current_user, FreshRSS_http_Util::httpAuthUser()) === 0;
				break;
			case 'oidc':
				$user = FreshRSS_OpenIDConnect::sessionUser();
				self::$login_ok = strcasecmp(Minz_User::name() ?? '', $user) === 0;
				break;
			case 'none':
				self::$login_ok = true;
				break;
			default:
				// TODO: extensions
				self::$login_ok = false;
		}

		Minz_Session::_params([
			'loginOk' => self::$login_ok,
			'REMOTE_USER' => FreshRSS_http_Util::httpAuthUser(),
		]);
		return self::$login_ok;
	}

	/**
	 * Returns if current user has access to the given scope.
	 *
	 * @param string $scope general (default) or admin
	 * @return bool true if user has corresponding access, false else.
	 */
	public static function hasAccess(string $scope = 'general'): bool {
		if (!FreshRSS_Context::hasUserConf()) {
			return false;
		}
		$currentUser = Minz_User::name();
		$isAdmin = FreshRSS_Context::userConf()->is_admin;
		$default_user = FreshRSS_Context::systemConf()->default_user;
		$ok = self::$login_ok;
		switch ($scope) {
			case 'general':
				break;
			case 'admin':
				$ok &= $default_user === $currentUser || $isAdmin;
				break;
			default:
				$ok = false;
		}
		return (bool)$ok;
	}

	/**
	 * Removes all accesses for the current user.
	 */
	public static function removeAccess(): void {
		self::$login_ok = false;
		Minz_Session::_params([
			'loginOk' => false,
			'lastReauth' => false,
			'lastReauthUser' => false,
			// 'csrf' => false, // Must be refreshed separately
			'REMOTE_USER' => false,
		]);

		$username = Minz_Request::paramString('user');
		if (!Minz_Request::tokenIsOk()) {
			$username = FreshRSS_Context::systemConf()->default_user;
		}
		// Do not keep the configuration loaded by giveAccess() for the user who has just been refused
		FreshRSS_Context::initUser($username);

		switch (FreshRSS_Context::systemConf()->auth_type) {
			case 'form':
				Minz_Session::_param('passwordHash');
				FreshRSS_FormAuth::deleteCookie();
				break;
			case 'http_auth':
			case 'oidc':
			case 'none':
				// Nothing to do…
				break;
			default:
				// TODO: extensions
		}
	}

	/**
	 * Return if authentication is enabled on this instance of FRSS.
	 */
	public static function accessNeedsLogin(): bool {
		return FreshRSS_Context::systemConf()->auth_type !== 'none';
	}

	/**
	 * Return if authentication requires a PHP action.
	 */
	public static function accessNeedsAction(): bool {
		return in_array(FreshRSS_Context::systemConf()->auth_type, ['form', 'oidc'], true);
	}

	public static function csrfToken(): string {
		$csrf = Minz_Session::paramString('csrf');
		if ($csrf == '') {
			$csrf = hash('sha256', FreshRSS_Context::systemConf()->salt . random_bytes(32));
			Minz_Session::_param('csrf', $csrf);
		}
		return $csrf;
	}

	public static function isCsrfOk(?string $token = null): bool {
		$csrf = Minz_Session::paramString('csrf');
		$token ??= is_string($_POST['_csrf'] ?? null) ? $_POST['_csrf'] : '';
		return $token != '' && hash_equals($csrf, $token);
	}

	public static function needsReauth(): bool {
		$auth_type = FreshRSS_Context::systemConf()->auth_type;
		$reauth_required = FreshRSS_Context::systemConf()->reauth_required;
		$reauth_time = FreshRSS_Context::systemConf()->reauth_time;

		if (!$reauth_required) {
			return false;
		}

		$last_reauth = Minz_Session::paramInt('lastReauth');
		if (Minz_Session::paramString('lastReauthUser') !== Minz_User::name()) {
			// A reauthentication is only valid for the user who performed it, not for whoever the session belongs to now
			$last_reauth = 0;
		}

		if ($auth_type !== 'none' && time() - $last_reauth > $reauth_time) {
			if ($auth_type === 'http_auth') {
				// TODO: not implemented - just let the user through
				return false;
			}
			return true;
		}
		return false;
	}

	/**
	 * Return if user needs reauth and got redirected to login page.
	 *
	 * @param array{c?: string, a?: string, params?: array<string, mixed>}|null $redirect
	 */
	public static function requestReauth(?array $redirect = null): bool {
		if (self::needsReauth()) {
			if (Minz_Request::paramBoolean('ajax')) {
				// Send 403 and exit instead of redirect with Minz_Error::error()
				header('HTTP/1.1 403 Forbidden');
				exit();
			}

			$redirect = Minz_Url::serialize($redirect ?? Minz_Request::currentRequest());

			Minz_Request::forward([
				'c' => 'auth',
				'a' => 'reauth',
				'params' => [
					'r' => $redirect,
				],
			], true);

			return true;
		}

		return false;
	}

	public static function allowAnonymous(): bool {
		$defaultUser = FreshRSS_Context::systemConf()->default_user;
		$requestedUser = Minz_Request::paramString('user');
		return FreshRSS_Context::systemConf()->allow_anonymous &&
			Minz_User::name() === $defaultUser &&
			($requestedUser === '' || $requestedUser === $defaultUser);
	}

	/** Whether the current page may be indexed by robots, i.e. public view of the default user. */
	public static function allowRobots(): bool {
		$systemConf = FreshRSS_Context::systemConf();
		return $systemConf->allow_robots &&
			($systemConf->auth_type === 'none' || self::allowAnonymous());
	}

	public static function allowAnonymousRefresh(): bool {
		return FreshRSS_Context::systemConf()->allow_anonymous_refresh;
	}
}
