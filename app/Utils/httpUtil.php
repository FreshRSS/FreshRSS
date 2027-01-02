<?php
declare(strict_types=1);

final class FreshRSS_http_Util {

	/** Maximum length in bytes of a URL: the length of the columns of the URLs of a feed in the database, which SQLite does not enforce */
	public const MAX_URL_LENGTH = 32768;
	/** Maximum number of HTTP redirections followed for a feed */
	public const MAX_REDIRECTS = 20;
	/** Maximum timeout of a feed in seconds, unless the default timeout `limits.timeout` is longer */
	public const MAX_FEED_TIMEOUT = 900;

	private const PROXY_INVALID_CHARS = '~[/?#\\\\\s\x00-\x1F\x7F]~';
	/** Maximum length of the proxy address of a feed (`[user[:pass]@]host[:port]`) */
	public const PROXY_MAX_LENGTH = 2048;
	/** Characters that end an HTTP header line (or the string in libcurl) */
	private const HEADER_LINE_BREAK = '/[\r\n\0]/';
	/**
	 * Custom HTTP headers refused for feeds (also with the `Name;` syntax of cURL for an empty value):
	 * the HTTP authentication headers trusted by FreshRSS, `Host` (it selects the site answering, while e.g. `Retry-After` is recorded per URL host),
	 * and the headers about the connection and the length of the message, which only cURL may set.
	 */
	private const FORBIDDEN_HEADERS = '/^\s*(Remote[-_\s]*User|X[-_\s]*WebAuth[-_\s]*User|Host|' .
		'Connection|Keep-Alive|Proxy-Connection|TE|Transfer-Encoding|Upgrade|Content-Length)\s*[:;]/i';

	/** cURL options of the system configuration giving credentials to its proxy */
	private const SYSTEM_PROXY_CREDENTIALS = ['CURLOPT_PROXYUSERPWD', 'CURLOPT_PROXYUSERNAME', 'CURLOPT_PROXYPASSWORD', 'CURLOPT_PROXYHEADER',
		'CURLOPT_PROXY_SSLCERT', 'CURLOPT_PROXY_SSLCERT_BLOB', 'CURLOPT_PROXY_SSLKEY', 'CURLOPT_PROXY_SSLKEY_BLOB', 'CURLOPT_PROXY_KEYPASSWD',
		'CURLOPT_PROXY_TLSAUTH_USERNAME', 'CURLOPT_PROXY_TLSAUTH_PASSWORD'];

	/** HTTP header giving credentials to a proxy, which can also be in the `CURLOPT_HTTPHEADER` of the system configuration */
	private const PROXY_AUTHORIZATION_HEADER = '/^\s*Proxy-Authorization\s*[:;]/i';

	private const RETRY_AFTER_PATH = DATA_PATH . '/Retry-After/';
	private const NAT64_PREFIX_RFC6052 = '64:ff9b::/96';

	/**
	 * `FILTER_FLAG_GLOBAL_RANGE` does not reject everything yet:
	 * https://github.com/php/php-src/pull/25426
	 * @var list<string>
	 */
	private const ADDITIONAL_NON_GLOBAL_RANGES = [
		'::/96',	// RFC 4291 (deprecated IPv4-compatible addresses)
		'3fff::/20',	// RFC 9637 (Documentation)
		'5f00::/16',	// RFC 9602 (SRv6 SIDs)
		'64:ff9b:1::/48',	// RFC 8215 (Local-Use IPv4/IPv6 Translation Prefix)
		'100:0:0:1::/64',	// RFC 9780 (Dummy IPv6 Prefix)
		'192.88.99.0/24',	// RFC 7526 (deprecated 6to4 anycast)
		'224.0.0.0/4',	// RFC 1112 (IPv4 multicast)
		'2002::/16',	// RFC 3056 (6to4)
		'fec0::/10',	// RFC 3879 (deprecated site-local)
		'ff00::/8',	// RFC 4291 (IPv6 multicast)
	];
	/** @var array<string, string[]> $resolve_ok */
	private static array $resolve_ok = [];
	/** @var array<string, bool> $retry_after_domain_wide */
	private static array $retry_after_domain_wide = [];

	private static function getRetryAfterFile(string $url, string $proxy): string {
		$domain = parse_url($url, PHP_URL_HOST);
		if (!is_string($domain) || $domain === '') {
			return '';
		}
		// Once per host, as serverIsPublic() may resolve it
		$domainWide = self::$retry_after_domain_wide[$domain] ??= Minz_Request::serverIsPublic($url, allowDnsResolve: $proxy === '');
		$port = parse_url($url, PHP_URL_PORT);
		if (is_int($port)) {
			$domain .= ':' . $port;
		}
		return self::RETRY_AFTER_PATH . urlencode($domain) .
			($domainWide ? '' : '_' . hash('sha256', $url)) .
			(empty($proxy) ? '' : '_' . urlencode($proxy)) . '.txt';
	}

	/**
	 * Clean up old Retry-After files
	 */
	private static function cleanRetryAfters(): void {
		if (!is_dir(self::RETRY_AFTER_PATH)) {
			return;
		}
		$files = glob(self::RETRY_AFTER_PATH . '*.txt', GLOB_NOSORT);
		if ($files === false) {
			return;
		}
		foreach ($files as $file) {
			if (@filemtime($file) < time()) {
				@unlink($file);
			}
		}
	}

	/**
	 * Check whether the URL needs to wait for a Retry-After period.
	 * @return int The timestamp of when the Retry-After expires, or 0 if not set.
	 */
	public static function getRetryAfter(string $url, string $proxy): int {
		if (rand(0, 30) === 1) {	// Remove old files once in a while
			self::cleanRetryAfters();
		}
		$txt = self::getRetryAfterFile($url, $proxy);
		if ($txt === '') {
			return 0;
		}
		$retryAfter = @filemtime($txt) ?: 0;
		if ($retryAfter <= 0) {
			return 0;
		}
		if ($retryAfter < time()) {
			@unlink($txt);
			return 0;
		}
		return $retryAfter;
	}

	/**
	 * Store the HTTP Retry-After header value of an HTTP `429 Too Many Requests` or `503 Service Unavailable` response.
	 */
	public static function setRetryAfter(string $url, string $proxy, string $retryAfter): int {
		$txt = self::getRetryAfterFile($url, $proxy);
		if ($txt === '') {
			return 0;
		}

		$limits = FreshRSS_Context::systemConf()->limits;
		if (ctype_digit($retryAfter)) {
			$retryAfter = time() + (int)$retryAfter;
		} else {
			$retryAfter = \SimplePie\Misc::parse_date($retryAfter) ?:
				(time() + max(600, $limits['retry_after_default'] ?? 0));
		}
		$retryAfter = min($retryAfter, time() + max(3600, $limits['retry_after_max'] ?? 0));

		@mkdir(self::RETRY_AFTER_PATH);
		if (!touch($txt, $retryAfter)) {
			Minz_Log::error('Failed to set Retry-After for ' . $url);
			return 0;
		}
		return $retryAfter;
	}

