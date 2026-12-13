<?php
declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;

require_once LIB_PATH . '/favicons.php';

final class FaviconsTest extends \PHPUnit\Framework\TestCase {
	/** @return list<array{string,string,string|null}> */
	public static function provideReferer(): array {
		return [
			['https://user:pass@example.net/feed?token=secret#top', 'https://example.net/favicon.ico', 'https://example.net/feed?token=secret'],
			['https://example.net/feed?token=secret', 'https://EXAMPLE.net:443/icon.png', 'https://example.net/feed?token=secret'],
			['https://user:pass@example.net/feed?token=secret', 'https://cdn.example.org/icon.png', 'https://example.net/'],
			['https://example.net/feed', 'https://example.net:8443/icon.png', 'https://example.net/'],
			['http://example.net:8080/feed?token=secret', 'http://example.net/icon.png', 'http://example.net:8080/'],
			['http://example.net/feed?token=secret', 'https://example.net/icon.png', 'http://example.net/'],
			['https://example.net/feed', 'http://example.net/favicon.ico', null],
			// Same origin with an explicit non-default port
			['https://example.net:8443/feed?token=secret', 'https://example.net:8443/icon.png', 'https://example.net:8443/feed?token=secret'],
			// Non-HTTP source: no Referer
			['ftp://example.net/feed?token=secret', 'https://example.net/icon.png', null],
		];
	}

	#[DataProvider('provideReferer')]
	public function testFaviconRefererOptions(string $from, string $to, ?string $expected): void {
		self::assertSame($expected === null ? [] : [CURLOPT_REFERER => $expected], faviconRefererOptions($from, $to));
	}
}
