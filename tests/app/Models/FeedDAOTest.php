<?php
declare(strict_types=1);

final class FeedDAOTest extends \PHPUnit\Framework\TestCase {
	public static function test_ttl_min(): void {
		$feed = new FreshRSS_Feed('https://example.net/', false);
		$feed->_ttl(-5);
		self::assertSame(-5, $feed->ttl(true));
		self::assertTrue($feed->mute());
	}

	/**
	 * @return list<int> the lengths of the URL, Web site, and description of the feed
	 * @phpstan-impure
	 */
	private static function lengths(Minz_Pdo $pdo, int $id): array {
		$stm = $pdo->query('SELECT LENGTH(url), LENGTH(website), LENGTH(description) FROM feed WHERE id=' . $id);
		$row = $stm === false ? false : $stm->fetch(PDO::FETCH_NUM);
		return is_array($row) ? array_map(static fn(mixed $length): int => is_numeric($length) ? (int)$length : -1, array_values($row)) : [];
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

		// A longer Web site is not stored (a cut URL would be another URL), and a longer description is cut
		$id = $feedDAO->addFeed(['url' => 'https://example.net/', 'website' => $maxUrl . 'a', 'description' => $maxDescription . 'a'] + $values);
		self::assertIsInt($id);
		self::assertSame([20, 0, 65535], self::lengths($pdo, $id));

		self::assertTrue($feedDAO->updateFeed($id, ['website' => $maxUrl, 'description' => 'Description']));
		self::assertSame([20, 32768, 11], self::lengths($pdo, $id));
		self::assertFalse($feedDAO->updateFeed($id, ['url' => $maxUrl . 'a']));
		self::assertTrue($feedDAO->updateFeed($id, ['website' => $maxUrl . 'a', 'description' => '<p>' . $maxDescription . '</p>']));
		$descriptionLength = self::lengths($pdo, $id)[2] ?? 0;
		self::assertGreaterThan(65000, $descriptionLength);
		self::assertLessThanOrEqual(65535, $descriptionLength);
		self::assertSame([20, 0, $descriptionLength], self::lengths($pdo, $id));
	}
}
