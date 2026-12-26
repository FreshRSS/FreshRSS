<?php
declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;

/**
 * FreshRSS_SimplePieCustom::sanitizeHTML() is the XSS defence applied to all untrusted feed
 * content (entry content, entry/feed descriptions) before it is stored or displayed.
 */
final class SimplePieCustomTest extends \PHPUnit\Framework\TestCase {

	#[\Override]
	protected function setUp(): void {
		if (!FreshRSS_Context::hasSystemConf()) {
			FreshRSS_Context::initSystem();
		}
	}

	public static function test_sanitizeHTML_whenEmptyString_returnsEmptyString(): void {
		self::assertSame('', FreshRSS_SimplePieCustom::sanitizeHTML(''));
	}

	public static function test_sanitizeHTML_whenPlainText_returnsUnchanged(): void {
		self::assertSame('plain text', FreshRSS_SimplePieCustom::sanitizeHTML('plain text'));
	}

	#[DataProvider('provideMaliciousHtml')]
	public static function test_sanitizeHTML_whenMaliciousInput_stripsDangerousContent(string $input, string $mustNotContain): void {
		$result = FreshRSS_SimplePieCustom::sanitizeHTML($input);
		self::assertStringNotContainsString($mustNotContain, $result);
	}

	/** @return Traversable<string,array{string,string}> */
	public static function provideMaliciousHtml(): Traversable {
		yield 'script tag' => ['<script>alert(1)</script>Hello', '<script'];
		yield 'inline event handler' => ['<img src="x" onerror="alert(1)">', 'onerror'];
		yield 'JavaScript URL' => ['<a href="javascript:alert(1)">click</a>', 'href="javascript:'];
		yield 'style tag' => ['<style>body{display:none}</style>Hello', '<style'];
		yield 'data:text/html URL in link' => ['<a href="data:text/html,<script>alert(1)</script>">click</a>', 'href="data:'];
		yield 'data:text/html URL in iframe' => ['<iframe src="data:text/html,<script>alert(1)</script>"></iframe>', 'src="data:'];
		yield 'data:text/html URL in image' => ['<img src="data:text/html,<script>alert(1)</script>">', 'src="data:'];
		yield 'data:image URL in link' => ['<a href="data:image/png;base64,iVBORw0KGgo=">click</a>', 'href="data:'];
		yield 'form in MathML mglyph' => ['<math><mtext><mglyph><xmp><a title="</xmp><form></form>">t</a></xmp></mglyph></mtext></math>', '<form'];
		yield 'form in MathML annotation-xml' => ['<math><annotation-xml encoding="text/html"><xmp><b><form></form></b></xmp></annotation-xml></math>', '<form'];
		yield 'LaTeX in annotation' => ['<math><semantics><mi>x</mi><annotation encoding="application/x-tex">\\LaTeX</annotation></semantics></math>', 'LaTeX'];
		yield 'script in xmp in select' => ['<select><xmp><script></script></xmp></select>', '<select'];
		yield 'form in textarea in select' => ['<select><math><textarea><a title="</textarea><form></form>">t</a></textarea></math></select>', '<select'];
	}

	public static function test_sanitizeHTML_whenSafeHtml_keepsAllowedTags(): void {
		$result = FreshRSS_SimplePieCustom::sanitizeHTML('<p>Hello <b>world</b></p>');
		self::assertSame('<p>Hello <b>world</b></p>', $result);
	}

	public static function test_sanitizeHTML_whenSelect_keepsOnlyItsOptions(): void {
		self::assertSame(
			'<optgroup label="G"><option>One</option></optgroup><option>Two &amp; three</option>',
			FreshRSS_SimplePieCustom::sanitizeHTML('<select><optgroup label="G"><option>One</option></optgroup><option>Two &amp; three</option></select>')
		);
	}

	public static function test_sanitizeHTML_whenUnsafeAttributeIsRemoved_keepsAllowedTag(): void {
		self::assertSame('Hello <br>', FreshRSS_SimplePieCustom::sanitizeHTML('Hello <br onclick="x">'));
		self::assertSame('Hello <br>', FreshRSS_SimplePieCustom::sanitizeHTML('Hello <br onclick="x">', maxLength: 100));
	}

	public static function test_sanitizeHTML_whenMaxLengthIsZeroOrNegative_returnsEmptyString(): void {
		self::assertSame('', FreshRSS_SimplePieCustom::sanitizeHTML('<p>Hello world</p>', maxLength: 0));
		self::assertSame('', FreshRSS_SimplePieCustom::sanitizeHTML('<p>Hello world</p>', maxLength: -1));
	}

