<?php
declare(strict_types=1);

final class FreshRSS_SimplePieFetch extends \SimplePie\File
{
	private bool $is_redirect = false;

	public function __construct(string $url, int $timeout = 10, int $redirects = 5,
		?array $headers = null, ?string $useragent = null, bool $force_fsockopen = false, array $curl_options = []) {
		// Redirects re-enter this constructor: do not follow a redirect into a host
		// that is still in its Retry-After period
		$proxy = is_string($curl_options[CURLOPT_PROXY] ?? null) ? $curl_options[CURLOPT_PROXY] : '';
		if ($this->is_redirect && FreshRSS_http_Util::getRetryAfter($url, $proxy) > time()) {
			$this->success = false;
			$this->error = 'Too Many Requests (Retry-After)';
			$this->set_status_code(429);
			$this->set_body_content('');
			return;
		}
		$this->is_redirect = true;

		// Remove case-insensitively default HTTP headers passed by $headers if they are overridden by $curl_options[CURLOPT_HTTPHEADER]
		if (is_array($curl_options[CURLOPT_HTTPHEADER] ?? null) && is_array($headers)) {
			$existingKeys = [];
			foreach ($curl_options[CURLOPT_HTTPHEADER] as $headerLine) {
				if (!is_string($headerLine)) {
					continue;
				}
				$parts = explode(':', $headerLine, 2);
				if (count($parts) >= 2) {
					$existingKeys[strtolower(trim($parts[0]))] = true;
				}
			}
			foreach ($headers as $key => $value) {
				if (isset($existingKeys[strtolower($key)])) {
					unset($headers[$key]);
				}
			}
		}

		if (is_int($curl_options[CURLOPT_MAXREDIRS] ?? null)) {
			$redirects = $curl_options[CURLOPT_MAXREDIRS];
		}
		if ($redirects < 0) {
			$redirects = -1;	// infinite redirects
		}
		if (isset($curl_options[CURLOPT_FOLLOWLOCATION])) {
			if ($curl_options[CURLOPT_FOLLOWLOCATION] == true) {
				unset($curl_options[CURLOPT_FOLLOWLOCATION]);	// Favour the custom SimplePie redirects for security
			} else {
				$curl_options[CURLOPT_FOLLOWLOCATION] = false;
				unset($curl_options[CURLOPT_MAXREDIRS]);
				$redirects = 0;
			}
		}

		parent::__construct($url, $timeout, $redirects, $headers, $useragent, $force_fsockopen, $curl_options);
	}

	#[\Override]
	protected function get_curl_resolve_info(string $url): array|null|false {
		return FreshRSS_http_Util::getCurlResolveInfo($url);
	}

	/**
	 * Called by SimplePie with `CURLOPT_PREREQFUNCTION` (PHP 8.4+ with cURL 7.80+), once cURL is connected.
	 * Only complements `get_curl_resolve_info()`, which refuses an address before connecting (see `FreshRSS_http_Util::isAllowedConnection()`)
	 */
	#[\Override]
	protected function is_curl_connection_allowed(string $url, string $ip, int $port): bool {
		return FreshRSS_http_Util::isAllowedConnection($url, $ip, $port);
	}

	#[\Override]
	protected function on_http_response($response, array $curl_options = []): void {
		if (!\SimplePie\Misc::is_remote_uri($this->get_final_requested_uri())) {
			$this->set_status_code(0);
			$this->set_body_content('');
			$this->error = 'Fetching non-remote URLs is not permitted: “' . $this->get_final_requested_uri() . '“';
			$this->success = false;
			$response = '';
		}

		if (FreshRSS_Context::systemConf()->simplepie_syslog_enabled) {
			syslog(LOG_INFO, 'FreshRSS SimplePie GET ' . $this->get_status_code() . ' ' . \SimplePie\Misc::url_remove_credentials($this->get_final_requested_uri()));
		}

		if (in_array($this->get_status_code(), [429, 503], true)) {
			$parser = new \SimplePie\HTTP\Parser(is_string($response) ? $response : '');
			if ($parser->parse()) {
				$headers = $parser->headers;
			} else {
				$headers = [];
			}

			$proxy = is_string($curl_options[CURLOPT_PROXY] ?? null) ? $curl_options[CURLOPT_PROXY] : '';
			$requestedUrl = $this->get_final_requested_uri(); // Host that actually answered
			$retryAfter = FreshRSS_http_Util::setRetryAfter($requestedUrl, $proxy, $headers['retry-after'] ?? '');
			if ($retryAfter > 0) {
				$domain = parse_url($requestedUrl, PHP_URL_HOST);
				if (is_string($domain) && $domain !== '') {
					if (is_int($port = parse_url($requestedUrl, PHP_URL_PORT))) {
						$domain .= ':' . $port;
					}
					$errorMessage = 'Will retry after ' . date('c', $retryAfter) . ' for domain `' . $domain . '`';
					Minz_Log::notice($errorMessage);
				}
			}
		}
	}
}
