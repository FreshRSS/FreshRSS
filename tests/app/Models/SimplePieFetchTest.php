<?php
declare(strict_types=1);

final class SimplePieFetchTest extends \PHPUnit\Framework\TestCase {

	/** A proxy refused by cURL (here too long for libcurl) must cancel the request, instead of connecting directly to the URL. */
	public function test_failsWhenCurlRefusesTheProxy(): void {
		$server = stream_socket_server('tcp://127.0.0.1:0');
		self::assertIsResource($server);
		$address = stream_socket_get_name($server, false);
		self::assertIsString($address);
		try {
			$file = new FreshRSS_SimplePieFetch('http://' . $address . '/feed.xml', timeout: 2, curl_options: [
				CURLOPT_PROXY => str_repeat('a', 8_000_001) . '@1.1.1.1:3128',
				CURLOPT_PROXYTYPE => CURLPROXY_HTTP,
			]);
			self::assertFalse($file->success);
			self::assertSame('cURL refused an option', $file->error);
			self::assertFalse(@stream_socket_accept($server, 0), 'Direct connection to the URL');
		} finally {
			fclose($server);
		}
	}
}
