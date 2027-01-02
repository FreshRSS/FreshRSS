<?php
declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;

final class httpUtilTest extends \PHPUnit\Framework\TestCase {

	#[DataProvider('provideUrlsIgnoringHttps')]
	public function test_compareUrlIgnoringHttps(string $url1, string $url2, bool $expected): void {
		self::assertSame($expected, FreshRSS_http_Util::compareUrlIgnoringHttps($url1, $url2) === 0);
	}

	#[DataProvider('provideCurlProxyValues')]
	public function test_sanitizeCurlParamsRejectsMalformedProxy(string $proxy, bool $shouldSurvive): void {
		$sanitized = FreshRSS_http_Util::sanitizeCurlParams([CURLOPT_PROXY => $proxy, CURLOPT_PROXYTYPE => CURLPROXY_HTTP]);
		if ($shouldSurvive) {
			self::assertSame($proxy, $sanitized[CURLOPT_PROXY] ?? null);
		} else {
			self::assertArrayNotHasKey(CURLOPT_PROXY, $sanitized);
		}
	}

	/** @return array<string,array{string,bool}> */
	public static function provideCurlProxyValues(): array {
		return [
			// A second `://` would otherwise be reduced by a greedy scheme-strip to this
			// trailing "decoy" host for the allowlist/DNS-pinning check, while cURL still
			// received the original, unstripped value as CURLOPT_PROXY.
			'rejects scheme-prefixed decoy host' => ['http://127.0.0.1:8080/://8.8.8.8', false],
			'rejects scheme-less decoy host' => ['127.0.0.1:8080/://198.51.100.10', false],
			// The scheme comes from CURLOPT_PROXYTYPE, not the value itself -- a scheme-containing
			// value is rejected outright rather than normalised.
			'rejects a value carrying its own scheme' => ['http://proxy.example.com:3128', false],
			// cURL treats "host:port/path" as a Unix domain socket for SOCKS proxies and ignores the
			// port, so an allowlisted host:port could otherwise be smuggled into connecting to an
			// arbitrary local socket.
			'rejects a SOCKS Unix-domain-socket path' => ['localhost:9050/path/to.sock', false],
			// Certain characters complicate normalizing of proxy URLs, so they're disallowed.
			'rejects a query delimiter' => ['127.0.0.1?:6379', false],
			'rejects a fragment delimiter' => ['127.0.0.1#:6379', false],
			'rejects a query hiding a decoy host' => ['127.0.0.1?@10.0.0.1:80', false],
			'rejects a fragment hiding a decoy host' => ['8.8.8.8#@127.0.0.1', false],
			'rejects a backslash' => ['127.0.0.1\\@8.8.8.8:80', false],
			'rejects a space' => ['127.0.0.1 :80', false],
			'rejects a tab' => ["127.0.0.1\t:80", false],
			'rejects a newline' => ["127.0.0.1\n:80", false],
			// cURL refuses a null byte with an exception
			'rejects a null byte' => ["127.0.0.1\0:80", false],
			'rejects a control character' => ["127.0.0.1\x7F:80", false],
			'accepts percent-encoded credentials' => ['user:p%3Fss%23w%40rd@proxy.example.com:3128', true],
			'accepts bare host:port' => ['127.0.0.1:8080', true],
			'accepts hostname:port' => ['proxy.example.com:3128', true],
			'accepts host:port with credentials' => ['user:pass@203.0.113.5:1080', true],
			'accepts an IPv6 proxy' => ['[::1]:8080', true],
		];
	}

	public function test_sanitizeCurlParamsRejectsTooLongProxy(): void {
		$proxy = str_repeat('a', FreshRSS_http_Util::PROXY_MAX_LENGTH - strlen('@203.0.113.5:3128')) . '@203.0.113.5:3128';
		self::assertSame($proxy, FreshRSS_http_Util::sanitizeCurlParams([CURLOPT_PROXY => $proxy])[CURLOPT_PROXY] ?? null);
		self::assertSame([], FreshRSS_http_Util::sanitizeCurlParams([CURLOPT_PROXY => 'a' . $proxy, CURLOPT_PROXYTYPE => CURLPROXY_HTTP]));
	}

	/** A proxy refused by cURL (here too long for libcurl) must cancel the request, instead of connecting directly to the URL. */
	public function test_httpGetFailsWhenCurlRefusesTheProxy(): void {
		$server = stream_socket_server('tcp://127.0.0.1:0');
		self::assertIsResource($server);
		$address = stream_socket_get_name($server, false);
		self::assertIsString($address);
		putenv('INTERNAL_HOST_ALLOWLIST=' . $address);	// The URL itself would be allowed, to detect a direct connection
		FreshRSS_Context::initSystem(reload: true);
		try {
			$result = FreshRSS_http_Util::httpGet('http://' . $address . '/feed.xml', attributes: ['timeout' => 2],
				curl_options: [CURLOPT_PROXY => str_repeat('a', 8_000_001) . '@1.1.1.1:3128']);
			self::assertSame(-500, $result['status']);
			self::assertSame('cURL refused an option', $result['error']);
			self::assertFalse(@stream_socket_accept($server, 0), 'Direct connection to the URL');
		} finally {
			putenv('INTERNAL_HOST_ALLOWLIST');
			fclose($server);
		}
	}

	/** @return list<array{int}> */
	public static function provideDisabledProxyTypes(): array {
		return [[-1], [3]];	// NONE, and its legacy value
	}

	/**
	 * A proxy disabled for a feed (a type that cURL refuses) must not cancel the request,
	 * nor drop the other options of the feed: the request goes without proxy.
	 */
	#[DataProvider('provideDisabledProxyTypes')]
	public function test_httpGetWithProxyDisabledForTheFeed(int $proxyType): void {
		$server = stream_socket_server('tcp://127.0.0.1:0');
		self::assertIsResource($server);
		$address = stream_socket_get_name($server, false);
		self::assertIsString($address);
		putenv('INTERNAL_HOST_ALLOWLIST=' . $address);
		FreshRSS_Context::initSystem(reload: true);
		try {
			$result = FreshRSS_http_Util::httpGet('http://' . $address . '/feed.xml', attributes: ['timeout' => 1, 'curl_params' => [
				CURLOPT_PROXYTYPE => $proxyType, CURLOPT_PROXY => '192.0.2.1:3128', CURLOPT_USERAGENT => 'Test agent',
			]]);
			self::assertNotSame('cURL refused an option', $result['error']);
			$client = @stream_socket_accept($server, 0);
			self::assertNotFalse($client, 'No direct connection to the URL');
			$request = (string)fread($client, 8192);
			fclose($client);
			self::assertStringContainsString("GET /feed.xml HTTP/1.1\r\n", $request);
			self::assertStringContainsString("\r\nUser-Agent: Test agent\r\n", $request);
		} finally {
			putenv('INTERNAL_HOST_ALLOWLIST');
			fclose($server);
		}
	}

	/**
	 * When cURL connects to another address than the one checked and pinned (here because of an option of the system),
	 * the request must not be sent, unless that address is in the allowlist.
	 */
	public function test_httpGetChecksTheConnectedAddress(): void {
		if (!defined('CURLOPT_PREREQFUNCTION')) {
			self::markTestSkipped('PHP 8.4+ with cURL 7.80+ is required');
		}
		$server = stream_socket_server('tcp://127.0.0.1:0');
		self::assertIsResource($server);
		$address = stream_socket_get_name($server, false);
		self::assertIsString($address);
		$resolveOk = new ReflectionProperty(FreshRSS_http_Util::class, 'resolve_ok');
		try {
			foreach (['' => false, $address => true] as $allowlist => $requestExpected) {
				putenv('INTERNAL_HOST_ALLOWLIST=' . $allowlist);
				FreshRSS_Context::initSystem(reload: true);
				FreshRSS_Context::systemConf()->_attribute('curl_options', [CURLOPT_CONNECT_TO => ['example.test:80:' . $address]]);
				$resolveOk->setValue(null, ['example.test' => ['192.0.66.96']]);
				$result = FreshRSS_http_Util::httpGet('http://example.test/feed.xml', attributes: ['timeout' => 1]);
				self::assertTrue($result['fail']);
				$client = @stream_socket_accept($server, 0);
				self::assertNotFalse($client, 'No connection to the other address');
				stream_set_timeout($client, 0, 100_000);
				self::assertSame($requestExpected, str_starts_with((string)fread($client, 8192), 'GET /feed.xml '));
				fclose($client);
			}
		} finally {
			putenv('INTERNAL_HOST_ALLOWLIST');
			FreshRSS_Context::initSystem(reload: true);
			fclose($server);
		}
	}

