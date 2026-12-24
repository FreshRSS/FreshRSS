<?php
declare(strict_types=1);

use Firebase\JWT\JWK;
use Firebase\JWT\JWT;

/**
 * Minimal OpenID Connect relying party for auth_type `oidc`.
 * The end-user identity is exchanged once for the whole browser session, stored as `oidc_user` in the session.
 */
class FreshRSS_OpenIDConnect {

	private const ALLOWED_ALGORITHMS = ['RS256', 'RS384', 'RS512', 'ES256', 'ES384'];

	/** Tolerated clock skew in seconds with the identity provider */
	private const LEEWAY = 60;

	/** Maximum number of concurrent authorisation flows kept in the session, e.g. across browser tabs */
	private const MAX_PENDING_FLOWS = 3;

	/** Seconds after which a pending authorisation flow is forgotten */
	private const PENDING_FLOW_LIFETIME = 900;

	/** @var array<string,mixed>|null */
	private static ?array $metadata = null;

	/**
	 * Complete the OAuth2 callback, forwarded by `./oidc/` when the current request is one, which always exits,
	 * by redirecting to the page initially accessed, or with an error page.
	 */
	public static function handleCallback(): void {
		$error = $_GET['oidc_error'] ?? null;
		if (is_string($error) && $error !== '') {
			// Only log a provider error for a pending authorisation flow, to limit unauthenticated log writes
			if (self::pendingFlows() !== []) {
				Minz_Log::warning('OpenID Connect: ' . self::logValue($error) .
					(is_string($_GET['oidc_error_description'] ?? null) ? ': ' . self::logValue($_GET['oidc_error_description']) : ''));
			}
			Minz_Error::error(403, ['error' => ['OpenID Connect: the provider refused the authentication. Check the FreshRSS logs.']]);
		}
		if (is_string($_GET['oidc_code'] ?? null) && is_string($_GET['oidc_state'] ?? null)) {
			self::completeCallback($_GET['oidc_code'], $_GET['oidc_state']);
		}
	}

	/**
	 * User name authenticated by the identity provider in this session, or the empty string.
	 * This identity is kept even when FreshRSS refuses access, to avoid redirection loops with the provider.
	 * Refreshes the inactivity timer, unless the session is expired.
	 */
	public static function sessionUser(): string {
		$now = time();
		$loginTime = Minz_Session::paramInt('oidc_login_time');
		$maxDuration = (int)self::config('session_max_duration', '28800');
		if ($maxDuration > 0 && $loginTime < $now - $maxDuration) {
			return '';
		}
		$lastSeen = max(Minz_Session::paramInt('oidc_last_seen'), $loginTime);
		$inactivity = (int)self::config('session_inactivity_timeout', '300');
		if ($inactivity > 0 && $lastSeen < $now - $inactivity) {
			return '';
		}
		$user = Minz_Session::paramString('oidc_user');
		// Refresh the inactivity timer at most once a minute (less for a short timeout), to limit session writes
		if ($user !== '' && $lastSeen < $now - ($inactivity > 0 ? min(60, intdiv($inactivity, 5)) : 60)) {
			Minz_Session::_param('oidc_last_seen', $now);
		}
		return $user;
	}

	/** Forget the identity provider session and any pending authentication, e.g. at logout. */
	public static function clearSession(): void {
		Minz_Session::_params([
			'oidc_user' => false,
			'oidc_sub' => false,
			'oidc_email' => false,
			'oidc_id_token' => false,
			'oidc_login_time' => false,
			'oidc_last_seen' => false,
			'oidc_pending' => false,
			// Legacy pending-flow keys from before multiple flows were kept
			'oidc_state' => false,
			'oidc_nonce' => false,
			'oidc_verifier' => false,
			'oidc_after' => false,
			'oidc_reauth' => false,
		]);
	}

	/** URL to log out at the provider, or the empty string when it does not support it. To be called while logged in. */
	public static function endSessionUrl(): string {
		$url = self::config('provider_end_session_endpoint');
		if ($url === '' && ($metadata = self::metadata()) !== null) {
			$url = self::metaString($metadata, 'end_session_endpoint');
		}
		if ($url === '') {
			return '';
		}
		if (self::isInsecureUrl($url)) {
			Minz_Log::warning('OpenID Connect: ignoring a non-HTTPS `end_session_endpoint`.');
			return '';
		}
		$params = ['post_logout_redirect_uri' => self::appUrl()];
		if (($idToken = Minz_Session::paramString('oidc_id_token')) !== '') {
			$params['id_token_hint'] = $idToken;
		}
		return self::appendQuery($url, $params);
	}

