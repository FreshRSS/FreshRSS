<?php
declare(strict_types=1);

final class LibRssTest extends \PHPUnit\Framework\TestCase {

	public function test_date_languages_keeps_distinct_short_month_names(): void {
		if (!class_exists(ResourceBundle::class) || !in_array('fr_CA', ResourceBundle::getLocales('') ?: [], true)) {
			self::markTestSkipped('The intl extension with French Canadian data is required');
		}
		$languages = date_languages();
		self::assertArrayHasKey('fr', $languages);
		self::assertArrayHasKey('fr_CA', $languages);
	}

	public function test_escapeToUnicodeAlternative(): void {
		self::assertSame('a＆b＜c＞d\'"^?', escapeToUnicodeAlternative('a&b<c>d\'"^?', false));
		self::assertSame('a’b＂c＾d？e＼f／g，h；i', escapeToUnicodeAlternative('a\'b"c^d?e\\f/g,h;i', true));
		self::assertSame('＆＜＞’＂＾？＼／，；', escapeToUnicodeAlternative('&<>\'"^?\\/,;', true));
	}
}
