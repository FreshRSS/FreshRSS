<?php
declare(strict_types=1);

/**
 * This controller handles action about authentication.
 */
class FreshRSS_auth_Controller extends FreshRSS_ActionController {
	/**
	 * This action handles authentication management page.
	 *
	 * Parameters are:
	 *   - token (default: current token)
	 *   - anon_access (default: false)
	 *   - anon_refresh (default: false)
	 *   - auth_type (default: none)
	 *   - api_enabled (default: false)
	 */
	public function indexAction(): void {
		if (!FreshRSS_Auth::hasAccess('admin')) {
			Minz_Error::error(403);
		}

		if (FreshRSS_Auth::requestReauth()) {
			return;
		}

		FreshRSS_View::prependTitle(_t('admin.auth.title') . ' · ');

		if (Minz_Request::isPost()) {
			$ok = true;

			$anon = Minz_Request::paramBoolean('anon_access');
			$anon_refresh = Minz_Request::paramBoolean('anon_refresh');
			$auth_type = Minz_Request::paramString('auth_type') ?: 'form';
			$api_enabled = Minz_Request::paramBoolean('api_enabled');
			if ($auth_type === 'form' && FreshRSS_Context::systemConf()->auth_type !== 'form' && FreshRSS_Context::userConf()->passwordHash === '') {
				Minz_Request::bad(_t('feedback.auth.password_not_set', Minz_User::name() ?? ''), [ 'c' => 'auth', 'a' => 'index' ]);
				return;
			}
			if ($anon !== FreshRSS_Context::systemConf()->allow_anonymous ||
				$auth_type !== FreshRSS_Context::systemConf()->auth_type ||
				$anon_refresh !== FreshRSS_Context::systemConf()->allow_anonymous_refresh ||
				$api_enabled !== FreshRSS_Context::systemConf()->api_enabled) {
				if (in_array($auth_type, ['form', 'http_auth', 'none'], true)) {
					FreshRSS_Context::systemConf()->auth_type = $auth_type;
				} else {
					FreshRSS_Context::systemConf()->auth_type = 'form';
				}
				FreshRSS_Context::systemConf()->allow_anonymous = $anon;
				FreshRSS_Context::systemConf()->allow_anonymous_refresh = $anon_refresh;
				FreshRSS_Context::systemConf()->api_enabled = $api_enabled;

				$ok &= FreshRSS_Context::systemConf()->save();
			}

			invalidateHttpCache();

			if ($ok) {
				Minz_Request::good(
					_t('feedback.conf.updated'),
					[ 'c' => 'auth', 'a' => 'index' ],
					showNotification: FreshRSS_Context::userConf()->good_notification_timeout > 0
				);
			} else {
				Minz_Request::bad(_t('feedback.conf.error'), [ 'c' => 'auth', 'a' => 'index' ]);
			}
		}
	}

	/**
	 * This action handles the login page.
	 *
	 * It forwards to the correct login page (form) or main page if
	 * the user is already connected.
	 */
	public function loginAction(): void {
		if (FreshRSS_Auth::hasAccess()) {
			Minz_Request::forward(['c' => 'index', 'a' => 'index'], true);
			return;
		}

		$auth_type = FreshRSS_Context::systemConf()->auth_type;
		FreshRSS_Context::initUser(Minz_User::INTERNAL_USER, false);
		match ($auth_type) {
			'form' => Minz_Request::forward(['c' => 'auth', 'a' => 'formLogin']),
			'http_auth' => Minz_Error::error(403, [
					'error' => [
						_t('feedback.access.denied'),
						' [HTTP Remote-User=' . htmlspecialchars(FreshRSS_http_Util::httpAuthUser(onlyTrusted: false), ENT_NOQUOTES, 'UTF-8') .
						' ; Remote IP address=' . Minz_Request::connectionRemoteAddress() . ']'
					]
				], false),
			'none' => Minz_Error::error(404),	// It should not happen!
			default => Minz_Error::error(404),	// TODO load plugin instead
		};
	}

	/**
	 * Redirect back to the login form, while replying to the login request with an HTTP error status code (403, 500),
	 * e.g. for fail2ban, which a normal HTTP redirection (3xx) cannot do.
	 * The HTML redirection (POST->GET) also prevents browsers from offering to resubmit the password when reloading the page.
	 */
	private static function loginFailed(int $httpCode, string $notification): void {
		$redirect = [
			'c' => 'auth',
			'a' => 'login',
			'params' => ['original_request' => Minz_Request::paramString('original_request')],
		];
		if (Minz_Request::is('auth', 'reauth')) {
			$redirect = [
				'c' => 'auth',
				'a' => 'reauth',
				'params' => [
					'r' => Minz_Request::paramString('original_request'),
					'cancel' => Minz_Request::paramString('cancel'),	// Keep the target of the Cancel button
				],
			];
		}
		if (!Minz_Request::paramBoolean('ajax')) {
			// The reauthentication dialog reacts to the HTTP status code instead
			Minz_Request::setBadNotification($notification);
		}
		Minz_Request::forward($redirect, redirect: true, httpCode: $httpCode);
	}

