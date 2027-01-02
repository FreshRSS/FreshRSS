<?php
declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;

final class EntryTest extends \PHPUnit\Framework\TestCase {

	#[\Override]
	protected function setUp(): void {
		if (!FreshRSS_Context::hasSystemConf()) {
			FreshRSS_Context::initSystem();
		}
	}

	/**
	 * Parse a raw RSS payload through the real feed processing pipeline.
	 * @return list<FreshRSS_Entry>
	 */
	private static function entriesFromRss(string $rss): array {
		$feed = new FreshRSS_Feed('http://example.net/feed.xml', validate: false);
		$feed->_id(1);
		$simplePie = new FreshRSS_SimplePieCustom();
		$simplePie->enable_cache(false);
		$simplePie->set_raw_data($rss);
		self::assertTrue($simplePie->init());
		return array_values(iterator_to_array($feed->loadEntries($simplePie)));
	}

	public function test_content_dropsUnsafeEnclosureAndThumbnailUrls(): void {
		$rss = <<<XML
			<?xml version="1.0" encoding="UTF-8"?>
			<rss version="2.0" xmlns:media="http://search.yahoo.com/mrss/">
				<channel>
					<title>Malicious feed</title>
					<link>https://example.net/</link>
					<description>Feed with malicious enclosure URLs</description>
					<item>
						<title>Victim Article</title>
						<link>https://example.net/article</link>
						<guid isPermaLink="false">poc-001</guid>
						<pubDate>Tue, 14 Nov 2023 20:13:20 +0000</pubDate>
						<description>Hello</description>
						<enclosure url="javascript:alert(document.domain)//" length="0" type="application/octet-stream" />
						<enclosure url="https://example.com/podcast.mp3" length="1234" type="audio/mpeg" />
						<enclosure url="//cdn.example.com/podcast2.mp3" length="1234" type="audio/mpeg" />
						<media:content url="https://example.com/pic.jpg" type="image/jpeg">
							<media:thumbnail url="javascript:alert(1)" />
							<media:thumbnail url="https://example.com/thumb.jpg" />
							<media:thumbnail url="//cdn.example.com/thumb2.jpg" />
						</media:content>
						<media:thumbnail url="javascript:alert(2)" />
					</item>
				</channel>
			</rss>
			XML;

		$entries = self::entriesFromRss($rss);
		self::assertCount(1, $entries);
		$entry = $entries[0];
		self::assertSame('Victim Article', $entry->title());

		// The malicious `<media:thumbnail>` of the item must not be stored as an attribute
		self::assertNull($entry->attributeArray('thumbnail'));

		// The malicious enclosure must not even be stored as an attribute
		$enclosureUrls = array_column($entry->attributeArray('enclosures') ?? [], 'url');
		self::assertNotContains('javascript:alert(document.domain)//', $enclosureUrls);
		self::assertContains('https://example.com/podcast.mp3', $enclosureUrls);
		// SimplePie must absolutise protocol-relative URLs against the feed URL
		self::assertContains('https://cdn.example.com/podcast2.mp3', $enclosureUrls);

		$html = $entry->content();

		self::assertStringNotContainsString('javascript:', $html);
		self::assertStringContainsString('href="https://example.com/podcast.mp3"', $html);
		self::assertStringContainsString('src="https://example.com/thumb.jpg"', $html);
		self::assertStringContainsString('href="https://cdn.example.com/podcast2.mp3"', $html);
		self::assertStringContainsString('src="https://cdn.example.com/thumb2.jpg"', $html);
		self::assertStringContainsString('Hello', $html);
	}

	public function test_content_dropsUnsafeUrlsFromLegacyAttributes(): void {
		$entry = new FreshRSS_Entry(1, 'poc-003', 'Victim Article', '', 'Hello', 'https://example.net/article');
		$entry->_attributes([
			'thumbnail' => ['url' => 'javascript:alert(1)'],
			'enclosures' => [
				['url' => 'javascript:alert(2)', 'title' => 'evil'],
				['url' => 'https://example.com/podcast.mp3', 'thumbnails' => ['javascript:alert(3)', 'https://example.com/thumb.jpg']],
			],
		]);

		$html = $entry->content();

		self::assertStringNotContainsString('javascript:', $html);
		self::assertStringContainsString('href="https://example.com/podcast.mp3"', $html);
		self::assertStringContainsString('src="https://example.com/thumb.jpg"', $html);
		self::assertStringContainsString('Hello', $html);
	}

