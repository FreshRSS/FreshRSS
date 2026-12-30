<?php
declare(strict_types=1);

final class rssViewTest extends \PHPUnit\Framework\TestCase {

	#[\Override]
	public static function setUpBeforeClass(): void {
		// `FreshRSS_View` needs a system configuration; the shipped defaults are enough to render a feed.
		Minz_Configuration::register('system', FRESHRSS_PATH . '/config.default.php', FRESHRSS_PATH . '/config.default.php');
	}

	private static function renderEntry(FreshRSS_Entry $entry): string {
		$view = new FreshRSS_View();
		$view->_path('index/rss.phtml');
		$view->internal_rendering = true;
		$view->rss_title = 'Test';
		$view->rss_url = 'https://example.net/rss';
		$view->html_url = 'https://example.net/';
		$view->description = 'Test';
		$view->entries = [$entry];

		return $view->renderToString();
	}

	/** @param array<string,mixed> $enclosure */
	private static function renderEntryWithEnclosure(array $enclosure): string {
		$entry = new FreshRSS_Entry(1, 'guid', 'Title', '', 'Content', 'https://example.net/article', 1700000000);
		$entry->_attribute('enclosures', [$enclosure]);
		return self::renderEntry($entry);
	}

	/** The channel has a `<pubDate>` too */
	public function test_rss_noPubDateWithoutExplicitDate(): void {
		self::assertSame(1, substr_count(self::renderEntry(new FreshRSS_Entry(1, 'guid', 'Title')), '<pubDate>'));
		self::assertSame(2, substr_count(self::renderEntry(new FreshRSS_Entry(1, 'guid', 'Title', pubdate: 1700000000)), '<pubDate>'));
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
	 * Media RSS attribute values arriving from feeds must not be able to inject XML markup */
	public function test_rss_maliciousMediaAttributesAreEscaped(): void {
		$entry = new FreshRSS_Entry(1, 'guid', 'Title', '', 'Content', 'https://example.net/article', 1700000000);
		$entry->_attribute('thumbnail', [
			// Thumbnail URLs are HTML-encoded at storage time (by SimplePie)
			'url' => 'https://attacker.example/pic.jpg?a=1&amp;b=2',
			'width' => '100"/><wqg6injected attr="MARKER',
			'height' => '50',
			'time' => '01:02:03',
		]);
		$entry->_attribute('enclosures', [
			[
				'url' => 'https://attacker.example/audio.mp3?a=1&amp;b=2',
				'type' => 'audio/mpeg&amp;x=y',
				'medium' => 'audio"/><wqg6injected attr="MARKER',
				// Title and credit are HTML-encoded at storage time (by SimplePie)
				'title' => '"Quad" &amp; Rock &lt;Roll&gt;',
				'credit' => ['Bob &amp; Carol'],
				'width' => 800,
				'height' => 600, // Integers are legit storage values for enclosure dimensions.
			],
		]);

		$rss = self::renderEntry($entry);

		$doc = new DOMDocument();
		self::assertTrue($doc->loadXML($rss, LIBXML_NONET), print_r(libxml_get_errors(), true));
		self::assertStringNotContainsString('<wqg6injected', $rss);
		self::assertStringContainsString('&lt;wqg6injected', $rss);
		self::assertStringContainsString('url="https://attacker.example/pic.jpg?a=1&amp;b=2"', $rss);
		self::assertStringContainsString('url="https://attacker.example/audio.mp3?a=1&amp;b=2"', $rss);
		self::assertStringContainsString('<media:title type="html">"Quad" &amp; Rock &lt;Roll&gt;</media:title>', $rss);
		self::assertStringContainsString('<media:credit>Bob &amp; Carol</media:credit>', $rss);
	}

	/**
	 * URL and enclosure texts (title, credit) are HTML-encoded at storage time and printed raw.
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