	/**
	 * This action handles form login page.
	 *
	 * If this action is reached through a POST request, username and password
	 * are compared against the bcrypt password hash stored in the user configuration file
	 * to authenticate the current user.
	 *
	 * Parameters are:
	 *   - username (default: '')
	 *   - passwordPlain (default: '')
	 *   - keep_logged_in (default: false)
	 *
	 * @throws Exception
	 */
	public function formLoginAction(): void {
		if (FreshRSS_Auth::hasAccess()) {
			Minz_Request::forward(['c' => 'index', 'a' => 'index'], true);
			return;
		}

		invalidateHttpCache();

		FreshRSS_View::prependTitle(_t('gen.auth.login') . ' · ');
		$this->view->auth_autofills = FreshRSS_FormAuth::getAutofilledFields();

		$limits = FreshRSS_Context::systemConf()->limits;
		$this->view->cookie_days = (int)round($limits['cookie_duration'] / 86400, 1);

		if (Minz_Request::isPost()) {
			$username = Minz_Request::paramString('username');
			$passwordPlain = Minz_Request::paramString('passwordPlain', plaintext: true, trim: false);
			$ip_address = Minz_Request::connectionRemoteAddress();
			// The client address last, e.g. for fail2ban: behind a reverse proxy, the connection is the one of the proxy
			$client_ip_address = Minz_Request::clientRemoteAddress();
			// Log only a valid user name, which cannot forge other parts of the line (e.g. `ip_address=` for fail2ban)
			$log_username = FreshRSS_user_Controller::checkUsername($username) ? $username : '(invalid)';

			if (!Minz_Session::paramBoolean('sessionOk')) {
				Minz_Log::warning("Invalid session during login for user={$log_username}, ip_address={$ip_address}, client_ip_address={$client_ip_address}");
				self::loginFailed(403, _t('install.session.nok'));
				return;
			}

			usleep(random_int(100, 10000));	// Primitive mitigation of timing attacks, in μs

			// Do not use `FreshRSS_Context::initUser()` before the password is verified
			$userConf = FreshRSS_user_Controller::checkUsername($username) && FreshRSS_user_Controller::userExists($username) ?
				FreshRSS_UserConfiguration::getForUser($username) : null;
			if ($userConf === null) {
				Minz_Log::warning("Invalid user name for user={$log_username}, ip_address={$ip_address}, client_ip_address={$client_ip_address}");
				self::loginFailed(403, _t('feedback.auth.login.invalid'));
				return;
			}

			if (!$userConf->enabled || $userConf->passwordHash == '') {
				usleep(random_int(100, 5000));	// Primitive mitigation of timing attacks, in μs
				self::loginFailed(403, _t('feedback.auth.login.invalid'));
				return;
			}

			$ok = FreshRSS_FormAuth::checkCredentials(
				$username, $userConf->passwordHash, $passwordPlain
			);
			if ($ok) {
				try {
					Minz_Session::regenerateID('FreshRSS');
				} catch (RuntimeException $e) {
					Minz_Log::error("Session could not be regenerated during login for user={$username}, ip_address={$ip_address}: {$e->getMessage()}");
					self::loginFailed(500, _t('install.session.nok'));
					return;
				}
				// Set session parameters to give access to the user.
				Minz_Session::_params([
					Minz_User::CURRENT_USER => $username,
					'passwordHash' => $userConf->passwordHash,
					'csrf' => false,
				]);
				FreshRSS_Auth::giveAccess();

				// Set cookie parameter if needed.
				if (Minz_Request::paramBoolean('keep_logged_in')) {
					FreshRSS_FormAuth::makeCookie($username, FreshRSS_Context::userConf()->passwordHash);
				} else {
					FreshRSS_FormAuth::deleteCookie();
				}

				Minz_Translate::init(FreshRSS_Context::userConf()->language);

				FreshRSS_UserDAO::touch();

				// All is good, go back to the original request or the index.
				$url = Minz_Url::unserialize(Minz_Request::paramString('original_request'));
				if (empty($url)) {
					$url = [ 'c' => 'index', 'a' => 'index' ];
				}
				Minz_Request::good(
					_t('feedback.auth.login.success'),
					$url,
					showNotification: FreshRSS_Context::userConf()->good_notification_timeout > 0
				);
			} else {
				Minz_Log::warning("Password mismatch for user={$username}, ip_address={$ip_address}, client_ip_address={$client_ip_address}");
				self::loginFailed(403, _t('feedback.auth.login.invalid'));
				return;
			}
		} else {
			Minz_Session::deleteLegacyCookie('FreshRSS');	// Delete legacy cookie (before 1.29.0)
			Minz_Session::_param('sessionOk', true);	// To be checked in the POST login request.
		}
	}