	public function test_content_doesNotRepeatEnclosureTitleForEachThumbnail(): void {
		$title = str_repeat('&quot;', 2000);
		$thumbnails = implode('', array_map(static fn(int $i): string => "<media:thumbnail url=\"https://example.net/$i.png\" />", range(1, 500)));
		$rss = <<<XML
			<?xml version="1.0" encoding="UTF-8"?>
			<rss version="2.0" xmlns:media="http://search.yahoo.com/mrss/">
				<channel>
					<title>Feed</title>
					<link>https://example.net/</link>
					<item>
						<title>Gallery</title>
						<link>https://example.net/article</link>
						<guid isPermaLink="false">gallery-001</guid>
						<media:content url="https://example.net/video.mp4" type="video/mp4">
							<media:title>{$title}</media:title>
							{$thumbnails}
						</media:content>
					</item>
				</channel>
			</rss>
			XML;

		$entries = self::entriesFromRss($rss);
		self::assertCount(1, $entries);
		$html = $entries[0]->content();

		// All the thumbnails are shown, and the title is kept for the enclosure itself
		self::assertSame(500, substr_count($html, 'class="enclosure-thumbnail"'));
		self::assertSame(1, substr_count($html, 'title="' . $title . '"'));
		// But the size of the article is not the length of the title multiplied by the number of thumbnails
		self::assertLessThan(5 * strlen($rss), strlen($html));
	}

	/** ZIP/JSON export/import */
	public function test_toGReaderFreshRssExportRoundTripsEncoding(): void {
		$feed = new FreshRSS_Feed('http://example.net/feed.xml', validate: false);
		$feed->_id(1);
		$feed->_name('Feed &amp; me');

		$entry = new FreshRSS_Entry(1, 'tag:example.net,2026:1', 'A &amp; B', 'B &amp; &quot;C&quot;', 'Hello', 'https://example.net/post-1', 1731312000);
		$entry->_id('1731312000000000');
		$entry->_feed($feed);
		$entry->_attribute('enclosures', [['url' => 'https://example.net/a.mp3?x=1&amp;y=2']]);

		$item = $entry->toGReader('freshrss');
		self::assertSame('A &amp; B', $item['title']);
		self::assertSame('B &amp; &quot;C&quot;', $item['author']);
		self::assertSame([['href' => 'https://example.net/a.mp3?x=1&y=2', 'type' => '']], $entry->toGReader('compat')['enclosure']);
		$entry->_isRead(true);
		$entry->_isFavorite(true);
		self::assertSame(['user/-/state/com.google/reading-list', 'user/-/state/org.freshrss/main', 'user/-/state/com.google/read',
			'user/-/state/com.google/starred'], $entry->toGReader('freshrss')['categories']);
		self::assertSame(['user/-/state/com.google/reading-list'], $entry->toGReader('freshrss', includeUserState: false)['categories']);
	}

