<?php
declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;

final class rssViewTest extends \PHPUnit\Framework\TestCase {

	#[\Override]
	public static function setUpBeforeClass(): void {
		// `FreshRSS_View` needs a system configuration; the shipped defaults are enough to render a feed.
		Minz_Configuration::register('system', FRESHRSS_PATH . '/config.default.php', FRESHRSS_PATH . '/config.default.php');
	}

	/** @param array<string,mixed> $enclosure */
	private static function renderEntryWithEnclosure(array $enclosure): string {
		$entry = new FreshRSS_Entry(1, 'guid', 'Title', '', 'Content', 'https://example.net/article', 1700000000);
		$entry->_attribute('enclosures', [$enclosure]);
		return self::renderEntries([$entry]);
	}

	/** @param list<FreshRSS_Entry> $entries */
	private static function renderEntries(array $entries): string {
		$view = new FreshRSS_View();
		$view->_path('index/rss.phtml');
		$view->internal_rendering = true;
		$view->rss_title = 'Test';
		$view->rss_url = 'https://example.net/rss';
		$view->html_url = 'https://example.net/';
		$view->description = 'Test';
		$view->entries = $entries;

		return $view->renderToString();
	}

	/** The channel has a `<pubDate>` too */
	public function test_rss_noPubDateWithoutExplicitDate(): void {
		self::assertSame(1, substr_count(self::renderEntries([new FreshRSS_Entry(1, 'guid', 'Title')]), '<pubDate>'));
		self::assertSame(2, substr_count(self::renderEntries([new FreshRSS_Entry(1, 'guid', 'Title', pubdate: 1700000000)]), '<pubDate>'));
	}

	/**
	 * Entries as FreshRSS gets them from a feed: through the parser and the sanitiser of SimplePie (which differ between PHP < 8.4 and 8.4+).
	 * @return list<FreshRSS_Entry>
	 */
	private static function entriesFromFeed(string $xml): array {
		$feed = new FreshRSS_Feed('https://example.net/feed.xml', validate: false);
		$feed->_id(1);
		$simplePie = new FreshRSS_SimplePieCustom();
		$simplePie->enable_cache(false);
		$simplePie->set_raw_data($xml);
		self::assertTrue($simplePie->init());
		$entries = array_values(iterator_to_array($feed->loadEntries($simplePie)));
		foreach ($entries as $i => $entry) {
			$entry->_id((string)(1700000000000000 + $i));
		}
		return $entries;
	}

	private static function rssWithItem(string $item): string {
		return <<<XML
			<?xml version="1.0" encoding="UTF-8"?>
			<rss version="2.0" xmlns:media="http://search.yahoo.com/mrss/">
			<channel>
				<title>Feed</title>
				<link>https://example.net/</link>
				<item>
					<guid isPermaLink="false">item-1</guid>
					<link>https://example.net/article</link>
					{$item}
				</item>
			</channel>
			</rss>
			XML;
	}

	/** Parse the RSS output with a strict XML parser, and check that it has the expected structure. */
	private static function parseRss(string $rss, int $expectedItems = 1): DOMXPath {
		$previous = libxml_use_internal_errors(true);
		libxml_clear_errors();
		$dom = new DOMDocument();
		$loaded = $dom->loadXML($rss, LIBXML_NONET);
		$errors = array_map(static fn(LibXMLError $error) => trim($error->message) . ' (line ' . $error->line . ')', libxml_get_errors());
		libxml_clear_errors();
		libxml_use_internal_errors($previous);
		self::assertTrue($loaded && $errors === [], "RSS output is not well-formed XML:\n" . implode("\n", $errors) . "\n" . $rss);

		$xpath = new DOMXPath($dom);
		$xpath->registerNamespace('atom', 'http://www.w3.org/2005/Atom');
		$xpath->registerNamespace('media', 'http://search.yahoo.com/mrss/');
		$xpath->registerNamespace('dc', 'http://purl.org/dc/elements/1.1/');
		self::assertEquals($expectedItems, $xpath->evaluate('count(/rss/channel/item)'), "Unexpected number of items:\n" . $rss);
		self::assertEquals(1, $xpath->evaluate('count(/rss/channel/atom:link)'), "Unexpected channel links:\n" . $rss);
		self::assertEquals(0, $xpath->evaluate('count(//*[local-name() = "injected"])'), "Injected element:\n" . $rss);
		return $xpath;
	}

	private static function xpathString(DOMXPath $xpath, string $expression): string {
		$value = $xpath->evaluate('string(' . $expression . ')');
		self::assertIsString($value);
		return $value;
	}

