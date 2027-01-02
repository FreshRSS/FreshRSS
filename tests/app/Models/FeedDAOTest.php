<?php
declare(strict_types=1);

final class FeedDAOTest extends \PHPUnit\Framework\TestCase {

	private const CATEGORY_MAIN = 2;
	private const CATEGORY_HIDDEN = 3;

	private Minz_PdoSqlite $pdo;
	private FreshRSS_CategoryDAOSQLite $categoryDAO;
	private FreshRSS_FeedDAOSQLite $feedDAO;
	private int $nextEntryId = 1;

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
		FreshRSS_Context::$current_get['category'] = false;
		FreshRSS_Context::$current_get['feed'] = false;
	}

	/** Make the DAOs created by the factory use the given connection */
	private function shareConnection((PDO&Minz_PdoInterface)|null $pdo, string $user): void {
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

	/** Add one article to the feed, and return its ID */
	private function addEntry(int $feedId, bool $isRead = false): string {
		$id = (string)$this->nextEntryId++;
		$this->pdo->exec("INSERT INTO entry (id, guid, title, link, id_feed, is_read) VALUES ({$id}, 'g{$id}', 'Title', 'https://example.net/', {$feedId}, " .
			($isRead ? 1 : 0) . ')');
		$this->pdo->exec("UPDATE feed SET `cache_nbUnreads` = (SELECT COUNT(*) FROM entry WHERE id_feed = {$feedId} AND is_read = 0) WHERE id = {$feedId}");
		return $id;
	}

	private function hasCachedPriorityColumn(): bool {
		return in_array('cache_priority', $this->feedDAO->fetchColumn("PRAGMA table_info('feed')", 1) ?? [], true);
	}

	public static function test_ttl_min(): void {
		$feed = new FreshRSS_Feed('https://example.net/', false);
		$feed->_ttl(-5);
		self::assertSame(-5, $feed->ttl(true));
		self::assertTrue($feed->mute());
	}

	#[\PHPUnit\Framework\Attributes\RunInSeparateProcess]
	#[\PHPUnit\Framework\Attributes\PreserveGlobalState(false)]
	public function testReimportMutedFeed(): void {
		FreshRSS_Context::setUserConf(FreshRSS_UserConfiguration::default());
		$pdo = new Minz_PdoSqlite('sqlite::memory:');
		require APP_PATH . '/SQL/install.sql.sqlite.php';
		self::assertIsString($GLOBALS['SQL_CREATE_TABLES']);
		$pdo->exec($GLOBALS['SQL_CREATE_TABLES']);
		$dao = new FreshRSS_FeedDAOSQLite(currentPdo: $pdo);
		$feed = new FreshRSS_Feed('https://example.net/feed.xml');
		$feed->_categoryId(FreshRSS_CategoryDAO::DEFAULTCATEGORYID);
		$feed->_ttl(-7200);
		$id = $dao->addFeedObject($feed);
		self::assertIsInt($id);
		self::assertSame($id, $dao->addFeedObject($feed));
		self::assertSame(-7200, $dao->searchByUrl($feed->url())?->ttl(raw: true));

		$feed->_filtersAction('read', ['intitle:sponsored', 'intitle:podcast', 'intitle:video']);
		$feed->_attribute('timeout', 30);
		$dao->addFeedObject($feed);
		$feed->_filtersAction('read', ['intitle:newsletter']);
		$feed->_attribute('timeout');
		$dao->addFeedObject($feed);
		$reimported = $dao->searchByUrl($feed->url());
		self::assertSame(['intitle:newsletter'], array_map(strval(...), $reimported?->filtersAction('read') ?? []));
		self::assertSame(30, $reimported?->attributeInt('timeout'));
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

	public function test_cachedPriority_whenUpdatingCategoryBeforeUpgrade(): void {
		$follows = $this->addFeed(self::CATEGORY_MAIN);
		$this->pdo->exec('DROP INDEX feed_cache_priority_index');
		$this->pdo->exec('ALTER TABLE feed DROP COLUMN cache_priority');

		self::assertSame(1, $this->categoryDAO->updateCategory(self::CATEGORY_MAIN,
			['name' => 'Main', 'kind' => FreshRSS_Category::KIND_NORMAL, 'priority' => FreshRSS_Category::PRIORITY_IMPORTANT]));
		self::assertSame(20, $this->cachedPriority($follows));
	}

	public function test_cachedPriority_whenAddingFeedWithId(): void {
		self::assertSame(42, $this->feedDAO->addFeed(['id' => 42, 'url' => 'https://example.net/42', 'kind' => FreshRSS_Feed::KIND_RSS,
			'category' => self::CATEGORY_HIDDEN, 'name' => 'Feed', 'website' => '', 'description' => '', 'lastUpdate' => 0, 'error' => false]));
		self::assertSame(-10, $this->cachedPriority(42));
	}

	public function test_cachedPriority_upgradeRunsAgainAfterFailure(): void {
		$follows = $this->addFeed(self::CATEGORY_HIDDEN);
		$this->pdo->exec('DROP INDEX feed_cache_priority_index');
		$this->pdo->exec('ALTER TABLE feed DROP COLUMN cache_priority');
		// Another index with the same name makes the last step of the upgrade fail
		$this->pdo->exec('CREATE INDEX feed_cache_priority_index ON category(name)');

		self::assertFalse($this->feedDAO->addMissingCachedPriority());
		self::assertFalse($this->hasCachedPriorityColumn(), 'The column must be removed again, so that the upgrade runs again');

		$this->pdo->exec('DROP INDEX feed_cache_priority_index');
		self::assertTrue($this->feedDAO->addMissingCachedPriority());
		self::assertSame(-10, $this->cachedPriority($follows));
	}

	public function test_feedPriority_usesCachedValueWithoutLoadingCategory(): void {
		$follows = $this->addFeed(self::CATEGORY_HIDDEN);
		$feed = $this->feedDAO->listFeeds()[$follows] ?? null;
		self::assertNotNull($feed);
		self::assertSame(FreshRSS_Feed::PRIORITY_HIDDEN, $feed->priority());
		self::assertNull((new ReflectionProperty(FreshRSS_Feed::class, 'category'))->getValue($feed), 'The category must not be loaded');

		$feed->_priority(FreshRSS_Feed::PRIORITY_USE_CATEGORY_SETTING);	// Values changed in memory must not use the saved value
		$feed->_categoryId(self::CATEGORY_MAIN);
		self::assertSame(FreshRSS_Feed::PRIORITY_MAIN_STREAM, $feed->priority());
	}

	public function test_hiddenCategory_countsOnlyVisibleFeeds(): void {
		$follows = $this->addFeed(self::CATEGORY_HIDDEN);
		$explicit = $this->addFeed(self::CATEGORY_HIDDEN, FreshRSS_Feed::PRIORITY_MAIN_STREAM);
		$this->addEntry($follows);
		$this->addEntry($follows);
		$this->addEntry($explicit);
		$this->feedDAO->updateFeed($follows, ['error' => 1]);

		// Same order as when loading categories with their feeds: the visibility of the category is set after its feeds
		$category = new FreshRSS_Category('Hidden', self::CATEGORY_HIDDEN, $this->feedDAO->listByCategory(self::CATEGORY_HIDDEN));
		$category->_priority(FreshRSS_Category::PRIORITY_HIDDEN);
		self::assertSame(1, $category->nbNotRead());
		self::assertFalse($category->hasFeedsWithError());

		FreshRSS_Context::$current_get['category'] = self::CATEGORY_HIDDEN;	// Opening the hidden category shows all its feeds
		self::assertSame(3, $category->nbNotRead());
		self::assertTrue($category->hasFeedsWithError());
	}

	/**
	 * Add one feed following the hidden category, one hidden on its own, and one important, with one article each.
	 * @return array{follows:string,hidden:string,important:string,main:string} the IDs of the articles
	 */
	private function addHiddenCategoryEntries(): array {
		return [
			'follows' => $this->addEntry($this->addFeed(self::CATEGORY_HIDDEN)),
			'hidden' => $this->addEntry($this->addFeed(self::CATEGORY_HIDDEN, FreshRSS_Feed::PRIORITY_HIDDEN)),
			'important' => $this->addEntry($this->addFeed(self::CATEGORY_HIDDEN, FreshRSS_Feed::PRIORITY_IMPORTANT)),
			'main' => $this->addEntry($this->addFeed(self::CATEGORY_MAIN)),
		];
	}

	/**
	 * @param 'A'|'a'|'c'|'f'|'i'|'S'|'s'|'ST'|'T'|'t'|'Z' $type
	 * @return list<string> sorted IDs of the articles of the given view, with the current search, as in the Web UI
	 */
	private static function listIds(FreshRSS_EntryDAO $entryDAO, string $type, int $id = 0, bool $withHiddenCategory = false): array {
		$ids = [];
		foreach ($entryDAO->listWhere($type, $id, filters: FreshRSS_Context::$search, limit: 10, withHiddenCategory: $withHiddenCategory) as $entry) {
			$ids[] = $entry->id();
		}
		sort($ids);
		return $ids;
	}

	/** @return list<string> sorted IDs of the unread articles */
	private function unreadIds(): array {
		return array_map('strval', $this->feedDAO->fetchColumn('SELECT id FROM entry WHERE is_read = 0 ORDER BY id', 0) ?? []);
	}

	public function test_hiddenCategory_showsFollowingFeedsWhenOpened(): void {
		FreshRSS_Context::$search = new FreshRSS_BooleanSearch('');
		$entryDAO = new FreshRSS_EntryDAOSQLite(currentPdo: $this->pdo);
		$entries = $this->addHiddenCategoryEntries();

		self::assertSame([$entries['important']], self::listIds($entryDAO, 'c', self::CATEGORY_HIDDEN), 'API: only the visible feeds');
		self::assertSame([$entries['follows'], $entries['important']],
			self::listIds($entryDAO, 'c', self::CATEGORY_HIDDEN, withHiddenCategory: true), 'Web UI: category opened');
		$mainStream = self::listIds($entryDAO, 'a');
		self::assertNotContains($entries['follows'], $mainStream);
		self::assertNotContains($entries['hidden'], $mainStream);
	}

	public function test_hiddenCategory_markReadOnlyWhenOpened(): void {
		$entryDAO = new FreshRSS_EntryDAOSQLite(currentPdo: $this->pdo);
		$entries = $this->addHiddenCategoryEntries();
		$idMax = (string)$this->nextEntryId;

		// API: same feeds as listed. Important feeds are never marked as read with their category.
		self::assertSame(0, $entryDAO->markReadCat(self::CATEGORY_HIDDEN, $idMax));
		self::assertSame(1, $entryDAO->markReadCat(self::CATEGORY_HIDDEN, $idMax, withHiddenCategory: true));
		self::assertSame([$entries['hidden'], $entries['important'], $entries['main']], $this->unreadIds());
	}

	public function test_hiddenCategory_searchByCategory(): void {
		$entryDAO = new FreshRSS_EntryDAOSQLite(currentPdo: $this->pdo);
		$entries = $this->addHiddenCategoryEntries();

		// Same articles as when opening the category, from any view
		FreshRSS_Context::$search = new FreshRSS_BooleanSearch('c:' . self::CATEGORY_HIDDEN);
		self::assertSame([$entries['follows'], $entries['important']], self::listIds($entryDAO, 'a'));
		self::assertSame([$entries['follows'], $entries['important']], self::listIds($entryDAO, 'i'));

		// Marking them as read from the main stream
		self::assertSame(2, $entryDAO->markReadEntries((string)$this->nextEntryId,
			priorityMin: min(FreshRSS_Feed::PRIORITY_MAIN_STREAM, FreshRSS_Context::$search->needVisibility() ?? FreshRSS_Feed::PRIORITY_IMPORTANT),
			filters: FreshRSS_Context::$search));
		self::assertSame([$entries['hidden'], $entries['main']], $this->unreadIds());
		FreshRSS_Context::$search = new FreshRSS_BooleanSearch('');
	}

	public function test_hiddenCategory_feedPriorityWhenOpened(): void {
		$follows = $this->addFeed(self::CATEGORY_HIDDEN);
		$feed = $this->feedDAO->listFeeds()[$follows] ?? null;
		self::assertNotNull($feed);

		FreshRSS_Context::$current_get['category'] = self::CATEGORY_HIDDEN;
		// Shown in that category, but not counted in the main stream
		self::assertSame(FreshRSS_Feed::PRIORITY_CATEGORY, $feed->priority());

		// Opening another feed of that category does not show this one
		FreshRSS_Context::$current_get['feed'] = $this->addFeed(self::CATEGORY_HIDDEN, FreshRSS_Feed::PRIORITY_HIDDEN);
		self::assertSame(FreshRSS_Feed::PRIORITY_HIDDEN, $feed->priority());
	}

	public function test_selectAll_readsOldCategoryTableWithoutChangingIt(): void {
		$this->pdo->exec('ALTER TABLE category DROP COLUMN priority');

		$categories = iterator_to_array($this->categoryDAO->selectAll(), false);
		self::assertCount(3, $categories);
		self::assertArrayNotHasKey('priority', $categories[0]);
		self::assertNotContains('priority', $this->categoryDAO->fetchColumn("PRAGMA table_info('category')", 1) ?? [],
			'The database to read must not be changed');
	}

	public function test_statistics_mainStreamOfOneFeed(): void {
		$statsDAO = new FreshRSS_StatsDAOSQLite(currentPdo: $this->pdo);
		$hidden = $this->addFeed(self::CATEGORY_HIDDEN);
		$this->addEntry($hidden);
		$this->addEntry($this->addFeed(self::CATEGORY_MAIN));

		self::assertSame(0, ($statsDAO->calculateEntryRepartitionPerFeed($hidden, only_main: true) ?: [])['total'] ?? null);
		self::assertSame(1, ($statsDAO->calculateEntryRepartitionPerFeed($hidden) ?: [])['total'] ?? null);
		self::assertSame(1, ($statsDAO->calculateEntryRepartitionPerFeed(only_main: true) ?: [])['total'] ?? null);
	}

	public function test_cachedPriority_whenCreatingTablesAgain(): void {
		$id = $this->addFeed(self::CATEGORY_HIDDEN);
		$this->pdo->exec('DROP INDEX feed_cache_priority_index');
		$this->pdo->exec('ALTER TABLE feed DROP COLUMN cache_priority');

		self::assertTrue(FreshRSS_Factory::createUserDao(Minz_User::INTERNAL_USER)->createUser());
		self::assertSame(-10, $this->cachedPriority($id));
	}

	public static function test_muteFeedByCategory(): void {
		$pdo = new Minz_PdoSqlite('sqlite::memory:');
		$pdo->exec('CREATE TABLE feed (id INTEGER PRIMARY KEY, category INTEGER, ttl INTEGER)');
		// Category 2: default refresh interval, custom refresh interval, muted with custom refresh interval, muted with default refresh interval
		$pdo->exec('INSERT INTO feed (id, category, ttl) VALUES (1, 2, 0), (2, 2, 7200), (3, 2, -1800), (4, 2, -3600), (5, 3, 900)');
		$dao = new FreshRSS_FeedDAOSQLite(currentPdo: $pdo);
		$ttls = static function () use ($pdo): array {
			$stm = $pdo->query('SELECT id, ttl FROM feed ORDER BY id');
			self::assertNotFalse($stm);
			return $stm->fetchAll(PDO::FETCH_KEY_PAIR);
		};

		self::assertSame(2, $dao->muteFeedByCategory(2, true, 3600));
		self::assertSame([1 => -3600, 2 => -7200, 3 => -1800, 4 => -3600, 5 => 900], $ttls());

		self::assertSame(4, $dao->muteFeedByCategory(2, false, 3600));
		self::assertSame([1 => 0, 2 => 7200, 3 => 1800, 4 => 0, 5 => 900], $ttls());

		self::assertSame(0, $dao->muteFeedByCategory(2, false, 3600));
	}

	/**
	 * @return list<int> the lengths of the URL, Web site, and description of the feed
	 */
	private static function lengths(PDO&Minz_PdoInterface $pdo, int $id): array {
		$stm = $pdo->query('SELECT LENGTH(url), LENGTH(website), LENGTH(description) FROM feed WHERE id=' . $id);
		$row = $stm === false ? false : $stm->fetch(PDO::FETCH_NUM);
		return is_array($row) ? array_map(static fn($length): int => is_numeric($length) ? (int)$length : -1, $row) : [];
	}

	/**
	 * Not all databases enforce the lengths of their columns (SQLite does not),
	 * and the texts of a feed, which may come from its publisher, are loaded for most pages.
	 */
	public static function test_textsLongerThanTheirColumnsAreNotStored(): void {
		$pdo = new Minz_PdoSqlite('sqlite::memory:');
		require APP_PATH . '/SQL/install.sql.sqlite.php';
		self::assertIsString($GLOBALS['SQL_CREATE_TABLES']);
		$pdo->exec($GLOBALS['SQL_CREATE_TABLES']);
		$feedDAO = new FreshRSS_FeedDAOSQLite(currentPdo: $pdo);
		$maxUrl = 'https://example.net/?' . str_repeat('a', FreshRSS_http_Util::MAX_URL_LENGTH - 21);
		$maxDescription = str_repeat('a', 65535);
		$values = ['url' => $maxUrl, 'kind' => FreshRSS_Feed::KIND_RSS, 'category' => FreshRSS_CategoryDAO::DEFAULTCATEGORYID, 'name' => 'Feed',
			'website' => $maxUrl, 'description' => $maxDescription, 'lastUpdate' => 0, 'error' => 0];

		$id = $feedDAO->addFeed($values);
		self::assertIsInt($id);
		self::assertSame([32768, 32768, 65535], self::lengths($pdo, $id));
		self::assertFalse($feedDAO->addFeed(['url' => $maxUrl . 'a'] + $values));

		// A longer Web site is not stored (a cut URL would be another URL), and a longer description is cut and kept well-formed
		$id = $feedDAO->addFeed(['url' => 'https://example.net/', 'website' => $maxUrl . 'a', 'description' => $maxDescription . 'a'] + $values);
		self::assertIsInt($id);
		self::assertSame([20, 0, 65535], self::lengths($pdo, $id));

		self::assertTrue($feedDAO->updateFeed($id, ['website' => $maxUrl . 'a', 'description' => '<p>' . $maxDescription . '</p>']));
		$lengths = self::lengths($pdo, $id);
		self::assertSame(0, $lengths[1]);
		self::assertGreaterThan(65000, $lengths[2]);
		self::assertLessThanOrEqual(65535, $lengths[2]);
		self::assertFalse($feedDAO->updateFeed($id, ['url' => $maxUrl . 'a']));
	}

	public static function test_copiedFeedsKeepTheirHttpAuthentication(): void {
		$pdo = new Minz_PdoSqlite('sqlite::memory:');
		require APP_PATH . '/SQL/install.sql.sqlite.php';
		self::assertIsString($GLOBALS['SQL_CREATE_TABLES']);
		$pdo->exec($GLOBALS['SQL_CREATE_TABLES']);
		$feedDAO = new FreshRSS_FeedDAOSQLite(currentPdo: $pdo);
		$feedDAO->addFeed(['url' => 'https://example.net/', 'kind' => FreshRSS_Feed::KIND_RSS, 'category' => FreshRSS_CategoryDAO::DEFAULTCATEGORYID,
			'name' => 'Feed', 'website' => '', 'description' => '', 'lastUpdate' => 0, 'httpAuth' => 'alice:secret', 'error' => 0]);

		foreach (iterator_to_array($feedDAO->selectAll(), false) as $feed) {
			$feedDAO->addFeed(['id' => 2, 'url' => 'https://example.org/'] + $feed);
		}
		self::assertSame('alice:secret', $feedDAO->searchById(2)?->httpAuth());
	}
}
