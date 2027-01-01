<?php
declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;

final class RequestTest extends \PHPUnit\Framework\TestCase {
	/**
	 * @return list<array{string,bool}>
	 */
	public static function provideServerIsPublic(): array {
		return [
			['http://[::1]/', false],
			['http://[2001:4860:4860::8888]/', true],
			['http://[fe80::1]/', false],
			['http://0.0.0.0/', false],
			['http://10.0.0.1/', false],
			['http://127.0.0.1/', false],
			['http://169.254.0.1/', false],
			['http://169.254.169.254/', false],
			['http://172.16.0.1/', false],
			['http://192.168.1.1/', false],
			['http://8.8.8.8/', true],
			['http://example.com/', true],
			['http://localhost/', false],
		];
	}

	#[DataProvider('provideServerIsPublic')]
	public function testServerIsPublic(string $address, bool $expected): void {
		self::assertSame($expected, Minz_Request::serverIsPublic($address, allowDnsResolve: false));
	}

	/**
	 * @return list<array{string,bool}>
	 */
	public static function provideServerIsPublicWithSplitHorizon(): array {
		return [
			['http://[::1]/', false],
			['http://0.0.0.0/', false],
			['http://10.0.0.1/', false],
			['http://127.0.0.1/', false],
			['http://169.254.169.254/', false],
			['http://172.16.0.1/', false],
			['http://192.168.1.1/', false],
			['http://8.8.8.8/', true],
			['http://localhost/', false],
		];
	}

	#[DataProvider('provideServerIsPublicWithSplitHorizon')]
	public function testServerIsPublicWithSplitHorizon(string $address, bool $expected): void {
		self::assertSame($expected, Minz_Request::serverIsPublicWithSplitHorizon($address));
	}
}
