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

	#[DataProvider('provideLazyimg')]
	public function test_lazyimg(string $content, string $expected): void {
		self::assertSame($expected, lazyimg($content));
	}

	/**
	 * Whether the legacy libxml2 parser (PHP < 8.4) serializes the HTML back identically, as `lazyimg()` requires.
	 * This depends on the version of libxml2: e.g. 2.15 escapes `<` and `>` in attribute values, which it always writes in double quotes.
	 */
	private static function legacyRoundTrips(string $html): bool {
		$document = Dom\HTMLDocument::createFromString('<!DOCTYPE html><html><head><meta http-equiv="Content-Type" content="text/html; charset=utf-8" />' .
			'</head><body><div>' . $html, LIBXML_NOERROR);
		$div = $document->getElementsByTagName('div')->item(0);
		return $div !== null && substr($document->saveHTML($div), strlen('<div>'), -strlen('</div>')) === $html;
	}

	/**
	 * HTML that the legacy libxml2 parser (PHP < 8.4) does not serialize back identically, or may parse differently than Web browsers,
	 * is left unchanged on PHP < 8.4, whereas the HTML5 parser (PHP 8.4+) normalizes it.
	 */
	#[DataProvider('provideLazyimgByParser')]
	public function test_lazyimg_by_parser(string $content, string $expectedHtml5, string $expectedLegacy): void {
		self::assertSame(\PHP_VERSION_ID >= 80400 ? $expectedHtml5 : (self::legacyRoundTrips($content) ? $expectedLegacy : $content), lazyimg($content));
	}

	/**
	 * Sanitized like at feed refresh, then lazy loading at display: `loading="lazy"` may only be added to the real elements,
	 * which a first and a last image surround, and nothing else may change.
	 * The number of real elements may differ by parser, as the sanitizer uses the same parser,
	 * and with the legacy libxml2 parser by version (2.15 parses e.g. `<xmp>` like the HTML5 parser).
	 */
	#[DataProvider('provideLazyimgSanitized')]
	public function test_lazyimg_sanitized(string $content, int $lazyElementsHtml5, ?int $lazyElementsLegacy = null): void {
		$lazyElements = \PHP_VERSION_ID >= 80400 ? [$lazyElementsHtml5] : [$lazyElementsLegacy ?? $lazyElementsHtml5, $lazyElementsHtml5];
		$sanitized = FreshRSS_SimplePieCustom::sanitizeHTML(
			'<p><img src="https://example.net/first.png"></p>' . $content . '<p><img src="https://example.net/last.png"></p>', 'https://example.net/');
		self::assertStringNotContainsString(' loading="lazy"', $sanitized);
		$result = lazyimg($sanitized);
		self::assertSame($sanitized, str_replace(' loading="lazy"', '', $result));
		self::assertContains(substr_count($result, ' loading="lazy"'), $lazyElements);
		self::assertStringStartsWith('<p><img src="https://example.net/first.png" loading="lazy"></p>', $result);
	}

	public function test_lazyimg_long_attributes(): void {
		$long = str_repeat('a', 100_000);
		$placeholder = Minz_Url::display('/themes/icons/grey.gif');
		self::assertSame('<img alt="' . $long . '" src="a.png" loading="lazy">', lazyimg('<img alt="' . $long . '" src="a.png">'));
		self::assertSame('<video data-x="' . $long . '" poster="' . $placeholder . '" data-original="p.jpg"></video>',
			lazyimg('<video data-x="' . $long . '" poster="p.jpg"></video>'));
	}

	/** @return array<string,array{string,string}> */
	public static function provideLazyimg(): array {
		$placeholder = Minz_Url::display('/themes/icons/grey.gif');
		return [
			'ordinary image' => ['<img src="a.png">', '<img src="a.png" loading="lazy">'],
			'multiple tags' => ['<img src="1.png"><iframe src="2.html" width="9"></iframe>',
				'<img src="1.png" loading="lazy"><iframe src="2.html" width="9" loading="lazy"></iframe>'],
			'video poster' => ['<video poster="p.jpg"></video>', '<video poster="' . $placeholder . '" data-original="p.jpg"></video>'],
			'video poster with other attributes' => ['<video poster="p.jpg" width="9"></video>',
				'<video poster="' . $placeholder . '" width="9" data-original="p.jpg"></video>'],
			'video without poster untouched' => ['<video src="v.mp4"></video>', '<video src="v.mp4"></video>'],
			'video with empty poster untouched' => ['<video poster="" src="v.mp4"></video>', '<video poster="" src="v.mp4"></video>'],
			'track element' => ['<track src="t.vtt">', '<track src="' . $placeholder . '" data-original="t.vtt">'],
			'video and track elements' => ['<video poster="p.jpg" width="9"><track src="t.vtt" srclang="en"></video>',
				'<video poster="' . $placeholder . '" width="9" data-original="p.jpg">'
					. '<track src="' . $placeholder . '" srclang="en" data-original="t.vtt"></video>'],
			'track data-src is not rewritten' => ['<track data-src="x.vtt">', '<track data-src="x.vtt">'],
			'poster inside attribute value untouched' => ['<video title="poster=" src="v.mp4"></video>',
				'<video title="poster=" src="v.mp4"></video>'],
			'poster inside another attribute value' => ['<video title="poster=" poster="p.jpg"></video>',
				'<video title="poster=" poster="' . $placeholder . '" data-original="p.jpg"></video>'],
			'src inside another attribute value' => ['<track title="src=" src="t.vtt">',
				'<track title="src=" src="' . $placeholder . '" data-original="t.vtt">'],
			'legacy video data-original untouched' => ['<video data-original="p.jpg" poster="p.jpg"></video>',
				'<video data-original="p.jpg" poster="p.jpg"></video>'],
			'legacy track data-original untouched' => ['<track data-original="t.vtt" src="t.vtt">', '<track data-original="t.vtt" src="t.vtt">'],

			'already lazy' => ['<img loading=lazy src="a.png">', '<img loading=lazy src="a.png">'],
			'deliberate eager opt-out kept' => ['<img loading="eager" src="a.png">', '<img loading="eager" src="a.png">'],
			'legacy data-original untouched' => ['<iframe data-original="x.pdf" src="alias.pdf"></iframe>',
				'<iframe data-original="x.pdf" src="alias.pdf"></iframe>'],
			'tag name boundary' => ['<imgish src="a.png"></imgish>', '<imgish src="a.png"></imgish>'],
			'no media' => ['<p title="<img src=x>">Text</p>', '<p title="<img src=x>">Text</p>'],
			'iframe data-src is not rewritten' => ['<iframe data-src="javascript:x()"></iframe>',
				'<iframe data-src="javascript:x()" loading="lazy"></iframe>'],

			'comment of full content' => ['<!-- FULLCONTENT 0a1b start //--><img src="a.png"><!-- FULLCONTENT 0a1b end //-->',
				'<!-- FULLCONTENT 0a1b start //--><img src="a.png" loading="lazy"><!-- FULLCONTENT 0a1b end //-->'],
			'processing instruction' => ['<?pi <img title="?><p title=" src="u.png">', '<?pi <img title="?><p title=" src="u.png">'],
		];
	}

	/** @return array<string,array{string,string,string}> */
	public static function provideLazyimgByParser(): array {
		$placeholder = Minz_Url::display('/themes/icons/grey.gif');
		return [
			// HTML of the issue #9812, as stored by PHP 8.4+, which does not escape `<` and `>` in attribute values
			'tags in an attribute value' => [
				'<div data-v="{&quot;embedCode&quot;:&quot;<iframe src=\&quot;p.html\&quot;></iframe>&quot;}">t</div><img src="a.png">',
				'<div data-v="{&quot;embedCode&quot;:&quot;<iframe src=\&quot;p.html\&quot;></iframe>&quot;}">t</div><img src="a.png" loading="lazy">',
				'<div data-v="{&quot;embedCode&quot;:&quot;<iframe src=\&quot;p.html\&quot;></iframe>&quot;}">t</div><img src="a.png">',
			],
			// Same, as stored by PHP < 8.4
			'escaped tags in an attribute value' => [
				'<div data-v=\'{"embedCode":"&lt;iframe src=\"p.html\"&gt;&lt;/iframe&gt;"}\'>t</div><img src="a.png">',
				'<div data-v="{&quot;embedCode&quot;:&quot;<iframe src=\&quot;p.html\&quot;></iframe>&quot;}">t</div><img src="a.png" loading="lazy">',
				'<div data-v=\'{"embedCode":"&lt;iframe src=\"p.html\"&gt;&lt;/iframe&gt;"}\'>t</div><img src="a.png" loading="lazy">',
			],
			'tags in attribute values of lazy elements' => [
				'<img alt="<img x> <img y> <video poster=p.jpg>" src="a.png"><video title="<track src=t.vtt>" poster="p.jpg"></video>',
				'<img alt="<img x> <img y> <video poster=p.jpg>" src="a.png" loading="lazy">'
					. '<video title="<track src=t.vtt>" poster="' . $placeholder . '" data-original="p.jpg"></video>',
				'<img alt="<img x> <img y> <video poster=p.jpg>" src="a.png"><video title="<track src=t.vtt>" poster="p.jpg"></video>',
			],
			'tags in single-quoted attribute values' => [
				'<p title=\'<iframe x="y">\'><img src="a.png"></p>',
				'<p title="<iframe x=&quot;y&quot;>"><img src="a.png" loading="lazy"></p>',
				'<p title=\'<iframe x="y">\'><img src="a.png"></p>',
			],
			'tag-like and attribute-like values' => [
				'<img alt="a>b" title="src=" src="a.png"><p title="<img x>">t</p>',
				'<img alt="a>b" title="src=" src="a.png" loading="lazy"><p title="<img x>">t</p>',
				'<img alt="a>b" title="src=" src="a.png"><p title="<img x>">t</p>',
			],
			// The legacy libxml2 (2.15+) serialises the attribute value escaped, so it does not round-trip
			'value holding a comment and a tag' => [
				'<img alt="src=" title=" <!-- ><a href=x>t</a><i title=--> " src="u.png">',
				'<img alt="src=" title=" <!-- ><a href=x>t</a><i title=--> " src="u.png" loading="lazy">',
				'<img alt="src=" title=" <!-- ><a href=x>t</a><i title=--> " src="u.png" loading="lazy">',
			],
			'single quote look-alike' => [
				'<img alt=\'" src=\' title="x\' onerror=\'e()\' data-x=" src="u.png">',
				'<img alt="&quot; src=" title="x\' onerror=\'e()\' data-x=" src="u.png" loading="lazy">',
				'<img alt=\'" src=\' title="x\' onerror=\'e()\' data-x=" src="u.png" loading="lazy">',
			],
			'case insensitive' => [
				'<IMG SRC="A.PNG"><IFRAME SRC="F.HTML"></IFRAME><VIDEO POSTER="P.JPG"></VIDEO>',
				'<img src="A.PNG" loading="lazy"><iframe src="F.HTML" loading="lazy"></iframe><video poster="' . $placeholder . '" data-original="P.JPG"></video>',
				'<IMG SRC="A.PNG"><IFRAME SRC="F.HTML"></IFRAME><VIDEO POSTER="P.JPG"></VIDEO>',
			],
			'image element' => [
				'<image src="a.png"></image>',
				'<img src="a.png" loading="lazy">',
				'<image src="a.png" loading="lazy"></image>',
			],
			'unclosed iframe' => [
				'<iframe src="a.html">',
				'<iframe src="a.html" loading="lazy"></iframe>',
				'<iframe src="a.html">',
			],
			'stray end tag' => [
				'<p>a</p></div><img src="a.png">',
				'<p>a</p><img src="a.png" loading="lazy">',
				'<p>a</p></div><img src="a.png">',
			],
			'end tag untouched' => ['</img src="a.png"><p>t</p>', '</img src="a.png"><p>t</p>', '</img src="a.png"><p>t</p>'],
			// Raw text elements, such as `<xmp>` (HTML of the regular expression based fix bypass, as stored by PHP 8.4+)
			'xmp ended in an attribute value' => [
				'<xmp><p title="</xmp><p title="<b x=1> <img y=1><b>INJECTED_ELEMENT</b>">t</p><img src="a.png">',
				'<xmp><p title="</xmp><p title="<b x=1> <img y=1><b>INJECTED_ELEMENT</b>">t</p><img src="a.png" loading="lazy">',
				'<xmp><p title="</xmp><p title="<b x=1> <img y=1><b>INJECTED_ELEMENT</b>">t</p><img src="a.png">',
			],
			'raw text elements' => [
				'<xmp><img src="x.png"></xmp><iframe src="f.html"><img src="y.png"></iframe><noembed><img src="z.png"></noembed>'
					. '<noframes><img src="w.png"></noframes><textarea><img src="v.png"></textarea><img src="a.png">',
				'<xmp><img src="x.png"></xmp><iframe src="f.html" loading="lazy"><img src="y.png"></iframe><noembed><img src="z.png"></noembed>'
					. '<noframes><img src="w.png"></noframes><textarea>&lt;img src="v.png"&gt;</textarea><img src="a.png" loading="lazy">',
				'<xmp><img src="x.png"></xmp><iframe src="f.html"><img src="y.png"></iframe><noembed><img src="z.png"></noembed>'
					. '<noframes><img src="w.png"></noframes><textarea><img src="v.png"></textarea><img src="a.png">',
			],
			'plaintext' => [
				'<img src="a.png"><plaintext><img src="x.png"></plaintext>',
				'<img src="a.png"><plaintext><img src="x.png"></plaintext>',	// Not stable when parsed again
				'<img src="a.png"><plaintext><img src="x.png"></plaintext>',
			],
			// Parsed with scripting disabled server-side, but enabled in Web browsers
			'noscript' => [
				'<noscript><img src="x.png"></noscript><img src="a.png">',
				'<noscript><img src="x.png"></noscript><img src="a.png">',
				'<noscript><img src="x.png"></noscript><img src="a.png">',
			],
			'abruptly closed comment' => [
				'<!--><img src="a.png"> -->',
				'<!----><img src="a.png" loading="lazy"> --&gt;',
				'<!--><img src="a.png"> -->',
			],
			'comment closed by --!>' => [
				'<!-- c --!><img src="a.png"> -->',
				'<!-- c --><img src="a.png" loading="lazy"> --&gt;',
				'<!-- c --!><img src="a.png"> -->',
			],
		];
	}

	/** @return array<string,array{0:string,1:int,2?:int}> */
	public static function provideLazyimgSanitized(): array {
		return [
			// Test cases of #9812
			'player configuration' => ['<article class="container"><div data-v="{&quot;embedCode&quot;:&quot;&lt;iframe src=\&quot;'
				. 'p.html\&quot;&gt;&lt;/iframe&gt;&quot;,&quot;legal&quot;:&quot;LEAKED&quot;}">Article text</div></article>', 2],
			'injection' => ['<p title="<img x=1> onclick=injected_attr><b>INJECTED_ELEMENT</b><form action=https://example.org/>'
				. '<button>INJECTED_FORM</button></form><script>INJECTED_SCRIPT</script>">Article text</p>', 2],
			'comment in an attribute value' => ['<p title="<!--<img x=1> onclick=injected_attr><b>INJECTED_ELEMENT</b>-->">Article text</p>', 2],
			'xmp bypass' => ['<xmp><p title="</xmp><p title="<b x=1> <img y=1><b>INJECTED_ELEMENT</b>">Article text</p>', 2, 1],
			'tag-like and attribute-like values' => ['<p title="<img x>" data-x="<iframe src=&quot;y&quot;>">t</p>'
				. '<img alt="a>b" title="src=" src="https://example.net/a.png"><video title="poster=" src="https://example.net/v.mp4"></video>', 3],
			'comment' => ['<!-- <img src="https://example.net/c.png"> --><p>t</p>', 2],
			'xmp' => ['<xmp><img src="https://example.net/x.png"></xmp>', 2],
			'iframe' => ['<iframe src="https://example.net/f.html"><img src="https://example.net/x.png"></iframe>', 3],
			'noembed' => ['<noembed><img src="https://example.net/x.png"></noembed>', 2],
			'noframes' => ['<noframes><img src="https://example.net/x.png"></noframes>', 2],
			'noscript' => ['<noscript><p title="</noscript><img src=https://example.net/x.png>"></p></noscript>', 2],
			'textarea' => ['<textarea><img src="https://example.net/x.png"></textarea>', 2],
			'plaintext' => ['<plaintext><img src="https://example.net/x.png">', 1],
			'uppercase' => ['<IMG SRC="https://example.net/u.png"><IFRAME SRC="https://example.net/f.html"></IFRAME>', 4],
			'existing loading' => ['<img loading="eager" src="https://example.net/e.png">', 3],
		];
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
