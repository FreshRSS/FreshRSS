<?php
declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;

final class CategoryDAOTest extends \PHPUnit\Framework\TestCase {

	#[DataProvider('provideLanguages')]
	public function test_searchByName_resolvesLocalisedDefaultCategory(string $language): void {
		$previousLanguage = Minz_Translate::language();
		Minz_Translate::init($language);
		try {
			$pdo = new Minz_PdoSqlite('sqlite::memory:');
			$pdo->exec('CREATE TABLE category (id INTEGER PRIMARY KEY, name TEXT, kind INTEGER DEFAULT 0)');
			$pdo->exec("INSERT INTO category (id, name) VALUES (1, 'Uncategorized'), (2, 'Архив с пробелами')");
			$dao = new FreshRSS_CategoryDAOSQLite(currentPdo: $pdo);

			$defaultCategory = $dao->searchById(FreshRSS_CategoryDAO::DEFAULTCATEGORYID);
			self::assertNotNull($defaultCategory);
			self::assertSame(FreshRSS_CategoryDAO::DEFAULTCATEGORYID, $dao->searchByName($defaultCategory->name())?->id());
			self::assertSame(FreshRSS_CategoryDAO::DEFAULTCATEGORYID, $dao->searchByName(FreshRSS_CategoryDAO::DEFAULT_CATEGORY_NAME)?->id());
			self::assertSame(2, $dao->searchByName('Архив с пробелами')?->id());
			self::assertNull($dao->searchByName('Missing category'));
		} finally {
			Minz_Translate::init($previousLanguage);
		}
	}

	public function test_addCategory_failsWhenTheNameIsAlreadyUsedByALabel(): void {
		$pdo = new Minz_PdoSqlite('sqlite::memory:');
		$pdo->exec('CREATE TABLE category (id INTEGER PRIMARY KEY, name TEXT, kind INTEGER DEFAULT 0, priority SMALLINT NOT NULL DEFAULT 10, attributes TEXT)');
		$pdo->exec('CREATE TABLE tag (id INTEGER PRIMARY KEY, name TEXT)');
		$pdo->exec("INSERT INTO tag (id, name) VALUES (1, 'Saved')");
		$dao = new FreshRSS_CategoryDAOSQLite(currentPdo: $pdo);

		self::assertFalse($dao->addCategory(['name' => 'Saved']));
		self::assertSame(1, $dao->addCategory(['name' => 'Kitchen']));
	}

	public function test_updateCategory_failsWhenTheNameIsAlreadyUsedByALabel(): void {
		$pdo = new Minz_PdoSqlite('sqlite::memory:');
		$pdo->exec('CREATE TABLE category (id INTEGER PRIMARY KEY, name TEXT, kind INTEGER DEFAULT 0, priority SMALLINT NOT NULL DEFAULT 10, attributes TEXT)');
		$pdo->exec('CREATE TABLE tag (id INTEGER PRIMARY KEY, name TEXT)');
		$pdo->exec('CREATE TABLE feed (id INTEGER PRIMARY KEY, category INTEGER, priority INTEGER, cache_priority INTEGER)');
		$pdo->exec("INSERT INTO category (id, name) VALUES (2, 'Personal')");
		$pdo->exec("INSERT INTO tag (id, name) VALUES (1, 'Saved')");
		$dao = new FreshRSS_CategoryDAOSQLite(currentPdo: $pdo);

		self::assertFalse($dao->updateCategory(2, ['name' => 'Saved', 'kind' => FreshRSS_Category::KIND_NORMAL]));
		self::assertSame('Personal', $dao->searchById(2)?->name());

		self::assertSame(1, $dao->updateCategory(2, ['name' => 'Books', 'kind' => FreshRSS_Category::KIND_NORMAL]));
	}

	public function test_updateCategory_keepsTheStoredNameOfTheDefaultCategory(): void {
		$pdo = new Minz_PdoSqlite('sqlite::memory:');
		$pdo->exec('CREATE TABLE category (id INTEGER PRIMARY KEY, name TEXT, kind INTEGER DEFAULT 0, attributes TEXT)');
		$pdo->exec('CREATE TABLE tag (id INTEGER PRIMARY KEY, name TEXT)');
		$pdo->exec("INSERT INTO category (id, name) VALUES (1, 'Uncategorized')");
		$dao = new FreshRSS_CategoryDAOSQLite(currentPdo: $pdo);

		// The form contains the translated name
		self::assertSame(1, $dao->updateCategory(FreshRSS_CategoryDAO::DEFAULTCATEGORYID, ['name' => 'Sans catégorie', 'kind' => FreshRSS_Category::KIND_NORMAL]));
		$stm = $pdo->query('SELECT name FROM category');
		self::assertNotFalse($stm);
		self::assertSame(FreshRSS_CategoryDAO::DEFAULT_CATEGORY_NAME, $stm->fetchColumn());
	}

	/**
	 * The tables have no primary key, so that PostgreSQL is as strict as MariaDB with the SQL mode `ONLY_FULL_GROUP_BY`.
	 * @see https://github.com/FreshRSS/FreshRSS/issues/8698
	 */
	public function test_listCategories_withStrictGroupBy(): void {
		$dsn = getenv('FRESHRSS_TEST_PGSQL_DSN');
		if ($dsn === false || $dsn === '') {
			self::markTestSkipped('FRESHRSS_TEST_PGSQL_DSN is not configured.');
		}
		$pdo = new Minz_PdoPgsql($dsn, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
		$pdo->exec('CREATE TEMPORARY TABLE category (id INT, name TEXT, kind INT DEFAULT 0, "lastUpdate" BIGINT DEFAULT 0, ' .
			'error INT DEFAULT 0, priority INT DEFAULT 10, attributes TEXT)');
		$pdo->exec('CREATE TEMPORARY TABLE feed (id INT, url TEXT, kind INT DEFAULT 0, category INT, name TEXT, website TEXT, ' .
			'priority INT DEFAULT 10, cache_priority INT DEFAULT 10, error INT DEFAULT 0, ' .
			'ttl INT DEFAULT 0, attributes TEXT, "cache_nbEntries" INT DEFAULT 0, "cache_nbUnreads" INT DEFAULT 0)');
		$pdo->exec("INSERT INTO category (id, name) VALUES (2, 'News'), (3, 'Empty')");
		$pdo->exec("INSERT INTO feed (id, url, category, name) VALUES (1, 'https://example.org/1', 2, 'A'), (2, 'https://example.org/2', 2, 'B')");

		Minz_ModelPdo::$dummyConnection = true;
		try {
			$categories = (new FreshRSS_CategoryDAO(currentPdo: $pdo))->listCategories();
		} finally {
			Minz_ModelPdo::$dummyConnection = false;
		}
		self::assertSame([3, 2], array_keys($categories));
		self::assertSame([], $categories[3]->feeds());
		self::assertSame(['A', 'B'], array_map(static fn(FreshRSS_Feed $feed): string => $feed->name(), $categories[2]->feeds()));
	}

	/** @return list<array{string}> */
	public static function provideLanguages(): array {
		return [['en'], ['ru'], ['fr']];
	}
}
