<?php
declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\RequiresPhpExtension;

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
	 * As the content is rewritten without parsing it, text that merely resembles a tag or an attribute
	 * (e.g. inside an attribute value of another element) must stay text: the same elements are expected before and after.
	 */
	#[DataProvider('provideLazyimg')]
	public function test_lazyimg_keeps_elements(string $content, string $expected): void {
		if (PHP_VERSION_ID < 80400 || get_parent_class(\Dom\HTMLDocument::class) === \DOMDocument::class) {
			self::markTestSkipped('Requires the HTML5 parser of a native `Dom\HTMLDocument` (PHP 8.4+)');
		}
		self::assertSame(self::elementNames($content), self::elementNames($expected));
	}

	/** @return list<string> */
	private static function elementNames(string $html): array {
		$names = [];
		$document = \Dom\HTMLDocument::createFromString('<!DOCTYPE html><body>' . $html, LIBXML_NOERROR);
		foreach ($document->getElementsByTagName('*') as $element) {
			$names[] = $element->tagName;
		}
		return $names;
	}

	public function test_lazyimg_regex_failure_preserves_content(): void {
		// Simulate the failure of PCRE on potentially large documents, e.g. because of backtracking limits
		$limit = ini_get('pcre.backtrack_limit');
		self::assertIsString($limit);
		ini_set('pcre.backtrack_limit', '1');
		try {
			$input = '<video poster="p.jpg"><img src="a.png"></video>';
			self::assertSame($input, lazyimg($input));
		} finally {
			ini_set('pcre.backtrack_limit', $limit);
		}
	}

	public function test_lazyimg_overlong_tags_are_skipped(): void {
		// Tags with more than 1000 characters of attributes are expected to be skipped (eager loading)
		$overlong = str_repeat('a', 1001);
		self::assertSame('<img alt="' . $overlong . '" src="a.png">', lazyimg('<img alt="' . $overlong . '" src="a.png">'));
		self::assertSame('<video data-x="' . $overlong . '" poster="p.jpg"></video>',
			lazyimg('<video data-x="' . $overlong . '" poster="p.jpg"></video>'));

		// Under the limit, the work is still bounded and lazy loading is applied
		$atLimit = str_repeat('a', 980);	// 6 + 980 + 13 = 999 characters of attributes
		$placeholder = Minz_Url::display('/themes/icons/grey.gif');
		self::assertSame('<img loading=lazy alt="' . $atLimit . '" src="a.png">',
			lazyimg('<img alt="' . $atLimit . '" src="a.png">'));
		self::assertSame('<video poster=' . $placeholder . ' data-x="' . $atLimit . '" data-original="p.jpg"></video>',
			lazyimg('<video data-x="' . $atLimit . '" poster="p.jpg"></video>'));
	}

	/** @return array<string,array{string,string}> */
	public static function provideLazyimg(): array {
		$placeholder = Minz_Url::display('/themes/icons/grey.gif');
		return [
			'ordinary image' => ['<img src="a.png">', '<img loading=lazy src="a.png">'],
			'multiple tags' => ['<img src="1.png"><iframe src="2.html" width="9"></iframe>',
				'<img loading=lazy src="1.png"><iframe loading=lazy src="2.html" width="9"></iframe>'],
			'video poster' => ['<video poster="p.jpg"></video>', '<video poster=' . $placeholder . ' data-original="p.jpg"></video>'],
			'video poster with other attributes' => ['<video poster="p.jpg" width="9"></video>',
				'<video poster=' . $placeholder . ' data-original="p.jpg" width="9"></video>'],
			'video without poster untouched' => ['<video src="v.mp4"></video>', '<video src="v.mp4"></video>'],
			'track element' => ['<track src="t.vtt">', '<track src=' . $placeholder . ' data-original="t.vtt">'],
			'video and track elements' => ['<video poster="p.jpg" width="9"><track src="t.vtt" srclang="en"></video>',
				'<video poster=' . $placeholder . ' data-original="p.jpg" width="9">'
					. '<track src=' . $placeholder . ' data-original="t.vtt" srclang="en"></video>'],
			'track data-src is not rewritten' => ['<track data-src="x.vtt">', '<track data-src="x.vtt">'],
			'poster inside attribute value untouched' => ['<video title="poster=" src="v.mp4"></video>',
				'<video title="poster=" src="v.mp4"></video>'],
			'video inside an attribute value stays inert' => [
				'<div data-conf="<video poster=\'v.mp4\'">t</div><img src="a.png">',
				'<div data-conf="<video poster=' . $placeholder . ' data-original=\'v.mp4\'">t</div><img loading=lazy src="a.png">',
			],
			'legacy video data-original untouched' => ['<video data-original="p.jpg" poster="p.jpg"></video>',
				'<video data-original="p.jpg" poster="p.jpg"></video>'],
			'case insensitive' => ['<IMG SRC="A.PNG">', '<IMG loading=lazy SRC="A.PNG">'],

			'already lazy' => ['<img loading=lazy src="a.png">', '<img loading=lazy src="a.png">'],
			'deliberate eager opt-out kept' => ['<img loading="eager" src="a.png">', '<img loading="eager" src="a.png">'],
			'legacy data-original untouched' => ['<iframe data-original="x.pdf" src="alias.pdf">',
				'<iframe data-original="x.pdf" src="alias.pdf">'],
			'tag name boundary' => ['<imgish src="a.png">', '<imgish src="a.png">'],
			'end tag untouched' => ['</img src="a.png">', '</img src="a.png">'],

			'iframe data-src is not rewritten' => ['<iframe data-src="javascript:x()">', '<iframe loading=lazy data-src="javascript:x()">'],

			'src inside a title value' => [
				'<iframe title="src=" data-x=" srcdoc=\'<p>doc</p>\' sandbox=\'allow-scripts allow-same-origin allow-forms\' " src="doc.pdf">',
				'<iframe loading=lazy title="src=" data-x=" srcdoc=\'<p>doc</p>\' sandbox=\'allow-scripts allow-same-origin allow-forms\' " src="doc.pdf">',
			],
			'value holding a comment and a tag' => [
				'<img alt="src=" title=" <!-- ><a href=x>t</a><i title=--> " src="u.png">',
				'<img loading=lazy alt="src=" title=" <!-- ><a href=x>t</a><i title=--> " src="u.png">',
			],
			'single quote look-alike' => [
				'<img alt=\'" src=\' title="x\' onerror=\'e()\' data-x=" src="u.png">',
				'<img loading=lazy alt=\'" src=\' title="x\' onerror=\'e()\' data-x=" src="u.png">',
			],

			'tag in an attribute value' => [
				'<div data-v="{&quot;embedCode&quot;:&quot;<iframe src=\&quot;p.html\&quot;></iframe>&quot;}">t</div><img src="a.png">',
				'<div data-v="{&quot;embedCode&quot;:&quot;<iframe loading=lazy src=\&quot;p.html\&quot;></iframe>&quot;}">t</div><img loading=lazy src="a.png">',
			],

			'processing instruction' => ['<?pi <img title="?><p title=" src="u.png">',
				'<?pi <img loading=lazy title="?><p title=" src="u.png">'],

			// A tag look-alike in an attribute value of another element, where `<` and `>` are not encoded:
			// adding a quote or a `>` there would turn the remainder of the value into markup
			'tag inside a title value' => [
				'<p title="<img x><iframe srcdoc=\'<p>doc</p>\'></iframe>">a</p>',
				'<p title="<img loading=lazy x><iframe loading=lazy srcdoc=\'<p>doc</p>\'></iframe>">a</p>',
			],
			'tag inside a single-quoted value' => ["<p title='<img x><iframe srcdoc=x></iframe>'>a</p>",
				"<p title='<img loading=lazy x><iframe loading=lazy srcdoc=x></iframe>'>a</p>"],
			'tag inside raw text' => ['<xmp><a title="</xmp><p title="<img x><a href=x>t</a>">a</p>',
				'<xmp><a title="</xmp><p title="<img loading=lazy x><a href=x>t</a>">a</p>'],
			'poster across two attribute values' => [
				'<video title="x poster=" data-x="><iframe srcdoc=x></iframe>"></video>',
				'<video poster=' . $placeholder . ' title="x data-original=" data-x="><iframe loading=lazy srcdoc=x></iframe>"></video>',
			],
			'poster across two attribute values without markup' => [
				'<video title="x poster=" data-x=" hidden draggable=true "></video>',
				'<video poster=' . $placeholder . ' title="x data-original=" data-x=" hidden draggable=true "></video>',
			],
			'src across two attribute values' => [
				'<track label="x src=" data-x="><iframe srcdoc=x></iframe>">',
				'<track src=' . $placeholder . ' label="x data-original=" data-x="><iframe loading=lazy srcdoc=x></iframe>">',
			],
			'poster in an unquoted value' => ['<video data-x=poster="><p title="><a href=x>t</a>">a</p></video>',
				'<video poster=' . $placeholder . ' data-x=data-original="><p title="><a href=x>t</a>">a</p></video>'],
			// A tag look-alike ending an attribute name: an attribute inserted there would detach the name from its value
			'tag ending an attribute name' => ['<p data-<img="><a href=x>t</a>">a</p>', '<p data-<img="><a href=x>t</a>">a</p>'],
			'equals sign after the tag name' => ['<p data-<img ="><a href=x>t</a>">a</p>', '<p data-<img ="><a href=x>t</a>">a</p>'],
			'equals sign after the video tag name' => ['<p data-<video ="><a href=x>t</a>" poster="p.jpg">a</p>',
				'<p data-<video ="><a href=x>t</a>" poster="p.jpg">a</p>'],
			'vertical tab is not an HTML white space' => ["<p data-<img\vx=\"><a href=x>t</a>\">a</p>", "<p data-<img\vx=\"><a href=x>t</a>\">a</p>"],
			'single-quoted poster' => ["<video poster='p.jpg'></video>", '<video poster=' . $placeholder . " data-original='p.jpg'></video>"],
			'self-closing image' => ['<img src="a.png" />', '<img loading=lazy src="a.png" />'],
			'image without attributes' => ['<img>', '<img loading=lazy>'],
			'tag name followed by a slash' => ['<img/src="a.png">', '<img/src="a.png">'],
			'video tag name boundary' => ['<videos poster="p.jpg"></videos>', '<videos poster="p.jpg"></videos>'],
		];
	}

	public function test_escapeToUnicodeAlternative(): void {
		self::assertSame('a＆b＜c＞d\'"^?', escapeToUnicodeAlternative('a&b<c>d\'"^?', false));
		self::assertSame('a’b＂c＾d？e＼f／g，h；i', escapeToUnicodeAlternative('a\'b"c^d?e\\f/g,h;i', true));
		self::assertSame('＆＜＞’＂＾？＼／，；', escapeToUnicodeAlternative('&<>\'"^?\\/,;', true));
	}

	/** @return Traversable<string,array{string,string}> */
	public static function provideDateFormats(): Traversable {
		yield 'numeric' => ['yyyy-MM-dd HH:mm', '2026-09-16 18:01'];
		yield 'names in the language of the user' => ["EEEE d MMMM '<'", 'mercredi 16 septembre &lt;'];
		yield 'invalid' => ['f', '16 septembre 2026 à 18:01'];
		yield 'blank' => ['', '16 septembre 2026 à 18:01'];
	}

	#[RequiresPhpExtension('intl')]
	#[DataProvider('provideDateFormats')]
	public function test_timestamptodateUsesDateFormatOfUser(string $dateFormat, string $expected): void {
		$previousUserConf = FreshRSS_Context::hasUserConf() ? FreshRSS_Context::userConf() : null;
		$userConf = clone FreshRSS_UserConfiguration::default();
		$userConf->language = 'fr';
		$userConf->date_format = $dateFormat;
		FreshRSS_Context::setUserConf($userConf);
		Minz_Translate::init('fr');
		try {
			self::assertSame($expected, timestamptodate((int)mktime(18, 1, 0, 9, 16, 2026)));
		} finally {
			FreshRSS_Context::setUserConf($previousUserConf);
			Minz_Translate::init();
		}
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
