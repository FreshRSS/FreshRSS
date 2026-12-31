<?php
declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;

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

	public function test_xml_strip_invalid_chars(): void {
		self::assertSame("Tab\t, LF\n, CR\r, é, \u{D7FF}\u{E000}\u{FFFD}\u{10000}\u{10FFFF}",
			xml_strip_invalid_chars("Tab\t, LF\n, CR\r, é, \u{D7FF}\u{E000}\u{FFFD}\u{10000}\u{10FFFF}"));
		self::assertSame('NUL, BEL, ESC, U+FFFE, U+FFFF', xml_strip_invalid_chars("NUL\x00, BEL\x07, ESC\x1B, U+FFFE\u{FFFE}, U+FFFF\u{FFFF}"));
		// Allowed although discouraged
		self::assertSame("DEL\x7F", xml_strip_invalid_chars("DEL\x7F"));
		// Invalid UTF-8 does not make it fail
		$stripped = xml_strip_invalid_chars("a\xC3b\x07");
		self::assertSame(1, preg_match('/^a.?b$/u', $stripped));
	}

	/** @return Traversable<string,array{string|int|float|bool|null,string}> */
	public static function provideXmlEncodeHtmlText(): Traversable {
		yield 'encoded' => ['1 &lt; 2 &amp; 3 &gt; 2 &quot;x&quot; &#039;y&#039;', '1 &lt; 2 &amp; 3 &gt; 2 &quot;x&quot; \'y\''];
		yield 'not encoded' => ['1 < 2 & 3 > 2 "x" \'y\'', '1 &lt; 2 &amp; 3 &gt; 2 &quot;x&quot; \'y\''];
		yield 'encoded twice' => ['&amp;lt;', '&amp;lt;'];
		yield 'HTML entities' => ['&eacute;&nbsp;&check;', "é\u{A0}✓"];
		yield 'cut entity' => ['a &am', 'a &amp;am'];
		yield 'end of CDATA' => [']]>', ']]&gt;'];
		yield 'control character' => ["a\x07b", 'ab'];
		yield 'integer' => [42, '42'];
		yield 'float' => [1.5, '1.5'];
		yield 'boolean' => [true, '1'];
		yield 'null' => [null, ''];
	}

	#[DataProvider('provideXmlEncodeHtmlText')]
	public function test_xml_encode_html_text(string|int|float|bool|null $text, string $expected): void {
		self::assertSame($expected, xml_encode_html_text($text));
	}
}