	/** Whether new identity-provider users may be registered automatically. */
	public static function autoRegisterEnabled(): bool {
		$value = self::config('auto_register');
		return $value === '' ? FreshRSS_Context::systemConf()->http_auth_auto_register : filter_var($value, FILTER_VALIDATE_BOOLEAN);
	}

	/** Whether the minimum OpenID Connect configuration is present and usable. */
	public static function isConfigured(): bool {
		if (!FreshRSS_Context::hasSystemConf()) {
			return false;
		}
		$metadataUrl = self::config('provider_metadata_url');
		return $metadataUrl !== '' && self::config('client_id') !== '' && !self::isInsecureUrl($metadataUrl);
	}

	/**
	 * Trust a pending authorisation flow for the `state` request parameter of the OAuth2 callback,
	 * exchange the `code` for tokens, validate the returned ID token, then save the identity in session.
	 * Always exits: by redirecting to the page initially accessed with OIDC, or with an error page.
	 */
	private static function completeCallback(string $code, string $state): void {
		$metadata = self::metadata();
		if ($metadata === null) {
			Minz_Error::error(500, ['error' => ['OpenID Connect: invalid provider configuration. Check the FreshRSS logs.']]);
			exit;
		}
		$flows = self::pendingFlows();
		$flowState = '';
		$flow = null;
		foreach ($flows as $candidateState => $candidate) {
			if (hash_equals($candidateState, $state)) {
				$flowState = $candidateState;
				$flow = $candidate;
				break;
			}
		}
		if ($flow === null || !is_string($flow['nonce'] ?? null) || $flow['nonce'] === '' ||
				!is_string($flow['verifier'] ?? null) || $flow['verifier'] === '') {
			// E.g. expired session, or forged callback: the normal login flow will restart if needed
			if ($flows !== []) {
				Minz_Log::warning('OpenID Connect: invalid state in callback.');
			}
			self::redirectAfter('');
		}
		$expectedNonce = is_string($flow['nonce'] ?? null) ? $flow['nonce'] : '';
		$verifier = is_string($flow['verifier'] ?? null) ? $flow['verifier'] : '';
		$after = is_string($flow['after'] ?? null) ? $flow['after'] : '';
		$reauthTime = is_int($flow['reauth'] ?? null) ? $flow['reauth'] : 0;
		$redirectUri = is_string($flow['redirect_uri'] ?? null) ? $flow['redirect_uri'] : '';
		// The callback parameters must be used only once
		unset($flows[$flowState]);
		self::savePendingFlows($flows);

		$tokens = self::tokenRequest(self::metaString($metadata, 'token_endpoint'), self::metaArray($metadata, 'token_methods'), $code, $verifier, $redirectUri);
		$idToken = is_string($tokens['id_token'] ?? null) ? $tokens['id_token'] : '';
		if ($idToken === '') {
			Minz_Error::error(403, ['error' => ['OpenID Connect: unable to exchange the authorization code. Check the FreshRSS logs.']]);
			return;
		}

		$jwksUri = self::metaString($metadata, 'jwks_uri');
		// Retry with fresh keys, in case the provider has rotated its signing keys since they were cached
		$claims = null;
		foreach ([false, true] as $refresh) {
			$jwks = self::fetchJwks($jwksUri, $refresh);
			$claims = $jwks === null ? null : self::validateIdToken($idToken, $jwks, self::metaString($metadata, 'iss'), self::config('client_id'), $expectedNonce);
			if ($claims !== null) {
				break;
			}
		}
		$sub = is_string($claims['sub'] ?? null) ? $claims['sub'] : '';
		if ($claims === null || $sub === '') {
			Minz_Error::error(403, ['error' => ['OpenID Connect: invalid ID token. Check the FreshRSS logs.']]);
			return;
		}

		$userClaim = self::config('remote_user_claim', 'preferred_username');
		$emailClaim = self::config('mail_claim', 'email');
		if (!isset($claims[$userClaim]) || !isset($claims[$emailClaim])) {
			$userinfo = self::userInfo(self::metaString($metadata, 'userinfo_endpoint'),
				is_string($tokens['access_token'] ?? null) ? $tokens['access_token'] : '');
			// https://openid.net/specs/openid-connect-core-1_0.html#UserInfoResponse
			if ($userinfo !== null && ($userinfo['sub'] ?? null) === $sub) {
				foreach ($userinfo as $key => $value) {
					$claims[$key] ??= $value;
				}
			} elseif ($userinfo !== null) {
				Minz_Log::warning('OpenID Connect: ignoring userinfo response for another subject.');
			}
		}
		$username = is_string($claims[$userClaim] ?? null) ? $claims[$userClaim] : '';
		if ($username === '') {
			Minz_Log::warning('OpenID Connect: no identity for claim `' . $userClaim . '`.');
			Minz_Error::error(403, ['error' => ['OpenID Connect: the provider did not return the expected identity. Check the FreshRSS logs.']]);
			return;
		}
		$email = '';
		$emailValue = $claims[$emailClaim] ?? null;
		if (filter_var($claims['email_verified'] ?? false, FILTER_VALIDATE_BOOLEAN) === true && is_string($emailValue)) {
			if (FreshRSS_user_Controller::validateEmailAddress($emailValue)) {
				$email = $emailValue;
			} else {
				Minz_Log::warning('OpenID Connect: ignoring an invalid email address claim.');
			}
		}

		$now = time();
		$authTime = is_numeric($claims['auth_time'] ?? null) ? (int)$claims['auth_time'] : 0;
		$params = [
			'oidc_user' => $username,
			'oidc_sub' => $sub,
			'oidc_email' => $email,
			'oidc_id_token' => $idToken,
			'oidc_login_time' => $now,
			'oidc_last_seen' => $now,
			// A login can be silent, thanks to an existing session at the provider
			'lastReauth' => $reauthTime > 0 ? $now : min($authTime, $now),
			'lastReauthUser' => $username,
		];
		if ($reauthTime > 0) {
			if (!hash_equals(Minz_Session::paramString('oidc_sub'), $sub) ||
					!hash_equals(Minz_Session::paramString('oidc_user'), $username)) {
				Minz_Log::warning('OpenID Connect: re-authentication as another user.');
				Minz_Error::error(403, ['error' => ['OpenID Connect: the re-authentication must be done with the same user.']]);
				return;
			}
			// Required when `max_age` is requested: https://openid.net/specs/openid-connect-core-1_0.html#IDToken
			if ($authTime < $reauthTime - self::LEEWAY) {
				Minz_Log::warning('OpenID Connect: the provider did not confirm a new authentication (`auth_time`).');
				Minz_Error::error(403, ['error' => ['OpenID Connect: the provider did not confirm the re-authentication. ' .
					'Check the FreshRSS logs, or disable `reauth_required`.']]);
				return;
			}
		}
		try {
			// Like after a form login, but keep the previous session when it is not authenticated (it is after a login in another tab)
			Minz_Session::regenerateID('FreshRSS', delete_old_session: self::sessionUser() !== '');
		} catch (RuntimeException $e) {
			Minz_Log::error('OpenID Connect: session could not be regenerated: ' . $e->getMessage());
			Minz_Error::error(500);
			return;
		}
		Minz_Session::_params($params);
		self::redirectAfter($after);
	}