	/** @return Traversable<string,array{string}> */
	public static function provideHtmlEndingCdata(): Traversable {
		$injection = ']]></description></item><atom:link rel="hub" href="https://example.org/"/><injected/>'
			. '<item><title>Forged</title><description><![CDATA[';
		$encodedInjection = htmlspecialchars($injection, ENT_COMPAT, 'UTF-8');
		// libxml2’s HTML parser ends a processing instruction at the first `>` (PHP < 8.4)
		yield 'processing instruction with injection' => ['<p>Hello</p><?x ' . $injection . '>'];
		// Attribute values are serialised with `>` not encoded (PHP 8.4+), or not encoded at all when looking like a comment (PHP < 8.4)
		yield 'attribute' => ['<p title="' . $encodedInjection . '">Hello</p>'];
		yield 'comment in attribute' => ['<p title="<!-- ' . $encodedInjection . ' -->">Hello</p>'];
		yield 'several' => ['<p title="]]>">]]&gt;</p><p title="<!-- ]]> -->">]]&gt;]]&gt;</p>'];
	}

	/** Article content must not be able to end the CDATA section of the description */
	#[DataProvider('provideHtmlEndingCdata')]
	public function test_rss_contentCannotEndCdata(string $html): void {
		$entries = self::entriesFromFeed(self::rssWithItem('<title>Article</title><description>' .
			htmlspecialchars($html, ENT_NOQUOTES, 'UTF-8') . '</description>'));
		self::assertCount(1, $entries);
		$xpath = self::parseRss(self::renderEntries($entries));
		self::assertSame($entries[0]->content(false), self::xpathString($xpath, '/rss/channel/item/description'));
	}

	/** @return Traversable<string,array{string,string}> */
	public static function provideTitles(): Traversable {
		// SimplePie does not sanitise plain-text Atom titles
		yield 'Atom text/plain' => ['<title type="text/plain">a &lt; b &amp; c</title>', 'a < b & c'];
		// HTML entities that are not XML ones, including those of HTML5 only
		yield 'HTML entities' => ['<title type="text/plain">R&amp;eacute;sum&amp;eacute; &amp;hellip; &amp;check;</title>', 'Résumé … ✓'];
	}

	/** Article titles must be encoded in the RSS output, whatever SimplePie returned */
	#[DataProvider('provideTitles')]
	public function test_rss_titleIsEncoded(string $title, string $expected): void {
		$entries = self::entriesFromFeed(<<<XML
			<?xml version="1.0" encoding="UTF-8"?>
			<feed xmlns="http://www.w3.org/2005/Atom">
				<title>Feed</title>
				<id>https://example.net/</id>
				<entry>
					<id>https://example.net/article</id>
					{$title}
					<link href="https://example.net/article"/>
					<content type="html">Hello</content>
				</entry>
			</feed>
			XML);
		self::assertCount(1, $entries);
		$xpath = self::parseRss(self::renderEntries($entries));
		self::assertSame($expected, self::xpathString($xpath, '/rss/channel/item/title'));
	}

	/** The changes of a plain text feed are shown instead of the content */
	public function test_rss_diffCannotEndCdata(): void {
		$entry = new FreshRSS_Entry(1, 'guid', 'Title', content: 'Content');
		$entry->_id('1700000000000001');
		$diff = '<pre class="text-plain"><ins title="]]></description><injected/><description><![CDATA[">Hello</ins></pre>';
		$entry->_attribute('diff', $diff);
		$xpath = self::parseRss(self::renderEntries([$entry]));
		self::assertSame($diff, self::xpathString($xpath, '/rss/channel/item/description'));
	}

	/** Characters that XML 1.0 does not allow, even escaped, are decoded from Base64 after the XML parsing of the feed */
	public function test_rss_controlCharactersAreRemoved(): void {
		$title = base64_encode("The bell \x07 rings\u{FFFF}");
		$content = base64_encode("The bell \x07 rings\u{FFFE}");
		$entries = self::entriesFromFeed(<<<XML
			<?xml version="1.0" encoding="UTF-8"?>
			<feed version="0.3" xmlns="http://purl.org/atom/ns#">
				<title>Feed</title>
				<entry>
					<id>https://example.net/article</id>
					<title type="text/plain" mode="base64">{$title}</title>
					<link rel="alternate" type="text/html" href="https://example.net/article"/>
					<content type="text/plain" mode="base64">{$content}</content>
				</entry>
			</feed>
			XML);
		self::assertCount(1, $entries);
		self::assertStringContainsString("\x07", $entries[0]->title());
		self::assertStringContainsString("\x07", $entries[0]->content(false));
		$xpath = self::parseRss(self::renderEntries($entries));
		self::assertSame('The bell  rings', self::xpathString($xpath, '/rss/channel/item/title'));
		self::assertSame('The bell  rings', self::xpathString($xpath, '/rss/channel/item/description'));
	}