	/** @return array<string,array{string,string,string}> Link of the entry (HTML-encoded), content, expected */
	public static function provideLinkedIds(): array {
		$link = 'https://example.net/article';
		$toc = '<ul><li><a href="https://example.net/article#intro">Intro</a></li></ul>';
		return [
			'table of contents' => [
				$link,
				$toc . '<h2 data-sanitized-id="intro">Intro</h2><h2 data-sanitized-id="other">Other</h2>',
				$toc . '<h2 id="intro">Intro</h2><h2 data-sanitized-id="other">Other</h2>',
			],
			'other attributes' => [
				$link,
				$toc . '<h2 title="a" data-sanitized-id="intro" data-sanitized-class="b">Intro</h2>',
				$toc . '<h2 title="a" id="intro" data-sanitized-class="b">Intro</h2>',
			],
			'footnote and its backlink' => [
				$link,
				'<sup data-sanitized-id="fnref1"><a href="https://example.net/article#fn1">1</a></sup>' .
					'<ol><li data-sanitized-id="fn1">Note <a href="https://example.net/article#fnref1">↩</a></li></ol>',
				'<sup id="fnref1"><a href="https://example.net/article#fn1">1</a></sup>' .
					'<ol><li id="fn1">Note <a href="https://example.net/article#fnref1">↩</a></li></ol>',
			],
			'percent-encoded fragments' => [
				$link,
				'<a href="https://example.net/article#caf%C3%A9">1</a><a href="https://example.net/article#my%20heading">2</a>' .
					'<a href="https://example.net/article#100%">3</a><a href="https://example.net/article#a%26b">4</a>' .
					'<h2 data-sanitized-id="café">1</h2><h2 data-sanitized-id="my heading">2</h2>' .
					'<h2 data-sanitized-id="100%">3</h2><h2 data-sanitized-id="a&amp;b">4</h2>',
				'<a href="https://example.net/article#caf%C3%A9">1</a><a href="https://example.net/article#my%20heading">2</a>' .
					'<a href="https://example.net/article#100%">3</a><a href="https://example.net/article#a%26b">4</a>' .
					'<h2 id="café">1</h2><h2 id="my heading">2</h2>' .
					'<h2 id="100%">3</h2><h2 id="a&amp;b">4</h2>',
			],
			'non-encoded fragment' => [
				$link,
				'<a href="https://example.net/article#café">1</a><h2 data-sanitized-id="café">1</h2>',
				'<a href="https://example.net/article#café">1</a><h2 id="café">1</h2>',
			],
			'link with a query string' => [
				'https://example.net/?p=1&amp;lang=en',
				'<a href="https://example.net/?p=1&amp;lang=en#intro">Intro</a><h2 data-sanitized-id="intro">Intro</h2>',
				'<a href="https://example.net/?p=1&amp;lang=en#intro">Intro</a><h2 id="intro">Intro</h2>',
			],
			'missing target' => [
				$link,
				'<a href="https://example.net/article#missing">Missing</a><h2 data-sanitized-id="intro">Intro</h2>',
				'<a href="https://example.net/article#missing">Missing</a><h2 data-sanitized-id="intro">Intro</h2>',
			],
			'links to other pages' => [
				$link,
				'<a href="https://example.net/article2#intro">1</a><a href="https://example.net/article?page=2#intro">2</a>' .
					'<a href="https://example.org/#intro">3</a><a href="https://example.net/article">4</a><h2 data-sanitized-id="intro">Intro</h2>',
				'<a href="https://example.net/article2#intro">1</a><a href="https://example.net/article?page=2#intro">2</a>' .
					'<a href="https://example.org/#intro">3</a><a href="https://example.net/article">4</a><h2 data-sanitized-id="intro">Intro</h2>',
			],
			'no link to the ID' => [
				$link,
				'<p data-sanitized-id="main">Text <a href="https://example.net/">home</a></p>',
				'<p data-sanitized-id="main">Text <a href="https://example.net/">home</a></p>',
			],
			'not the href attribute' => [
				$link,
				'<a data-href="https://example.net/article#intro" href="https://example.net/">Intro</a><h2 data-sanitized-id="intro">Intro</h2>',
				'<a data-href="https://example.net/article#intro" href="https://example.net/">Intro</a><h2 data-sanitized-id="intro">Intro</h2>',
			],
			'no ID' => [$link, $toc . '<h2>Intro</h2>', $toc . '<h2>Intro</h2>'],
			'entry without link' => [
				'',
				'<a href="#intro">Intro</a><h2 data-sanitized-id="intro">Intro</h2>',
				'<a href="#intro">Intro</a><h2 data-sanitized-id="intro">Intro</h2>',
			],
			'only in an element' => [
				$link,
				$toc . '<p>&lt;h2 data-sanitized-id="intro"&gt; and data-sanitized-id="intro"</p><h2 data-sanitized-id="intro">Intro</h2>',
				$toc . '<p>&lt;h2 data-sanitized-id="intro"&gt; and data-sanitized-id="intro"</p><h2 id="intro">Intro</h2>',
			],
		];
	}

	#[DataProvider('provideLinkedIds')]
	public function test_restoreLinkedIds(string $link, string $content, string $expected): void {
		$entry = new FreshRSS_Entry(1, 'guid', 'Title', '', $content, $link);
		self::assertSame($expected, $entry->restoreLinkedIds($entry->content(false)));
	}