	/**
	 * Send the browser to the provider authorisation endpoint, with anti-forgery state,
	 * nonce, and PKCE, and exit, after saving them in the session.
	 * @param bool $reauth Require the end-user to authenticate again at the provider, e.g. before sensitive actions
	 */
	public static function authorizeAndExit(bool $reauth = false): void {
		$metadata = self::metadata();
		if ($metadata === null) {
			Minz_Error::error(500, ['error' => ['OpenID Connect: invalid provider configuration. Check the FreshRSS logs.']]);
			return;
		}
		$redirectUri = self::redirectUriForHost(self::redirectUris(), is_string($_SERVER['HTTP_HOST'] ?? null) ? $_SERVER['HTTP_HOST'] : '');
		if (self::isInsecureUrl($redirectUri)) {
			Minz_Log::warning('OpenID Connect: the `redirect_uri` is not HTTPS; the authorization code is only protected by PKCE.');
		}
		$state = bin2hex(random_bytes(32));
		$nonce = bin2hex(random_bytes(32));
		$verifier = rtrim(strtr(base64_encode(random_bytes(64)), '+/', '-_'), '=');
		$requestUri = $_SERVER['REQUEST_URI'] ?? null;
		$now = time();
		$flows = array_filter(self::pendingFlows(),
			fn (array $flow): bool => is_int($flow['time'] ?? null) && $flow['time'] > $now - self::PENDING_FLOW_LIFETIME);
		if (count($flows) >= self::MAX_PENDING_FLOWS) {
			array_shift($flows);
		}
		$flows[$state] = [
			'nonce' => $nonce,
			'verifier' => $verifier,
			'redirect_uri' => $redirectUri,
			'after' => self::sanitizeAfter(is_string($requestUri) ? $requestUri : ''),
			'reauth' => $reauth ? $now : 0,
			'time' => $now,
		];
		self::savePendingFlows($flows);
		$params = [
			'response_type' => 'code',
			'client_id' => self::config('client_id'),
			'redirect_uri' => $redirectUri,
			// Compatibility with : as separator instead of space
			'scope' => str_replace(':', ' ', self::config('scopes', 'openid')),
			'state' => $state,
			'nonce' => $nonce,
			'code_challenge' => self::codeChallenge($verifier),
			'code_challenge_method' => 'S256',
		];
		if ($reauth) {
			$params['prompt'] = 'login';
			// Not 0: authentik ignores repeated `prompt=login`, and checks `max_age` again after the login. Must be less than the leeway
			$params['max_age'] = 30;
		}
		self::redirectAndExit(self::metaString($metadata, 'authorization_endpoint'), $params);
	}

