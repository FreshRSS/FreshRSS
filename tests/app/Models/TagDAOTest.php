<?php
declare(strict_types=1);

/**
 * Tests for the database-specific `INSERT ... ON DUPLICATE` variants used when tagging entries.
 */
final class TagDAOTest extends \PHPUnit\Framework\TestCase {
	private const SQL = 'INSERT INTO `_entrytag`(id_tag, id_entry) VALUES(:id_tag, :id_entry)';

	public function test_sqlIgnoreConflict_forMySQL(): void {
		self::assertSame(
			'INSERT IGNORE INTO `_entrytag`(id_tag, id_entry) VALUES(:id_tag, :id_entry)',
			FreshRSS_TagDAO::sqlIgnoreConflict(self::SQL),
		);
	}

	public function test_sqlIgnoreConflict_forSQLite(): void {
		self::assertSame(
			'INSERT OR IGNORE INTO `_entrytag`(id_tag, id_entry) VALUES(:id_tag, :id_entry)',
			FreshRSS_TagDAOSQLite::sqlIgnoreConflict(self::SQL),
		);
	}

	public function test_sqlIgnoreConflict_forPostgreSQL(): void {
		self::assertSame(
			'INSERT INTO `_entrytag`(id_tag, id_entry) VALUES(:id_tag, :id_entry) ON CONFLICT DO NOTHING',
			FreshRSS_TagDAOPGSQL::sqlIgnoreConflict(self::SQL),
		);
	}

	/**
	 * A label and a category cannot share a name. When the requested name is already used by a
	 * category, the update is refused and the callers must be able to tell it from a success.
	 */
	public function test_updateTagName_failsWhenTheNameIsAlreadyUsedByACategory(): void {
		$pdo = new Minz_PdoSqlite('sqlite::memory:');
		$pdo->exec('CREATE TABLE category (id INTEGER PRIMARY KEY, name TEXT, kind INTEGER DEFAULT 0)');
		$pdo->exec('CREATE TABLE tag (id INTEGER PRIMARY KEY AUTOINCREMENT, name VARCHAR(191) NOT NULL UNIQUE, attributes TEXT)');
		$pdo->exec("INSERT INTO category (id, name) VALUES (2, 'News')");
		$pdo->exec("INSERT INTO tag (id, name) VALUES (1, 'Reading')");
		$dao = new FreshRSS_TagDAOSQLite(currentPdo: $pdo);

		self::assertFalse($dao->updateTagName(1, 'News'));
		self::assertFalse($dao->updateTagName(1, ' '));
		self::assertSame('Reading', $dao->searchById(1)?->name());

		self::assertSame(1, $dao->updateTagName(1, 'Books'));
		$renamed = $dao->searchById(1);
		self::assertSame('Books', $renamed->name());
	}

	public function test_addTag_failsWhenTheNameIsAlreadyUsedByACategory(): void {
		$pdo = new Minz_PdoSqlite('sqlite::memory:');
		$pdo->exec('CREATE TABLE category (id INTEGER PRIMARY KEY, name TEXT, kind INTEGER DEFAULT 0)');
		$pdo->exec('CREATE TABLE tag (id INTEGER PRIMARY KEY AUTOINCREMENT, name VARCHAR(191) NOT NULL UNIQUE, attributes TEXT)');
		$pdo->exec("INSERT INTO category (id, name) VALUES (2, 'News')");
		$dao = new FreshRSS_TagDAOSQLite(currentPdo: $pdo);

		self::assertFalse($dao->addTag(['name' => 'News']));
		self::assertSame(1, $dao->addTag(['name' => 'Reading']));
	}

	/**
	 * The tables have no primary key, so that PostgreSQL is as strict as MariaDB with the SQL mode `ONLY_FULL_GROUP_BY`.
	 * @see https://github.com/FreshRSS/FreshRSS/issues/8698
	 */
	public function test_listTags_withStrictGroupBy(): void {
		$dsn = getenv('FRESHRSS_TEST_PGSQL_DSN');
		if ($dsn === false || $dsn === '') {
			self::markTestSkipped('FRESHRSS_TEST_PGSQL_DSN is not configured.');
		}
		$pdo = new Minz_PdoPgsql($dsn, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
		$pdo->exec('CREATE TEMPORARY TABLE tag (id INT, name TEXT)');
		$pdo->exec('CREATE TEMPORARY TABLE entrytag (id_tag INT, id_entry BIGINT)');
		$pdo->exec('CREATE TEMPORARY TABLE entry (id BIGINT, is_read INT)');
		$pdo->exec("INSERT INTO tag (id, name) VALUES (1, 'Reading'), (2, 'Unused')");
		$pdo->exec('INSERT INTO entry (id, is_read) VALUES (1, 0), (2, 0), (3, 1)');
		$pdo->exec('INSERT INTO entrytag (id_tag, id_entry) VALUES (1, 1), (1, 2), (1, 3)');

		$tags = (new FreshRSS_TagDAO(currentPdo: $pdo))->listTags(precounts: true);
		self::assertSame([1 => 2, 2 => 0], array_map(static fn(FreshRSS_Tag $tag): int => $tag->nbUnread(), $tags));
	}
}