	/**
	 * @param array<mixed> $curl_params
	 * @return array<mixed>
	 */
	public static function sanitizeCurlParams(array $curl_params): array {
		$safe_params = [
			CURLOPT_COOKIE,
			CURLOPT_COOKIEFILE,
			CURLOPT_FOLLOWLOCATION,	// We filter this value later, only allowing `false`
			CURLOPT_HTTPHEADER,
			CURLOPT_MAXREDIRS,
			CURLOPT_POST,
			CURLOPT_POSTFIELDS,
			CURLOPT_PROXY,
			CURLOPT_PROXYTYPE,
			CURLOPT_USERAGENT,
		];
		foreach ($curl_params as $k => $_) {
			if (!in_array($k, $safe_params, true)) {
				unset($curl_params[$k]);
				continue;
			}
			// Allow only an empty value just to enable the libcurl cookie engine
			if ($k === CURLOPT_COOKIEFILE) {
				$curl_params[$k] = '';
			}
			// Strings sent as an HTTP header must stay on one line, otherwise they would add other headers
			if (in_array($k, [CURLOPT_COOKIE, CURLOPT_USERAGENT], true) &&
				(!is_string($curl_params[$k]) || preg_match(self::HEADER_LINE_BREAK, $curl_params[$k]) === 1)) {
				unset($curl_params[$k]);
				continue;
			}
			if ($k === CURLOPT_MAXREDIRS) {
				if (is_int($curl_params[$k])) {
					$curl_params[$k] = self::maxRedirects($curl_params[$k]);
				} else {
					unset($curl_params[$k]);
				}
			}
			if ($k === CURLOPT_HTTPHEADER) {
				if (!is_array($curl_params[$k])) {
					unset($curl_params[$k]);
					continue;
				}
				$curl_params[$k] = array_values(array_filter($curl_params[$k],
					fn($header): bool => is_string($header) && preg_match(self::HEADER_LINE_BREAK, $header) !== 1 &&
						preg_match(self::FORBIDDEN_HEADERS, $header) !== 1));
			}
			// An empty proxy address is not a proxy of the feed: the proxy of the system configuration is used, if any
			if ($k === CURLOPT_PROXY && $curl_params[$k] === '') {
				unset($curl_params[$k]);
				continue;
			}
			// Forbid '/', '?', '#', '\', whitespace and control characters in CURLOPT_PROXY [user[:pass]@]host[:port] (the scheme comes from CURLOPT_PROXYTYPE),
			// to reject e.g. decoy hosts 'http://example.net/://decoy' and Unix sockets 'localhost:9050/path/to.sock'.
			// Credentials must be percent-encoded.
			if ($k === CURLOPT_PROXY && (!is_string($curl_params[$k]) || strlen($curl_params[$k]) > self::PROXY_MAX_LENGTH ||
				preg_match(self::PROXY_INVALID_CHARS, $curl_params[$k]) === 1)) {
				unset($curl_params[$k], $curl_params[CURLOPT_PROXYTYPE]);
			}
		}
		return $curl_params;
	}

	/**
	 * Number of HTTP redirections to follow, from 0 to `MAX_REDIRECTS`.
	 * A negative number (-1 used to mean unlimited) gives the maximum.
	 */
	public static function maxRedirects(int $redirects): int {
		return $redirects < 0 ? self::MAX_REDIRECTS : min($redirects, self::MAX_REDIRECTS);
	}

	/**
	 * cURL options of the system configuration, without the credentials of its proxy when the feed uses another proxy or none.
	 * @param array<mixed> $feed_options cURL options of the feed
	 * @return array<int,mixed>
	 */
	public static function systemCurlOptions(array $feed_options): array {
		$system_options = FreshRSS_Context::systemConf()->curl_options;
		$options = array_replace($system_options, $feed_options);
		$proxy_type = $options[CURLOPT_PROXYTYPE] ?? null;
		$proxy_disabled = is_int($proxy_type) && ($proxy_type < 0 || $proxy_type === 3);	// NONE (3 is legacy): the proxy address is then left as is
		if ($proxy_disabled ||
			(self::normalizeProxyOptions($options)[CURLOPT_PROXY] ?? '') !== (self::normalizeProxyOptions($system_options)[CURLOPT_PROXY] ?? '')) {
			foreach (self::SYSTEM_PROXY_CREDENTIALS as $name) {
				$option = defined($name) ? constant($name) : null;
				if (is_int($option)) {
					unset($system_options[$option]);
				}
			}
			if (is_array($system_options[CURLOPT_HTTPHEADER] ?? null)) {
				$system_options[CURLOPT_HTTPHEADER] = array_values(array_filter($system_options[CURLOPT_HTTPHEADER],
					fn($header) => !is_string($header) || preg_match(self::PROXY_AUTHORIZATION_HEADER, $header) !== 1));
			}
		}
		return $system_options;
	}

	/**
	 * Maximum timeout of a feed in seconds: `MAX_FEED_TIMEOUT`, or the default timeout `limits.timeout` if it is longer.
	 */
	public static function maxFeedTimeout(): int {
		return max(self::MAX_FEED_TIMEOUT, FreshRSS_Context::systemConf()->limits['timeout'] ?? 0);
	}

	/**
	 * Timeout of a feed in seconds, or 0 to use the default timeout `limits.timeout`.
	 * At most `maxFeedTimeout()`.
	 */
	public static function feedTimeout(mixed $timeout): int {
		if (!is_numeric($timeout) || $timeout <= 0) {
			return 0;
		}
		return (int)min($timeout, self::maxFeedTimeout());
	}

