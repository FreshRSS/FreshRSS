<?php
declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Description of UserQueryTest
 */
class UserQueryTest extends TestCase {

	#[\Override]
	protected function setUp(): void {
		if (!FreshRSS_Context::hasSystemConf()) {
			FreshRSS_Context::initSystem();
		}
	}

	public static function test__construct_whenAllQuery_storesAllParameters(): void {
		$query = ['get' => 'a'];
		$user_query = new FreshRSS_UserQuery($query, [], []);
		self::assertSame('all', $user_query->getGetType());
	}

	public static function test__construct_whenFavoriteQuery_storesFavoriteParameters(): void {
		$query = ['get' => 's'];
		$user_query = new FreshRSS_UserQuery($query, [], []);
		self::assertSame('favorite', $user_query->getGetType());
	}

	public function test__construct_whenCategoryQuery_storesCategoryParameters(): void {
		$category_name = 'some category name';
		/** @var FreshRSS_Category&PHPUnit\Framework\MockObject\MockObject */
		$cat = $this->createMock(FreshRSS_Category::class);
		$cat->method('id')->withAnyParameters()->willReturn(1);
		$cat->expects(self::atLeastOnce())
			->method('name')
			->withAnyParameters()
			->willReturn($category_name);
		$query = ['get' => 'c_1'];
		$user_query = new FreshRSS_UserQuery($query, [$cat], []);
		self::assertSame($category_name, $user_query->getGetName());
		self::assertSame('category', $user_query->getGetType());
	}

	public function test__construct_whenFeedQuery_storesFeedParameters(): void {
		$feed_name = 'some feed name';
		/** @var FreshRSS_Feed&PHPUnit\Framework\MockObject\MockObject */
		$feed = $this->createMock(FreshRSS_Feed::class);
		$feed->expects(self::atLeastOnce())
			->method('id')
			->withAnyParameters()
			->willReturn(1);
		$feed->expects(self::atLeastOnce())
			->method('name')
			->withAnyParameters()
			->willReturn($feed_name);
		/** @var FreshRSS_Category&PHPUnit\Framework\MockObject\MockObject */
		$cat = $this->createMock(FreshRSS_Category::class);
		$cat->method('id')->withAnyParameters()->willReturn(1);
		$cat->expects(self::atLeastOnce())
			->method('feeds')
			->withAnyParameters()
			->willReturn([1 => $feed]);
		$query = ['get' => 'f_1'];
		$user_query = new FreshRSS_UserQuery($query, [$cat], []);
		self::assertSame($feed_name, $user_query->getGetName());
		self::assertSame('feed', $user_query->getGetType());
	}

	public static function test__construct_whenUnknownQuery_doesStoreParameters(): void {
		$query = ['get' => 'q'];
		$user_query = new FreshRSS_UserQuery($query, [], []);
		self::assertEmpty($user_query->getGetName());
		self::assertEmpty($user_query->getGetType());
	}

	public static function test__construct_whenName_storesName(): void {
		$name = 'some name';
		$query = ['name' => $name];
		$user_query = new FreshRSS_UserQuery($query, [], []);
		self::assertSame($name, $user_query->getName());
	}

	public static function test__construct_whenOrder_storesOrder(): void {
		$order = 'some order';
		$query = ['order' => $order];
		$user_query = new FreshRSS_UserQuery($query, [], []);
		self::assertSame($order, $user_query->getOrder());
	}

	public static function test__construct_whenSort_storesSort(): void {
		$sort = 'title';
		$query = ['sort' => $sort];
		$user_query = new FreshRSS_UserQuery($query, [], []);
		self::assertSame($sort, $user_query->getSort());
	}

	public static function test__construct_whenState_storesState(): void {
		$state = FreshRSS_Entry::STATE_NOT_READ | FreshRSS_Entry::STATE_FAVORITE;
		$query = ['state' => $state];
		$user_query = new FreshRSS_UserQuery($query, [], []);
		self::assertSame($state, $user_query->getState());
	}

