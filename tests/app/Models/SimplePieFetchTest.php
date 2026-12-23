<?php
declare(strict_types=1);

final class SimplePieFetchTest extends \PHPUnit\Framework\TestCase {

	#[\Override]
	protected function setUp(): void {
		FreshRSS_Context::initSystem(reload: true);
		FreshRSS_Context::systemConf()->_attribute('simplepie_syslog_enabled', false);
	}

	public function test_retryAfterIsStoredForRequestedUrlNotRedirectTarget(): void {
		$requestedUrl = 'https://attacker.example.test/feed';
		$finalUrl = 'https://victim.example.test/limited';
		$getRetryAfterFile = new ReflectionMethod(FreshRSS_http_Util::class, 'getRetryAfterFile');
		$requestedFile = $getRetryAfterFile->invoke(null, $requestedUrl, '');
		$finalFile = $getRetryAfterFile->invoke(null, $finalUrl, '');
		self::assertIsString($requestedFile);
		self::assertIsString($finalFile);
		@unlink($requestedFile);
		@unlink($finalFile);

		$fetch = (new ReflectionClass(FreshRSS_SimplePieFetch::class))->newInstanceWithoutConstructor();
		$initialUrl = new ReflectionProperty(FreshRSS_SimplePieFetch::class, 'initial_url');
		$initialUrl->setValue($fetch, $requestedUrl);
		$fetch->url = $finalUrl;
		$fetch->status_code = 503;
		$onHttpResponse = new ReflectionMethod(FreshRSS_SimplePieFetch::class, 'on_http_response');
		try {
			$onHttpResponse->invoke($fetch, "HTTP/1.1 503 Service Unavailable\r\nRetry-After: 600\r\n\r\n", []);
			self::assertFileExists($requestedFile);
			self::assertFileDoesNotExist($finalFile);
		} finally {
			@unlink($requestedFile);
			@unlink($finalFile);
		}
	}
}