	/**
	 * Make the proxy options explicit, so that the SSRF checks use the same proxy address as cURL will connect to:
	 * `CURLOPT_PROXY` becomes `[user[:pass]@]host:port`, scheme moved to `CURLOPT_PROXYTYPE`, and `CURLOPT_PROXYPORT` removed.
	 * The port is the explicit one, else `CURLOPT_PROXYPORT`, else the documented port defaults of cURL
	 * (443 for https, 1080 otherwise), which versions 8.21.0-8.23.x do not follow, hence made explicit.
	 * A scheme is only accepted in the system config, as `sanitizeCurlParams()` rejects it for feeds.
	 * @param array<mixed> $curl_options
	 * @return array<int,mixed>
	 */
	public static function normalizeProxyOptions(array $curl_options): array {
		$curl_options = array_filter($curl_options, is_int(...), ARRAY_FILTER_USE_KEY);
		$proxy = $curl_options[CURLOPT_PROXY] ?? null;
		$type = $curl_options[CURLOPT_PROXYTYPE] ?? CURLPROXY_HTTP;
		if (!is_string($proxy) || $proxy === '' || !is_int($type) || $type < 0 || $type === 3) {	// 3 is legacy for NONE
			return $curl_options;	// No proxy, or disabled for this feed
		}
		defined('CURLPROXY_HTTPS') or define('CURLPROXY_HTTPS', 2);	// Compatibility cURL 7.51
		if (preg_match('#^([a-z0-9]+)://([^/]*)/?$#i', $proxy, $matches) === 1) {
			$type = match (strtolower($matches[1])) {	// As in cURL, the scheme takes precedence over `CURLOPT_PROXYTYPE`
				'http' => CURLPROXY_HTTP,
				'https' => CURLPROXY_HTTPS,
				'socks4' => CURLPROXY_SOCKS4,
				'socks4a' => CURLPROXY_SOCKS4A,
				'socks5' => CURLPROXY_SOCKS5,
				'socks5h' => CURLPROXY_SOCKS5_HOSTNAME,
				default => null,
			};
			if ($type === null) {
				return $curl_options;	// Unsupported scheme, left as is for the checks to fail
			}
			$proxy = $matches[2];
		}
		if (preg_match(self::PROXY_INVALID_CHARS, $proxy) === 1) {	// Makes the port check below safe, so it can't be tricked with e.g. 127.0.0.1?:6379
			return $curl_options;	// Invalid, left as is for the checks to fail
		}
		if (preg_match('/:\\d+$/', $proxy) !== 1) {	// Does not end with :port (an IPv6 address like [::1] ends with ']', so is not mistaken for a port)
			$port = $curl_options[CURLOPT_PROXYPORT] ?? null;
			// Port defaults according to https://curl.se/libcurl/c/CURLOPT_PROXYPORT.html
			$proxy .= ':' . (is_int($port) && $port > 0 && $port < 65536 ? $port : ($type === CURLPROXY_HTTPS ? 443 : 1080));
		}
		$curl_options[CURLOPT_PROXY] = $proxy;
		$curl_options[CURLOPT_PROXYTYPE] = $type;
		unset($curl_options[CURLOPT_PROXYPORT]);	// Now in `CURLOPT_PROXY`, and some cURL versions let it override a port equal to the scheme default
		return $curl_options;
	}

	private static function idn_to_puny(string $url): string {
		if (function_exists('idn_to_ascii')) {
			$idn = parse_url($url, PHP_URL_HOST);
			if (is_string($idn) && $idn != '') {
				$puny = idn_to_ascii(rawurldecode($idn));	// Percent-encoded e.g. in the links given by SimplePie
				$pos = strpos($url, $idn);
				if ($pos !== false && is_string($puny) && preg_match('/^[a-z0-9._-]+$/iD', $puny) === 1) {
					$url = substr_replace($url, $puny, $pos, strlen($idn));
				}
			}
		}
		return $url;
	}

	public static function checkUrl(string $url, bool $fixScheme = true): string|false {
		$url = trim($url);
		if ($url == '') {
			return '';
		}
		if ($fixScheme && preg_match('#^https?://#i', $url) !== 1) {
			if (preg_match('#^[a-z][a-z0-9+.-]*://#i', $url) === 1) {
				return false;
			}
			$url = 'https://' . ltrim($url, '/');
		}

		$url = self::idn_to_puny($url);	// https://bugs.php.net/bug.php?id=53474
		if (strlen($url) > self::MAX_URL_LENGTH) {
			return false;
		}
		$urlRelaxed = str_replace('_', 'z', $url);	//PHP discussion #64948 Underscore

		if (is_string(filter_var($urlRelaxed, FILTER_VALIDATE_URL))) {
			return $url;
		} else {
			return false;
		}
	}

	/**
	 * Remove the charset meta information of an HTML document, e.g.:
	 * `<meta charset="..." />`
	 * `<meta http-equiv="Content-Type" content="text/html; charset=...">`
	 */
	private static function stripHtmlMetaCharset(string $html): string {
		return preg_replace('/<meta\s[^>]*charset\s*=\s*[^>]+>/i', '', $html, 1) ?? '';
	}

	/**
	 * Set an XML preamble to enforce the HTML content type charset received by HTTP.
	 * Fall back to the charset declared in the HTML itself when none is given by HTTP.
	 * @param string $html the raw downloaded HTML content
	 * @param string $contentType an HTTP Content-Type such as 'text/html; charset=utf-8'
	 * @return string an HTML string with Unicode BOM encoding information, except no BOM for text received as US-ASCII
	 */
	private static function enforceHttpEncoding(string $html, string $contentType = ''): string {
		if (str_starts_with($html, "\xEF\xBB\xBF") ||	// UTF-8 BOM
			str_starts_with($html, "\xFF\xFE") ||	// UTF-16 Little Endian BOM, also matching UTF-32 Little Endian BOM
			str_starts_with($html, "\xFE\xFF") ||	// UTF-16 Big Endian BOM
			str_starts_with($html, "\x00\x00\xFE\xFF")) {	// UTF-32 Big Endian BOM
			// Existing byte order mark, do nothing
			return $html;
		}
		$httpCharset = preg_match('/\bcharset=([0-9a-z_-]{2,12})$/i', $contentType, $matches) === 1 ? $matches[1] : '';
		$charsetDeclaredInHttp = $httpCharset !== '';
		if ($httpCharset == '') {
			// No charset defined by HTTP
			if (preg_match('/<meta\s[^>]*charset\s*=[\s\'"]*([0-9a-z_-]{2,12})/i', substr($html, 0, 2048), $matches) === 1) {
				// Detect the charset declared too deep in HTML for the HTML parser to find it (1024 bytes), also for UTF-8
				$httpCharset = $matches[1];
			} else {
				// Do nothing
				return $html;
			}
		}
		$httpCharsetNormalized = \SimplePie\Misc::encoding($httpCharset);
		if ($httpCharsetNormalized === 'US-ASCII') {
			// Do nothing
			return $html;
		}
		if (preg_match('/^<[?]xml[^>]+encoding\b/', substr($html, 0, 64))) {
			// Existing XML declaration, do nothing
			return $html;
		}
		if ($httpCharsetNormalized !== 'UTF-8') {
			// Try to change encoding to UTF-8 using mbstring or iconv or intl
			$utf8 = \SimplePie\Misc::change_encoding($html, $httpCharsetNormalized, 'UTF-8');
			if (is_string($utf8)) {
				$html = self::stripHtmlMetaCharset($utf8);
				$httpCharsetNormalized = 'UTF-8';
			}
		}
		if ($httpCharsetNormalized === 'UTF-8') {
			// Save encoding information as Unicode BOM, except for US-ASCII plain-text (that was sent without explicit charset)
			return ($charsetDeclaredInHttp || preg_match('/[\x80-\xFF]/', $html) === 1 ? "\xEF\xBB\xBF" : '') . $html;
		}
		// Give up
		return $html;
	}

	/**
	 * Set an HTML base URL to the HTML content if there is none, or make the existing one absolute.
	 * @param string $html the raw downloaded HTML content
	 * @param string $href the HTML base URL
	 * @return string an HTML string
	 */
	private static function enforceHtmlBase(string $html, string $href): string {
		$doc = Dom\HTMLDocument::createFromString($html, LIBXML_NOERROR);
		$documentElement = $doc->documentElement;
		if ($documentElement === null) {
			return '';
		}
		$base = $doc->querySelector('base[href]');
		if ($base === null) {
			$base = $doc->createElement('base');
			$base->setAttribute('href', $href);
			$head = $doc->querySelector('head');
			if ($head instanceof Dom\Element) {
				$head->insertBefore($base, $head->firstChild);
			} else {
				$documentElement->insertBefore($base, $documentElement->firstChild);
			}
		} else {
			$base->setAttribute('href', \SimplePie\Misc::absolutize_url(trim($base->getAttribute('href') ?? ''), $href) ?: $href);
		}

		$saved = $doc->saveHTML();
		if ($saved === '') {
			return $html;
		}
		// Re-add the Unicode byte order mark, for downstream charset detection
		return (str_starts_with($html, "\xEF\xBB\xBF") ? "\xEF\xBB\xBF" : '') . $saved;
	}

