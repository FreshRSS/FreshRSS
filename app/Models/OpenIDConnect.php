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

	/** @var array<string,mixed>|null */
	private static ?array $metadata = null;

	/**
	 * Complete the OAuth2 callback, forwarded by `./oidc/` when the current request is one, which always exits,
	 * by redirecting to the page initially accessed, or with an error page.
	 */
	public static function handleCallback(): void {
		$error = $_GET['oidc_error'] ?? null;
		if (is_string($error) && $error !== '') {
			Minz_Log::warning('OpenID Connect: ' . $error .
				(is_string($_GET['oidc_error_description'] ?? null) ? ': ' . $_GET['oidc_error_description'] : ''));
			Minz_Error::error(403, ['error' => ['OpenID Connect: the provider refused the authentication. Check the FreshRSS logs.']]);
		}
		if (is_string($_GET['oidc_code'] ?? null) && is_string($_GET['oidc_state'] ?? null)) {
			self::completeCallback($_GET['oidc_code'], $_GET['oidc_state']);
		}
	}

	/**
	 * User name authenticated by the identity provider in this session, or the empty string, without side effect.
	 * This identity is kept even when FreshRSS refuses access, to avoid redirection loops with the provider.
	 */
	public static function sessionUser(): string {
		$maxDuration = (int)self::config('session_max_duration', '28800');
		if ($maxDuration > 0 && Minz_Session::paramInt('oidc_login_time') < time() - $maxDuration) {
			return '';
		}
		return Minz_Session::paramString('oidc_user');
	}

	/** Forget the identity provider session and any pending authentication, e.g. at logout. */
	public static function clearSession(): void {
		Minz_Session::_params([
			'oidc_user' => false,
			'oidc_sub' => false,
			'oidc_email' => false,
			'oidc_id_token' => false,
			'oidc_login_time' => false,
			'oidc_state' => false,
			'oidc_nonce' => false,
			'oidc_verifier' => false,
			'oidc_after' => false,
			'oidc_reauth' => false,
		]);
	}

	/** URL to log out at the provider, or the empty string when it does not support it. To be called while logged in. */
	public static function endSessionUrl(): string {
		// Provider logout, i.e. the identity provider's `end_session_endpoint`, mainly for providers
		// such as Authelia not publishing it, and taking precedence over the discovered endpoint.
		$url = self::config('provider_end_session_endpoint');
		if ($url === '' && ($metadata = self::metadata()) !== null) {
			$url = self::metaString($metadata, 'end_session_endpoint');
		}
		if ($url === '') {
			return '';
		}
		$params = ['post_logout_redirect_uri' => Minz_Request::guessBaseUrl() . '/'];
		if (($idToken = Minz_Session::paramString('oidc_id_token')) !== '') {
			$params['id_token_hint'] = $idToken;
		}
		return $url . (str_contains($url, '?') ? '&' : '?') . http_build_query($params);
	}

	/**
	 * Trust the `state` request parameter of the OAuth2 callback, exchange the `code`
	 * for tokens, validate the returned ID token, then save the identity in session.
	 * Always exits: by redirecting to the page initially accessed with OIDC, or with an error page.
	 */
	private static function completeCallback(string $code, string $state): void {
		$metadata = self::metadata();
		if ($metadata === null) {
			Minz_Error::error(500, ['error' => ['OpenID Connect: invalid provider configuration. Check the FreshRSS logs.']]);
			exit;
		}
		$after = Minz_Session::paramString('oidc_after');
		$expectedNonce = Minz_Session::paramString('oidc_nonce');
		$verifier = Minz_Session::paramString('oidc_verifier');
		$reauthTime = Minz_Session::paramInt('oidc_reauth');
		if (!hash_equals(Minz_Session::paramString('oidc_state'), $state) ||
				$expectedNonce === '' || $verifier === '') {
			// E.g. expired session, or forged callback: the normal login flow will restart if needed
			Minz_Log::warning('OpenID Connect: invalid state in callback.');
			self::redirectAfter('');
		}
		// The callback parameters must be used only once
		Minz_Session::_params([
			'oidc_state' => false,
			'oidc_nonce' => false,
			'oidc_verifier' => false,
			'oidc_after' => false,
			'oidc_reauth' => false,
		]);

		$tokens = self::tokenRequest(self::metaString($metadata, 'token_endpoint'), self::metaArray($metadata, 'token_methods'), $code, $verifier);
		$idToken = is_string($tokens['id_token'] ?? null) ? $tokens['id_token'] : '';
		if ($idToken === '') {
			Minz_Error::error(403, ['error' => ['OpenID Connect: unable to exchange the authorization code. Check the FreshRSS logs.']]);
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
		}
		$emailVerified = filter_var($claims['email_verified'] ?? true, FILTER_VALIDATE_BOOLEAN);
		$email = is_string($claims[$emailClaim] ?? null) && $emailVerified ? $claims[$emailClaim] : '';

		$params = [
			'oidc_user' => $username,
			'oidc_sub' => $sub,
			'oidc_email' => $email,
			'oidc_id_token' => $idToken,
			'oidc_login_time' => time(),
		];
		if ($reauthTime > 0) {
			if (!hash_equals(Minz_Session::paramString('oidc_sub'), $sub)) {
				Minz_Log::warning('OpenID Connect: re-authentication as another user.');
				Minz_Error::error(403, ['error' => ['OpenID Connect: the re-authentication must be done with the same user.']]);
			}
			// Required when `max_age` is requested: https://openid.net/specs/openid-connect-core-1_0.html#IDToken
			$authTime = is_numeric($claims['auth_time'] ?? null) ? (int)$claims['auth_time'] : 0;
			if ($authTime < $reauthTime - self::LEEWAY) {
				Minz_Log::warning('OpenID Connect: the provider did not confirm a new authentication (`auth_time`).');
				Minz_Error::error(403, ['error' => ['OpenID Connect: the provider did not confirm the re-authentication. ' .
					'Check the FreshRSS logs, or disable `reauth_required`.']]);
			}
			$params['lastReauth'] = time();
			$params['lastReauthUser'] = $username;
		}
		try {
			// Like after a form login, but keep a non-authenticated old session for concurrent requests
			Minz_Session::regenerateID('FreshRSS', delete_old_session: $reauthTime > 0);
		} catch (RuntimeException $e) {
			Minz_Log::error('OpenID Connect: session could not be regenerated: ' . $e->getMessage());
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
		$state = bin2hex(random_bytes(32));
		$nonce = bin2hex(random_bytes(32));
		$verifier = rtrim(strtr(base64_encode(random_bytes(64)), '+/', '-_'), '=');
		$requestUri = $_SERVER['REQUEST_URI'] ?? null;
		Minz_Session::_params([
			'oidc_state' => $state,
			'oidc_nonce' => $nonce,
			'oidc_verifier' => $verifier,
			'oidc_after' => self::sanitizeAfter(is_string($requestUri) ? $requestUri : ''),
			'oidc_reauth' => $reauth ? time() : false,
		]);
		$params = [
			'response_type' => 'code',
			'client_id' => self::config('client_id'),
			'redirect_uri' => self::redirectUri(),
			// Compatibility with : as separator instead of space
			'scope' => str_replace(':', ' ', self::config('scopes', 'openid')),
			'state' => $state,
			'nonce' => $nonce,
			'code_challenge' => self::codeChallenge($verifier),
			'code_challenge_method' => 'S256',
		];
		if ($reauth) {
			$params['prompt'] = 'login';
			$params['max_age'] = 0;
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
		$response = FreshRSS_http_Util::httpGet($url, null, 'json');
		if ($response['fail'] || $response['status'] !== 200) {
			Minz_Log::warning('OpenID Connect: unable to fetch the provider configuration (status ' . $response['status'] . ').');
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
				throw new UnexpectedValueException('Unauthorised ID token algorithm');
			}
			$keys = self::familyKeys($jwks, $algorithm);
			$single = array_values($keys)[0] ?? null;
			$kid = is_array($header) && is_string($header['kid'] ?? null) ? $header['kid'] : null;
			$key = $kid === null && $single !== null ? $single : $keys;
			JWT::$leeway = self::LEEWAY;
			$payload = JWT::decode($idToken, $key);
		} catch (Throwable $e) {
			Minz_Log::warning('OpenID Connect: invalid ID token (' . $e::class . ').');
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
		if (is_array($aud)) {
			// Audiences and this client present as the authorised party `azp`
			if (!in_array($clientId, $aud, true) ||
					!hash_equals($clientId, is_string($claims['azp'] ?? null) ? $claims['azp'] : '')) {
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
	 * @param array<string,mixed> $jwks
	 * @return array<string, Firebase\JWT\Key>
	 */
	private static function familyKeys(array $jwks, string $algorithm): array {
		$kty = str_starts_with($algorithm, 'RS') ? 'RSA' :
			(str_starts_with($algorithm, 'ES') ? 'EC' : '');
		if ($kty === '') {
			throw new UnexpectedValueException('Unsupported algorithm family');
		}
		$keys = [];
		foreach (is_array($jwks['keys'] ?? null) ? $jwks['keys'] : [] as $i => $jwk) {
			if (is_array($jwk) && ($jwk['kty'] ?? '') === $kty) {
				$keys[is_string($jwk['kid'] ?? null) ? $jwk['kid'] : (string) $i] = $jwk;
			}
		}
		if ($keys === []) {
			throw new UnexpectedValueException('No suitable signing key');
		}
		return JWK::parseKeySet(['keys' => $keys], $algorithm);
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
				preg_match('/[\r\n\t\\\\]/', $url) === 1) {
			return '';
		}
		return $url;
	}

	/**
	 * Authorisation code exchange, by POST, with client secret in the HTTP Basic header,
	 * or in the body for the few providers only supporting `client_secret_post`.
	 * @param array<string> $tokenMethods
	 * @return array<string,mixed>|null
	 */
	private static function tokenRequest(string $tokenEndpoint, array $tokenMethods, string $code, string $verifier): ?array {
		if ($tokenEndpoint === '') {
			return null;
		}
		$body = [
			'grant_type' => 'authorization_code',
			'code' => $code,
			'redirect_uri' => self::redirectUri(),
			'code_verifier' => $verifier,
		];
		$clientId = self::config('client_id');
		if (in_array('client_secret_post', $tokenMethods, true) && !in_array('client_secret_basic', $tokenMethods, true)) {
			$body['client_id'] = $clientId;
			$body['client_secret'] = self::config('client_secret');
			$curlOptions = [];
		} else {
			$curlOptions = [CURLOPT_USERPWD => $clientId . ':' . self::config('client_secret')];
		}
		$response = FreshRSS_http_Util::httpGet($tokenEndpoint, null, 'json', [], $curlOptions + [
			CURLOPT_POST => true,
			CURLOPT_POSTFIELDS => http_build_query($body),
		]);
		if ($response['fail'] || $response['status'] !== 200) {
			$tokens = json_decode($response['body'], true);
			Minz_Log::warning('OpenID Connect: token request failed (status ' . $response['status'] . ')' .
				(is_array($tokens) && is_string($tokens['error'] ?? null) ? ': ' . $tokens['error'] : '') . '.');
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
		$response = FreshRSS_http_Util::httpGet($endpoint, null, 'json', [], [
			CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $accessToken],
		]);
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

	/** `redirect_uri` gained from the configured base URL, unless overridden. */
	private static function redirectUri(): string {
		$redirectUri = self::config('redirect_uri');
		return $redirectUri !== '' ? $redirectUri : Minz_Request::getBaseUrl() . '/i/oidc/';
	}

	/** Send the browser to a redirect to a provider URL, or to a local path, and exit. */
	/** @param array<string,mixed> $params */
	private static function redirectAndExit(string $url, array $params = []): void {
		if ($params !== []) {
			$url .= (str_contains($url, '?') ? '&' : '?') . http_build_query($params);
		}
		header('Location: ' . $url, response_code: 302);
		exit;
	}

	private static function redirectAfter(string $after): void {
		if (self::sanitizeAfter($after) === '') {
			$after = Minz_Request::guessBaseUrl() . '/';
		}
		self::redirectAndExit($after);
	}

	/** A configuration value as string, possibly overridden by environment variables e.g. `OIDC_CLIENT_SECRET`. */
	private static function config(string $key, string $default = ''): string {
		$conf = FreshRSS_Context::systemConf()->oidc;
		$conf = is_array($conf) ? $conf : [];
		$value = is_string($conf[$key] ?? null) || is_int($conf[$key] ?? null) ? (string)$conf[$key] : '';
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
}
