<?php
declare(strict_types=1);

final class FeedDAOTest extends \PHPUnit\Framework\TestCase {

	private const CATEGORY_MAIN = 2;
	private const CATEGORY_HIDDEN = 3;

	private Minz_PdoSqlite $pdo;
	private FreshRSS_CategoryDAOSQLite $categoryDAO;
	private FreshRSS_FeedDAOSQLite $feedDAO;

	#[\Override]
	protected function setUp(): void {
		$this->pdo = new Minz_PdoSqlite('sqlite::memory:');
		$this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_SILENT);
		require APP_PATH . '/SQL/install.sql.sqlite.php';
		self::assertIsString($GLOBALS['SQL_CREATE_TABLES']);
		$this->pdo->exec($GLOBALS['SQL_CREATE_TABLES']);
		FreshRSS_Context::initSystem();
		$this->shareConnection($this->pdo, Minz_User::INTERNAL_USER);
		$this->categoryDAO = new FreshRSS_CategoryDAOSQLite(currentPdo: $this->pdo);
		$this->feedDAO = new FreshRSS_FeedDAOSQLite(currentPdo: $this->pdo);
		$this->categoryDAO->addCategory(['id' => FreshRSS_CategoryDAO::DEFAULTCATEGORYID, 'name' => FreshRSS_CategoryDAO::DEFAULT_CATEGORY_NAME]);
		$this->categoryDAO->addCategory(['id' => self::CATEGORY_MAIN, 'name' => 'Main']);
		$this->categoryDAO->addCategory(['id' => self::CATEGORY_HIDDEN, 'name' => 'Hidden', 'priority' => FreshRSS_Category::PRIORITY_HIDDEN]);
	}

	#[\Override]
	protected function tearDown(): void {
		$this->shareConnection(null, '');
	}

	/** Make the DAOs created by the factory use the given connection */
	private function shareConnection(?Minz_Pdo $pdo, string $user): void {
		(new ReflectionProperty(Minz_User::class, 'name'))->setValue(null, $user === '' ? null : $user);
		(new ReflectionProperty(Minz_ModelPdo::class, 'sharedPdo'))->setValue(null, $pdo);
		(new ReflectionProperty(Minz_ModelPdo::class, 'sharedCurrentUser'))->setValue(null, $user);
	}

	private function addFeed(int $category, int $priority = FreshRSS_Feed::PRIORITY_USE_CATEGORY_SETTING): int {
		$id = $this->feedDAO->addFeed([
			'url' => 'https://example.net/' . $category . '/' . $priority,
			'kind' => FreshRSS_Feed::KIND_RSS,
			'category' => $category,
			'name' => 'Feed',
			'website' => '',
			'description' => '',
			'lastUpdate' => 0,
			'priority' => $priority,
			'error' => false,
		]);
		self::assertIsInt($id);
		return $id;
	}

	private function cachedPriority(int $feedId): ?int {
		return $this->feedDAO->fetchInt('SELECT cache_priority FROM `_feed` WHERE id=:id', [':id' => $feedId]);
	}

	public static function test_ttl_min(): void {
		$feed = new FreshRSS_Feed('https://example.net/', false);
		$feed->_ttl(-5);
		self::assertSame(-5, $feed->ttl(true));
		self::assertTrue($feed->mute());
	}

	public function test_cachedPriority_whenAddingFeed(): void {
		self::assertSame(10, $this->cachedPriority($this->addFeed(self::CATEGORY_MAIN)));
		self::assertSame(-10, $this->cachedPriority($this->addFeed(self::CATEGORY_HIDDEN)));
		self::assertSame(10, $this->cachedPriority($this->addFeed(self::CATEGORY_HIDDEN, FreshRSS_Feed::PRIORITY_MAIN_STREAM)));
		self::assertSame(20, $this->cachedPriority($this->addFeed(self::CATEGORY_HIDDEN, FreshRSS_Feed::PRIORITY_IMPORTANT)));
		self::assertSame(-5, $this->cachedPriority($this->addFeed(self::CATEGORY_MAIN, FreshRSS_Feed::PRIORITY_FEED)));
	}

	public function test_cachedPriority_whenUpdatingFeed(): void {
		$id = $this->addFeed(self::CATEGORY_HIDDEN);
		$other = $this->addFeed(self::CATEGORY_HIDDEN, FreshRSS_Feed::PRIORITY_CATEGORY);

		self::assertTrue($this->feedDAO->updateFeed($id, ['priority' => FreshRSS_Feed::PRIORITY_IMPORTANT]));
		self::assertSame(20, $this->cachedPriority($id));
		self::assertTrue($this->feedDAO->updateFeed($id, ['priority' => FreshRSS_Feed::PRIORITY_USE_CATEGORY_SETTING]));
		self::assertSame(-10, $this->cachedPriority($id));
		self::assertTrue($this->feedDAO->updateFeed($id, ['name' => 'Another name']));
		self::assertSame(-10, $this->cachedPriority($id));
		self::assertTrue($this->feedDAO->updateFeed($id, ['category' => self::CATEGORY_MAIN]));
		self::assertSame(10, $this->cachedPriority($id));
		self::assertSame(0, $this->cachedPriority($other));
	}

	public function test_cachedPriority_whenMovingFeeds(): void {
		$follows = $this->addFeed(self::CATEGORY_MAIN);
		$explicit = $this->addFeed(self::CATEGORY_MAIN, FreshRSS_Feed::PRIORITY_CATEGORY);

		self::assertSame(2, $this->feedDAO->changeCategory(self::CATEGORY_MAIN, self::CATEGORY_HIDDEN));
		self::assertSame(-10, $this->cachedPriority($follows));
		self::assertSame(0, $this->cachedPriority($explicit));
	}

	public function test_cachedPriority_whenUpdatingCategory(): void {
		$follows = $this->addFeed(self::CATEGORY_MAIN);
		$explicit = $this->addFeed(self::CATEGORY_MAIN, FreshRSS_Feed::PRIORITY_MAIN_STREAM);

		self::assertSame(1, $this->categoryDAO->updateCategory(self::CATEGORY_MAIN,
			['name' => 'Main', 'kind' => FreshRSS_Category::KIND_NORMAL, 'priority' => FreshRSS_Category::PRIORITY_IMPORTANT]));
		self::assertSame(20, $this->cachedPriority($follows));
		self::assertSame(10, $this->cachedPriority($explicit));
	}

	public function test_cachedPriority_whenDeletingCategory(): void {
		$id = $this->addFeed(self::CATEGORY_HIDDEN);
		self::assertSame(1, $this->categoryDAO->deleteCategory(self::CATEGORY_HIDDEN));
		self::assertSame(10, $this->cachedPriority($id));
	}

	public function test_cachedPriority_whenUpgradingDatabase(): void {
		$follows = $this->addFeed(self::CATEGORY_HIDDEN);
		$explicit = $this->addFeed(self::CATEGORY_HIDDEN, FreshRSS_Feed::PRIORITY_MAIN_STREAM);
		$updated = $this->addFeed(self::CATEGORY_MAIN);
		$this->pdo->exec('DROP INDEX feed_cache_priority_index');
		$this->pdo->exec('ALTER TABLE feed DROP COLUMN cache_priority');

		self::assertTrue($this->feedDAO->updateFeed($updated, ['priority' => FreshRSS_Feed::PRIORITY_FEED]));
		self::assertSame(-10, $this->cachedPriority($follows));
		self::assertSame(10, $this->cachedPriority($explicit));
		self::assertSame(-5, $this->cachedPriority($updated));
		self::assertSame(1, $this->feedDAO->fetchInt("SELECT COUNT(*) FROM sqlite_master WHERE name = 'feed_cache_priority_index'"));
	}

	public function test_cachedPriority_whenCreatingTablesAgain(): void {
		$id = $this->addFeed(self::CATEGORY_HIDDEN);
		$this->pdo->exec('DROP INDEX feed_cache_priority_index');
		$this->pdo->exec('ALTER TABLE feed DROP COLUMN cache_priority');

		self::assertTrue(FreshRSS_Factory::createUserDao(Minz_User::INTERNAL_USER)->createUser());
		self::assertSame(-10, $this->cachedPriority($id));
	}
}
