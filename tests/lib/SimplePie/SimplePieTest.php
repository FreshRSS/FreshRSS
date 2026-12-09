<?php
declare(strict_types=1);

final class SimplePieTest extends \PHPUnit\Framework\TestCase
{
	public function testSimplePieClassExists(): void {
		self::assertTrue(class_exists(\SimplePie\SimplePie::class));
	}

	public function testSimplePieMiscClassExists(): void {
		self::assertTrue(class_exists(\SimplePie\Misc::class));
	}

	/** @return list<array{string}> */
	public static function provideInvalidIpv6Hosts(): array {
		return [
			['//[.]'],
			['http://[1.2]/'],
			['//[::1:2:3:4:5:6:7:8:9]'],
			['http://[1:2:3:4:5:6:7:8:9::]/'],
			['http://[1::2:3:4:5:6:7:8:9]/'],
		];
	}

	#[\PHPUnit\Framework\Attributes\DataProvider('provideInvalidIpv6Hosts')]
	public function testAbsolutizeUrlInvalidIpv6Host(string $url): void {
		$absolute = \SimplePie\Misc::absolutize_url($url, 'http://example.net/');
		self::assertIsString($absolute);
		self::assertStringNotContainsString('[', $absolute);
	}

	public function testAbsolutizeUrlValidIpv6Host(): void {
		self::assertSame('http://[::1]/a', \SimplePie\Misc::absolutize_url('http://[::1]/a', 'http://example.net/'));
		self::assertSame('http://[::ffff:1.2.3.4]/', \SimplePie\Misc::absolutize_url('http://[::ffff:1.2.3.4]/', 'http://example.net/'));
	}

	public function testAbsolutizeUrlLongPercentEncoding(): void {
		// Long enough for PCRE to fail on the pattern normalising percent-encoded sequences
		$url = 'http://example.net/' . str_repeat('%41', 200_000);
		self::assertSame($url, \SimplePie\Misc::absolutize_url($url, 'http://example.net/'));
	}
}