	public static function compareURLOrigins(string $url1, string $url2): bool {
		$url1 = parse_url(strtolower($url1));
		$url2 = parse_url(strtolower($url2));
		if ($url1 === false || $url2 === false) {
			return false;
		}
		foreach ([&$url1, &$url2] as &$url) {
			$url['port'] ??= match ($url['scheme'] ?? '') {
				'http' => 80,
				'https' => 443,
				default => 0,
			};
		}
		return ($url1['scheme'] ?? '') === ($url2['scheme'] ?? '') &&
			($url1['host'] ?? '') === ($url2['host'] ?? '') &&
			($url1['port'] ?? '') === ($url2['port'] ?? '');
	}

	/**
	 * Return 0 if values on either side are equal ignoring the HTTP vs HTTPS differences, or 1/-1 if they differ.
	 */
	public static function compareUrlIgnoringHttps(string $url1, string $url2): int {
		$normalizeScheme = static fn(string $url): string => preg_replace('#^https?://#i', '//', trim($url)) ?? $url;
		return $normalizeScheme($url1) <=> $normalizeScheme($url2);
	}

	/** @return array<string> */
	private static function internalHostAllowlist(): array {
		$internal_host_allowlist = getenv('INTERNAL_HOST_ALLOWLIST');
		if (is_string($internal_host_allowlist) && $internal_host_allowlist !== '') {
			$internal_host_allowlist = preg_split('/\s+/', $internal_host_allowlist, -1, PREG_SPLIT_NO_EMPTY);
		}
		if (!is_array($internal_host_allowlist) || empty($internal_host_allowlist)) {
			$internal_host_allowlist = FreshRSS_Context::systemConf()->internal_host_allowlist;
		}
		return $internal_host_allowlist;
	}

	/**
	 * Whether an IP address of a host may be contacted on that port: a global address, or an entry of the internal host allowlist.
	 * @param array<string> $internal_host_allowlist
	 */
	private static function isAllowedIp(string $ip, string $host, int $port, array $internal_host_allowlist): bool {
		foreach ($internal_host_allowlist as $cidr) {
			if (str_contains($cidr, '/') && self::checkCIDR($ip, $cidr)) {
				return true;
			}
		}
		if (in_array(str_contains($ip, ':') ? "[$ip]:$port" : "$ip:$port", $internal_host_allowlist, true) ||
			in_array("$host:$port", $internal_host_allowlist, true)) {
			return true;
		}
		// NAT64 addresses use the RFC 6052 well-known prefix:
		if (self::checkCIDR($ip, self::NAT64_PREFIX_RFC6052)) {
			$packed = @inet_pton($ip);
			$embedded_ipv4 = $packed === false || strlen($packed) !== 16 ? false : @inet_ntop(substr($packed, 12, 4));
			return $embedded_ipv4 !== false && !self::isNonGlobalIp($embedded_ipv4);
		}
		return !self::isNonGlobalIp($ip);
	}

	/**
	 * Whether cURL may send a request once connected to that address, with the same rules as `getCurlResolveInfo()`.
	 * Complements `getCurlResolveInfo()` but cannot replace it, as `getCurlResolveInfo()` refuses an address before connecting.
	 * @param string $url The requested URL, or the URL of the proxy when one is used
	 */
	public static function isAllowedConnection(string $url, string $ip, int $port): bool {
		if ($port === 0 && filter_var($ip, FILTER_VALIDATE_IP) === false) {
			return true;	// A Unix socket, given as its path: only the cURL options of the system can set one, not those of a feed
		}
		$internal_host_allowlist = self::internalHostAllowlist();
		$host = trim((string)parse_url(strtolower($url), PHP_URL_HOST), '[]');
		return in_array('*', $internal_host_allowlist, true) || self::isAllowedIp($ip, $host, $port, $internal_host_allowlist);
	}

	/**
	 * Returns a value for CURLOPT_RESOLVE as an array, null if no allowed IPs were found, false if the domain failed to resolve.
	 * For proxy URLs, cURL options must be passed through `FreshRSS_http_Util::normalizeProxyOptions(...)` first.
	 *
	 * @return array<string>|null|false
	 */
	public static function getCurlResolveInfo(string $url): array|null|false {
		$url = strtolower($url);
		$parsed = parse_url($url);
		if ($parsed === false) {
			return false;
		}
		$host = $parsed['host'] ?? null;
		$scheme = $parsed['scheme'] ?? null;
		if ($host === null || $scheme === null) {
			return false;
		}
		$host = trim($host, '[]');	// IPv6 address
		$internal_host_allowlist = self::internalHostAllowlist();

		// Fill in default port for website URLs if missing.
		// Not for proxy URLs: their default port varies by cURL version
		// (https://github.com/curl/curl/issues/23681), so the proxy port must have been made explicit by `normalizeProxyOptions()`.
		$port = parse_url($url)['port'] ?? match ($scheme) {
			'http' => 80,
			'https' => 443,
			default => null,
		};
		if (!is_int($port)) {
			return false;	// Missing or ambiguous proxy port
		}
		if (in_array('*', $internal_host_allowlist, true)) {
			return [];	// Disables SSRF checks entirely (unsafe)
		}
		if (filter_var($host, FILTER_VALIDATE_IP) === false) {
			// cURL percent-decodes the host, converts non-ASCII to Punycode, and reads a host ending in a number as IPv4 (e.g. 0x7f.1).
			// Refuse such hosts, as cURL would contact another name or address than the one checked and pinned here.
			if (preg_match('/^[a-z0-9._-]+$/D', $host) !== 1 || preg_match('/(^|\.)(\d+|0x[0-9a-f]*)\.?$/D', $host) === 1) {
				return false;
			}
		}

		$resolve_str = "$host:$port:";
		$ips_ok = [];
		$ips = [];
		if (filter_var($host, FILTER_VALIDATE_IP) !== false) {
			$ips[] = $host;
		} elseif (isset(self::$resolve_ok[$host])) {
			$ips = self::$resolve_ok[$host];
		} else {
			// Separate queries, because `dns_get_record()` returns false when one of them fails (e.g. a DNS server failing only for AAAA)
			$records_a = @dns_get_record($host, DNS_A);
			$records_aaaa = @dns_get_record($host, DNS_AAAA);
			if ($records_a === false && $records_aaaa === false) {
				return false;
			}
			foreach (array_merge($records_a ?: [], $records_aaaa ?: []) as $record) {
				$ip = $record['ip'] ?? $record['ipv6'];
				if (is_string($ip)) {
					$ips[] = $ip;
				}
			}
			self::$resolve_ok[$host] = $ips;
		}

		foreach ($ips as $ip) {
			if (self::isAllowedIp($ip, $host, $port, $internal_host_allowlist)) {
				$ips_ok[] = str_contains($ip, ':') ? "[$ip]" : $ip;
			}
		}

		if (count($ips_ok) > 0) {
			if (isset(self::$resolve_ok[$host])) {
				$resolve_str .= implode(',', $ips_ok);
				return [$resolve_str];
			}
			if (filter_var($host, FILTER_VALIDATE_IP) !== false) {
				// No resolve overrides since the URL only contained an IP, not a domain
				return [];
			}
		}

		if (count($ips) === 0) {
			return false;
		}

		return null;
	}


