<?php
declare(strict_types=1);
use PHPUnit\Framework\TestCase;

final class StatsDAOTest extends TestCase {

	/**
	 * @return array{0:FreshRSS_StatsDAOSQLite,1:Minz_PdoSqlite}
	 */
	private static function createSQLiteDao(): array {
		$pdo = new Minz_PdoSqlite('sqlite::memory:');
		$pdo->setPrefix('');
		$pdo->exec('CREATE TABLE feed (id INTEGER PRIMARY KEY, priority INTEGER)');
		$pdo->exec('CREATE TABLE entry (id INTEGER PRIMARY KEY, id_feed INTEGER, date INTEGER, is_read INTEGER, is_favorite INTEGER DEFAULT 0)');
		$dao = new FreshRSS_StatsDAOSQLite('test', $pdo);
		return [$dao, $pdo];
	}

	public static function testCalculateEntryCountIncludesTodayWithSQLite(): void {
		[$dao, $pdo] = self::createSQLiteDao();
		$midnight = mktime(0, 0, 0) ?: 0;
		for ($day = 0; $day <= 30; $day++) {
			$pdo->exec('INSERT INTO entry(date) VALUES (' . ($midnight - $day * 86400 + 12 * 3600) . ')');
		}
		self::assertSame(array_fill(0, 31, 1), $dao->calculateEntryCount());
	}

	public static function testCalculateDayOfWeekRepartitionWithSQLite(): void {
		[$dao, $pdo] = self::createSQLiteDao();
		$pdo->exec('INSERT INTO entry(date) VALUES (' . mktime(12, 0, 0, 1, 7, 2024) . ')');	// 2024-01-07 is a Sunday
		$dayOfWeek = $dao->calculateEntryRepartitionPerFeedPerDayOfWeek();
		self::assertCount(7, $dayOfWeek);
		self::assertSame(1, $dayOfWeek[0]);
		self::assertSame(1, array_sum($dayOfWeek));
	}

	public static function testCalculateMonthRepartitionWithSQLite(): void {
		[$dao, $pdo] = self::createSQLiteDao();
		$pdo->exec('INSERT INTO entry(date) VALUES (' . mktime(12, 0, 0, 1, 15, 2024) . ')');
		$pdo->exec('INSERT INTO entry(date) VALUES (' . mktime(12, 0, 0, 12, 15, 2024) . ')');
		$months = $dao->calculateEntryRepartitionPerFeedPerMonth();
		self::assertCount(12, $months);
		self::assertSame(1, $months[0]);	// January
		self::assertSame(1, $months[11]);	// December
		self::assertSame(2, array_sum($months));
	}

	public static function testSummerAndWinterDatesWithSQLite(): void {
		[$dao, $pdo] = self::createSQLiteDao();
		$timezone = date_default_timezone_get();
		date_default_timezone_set('Europe/Paris');
		try {
			$pdo->exec('INSERT INTO feed(id, priority) VALUES (1, ' . FreshRSS_Feed::PRIORITY_MAIN_STREAM . ')');
			$pdo->exec('INSERT INTO entry(id_feed, date, is_read) VALUES (1, ' . mktime(0, 30, 0, 1, 10, 2026) . ', 0)');
			$pdo->exec('INSERT INTO entry(id_feed, date, is_read) VALUES (1, ' . mktime(0, 30, 0, 7, 10, 2026) . ', 0)');
			self::assertSame(2, $dao->calculateEntryRepartitionPerFeedPerHour()[0]);
			self::assertSame(['2026-07-10', '2026-01-10'], array_column($dao->getMaxUnreadDates('date', 'day'), 'granularity'));
		} finally {
			date_default_timezone_set($timezone);
		}
	}