	/** @return array<string,mixed>|null */
	private static function metadata(): ?array {
		if (self::$metadata !== null) {
			return self::$metadata;
		}
		$url = self::config('provider_metadata_url');
		if ($url === '') {
			Minz_Log::error('OpenID Connect: `oidc.provider_metadata_url` is not configured.');
			return null;
		}
		if (self::isInsecureUrl($url)) {
			Minz_Log::error('OpenID Connect: `oidc.provider_metadata_url` must use HTTPS, or `oidc.allow_insecure_http` must be enabled.');
			return null;
		}
		$document = self::cachedJsonGet(self::metadataCacheFile($url), $url);
		if (!is_array($document)) {
			return null;
		}
		$metadata = [
			'iss' => self::metaString($document, 'issuer'),
			'authorization_endpoint' => self::metaString($document, 'authorization_endpoint'),
			'token_endpoint' => self::metaString($document, 'token_endpoint'),
			'jwks_uri' => self::metaString($document, 'jwks_uri'),
			'userinfo_endpoint' => self::metaString($document, 'userinfo_endpoint'),
			'end_session_endpoint' => self::metaString($document, 'end_session_endpoint'),
			'token_methods' => self::metaArray($document, 'token_endpoint_auth_methods_supported'),
		];
		if ($metadata['iss'] === '' || $metadata['authorization_endpoint'] === '' ||
				$metadata['token_endpoint'] === '' || $metadata['jwks_uri'] === '') {
			Minz_Log::error('OpenID Connect: the provider configuration misses a mandatory endpoint.');
			return null;
		}
		foreach (['authorization_endpoint', 'token_endpoint', 'jwks_uri'] as $key) {
			if (self::isInsecureUrl($metadata[$key])) {
				Minz_Log::error('OpenID Connect: the provider `' . $key . '` must use HTTPS.');
				return null;
			}
		}
		return self::$metadata = $metadata;
	}

	/** @return array<string,mixed>|null */
	private static function jsonDocument(string $body): ?array {
		$document = json_decode($body, true);
		return is_array($document) ? array_filter($document, 'is_string', ARRAY_FILTER_USE_KEY) : null;
	}

	private static function metadataCacheFile(string $url): string {
		return CACHE_PATH . '/oidc-' . substr(hash('sha256', $url), 0, 16) . '.json';
	}

	/**
	 * Load a JSON object from cache with the usual duration, or fetch and cache it.
	 * @return array<string,mixed>|null
	 */
	private static function cachedJsonGet(string $cachePath, string $url): ?array {
		if ($url === '') {
			return null;
		}
		$duration = max(60, FreshRSS_Context::systemConf()->limits['cache_duration']);
		if (($mtime = @filemtime($cachePath)) !== false && $mtime > time() - $duration) {
			$cached = @file_get_contents($cachePath);
			if (is_string($cached) && ($document = self::jsonDocument($cached)) !== null) {
				return $document;
			}
		}
		$response = FreshRSS_http_Util::httpGet($url, null, 'json', [], self::tlsOptions(), useRetryAfter: false);
		if ($response['fail'] || $response['status'] !== 200) {
			$hint = $response['status'] === -500 ? ' It may be refused by a security check, e.g. the internal_host_allowlist configuration.' : '';
			Minz_Log::warning('OpenID Connect: unable to fetch the provider configuration (status ' . $response['status'] . ').' . $hint);
			return null;
		}
		$document = self::jsonDocument($response['body']);
		if ($document === null) {
			Minz_Log::warning('OpenID Connect: invalid JSON in the provider configuration.');
			return null;
		}
		if (@file_put_contents($cachePath, $response['body']) === false) {
			Minz_Log::warning('OpenID Connect: unable to cache the provider configuration.');
		}
		return $document;
	}

