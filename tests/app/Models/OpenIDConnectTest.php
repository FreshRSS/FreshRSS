<?php
declare(strict_types=1);

use Firebase\JWT\JWT;

final class OpenIDConnectTest extends \PHPUnit\Framework\TestCase {
	private const ISSUER = 'https://id.example.net';
	private const CLIENT_ID = 'freshrss-client';
	private const NONCE = 'auth-nonce';
	private const KID = 'test-signing-key';

	/** @var array{pem: string, jwk: array<string,mixed>}|null */
	private static ?array $rsaKeys = null;

	public function testPkceCodeChallenge(): void {
		self::assertSame('E9Melhoa2OwvFrEMTJguCHaoeK1t8URWbuGJSstw-cM',
			FreshRSS_OpenIDConnect::codeChallenge('dBjftJeZ4CVP-mB92K27uhbUJU1p1r_wW1gFWFOEjXk'));
	}

	public function testRedirectUriForHost(): void {
		$redirectUris = ['https://freshrss.example.net/i/oidc/', 'http://192.168.1.10:8080/i/oidc/'];
		// The callback URL matches the browsed address, with or without its default port, and in any case
		self::assertSame($redirectUris[0], FreshRSS_OpenIDConnect::redirectUriForHost($redirectUris, 'freshrss.example.net'));
		self::assertSame($redirectUris[0], FreshRSS_OpenIDConnect::redirectUriForHost($redirectUris, 'FreshRSS.example.net:443'));
		self::assertSame($redirectUris[1], FreshRSS_OpenIDConnect::redirectUriForHost($redirectUris, '192.168.1.10:8080'));
		// A non-default port is part of the address
		self::assertSame('https://a.example.net:8443/i/oidc/',
			FreshRSS_OpenIDConnect::redirectUriForHost(['https://a.example.net/i/oidc/', 'https://a.example.net:8443/i/oidc/'], 'a.example.net:8443'));
		// The list order provides the fallback
		self::assertSame($redirectUris[0], FreshRSS_OpenIDConnect::redirectUriForHost($redirectUris, 'other.example.net'));
		self::assertSame($redirectUris[0], FreshRSS_OpenIDConnect::redirectUriForHost($redirectUris, ''));
	}

	public function testSanitizeAfterAcceptsLocalPaths(): void {
		$kept = ['/a/b', '/a/b#frag', '/a/b?x=1&y=2', '/a//b'];
		foreach ($kept as $url) {
			self::assertSame($url, FreshRSS_OpenIDConnect::sanitizeAfter($url), var_export($url, true));
		}
	}

	public function testSanitizeAfterRefusesUrls(): void {
		$refused = ['', 'a/b', 'a/b#frag', '//evil', '/\\evil', 'http://www.example.net/', "/a\rb", "/a\nb", "/a\tb", "/a\x00b"];
		foreach ($refused as $url) {
			self::assertSame('', FreshRSS_OpenIDConnect::sanitizeAfter($url), var_export($url, true));
		}
	}

	public function testValidateIdTokenRefusesNonNumericTimestamps(): void {
		$claims = self::claims();
		foreach ([['exp' => 'soon'], ['iat' => ''], ['exp' => null], ['iat' => null]] as $variant) {
			$claims2 = array_merge($claims, $variant);
			$token = self::rawToken($claims2, self::KID, self::rsaKeys()['pem']);
			self::assertNull(FreshRSS_OpenIDConnect::validateIdToken($token,
				['keys' => [self::rsaKeys()['jwk']]], self::ISSUER, self::CLIENT_ID, self::NONCE), var_export($variant, true));
		}
	}

	/** Build a signed token, bypassing the php-jwt encode-time claim checks.
	 * @param array<string,mixed> $claims */
	private static function rawToken(array $claims, string $kid, string $pem): string {
		$segments = [
			JWT::urlsafeB64Encode((string) json_encode(['typ' => 'JWT', 'alg' => 'RS256', 'kid' => $kid])),
			JWT::urlsafeB64Encode((string) json_encode($claims)),
		];
		$signature = JWT::sign(implode('.', $segments), $pem, 'RS256');
		self::assertIsString($signature);
		return implode('.', [$segments[0], $segments[1], JWT::urlsafeB64Encode($signature)]);
	}

