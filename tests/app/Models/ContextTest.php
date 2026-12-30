<?php
declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;

final class ContextTest extends \PHPUnit\Framework\TestCase {

	/** @return Traversable<string,array{array<string,mixed>,int}> */
	public static function provideRedirectStates(): Traversable {
		yield 'default preference' => [[], 0];
		yield 'legacy unread filter' => [['state' => '2'], 2];
		yield 'legacy favourite filter' => [['state' => '4'], 4];
		yield 'legacy all articles' => [['state' => '3'], 3];
		yield 'automatic unread view' => [['state' => '2', 'stateForRedirect' => '0'], 0];
		yield 'automatic all view' => [['state' => '3', 'stateForRedirect' => '0'], 0];
		yield 'explicit unread view' => [['state' => '2', 'stateForRedirect' => '2'], 2];
		yield 'explicit favourite view' => [['state' => '4', 'stateForRedirect' => '4'], 4];
		yield 'original filter takes precedence' => [['state' => '2', 'stateForRedirect' => '4'], 4];
		yield 'integer zero remains automatic' => [['state' => 2, 'stateForRedirect' => 0], 0];
		yield 'invalid origin falls back' => [['state' => '2', 'stateForRedirect' => 'invalid'], 2];
		yield 'array origin falls back' => [['state' => '4', 'stateForRedirect' => ['0']], 4];
	}

	/** @param array<string,mixed> $params */
	#[DataProvider('provideRedirectStates')]
	public static function testStateForRedirect(array $params, int $expected): void {
		$original = Minz_Request::params();
		try {
			Minz_Request::_params($params);
			self::assertSame($expected, FreshRSS_Context::getStateForRedirect());
			self::assertSame($params, Minz_Request::params());
		} finally {
			Minz_Request::_params($original);
		}
	}

	#[\PHPUnit\Framework\Attributes\RunInSeparateProcess]
	#[\PHPUnit\Framework\Attributes\PreserveGlobalState(false)]
	public function testNextFeedSkipsHiddenFeeds(): void {
		FreshRSS_Context::setUserConf(FreshRSS_UserConfiguration::default());
		FreshRSS_Context::userConf()->onread_jump_next = true;
		$feeds = [];
		foreach ([1 => FreshRSS_Feed::PRIORITY_HIDDEN, 2 => FreshRSS_Feed::PRIORITY_MAIN_STREAM,
				3 => FreshRSS_Feed::PRIORITY_HIDDEN, 4 => FreshRSS_Feed::PRIORITY_FEED] as $id => $priority) {
			$feed = new FreshRSS_Feed('https://example.net/' . $id);
			$feed->_id($id);
			$feed->_priority($priority);
			$feed->_nbNotRead(1);
			$feeds[] = $feed;
		}
		(new ReflectionProperty(FreshRSS_Context::class, 'categories'))->setValue(null, [new FreshRSS_Category('News', 2, $feeds)]);
		FreshRSS_Context::$current_get['feed'] = 2;
		$next = new ReflectionMethod(FreshRSS_Context::class, '_nextGet');
		$next->invoke(null);
		self::assertSame('f_4', FreshRSS_Context::$next_get);
		$feeds[3]->_nbNotRead(0);
		$next->invoke(null);
		self::assertSame('a', FreshRSS_Context::$next_get);
	}

	public static function testAutomaticStateSurvivesUrlEncoding(): void {
		$url = Minz_Url::display(['params' => ['state' => 2, 'stateForRedirect' => 0]], 'ascii');
		self::assertStringContainsString('state=2&stateForRedirect=0', $url);
	}