	/** A Unix socket of the system configuration is allowed: cURL gives its path instead of an IP address */
	public function test_httpGetAllowsTheUnixSocketOfTheSystem(): void {
		if (!defined('CURLOPT_PREREQFUNCTION')) {
			self::markTestSkipped('PHP 8.4+ with cURL 7.80+ is required');
		}
		$path = tempnam(sys_get_temp_dir(), 'freshrss-test-');
		self::assertIsString($path);
		unlink($path);
		$server = stream_socket_server('unix://' . $path);
		self::assertIsResource($server);
		$resolveOk = new ReflectionProperty(FreshRSS_http_Util::class, 'resolve_ok');
		try {
			FreshRSS_Context::initSystem(reload: true);
			FreshRSS_Context::systemConf()->_attribute('curl_options', [CURLOPT_UNIX_SOCKET_PATH => $path]);
			$resolveOk->setValue(null, ['example.test' => ['192.0.66.96']]);
			FreshRSS_http_Util::httpGet('http://example.test/feed.xml', attributes: ['timeout' => 1]);
			$client = @stream_socket_accept($server, 0);
			self::assertNotFalse($client, 'No connection to the Unix socket');
			stream_set_timeout($client, 0, 100_000);
			self::assertStringStartsWith('GET /feed.xml ', (string)fread($client, 8192));
			fclose($client);
		} finally {
			FreshRSS_Context::initSystem(reload: true);
			fclose($server);
			unlink($path);
		}
	}

	/** @return list<array{string}> */
	public static function provideInternationalizedHosts(): array {
		return [['bücher.example'], ['b%C3%BCcher.example']];	// The second form is the one of the links given by SimplePie
	}

	/** An internationalized host must be converted to Punycode before it is checked and pinned, instead of being refused. */
	#[DataProvider('provideInternationalizedHosts')]
	public function test_httpGetConvertsInternationalizedHost(string $host): void {
		if (!function_exists('idn_to_ascii')) {
			self::markTestSkipped('The intl extension is required');
		}
		$server = stream_socket_server('tcp://127.0.0.1:0');
		self::assertIsResource($server);
		$address = stream_socket_get_name($server, false);
		self::assertIsString($address);
		$port = substr($address, strlen('127.0.0.1:'));
		putenv('INTERNAL_HOST_ALLOWLIST=' . $address);
		FreshRSS_Context::initSystem(reload: true);
		$resolveOk = new ReflectionProperty(FreshRSS_http_Util::class, 'resolve_ok');
		$resolveOk->setValue(null, ['xn--bcher-kva.example' => ['127.0.0.1']]);
		try {
			FreshRSS_http_Util::httpGet("http://$host:$port/feed.xml", attributes: ['timeout' => 1]);
			$client = @stream_socket_accept($server, 0);
			self::assertNotFalse($client, 'No connection to the pinned address');
			self::assertStringContainsString("\r\nHost: xn--bcher-kva.example:$port\r\n", (string)fread($client, 8192));
			fclose($client);
		} finally {
			putenv('INTERNAL_HOST_ALLOWLIST');
			fclose($server);
		}
	}

	/** @return array<string,array{string}> */
	public static function provideFailingRedirects(): array {
		return [
			'redirect loop' => ["Location: /feed.xml\r\n"],
			'not a remote URL' => ["Location: file:///etc/passwd\r\n"],
			'no location' => [''],
		];
	}

