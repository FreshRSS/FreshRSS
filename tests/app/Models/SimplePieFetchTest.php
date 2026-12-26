<?php
declare(strict_types=1);

final class SimplePieFetchTest extends \PHPUnit\Framework\TestCase {

	#[\Override]
	protected function setUp(): void {
		FreshRSS_Context::initSystem(reload: true);
		FreshRSS_Context::systemConf()->_attribute('simplepie_syslog_enabled', false);
	}

	public function test_retryAfterIsStoredForHostThatAnswered(): void {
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
		$fetch->url = $finalUrl;
		$fetch->status_code = 503;
		$onHttpResponse = new ReflectionMethod(FreshRSS_SimplePieFetch::class, 'on_http_response');
		try {
			$onHttpResponse->invoke($fetch, "HTTP/1.1 503 Service Unavailable\r\nRetry-After: 600\r\n\r\n", []);
			self::assertFileDoesNotExist($requestedFile);
			self::assertFileExists($finalFile);
		} finally {
			@unlink($requestedFile);
			@unlink($finalFile);
		}
	}

	public function test_redirectToHostInRetryAfterPeriodIsRefused(): void {
		$url = 'https://victim.example.test/limited';
		$getRetryAfterFile = new ReflectionMethod(FreshRSS_http_Util::class, 'getRetryAfterFile');
		$file = $getRetryAfterFile->invoke(null, $url, '');
		self::assertIsString($file);
		FreshRSS_http_Util::setRetryAfter($url, '', '600');
		try {
			$fetch = (new ReflectionClass(FreshRSS_SimplePieFetch::class))->newInstanceWithoutConstructor();
			$isRedirect = new ReflectionProperty(FreshRSS_SimplePieFetch::class, 'is_redirect');
			$isRedirect->setValue($fetch, true);
			$fetch->__construct($url, 5, 5, null, 'FreshRSS test', false, []);
			self::assertFalse($fetch->success);
			self::assertSame(429, $fetch->status_code);
		} finally {
			@unlink($file);
		}
	}
}