	public function test_toGReader_restoresLinkedIdsForApiClientsOnly(): void {
		$rss = <<<XML
			<?xml version="1.0" encoding="UTF-8"?>
			<rss version="2.0">
				<channel>
					<title>Feed</title>
					<link>https://example.net/</link>
					<description>Feed with a table of contents</description>
					<item>
						<title>Article</title>
						<link>https://example.net/article</link>
						<guid isPermaLink="false">toc-1</guid>
						<description><![CDATA[
							<ul id="toc">
								<li><a href="https://example.net/article#intro">Intro</a></li>
								<li><a href="#caf%C3%A9">Café</a></li>
								<li><a href="https://example.net/other#details">Details elsewhere</a></li>
							</ul>
							<h2 id="intro" class="title">Intro</h2>
							<h2 id="café">Café</h2>
							<h2 id="details">Details</h2>
						]]></description>
					</item>
				</channel>
			</rss>
			XML;
		$entries = self::entriesFromRss($rss);
		self::assertCount(1, $entries);
		$entry = $entries[0];
		$entry->_id('1731312000000000');

		$stored = $entry->content(false);
		self::assertStringContainsString('<h2 data-sanitized-id="intro" data-sanitized-class="title">', $stored);
		self::assertStringNotContainsString(' id="', $stored);

		$summary = $entry->toGReader('compat')['summary'] ?? null;
		self::assertIsArray($summary);
		$api = $summary['content'] ?? null;
		self::assertIsString($api);
		self::assertStringContainsString('<h2 id="intro" data-sanitized-class="title">', $api);
		self::assertStringContainsString('<h2 id="café">', $api);
		self::assertStringContainsString('<ul data-sanitized-id="toc">', $api);
		self::assertStringContainsString('<h2 data-sanitized-id="details">', $api);
		// The links are kept as they are, for the clients opening them in a browser
		self::assertStringContainsString('<a href="https://example.net/article#intro">', $api);
		self::assertStringContainsString('<a href="https://example.net/article#caf%C3%A9">', $api);

		$content = $entry->toGReader('freshrss')['content'] ?? null;
		self::assertIsArray($content);
		self::assertSame($stored, $content['content'] ?? null);
	}

	/** Above PHP_INT_MAX, an integer literal is a float on 32-bit platforms, so an entry ID is only ever a string */
	public function test_idRejectsAFloat(): void {
		$entry = new FreshRSS_Entry(1, 'guid-1', 'Title', '', '', 'https://example.net/1', 1700000000);
		$this->expectException(\TypeError::class);
		// @phpstan-ignore argument.type
		$entry->_id(1700000000000001.0);
	}

	public function test_tagsContainingHashAreReadBackFromStorage(): void {
		$entry = new FreshRSS_Entry();
		$entry->_tags(['C#', '.NET', 'F# interactive']);
		$stored = FreshRSS_Entry::fromArray(['tags' => $entry->tags(true)]);
		self::assertSame(['C#', '.NET', 'F# interactive'], $stored->tags());
	}

	/** The charset of the page is only declared in its HTML, not over HTTP (issue #9678) */
	public function test_getContentByParsing_returnsUtf8ForLegacyCharsetDeclaredInHtml(): void {
		$url = 'https://example.net/article.html';
		$feed = new FreshRSS_Feed('https://example.net/feed.xml', validate: false);
		$feed->_pathEntries('#content');
		$entry = new FreshRSS_Entry(1, 'guid', 'Title', '', 'Summary', $url);
		$entry->_feed($feed);

		// Page as cached after download, with “日本語” in Shift_JIS
		$cacheFile = $feed->cacheFilename($url . '#' . $feed->pathEntries());
		self::assertNotFalse(file_put_contents($cacheFile, '<!DOCTYPE html><html><head>' .
			'<meta http-equiv="Content-Type" content="text/html; charset=shift_jis"><title>T</title></head>' .
			'<body><div id="content"><p>' . "\x93\xFA\x96\x7B\x8C\xEA" . '</p></div></body></html>'));
		try {
			$content = $entry->getContentByParsing();
		} finally {
			unlink($cacheFile);
		}
		self::assertStringContainsString('<p>日本語</p>', $content);
	}

