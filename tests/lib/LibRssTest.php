<?php
declare(strict_types=1);

final class LibRssTest extends \PHPUnit\Framework\TestCase {

	public function test_escapeToUnicodeAlternative(): void {
		self::assertSame('a＆b＜c＞d\'"^?', escapeToUnicodeAlternative('a&b<c>d\'"^?', false));
		self::assertSame('a’b＂c＾d？e＼f／g，h；i', escapeToUnicodeAlternative('a\'b"c^d?e\\f/g,h;i', true));
		self::assertSame('＆＜＞’＂＾？＼／，；', escapeToUnicodeAlternative('&<>\'"^?\\/,;', true));
	}
}