	/** Texts may have been cut inside an entity when stored (size of the database columns) or when shortened for display */
	public function test_rss_truncatedEntitiesAreEncoded(): void {
		$titled = new FreshRSS_Entry(1, 'guid-1', 'Title &am', 'Author &amp; co', 'Content', 'https://example.net/?a=1&amp;b=2&am',
			1700000000, tags: 'tag &a');
		$titled->_id('1700000000000001');
		// An article without title gets the beginning of its content as title
		$untitled = new FreshRSS_Entry(1, 'guid-2', 'guid-2', '', str_repeat('x', 72) . ' &amp; more', 'https://example.net/2', 1700000000);
		$untitled->_id('1700000000000002');
		$xpath = self::parseRss(self::renderEntries([$titled, $untitled]), expectedItems: 2);
		self::assertSame('Title &am', self::xpathString($xpath, '/rss/channel/item[1]/title'));
		self::assertSame('https://example.net/?a=1&b=2&am', self::xpathString($xpath, '/rss/channel/item[1]/link'));
		self::assertSame('Author & co', self::xpathString($xpath, '/rss/channel/item[1]/dc:creator'));
		self::assertSame('tag &a', self::xpathString($xpath, '/rss/channel/item[1]/category'));
		self::assertSame(str_repeat('x', 72) . ' &a…', self::xpathString($xpath, '/rss/channel/item[2]/title'));
	}

	public function test_rss_thumbnailPrecedesEnclosuresWithoutDuplicatingItsUrl(): void {
		$entry = new FreshRSS_Entry(1, 'guid', 'Title');
		$entry->_attribute('thumbnail', ['url' => 'https://example.net/cover.jpg']);
		$entry->_attribute('enclosures', [
			['url' => 'https://example.net/audio.mp3'],
			['url' => 'https://example.net/cover.jpg'],
		]);

		$rss = self::renderEntry($entry);
		self::assertStringContainsString('<media:thumbnail url="https://example.net/cover.jpg" />', $rss);
		preg_match_all('/<media:content url="([^"]+)"/', $rss, $matches);
		self::assertSame(['https://example.net/cover.jpg', 'https://example.net/audio.mp3'], $matches[1]);
	}

	/** An enclosure with several `<media:credit>` must keep them all, see https://github.com/FreshRSS/FreshRSS/issues/5066 */
	public function test_rss_multipleEnclosureCredits(): void {
		$rss = self::renderEntryWithEnclosure([
			'url' => 'https://example.net/audio.mp3',
			'type' => 'audio/mpeg',
			'credit' => ['Alice', 'Bob', 'Carol'],
		]);
		self::assertStringContainsString(
			'<media:credit>Alice</media:credit><media:credit>Bob</media:credit><media:credit>Carol</media:credit>', $rss);
	}

	/** Entries older than FreshRSS 1.24 store a single credit as a string instead of an array */
	public function test_rss_legacySingleEnclosureCredit(): void {
		$rss = self::renderEntryWithEnclosure([
			'url' => 'https://example.net/audio.mp3',
			'type' => 'audio/mpeg',
			'credit' => 'Alice',
		]);
		self::assertStringContainsString('<media:credit>Alice</media:credit>', $rss);
	}

	/** BitTorrent enclosures must also be exposed as RSS 2.0 `<enclosure>` for clients that ignore Media RSS */
	public function test_rss_enclosureForBitTorrent(): void {
		$rss = self::renderEntryWithEnclosure([
			'url' => 'https://example.net/file.torrent',
			'type' => 'application/x-bittorrent',
			'length' => 12216,
		]);
		self::assertStringContainsString(
			'<enclosure url="https://example.net/file.torrent" type="application/x-bittorrent" length="12216"/>', $rss);
	}

	/** A magnet link is a torrent even without a MIME type */
	public function test_rss_enclosureForMagnetWithoutType(): void {
		$rss = self::renderEntryWithEnclosure([
			'url' => 'magnet:?xt=urn:btih:0123456789abcdef',
		]);
		self::assertStringContainsString(
			'<enclosure url="magnet:?xt=urn:btih:0123456789abcdef" type="application/x-bittorrent"/>', $rss);
	}

	/** Images / audio / video must not be duplicated as RSS 2.0 `<enclosure>` */
	public function test_rss_noEnclosureForImageAttachment(): void {
		$rss = self::renderEntryWithEnclosure([
			'url' => 'https://example.net/cover.jpg',
			'type' => 'image/jpeg',
			'medium' => 'image',
		]);
		self::assertStringNotContainsString('<enclosure', $rss);
	}