	/**
	 * The page declares a charset in its HTML that is not converted to UTF-8 before parsing.
	 * The native parser (PHP 8.4+) decodes `windows-1251`; the polyfill path pre-converts via `mbstring`/`iconv`.
	 */
	public function test_getContentByParsing_returnsUtf8ForUnconvertedCharsetDeclaredInHtml(): void {
		$url = 'https://example.net/article.html';
		$feed = new FreshRSS_Feed('https://example.net/feed.xml', validate: false);
		$feed->_pathEntries('#content');
		$entry = new FreshRSS_Entry(1, 'guid', 'Title', '', 'Summary', $url);
		$entry->_feed($feed);

		// Page as cached after download, with “Привет” in windows-1251
		$cacheFile = $feed->cacheFilename($url . '#' . $feed->pathEntries());
		self::assertNotFalse(file_put_contents($cacheFile, '<!DOCTYPE html><html><head>' .
			'<meta http-equiv="Content-Type" content="text/html; charset=windows-1251"><title>T</title></head>' .
			'<body><div id="content"><p>' . "\xCF\xF0\xE8\xE2\xE5\xF2" . '</p></div></body></html>'));
		try {
			$content = $entry->getContentByParsing();
		} finally {
			unlink($cacheFile);
		}
		self::assertStringContainsString('<p>Привет</p>', $content);
	}

	/** A relative <base href> must be resolved against the article URL, so that relative links stay absolutable during sanitisation */
	public function test_getContentByParsing_resolvesRelativeBaseHref(): void {
		$url = 'https://example.net/article.html';
		$feed = new FreshRSS_Feed('https://example.net/feed.xml', validate: false);
		$feed->_pathEntries('#content');
		$entry = new FreshRSS_Entry(1, 'guid', 'Title', '', 'Summary', $url);
		$entry->_feed($feed);

		$cacheFile = $feed->cacheFilename($url . '#' . $feed->pathEntries());
		self::assertNotFalse(file_put_contents($cacheFile, '<!DOCTYPE html><html><head>' .
			'<base href="/other/path/"><title>T</title></head>' .
			'<body><div id="content"><a href="x.html">Link</a></div></body></html>'));
		try {
			$content = $entry->getContentByParsing();
		} finally {
			unlink($cacheFile);
		}
		self::assertStringContainsString('https://example.net/other/path/x.html', $content);
	}


	/**
	 * Sanitized content (UTF-8) in which a charset declaration is only text.
	 * Decoded as ISO-2022-JP, `ESC $ B` up to `ESC ( B` would swallow the end of the attribute, so that the text of the last `<xmp>` becomes live elements.
	 */
	private static function sanitizedContentWithCharsetText(string $hidden): string {
		return FreshRSS_SimplePieCustom::sanitizeHTML(
			'<xmp><meta charset=iso-2022-jp></xmp><p title="&#27;$B">Hello</p>&#27;(B" <xmp>' . $hidden . '</xmp>');
	}

	/** Parse the content as a Web browser would when displaying it in a UTF-8 page */
	private static function parseAsUtf8(string $html): Dom\HTMLDocument {
		return Dom\HTMLDocument::createFromString("\xEF\xBB\xBF<!DOCTYPE html><body>" . $html, LIBXML_NOERROR);
	}

	public function test_loadCompleteContent_filtersSanitizedContentAsUtf8(): void {
		$feed = new FreshRSS_Feed('https://example.net/feed.xml', validate: false);
		$feed->_attribute('path_entries_filter', '.advert');
		$content = self::sanitizedContentWithCharsetText('<form><button>x</button></form>');
		$entry = new FreshRSS_Entry(1, 'guid', 'Title', '', $content, 'https://example.net/article');
		$entry->_feed($feed);
		$entry->loadCompleteContent();
		$content = $entry->content(withEnclosures: false);
		self::assertStringContainsString('>Hello</p>', $content);
		self::assertSame(0, self::parseAsUtf8($content)->querySelectorAll('form')->length);
	}

	/** No UTF-8 BOM may end up in the content, including with the polyfill for PHP < 8.4 */
	public function test_loadCompleteContent_keepsEmptyContent(): void {
		$feed = new FreshRSS_Feed('https://example.net/feed.xml', validate: false);
		$feed->_attribute('path_entries_filter', '.advert');
		$entry = new FreshRSS_Entry(1, 'guid', 'Title', '', '', 'https://example.net/article');
		$entry->_feed($feed);
		self::assertFalse($entry->loadCompleteContent());
		self::assertSame('', $entry->content(withEnclosures: false));
	}