	public function testValidateIdTokenAcceptsValidClaims(): void {
		$rsa = self::rsaKeys();
		self::assertIsArray(FreshRSS_OpenIDConnect::validateIdToken(
			JWT::encode(self::claims(), $rsa['pem'], 'RS256', self::KID),
			['keys' => [$rsa['jwk']]],
			self::ISSUER, self::CLIENT_ID, self::NONCE));
		// Tolerate a small clock skew with the provider
		self::assertIsArray(FreshRSS_OpenIDConnect::validateIdToken(
			JWT::encode(array_merge(self::claims(), ['iat' => time() + 30, 'exp' => time() - 30]), $rsa['pem'], 'RS256', self::KID),
			['keys' => [$rsa['jwk']]],
			self::ISSUER, self::CLIENT_ID, self::NONCE));
	}

	public function testValidateIdTokenAcceptsSeveralAudiencesWithAzp(): void {
		$rsa = self::rsaKeys();
		self::assertIsArray(FreshRSS_OpenIDConnect::validateIdToken(
			JWT::encode(array_merge(self::claims(),
				['aud' => ['other-client', self::CLIENT_ID], 'azp' => self::CLIENT_ID]), $rsa['pem'], 'RS256', self::KID),
			['keys' => [$rsa['jwk']]],
			self::ISSUER, self::CLIENT_ID, self::NONCE));
	}

	public function testValidateIdTokenAcceptsSingleAudienceArray(): void {
		$rsa = self::rsaKeys();
		foreach ([['aud' => [self::CLIENT_ID]], ['aud' => [self::CLIENT_ID], 'azp' => self::CLIENT_ID]] as $variant) {
			self::assertIsArray(FreshRSS_OpenIDConnect::validateIdToken(
				JWT::encode(array_merge(self::claims(), $variant), $rsa['pem'], 'RS256', self::KID),
				['keys' => [$rsa['jwk']]],
				self::ISSUER, self::CLIENT_ID, self::NONCE), var_export($variant, true));
		}
	}

	public function testValidateIdTokenRefusesUnexpectedClaims(): void {
		$rsa = self::rsaKeys();
		$claims = self::claims();
		$variants = [
			['exp' => time() - 120],
			['nbf' => time() + 300],
			['iat' => time() + 300],
			['iss' => 'https://other.example.net'],
			['aud' => 'other-client'],
			['aud' => ['other-client', self::CLIENT_ID]],
			['aud' => [self::CLIENT_ID, 'other-client'], 'azp' => 'other-client'],
			['aud' => [self::CLIENT_ID], 'azp' => 'other-client'],
			['nonce' => 'other-nonce'],
			['nonce' => 4],
			['sub' => ''],
			['iss' => 4],
		];
		foreach ($variants as $variant) {
			$token = JWT::encode(array_merge($claims, $variant), $rsa['pem'], 'RS256', self::KID);
			self::assertNull(FreshRSS_OpenIDConnect::validateIdToken($token, ['keys' => [$rsa['jwk']]],
				self::ISSUER, self::CLIENT_ID, self::NONCE), var_export($variant, true));
		}
		self::assertNull(FreshRSS_OpenIDConnect::validateIdToken(
			JWT::encode(array_diff_key($claims, ['sub' => null]), $rsa['pem'], 'RS256', self::KID),
			['keys' => [$rsa['jwk']]], self::ISSUER, self::CLIENT_ID, self::NONCE));
		self::assertNull(FreshRSS_OpenIDConnect::validateIdToken(
			JWT::encode(array_diff_key($claims, ['exp' => null, 'iat' => null]), $rsa['pem'], 'RS256', self::KID),
			['keys' => [$rsa['jwk']]], self::ISSUER, self::CLIENT_ID, self::NONCE));
	}

