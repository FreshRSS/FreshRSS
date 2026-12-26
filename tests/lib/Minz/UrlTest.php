<?php
declare(strict_types=1);

require_once LIB_PATH . '/Minz/Url.php';

use PHPUnit\Framework\Attributes\DataProvider;

final class UrlTest extends \PHPUnit\Framework\TestCase {
	/**
	 * @return list<array{string,string}>
	 */
	public static function provideResolveRelativeParts(): array {
		return [
			['http://example.com/test/./../', 'http://example.com/'],
			['http://example.com/test/./../i', 'http://example.com/i'],
			['https://example.com:8443/a/b/../../c/', 'https://example.com:8443/c/'],
			['http://example.com/a/./b', 'http://example.com/a/b'],
			['http://example.com/../a', 'http://example.com/a'],
			['http://example.com/a/b?x=1#fragment', 'http://example.com/a/b?x=1#fragment'],
			['http://example.com/a/../b?x=1#fragment', 'http://example.com/b?x=1#fragment'],
		];
  }

	#[DataProvider('provideResolveRelativeParts')]
	public function testResolveRelativeParts(string $url, string $expected): void {
		self::assertSame($expected, _resolveRelativeParts($url));
  }
}