	public static function test_sanitizeHTML_whenResultFitsWithinMaxLength_isUnaffected(): void {
		$result = FreshRSS_SimplePieCustom::sanitizeHTML('<p>Hello world</p>', maxLength: 100);
		self::assertSame('<p>Hello world</p>', $result);
	}

	public static function test_sanitizeHTML_whenUnsafePrefixExceedsMaxLength_keepsSafeText(): void {
		self::assertSame('text', FreshRSS_SimplePieCustom::sanitizeHTML('<script>NOK</script><p>text', maxLength: 5));
	}

	/**
	 * Sanitizing can grow a truncated fragment (e.g. `<p>He` gets sanitized into `<p>He</p>`)
	 */
	#[DataProvider('provideMaxLengthInputs')]
	public static function test_sanitizeHTML_whenMaxLengthForcesReSanitizing_terminatesWithinBound(string $input, int $maxLength): void {
		$result = FreshRSS_SimplePieCustom::sanitizeHTML($input, maxLength: $maxLength);
		self::assertLessThanOrEqual($maxLength, strlen($result));
	}

	/** @return Traversable<string,array{string,int}> */
	public static function provideMaxLengthInputs(): Traversable {
		yield 'unclosed tag' => ['<p>Hello world</p>', 5];
		yield 'repeated short tags' => [str_repeat('<b>x</b> ', 50), 20];
		yield 'single-character budget' => ['<p>Hello world</p>', 1];
	}

	#[DataProvider('provideIncompleteTagsOrEntities')]
	public static function test_sanitizeHTML_Cases(string $input, int $maxLength, string $expected): void {
		$result = FreshRSS_SimplePieCustom::sanitizeHTML($input, maxLength: $maxLength);
		self::assertLessThanOrEqual($maxLength, strlen($result));
		self::assertSame(trim($expected), trim($result));
	}

	/** @return Traversable<string,array{string,int,string}> */
	public static function provideIncompleteTagsOrEntities(): Traversable {
		yield 'unclosed tag not fitting' => ['<span>Hello</span> <span>World', 31, '<span>Hello</span>'];
		yield 'unclosed entity' => ['Hello&#8230;', 9, 'Hello'];
		yield 'double unclosed tag' => ['<b> <b>x', 10, 'x'];
		yield 'triple unclosed tag' => [' <b><b><b>y', 20, 'y'];
	}

	/**
	 * Inline `data:image/...` URIs are inert in `<img>` and widely used by feeds, so they must survive
	 * while `data:` is blocked on navigational/framing attributes (see provideMaliciousHtml()).
	 */
	public static function test_sanitizeHTML_whenDataImageUri_keepsItOnImageElements(): void {
		$png = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=';
		self::assertSame('<img src="' . $png . '" alt="">', FreshRSS_SimplePieCustom::sanitizeHTML('<img src="' . $png . '" alt="">'));
		self::assertStringContainsString('poster="' . $png . '"', FreshRSS_SimplePieCustom::sanitizeHTML('<video poster="' . $png . '"></video>'));
	}

	/**
	 * `srcset` on `<img>` is kept, and with a legitimate (non-placeholder) `src`
	 */
	public static function test_sanitizeHTML_whenImgSrcset_keepsLegitimateSrcAndCandidates(): void {
		self::assertSame(
			'<img src="https://example.com/grey.gif" srcset="https://example.com/big.jpg 800w" alt="">',
			FreshRSS_SimplePieCustom::sanitizeHTML('<img src="https://example.com/grey.gif" srcset="https://example.com/big.jpg 800w" alt="">')
		);
	}

	public static function test_sanitizeHTML_whenDisallowedScheme_prefixesUnsafe(): void {
		$result = FreshRSS_SimplePieCustom::sanitizeHTML('<a href="data:text/html,x">click</a>');
		self::assertStringContainsString('href="unsafe:data:text/html,x"', $result);
	}

	public static function test_sanitizeHTML_whenPictureSrcset_keepsSourceCandidatesAndSizes(): void {
		$html = '<picture>'
			. '<source srcset="/img/a.jpg 500w, /img/b.jpg 1500w" sizes="100vw">'
			. '<img src="/img/fallback.jpg" alt="x">'
			. '</picture>';
		$out = FreshRSS_SimplePieCustom::sanitizeHTML($html, 'https://example.com/page');
		self::assertStringContainsString('https://example.com/img/a.jpg 500w', $out);
		self::assertStringContainsString('https://example.com/img/b.jpg 1500w', $out);
		self::assertStringContainsString('sizes="100vw"', $out);
		// <source> does not have a src attribute even if the img placeholder logic considered it.
		self::assertDoesNotMatchRegularExpression('/<source[^>]*\ssrc=/', $out);
	}

