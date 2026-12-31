<?php
declare(strict_types=1);

use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

#[RunTestsInSeparateProcesses]
#[PreserveGlobalState(false)]
final class importExportControllerTest extends \PHPUnit\Framework\TestCase {
	private string $user = '';

	#[\Override]
	protected function tearDown(): void {
		if ($this->user !== '') {	// Only a user created by this test
			recursive_unlink(USERS_PATH . '/' . $this->user);
		}
	}

	public function test_importJson_keepsReadStateOfExistingArticles(): void {
		FreshRSS_Context::initSystem();
		Minz_Session::init('FreshRSS', volatile: true);
		$user = 'phpunit-import-' . uniqid();
		self::assertTrue(FreshRSS_user_Controller::createUser($user, null, '', insertDefaultFeeds: false));
		$this->user = $user;
		FreshRSS_Context::initUser($user);
		$path = tempnam(sys_get_temp_dir(), 'freshrss_test_');
		self::assertIsString($path);

		$import = static function (?string $state) use ($path, $user): array {
			$item = [
				'id' => 'article-1',
				'origin' => ['feedUrl' => 'https://example.net/feed.xml'],
				'url' => 'https://example.net/article-1',
				'categories' => $state === null ? [] : ['user/-/state/com.google/' . $state],
			];
			file_put_contents($path, json_encode(['items' => [$item]]));
			self::assertTrue((new FreshRSS_importExport_Controller())->importFile('articles.json', $path, $user));
			$rows = iterator_to_array(FreshRSS_Factory::createEntryDao($user)->selectAll());
			return array_map(static fn(array $row): ?bool => FreshRSS_Entry::fromArray($row)->isRead(), $rows);
		};
		try {
			self::assertSame([false], $import(null));	// New article
			self::assertSame([true], $import('read'));
			self::assertSame([true], $import(null));
			self::assertSame([false], $import('unread'));
		} finally {
			unlink($path);
		}
	}