	/**
	 * Media RSS attribute values must not be able to inject XML markup, whatever the storage-time
	 * encoding (by SimplePie for URLs and some titles/credits, or none after an import of articles).
	 */
	public function test_rss_maliciousMediaAttributesAreEscaped(): void {
		$injected = '"/></item><injected/><item><title>Forged</title><media:content url="';
		$entry = new FreshRSS_Entry(1, 'guid', 'Title', '', 'Content', 'https://example.net/article', 1700000000);
		$entry->_attribute('thumbnail', [
			// Thumbnail URLs are HTML-encoded at storage time (by SimplePie), the other attributes are not
			'url' => 'https://attacker.example/pic.jpg?a=1&amp;b=2',
			'width' => '100' . $injected,
			'time' => '01:02:03' . $injected,
			'medium' => 'image' . $injected,
			'type' => 'image/jpeg' . $injected,
			'length' => $injected,
			'title' => 'A &amp; B ' . $injected,
			'credit' => ['Alice &amp; Bob ' . $injected, "Carol\x07"],
		]);
		$entry->_attribute('enclosures', [
			[
				'url' => 'https://attacker.example/audio.mp3?a=1&amp;b=2',
				'type' => 'audio/mpeg' . $injected,
				'medium' => 'audio' . $injected,
				// Title and credit are HTML-encoded at storage time (by SimplePie)
				'title' => '"Quad" &amp; Rock &lt;Roll&gt;',
				'credit' => ['Bob &amp; Carol'],
				'width' => 800,
				'height' => 600, // Integers are legit storage values for enclosure dimensions.
			],
			[
				// A magnet link is also exposed as an RSS 2.0 `<enclosure>`
				'url' => 'magnet:?xt=urn:btih:0123456789abcdef' . $injected,
				'length' => $injected,
			],
		]);

		$xpath = self::parseRss(self::renderEntries([$entry]));
		$thumbnailUrl = 'https://attacker.example/pic.jpg?a=1&b=2';
		self::assertSame($thumbnailUrl, self::xpathString($xpath, '/rss/channel/item/media:thumbnail/@url'));
		self::assertSame('100' . $injected, self::xpathString($xpath, '/rss/channel/item/media:thumbnail/@width'));
		self::assertSame('01:02:03' . $injected, self::xpathString($xpath, '/rss/channel/item/media:thumbnail/@time'));
		// The thumbnail is also the first `<media:content>` of the item
		self::assertSame($thumbnailUrl, self::xpathString($xpath, '/rss/channel/item/media:content[1]/@url'));
		self::assertSame('image' . $injected, self::xpathString($xpath, '/rss/channel/item/media:content[1]/@medium'));
		self::assertSame($injected, self::xpathString($xpath, '/rss/channel/item/media:content[1]/@length'));
		self::assertSame('A & B ' . $injected, self::xpathString($xpath, '/rss/channel/item/media:content[1]/media:title'));
		self::assertSame('Alice & Bob ' . $injected, self::xpathString($xpath, '/rss/channel/item/media:content[1]/media:credit[1]'));
		// Control characters are not allowed by XML 1.0, even escaped
		self::assertSame('Carol', self::xpathString($xpath, '/rss/channel/item/media:content[1]/media:credit[2]'));
		self::assertSame('audio/mpeg' . $injected, self::xpathString($xpath, '/rss/channel/item/media:content[2]/@type'));
		self::assertSame('audio' . $injected, self::xpathString($xpath, '/rss/channel/item/media:content[2]/@medium'));
		self::assertSame('https://attacker.example/audio.mp3?a=1&b=2', self::xpathString($xpath, '/rss/channel/item/media:content[2]/@url'));
		self::assertSame('"Quad" & Rock <Roll>', self::xpathString($xpath, '/rss/channel/item/media:content[2]/media:title'));
		$injectedUrl = 'magnet:?xt=urn:btih:0123456789abcdef' . $injected;
		self::assertSame($injectedUrl, self::xpathString($xpath, '/rss/channel/item/media:content[3]/@url'));
		self::assertSame($injectedUrl, self::xpathString($xpath, '/rss/channel/item/enclosure[1]/@url'));
		self::assertSame($injected, self::xpathString($xpath, '/rss/channel/item/enclosure[1]/@length'));
	}

	/**
	 * URL and enclosure texts (title, credit) are HTML-encoded at storage time,
	 * and the output decode + encode keeps them unchanged.
	 */
	public function test_rss_storedEncodingIsPreserved(): void {
		$rss = self::renderEntryWithEnclosure([
			'url' => 'https://example.net/audio.mp3?a=1&amp;b=2',
			'type' => 'audio/mpeg',
			'title' => 'Rock &amp; Roll',
			'credit' => ['AT&amp;T Records'],
		]);
		$doc = new DOMDocument();
		self::assertTrue($doc->loadXML($rss, LIBXML_NONET), print_r(libxml_get_errors(), true));
		self::assertStringContainsString('url="https://example.net/audio.mp3?a=1&amp;b=2"', $rss);
		self::assertStringContainsString('<media:title type="html">Rock &amp; Roll</media:title>', $rss);
		self::assertStringContainsString('<media:credit>AT&amp;T Records</media:credit>', $rss);
	}
}
