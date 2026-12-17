<?php
declare(strict_types=1);

final class UrlTest extends \PHPUnit\Framework\TestCase {

	public function testSerializeRoundTrip(): void {
		$url = ['c' => 'configure', 'a' => 'display', 'params' => ['id' => '5']];
		self::assertSame($url, Minz_Url::unserialize(Minz_Url::serialize($url)));
	}

	public function testUnserializeReturnsAnArrayForInvalidInput(): void {
		// Parameters such as `r` (reauthentication) may be crafted
		self::assertSame([], Minz_Url::unserialize(''));
		self::assertSame([], Minz_Url::unserialize('not base64!'));
		self::assertSame([], Minz_Url::unserialize(base64_encode('42')));
		self::assertSame([], Minz_Url::unserialize(base64_encode('"text"')));
		self::assertSame([], Minz_Url::unserialize(base64_encode('{invalid')));
	}
}