	/**
	 * Validate the ID token: signed by the provider, for this client, this issuer, this login, and still current.
	 * Alg confusion is prevented by only allowing asymmetric algorithms and matching key families.
	 * @param array<string,mixed> $jwks
	 * @return array<string,mixed>|null
	 */
	public static function validateIdToken(string $idToken, array $jwks, string $issuer, string $clientId, string $expectedNonce): ?array {
		$segments = explode('.', $idToken);
		if (count($segments) !== 3) {
			Minz_Log::warning('OpenID Connect: invalid ID token format.');
			return null;
		}
		$algorithm = '';
		try {
			$header = json_decode(JWT::urlsafeB64Decode($segments[0]), true);
			if (is_array($header) && is_string($header['alg'] ?? null)) {
				$algorithm = $header['alg'];
			}
			if (!in_array($algorithm, self::ALLOWED_ALGORITHMS, true)) {
				throw new UnexpectedValueException('Unauthorised ID token algorithm ' . $algorithm);
			}
			$keys = self::familyKeys($jwks, $algorithm);
			$single = array_values($keys)[0] ?? null;
			$kid = is_array($header) && is_string($header['kid'] ?? null) ? $header['kid'] : null;
			$key = $kid === null && $single !== null ? $single : $keys;
			JWT::$leeway = self::LEEWAY;
			$payload = JWT::decode($idToken, $key);
		} catch (Throwable $e) {
			Minz_Log::warning('OpenID Connect: invalid ID token (' . $e::class . ': ' . self::logValue($e->getMessage()) . ').');
			return null;
		}
		$claims = self::jsonDocument((string) json_encode($payload, JSON_THROW_ON_ERROR));
		if ($claims === null) {
			return null;
		}

		if (!is_string($claims['iss'] ?? null) || !hash_equals($issuer, $claims['iss'])) {
			Minz_Log::warning('OpenID Connect: unexpected ID token issuer.');
			return null;
		}
		$aud = $claims['aud'] ?? null;
		$azp = $claims['azp'] ?? null;
		if ($azp !== null && (!is_string($azp) || !hash_equals($clientId, $azp))) {
			Minz_Log::warning('OpenID Connect: unexpected ID token authorised party.');
			return null;
		}
		if (is_array($aud)) {
			// This client must be an audience, and `azp` is required when there are several audiences
			if (!in_array($clientId, $aud, true) || (count($aud) > 1 && $azp === null)) {
				Minz_Log::warning('OpenID Connect: unexpected ID token audience.');
				return null;
			}
		} elseif (!is_string($aud) || !hash_equals($clientId, $aud)) {
			Minz_Log::warning('OpenID Connect: unexpected ID token audience.');
			return null;
		}
		if (!is_string($claims['nonce'] ?? null) || !hash_equals($expectedNonce, $claims['nonce'])) {
			Minz_Log::warning('OpenID Connect: unexpected ID token nonce.');
			return null;
		}
		if (!is_string($claims['sub'] ?? null) || $claims['sub'] === '') {
			Minz_Log::warning('OpenID Connect: no subject in ID token.');
			return null;
		}
		// The `exp` and `iat` timestamps are required by https://openid.net/specs/openid-connect-core-1_0.html#IDTokenValidation
		if (!is_numeric($claims['exp'] ?? '') || (int)$claims['exp'] < time() - self::LEEWAY || !is_numeric($claims['iat'] ?? '')) {
			Minz_Log::warning('OpenID Connect: missing or expired ID token.');
			return null;
		}
		return $claims;
	}