	public function testValidateIdTokenRefusesWrongSignatureOrAlgorithm(): void {
		$claims = self::claims();
		$secret = str_repeat('s', 32);
		$octJwk = ['kty' => 'oct', 'alg' => 'HS256', 'kid' => 'hmac', 'k' => self::b64url('shhh')];
		// A symmetric key present in the set does not authenticate a symmetric token
		$jwks = ['keys' => [self::rsaKeys()['jwk'], $octJwk]];
		self::assertNull(FreshRSS_OpenIDConnect::validateIdToken(
		JWT::encode($claims, $secret, 'HS256'),
		$jwks, self::ISSUER, self::CLIENT_ID, self::NONCE), 'HMAC accepted');
		// A token from a foreign key does not pass under the same declared key `kid`
		self::assertNull(FreshRSS_OpenIDConnect::validateIdToken(
		JWT::encode($claims, self::otherRsaKeys()['pem'], 'RS256', self::KID),
		['keys' => [self::rsaKeys()['jwk']]], self::ISSUER, self::CLIENT_ID, self::NONCE), 'Foreign signature accepted');
	}

	public function testValidateIdTokenRefusesGibberish(): void {
		self::assertNull(FreshRSS_OpenIDConnect::validateIdToken('', ['keys' => []], self::ISSUER, self::CLIENT_ID, self::NONCE));
		self::assertNull(FreshRSS_OpenIDConnect::validateIdToken('ab.cd', ['keys' => []], self::ISSUER, self::CLIENT_ID, self::NONCE));
		self::assertNull(FreshRSS_OpenIDConnect::validateIdToken('not-a-token', ['keys' => []], self::ISSUER, self::CLIENT_ID, self::NONCE));
	}

	public function testValidateIdTokenAcceptsKeyWithoutKid(): void {
		$rsa = self::rsaKeys();
		self::assertIsArray(FreshRSS_OpenIDConnect::validateIdToken(
			JWT::encode(self::claims(), $rsa['pem'], 'RS256'),
			['keys' => [array_diff_key($rsa['jwk'], ['kid' => null])]],
			self::ISSUER, self::CLIENT_ID, self::NONCE));
	}

	public function testValidateIdTokenAcceptsEs256(): void {
		$ec = self::ecKeys();
		// A foreign RSA key present in the same set does not prevent filtering by key family
		self::assertIsArray(FreshRSS_OpenIDConnect::validateIdToken(
			JWT::encode(self::claims(), $ec['pem'], 'ES256', 'ec-key'),
			['keys' => [self::rsaKeys()['jwk'], $ec['jwk']]],
			self::ISSUER, self::CLIENT_ID, self::NONCE));
	}

	public function testEndSessionUrlWithConfiguration(): void {
		$systemConf = FreshRSS_Context::systemConf();
		$oldBaseUrl = $systemConf->base_url;
		$systemConf->_attribute('base_url', 'https://freshrss.example.net');
		$systemConf->_attribute('oidc', [
			'provider_end_session_endpoint' => 'https://id.example.net/logout',
		]);
		Minz_Session::init('FreshRSS', volatile: true);
		try {
			$query = [];
			parse_str((string) parse_url(FreshRSS_OpenIDConnect::endSessionUrl(), PHP_URL_QUERY), $query);
			self::assertSame('https://freshrss.example.net/i/', $query['post_logout_redirect_uri'] ?? null);
			self::assertArrayNotHasKey('id_token_hint', $query);

			Minz_Session::_param('oidc_id_token', 'id-token-value');
			$url = FreshRSS_OpenIDConnect::endSessionUrl();
			self::assertStringStartsWith('https://id.example.net/logout?', $url);
			parse_str((string) parse_url($url, PHP_URL_QUERY), $query);
			self::assertSame('id-token-value', $query['id_token_hint'] ?? null);
			self::assertSame('https://freshrss.example.net/i/', $query['post_logout_redirect_uri'] ?? null);
		} finally {
			$systemConf->_attribute('base_url', $oldBaseUrl);
		}
	}

	public function testSessionInactivityTimeoutDefaultsTo300Seconds(): void {
		Minz_Session::init('FreshRSS', volatile: true);
		Minz_Session::_params([
			'oidc_user' => 'alice',
			'oidc_login_time' => time() - 400,
			'oidc_last_seen' => time() - 400,
		]);
		// Same default as the previous Apache module
		self::assertSame('', FreshRSS_OpenIDConnect::sessionUser());

		FreshRSS_Context::systemConf()->_attribute('oidc', ['session_inactivity_timeout' => 0]);
		self::assertSame('alice', FreshRSS_OpenIDConnect::sessionUser());
	}