	public function test_getContentByParsing_filtersSanitizedContentAsUtf8(): void {
		$url = 'https://example.net/article.html';
		$feed = new FreshRSS_Feed('https://example.net/feed.xml', validate: false);
		$feed->_pathEntries('#content');
		$feed->_attribute('path_entries_filter', '[data-sanitized-class="advert"]');
		$entry = new FreshRSS_Entry(1, 'guid', 'Title', '', 'Summary', $url);
		$entry->_feed($feed);

		$cacheFile = $feed->cacheFilename($url . '#' . $feed->pathEntries());
		self::assertNotFalse(file_put_contents($cacheFile, '<!DOCTYPE html><html><head><meta charset="UTF-8"><title>T</title></head>' .
			'<body><div id="content"><xmp><meta charset=iso-2022-jp></xmp><p title="&#27;$B">Hello</p>&#27;(B" ' .
			'<xmp><form><button>x</button></form></xmp><p class="advert">Buy</p></div></body></html>'));
		try {
			$content = $entry->getContentByParsing();
		} finally {
			unlink($cacheFile);
		}
		self::assertStringNotContainsString('Buy', $content);
		self::assertStringContainsString('>Hello</p>', $content);
		self::assertSame(0, self::parseAsUtf8($content)->querySelectorAll('form')->length);
	}

	public function test_enclosures_searchesBodyImagesAsUtf8(): void {
		$content = self::sanitizedContentWithCharsetText('<img src="https://example.net/text.png">');
		$entry = new FreshRSS_Entry(1, 'guid', 'Title', '', $content, 'https://example.net/article');
		self::assertSame([], iterator_to_array($entry->enclosures(searchBodyImages: true), false));
	}

	public function test_getContentByParsing_followsHtmlRedirectionWithQuotedUrl(): void {
		$feed = new FreshRSS_Feed('https://example.net/feed.xml', validate: false);
		$feed->_pathEntries('#content');
		$entry = new FreshRSS_Entry(1, 'guid', 'Title', '', 'Summary', 'https://example.net/old.html');
		$entry->_feed($feed);

		$pages = [
			'https://example.net/old.html' => '<meta http-equiv="refresh" content="0; url=\'/new.html\'"><p id="content">Moved</p>',
			'https://example.net/new.html' => '<p id="content">Article</p>',
		];
		$cacheFiles = [];
		foreach ($pages as $url => $html) {
			$cacheFiles[] = $cacheFile = $feed->cacheFilename($url . '#' . $feed->pathEntries());
			self::assertNotFalse(file_put_contents($cacheFile, $html));
		}
		try {
			$content = $entry->getContentByParsing();
		} finally {
			array_map(unlink(...), $cacheFiles);
		}
		self::assertStringContainsString('Article', $content);
	}

	/** @return array<string,array{string,string,string|null}> Content, expected, delimiter (null for the legacy markers) */
	public static function provideFullContent(): array {
		$start = '<!-- FULLCONTENT start //-->';
		$end = '<!-- FULLCONTENT end //-->';
		// Original content with copies of the legacy markers inside attribute values, as serialised by libxml2
		$original = '<p title="' . $start . '">Original</p> &amp; <b title=\'' . $end . '\'>content</b>';
		$cleanOriginal = '<p>Original</p> &amp; <b>content</b>';
		$sanitizeLegacy = FreshRSS_SimplePieCustom::sanitizeHTML($original, 'https://example.net/article');
		$cases = [];
		foreach ([null, '0123456789abcdef0123456789abcdef'] as $delimiter) {
			$label = $delimiter === null ? 'legacy' : 'delimited';
			$separator = $delimiter === null ? '' : " {$delimiter}";
			$full = "<!-- FULLCONTENT{$separator} start //--><p>Full</p><!-- FULLCONTENT{$separator} end //-->";
			$unpairedStart = "<!-- FULLCONTENT{$separator} start //-->Full";
			$cases = $cases + [
				"none $label" => [$cleanOriginal, $cleanOriginal, $delimiter],
				"prepend $label" => [$full . $original, $delimiter === null ? $sanitizeLegacy : $original, $delimiter],
				"append $label" => [$cleanOriginal . $full, $cleanOriginal, $delimiter],
				"replace $label" => [$full, '', $delimiter],
				// A lone start marker must not trigger an unsafe cut
				"unpaired start $label" => [$unpairedStart, $unpairedStart, $delimiter],
			];
			// (Delimited only) A legacy end comment cannot close a delimited start
			if ($delimiter !== null) {
				$cases["legacy end inside $label span"] = [
					"<!-- FULLCONTENT {$delimiter} start //-->Full" . $end . 'x' . "<!-- FULLCONTENT {$delimiter} end //-->",
					'',
					$delimiter,
				];
			}
		}
		return $cases;
	}