	/**
	 * Accept RSA and EC signing keys for the given algorithm family from the provider key set.
	 * Individual unusable keys are ignored, so that an unrelated key in the set does not break logins.
	 * @param array<string,mixed> $jwks
	 * @return array<string, Firebase\JWT\Key>
	 */
	private static function familyKeys(array $jwks, string $algorithm): array {
		if (str_starts_with($algorithm, 'RS')) {
			$kty = 'RSA';
		} elseif (str_starts_with($algorithm, 'ES')) {
			$kty = 'EC';
		} else {
			throw new UnexpectedValueException('Unsupported algorithm family');
		}
		$keys = [];
		foreach (is_array($jwks['keys'] ?? null) ? $jwks['keys'] : [] as $i => $jwk) {
			if (!is_array($jwk) || ($jwk['kty'] ?? '') !== $kty) {
				continue;
			}
			if (isset($jwk['use']) && $jwk['use'] !== 'sig') {
				continue;
			}
			if (isset($jwk['key_ops']) &&
					(!is_array($jwk['key_ops']) || !in_array('verify', $jwk['key_ops'], true))) {
				continue;
			}
			if (isset($jwk['alg']) && $jwk['alg'] !== $algorithm) {
				continue;
			}
			try {
				$key = JWK::parseKey($jwk, $algorithm);
			} catch (Throwable) {
				continue;	// Ignore this key rather than failing the whole key set
			}
			if ($key !== null) {
				$keys[is_string($jwk['kid'] ?? null) ? $jwk['kid'] : (string)$i] = $key;
			}
		}
		if ($keys === []) {
			throw new UnexpectedValueException('No suitable signing key');
		}
		return $keys;
	}

	/**
	 * JSON Web Key Set of the provider, kept in cache like the metadata.
	 * @return array<string,mixed>|null
	 */
	private static function fetchJwks(string $jwksUri, bool $refresh = false): ?array {
		$cachePath = CACHE_PATH . '/oidc-' . substr(hash('sha256', $jwksUri), 0, 16) . '.json';
		if ($refresh) {
			@unlink($cachePath);
		}
		return self::cachedJsonGet($cachePath, $jwksUri);
	}

	/** PKCE S256 challenge, RFC 7636, derived from the verifier. */
	public static function codeChallenge(string $verifier): string {
		return rtrim(strtr(base64_encode(hash('sha256', $verifier, true)), '+/', '-_'), '=');
	}

	/** Keep only request paths of the local site, starting with one slash, for safe later redirection. */
	public static function sanitizeAfter(string $url): string {
		if ($url === '' || !str_starts_with($url, '/') || str_starts_with($url, '//') ||
				preg_match('/[\x00-\x1F\x7F\\\\]/', $url) === 1) {
			return '';
		}
		return $url;
	}

	/**
	 * Authorisation code exchange, by POST, with client secret in the HTTP Basic header,
	 * or in the body for the few providers or clients only supporting `client_secret_post`.
	 * A client without secret is a public client, which relies on PKCE.
	 * @param array<string> $tokenMethods
	 * @return array<string,mixed>|null
	 */
	private static function tokenRequest(string $tokenEndpoint, array $tokenMethods, string $code, string $verifier, string $redirectUri = ''): ?array {
		if ($tokenEndpoint === '') {
			return null;
		}
		$body = [
			'grant_type' => 'authorization_code',
			'code' => $code,
			'redirect_uri' => $redirectUri !== '' ? $redirectUri : self::redirectUriForHost(self::redirectUris(), ''),
			'code_verifier' => $verifier,
		];
		$clientId = self::config('client_id');
		$clientSecret = self::config('client_secret');
		$authMethod = self::config('token_endpoint_auth_method');
		if ($authMethod !== '') {
			$tokenMethods = [$authMethod];
		}
		if ($clientSecret === '') {
			$body['client_id'] = $clientId;
			$curlOptions = [];
		} elseif (in_array('client_secret_post', $tokenMethods, true) && !in_array('client_secret_basic', $tokenMethods, true)) {
			$body['client_id'] = $clientId;
			$body['client_secret'] = $clientSecret;
			$curlOptions = [];
		} else {
			// https://www.rfc-editor.org/rfc/rfc6749#section-2.3.1
			$curlOptions = [CURLOPT_USERPWD => urlencode($clientId) . ':' . urlencode($clientSecret)];
		}
		$response = FreshRSS_http_Util::httpGet($tokenEndpoint, null, 'json', [], $curlOptions + self::tlsOptions() + [
			CURLOPT_POST => true,
			CURLOPT_POSTFIELDS => http_build_query($body),
		], useRetryAfter: false);
		if ($response['fail'] || $response['status'] !== 200) {
			$tokens = json_decode($response['body'], true);
			Minz_Log::warning('OpenID Connect: token request failed (status ' . $response['status'] . ')' .
				(is_array($tokens) && is_string($tokens['error'] ?? null) ? ': ' . self::logValue($tokens['error']) : '') . '.');
			return null;
		}
		$tokens = self::jsonDocument($response['body']);
		if ($tokens === null || !is_string($tokens['id_token'] ?? null) || $tokens['id_token'] === '') {
			Minz_Log::warning('OpenID Connect: no ID token in the token response.');
			return null;
		}
		return $tokens;
	}