	public static function test__construct_whenUrl_storesUrl(): void {
		$url = 'some url';
		$query = ['url' => $url];
		$user_query = new FreshRSS_UserQuery($query, [], []);
		self::assertSame($url, $user_query->getUrl());
	}

	public static function testToArray_whenNoData_returnsEmptyArray(): void {
		$user_query = new FreshRSS_UserQuery([], [], []);
		// All values are defaults, so array should be empty
		self::assertCount(0, $user_query->toArray());
	}

	public static function testToArray_whenData_returnsArray(): void {
		$query = [
			'get' => 's',
			'name' => 'some name',
			'order' => 'some order',
			'search' => 'some search',
			'state' => FreshRSS_Entry::STATE_ALL,
			'url' => 'some url',
		];
		$user_query = new FreshRSS_UserQuery($query, [], []);
		self::assertCount(6, $user_query->toArray());
		self::assertSame($query, $user_query->toArray());
	}

	public static function testToArray_whenSort_returnsSort(): void {
		$query = ['sort' => 'date'];
		$user_query = new FreshRSS_UserQuery($query, [], []);
		self::assertSame('date', $user_query->toArray()['sort'] ?? null);
	}

	public static function testHasSearch_whenSearch_returnsTrue(): void {
		$query = ['search' => 'some search'];
		$user_query = new FreshRSS_UserQuery($query, [], []);
		self::assertTrue($user_query->hasSearch());
	}

	public static function testHasSearch_whenNoSearch_returnsFalse(): void {
		$user_query = new FreshRSS_UserQuery([], [], []);
		self::assertFalse($user_query->hasSearch());
	}

	public static function testHasParameters_whenAllQuery_returnsFalse(): void {
		$query = ['get' => 'a'];
		$user_query = new FreshRSS_UserQuery($query, [], []);
		self::assertFalse($user_query->hasParameters());
	}

	public static function testHasParameters_whenNoParameter_returnsFalse(): void {
		$query = [];
		$user_query = new FreshRSS_UserQuery($query, [], []);
		self::assertFalse($user_query->hasParameters());
	}

	public static function testHasParameters_whenParameter_returnTrue(): void {
		$query = ['get' => 's'];
		$user_query = new FreshRSS_UserQuery($query, [], []);
		self::assertTrue($user_query->hasParameters());
	}

	public function testIsDeprecated_whenCategoryExists_returnFalse(): void {
		/** @var FreshRSS_Category&PHPUnit\Framework\MockObject\MockObject */
		$cat = $this->createMock(FreshRSS_Category::class);
		$cat->method('id')->withAnyParameters()->willReturn(1);
		$cat->expects(self::atLeastOnce())
			->method('name')
			->withAnyParameters()
			->willReturn('cat 1');
		$query = ['get' => 'c_1'];
		$user_query = new FreshRSS_UserQuery($query, [$cat], []);
		self::assertFalse($user_query->isDeprecated());
	}

	public static function testIsDeprecated_whenCategoryDoesNotExist_returnTrue(): void {
		$query = ['get' => 'c_1'];
		$user_query = new FreshRSS_UserQuery($query, [], []);
		self::assertTrue($user_query->isDeprecated());
	}

	public function testIsDeprecated_whenFeedExists_returnFalse(): void {
		/** @var FreshRSS_Feed&PHPUnit\Framework\MockObject\MockObject */
		$feed = $this->createMock(FreshRSS_Feed::class);
		$feed->expects(self::atLeastOnce())
			->method('id')
			->withAnyParameters()
			->willReturn(1);
		$feed->expects(self::atLeastOnce())
			->method('name')
			->withAnyParameters()
			->willReturn('feed 1');
		/** @var FreshRSS_Category&PHPUnit\Framework\MockObject\MockObject */
		$cat = $this->createMock(FreshRSS_Category::class);
		$cat->method('id')->withAnyParameters()->willReturn(1);
		$cat->expects(self::atLeastOnce())
			->method('feeds')
			->withAnyParameters()
			->willReturn([1 => $feed]);
		$query = ['get' => 'f_1'];
		$user_query = new FreshRSS_UserQuery($query, [$cat], []);
		self::assertFalse($user_query->isDeprecated());
	}