	#[DataProvider('provideFullContent')]
	public function test_originalContent_removesFullContent(string $content, string $expected, ?string $delimiter): void {
		$entry = new FreshRSS_Entry(1, 'guid', 'Title', '', $content, 'https://example.net/article');
		if ($delimiter !== null) {
			$entry->_attribute('full_content_delimiter', $delimiter);
		}
		self::assertSame($expected, $entry->originalContent());
	}

	/**
	 * Legacy full-content of legacy entries (unsafe) already in database.
	 */
	public function test_loadEntries_withMarkerEchoesInAttributesOfFeed(): void {
		$rss = <<<'XML'
			<?xml version="1.0" encoding="UTF-8"?>
			<rss version="2.0">
				<channel>
					<title>Feed</title>
					<link>https://example.net/</link>
					<item>
						<title>Article</title>
						<link>https://example.net/article</link>
						<guid isPermaLink="false">fullcontent-001</guid>
						<description><![CDATA[<p title="<!-- FULLCONTENT start //-->">Hello</p>
							<b title='<!-- FULLCONTENT end //-->" <!--="x"><form><button>x</button></form>-->'>bold</b>]]></description>
					</item>
				</channel>
			</rss>
			XML;

		$entries = self::entriesFromRss($rss);
		self::assertCount(1, $entries);

		// The legacy markers echoed in attribute values are still detected and cut at ingest
		self::assertStringNotContainsString('<!-- FULLCONTENT', $entries[0]->content(withEnclosures: false));
	}

	/**
	 * Test security of the legacy full-content markers, of which a feed can forge copies that look the same as the genuine ones,
	 * e.g. in raw text elements such as `<xmp>` or in attribute values: cutting between them may join an attribute value with markup.
	 * Only the native `Dom\HTMLDocument` parser of PHP 8.4+ is certain to read the content of `<xmp>` as raw text; legacy `DOMDocument` may parse it as HTML.
	 */
	public function test_originalContent_withForgedLegacyMarkersInRawText(): void {
		if (PHP_VERSION_ID < 80400 || get_parent_class(\Dom\HTMLDocument::class) === \DOMDocument::class) {
			self::markTestSkipped('Requires the HTML5 parser of a native `Dom\HTMLDocument` (PHP 8.4+)');
		}
		$html = "<p>Hello</p><xmp><!-- FULLCONTENT start //--></xmp><p title=\"<!-- FULLCONTENT end //--></xmp>" .
			"<iframe src='./?c=index' srcdoc='<p>x</p>'></iframe><form action='./?c=user'><input name='x'></form>\">x</p>";
		$rss = <<<XML
			<?xml version="1.0" encoding="UTF-8"?>
			<rss version="2.0">
				<channel>
					<title>Feed</title>
					<link>https://example.net/</link>
					<item>
						<title>Article</title>
						<link>https://example.net/article</link>
						<guid isPermaLink="false">fullcontent-002</guid>
						<description><![CDATA[{$html}]]></description>
					</item>
				</channel>
			</rss>
			XML;

		// Entry as received from a feed
		$entries = self::entriesFromRss($rss);
		self::assertCount(1, $entries);
		// Entry as found in database, its content sanitized when it was received, e.g. when the articles of the feed are reloaded
		$stored = new FreshRSS_Entry(1, 'fullcontent-002', 'Article', '', FreshRSS_SimplePieCustom::sanitizeHTML($html), 'https://example.net/article');
		self::assertStringContainsString('<!-- FULLCONTENT start //-->', $stored->content(withEnclosures: false));

		foreach ([$entries[0]->content(withEnclosures: false), $stored->originalContent()] as $content) {
			self::assertStringNotContainsString('<!-- FULLCONTENT', $content);
			// Anything that the cut at the forged legacy markers brings out must be as sanitized as the rest of the content of a feed
			$doc = \Dom\HTMLDocument::createFromString('<body>' . $content, LIBXML_NOERROR);
			self::assertCount(0, $doc->querySelectorAll('[srcdoc], form, input'));
			self::assertSame('https://example.net/?c=index', $doc->querySelector('iframe')?->getAttribute('src'));
		}
	}

