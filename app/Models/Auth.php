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
			if (FreshRSS_Context::systemConf()->auth_type !== 'none') {
				try {
					Minz_Session::regenerateID('FreshRSS', delete_old_session: false);
				} catch (RuntimeException $e) {
					Minz_Log::error('Session could not be regenerated during access restoration: ' . $e->getMessage());
				}
			}
			if (self::giveAccess()) {
				FreshRSS_UserDAO::touch();
				return self::$login_ok;
			}
		}
		// Be sure all accesses are removed!
		self::removeAccess();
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
				$login_ok = FreshRSS_UserDAO::exists($current_user);
				if (!$login_ok && FreshRSS_Context::systemConf()->http_auth_auto_register) {
					$email = null;
					if (FreshRSS_Context::systemConf()->http_auth_auto_register_email_field !== '' &&
						is_string($_SERVER[FreshRSS_Context::systemConf()->http_auth_auto_register_email_field] ?? null)) {
						$email = $_SERVER[FreshRSS_Context::systemConf()->http_auth_auto_register_email_field];
					}
					$language = Minz_Translate::getLanguage(null, Minz_Request::getPreferredLanguages(), FreshRSS_Context::systemConf()->language);
					Minz_Translate::init($language);
					$login_ok = FreshRSS_user_Controller::createUser($current_user, $email, '', [
					'language' => $language,
					]);
				}
				if ($login_ok) {
					Minz_Session::_params([
					Minz_User::CURRENT_USER => $current_user,
					'csrf' => false,
					]);
				}
				return $login_ok;
			case 'none':
				return true;
			default:
				// TODO load extension
				return false;
		}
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
			'reauthReason' => false,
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
		return FreshRSS_Context::systemConf()->auth_type === 'form';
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

	/**
	 * Seconds left before a reauthentication is needed (negative when it is already needed),
	 * or `null` when no reauthentication is ever needed.
	 */
	public static function reauthSecondsLeft(): ?int {
		$auth_type = FreshRSS_Context::systemConf()->auth_type;
		$reauth_required = FreshRSS_Context::systemConf()->reauth_required;
		$reauth_time = FreshRSS_Context::systemConf()->reauth_time;

		if (!$reauth_required || $auth_type === 'none' || $auth_type === 'http_auth') {
			// TODO: http_auth not implemented - just let the user through
			return null;
		}

		$last_reauth = Minz_Session::paramInt('lastReauth');
		if (Minz_Session::paramString('lastReauthUser') !== Minz_User::name()) {
			// A reauthentication is only valid for the user who performed it, not for whoever the session belongs to now
			$last_reauth = 0;
		}

		return $last_reauth + $reauth_time - time();
	}

	public static function needsReauth(): bool {
		$seconds_left = self::reauthSecondsLeft();
		return $seconds_left !== null && $seconds_left < 0;
	}

	/** Ends the reauthentication window: the password is asked again for the next sensitive action */
	public static function endReauth(): void {
		Minz_Session::_params([
			'lastReauth' => 0,
			'lastReauthUser' => false,
		]);
	}

	/**
	 * Return if user needs reauth and got redirected to login page.
	 *
	 * @param array{c?: string, a?: string, params?: array<string, mixed>}|null $redirect Where to go after the reauthentication;
	 * by default the current URL, without submitted form data
	 * @param string $reason Plain text, shown for an action that FreshRSS does not describe (see `reauthReason()`)
	 */
	public static function requestReauth(?array $redirect = null, string $reason = ''): bool {
		if (self::needsReauth()) {
			$r = Minz_Url::serialize($redirect ?? Minz_Url::build());
			// In the session, not in a parameter, so that a link cannot show a text of its own; matched by `reauthReason()`
			$reason = trim($reason);
			Minz_Session::_param('reauthReason', $reason === '' ? false : [
				'r' => $r,
				'action' => Minz_Request::controllerName() . '/' . Minz_Request::actionName(),
				'text' => $reason,
			]);

			if (Minz_Request::paramBoolean('ajax')) {
				// Send 403 and exit instead of redirect with Minz_Error::error()
				header('HTTP/1.1 403 Forbidden');
				exit();
			}

			if (Minz_Request::isPost()) {
				// Only seen without JavaScript: otherwise the reauthentication dialog is shown before submitting
				Minz_Request::setBadNotification(_t('feedback.auth.reauth.not_saved'));
			}

			Minz_Request::forward([
				'c' => 'auth',
				'a' => 'reauth',
				'params' => [
					'r' => $r,
				],
			], true);

			return true;
		}

		return false;
	}

	/**
	 * What a reauthentication is required for, shown in the reauthentication prompt.
	 * Never text from the request: a known area of FreshRSS (with the name of an existing user, for administrators, or extension),
	 * the extension providing the controller, or else the reason given to `requestReauth()`.
	 * @param array{c?:mixed,a?:mixed,params?:mixed} $request the request requiring the reauthentication, or the page shown after it
	 * @param string|null $r the `r` parameter of the reauthentication page, which the saved reason must match;
	 * null for the dialog, for which the action must match
	 * @return string Plain text (to escape in HTML), or '' if unknown
	 */
	public static function reauthReason(array $request, ?string $r = null): string {
		$controller = is_string($request['c'] ?? null) && $request['c'] !== '' ? $request['c'] : 'index';
		$action = is_string($request['a'] ?? null) && $request['a'] !== '' ? $request['a'] : 'index';
		$params = is_array($request['params'] ?? null) ? $request['params'] : [];
		$param = static fn(string $name): string => is_string($params[$name] ?? null) ? $params[$name] : '';
		$area = match ($controller) {
			'auth' => $action === 'index' ? 'authentication' : '',
			'configure' => $action === 'system' ? 'system' : '',
			'api' => $action === 'updatePassword' ? 'user_profile' : '',
			'update' => 'update',	// All its actions
			'user' => match (true) {
				$action === 'profile' => 'user_profile',
				in_array($action, ['manage', 'details', 'create', 'update', 'delete', 'purge', 'promote', 'demote', 'enable', 'disable'], true)
					=> 'user_management',
				default => '',
			},
			'extension' => $action === 'configure' ? 'extensions' : '',
			default => '',
		};
		$item = '';
		if ($area === 'user_management') {
			$username = $param('username');
			// Not for other users, who could otherwise tell which accounts exist
			if (self::hasAccess('admin') && FreshRSS_UserDAO::exists($username)) {
				$item = $username;
			}
		} elseif ($area === 'extensions') {
			$extension = Minz_ExtensionManager::findExtension(urldecode($param('e')));	// Encoded in links, as decoded by the controller
			if ($extension !== null) {
				$item = $extension->getName();
			}
		}
		if ($area === '') {
			$extension = Minz_ExtensionManager::findExtensionOfController($controller);
			if ($extension !== null) {
				return _t('gen.auth.reauth.for_item', _t('gen.menu.extensions'), $extension->getName());
			}
			$saved = Minz_Session::paramArray('reauthReason');
			$matches = $r === null ? ($saved['action'] ?? null) === $controller . '/' . $action :
				$r !== '' && ($saved['r'] ?? null) === $r;
			$reason = $matches ? ($saved['text'] ?? '') : '';
			return is_string($reason) && $reason !== '' ? _t('gen.auth.reauth.for', $reason) : '';
		}
		$area = _t('gen.menu.' . $area);
		return $item === '' ? _t('gen.auth.reauth.for', $area) : _t('gen.auth.reauth.for_item', $area, $item);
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