	/**
	 * Whether cURL sends the request as a HTTP POST (`CURLOPT_POST` or `CURLOPT_POSTFIELDS`)
	 * @param array<mixed> $user_options User-defined cURL options derived from `curl_params`
	 * @param array<mixed> $curl_options Internal cURL options
	 */
	private static function isPost(array $user_options, array $curl_options): bool {
		return !empty($user_options[CURLOPT_POST]) || !empty($curl_options[CURLOPT_POST]) ||
			isset($user_options[CURLOPT_POSTFIELDS]) || isset($curl_options[CURLOPT_POSTFIELDS]);
	}

	/**
	 * The `Accept` header used for a fetch type.
	 * @param string $type {html,ico,json,opml,text,xml} Any other value is treated as HTML.
	 */
	public static function acceptHeader(string $type): string {
		return match ($type) {
			'html' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
			'ico' => 'image/x-icon,image/vnd.microsoft.icon,image/ico,image/png,image/svg+xml,image/*;q=0.8,*/*;q=0.1',
			'json' => 'application/json,application/feed+json,application/javascript;q=0.9,text/javascript;q=0.8,*/*;q=0.7',
			'opml' => 'text/x-opml,text/xml;q=0.9,application/xml;q=0.9,*/*;q=0.8',
			'text' => 'text/plain,*/*;q=0.8',
			'xml' => 'application/xml,application/xhtml+xml,text/xml;q=0.9,*/*;q=0.8',
			default => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
		};
	}

	/**
	 * Add the `Accept` header for a fetch type to a list of custom HTTP headers, unless the list already sets one.
	 * @param array<mixed> $headers List of custom HTTP headers
	 * @param string $type {html,ico,json,opml,text,xml} Fetch type for the `Accept` header
	 * @return array<mixed> Updated list of HTTP headers with the `Accept` header added if not already present
	 */
	public static function headersWithAccept(array $headers, string $type): array {
		foreach ($headers as $header) {
			if (is_string($header) && preg_match('/^Accept\\s*:/i', $header) === 1) {
				return $headers;
			}
		}
		$headers[] = 'Accept: ' . self::acceptHeader($type);
		return $headers;
	}