	/**
	 * Provider userinfo endpoint, to complete claims omitted from the ID token.
	 * @return array<string,mixed>|null
	 */
	private static function userInfo(string $endpoint, string $accessToken): ?array {
		if ($endpoint === '' || $accessToken === '') {
			return null;
		}
		if (self::isInsecureUrl($endpoint)) {
			Minz_Log::warning('OpenID Connect: ignoring a non-HTTPS `userinfo_endpoint`.');
			return null;
		}
		$response = FreshRSS_http_Util::httpGet($endpoint, null, 'json', [], self::tlsOptions() + [
			CURLOPT_HTTPHEADER => [
				'Authorization: Bearer ' . $accessToken,
				'Accept: ' . FreshRSS_http_Util::acceptHeader('json'),
			],
		], useRetryAfter: false);
		if ($response['fail'] || $response['status'] !== 200) {
			Minz_Log::warning('OpenID Connect: userinfo request failed (status ' . $response['status'] . ').');
			return null;
		}
		$userinfo = self::jsonDocument($response['body']);
		if ($userinfo === null) {
			Minz_Log::warning('OpenID Connect: invalid JSON in the userinfo response.');
			return null;
		}
		return $userinfo;
	}

	/** Callback URLs in configuration order, defaulting to base_url plus `/i/oidc/`.
	 * The configuration value may be a string, or an array of URLs to accept several callback addresses,
	 * such as a public domain and a local network address.
	 * @return array<string> */
	private static function redirectUris(): array {
		$conf = FreshRSS_Context::systemConf()->oidc;
		$redirectUri = is_array($conf) ? ($conf['redirect_uri'] ?? null) : null;
		$env = getenv('OIDC_REDIRECT_URI');
		if (is_string($env) && $env !== '') {
			$redirectUri = preg_split('/\s+/', $env, -1, PREG_SPLIT_NO_EMPTY);
		}
		$uris = [];
		foreach (is_array($redirectUri) ? $redirectUri : [$redirectUri] as $value) {
			if (is_string($value) && $value !== '') {
				$uris[] = $value;
			}
		}
		return $uris !== [] ? $uris : [self::appUrl() . 'oidc/'];
	}

	/** Callback URL to use for an authorization request: the configured one matching the address the user is browsing, else the first one.
	 * @param array<string> $redirectUris */
	public static function redirectUriForHost(array $redirectUris, string $host): string {
		$host = self::hostOf($host);
		foreach ($redirectUris as $redirectUri) {
			if (self::hostOf($redirectUri) === $host) {
				return $redirectUri;
			}
		}
		return $redirectUris[0] ?? '';
	}

	/** Lowercase `host[:port]` of a URL or of a bare host value, without the default port as browsers omit it. */
	private static function hostOf(string $url): string {
		$parts = parse_url(str_contains($url, '://') ? $url : '//' . $url);
		if ($parts === false) {
			return '';
		}
		$host = is_string($parts['host'] ?? null) ? strtolower($parts['host']) : '';
		$port = is_int($parts['port'] ?? null) ? $parts['port'] : 0;
		$scheme = is_string($parts['scheme'] ?? null) ? $parts['scheme'] : '';
		$defaultPort = 0;
		if ($scheme === 'https') {
			$defaultPort = 443;
		} elseif ($scheme === 'http') {
			$defaultPort = 80;
		}
		if ($port !== 0 && $port !== $defaultPort) {
			$host .= ':' . $port;
		}
		return $host;
	}

	/** @param array<string,mixed> $params
	 * Send the browser to a redirect to a provider URL, or to a local path, and exit. */
	private static function redirectAndExit(string $url, array $params = []): never {
		if ($params !== []) {
			$url = self::appendQuery($url, $params);
		}
		header('Location: ' . $url, response_code: 302);
		exit;
	}

	private static function redirectAfter(string $after): never {
		// Relative to the callback, as the request path misses the prefix of `base_url` when a reverse proxy strips it
		self::redirectAndExit(self::sanitizeAfter($after) === '' ? self::appUrl() : './' . strstr($after, '?'));
	}