	public static function test_sanitizeHTML_whenImgSrcsetPlaceholder_picksSmallestWidthFallback(): void {
		// `src` is a fallback for clients that cannot honour `srcset`; the smallest
		// entry is the safest by bandwidth and never larger than what the browser picks.
		$html = '<img srcset="https://example.com/s.jpg 80w, https://example.com/m.jpg 350w, https://example.com/l.jpg 2000w" '
			. 'src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="x">';
		$out = FreshRSS_SimplePieCustom::sanitizeHTML($html);
		self::assertStringContainsString('src="https://example.com/s.jpg"', $out);
		self::assertStringNotContainsString('data:image/gif', $out);
	}

	/**
	 * A `javascript:` URI in `srcset` is dropped from the candidate list, not
	 * `unsafe:`-prefixed: unlike a single-URL attribute (kept under an `unsafe:`
	 * prefix), a blocked entry has no reason to stay in the list the browser
	 * chooses from, and the remaining legitimate candidates must survive.
	 */
	public static function test_sanitizeHTML_whenImgSrcsetHasDisallowedScheme_dropsEntryKeepsLegitimateOnes(): void {
		$html = '<img src="https://example.com/pic.jpg" srcset="javascript:alert(1) 1x, https://example.com/hi.jpg 2x" alt="x">';
		$out = FreshRSS_SimplePieCustom::sanitizeHTML($html, 'https://example.com/page');
		self::assertStringContainsString('srcset="https://example.com/hi.jpg 2x"', $out);
		self::assertStringNotContainsString('javascript:', $out);
		self::assertStringNotContainsString('unsafe:', $out);
		self::assertStringContainsString('src="https://example.com/pic.jpg"', $out);
	}

	/**
	 * When every `srcset` entry is disallowed, the whole attribute is removed
	 * instead of keeping an `unsafe:`-prefixed list behind.
	 */
	public static function test_sanitizeHTML_whenAllImgSrcsetEntriesDisallowed_removesSrcset(): void {
		self::assertSame(
			'<img alt="x">',
			FreshRSS_SimplePieCustom::sanitizeHTML('<img srcset="javascript:alert(1) 1x, data:text/html,x 2x" alt="x">')
		);
	}

	/**
	 * A missing `src` counts as a placeholder: the smallest `w` candidate
	 * becomes the fallback `src` for clients that cannot honour `srcset`.
	 */
	public static function test_sanitizeHTML_whenImgSrcsetWithoutSrc_addsSmallestWidthFallback(): void {
		$html = '<img srcset="/img/m.jpg 350w, /img/s.jpg 80w" alt="x">';
		$out = FreshRSS_SimplePieCustom::sanitizeHTML($html, 'https://example.com/page');
		self::assertStringContainsString('srcset="https://example.com/img/m.jpg 350w, https://example.com/img/s.jpg 80w"', $out);
		self::assertStringContainsString('src="https://example.com/img/s.jpg"', $out);
	}

	/**
	 * Without any `w` descriptor, the lowest `x` density is the fallback `src`.
	 */
	public static function test_sanitizeHTML_whenImgSrcsetOnlyDensity_picksLowestDensityFallback(): void {
		$html = '<img srcset="https://example.com/a.jpg 3x, https://example.com/b.jpg 1.5x" '
			. 'src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="x">';
		$out = FreshRSS_SimplePieCustom::sanitizeHTML($html);
		self::assertStringContainsString('srcset="https://example.com/a.jpg 3x, https://example.com/b.jpg 1.5x"', $out);
		self::assertStringContainsString('src="https://example.com/b.jpg"', $out);
	}

	/**
	 * Commas inside a URL are part of that URL (WHATWG srcset algorithm, e.g.
	 * Cloudinary-style transformations), so the entry must not be split.
	 * `sizes` is allowed on `<img>` the same as on `<source>`.
	 */
	public static function test_sanitizeHTML_whenImgSrcsetUrlContainsComma_keepsSingleEntry(): void {
		$html = '<img src="https://example.com/pic.jpg"'
			. ' srcset="https://example.com/upload/f_auto,q_auto/w_800/pic.jpg 800w" sizes="100vw" alt="x">';
		self::assertSame(
			'<img src="https://example.com/pic.jpg"'
				. ' srcset="https://example.com/upload/f_auto,q_auto/w_800/pic.jpg 800w" sizes="100vw" alt="x">',
			FreshRSS_SimplePieCustom::sanitizeHTML($html)
		);
	}