	/**
	 * @param non-empty-string $url
	 * @param string|null $cachePath path to cache file, or `null` to disable caching
	 * @param string $type {html,ico,json,opml,text,xml}
	 * @param array<string,mixed> $attributes May contain user-defined cURL options in `$attributes['curl_params']`
	 * @param array<int,mixed> $curl_options Internal overrides of cURL options
	 * @param bool $allowInternalHosts Skip the checks of the internal host allowlist (also for the proxy)
	 * @return array{body:string,effective_url:string,redirect_count:int,fail:bool,status:int,error:string,method:string}
	 *   `status` is the HTTP response code (e.g. 200, 404), or a custom negative value:
	 *   * `-200` served from local cache;
	 *   * `-429` blocked by active `Retry-After` period;
	 *   * `-500` `curl_init()` failure, or request refused by a security check.
	 *
	 *   `method` is the HTTP method used for the request producing `status` ('GET' or 'POST').
	 */
	public static function httpGet(string $url, ?string $cachePath = null, string $type = 'html', array $attributes = [], array $curl_options = [],
		bool $allowInternalHosts = false): array {
		$options = is_array($attributes['curl_params'] ?? null) ?
			self::sanitizeCurlParams($attributes['curl_params']) : [];	// User-defined cURL options
		$c_method = self::isPost($options, $curl_options) ? 'POST' : 'GET';
		if (!\SimplePie\Misc::is_remote_uri($url)) {
			Minz_Log::warning('Error fetching content: malformed URL “' . $url . '“');
			return ['body' => '', 'effective_url' => '', 'redirect_count' => 0, 'fail' => true, 'status' => -500, 'error' => '', 'method' => $c_method];
		}

		$limits = FreshRSS_Context::systemConf()->limits;
		$feed_timeout = self::feedTimeout($attributes['timeout'] ?? null);

		if ($cachePath !== null) {
			$cacheMtime = @filemtime($cachePath);
			if ($cacheMtime !== false && $cacheMtime > time() - intval($limits['cache_duration'])) {
				$body = @file_get_contents($cachePath);
				if ($body != false) {
					if (in_array($type, ['html', 'xml', 'opml'], true)) {
						// Also enforce the encoding for cached copies, e.g. FreshRSS < 1.31.1
						$body = self::enforceHttpEncoding($body, '');
					}
					if (FreshRSS_Context::systemConf()->simplepie_syslog_enabled) {
						syslog(LOG_DEBUG, 'FreshRSS uses cache for ' . \SimplePie\Misc::url_remove_credentials($url));
					}
					return ['body' => $body, 'effective_url' => $url, 'redirect_count' => 0, 'fail' => false, 'status' => -200,
						'error' => '', 'method' => $c_method];
				}
			}
		}

		if (rand(0, 30) === 1) {	// Remove old cache once in a while
			cleanCache(CLEANCACHE_HOURS);
		}

		$system_curl_options = self::systemCurlOptions(array_replace($options, $curl_options));
		$requested_proxy_type = array_replace($system_curl_options, $options, $curl_options)[CURLOPT_PROXYTYPE] ?? null;
		if (is_int($requested_proxy_type) && ($requested_proxy_type < 0 || $requested_proxy_type === 3)) {	// NONE (3 is legacy), refused by cURL
			// Proxy disabled for this feed: no proxy at all, also not the one of the system (nor its credentials), as for feeds fetched with SimplePie
			$no_proxy = [CURLOPT_PROXY => null, CURLOPT_PROXYTYPE => null, CURLOPT_PROXYPORT => null];
			$options = array_diff_key($options, $no_proxy);
			$curl_options = array_diff_key($curl_options, $no_proxy);
			$system_curl_options = array_diff_key($system_curl_options, $no_proxy);
		}
		$proxy_options = self::normalizeProxyOptions(array_replace($system_curl_options, $options, $curl_options));
		$proxy = is_string($proxy_options[CURLOPT_PROXY] ?? null) ? $proxy_options[CURLOPT_PROXY] : '';
		$proxy_type = is_int($proxy_options[CURLOPT_PROXYTYPE] ?? null) ? $proxy_options[CURLOPT_PROXYTYPE] : 0;

		if (($retryAfter = FreshRSS_http_Util::getRetryAfter($url, $proxy)) > 0) {
			Minz_Log::warning('For that domain, will first retry after ' . date('c', $retryAfter) . '. ' . \SimplePie\Misc::url_remove_credentials($url));
			return ['body' => '', 'effective_url' => $url, 'redirect_count' => 0, 'fail' => true, 'status' => -429, 'error' => '', 'method' => $c_method];
		}

		if (FreshRSS_Context::systemConf()->simplepie_syslog_enabled) {
			syslog(LOG_INFO, 'FreshRSS ' . $c_method . ' ' . $type . ' ' . \SimplePie\Misc::url_remove_credentials($url));
		}

		if (is_array($options[CURLOPT_HTTPHEADER] ?? null)) {
			$options[CURLOPT_HTTPHEADER] = self::headersWithAccept($options[CURLOPT_HTTPHEADER], $type);
		}

		$accept = self::acceptHeader($type);
		$original_url = $url;
		$fail = false;
		$redirs = 0;
		$max_redirs = $curl_options[CURLOPT_MAXREDIRS] ?? $options[CURLOPT_MAXREDIRS] ?? $system_curl_options[CURLOPT_MAXREDIRS] ?? null;
		$max_redirs = self::maxRedirects(is_int($max_redirs) ? $max_redirs : 4);
		while (true) {
			$c_method = self::isPost($options, $curl_options) ? 'POST' : 'GET';	// Can change after a redirect has changed the method
			$url = self::idn_to_puny($url);	// Like cURL would do, but before the host is checked
			$checked_url = $url;
			if ($proxy === '') {
				$resolve = $allowInternalHosts ? [] : self::getCurlResolveInfo($url);
				if ($resolve === null) {
					Minz_Log::warning('Fetching this URL is not allowed, because the host’s IP is not in the allowlist [' .
						\SimplePie\Misc::url_remove_credentials($url) . ']');
					return ['body' => '', 'effective_url' => '', 'redirect_count' => 0, 'fail' => true, 'status' => -500, 'error' => '', 'method' => $c_method];
				} elseif ($resolve === false) {
					Minz_Log::warning('Error during HTTP fetch: unable to resolve hostname! ' . \SimplePie\Misc::url_remove_credentials($url));
					return ['body' => '', 'effective_url' => '', 'redirect_count' => 0, 'fail' => true, 'status' => -500, 'error' => '', 'method' => $c_method];
				}
				if (!empty($resolve)) {
					$curl_options[CURLOPT_RESOLVE] = $resolve;	// Prevent DNS rebinding
				}
			} else {
				defined('CURLPROXY_HTTPS') or define('CURLPROXY_HTTPS', 2);	// Compatibility cURL 7.51
				$proxy_scheme = match ($proxy_type) {
					CURLPROXY_HTTP => 'http',
					CURLPROXY_HTTPS => 'https',
					CURLPROXY_SOCKS4 => 'socks4',
					CURLPROXY_SOCKS4A => 'socks4a',
					CURLPROXY_SOCKS5 => 'socks5',
					CURLPROXY_SOCKS5_HOSTNAME => 'socks5h',
					default => null,
				};
				if ($proxy_scheme === null) {
					// Unsupported proxy type
					return ['body' => '', 'effective_url' => '', 'redirect_count' => 0, 'fail' => true, 'status' => -500, 'error' => '', 'method' => $c_method];
				}
				$proxy_url = "$proxy_scheme://$proxy"; // `$proxy` is formatted as [user[:pass]@]host:port] (cURL proxy options are normalized before).
				$checked_url = $proxy_url;
				$resolve = $allowInternalHosts ? [] : self::getCurlResolveInfo($proxy_url);
				if ($resolve === null) {
					Minz_Log::warning('Failed to fetch this URL, because the proxy’s IP is not in the allowlist [' .
						\SimplePie\Misc::url_remove_credentials($url) . '] [' .
						\SimplePie\Misc::url_remove_credentials($proxy_url) . ']');
					return ['body' => '', 'effective_url' => '', 'redirect_count' => 0, 'fail' => true, 'status' => -500, 'error' => '', 'method' => $c_method];
				} elseif ($resolve === false) {
					Minz_Log::warning('Error during HTTP fetch: unable to resolve the proxy’s hostname! ' . \SimplePie\Misc::url_remove_credentials($proxy_url));
					return ['body' => '', 'effective_url' => '', 'redirect_count' => 0, 'fail' => true, 'status' => -500, 'error' => '', 'method' => $c_method];
				}
				if (!empty($resolve)) {
					// Only for the proxy domain, socks4a and socks5h DNS queries will be passed through the proxy.
					// For the other proxy protocols, note that IPs for internal domains can be leaked,
					// since the domain is resolved outside of the proxy.
					$curl_options[CURLOPT_RESOLVE] = $resolve;
				}
			}
			if (!$allowInternalHosts && defined('CURLOPT_PREREQFUNCTION') && defined('CURL_PREREQFUNC_OK') && defined('CURL_PREREQFUNC_ABORT')
				&& is_int(CURLOPT_PREREQFUNCTION)  && is_int(CURL_PREREQFUNC_OK) && is_int(CURL_PREREQFUNC_ABORT)) {
				// PHP 8.4+ with cURL 7.80+: also check the address (of the host, or of the proxy) that cURL is really connected to
				$curl_options[CURLOPT_PREREQFUNCTION] = static function (\CurlHandle $ch, string $ip, string $local_ip, int $port) use ($checked_url, $url): int {
					if (self::isAllowedConnection($checked_url, $ip, $port)) {
						return CURL_PREREQFUNC_OK;
					}
					Minz_Log::warning("Request cancelled, because the connected address is not in the allowlist [$ip:$port] [" .
						\SimplePie\Misc::url_remove_credentials($url) . ']');
					return CURL_PREREQFUNC_ABORT;
				};
			}
			// TODO: Implement HTTP 1.1 conditional GET If-Modified-Since
			$ch = curl_init();
			if ($ch === false || $url === '') {
				return ['body' => '', 'effective_url' => '', 'redirect_count' => 0, 'fail' => true, 'status' => -500, 'error' => '', 'method' => $c_method];
			}
			curl_setopt_array($ch, [
				CURLOPT_URL => $url,
				CURLOPT_HTTPHEADER => ['Accept: ' . $accept],
				CURLOPT_USERAGENT => FRESHRSS_USERAGENT,
				CURLOPT_CONNECTTIMEOUT => $feed_timeout > 0 ? $feed_timeout : $limits['timeout'],
				CURLOPT_TIMEOUT => $feed_timeout > 0 ? $feed_timeout : $limits['timeout'],
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_ACCEPT_ENCODING => '',	//Enable all encodings
				//CURLOPT_VERBOSE => 1,	// To debug sent HTTP headers
			]);

			// `curl_setopt_array()` stops at the first option that cURL refuses (e.g. a string too long): then cancel the request,
			// instead of sending it without the following options, e.g. without its proxy
			$options_set = curl_setopt_array($ch, $options) && curl_setopt_array($ch, $system_curl_options);

			$responseHeaders = '';
			curl_setopt($ch, CURLOPT_HEADERFUNCTION, function (\CurlHandle $ch, string $header) use (&$responseHeaders): int {
				if (trim($header) !== '') {	// Skip e.g. separation with trailer headers
					$responseHeaders .= $header;
				}
				return strlen($header);
			});

			if (isset($attributes['ssl_verify'])) {
				curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, empty($attributes['ssl_verify']) ? 0 : 2);
				curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, (bool)$attributes['ssl_verify']);
				if (empty($attributes['ssl_verify'])) {
					curl_setopt($ch, CURLOPT_SSL_CIPHER_LIST, 'DEFAULT@SECLEVEL=1');
				}
			}