	public function reauthAction(): void {
		if (!FreshRSS_Auth::hasAccess()) {
			Minz_Error::error(403);
			return;
		}
		if (Minz_Request::paramBoolean('ajax') && !Minz_Request::isPost()) {
			$this->reauthStatus();
			return;
		}
		$r = Minz_Request::paramString('r');
		/** @var array{c?: string, a?: string, params?: array<string, mixed>} $redirect */
		$redirect = Minz_Url::unserialize($r);
		if (Minz_Request::isPost()) {
			// Checked even if still valid: the dialog asks shortly before the window ends
			$username = Minz_User::name() ?? '';
			$passwordPlain = Minz_Request::paramString('passwordPlain', plaintext: true, trim: false);
			if (!FreshRSS_FormAuth::checkCredentials(
				$username, FreshRSS_Context::userConf()->passwordHash, $passwordPlain
			)) {
				self::loginFailed(403, _t('feedback.auth.login.invalid'));
				return;
			}
			try {
				Minz_Session::regenerateID('FreshRSS');
				Minz_Session::_params([
					'lastReauth' => time(),
					'lastReauthUser' => $username,
				]);
				if (Minz_Request::paramBoolean('ajax')) {
					// For the dialog: anything else (e.g. a 403 after a CSRF failure) is not a success
					header('HTTP/1.1 204 No Content');
					exit();
				}
				Minz_Request::forward($redirect, redirect: true);
			} catch (RuntimeException $e) {
				Minz_Log::error("Session could not be regenerated during reauthentication! {$e->getMessage()}");
				FreshRSS_Auth::endReauth();
				self::loginFailed(500, _t('install.session.nok'));
			}
			return;
		}
		if (!FreshRSS_Auth::needsReauth()) {
			Minz_Request::forward($redirect, true);
			return;
		}
		FreshRSS_View::prependTitle(_t('gen.auth.reauth.title') . ' · ');
		$this->view->auth_autofills = FreshRSS_FormAuth::getAutofilledFields();
		$this->view->reauth_cancel = self::previousPageUrl();
		$this->view->reauth_reason = FreshRSS_Auth::reauthReason($redirect, $r);
	}

	/**
	 * The previous page of FreshRSS (from the `cancel` parameter, otherwise the Referer), or the index:
	 * for the Cancel button of the reauthentication page, and after exiting the reauthentication.
	 * Never an external URL, nor a page requiring a reauthentication (except the profile, which only asks when saving).
	 * @return array{c:string,a:string,params:array<string,string>}
	 */
	private static function previousPageUrl(): array {
		// Kept in a parameter: after a failed attempt, the Referer is the reauthentication page itself
		$url = Minz_Url::unserialize(Minz_Request::paramString('cancel'));
		if (empty($url)) {
			$referer = is_string($_SERVER['HTTP_REFERER'] ?? null) ? $_SERVER['HTTP_REFERER'] : '';
			$referer = parse_url($referer);
			$requestPath = parse_url(is_string($_SERVER['REQUEST_URI'] ?? null) ? $_SERVER['REQUEST_URI'] : '', PHP_URL_PATH);
			// Same host, and same entry point as this page
			if (is_array($referer) && ($referer['host'] ?? '') === parse_url(Minz_Request::guessBaseUrl(), PHP_URL_HOST) &&
				($referer['path'] ?? '') === $requestPath) {
				$url = self::controllerUrlOfQuery($referer['query'] ?? '');
			}
		}

		$c = is_string($url['c'] ?? null) && $url['c'] !== '' ? $url['c'] : 'index';
		$a = is_string($url['a'] ?? null) && $url['a'] !== '' ? $url['a'] : 'index';
		// The parameter may be crafted, and Minz_Url::display() does not encode the controller and action names
		if (!ctype_alnum(str_replace('_', '', $c)) || !ctype_alnum(str_replace('_', '', $a)) || $c === 'auth') {
			return ['c' => 'index', 'a' => 'index', 'params' => []];	// Also e.g. login, or the reauthentication page itself
		}
		$params = [];
		foreach (is_array($url['params'] ?? null) ? $url['params'] : [] as $key => $value) {
			if (is_string($key) && is_string($value) && !in_array($key, ['c', 'a', 'rid', 'ajax', '#'], true)) {
				$params[$key] = $value;
			}
		}
		$url = ['c' => $c, 'a' => $a, 'params' => $params];
		if (FreshRSS_Auth::reauthReason($url, r: '') !== '' && !($c === 'user' && $a === 'profile')) {
			return ['c' => 'index', 'a' => 'index', 'params' => []];
		}
		return $url;
	}