	public function test_importJson_encodesEnclosures(): void {
		FreshRSS_Context::initSystem();
		Minz_Session::init('FreshRSS', volatile: true);
		$user = 'phpunit-import-' . uniqid();
		self::assertTrue(FreshRSS_user_Controller::createUser($user, null, '', insertDefaultFeeds: false));
		$this->user = $user;
		FreshRSS_Context::initUser($user);
		$path = tempnam(sys_get_temp_dir(), 'freshrss_test_');
		self::assertIsString($path);
		$item = [
			'id' => 'article-1',
			'origin' => ['feedUrl' => 'https://example.net/feed.xml', 'title' => 'Feed &amp; me'],
			'alternate' => [['href' => 'https://example.net/article-1']],
			'content' => ['content' => 'Content'],
			'enclosure' => [
				['href' => 'https://example.net/1.png"><img src="https://example.net/extra.png', 'type' => 'image/png'],
				['href' => 'https://example.net/2.mp3?a=1&copy;b=2', 'type' => 'audio/mpeg; codecs="mp3"'],
			],
		];
		$second = $item;	// Same GUID in a second feed must yield a second article, not overwrite the first
		$second['origin']['feedUrl'] = 'https://example.net/feed2.xml';
		$privateFeed = new FreshRSS_Feed('https://alice:secret@example.net/feed2.xml');
		$privateFeed->_categoryId(FreshRSS_CategoryDAO::DEFAULTCATEGORYID);
		$privateFeedId = FreshRSS_Factory::createFeedDao($user)->addFeedObject($privateFeed);
		$feedbin = [
			'id' => 'feedbin-1',
			'origin' => ['feedUrl' => 'https://example.net/feedbin.xml'],
			'url' => 'https://example.net/feedbin-1',
			'content' => '<p>Feedbin</p>',
		];
		file_put_contents($path, json_encode(['items' => [$item, $second, $feedbin]]));

		try {
			self::assertTrue((new FreshRSS_importExport_Controller())->importFile('articles.json', $path, $user));
			self::assertTrue((new FreshRSS_importExport_Controller())->importFile('articles.json', $path, $user));
		} finally {
			unlink($path);
		}

		$rows = iterator_to_array(FreshRSS_Factory::createEntryDao($user)->selectAll());
		self::assertCount(3, $rows);
		self::assertGreaterThan(0, min(array_column($rows, 'lastSeen')));
		$feedIds = array_map(static fn(array $row): int => FreshRSS_Entry::fromArray($row)->feedId(), $rows);
		self::assertCount(3, array_unique($feedIds));
		self::assertContains($privateFeedId, $feedIds);
		self::assertSame('<p>Feedbin</p>', array_column($rows, 'content', 'link')['https://example.net/feedbin-1'] ?? null);
		$entry = FreshRSS_Entry::fromArray($rows[0]);
		self::assertSame('Feed &amp; me', FreshRSS_Factory::createFeedDao($user)->searchById($entry->feedId())?->name());
		$doc = Dom\HTMLDocument::createFromString($entry->content(), LIBXML_NOERROR | Dom\HTML_NO_DEFAULT_NS);
		self::assertSame(1, $doc->querySelectorAll('img')->length);
		self::assertSame('https://example.net/1.png"><img src="https://example.net/extra.png', $doc->querySelector('img')?->getAttribute('src'));
		$audio = $doc->querySelector('audio');
		self::assertInstanceOf(\Dom\Element::class, $audio);
		self::assertSame('https://example.net/2.mp3?a=1&copy;b=2', $audio->getAttribute('src'));
		self::assertSame('audio/mpeg; codecs="mp3"', $audio->getAttribute('data-type'));

		$view = new FreshRSS_View();
		$view->_path('index/rss.phtml');
		$view->internal_rendering = true;
		$view->rss_title = 'Test';
		$view->rss_url = 'https://example.net/rss';
		$view->html_url = 'https://example.net/';
		$view->description = 'Test';
		$view->entries = [$entry];
		self::assertTrue((new DOMDocument())->loadXML($view->renderToString(), LIBXML_NOERROR | LIBXML_NOWARNING));

		$zip = new ZipArchive();
		$path = tempnam(sys_get_temp_dir(), 'freshrss_test_');
		self::assertIsString($path);
		self::assertTrue($zip->open($path, ZipArchive::OVERWRITE));
		for ($i = 0; $i < 150; $i++) {
			$item['id'] = 'zip-' . $i;
			$item['categories'] = ['user/-/label/' . ($i === 0 ? 'First' : 'Shared')];
			$zip->addFromString('feed_' . $i . '.json', json_encode(['items' => [$item]]) ?: '');
		}
		$zip->close();
		try {
			self::assertTrue((new FreshRSS_importExport_Controller())->importFile('export.zip', $path, $user));
		} finally {
			unlink($path);
		}
		self::assertCount(153, iterator_to_array(FreshRSS_Factory::createEntryDao($user)->selectAll()));
		self::assertSame(150, iterator_count(FreshRSS_Factory::createTagDao($user)->selectEntryTag()));
	}

	public function test_importTtrssXml_splitsTags(): void {
		FreshRSS_Context::initSystem();
		Minz_Session::init('FreshRSS', volatile: true);
		$user = 'phpunit-import-' . uniqid();
		self::assertTrue(FreshRSS_user_Controller::createUser($user, null, '', insertDefaultFeeds: false));
		$this->user = $user;
		FreshRSS_Context::initUser($user);
		$path = tempnam(sys_get_temp_dir(), 'freshrss_test_');
		self::assertIsString($path);
		file_put_contents($path, <<<'XML'
			<articles schema-version="126"><article>
				<guid>article-1</guid>
				<title>Article 1</title>
				<link>https://example.net/article-1</link>
				<tag_cache>php,open source,rss</tag_cache>
				<feed_title>Feed</feed_title>
				<feed_url>https://example.net/feed.xml</feed_url>
				<updated>2026-12-30 10:00:00</updated>
			</article></articles>
			XML);

		try {
			self::assertTrue((new FreshRSS_importExport_Controller())->importFile('ttrss.xml', $path, $user));
		} finally {
			unlink($path);
		}

		$rows = iterator_to_array(FreshRSS_Factory::createEntryDao($user)->selectAll());
		self::assertSame(['#php #open source #rss'], array_column($rows, 'tags'));
	}
}