			if (defined('CURLOPT_PROTOCOLS_STR') && is_int(CURLOPT_PROTOCOLS_STR)) {
				$curl_options[CURLOPT_PROTOCOLS_STR] = 'http,https';
				if (defined('CURLOPT_REDIR_PROTOCOLS_STR') && is_int(CURLOPT_REDIR_PROTOCOLS_STR)) {
					$curl_options[CURLOPT_REDIR_PROTOCOLS_STR] = 'http,https';
				}
			} elseif (defined('CURLPROTO_HTTP') && defined('CURLPROTO_HTTPS')) {
				// Legacy PHP 8.2-
				if (defined('CURLOPT_PROTOCOLS')) {
					$curl_options[CURLOPT_PROTOCOLS] = CURLPROTO_HTTP | CURLPROTO_HTTPS;
				}
				if (defined('CURLOPT_REDIR_PROTOCOLS')) {
					$curl_options[CURLOPT_REDIR_PROTOCOLS] = CURLPROTO_HTTP | CURLPROTO_HTTPS;
				}
			}

			$options_set = $options_set && curl_setopt_array($ch, $curl_options) &&
				// Same address (with explicit port) as checked above, because the default proxy port of cURL varies
				($proxy === '' || curl_setopt_array($ch, [CURLOPT_PROXY => $proxy, CURLOPT_PROXYTYPE => $proxy_type, CURLOPT_PROXYPORT => 0])) &&
				curl_setopt($ch, CURLOPT_FOLLOWLOCATION, false);	// We handle HTTP redirections manually for security
			if (!$options_set) {	// E.g. without the proxy or `CURLOPT_RESOLVE`, cURL would connect to an address not checked
				// With recent versions of libcurl (e.g. 8.14), `curl_error()` names the refused option: `setopt 0x2714 got bad argument` for `CURLOPT_PROXY`
				Minz_Log::warning('Error fetching content: cURL refused an option: ' . curl_error($ch) . ' [' . \SimplePie\Misc::url_remove_credentials($url) . ']');
				return ['body' => '', 'effective_url' => '', 'redirect_count' => 0, 'fail' => true, 'status' => -500,
					'error' => 'cURL refused an option', 'method' => $c_method];
			}

			$body = curl_exec($ch);
			$c_status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
			$c_content_type = '' . curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
			$c_effective_url = curl_getinfo($ch, CURLINFO_EFFECTIVE_URL);
			$c_error = curl_error($ch);

			$headers = [];
			if ($body !== false) {
				$responseHeaders .= "\r\n";
				$responseHeaders = \SimplePie\HTTP\Parser::prepareHeaders($responseHeaders);
				$parser = new \SimplePie\HTTP\Parser($responseHeaders);
				if ($parser->parse()) {
					$headers = $parser->headers;
				}
			}

			if (in_array($c_status, [301, 302, 303, 307, 308], true)) {
				// Handle the redirect by making another request
				$location = isset($headers['location']) ? \SimplePie\Misc::absolutize_url($headers['location'], $url) : false;
				if ($location === false || !\SimplePie\Misc::is_remote_uri($location)) {
					Minz_Log::warning('Invalid redirect location: malformed URL “' . ($headers['location'] ?? '') . '“');
					$fail = true;
					$body = '';
					break;
				}
				// Intended: like cURL, whose redirects are only replaced here to check each address before the request, and not like browsers.
				// The cookies and the authentication are not sent to another origin, but the other custom HTTP headers are (e.g. `X-Api-Key`),
				// while a browser would ask that origin first (CORS). The body of a POST is also sent for 307 and 308 (see below).
				// Removing them could break feeds.
				if (!self::compareURLOrigins($url, $location)) {
					unset($curl_options[CURLOPT_COOKIE]);
					unset($curl_options[CURLOPT_USERPWD]);
					unset($options[CURLOPT_COOKIE]);
					unset($options[CURLOPT_USERPWD]);
					if (is_array($options[CURLOPT_HTTPHEADER] ?? null)) {
						$options[CURLOPT_HTTPHEADER] = array_filter($options[CURLOPT_HTTPHEADER], fn(mixed $header): bool =>
							is_string($header) && !preg_match('/^(Cookie|Authorization)\\s*:/i', $header));
					}
					if (is_array($curl_options[CURLOPT_HTTPHEADER] ?? null)) {
						$curl_options[CURLOPT_HTTPHEADER] = array_filter($curl_options[CURLOPT_HTTPHEADER], fn(mixed $header): bool =>
							is_string($header) && !preg_match('/^(Cookie|Authorization)\\s*:/i', $header));
					}
				}
				$redirs++;
				if ($redirs > $max_redirs) {
					Minz_Log::warning('Error fetching content: Too many redirects were hit [' . \SimplePie\Misc::url_remove_credentials($original_url) . ']');
					$fail = true;
					$body = '';
					break;
				}
				if (self::isPost($options, $curl_options) &&
					in_array($c_status, [301, 302, 303], true)) {	// Not for 307 and 308, which must not change the HTTP method
					unset($curl_options[CURLOPT_POST]);
					unset($curl_options[CURLOPT_POSTFIELDS]);
					unset($options[CURLOPT_POST]);
					unset($options[CURLOPT_POSTFIELDS]);
					if (is_array($options[CURLOPT_HTTPHEADER] ?? null)) {
						$options[CURLOPT_HTTPHEADER] = array_filter($options[CURLOPT_HTTPHEADER], fn(mixed $header): bool =>
							is_string($header) && !str_starts_with(strtolower(trim($header)), 'content-type:'));
					}
					if (is_array($curl_options[CURLOPT_HTTPHEADER] ?? null)) {
						$curl_options[CURLOPT_HTTPHEADER] = array_filter($curl_options[CURLOPT_HTTPHEADER], fn(mixed $header): bool =>
							is_string($header) && !str_starts_with(strtolower(trim($header)), 'content-type:'));
					}
				}
				$url = $location;
				continue;
			}