	public function testIsDeprecated_whenFeedDoesNotExist_returnTrue(): void {
		/** @var FreshRSS_Category&PHPUnit\Framework\MockObject\MockObject */
		$cat = $this->createMock(FreshRSS_Category::class);
		$cat->method('id')->withAnyParameters()->willReturn(1);
		$cat->expects(self::atLeastOnce())
			->method('feeds')
			->withAnyParameters()
			->willReturn([]);
		$query = ['get' => 'f_1'];
		$user_query = new FreshRSS_UserQuery($query, [$cat], []);
		self::assertTrue($user_query->isDeprecated());
	}

	public static function testIsDeprecated_whenAllQuery_returnFalse(): void {
		$query = ['get' => 'a'];
		$user_query = new FreshRSS_UserQuery($query, [], []);
		self::assertFalse($user_query->isDeprecated());
	}

	public static function testIsDeprecated_whenFavoriteQuery_returnFalse(): void {
		$query = ['get' => 's'];
		$user_query = new FreshRSS_UserQuery($query, [], []);
		self::assertFalse($user_query->isDeprecated());
	}

	public static function testIsDeprecated_whenUnknownQuery_returnFalse(): void {
		$query = ['get' => 'q'];
		$user_query = new FreshRSS_UserQuery($query, [], []);
		self::assertFalse($user_query->isDeprecated());
	}

	public static function test__construct_whenUserLabelPrefix_storesValue(): void {
		$query = ['userLabelPrefix' => 'test/'];
		$user_query = new FreshRSS_UserQuery($query, [], []);
		self::assertSame('test/', $user_query->userLabelPrefix());
	}

	public static function test__construct_migration_fromPublishLabelsInsteadOfTags_whenEnabled(): void {
		// Test of legacy migration
		$query = ['publishLabelsInsteadOfTags' => true];
		$user_query = new FreshRSS_UserQuery($query, [], []);
		self::assertTrue($user_query->includeUserLabels());
		self::assertTrue($user_query->excludeArticleTags());
	}

	public static function test__construct_migration_fromPublishLabelsInsteadOfTags_whenDisabled(): void {
		// Test of legacy migration
		$query = ['publishLabelsInsteadOfTags' => false];
		$user_query = new FreshRSS_UserQuery($query, [], []);
		self::assertFalse($user_query->includeUserLabels());
		self::assertFalse($user_query->excludeArticleTags());
	}

	/**
	 * @param array{get?:string,search?:string,state?:int} $query
	 */
	#[DataProvider('provideSafeForOpml')]
	public static function test_safeForOpml(array $query, bool $expected): void {
		$user_query = new FreshRSS_UserQuery($query, [], []);
		self::assertSame($expected, $user_query->safeForOpml());
	}

	/** @return list<array{array{get?:string,search?:string,state?:int},bool}> */
	public static function provideSafeForOpml(): array {
		return [
			[['get' => 'a'], true],
			[['get' => 'c_1'], true],
			[['get' => 'f_1'], true],
			[['get' => 'a', 'state' => FreshRSS_Entry::STATE_NOT_READ], true],
			// Query types selecting articles rather than feeds
			[['get' => 's'], false],
			[['get' => 't_1'], false],
			[['get' => 'i'], false],
			// Favourites or labels can also narrow the query by a search or the state instead of the type
			[['get' => 'a', 'search' => '-c:3'], false],
			[['get' => 'a', 'search' => 'L:1'], false],
			[['get' => 'a', 'state' => FreshRSS_Entry::STATE_FAVORITE], false],
			[['get' => 'a', 'state' => FreshRSS_Entry::STATE_NOT_FAVORITE], false],
			[['get' => 'a', 'state' => FreshRSS_Entry::STATE_OR_FAVORITE], false],
		];
	}

}