	/**
	 * Test security of full-content markers for new content updates.
	 */
	public function test_originalContent_withForgedMarkersInNewContentUpdate(): void {
		$delimiter = bin2hex(random_bytes(16));

		// Attacker-forged content echoing the legacy markers inside attribute values, as serialised by libxml2
		$forged = '<p title="<!-- FULLCONTENT start //-->">Hello</p> &amp; ' .
			'<b title=\'<!-- FULLCONTENT end //-->" <!--="x"><form><button>x</button></form>-->\'>bold</b>';
		// Freshly fetched content wrapped by loadCompleteContent(), prepended to the original content
			$full = "<!-- FULLCONTENT {$delimiter} start //--><p>Full</p><!-- FULLCONTENT {$delimiter} end //-->";
		$entry = new FreshRSS_Entry(1, 'guid', 'Title', '', $full . $forged, 'https://example.net/article');
		$entry->_attribute('full_content_delimiter', $delimiter);

		// Only the span of the secret unique delimiter is cut; the forged markers are inert
		self::assertSame($forged, $entry->originalContent());

		// Re-parsing the remaining content must not enable any forged element
		$doc = new DOMDocument();
		self::assertTrue($doc->loadHTML('<meta charset="UTF-8">' . $forged, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING));
		self::assertCount(0, $doc->getElementsByTagName('form'));
		self::assertSame('p', $doc->getElementsByTagName('p')->item(0)?->nodeName);
	}

	/**
	 * Entries from a JSON or TT-RSS import of an older FreshRSS version can have a GUID that is not HTML-encoded,
	 * unlike those coming from feeds. The GUID is the fallback for empty titles and links in the views.
	 */
	public function test_guidIsHtmlEncodedWhenUsedAsLinkOrTitle(): void {
		$encoded = 'http://example.net/?a=1&amp;b=2&quot;&gt;&lt;base/href=&quot;//example.org/&quot;&gt;';
		foreach ([$encoded, htmlspecialchars_decode($encoded, ENT_COMPAT)] as $guid) {
			// Legacy entries stored with their title column equal to the GUID
			$entry = FreshRSS_Entry::fromArray(['guid' => $guid, 'title' => $guid]);
			self::assertSame($encoded, $entry->link());
			self::assertSame($encoded, $entry->title());
			self::assertSame('', $entry->link(raw: true));
			self::assertSame($guid, $entry->guid());

			// Legacy entries stored with an empty title column
			$entry = FreshRSS_Entry::fromArray(['guid' => $guid, 'title' => '']);
			self::assertSame($encoded, $entry->title());
		}
	}

	#[DataProvider('provideSearches')]
	public function test_matches(string $search, bool $expected): void {
		$previousUserConf = FreshRSS_Context::hasUserConf() ? FreshRSS_Context::userConf() : null;
		$userConf = FreshRSS_UserConfiguration::default();
		$userConf->queries = [['name' => 'Hello', 'search' => 'intitle:hello']];
		FreshRSS_Context::setUserConf($userConf);

		$entry = new FreshRSS_Entry(title: 'Hello world', pubdate: strtotime('2026-01-05') ?: 0);
		Minz_ModelPdo::$dummyConnection = true;
		try {
			self::assertSame($expected, $entry->matches(new FreshRSS_BooleanSearch($search)));
		} finally {
			Minz_ModelPdo::$dummyConnection = false;
			FreshRSS_Context::setUserConf($previousUserConf);
		}
	}

	/** @return list<array{string,bool}> */
	public static function provideSearches(): array {
		return [
			['!pubdate:2026-01-01/2026-01-10', false],
			['!pubdate:2026-01-10/2026-01-20', true],
			['intitle:hello OR (intitle:foo) intitle:bar', true],
			['search:Unknown', false],
			['!search:Unknown', true],
			['search:Unknown intitle:hello', false],
			['L:*', false],
			['label:Later', false],
			['!label:Later', true],
			['!L:*', true],
		];
	}
}