			$fail = $c_status < 200 || $c_status >= 300 || $c_error != '' || $body === false;
			if ($fail) {
				$body = '';
				Minz_Log::warning('Error fetching content: HTTP code ' . $c_status . ': ' . $c_error . ' ' . $url);
				if (in_array($c_status, [429, 503], true)) {
					$retryAfter = FreshRSS_http_Util::setRetryAfter($url, $proxy, $headers['retry-after'] ?? '');
					if ($c_status === 429) {
						$errorMessage = 'HTTP 429 Too Many Requests! [' . \SimplePie\Misc::url_remove_credentials($url) . ']';
					} elseif ($c_status === 503) {
						$errorMessage = 'HTTP 503 Service Unavailable! [' . \SimplePie\Misc::url_remove_credentials($url) . ']';
					}
					if ($retryAfter > 0) {
						Minz_Log::warning($errorMessage . ' We may retry after ' . date('c', $retryAfter));
					}
				}
			} elseif (!is_string($body) || strlen($body) === 0) { // TODO: Implement HTTP 410 Gone
				$body = '';
			} else {
				if (in_array($type, ['html', 'json', 'opml', 'text', 'xml'], true)) {
					$body = trim($body, " \n\r\t\v");	// Do not trim \x00 to avoid breaking a BOM
				}
				if (in_array($type, ['html', 'xml', 'opml', 'text'], true)) {
					$body = self::enforceHttpEncoding($body, $c_content_type);
				}
				if (in_array($type, ['html'], true)) {
					if (stripos($c_content_type, 'text/plain') !== false) {
						// Plain text to be displayed as preformatted text. Prefixed with UTF-8 BOM
						if (str_starts_with($body, "\xEF\xBB\xBF")) {
							$body = substr($body, 3);
						}
						$body = "\xEF\xBB\xBF" . '<pre class="text-plain">' . htmlspecialchars($body, ENT_NOQUOTES, 'UTF-8') . '</pre>';
					} else {
						$body = self::enforceHtmlBase($body, $c_effective_url);
					}
				}
			}
			break;
		}

		if ($cachePath !== null && file_put_contents($cachePath, $body) === false) {
			Minz_Log::warning("Error saving cache for $url");
		}

		return ['body' => $body, 'effective_url' => $c_effective_url, 'redirect_count' => $redirs,
			'fail' => $fail, 'status' => $c_status, 'error' => $c_error, 'method' => $c_method];
	}

	/**
	 * Converts an IP (v4 or v6) to a binary representation using inet_pton
	 *
	 * @param string $ip the IP to convert
	 * @return string a binary representation of the specified IP
	 */
	private static function ipToBits(string $ip): string {
		$binaryip = '';
		foreach (str_split(inet_pton($ip) ?: '') as $char) {
			$binaryip .= str_pad(decbin(ord($char)), 8, '0', STR_PAD_LEFT);
		}
		return $binaryip;
	}

	/**
	 * Check if an ip belongs to the provided range (in CIDR format)
	 *
	 * @param string $ip the IP that we want to verify (ex: 192.168.16.1)
	 * @param string $range the range to check against (ex: 192.168.16.0/24)
	 * @return bool true if the IP is in the range, otherwise false
	 */
	private static function checkCIDR(string $ip, string $range): bool {
		$binary_ip = self::ipToBits($ip);
		if ($binary_ip === '') {
			return false;
		}
		$split = explode('/', $range);

		$subnet = $split[0] ?? '';
		if ($subnet == '') {
			return false;
		}
		$binary_subnet = self::ipToBits($subnet);
		if ($binary_subnet === '') {
			return false;
		}
		if (strlen($binary_ip) !== strlen($binary_subnet)) {
			return false;	// Do not mix IPv4 and IPv6
		}

		$max_mask_bits = str_contains($ip, ':') ? 128 : 32;
		// A range without a subnet is a single address, like Apache’s mod_remoteip accepts
		$mask_bits_str = $split[1] ?? (string)$max_mask_bits;
		if (!ctype_digit($mask_bits_str)) {
			return false;
		}
		$mask_bits = (int)$mask_bits_str;
		if ($mask_bits < 0 || $mask_bits > $max_mask_bits) {
			return false;	// Reject invalid mask bits lengths
		}
		if ($mask_bits === 0) {
			return true;
		}

		$ip_net_bits = substr($binary_ip, 0, $mask_bits);
		$subnet_bits = substr($binary_subnet, 0, $mask_bits);
		return $ip_net_bits === $subnet_bits;
	}

	/**
	 * Whether $ip is outside the global answer ranges
	 */
	private static function isNonGlobalIp(string $ip): bool {
		if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_GLOBAL_RANGE) === false) {
			return true;
		}
		// `FILTER_FLAG_GLOBAL_RANGE` does not reject all special-use ranges
		foreach (self::ADDITIONAL_NON_GLOBAL_RANGES as $range) {
			if (self::checkCIDR($ip, $range)) {
				return true;
			}
		}
		return false;
	}

	/**
	 * Check if the client (e.g. last proxy) is allowed to send unsafe headers.
	 * This uses the `TRUSTED_PROXY` environment variable or the `trusted_sources` configuration option to get an array of the authorized ranges,
	 * The connection IP is obtained from the `CONN_REMOTE_ADDR`
	 * (if available, to be robust even when using Apache mod_remoteip) or `REMOTE_ADDR` environment variables.
	 * @return bool true if the sender’s IP is in one of the ranges defined in the configuration, else false
	 */
	public static function checkTrustedIP(): bool {
		if (!FreshRSS_Context::hasSystemConf()) {
			return false;
		}
		$remoteIp = Minz_Request::connectionRemoteAddress();
		if ($remoteIp === '') {
			return false;
		}
		$trusted = getenv('TRUSTED_PROXY');
		if ($trusted != 0 && is_string($trusted)) {
			$trusted = preg_split('/\s+/', $trusted, -1, PREG_SPLIT_NO_EMPTY);
		}
		if (!is_array($trusted) || empty($trusted)) {
			$trusted = FreshRSS_Context::systemConf()->trusted_sources;
		}
		foreach ($trusted as $cidr) {
			if (self::checkCIDR($remoteIp, $cidr)) {
				return true;
			}
		}
		return false;
	}

	public static function httpAuthUser(bool $onlyTrusted = true): string {
		$auths = array_unique(array_filter(
			array_intersect_key($_SERVER, ['REMOTE_USER' => '', 'REDIRECT_REMOTE_USER' => '', 'HTTP_REMOTE_USER' => '', 'HTTP_X_WEBAUTH_USER' => '']),
			fn($value): bool => is_string($value) && $value !== ''
		));
		if (count($auths) > 1) {
			Minz_Log::warning('Multiple HTTP authentication headers!');
			return '';
		}

		if (!empty($_SERVER['REMOTE_USER']) && is_string($_SERVER['REMOTE_USER'])) {
			return $_SERVER['REMOTE_USER'];
		}
		if (!empty($_SERVER['REDIRECT_REMOTE_USER']) && is_string($_SERVER['REDIRECT_REMOTE_USER'])) {
			return $_SERVER['REDIRECT_REMOTE_USER'];
		}
		if (!$onlyTrusted || self::checkTrustedIP()) {
			if (!empty($_SERVER['HTTP_REMOTE_USER']) && is_string($_SERVER['HTTP_REMOTE_USER'])) {
				return $_SERVER['HTTP_REMOTE_USER'];
			}
			if (!empty($_SERVER['HTTP_X_WEBAUTH_USER']) && is_string($_SERVER['HTTP_X_WEBAUTH_USER'])) {
				return $_SERVER['HTTP_X_WEBAUTH_USER'];
			}
		}
		return '';
	}
}