	/** Root URL of the FreshRSS application, for redirects and provider logout. */
	private static function appUrl(): string {
		$baseUrl = Minz_Request::getBaseUrl();
		return $baseUrl !== '' ? $baseUrl . '/i/' : Minz_Request::guessBaseUrl() . '/';
	}

	/** @param array<string,mixed> $params */
	private static function appendQuery(string $url, array $params): string {
		$fragment = '';
		$position = strpos($url, '#');
		if ($position !== false) {
			$fragment = substr($url, $position);
			$url = substr($url, 0, $position);
		}
		return $url . (str_contains($url, '?') ? '&' : '?') . http_build_query($params) . $fragment;
	}

	/** A configuration value as string, possibly overridden by environment variables e.g. `OIDC_CLIENT_SECRET`. */
	private static function config(string $key, string $default = ''): string {
		$conf = FreshRSS_Context::systemConf()->oidc;
		$conf = is_array($conf) ? $conf : [];
		$value = $conf[$key] ?? null;
		// Booleans are kept distinct from an empty/unset value, e.g. `auto_register` false vs. "use the parent setting"
		if (is_bool($value)) {
			$value = $value ? '1' : '0';
		} elseif (is_string($value) || is_int($value)) {
			$value = (string)$value;
		} else {
			$value = '';
		}
		$value = $value !== '' ? $value : $default;
		$env = getenv('OIDC_' . strtoupper($key));
		return is_string($env) && $env !== '' ? $env : $value;
	}

	/** @param array<string,mixed> $document */
	private static function metaString(array $document, string $key): string {
		return is_string($document[$key] ?? null) ? $document[$key] : '';
	}

	/** @param array<string,mixed> $document
	 * @return array<string> */
	private static function metaArray(array $document, string $key): array {
		$methods = $document[$key] ?? null;
		if (!is_array($methods)) {
			return [];
		}
		return array_values(array_filter($methods, 'is_string'));
	}

	/** Whether a provider URL uses a scheme that is refused unless `allow_insecure_http` is enabled. */
	private static function isInsecureUrl(string $url): bool {
		if ($url === '') {
			return false;
		}
		$parts = parse_url($url);
		if (!is_array($parts)) {
			return true;
		}
		$scheme = strtolower(is_string($parts['scheme'] ?? null) ? $parts['scheme'] : '');
		if ($scheme === 'https') {
			return false;
		}
		if ($scheme !== 'http') {
			return true;
		}
		// Plain HTTP is tolerated for loopback addresses, e.g. a local development provider
		$host = strtolower(is_string($parts['host'] ?? null) ? $parts['host'] : '');
		if (in_array($host, ['localhost', '127.0.0.1', '[::1]', '::1'], true)) {
			return false;
		}
		return filter_var(self::config('allow_insecure_http'), FILTER_VALIDATE_BOOLEAN) !== true;
	}

	/** Force certificate verification, even if the global feed `curl_options` disable it,
	 * and refuse redirections, which could send secrets elsewhere, or bypass `isInsecureUrl()`.
	 * @return array<int,bool|int> */
	private static function tlsOptions(): array {
		return [CURLOPT_SSL_VERIFYPEER => true, CURLOPT_SSL_VERIFYHOST => 2, CURLOPT_MAXREDIRS => 0];
	}

	/** Single-line, bounded excerpt of a request/provider value for logging. */
	private static function logValue(string $value): string {
		$sanitized = preg_replace('/[\x00-\x1F\x7F]+/', ' ', $value) ?? '';
		return mb_substr(trim($sanitized), 0, 300);
	}

	/** @return array<string,array<string,mixed>> */
	private static function pendingFlows(): array {
		$raw = Minz_Session::paramString('oidc_pending');
		$decoded = $raw === '' ? null : json_decode($raw, true);
		if (!is_array($decoded)) {
			return [];
		}
		$flows = [];
		foreach ($decoded as $state => $flow) {
			if (is_array($flow)) {
				// A JSON object key made only of digits is decoded as an integer
				/** @var array<string,mixed> $flow */
				$flows[(string)$state] = $flow;
			}
		}
		return $flows;
	}

	/** @param array<string,array<string,mixed>> $flows */
	private static function savePendingFlows(array $flows): void {
		if ($flows === []) {
			Minz_Session::_param('oidc_pending', false);
			return;
		}
		$encoded = json_encode($flows, JSON_INVALID_UTF8_SUBSTITUTE);
		Minz_Session::_param('oidc_pending', $encoded !== false ? $encoded : '');
	}
}