	/** @return array{c:mixed,a:mixed,params:array<int|string,mixed>} */
	private static function controllerUrlOfQuery(string $query): array {
		parse_str($query, $params);
		return ['c' => $params['c'] ?? '', 'a' => $params['a'] ?? '', 'params' => $params];
	}

	/** JSON status for the reauthentication dialog, with the current CSRF token (see `fetch_reauth_status()`) */
	private function reauthStatus(): void {
		$this->view->_layout(null);
		$this->view->_path('auth/reauth.json.phtml');
		header('Content-Type: application/json; charset=UTF-8');
		header('Cache-Control: private, no-cache, no-store, must-revalidate');
		// `for`: URL of the action requiring the reauthentication
		$for = parse_url(Minz_Request::paramString('for', plaintext: true), PHP_URL_QUERY);
		$this->view->reauthStatus = [
			'secondsLeft' => FreshRSS_Auth::reauthSecondsLeft(),	// Negative once expired
			'reason' => FreshRSS_Auth::reauthReason(self::controllerUrlOfQuery(is_string($for) ? $for : '')),
			'csrf' => FreshRSS_Auth::csrfToken(),
		];
	}

	/**
	 * Ends the reauthentication window before it expires, then returns to the previous page (see `previousPageUrl()`).
	 */
	public function exitReauthAction(): void {
		if (!FreshRSS_Auth::hasAccess() || !Minz_Request::isPost()) {
			Minz_Error::error(403);
			return;
		}
		FreshRSS_Auth::endReauth();
		Minz_Request::good(
			_t('feedback.auth.reauth.exited'),
			self::previousPageUrl(),
			showNotification: FreshRSS_Context::userConf()->good_notification_timeout > 0
		);
	}

	/**
	 * This action removes all accesses of the current user.
	 */
	public function logoutAction(): void {
		if (Minz_Request::isPost()) {
			invalidateHttpCache();
			FreshRSS_Auth::removeAccess();
			Minz_Session::_param('csrf', false);
			try {
				Minz_Session::regenerateID('FreshRSS');
			} catch (RuntimeException $e) {
				Minz_Log::error('Session could not be regenerated during logout! ' . $e->getMessage());
			}
			Minz_Request::good(
				_t('feedback.auth.logout.success'),
				[ 'c' => 'index', 'a' => 'index' ],
				showNotification: FreshRSS_Context::userConf()->good_notification_timeout > 0
			);
		} else {
			Minz_Error::error(403);
		}
	}

	/**
	 * This action gives possibility to a user to create an account.
	 *
	 * The user is redirected to the home when logged in.
	 *
	 * A 403 is sent if max number of registrations is reached.
	 */
	public function registerAction(): void {
		if (FreshRSS_Auth::hasAccess()) {
			Minz_Request::forward(['c' => 'index', 'a' => 'index'], true);
		}

		if (FreshRSS_user_Controller::max_registrations_reached()) {
			Minz_Error::error(403);
		}

		$this->view->show_tos_checkbox = file_exists(TOS_FILENAME);
		$this->view->show_email_field = FreshRSS_Context::systemConf()->force_email_validation;
		$this->view->auth_autofills = FreshRSS_FormAuth::getAutofilledFields();
		// The other fields can also be filled in by extensions, e.g. when one shows the form again
		$language = FreshRSS_FormAuth::getAutofilledField('language');
		$this->view->preferred_language = in_array($language, Minz_Translate::availableLanguages(), true) ? $language :
			Minz_Translate::getLanguage(null, Minz_Request::getPreferredLanguages(), FreshRSS_Context::systemConf()->language);
		$timezone = FreshRSS_FormAuth::getAutofilledField('timezone');
		$this->view->register_autofills = [
			'email' => FreshRSS_FormAuth::getAutofilledField('email'),
			'timezone' => in_array($timezone, DateTimeZone::listIdentifiers(), true) ? $timezone : '',
			'accept_tos' => FreshRSS_FormAuth::getAutofilledField('accept_tos') !== '',
		];
		FreshRSS_View::prependTitle(_t('gen.auth.registration.title') . ' · ');
	}

	public static function getLogoutUrl(): string {
		if (($_SERVER['AUTH_TYPE'] ?? '') === 'openid-connect') {
			$url_string = urlencode(Minz_Request::guessBaseUrl());
			return './oidc/?logout=' . $url_string . '/';
			# The trailing slash is necessary so that we don’t redirect to http://.
			# https://bz.apache.org/bugzilla/show_bug.cgi?id=61355#c13
		} else {
			return _url('auth', 'logout');
		}
	}
}