	/**
	 * `srcset` stays scoped to `<img>` and `<source>`: on other elements the
	 * attribute is stripped while their allowed attributes survive.
	 */
	public static function test_sanitizeHTML_whenSrcsetOnOtherElement_stripsIt(): void {
		$out = FreshRSS_SimplePieCustom::sanitizeHTML(
			'<video src="https://example.com/v.mp4" srcset="/v/1.jpg 800w" controls></video>'
		);
		self::assertStringNotContainsString('srcset', $out);
		self::assertStringContainsString('src="https://example.com/v.mp4"', $out);
	}

	/**
	 * `data:image/...` stays allowed on `<img src>` (inert inline image), but
	 * that allowance does not extend to `srcset` entries, which are dropped
	 * like the other disallowed schemes. A real (non-placeholder) `src` of
	 * at least 128 characters, so it is not rewritten from the candidates.
	 */
	public static function test_sanitizeHTML_whenDataUriEntryInImgSrcset_dropsEntry(): void {
		$png = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAAQCAAAAADy9EprAAAAIklEQVRjYGDgYBBgkGBQYNBgMGCwYHBg8GAIYIhgSGDIYChgqAAAOwWCjQAAAABJRU5ErkJggg==';
		$html = '<img src="' . $png . '" srcset="' . $png . ' 1x, https://example.com/hi.jpg 2x" alt="x">';
		self::assertSame(
			'<img src="' . $png . '" srcset="https://example.com/hi.jpg 2x" alt="x">',
			FreshRSS_SimplePieCustom::sanitizeHTML($html)
		);
	}

	/**
	 * Test malformed HTML.
	 * Legacy `DOMDocument` cannot properly handle some unclosed tags,
	 * but PHP 8.4+ native `Dom\HTMLDocument` parser can.
	 */
	#[DataProvider('provideUnclosedDivInListItem')]
	public static function test_sanitizeHTML_whenUnclosedDivInListItem_keepsListItemsAsSiblings(string $input, string $listTag): void {
		if (PHP_VERSION_ID < 80400 || get_parent_class(\Dom\HTMLDocument::class) === \DOMDocument::class) {
			self::markTestSkipped('Requires the HTML5 parser of a native `Dom\HTMLDocument` (PHP 8.4+)');
		}
		$sanitized = FreshRSS_SimplePieCustom::sanitizeHTML($input);
		// Embed the result in a minimal page-like context to detect stray closing tags.
		// Fragment of a page, so prefix with `<!DOCTYPE html>`
		$document = \Dom\HTMLDocument::createFromString(
			'<!DOCTYPE html><div class="box">' . $sanitized . '<p id="fragmark">MARK</p></div>',
			\Dom\HTML_NO_DEFAULT_NS);
		$list = $document->querySelector($listTag);
		self::assertInstanceOf(\Dom\Element::class, $list, 'The list wrapper must be preserved');
		$listItems = 0;
		foreach ($list->childNodes as $child) {
			if ($child instanceof \Dom\Element && $child->localName === 'li') {
				$listItems++;
			}
		}
		self::assertSame(2, $listItems, 'Both list items must be direct children of their list');
		$mark = $document->querySelector('#fragmark');
		self::assertInstanceOf(\Dom\Element::class, $mark);
		$markParent = $mark->parentNode;
		self::assertInstanceOf(\Dom\Element::class, $markParent);
		self::assertSame('box', $markParent->getAttribute('class'), 'The content after the fragment must stay inside its page container');
	}

	/** @return Traversable<string,array{string,string}> */
	public static function provideUnclosedDivInListItem(): Traversable {
		yield 'Footnote list' => [<<<'HTML'
			<p>In the end.</p><ol class="footnotes">
			<li id="footnote_0" class="footnote">First footnote. The full article follows: <hr><div class='footnote'></p>
			<p><hr></li><li id="footnote_3" class="footnote">Second footnote.</li></ol>
			HTML, 'ol'];
		// Unclosed `<div>` inside a list item
		yield 'Unclosed div in list item' => [<<<'HTML'
			<ul><li>Text within the first item.<div class="info"></li>
			<li>Text within the next item.</li></ul>
			<p>Text after the list.</p>
			HTML, 'ul'];
		// In HTML5, an `<li>` start tag must close the previous `<li>`, despite the still-open `<div>`
		yield 'Minimal unclosed div' => [<<<'HTML'
			<ul><li>a<div></li><li>b</li></ul>
			HTML, 'ul'];
	}
}