	public function testActivityIsRecordedWithShortInactivityTimeout(): void {
		FreshRSS_Context::systemConf()->_attribute('oidc', ['session_inactivity_timeout' => 60]);
		Minz_Session::init('FreshRSS', volatile: true);
		Minz_Session::_params([
			'oidc_user' => 'alice',
			'oidc_login_time' => time() - 50,
			'oidc_last_seen' => time() - 50,
		]);
		self::assertSame('alice', FreshRSS_OpenIDConnect::sessionUser());
		self::assertGreaterThanOrEqual(time() - 1, Minz_Session::paramInt('oidc_last_seen'));
	}

	/** @return array<string,mixed> */
	private static function claims(): array {
		return [
			'iss' => self::ISSUER,
			'aud' => self::CLIENT_ID,
			'nonce' => self::NONCE,
			'sub' => 'alice',
			'exp' => time() + 300,
			'iat' => time(),
		];
	}

	/** @return array{pem: string, jwk: array<string,mixed>} */
	private static function rsaKeys(): array {
		if (self::$rsaKeys === null) {
			self::$rsaKeys = self::generateRsaKeys(self::KID);
		}
		return self::$rsaKeys;
	}

	/** @return array{pem: string, jwk: array<string,mixed>} */
	private static function otherRsaKeys(): array {
		return self::generateRsaKeys('other-key');
	}

	/** @return array{pem: string, jwk: array<string,mixed>} */
	private static function generateRsaKeys(string $id): array {
		$pem = self::opensslKey(['private_key_bits' => 2048]);
		$private = openssl_pkey_get_private($pem);
		if ($private === false) {
			self::fail('Unable to read the generated private key.');
		}
		$details = openssl_pkey_get_details($private);
		if ($details === false) {
			self::fail('Unable to read the details of the generated key.');
		}
		$rsa = $details['rsa'] ?? null;
		if (!is_array($rsa)) {
			self::fail('No RSA details for the generated key.');
		}
		self::assertIsString($rsa['n']);
		self::assertIsString($rsa['e']);
		return [
			'pem' => $pem,
			'jwk' => [
				'kty' => 'RSA',
				'alg' => 'RS256',
				'use' => 'sig',
				'kid' => $id,
				'n' => self::b64url($rsa['n']),
				'e' => self::b64url($rsa['e']),
			],
		];
	}

	/** @return array{pem: string, jwk: array<string,mixed>} */
	private static function ecKeys(): array {
		$pem = self::opensslKey(['curve_name' => 'prime256v1', 'private_key_type' => OPENSSL_KEYTYPE_EC]);
		$private = openssl_pkey_get_private($pem);
		if ($private === false) {
			self::fail('Unable to read the generated private key.');
		}
		$details = openssl_pkey_get_details($private);
		if ($details === false) {
			self::fail('Unable to read the details of the generated key.');
		}
		$ec = $details['ec'] ?? null;
		if (!is_array($ec)) {
			self::fail('No EC details for the generated key.');
		}
		self::assertIsString($ec['x']);
		self::assertIsString($ec['y']);
		return [
			'pem' => $pem,
			'jwk' => [
				'kty' => 'EC',
				'alg' => 'ES256',
				'use' => 'sig',
				'kid' => 'ec-key',
				'crv' => 'P-256',
				'x' => self::b64url(str_pad($ec['x'], 32, "\0", STR_PAD_LEFT)),
				'y' => self::b64url(str_pad($ec['y'], 32, "\0", STR_PAD_LEFT)),
			],
		];
	}

	/** @param array<string,mixed> $args */
	private static function opensslKey(array $args): string {
		if (!function_exists('openssl_pkey_new')) {
			self::markTestSkipped('Requires the OpenSSL extension');
		}
		$key = openssl_pkey_new($args);
		self::assertNotFalse($key);
		self::assertTrue(openssl_pkey_export($key, $pem));
		self::assertIsString($pem);
		return $pem;
	}

	private static function b64url(string $bytes): string {
		return rtrim(strtr(base64_encode($bytes), '+/', '-_'), '=');
	}
}