	/** A redirect that is not followed must be a failure, instead of returning the body of the redirect response as content. */
	#[DataProvider('provideFailingRedirects')]
	public function test_httpGetFailsWhenRedirectIsNotFollowed(string $locationHeader): void {
		$server = proc_open([PHP_BINARY, '-r', '$server = stream_socket_server("tcp://127.0.0.1:0");
			echo stream_socket_get_name($server, false), "\n";
			while ($client = @stream_socket_accept($server, 5)) {
				fread($client, 8192);
				fwrite($client, "HTTP/1.1 302 Found\r\n" . $argv[1] . "Content-Length: 5\r\nConnection: close\r\n\r\nMoved");
				fclose($client);
			}', $locationHeader], [1 => ['pipe', 'w']], $pipes);
		self::assertIsResource($server);
		$address = trim((string)fgets($pipes[1]));
		putenv('INTERNAL_HOST_ALLOWLIST=' . $address);
		FreshRSS_Context::initSystem(reload: true);
		try {
			$result = FreshRSS_http_Util::httpGet('http://' . $address . '/feed.xml', attributes: ['timeout' => 2]);
			self::assertSame(302, $result['status']);
			self::assertTrue($result['fail']);
			self::assertSame('', $result['body']);
		} finally {
			putenv('INTERNAL_HOST_ALLOWLIST');
			proc_terminate($server);
			proc_close($server);
		}
	}

	/** @return Traversable<string,array{0:string,1:string,2:string,3?:string}> */
	public static function provideTextEncoding(): Traversable {
		$utf8BOM = "\xEF\xBB\xBF";
		$reference = "PLAIN TEXT\n<?php\n\$html = '<meta charset=\"UTF-8\" />';";	// Example inspired by FreshRSS update server response
		yield 'ASCII text response with US-ASCII charset' => ['text/plain; charset=US-ASCII', $reference, $reference, 'text'];
		yield 'ASCII text response with HTTP UTF-8 charset' => ['text/plain; charset=utf-8', $reference, $utf8BOM . $reference, 'text'];
		yield 'ASCII text response without any HTTP charset' => ['text/plain', $reference, $reference, 'text'];
		yield 'ISO text response with HTTP ISO charset' => ['text/plain; charset=iso-8859-1', "\xE9t\xE9", $utf8BOM . 'été', 'text'];
		yield 'ISO text response with HTML ISO charset' => ['text/html', "<meta charset=\"windows-1251\"><p>\xCF\xF0\xE8", $utf8BOM . '<p>При', 'text'];
		yield 'UTF-8 HTML response with HTTP UTF-8 charset' =>
			['text/plain; charset=utf-8', 'Cafe 3-2', $utf8BOM . "<pre class=\"text-plain\">Cafe 3-2</pre>", 'html'];
	}

	#[DataProvider('provideTextEncoding')]
	public function test_httpGetTextEncoding(string $contentType, string $text, string $expected, string $type = 'text'): void {
		$serverCode = <<<'PHP'
			$socket = stream_socket_server('tcp://127.0.0.1:0');
			echo stream_socket_get_name($socket, false), "\n";
			$client = stream_socket_accept($socket, 5);
			fread($client, 8192);
			fwrite($client, "HTTP/1.1 200 OK\r\nContent-Type: $argv[1]\r\nConnection: close\r\n\r\n$argv[2]");
		PHP;
		$server = proc_open([PHP_BINARY, '-r', $serverCode, $contentType, $text], [1 => ['pipe', 'w']], $pipes);
		self::assertIsResource($server);
		$address = trim((string)fgets($pipes[1]));
		putenv('INTERNAL_HOST_ALLOWLIST=' . $address);
		FreshRSS_Context::initSystem(reload: true);
		try {
			self::assertSame($expected, FreshRSS_http_Util::httpGet('http://' . $address . '/', type: $type, attributes: ['timeout' => 2])['body']);
		} finally {
			putenv('INTERNAL_HOST_ALLOWLIST');
			proc_terminate($server);
			proc_close($server);
		}
	}

	public function test_checkUrl_refusesTooLongUrls(): void {
		$url = 'https://example.net/?' . str_repeat('a', FreshRSS_http_Util::MAX_URL_LENGTH - 21);
		self::assertSame($url, FreshRSS_http_Util::checkUrl($url));
		self::assertFalse(FreshRSS_http_Util::checkUrl($url . 'a'));
	}

	#[DataProvider('provideHeaderLineBreaks')]
	public function test_sanitizeCurlParamsRefusesLineBreaksInHeaders(string $value): void {
		$sanitized = FreshRSS_http_Util::sanitizeCurlParams([
			CURLOPT_USERAGENT => 'Mozilla/5.0' . $value,
			CURLOPT_COOKIE => 'a=b' . $value,
			CURLOPT_HTTPHEADER => ['Accept: text/turtle', 'X-Test: a' . $value, 'Authorization: Bearer x'],
		]);
		self::assertArrayNotHasKey(CURLOPT_USERAGENT, $sanitized);
		self::assertArrayNotHasKey(CURLOPT_COOKIE, $sanitized);
		self::assertIsArray($sanitized[CURLOPT_HTTPHEADER] ?? null);
		self::assertSame(['Accept: text/turtle', 'Authorization: Bearer x'], array_values($sanitized[CURLOPT_HTTPHEADER]));
	}

	/** @return array<string,array{string}> */
	public static function provideHeaderLineBreaks(): array {
		return [
			'CRLF' => ["\r\nRemote-User: admin"],
			'LF' => ["\nX-WebAuth-User: admin"],
			'CR' => ["\rRemote-User: admin"],
			'NUL' => ["\0Remote-User: admin"],
		];
	}

	#[DataProvider('provideForbiddenHeaders')]
	public function test_sanitizeCurlParamsRemovesForbiddenHeaders(string $header): void {
		$sanitized = FreshRSS_http_Util::sanitizeCurlParams([CURLOPT_HTTPHEADER => ['Accept: text/turtle', $header, 'X-Host: example.net']]);
		self::assertIsArray($sanitized[CURLOPT_HTTPHEADER] ?? null);
		self::assertSame(['Accept: text/turtle', 'X-Host: example.net'], array_values($sanitized[CURLOPT_HTTPHEADER]));
	}

	/** @return array<string,array{string}> */
	public static function provideForbiddenHeaders(): array {
		return [
			'Remote-User' => ['Remote-User: admin'],
			'Remote_User' => ['remote_user: admin'],
			'X-WebAuth-User' => ['X-WebAuth-User: admin'],
			'Host' => ['Host: example.net'],
			'Host, lower case and space' => ['host : example.net'],
			'Host, leading space' => [' Host: example.net'],
			'Host, empty with semicolon' => ['Host;'],
			'Connection' => ['Connection: close'],
			'Keep-Alive' => ['Keep-Alive: timeout=5'],
			'Proxy-Connection' => ['Proxy-Connection: keep-alive'],
			'TE' => ['TE: trailers'],
			'Transfer-Encoding' => ['Transfer-Encoding: chunked'],
			'Upgrade' => ['Upgrade: h2c'],
			'Content-Length' => ['Content-Length: 0'],
		];
	}

	#[DataProvider('provideMaxRedirects')]
	public function test_sanitizeCurlParamsLimitsRedirects(mixed $redirects, ?int $expected): void {
		self::assertSame($expected, FreshRSS_http_Util::sanitizeCurlParams([CURLOPT_MAXREDIRS => $redirects])[CURLOPT_MAXREDIRS] ?? null);
	}

	/** @return array<string,array{mixed,int|null}> */
	public static function provideMaxRedirects(): array {
		return [
			'none' => [0, 0],
			'some' => [5, 5],
			'maximum' => [FreshRSS_http_Util::MAX_REDIRECTS, FreshRSS_http_Util::MAX_REDIRECTS],
			'too many' => [1000, FreshRSS_http_Util::MAX_REDIRECTS],
			'-1, formerly unlimited' => [-1, FreshRSS_http_Util::MAX_REDIRECTS],
			'other negative number' => [-2, FreshRSS_http_Util::MAX_REDIRECTS],
			'not an integer' => ['5', null],
		];
	}

	#[DataProvider('provideFeedTimeouts')]
	public function test_feedTimeout(mixed $timeout, int $defaultTimeout, int $expected): void {
		$limits = FreshRSS_Context::systemConf()->limits;
		$limits['timeout'] = $defaultTimeout;
		FreshRSS_Context::systemConf()->_attribute('limits', $limits);
		self::assertSame($expected, FreshRSS_http_Util::feedTimeout($timeout));
		self::assertSame(max(FreshRSS_http_Util::MAX_FEED_TIMEOUT, $defaultTimeout), FreshRSS_http_Util::maxFeedTimeout());
	}

	/** @return array<string,array{mixed,int,int}> */
	public static function provideFeedTimeouts(): array {
		return [
			'not set' => [null, 20, 0],
			'zero' => [0, 20, 0],
			'negative' => [-5, 20, 0],
			'not a number' => ['abc', 20, 0],
			'shorter than the default' => [5, 20, 5],
			'longer than the default' => [60, 20, 60],
			'numeric string' => ['60', 20, 60],
			'maximum' => [FreshRSS_http_Util::MAX_FEED_TIMEOUT, 20, FreshRSS_http_Util::MAX_FEED_TIMEOUT],
			'too long' => [86400, 20, FreshRSS_http_Util::MAX_FEED_TIMEOUT],
			'largest integer' => [PHP_INT_MAX, 20, FreshRSS_http_Util::MAX_FEED_TIMEOUT],
			'large float' => [1e30, 20, FreshRSS_http_Util::MAX_FEED_TIMEOUT],
			'longer default timeout' => [1000, 1200, 1000],
			'longer than a longer default timeout' => [86400, 1200, 1200],
		];
	}

	/**
	 * @param array<int,mixed> $feedOptions
	 */
	#[DataProvider('provideFeedProxies')]
	public function test_systemCurlOptionsKeepProxyCredentialsForTheSystemProxy(array $feedOptions, bool $withCredentials): void {
		FreshRSS_Context::systemConf()->_attribute('curl_options', [
			CURLOPT_PROXY => 'proxy.example.net:3128',
			CURLOPT_PROXYTYPE => CURLPROXY_HTTP,
			CURLOPT_PROXYUSERPWD => 'operator:secret',
			CURLOPT_PROXYHEADER => ['Proxy-Authorization: Basic ' . base64_encode('operator:secret')],
			CURLOPT_HTTPHEADER => ['X-System: 1', 'proxy-authorization : Basic ' . base64_encode('operator:secret')],
			CURLOPT_TIMEOUT => 30,
		]);
		$options = FreshRSS_http_Util::systemCurlOptions($feedOptions);
		self::assertSame($withCredentials, isset($options[CURLOPT_PROXYUSERPWD]));
		self::assertSame($withCredentials, isset($options[CURLOPT_PROXYHEADER]));
		self::assertSame($withCredentials ? ['X-System: 1', 'proxy-authorization : Basic ' . base64_encode('operator:secret')] : ['X-System: 1'],
			$options[CURLOPT_HTTPHEADER] ?? null);
		self::assertSame(30, $options[CURLOPT_TIMEOUT] ?? null);
	}

	/** @return array<string,array{array<int,mixed>,bool}> */
	public static function provideFeedProxies(): array {
		return [
			'no feed proxy' => [[], true],
			'same proxy' => [[CURLOPT_PROXY => 'proxy.example.net:3128'], true],
			'other proxy type for the system proxy' => [[CURLOPT_PROXYTYPE => CURLPROXY_SOCKS5], true],
			'other proxy' => [[CURLOPT_PROXY => 'proxy.example.org:3128', CURLOPT_PROXYTYPE => CURLPROXY_HTTP], false],
			'other port' => [[CURLOPT_PROXY => 'proxy.example.net:8080'], false],
			'same proxy with other credentials' => [[CURLOPT_PROXY => 'user:pass@proxy.example.net:3128'], false],
			'proxy disabled' => [[CURLOPT_PROXYTYPE => -1], false],
			'proxy disabled, legacy value' => [[CURLOPT_PROXYTYPE => 3], false],
			'proxy disabled, with an address' => [[CURLOPT_PROXY => 'proxy.example.net:3128', CURLOPT_PROXYTYPE => -1], false],
		];
	}

	/** The proxy of a feed must not receive the credentials of the system proxy. */
	public function test_httpGetDoesNotSendSystemProxyCredentialsToTheFeedProxy(): void {
		$server = stream_socket_server('tcp://127.0.0.1:0');
		self::assertIsResource($server);
		$address = stream_socket_get_name($server, false);
		self::assertIsString($address);
		putenv('INTERNAL_HOST_ALLOWLIST=' . $address);
		FreshRSS_Context::initSystem(reload: true);
		FreshRSS_Context::systemConf()->_attribute('curl_options', [
			CURLOPT_PROXY => '192.0.2.1:3128',
			CURLOPT_PROXYUSERPWD => 'operator:secret',
			CURLOPT_HTTPHEADER => ['X-System: 1', 'Proxy-Authorization: Basic ' . base64_encode('operator:secret')],
		]);
		try {
			FreshRSS_http_Util::httpGet('http://192.0.2.2/feed.xml', attributes: ['timeout' => 1, 'curl_params' => [CURLOPT_PROXY => $address]]);
			$client = @stream_socket_accept($server, 0);
			self::assertNotFalse($client, 'No connection to the proxy of the feed');
			$request = (string)fread($client, 8192);
			fclose($client);
			self::assertStringContainsString("GET http://192.0.2.2/feed.xml HTTP/1.1\r\n", $request);
			self::assertStringContainsString("\r\nX-System: 1\r\n", $request);
			self::assertStringNotContainsStringIgnoringCase('Proxy-Authorization', $request);
		} finally {
			putenv('INTERNAL_HOST_ALLOWLIST');
			fclose($server);
		}
	}

	/**
	 * @param array<int,mixed> $systemProxy
	 */
	#[DataProvider('provideSystemProxies')]
	public function test_systemCurlOptionsDropProxyCredentialsWhenTheProxyIsDisabled(array $systemProxy): void {
		FreshRSS_Context::systemConf()->_attribute('curl_options', $systemProxy + [CURLOPT_PROXYUSERPWD => 'operator:secret']);
		self::assertArrayHasKey(CURLOPT_PROXYUSERPWD, FreshRSS_http_Util::systemCurlOptions([]));
		self::assertArrayHasKey(CURLOPT_PROXYUSERPWD, FreshRSS_http_Util::systemCurlOptions([CURLOPT_PROXY => 'proxy.example.net:3128']));
		self::assertArrayNotHasKey(CURLOPT_PROXYUSERPWD, FreshRSS_http_Util::systemCurlOptions([CURLOPT_PROXYTYPE => -1]));
		self::assertArrayNotHasKey(CURLOPT_PROXYUSERPWD, FreshRSS_http_Util::systemCurlOptions([CURLOPT_PROXYTYPE => 3]));
	}

	/** @return array<string,array{array<int,mixed>}> */
	public static function provideSystemProxies(): array {
		return [
			'port in the address' => [[CURLOPT_PROXY => 'proxy.example.net:3128']],
			'scheme in the address' => [[CURLOPT_PROXY => 'http://proxy.example.net:3128']],
			'CURLOPT_PROXYPORT' => [[CURLOPT_PROXY => 'proxy.example.net', CURLOPT_PROXYPORT => 3128]],
		];
	}

	/** Otherwise the system proxy would be used without its credentials by `httpGet()`, and not at all by SimplePie. */
	public function test_sanitizeCurlParamsDropsEmptyProxy(): void {
		self::assertSame([CURLOPT_PROXYTYPE => CURLPROXY_SOCKS5],
			FreshRSS_http_Util::sanitizeCurlParams([CURLOPT_PROXY => '', CURLOPT_PROXYTYPE => CURLPROXY_SOCKS5]));
	}

	public function test_sanitizeCurlParamsKeepsHeadersOnOneLine(): void {
		$params = [
			CURLOPT_USERAGENT => 'Mozilla/5.0 (X11; Linux x86_64; rv:140.0) Gecko/20100101 Firefox/140.0',
			CURLOPT_COOKIE => 'foo=bar; gdpr_consent=true',
			CURLOPT_HTTPHEADER => ['Accept: application/atom+xml', "Authorization: Bearer x\ty"],
		];
		self::assertSame($params, FreshRSS_http_Util::sanitizeCurlParams($params));
		self::assertSame([], FreshRSS_http_Util::sanitizeCurlParams([CURLOPT_USERAGENT => ['a'], CURLOPT_COOKIE => 1, CURLOPT_HTTPHEADER => 'X-Test: a']));
	}

	/**
	 * @param array<int,mixed> $options
	 * @param array<int,mixed> $expected
	 */
	#[DataProvider('provideProxyOptions')]
	public function test_normalizeProxyOptions(array $options, array $expected): void {
		self::assertEquals($expected, FreshRSS_http_Util::normalizeProxyOptions($options));
	}

	/** @return array<string,array{array<int,mixed>,array<int,mixed>}> */
	public static function provideProxyOptions(): array {
		return [
			'CURLOPT_PROXYPORT is added' => [
				[CURLOPT_PROXY => 'proxy.internal', CURLOPT_PROXYTYPE => CURLPROXY_HTTP, CURLOPT_PROXYPORT => 3128],
				[CURLOPT_PROXY => 'proxy.internal:3128', CURLOPT_PROXYTYPE => CURLPROXY_HTTP]],
			'port in CURLOPT_PROXY wins' => [
				[CURLOPT_PROXY => 'proxy.internal:3128', CURLOPT_PROXYPORT => 4000],
				[CURLOPT_PROXY => 'proxy.internal:3128', CURLOPT_PROXYTYPE => CURLPROXY_HTTP]],
			'scheme in system config' => [
				[CURLOPT_PROXY => 'http://proxy.internal:3128/'],
				[CURLOPT_PROXY => 'proxy.internal:3128', CURLOPT_PROXYTYPE => CURLPROXY_HTTP]],
			'scheme wins over type' => [
				[CURLOPT_PROXY => 'socks5h://user:pass@proxy.internal', CURLOPT_PROXYTYPE => CURLPROXY_HTTP],
				[CURLOPT_PROXY => 'user:pass@proxy.internal:1080', CURLOPT_PROXYTYPE => CURLPROXY_SOCKS5_HOSTNAME]],
			'scheme with CURLOPT_PROXYPORT' => [
				[CURLOPT_PROXY => 'http://proxy.internal', CURLOPT_PROXYPORT => 3128],
				[CURLOPT_PROXY => 'proxy.internal:3128', CURLOPT_PROXYTYPE => CURLPROXY_HTTP]],
			'scheme in uppercase' => [
				[CURLOPT_PROXY => 'HTTP://proxy.internal:3128'],
				[CURLOPT_PROXY => 'proxy.internal:3128', CURLOPT_PROXYTYPE => CURLPROXY_HTTP]],
			'HTTPS scheme' => [
				[CURLOPT_PROXY => 'https://proxy.internal'],
				[CURLOPT_PROXY => 'proxy.internal:443', CURLOPT_PROXYTYPE => CURLPROXY_HTTPS]],
			'unsupported scheme is left as is' => [
				[CURLOPT_PROXY => 'ftp://proxy.internal:3128'],
				[CURLOPT_PROXY => 'ftp://proxy.internal:3128']],
			'default port for HTTPS' => [
				[CURLOPT_PROXY => 'proxy.internal', CURLOPT_PROXYTYPE => CURLPROXY_HTTPS],
				[CURLOPT_PROXY => 'proxy.internal:443', CURLOPT_PROXYTYPE => CURLPROXY_HTTPS]],
			'IPv6 without port' => [
				[CURLOPT_PROXY => '[::1]', CURLOPT_PROXYPORT => 3128],
				[CURLOPT_PROXY => '[::1]:3128', CURLOPT_PROXYTYPE => CURLPROXY_HTTP]],
			'IPv6 with port' => [
				[CURLOPT_PROXY => '[::1]:3128'],
				[CURLOPT_PROXY => '[::1]:3128', CURLOPT_PROXYTYPE => CURLPROXY_HTTP]],
			'invalid value is left as is' => [
				[CURLOPT_PROXY => 'http://127.0.0.1:8080/://8.8.8.8'],
				[CURLOPT_PROXY => 'http://127.0.0.1:8080/://8.8.8.8']],
			'query is left as is' => [
				[CURLOPT_PROXY => '127.0.0.1?:6379'],
				[CURLOPT_PROXY => '127.0.0.1?:6379']],
			'fragment is left as is' => [
				[CURLOPT_PROXY => 'http://127.0.0.1#:6379'],
				[CURLOPT_PROXY => 'http://127.0.0.1#:6379']],
			'proxy disabled' => [
				[CURLOPT_PROXY => 'proxy.internal', CURLOPT_PROXYTYPE => -1],
				[CURLOPT_PROXY => 'proxy.internal', CURLOPT_PROXYTYPE => -1]],
			'no proxy' => [[CURLOPT_PROXYPORT => 3128], [CURLOPT_PROXYPORT => 3128]],
		];
	}

	/** An ambiguous feed proxy must be rejected by sanitization, before the port check of `getCurlResolveInfo()`. */
	#[DataProvider('provideAmbiguousFeedProxies')]
	public function test_feedProxyIsNotAmbiguousForAllowlistCheck(string $proxy): void {
		putenv('INTERNAL_HOST_ALLOWLIST=127.0.0.1:80');
		try {
			$options = FreshRSS_http_Util::normalizeProxyOptions(
				FreshRSS_http_Util::sanitizeCurlParams([CURLOPT_PROXY => $proxy, CURLOPT_PROXYTYPE => CURLPROXY_HTTP]));
			self::assertArrayNotHasKey(CURLOPT_PROXY, $options);
			self::assertArrayNotHasKey(CURLOPT_PROXYTYPE, $options);
		} finally {
			putenv('INTERNAL_HOST_ALLOWLIST');
		}
	}

	/** @return array<string,array{string}> */
	public static function provideAmbiguousFeedProxies(): array {
		return [
			'query with port' => ['127.0.0.1?:6379'],
			'fragment with port' => ['127.0.0.1#:6379'],
			'query without port' => ['127.0.0.1?'],
			'fragment without port' => ['127.0.0.1#'],
			'query then credentials' => ['10.0.0.1?@:6379'],
		];
	}

	public function test_proxyPortIsUsedByAllowlistCheck(): void {
		putenv('INTERNAL_HOST_ALLOWLIST=127.0.0.1:3128');
		$options = FreshRSS_http_Util::normalizeProxyOptions([CURLOPT_PROXY => '127.0.0.1', CURLOPT_PROXYPORT => 3128]);
		self::assertIsString($options[CURLOPT_PROXY]);
		self::assertSame([], FreshRSS_http_Util::getCurlResolveInfo('http://' . $options[CURLOPT_PROXY]));
		putenv('INTERNAL_HOST_ALLOWLIST');
	}

	#[DataProvider('provideUrlsForCheckUrl')]
	public function test_checkUrl(string $url, string|false $expected): void {
		self::assertSame($expected, FreshRSS_http_Util::checkUrl($url));
	}

	/** @return Traversable<string,array{string,string|false}> */
	public static function provideUrlsForCheckUrl(): Traversable {
		yield 'plain' => ['https://example.net/feed?a=1&amp;b=2', 'https://example.net/feed?a=1&amp;b=2'];
		yield 'underscore' => ['https://ex_ample.net/', 'https://ex_ample.net/'];
		yield 'IPv6' => ['https://[2001:db8::1]/feed', 'https://[2001:db8::1]/feed'];
		if (function_exists('idn_to_ascii')) {
			yield 'IDN' => ['https://bücher.example/feed', 'https://xn--bcher-kva.example/feed'];
			yield 'percent-encoded IDN' => ['https://b%C3%BCcher.example/feed', 'https://xn--bcher-kva.example/feed'];
			yield 'IDN with ideographic full stop' => ['https://日本語。example/', 'https://xn--wgv71a119e.example/'];
		}
		// IDNA (UTS #46) maps fullwidth punctuation to ASCII: must not produce characters absent from the (possibly HTML-encoded) input
		yield 'fullwidth markup in host' => ['https://example.net／＂＞＜b＞', false];
		yield 'fullwidth path and query in host' => ['https://example.net／path？a＝1＆b＝2', false];
		yield 'fullwidth userinfo in host' => ['https://example.net＠example.org/', false];
		yield 'non-http scheme ftp' => ['ftp://example.net/feed', false];
		yield 'non-http scheme feed' => ['feed://example.net/feed', false];
		yield 'non-http scheme file' => ['file:///etc/passwd', false];
		yield 'scheme-relative URL' => ['//example.net/feed', 'https://example.net/feed'];
		yield 'no scheme with port' => ['example.net:8080/feed', 'https://example.net:8080/feed'];
	}

	#[\Override]
	protected function tearDown(): void {
		FreshRSS_Context::initSystem(reload: true);	// Restore the default internal host allowlist
		FreshRSS_Context::systemConf()->_attribute('simplepie_syslog_enabled', false);
		$resolveOk = new ReflectionProperty(FreshRSS_http_Util::class, 'resolve_ok');
		$resolveOk->setValue(null, []);	// Restore the default empty cache
	}

	#[DataProvider('provideUrlsForRetryAfter')]
	public function test_getRetryAfterFile(string $url1, string $url2, bool $sameFile): void {
		$getRetryAfterFile = new ReflectionMethod(FreshRSS_http_Util::class, 'getRetryAfterFile');
		self::assertSame($sameFile, $getRetryAfterFile->invoke(null, $url1, '') === $getRetryAfterFile->invoke(null, $url2, ''));
	}

	/** @return array<string,array{string,string,bool}> */
	public static function provideUrlsForRetryAfter(): array {
		return [
			// A public server waits as a whole, per port
			'public server' => ['https://198.51.100.7/feed1', 'https://198.51.100.7/feed2?a=1&b=2', true],
			'public server, other port' => ['https://198.51.100.7/feed', 'https://198.51.100.7:8443/feed', false],
			// A server on a local network waits URL by URL
			'local IP address' => ['http://192.168.1.2/feed1', 'http://192.168.1.2/feed2', false],
			'local domain' => ['http://rss-bridge.lan/?bridge=A', 'http://rss-bridge.lan/?bridge=B', false],
			'local, same URL' => ['http://192.168.1.2/feed', 'http://192.168.1.2/feed', true],
		];
	}

	#[DataProvider('provideUtf8Html')]
	public function test_enforceHtmlBase_keepsUtf8InScripts(string $html): void {
		$enforceHtmlBase = new ReflectionMethod(FreshRSS_http_Util::class, 'enforceHtmlBase');
		$result = $enforceHtmlBase->invoke(null, $html, 'https://example.net/page');
		self::assertIsString($result);
		self::assertStringContainsString('<base href="https://example.net/page">', $result);
		self::assertStringContainsString('<script type="application/json">{"title":"Café’s menu — 日本"}</script>', $result);
		if (str_starts_with($html, "\xEF\xBB\xBF")) {
			self::assertStringStartsWith("\xEF\xBB\xBF", $result);
		}
	}

	public function test_enforceHtmlBase_resolvesRelativeBase(): void {
		$enforceHtmlBase = new ReflectionMethod(FreshRSS_http_Util::class, 'enforceHtmlBase');
		$result = $enforceHtmlBase->invoke(null, '<base href="../posts/"><p>T</p>', 'https://example.net/news/index.html');
		self::assertIsString($result);
		self::assertStringContainsString('<base href="https://example.net/posts/">', $result);
	}

	/** @return Traversable<string,array{string}> */
	public static function provideUtf8Html(): Traversable {
		$head = '<html><head><title>T</title></head>';
		$body = '<body><p>Café’s menu — 日本</p><script type="application/json">{"title":"Café’s menu — 日本"}</script></body></html>';
		yield 'meta charset' => ['<!DOCTYPE html><html><head><meta charset="utf-8"><title>T</title></head>' . $body];
		yield 'byte order mark' => ["\xEF\xBB\xBF" . '<!DOCTYPE html>' . $head . $body];
		yield 'byte order mark, late <html>' => ["\xEF\xBB\xBF" . '<!DOCTYPE html>' . str_repeat('<!-- padding -->', 40) . $head . $body];
		yield 'meta http-equiv' => ['<!DOCTYPE html><html><head><meta http-equiv="Content-Type" content="text/html; charset=utf-8"><title>T</title></head>' . $body];
	}

	/** @return Traversable<string,array{string,string,string}> */
	public static function provideLegacyCharsets(): Traversable {
		$isoUtf8 = 'M' . "\xC3\xBC" . 'llerstra' . "\xC3\x9F" . 'e';
		yield 'iso-8859-1, meta charset' => ['iso-8859-1',
			'<!DOCTYPE html><html><head><meta charset="iso-8859-1"></head>' .
			'<body><p>M' . "\xFC" . 'llerstra' . "\xDF" . 'e</p></body></html>', $isoUtf8];
		// A Windows-1252 body whose quotes differ from the ISO-8859-1 mapping
		yield 'windows-1252, smart quotes' => ['windows-1252',
			'<!DOCTYPE html><html><head><meta charset="windows-1252"></head>' .
			'<body><p>' . "\x93" . 'quoted' . "\x94" . '</p></body></html>', "\xE2\x80\x9C" . 'quoted' . "\xE2\x80\x9D"];
	}

	// Legacy charsets declared over HTTP must be converted to UTF-8 and not just left
	// to the HTML parser, because `saveHTML()` serialises extracted fragments according
	// to the encoding of the document, and downstream steps expecting UTF-8 would
	// therefore fail on the remaining Windows-1252 bytes (e.g. full-content fetching, issue #9648).
	#[DataProvider('provideLegacyCharsets')]
	public function test_enforceHttpEncoding_convertsLegacyCharsetsToUtf8(string $httpCharset, string $html, string $expectedUtf8Text): void {
		$enforceHttpEncoding = new ReflectionMethod(FreshRSS_http_Util::class, 'enforceHttpEncoding');
		$result = $enforceHttpEncoding->invoke(null, $html, 'text/html; charset=' . $httpCharset);
		self::assertIsString($result);
		// The HTTP-declared encoding is enforced by prefixing a Unicode byte order mark
		self::assertStringStartsWith("\xEF\xBB\xBF", $result);
		self::assertStringContainsString($expectedUtf8Text, $result);
		// The obsolete charset declaration is removed, so that the now UTF-8 bytes are not re-read with the declared legacy charset
		self::assertStringNotContainsString('<meta', $result);
	}

	public function test_enforceHttpEncoding_legacyCharset_fragmentSerialization(): void {
		$html = '<!DOCTYPE html><html><head><meta charset="iso-8859-1"></head><body><div class="artikel">' .
			'<p>Gr' . "\xF6" . 'nemeyer, oft w' . "\xFC" . 'tend</p></div></body></html>';
		$enforceHttpEncoding = new ReflectionMethod(FreshRSS_http_Util::class, 'enforceHttpEncoding');
		$html = $enforceHttpEncoding->invoke(null, $html, 'text/html; charset=iso-8859-1');
		self::assertIsString($html);

		// Extract a fragment the way done when fetching the full content of an article
		$doc = Dom\HTMLDocument::createFromString($html, LIBXML_NOERROR);
		$node = $doc->querySelector('div.artikel>p');
		self::assertInstanceOf(\Dom\Element::class, $node);
		self::assertSame('Gr' . "\xC3\xB6" . 'nemeyer, oft w' . "\xC3\xBC" . 'tend', $node->textContent);
		$fragment = $doc->saveHTML($node);
		// The serialised fragment must remain valid UTF-8 and not be corrupted to U+FFFD replacement characters
		self::assertStringContainsString('Gr' . "\xC3\xB6" . 'nemeyer, oft w' . "\xC3\xBC" . 'tend', $fragment);
		self::assertStringNotContainsString("\xEF\xBF\xBD", $fragment);
	}

	/** @return Traversable<string,array{string,string}> */
	public static function provideLegacyCharsetsDeclaredInHtml(): Traversable {
		$shiftJis = "\x82\xB1\x82\xF1\x82\xC9\x82\xBF\x82\xCD";	// こんにちは
		$shiftJisUtf8 = "\xE3\x81\x93\xE3\x82\x93\xE3\x81\xAB\xE3\x81\xA1\xE3\x81\xAF";	// こんにちは
		yield 'meta charset, Shift_JIS' => ['<!DOCTYPE html><html><head><meta charset="shift_jis"></head>' .
			'<body><p>' . $shiftJis . '</p></body></html>', $shiftJisUtf8];
		yield 'meta http-equiv, Shift_JIS' => ['<!DOCTYPE html><html><head>' .
			'<meta http-equiv="Content-Type" content="text/html;charset=shift_jis"></head>' .
			'<body><p>' . $shiftJis . '</p></body></html>', $shiftJisUtf8];
		// The HTML5 parser stops sniffing for a charset after 1024 bytes, whereas enforceHttpEncoding checks up to 2048 bytes
		$padding = str_repeat('<!-- pad -->', 86);	// > 1024 bytes of content before the charset declaration
		yield 'meta http-equiv, Shift_JIS, after 1024 bytes' => ['<!DOCTYPE html><html><head>' . $padding .
			'<meta http-equiv="Content-Type" content="text/html;charset=shift_jis"></head>' .
			'<body><p>' . $shiftJis . '</p></body></html>', $shiftJisUtf8];
		yield 'meta http-equiv, iso-8859-1' => ['<!DOCTYPE html><html><head>' .
			'<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1"></head>' .
			'<body><p>M' . "\xFC" . 'ller</p></body></html>', 'M' . "\xC3\xBC" . 'ller'];
	}

	// Legacy charsets declared in HTML only, without any HTTP charset (e.g. issue #9678), must
	// be converted to UTF-8 as well, because `saveHTML()` serialises extracted fragments according to the encoding
	// of the document, and downstream steps expecting UTF-8 would therefore fail (e.g. full-content fetching).
	#[DataProvider('provideLegacyCharsetsDeclaredInHtml')]
	public function test_enforceHttpEncoding_legacyCharsetDeclaredInHtmlIsConvertedToUtf8(string $html, string $expectedUtf8Text): void {
		$enforceHttpEncoding = new ReflectionMethod(FreshRSS_http_Util::class, 'enforceHttpEncoding');
		$result = $enforceHttpEncoding->invoke(null, $html, 'text/html');
		self::assertIsString($result);
		// The HTML-declared encoding is enforced by prefixing a Unicode byte order mark
		self::assertStringStartsWith("\xEF\xBB\xBF", $result);
		self::assertStringContainsString($expectedUtf8Text, $result);
		// The obsolete charset declaration is removed, so that the now UTF-8 bytes are not re-read with the declared legacy charset
		self::assertStringNotContainsString('<meta', $result);
	}

	/** @return Traversable<string,array{string}> */
	public static function provideUtf8CharsetsDeclaredInHtml(): Traversable {
		$body = '</head><body><p>M' . "\xC3\xBC" . 'ller</p></body></html>';
		yield 'meta charset, quoted' => ['<!DOCTYPE html><html><head><meta charset="utf-8">' . $body];
		yield 'meta charset, unquoted utf8' => ['<!DOCTYPE html><html><head><meta charset=utf8>' . $body];
		yield 'meta http-equiv' => ['<!DOCTYPE html><html><head><meta http-equiv="Content-Type" content="text/html;charset=utf-8">' . $body];
	}

	// A UTF-8 charset declared in HTML only must be detected and marked with a Unicode BOM, without converting the bytes
	#[DataProvider('provideUtf8CharsetsDeclaredInHtml')]
	public function test_enforceHttpEncoding_utf8DeclaredInHtmlIsKeptAsUtf8(string $html): void {
		$enforceHttpEncoding = new ReflectionMethod(FreshRSS_http_Util::class, 'enforceHttpEncoding');
		$result = $enforceHttpEncoding->invoke(null, $html, 'text/html');
		self::assertIsString($result);
		self::assertSame("\xEF\xBB\xBF" . $html, $result);
	}

	public function test_enforceHttpEncoding_legacyCharsetDeclaredInHtml_fragmentSerialization(): void {
		// A Japanese site may send HTTP `text/html` without charset and declare Shift_JIS in HTML
		$html = '<!DOCTYPE html><html><head><meta http-equiv="content-type" content="text/html;charset=shift_jis"></head>' .
			'<body><div id="cmsBody"><p>' . "\x82\xB1\x82\xF1\x82\xC9\x82\xBF\x82\xCD" . 'world</p></div></body></html>';
		$enforceHttpEncoding = new ReflectionMethod(FreshRSS_http_Util::class, 'enforceHttpEncoding');
		$html = $enforceHttpEncoding->invoke(null, $html, 'text/html');
		self::assertIsString($html);

		// Extract a fragment the way done when fetching the full content of an article
		$doc = Dom\HTMLDocument::createFromString($html, LIBXML_NOERROR);
		$node = $doc->querySelector('div#cmsBody>p');
		self::assertInstanceOf(\Dom\Element::class, $node);
		self::assertSame("\xE3\x81\x93\xE3\x82\x93\xE3\x81\xAB\xE3\x81\xA1\xE3\x81\xAF" . 'world', $node->textContent);
		$fragment = $doc->saveHTML($node);
		// The serialised fragment must remain valid UTF-8 and not be corrupted to U+FFFD replacement characters
		self::assertStringContainsString("\xE3\x81\x93\xE3\x82\x93\xE3\x81\xAB\xE3\x81\xA1\xE3\x81\xAF" . 'world', $fragment);
		self::assertStringNotContainsString("\xEF\xBF\xBD", $fragment);
	}

	public function test_enforceHttpEncoding_usAsciiHttpCharset_unchanged(): void {
		$enforceHttpEncoding = new ReflectionMethod(FreshRSS_http_Util::class, 'enforceHttpEncoding');
		$html = '<p>abcdef</p>';
		self::assertSame($html, $enforceHttpEncoding->invoke(null, $html, 'text/html; charset=US-ASCII'));
	}

	public function test_enforceHttpEncoding_noCharsetDeclarationLeavesHtmlUnchanged(): void {
		$enforceHttpEncoding = new ReflectionMethod(FreshRSS_http_Util::class, 'enforceHttpEncoding');
		$html = '<!DOCTYPE html><html><head><title>T</title></head><body><p>M' . "\xC3\xBC" . 'ller</p></body></html>';
		// Without any declared charset, in HTTP or HTML, the body is left untouched for the HTML parser to handle it
		self::assertSame($html, $enforceHttpEncoding->invoke(null, $html, 'text/html'));
	}

	public function test_enforceHttpEncoding_utf8HttpCharsetPrefixesByteOrderMark(): void {
		$enforceHttpEncoding = new ReflectionMethod(FreshRSS_http_Util::class, 'enforceHttpEncoding');
		$html = '<p>M' . "\xC3\xBC" . 'ller</p>';
		self::assertSame("\xEF\xBB\xBF" . $html, $enforceHttpEncoding->invoke(null, $html, 'text/html; charset=utf-8'));
	}

	#[DataProvider('provideCidrRanges')]
	public function test_checkCIDR(string $ip, string $range, bool $expected): void {
		$checkCIDR = new ReflectionMethod(FreshRSS_http_Util::class, 'checkCIDR');
		self::assertEquals($expected, $checkCIDR->invoke(null, $ip, $range));
	}

	/** @return list<array{string,string,bool}> */
	public static function provideCidrRanges(): array {
		return [
			// A range without a subnet is a single address
			['192.168.1.1', '192.168.1.1', true],
			['192.168.1.2', '192.168.1.1', false],
			['2001:db8::1', '2001:db8::1', true],
			['2001:db8::2', '2001:db8::1', false],

			// An explicit subnet keeps working
			['192.168.1.1', '192.168.1.1/32', true],
			['192.168.1.42', '192.168.1.0/24', true],
			['192.168.2.42', '192.168.1.0/24', false],
			['192.168.1.1', '0.0.0.0/0', true],
			['2001:db8::1', '2001:db8::/32', true],

			// Invalid input is still rejected
			['192.168.1.1', '', false],
			['192.168.1.1', '192.168.1.1/', false],
			['192.168.1.1', '192.168.1.1/33', false],
			['192.168.1.1', '192.168.1.1/abc', false],
			['192.168.1.1', 'gateway.localdomain', false],
			['192.168.1.1', '2001:db8::1', false],
			['not-an-ip', '192.168.1.1', false],
		];
	}

	/** @return list<array{string,string,bool}> */
	public static function provideUrlsIgnoringHttps(): array {
		return [
			// Only the scheme differs → equal
			['http://www.blogger.com/feeds/1/posts', 'https://www.blogger.com/feeds/1/posts', true],
			['https://example.net/feed.xml?a=1&b=2', 'http://example.net/feed.xml?a=1&b=2', true],
			['HTTP://Example.net/Feed', 'https://Example.net/Feed', true],
			['HTTPS://Example.net/Feed', 'http://Example.net/Feed', true],

			// Fully identical → equal
			['https://example.net/feed', 'https://example.net/feed', true],
			['', '', true],

			// Path differs → not equal (scheme-only tolerance must not hide real mismatches)
			['http://example.net/a', 'https://example.net/b', false],
			// Trailing slash is a path difference → not equal
			['http://example.net/', 'https://example.net', false],
			// Host differs → not equal
			['http://a.example.net/feed', 'https://b.example.net/feed', false],
			// Query differs → not equal
			['https://example.net/feed?a=1', 'http://example.net/feed?a=2', false],
			// Non-http(s) schemes are compared as-is
			['ftp://example.net/feed', 'https://example.net/feed', false],
		];
	}

	public function test_getCurlResolveInfoAcceptsPublicNat64Address(): void {
		FreshRSS_Context::initSystem();
		$resolveOk = new ReflectionProperty(FreshRSS_http_Util::class, 'resolve_ok');
		$resolveOk->setValue(null, [
			'example.test' => [
				'192.0.66.96',
				'64:ff9b::c000:4260',
			],
		]);

		self::assertSame(
			['example.test:443:192.0.66.96,[64:ff9b::c000:4260]'],
			FreshRSS_http_Util::getCurlResolveInfo('https://example.test/feed')
		);
	}

	#[DataProvider('providePrivateSubnets')]
	public function test_getCurlResolveInfoRejectsPrivateSubnets(string $ip): void {
		FreshRSS_Context::initSystem();
		$resolveOk = new ReflectionProperty(FreshRSS_http_Util::class, 'resolve_ok');
		$resolveOk->setValue(null, ['example.test' => [$ip]]);
		self::assertNull(FreshRSS_http_Util::getCurlResolveInfo('https://example.test/feed'));
	}

	/** @return array<string,array{string}> */
	public static function providePrivateSubnets(): array {
		return [
			// One example per range, ensuring FILTER_FLAG_GLOBAL_RANGE and custom checks are sufficient
			'0.0.0.0/8' => ['0.0.0.5'],	// RFC5735
			'3fff::/20' => ['3fff::1'],	// RFC9637 (Documentation)
			'5f00::/16' => ['5f00::1'],	// RFC9602 (SRv6 SIDs)
			'10.0.0.0/8' => ['10.0.0.5'],	// RFC1918
			'64:ff9b:1::/48' => ['64:ff9b:1::c000:4260'],	// RFC8215 (Local-Use IPv4/IPv6 Translation Prefix)
			'64:ff9b::/96' => ['64:ff9b::a9fe:a9fe'],	// RFC6052 (IPv4/IPv6 Translator, NAT64)
			'100.64.0.0/10' => ['100.64.5.5'],	// RFC6598 (Shared Address Space of Carrier-Grade NAT)
			'100:0:0:1::/64' => ['100:0:0:1::1'],	// RFC9780 (Dummy IPv6 Prefix)
			'127.0.0.0/8' => ['127.0.0.1'],	// RFC1700 (Loopback)
			'169.254.0.0/16' => ['169.254.5.5'],	// RFC3927
			'172.16.0.0/12' => ['172.16.5.5'],	// RFC1918
			'192.0.0.0/24' => ['192.0.0.170'],	// RFC6890 (IETF Protocol Assignments)
			'192.0.2.0/24' => ['192.0.2.1'],	// RFC5737 (TEST-NET-1)
			'192.88.99.0/24' => ['192.88.99.1'],	// RFC7526 (deprecated 6to4 anycast)
			'192.168.0.0/16' => ['192.168.1.5'],	// RFC1918
			'198.18.0.0/15' => ['198.18.0.1'],	// RFC2544 (Benchmarking)
			'198.18.0.0/15 upper' => ['198.19.255.255'],
			'198.51.100.0/24' => ['198.51.100.1'],	// RFC5737 (TEST-NET-2)
			'203.0.113.0/24' => ['203.0.113.1'],	// RFC5737 (TEST-NET-3)
			'224.0.0.0/4' => ['224.0.0.1'],	// RFC1112 (IPv4 multicast)
			'224.0.0.0/4 upper' => ['239.255.255.255'],
			'240.0.0.0/4' => ['240.0.0.5'],	// RFC1112
			'2001::/32' => ['2001::1'],	// RFC4380 (Teredo)
			'2002::/16' => ['2002::1'],	// RFC3056 (6to4)
			'2002::/16 upper' => ['2002:ffff:ffff:ffff:ffff:ffff:ffff:ffff'],
			'::/128' => ['::'],	// Unspecified address
			'::1/128' => ['::1'],	// Loopback
			'::/96' => ['::7f00:1'],	// RFC4291 (deprecated IPv4-compatible addresses)
			'::ffff:0:0/96' => ['::ffff:10.0.0.5'],	// IPv4 translations
			'fc00::/7' => ['fc00::5'],	// Unique Local Address
			'fe80::/10' => ['fe80::5'],	// Link Local Address
			'fec0::/10' => ['fec0::1'],	// RFC3879 (deprecated site-local)
			'fec0::/10 upper' => ['feff::1'],
			'ff00::/8' => ['ff02::1'],	// RFC4291 (IPv6 multicast)
		];
	}

	#[DataProvider('providePublicAddresses')]
	public function test_getCurlResolveInfoAcceptsPublicAddresses(string $ip): void {
		FreshRSS_Context::initSystem();
		$url = str_contains($ip, ':') ? "https://[$ip]/feed" : "https://$ip/feed";
		self::assertSame([], FreshRSS_http_Util::getCurlResolveInfo($url));
	}

	/** @return array<string,array{string}> */
	public static function providePublicAddresses(): array {
		return [
			'public IPv4 alternate' => ['1.1.1.1'],
			'public IPv4' => ['8.8.8.8'],
			'below deprecated 6to4 anycast' => ['192.88.98.1'],
			'above deprecated 6to4 anycast' => ['192.88.100.1'],
			'below IPv4 multicast' => ['223.255.255.255'],
			'public IPv6' => ['2001:4860:4860::8888'],
			'outside 6to4' => ['2003::1'],
			'outside documentation prefix' => ['3fff:1000::1'],
			'outside SRv6 prefix' => ['5f01::1'],
			'outside dummy IPv6 prefix' => ['100:0:0:2::1'],
			'public NAT64' => ['64:ff9b::c000:4260'],	// RFC6052 embedding 192.0.66.96
		];
	}

	/** cURL would rewrite these hosts, and contact another name or address than the one checked and pinned */
	#[DataProvider('provideHostsRewrittenByCurl')]
	public function test_getCurlResolveInfoRejectsHostsRewrittenByCurl(string $host): void {
		FreshRSS_Context::initSystem();
		$resolveOk = new ReflectionProperty(FreshRSS_http_Util::class, 'resolve_ok');
		$resolveOk->setValue(null, [strtolower($host) => ['192.0.66.96']]);
		self::assertFalse(FreshRSS_http_Util::getCurlResolveInfo("http://$host/feed"));
		self::assertFalse(FreshRSS_http_Util::getCurlResolveInfo("socks5h://$host:1080"));
	}

	/** @return array<string,array{string}> */
	public static function provideHostsRewrittenByCurl(): array {
		return [
			'percent-encoded underscore' => ['a%5F.example.test'],	// cURL resolves a_.example.test
			'percent-encoded UTF-8' => ['%C3%A9.example.test'],	// cURL resolves xn--9ca.example.test
			'non-ASCII' => ['é.example.test'],	// cURL resolves xn--9ca.example.test
			'IPv4 as one number' => ['2130706433'],	// cURL connects to 127.0.0.1
			'IPv4 as hexadecimal' => ['0x7f.1'],	// cURL connects to 127.0.0.1
			'IPv4 as octal' => ['0177.0.0.1'],	// cURL connects to 127.0.0.1
			'IPv4 with fewer parts' => ['127.1'],	// cURL connects to 127.0.0.1
		];
	}

	/** Ordinary host names are still resolved and pinned as written */
	public function test_getCurlResolveInfoAcceptsHostsUsedAsWrittenByCurl(): void {
		FreshRSS_Context::initSystem();
		$resolveOk = new ReflectionProperty(FreshRSS_http_Util::class, 'resolve_ok');
		foreach (['a_b-c.example.test', 'xn--9ca.example.test', '1.example.test', 'example.7z', 'example.test.'] as $host) {
			$resolveOk->setValue(null, [$host => ['192.0.66.96']]);
			self::assertSame(["$host:80:192.0.66.96"], FreshRSS_http_Util::getCurlResolveInfo("http://$host/feed"));
		}
	}

	/** Socks schemes default to port 1080, and an IP address proxy produces no resolve entry */
	public function test_getCurlResolveInfoForProxyAddress(): void {
		FreshRSS_Context::initSystem();
		// A proxy on a private address is rejected by default
		self::assertNull(FreshRSS_http_Util::getCurlResolveInfo('socks5h://127.0.0.1:1080'));

		// Once the proxy is allowlisted, no resolve override is needed for an IP address
		FreshRSS_Context::systemConf()->internal_host_allowlist = ['127.0.0.1:1080'];
		self::assertSame([], FreshRSS_http_Util::getCurlResolveInfo('socks5h://127.0.0.1:1080'));

		// Other proxy ports need their own entry
		FreshRSS_Context::systemConf()->internal_host_allowlist = ['127.0.0.1:8080'];
		self::assertNull(FreshRSS_http_Util::getCurlResolveInfo('socks5h://127.0.0.1:1080'));
		self::assertSame([], FreshRSS_http_Util::getCurlResolveInfo('https://127.0.0.1:8080'));
	}

	/** For a hostname proxy, the resolved IP of the proxy is pinned with a resolve entry, to prevent DNS rebinding */
	public function test_getCurlResolveInfoForProxyHostname(): void {
		FreshRSS_Context::initSystem();
		$resolveOk = new ReflectionProperty(FreshRSS_http_Util::class, 'resolve_ok');
		$resolveOk->setValue(null, ['proxy.example.test' => ['198.51.100.7']]);
		FreshRSS_Context::systemConf()->internal_host_allowlist = ['198.51.100.7:1080'];

		self::assertSame(
			['proxy.example.test:1080:198.51.100.7'],
			FreshRSS_http_Util::getCurlResolveInfo('socks5h://proxy.example.test:1080')
		);

		// Applications must not emit resolve entries for an address that is not guaranteed public.
		// TEST-NET-2 is a reserved range, so without an allowlist entry, no entry is produced.
		FreshRSS_Context::systemConf()->internal_host_allowlist = [];
		self::assertNull(FreshRSS_http_Util::getCurlResolveInfo('socks5h://proxy.example.test:1080'));

		// A genuinely public address produces an entry without allowlisting
		$resolveOk->setValue(null, ['public-proxy.example.test' => ['8.8.8.8']]);
		self::assertSame(
			['public-proxy.example.test:1080:8.8.8.8'],
			FreshRSS_http_Util::getCurlResolveInfo('socks5h://public-proxy.example.test:1080')
		);

		// A proxy resolving to a private address is rejected unless allowlisted
		$resolveOk->setValue(null, ['proxy.example.test' => ['192.168.1.1']]);
		self::assertNull(FreshRSS_http_Util::getCurlResolveInfo('socks5h://proxy.example.test:1080'));
		FreshRSS_Context::systemConf()->internal_host_allowlist = ['192.168.1.1:1080'];
		self::assertSame(
			['proxy.example.test:1080:192.168.1.1'],
			FreshRSS_http_Util::getCurlResolveInfo('socks5h://proxy.example.test:1080')
		);
	}

	public function test_acceptHeader(): void {
		self::assertStringStartsWith('application/json', FreshRSS_http_Util::acceptHeader('json'));
		self::assertStringStartsWith('text/x-opml', FreshRSS_http_Util::acceptHeader('opml'));
		self::assertStringStartsWith('application/xml', FreshRSS_http_Util::acceptHeader('xml'));
		self::assertStringStartsWith('image/x-icon', FreshRSS_http_Util::acceptHeader('ico'));
		self::assertStringStartsWith('text/html', FreshRSS_http_Util::acceptHeader('html'));
		self::assertStringStartsWith('text/html', FreshRSS_http_Util::acceptHeader('foo'));
	}

	/**
	 * @param array<mixed> $headers
	 * @param array<mixed> $expected
	 */
	#[DataProvider('provideHeadersWithAccept')]
	public function test_headersWithAccept(array $headers, string $type, array $expected): void {
		self::assertSame($expected, FreshRSS_http_Util::headersWithAccept($headers, $type));
	}

	/** @return array<string,array{array<mixed>,string,array<mixed>}> */
	public static function provideHeadersWithAccept(): array {
		$xml = FreshRSS_http_Util::acceptHeader('xml');
		return [
			'no header' => [[], 'xml', ['Accept: ' . $xml]],
			'other header without Accept' => [
				['Authorization: Bearer x'],
				'xml',
				['Authorization: Bearer x', 'Accept: ' . $xml],
			],
			'the feed sets its own Accept' => [
				['Authorization: Bearer x', 'Accept: text/turtle'],
				'xml',
				['Authorization: Bearer x', 'Accept: text/turtle'],
			],
			'header name is case-insensitive' => [
				['accept: text/turtle'],
				'xml',
				['accept: text/turtle'],
			],
			'non-string values are left alone' => [
				['Authorization: Bearer x', 42],
				'xml',
				['Authorization: Bearer x', 42, 'Accept: ' . $xml],
			],
		];
	}
}