	#[RunInSeparateProcess]
	#[PreserveGlobalState(false)]
	public function testFeedViewWhenAllowingRobots(): void {
		FreshRSS_Context::initSystem();
		FreshRSS_Context::systemConf()->db = ['type' => 'sqlite'] + FreshRSS_Context::systemConf()->db;
		FreshRSS_Context::systemConf()->allow_robots = true;
		Minz_Session::init('FreshRSS', volatile: true);
		$username = 'phpunit-context-' . bin2hex(random_bytes(4));
		self::assertTrue(FreshRSS_user_Controller::createUser($username, null, '', insertDefaultFeeds: false));
		try {
			FreshRSS_Context::initUser($username);
			// Robot-visible configuration: anonymous access to the default user.
			FreshRSS_Context::systemConf()->allow_anonymous = true;
			FreshRSS_Context::systemConf()->default_user = $username;
			$feed = new FreshRSS_Feed('https://example.net/feed.xml', validate: false);
			$feed->_categoryId(FreshRSS_CategoryDAO::DEFAULTCATEGORYID);
			$feed->_description('My description');
			$feedId = FreshRSS_Factory::createFeedDao()->addFeedObject($feed);

			Minz_Request::_params(['get' => 'f_' . $feedId]);
			FreshRSS_Context::updateUsingRequest(true);
			self::assertTrue(FreshRSS_Context::isFeed());
			self::assertSame('My description', FreshRSS_Context::$description);
		} finally {
			recursive_unlink(USERS_PATH . '/' . $username);
		}
	}

	#[RunInSeparateProcess]
	#[PreserveGlobalState(false)]
	public static function testAdaptiveViewOfImportantFeedsIgnoresOtherUnreads(): void {
		FreshRSS_Context::initSystem();
		FreshRSS_Context::setUserConf(clone FreshRSS_UserConfiguration::default());
		Minz_Translate::init('en');
		(new ReflectionProperty(FreshRSS_Context::class, 'categories'))->setValue(null, [1 => new FreshRSS_Category()]);
		FreshRSS_Context::$total_unread = 5;
		FreshRSS_Context::$total_important_unread = 0;
		Minz_Request::_params(['get' => 'i']);

		FreshRSS_Context::updateUsingRequest(false);

		self::assertSame(0, FreshRSS_Context::$get_unread);
		self::assertTrue(FreshRSS_Context::isStateEnabled(FreshRSS_Entry::STATE_READ));
	}

	#[RunInSeparateProcess]
	#[PreserveGlobalState(false)]
	public static function testAdaptiveViewOfAllFeedsUsesScopeUnreads(): void {
		FreshRSS_Context::initSystem();
		FreshRSS_Context::setUserConf(clone FreshRSS_UserConfiguration::default());
		Minz_Translate::init('en');
		$category = new FreshRSS_Category();
		$feedCategory = new FreshRSS_Feed('https://example.net/feed-category.xml', validate: false);
		$feedCategory->_priority(FreshRSS_Feed::PRIORITY_CATEGORY);
		$feedCategory->_nbNotRead(0);
		$feedHidden = new FreshRSS_Feed('https://example.net/feed-hidden.xml', validate: false);
		$feedHidden->_priority(FreshRSS_Feed::PRIORITY_HIDDEN);
		$feedHidden->_nbNotRead(0);
		$category->_feeds([$feedCategory, $feedHidden]);
		(new ReflectionProperty(FreshRSS_Context::class, 'categories'))->setValue(null, [1 => $category]);
		foreach (['A', 'Z'] as $get) {
			Minz_Request::_params(['get' => $get]);
			FreshRSS_Context::updateUsingRequest(false);
			self::assertSame(0, FreshRSS_Context::$get_unread);
			self::assertTrue(FreshRSS_Context::isStateEnabled(FreshRSS_Entry::STATE_READ));
		}

		$feedCategory->_nbNotRead(1);
		$feedHidden->_nbNotRead(2);
		foreach (['A' => 1, 'Z' => 3] as $get => $expected) {
			Minz_Request::_params(['get' => $get]);
			FreshRSS_Context::updateUsingRequest(false);
			self::assertSame($expected, FreshRSS_Context::$get_unread);
			self::assertFalse(FreshRSS_Context::isStateEnabled(FreshRSS_Entry::STATE_READ));
		}
	}
}
