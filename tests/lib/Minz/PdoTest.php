<?php
declare(strict_types=1);

final class PdoTest extends \PHPUnit\Framework\TestCase {
	public function test_nativePreparedStatements_withPostgreSQL(): void {
		$dsn = getenv('FRESHRSS_TEST_PGSQL_DSN');
		if ($dsn === false || $dsn === '') {
			self::markTestSkipped('FRESHRSS_TEST_PGSQL_DSN is not configured.');
		}
		// Also when the options of the connection ask for emulated prepared statements
		$pdo = new Minz_PdoPgsql($dsn, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_EMULATE_PREPARES => true]);
		self::assertFalse($pdo->getAttribute(PDO::ATTR_EMULATE_PREPARES));
	}
}
