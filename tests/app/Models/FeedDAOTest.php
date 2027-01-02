<?php
declare(strict_types=1);

final class FeedDAOTest extends \PHPUnit\Framework\TestCase {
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

	public static function test_listFeedsOrderUpdateUsesCategoryTtl(): void {
		$pdo = new Minz_PdoSqlite('sqlite::memory:');
		require APP_PATH . '/SQL/install.sql.sqlite.php';
		self::assertIsString($GLOBALS['SQL_CREATE_TABLES']);
		$pdo->exec($GLOBALS['SQL_CREATE_TABLES']);
		$pdo->exec("INSERT INTO category (id, name) VALUES (2, 'Slow'), (3, 'Other')");
		$lastUpdate = time() - 5400;
		$pdo->exec('INSERT INTO feed (id, url, name, category, ttl, `lastUpdate`) VALUES ' .
			"(1, 'https://example.net/1', '1', 2, 0, {$lastUpdate}), (2, 'https://example.net/2', '2', 2, 900, {$lastUpdate}), " .
			"(3, 'https://example.net/3', '3', 3, 0, {$lastUpdate})");
		$feeds = (new FreshRSS_FeedDAOSQLite(currentPdo: $pdo))->listFeedsOrderUpdate(3600, categoriesTtl: [2 => 7200]);
		self::assertEqualsCanonicalizing([2, 3], array_map(static fn(FreshRSS_Feed $feed): int => $feed->id(), $feeds));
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
