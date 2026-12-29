<?php
declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;

final class CategoryTest extends \PHPUnit\Framework\TestCase {

	public static function test__construct_whenNoParameters_createsObjectWithDefaultValues(): void {
		$category = new FreshRSS_Category();
		self::assertSame(0, $category->id());
		self::assertSame('', $category->name());
	}

	#[DataProvider('provideValidNames')]
	public static function test_name_whenValidValue_storesModifiedValue(string $input, string $expected): void {
		$category = new FreshRSS_Category($input);
		self::assertSame($expected, $category->name());
	}

	/** @return list<array{string,string}> */
	public static function provideValidNames(): array {
		return [
			['', ''],
			['this string does not need trimming', 'this string does not need trimming'],
			['  this string needs trimming on left', 'this string needs trimming on left'],
			['this string needs trimming on right  ', 'this string needs trimming on right'],
			['  this string needs trimming on both ends  ', 'this string needs trimming on both ends'],
			[str_repeat('X', 512), str_repeat('X', FreshRSS_DatabaseDAO::LENGTH_INDEX_UNICODE)],    // max length
		];
	}

	public function test_feedOrdering(): void {
		$feed_1 = $this->createMock(FreshRSS_Feed::class);
		$feed_1->method('id')->withAnyParameters()->willReturn(1);
		$feed_1->expects(self::any())
			->method('name')
			->willReturn('AAA');

		$feed_2 = $this->createMock(FreshRSS_Feed::class);
		$feed_2->method('id')->withAnyParameters()->willReturn(2);
		$feed_2->expects(self::any())
			->method('name')
			->willReturn('ZZZ');

		$feed_3 = $this->createMock(FreshRSS_Feed::class);
		$feed_3->method('id')->withAnyParameters()->willReturn(3);
		$feed_3->expects(self::any())
			->method('name')
			->willReturn('lll');

		$category = new FreshRSS_Category('test', 0, [
			$feed_1,
			$feed_2,
			$feed_3,
		]);
		$feeds = $category->feeds();

		self::assertCount(3, $feeds);
		$feed = reset($feeds) ?: FreshRSS_Feed::default();
		self::assertSame('AAA', $feed->name());
		$feed = next($feeds) ?: FreshRSS_Feed::default();
		self::assertSame('lll', $feed->name());
		$feed = next($feeds) ?: FreshRSS_Feed::default();
		self::assertSame('ZZZ', $feed->name());

		/** @var FreshRSS_Feed&PHPUnit\Framework\MockObject\MockObject */
		$feed_4 = $this->createMock(FreshRSS_Feed::class);
		$feed_4->method('id')->withAnyParameters()->willReturn(4);
		$feed_4->expects(self::any())
			->method('name')
			->willReturn('BBB');
		$feed_4->method('id')->withAnyParameters()->willReturn(5);

		$category->addFeed($feed_4);
		$feeds = $category->feeds();

		self::assertCount(4, $feeds);
		$feed = reset($feeds) ?: FreshRSS_Feed::default();
		self::assertSame('AAA', $feed->name());
		$feed = next($feeds) ?: FreshRSS_Feed::default();
		self::assertSame('BBB', $feed->name());
		$feed = next($feeds) ?: FreshRSS_Feed::default();
		self::assertSame('lll', $feed->name());
		$feed = next($feeds) ?: FreshRSS_Feed::default();
		self::assertSame('ZZZ', $feed->name());
	}

	#[RunInSeparateProcess]
	#[PreserveGlobalState(false)]
	public function test_refreshDynamicOpml_keepsFeedOfOtherCategory(): void {
		FreshRSS_Context::initSystem();
		FreshRSS_Context::systemConf()->db = ['type' => 'sqlite'] + FreshRSS_Context::systemConf()->db;
		Minz_Session::init('FreshRSS', volatile: true);
		$username = 'phpunit-category-' . bin2hex(random_bytes(4));
		self::assertTrue(FreshRSS_user_Controller::createUser($username, null, '', insertDefaultFeeds: false));
		FreshRSS_Context::initUser($username);

		$feed = new FreshRSS_Feed('https://example.net/feed.xml');
		$feed->_categoryId(FreshRSS_CategoryDAO::DEFAULTCATEGORYID);
		$feed->_name('My name');
		$feed->_mute(true);
		$feedDAO = FreshRSS_Factory::createFeedDao();
		$feedDAO->addFeedObject($feed);

		$category = new FreshRSS_Category('Dynamic', 2);
		$category->_attribute('opml_url', 'https://127.0.0.1/opml.xml');
		$cache = $category->cacheFilename('https://127.0.0.1/opml.xml');	// To avoid an HTTP request
		file_put_contents($cache, '<opml version="2.0"><body><outline text="Publisher" type="rss" xmlUrl="https://example.net/feed.xml" /></body></opml>');
		try {
			self::assertTrue($category->refreshDynamicOpml());
			$feed = $feedDAO->searchByUrl('https://example.net/feed.xml');
			self::assertSame('My name', $feed?->name());
			self::assertSame(FreshRSS_Feed::TTL_DEFAULT, $feed->ttl(raw: true));
			self::assertFalse($category->refreshDynamicOpml(noCache: true), 'The cached copy must not be used');
		} finally {
			@unlink($cache);
			recursive_unlink(USERS_PATH . '/' . $username);
		}
	}
}