	public static function testPostgreSQLRepartitions(): void {
		$dsn = getenv('FRESHRSS_TEST_PGSQL_DSN');
		if ($dsn === false || $dsn === '') {
			self::markTestSkipped('FRESHRSS_TEST_PGSQL_DSN is not configured.');
		}
		$pdo = new Minz_PdoPgsql($dsn . ';options=-cTimeZone=Pacific/Kiritimati', null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
		$prefix = 'stats_test_' . getmypid() . '_';
		$pdo->setPrefix($prefix);
		$pdo->exec("CREATE TABLE {$prefix}entry (id BIGSERIAL PRIMARY KEY, date BIGINT)");
		try {
			$dao = new FreshRSS_StatsDAOPGSQL('test', $pdo);
			$pdo->exec("INSERT INTO {$prefix}entry(date) VALUES (" . mktime(12, 0, 0, 1, 7, 2024) . ')');	// 2024-01-07 is a Sunday
			$pdo->exec("INSERT INTO {$prefix}entry(date) VALUES (" . mktime(12, 0, 0, 12, 15, 2024) . ')');

			self::assertSame(2, $dao->calculateEntryRepartitionPerFeedPerHour()[12]);

			$dayOfWeek = $dao->calculateEntryRepartitionPerFeedPerDayOfWeek();
			self::assertCount(7, $dayOfWeek);
			self::assertSame(2, $dayOfWeek[0]);	// Both 2024-01-07 and 2024-12-15 are Sundays
			self::assertSame(2, array_sum($dayOfWeek));

			$months = $dao->calculateEntryRepartitionPerFeedPerMonth();
			self::assertCount(12, $months);
			self::assertSame(1, $months[0]);	// January
			self::assertSame(1, $months[11]);	// December

			$midnight = mktime(0, 0, 0) ?: 0;
			for ($day = 0; $day <= 30; $day++) {
				$pdo->exec("INSERT INTO {$prefix}entry(date) VALUES (" . ($midnight - $day * 86400 + 12 * 3600) . ')');
			}
			self::assertSame(array_fill(0, 31, 1), $dao->calculateEntryCount());
		} finally {
			$pdo->exec("DROP TABLE {$prefix}entry");
		}
	}

	public static function testGetMaxUnreadDatesRespectsMinPriorityWithSQLite(): void {
		[$dao, $pdo] = self::createSQLiteDao();
		$noon = mktime(12, 0, 0, 5, 26, 2026) ?: 0;
		$priorities = [
			FreshRSS_Feed::PRIORITY_IMPORTANT,
			FreshRSS_Feed::PRIORITY_MAIN_STREAM,
			FreshRSS_Feed::PRIORITY_CATEGORY,
			FreshRSS_Feed::PRIORITY_HIDDEN,
		];
		foreach ($priorities as $i => $priority) {
			$feedId = $i + 1;
			$pdo->exec("INSERT INTO feed(id, priority) VALUES ($feedId, $priority)");
			// Entry id is in microseconds, as in the real schema.
			$pdo->exec('INSERT INTO entry(id, id_feed, date, is_read) VALUES (' . sprintf('%d%06d', $noon, $feedId) . ", $feedId, $noon, 0)");
		}
		// A read entry must not be counted.
		$pdo->exec('INSERT INTO entry(id, id_feed, date, is_read) VALUES (' . sprintf('%d%06d', $noon, 99) . ", 1, $noon, 1)");

		// Relaxing the minimum priority admits one more feed per level.
		$n = 0;
		foreach ($priorities as $minPriority) {
			$n++;
			$rows = $dao->getMaxUnreadDates('id', 'day', 100, $minPriority);
			self::assertCount(1, $rows);
			self::assertSame('2026-05-26', $rows[0]['granularity']);
			self::assertSame($n, $rows[0]['unread_count']);
		}
	}

	public static function testMainStreamRepartitionIncludesImportantFeedsWithSQLite(): void {
		[$dao, $pdo] = self::createSQLiteDao();
		foreach ([FreshRSS_Feed::PRIORITY_IMPORTANT, FreshRSS_Feed::PRIORITY_MAIN_STREAM, FreshRSS_Feed::PRIORITY_CATEGORY] as $i => $priority) {
			$pdo->exec("INSERT INTO feed(id, priority) VALUES ($i, $priority)");
			$pdo->exec("INSERT INTO entry(id_feed, is_read) VALUES ($i, 0)");
		}
		$repartition = $dao->calculateEntryRepartition();
		self::assertSame(2, $repartition['main_stream']['total'] ?? null);
		self::assertSame(3, $repartition['all_feeds']['total'] ?? null);
	}

	public static function testCalculateEntryAverageFromRepartition(): void {
		self::assertSame(2.0, FreshRSS_StatsDAO::calculateEntryAverageFromRepartition([0, 2, 4]));
	}

	public static function testCalculateEntryAverageFromEmptyRepartition(): void {
		self::assertSame(0.0, FreshRSS_StatsDAO::calculateEntryAverageFromRepartition([]));
	}

	public static function testCalculateEntryAverageFromZeroRepartition(): void {
		self::assertSame(0.0, FreshRSS_StatsDAO::calculateEntryAverageFromRepartition(array_fill(0, 24, 0)));
	}
}
