<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class DbRestoreTest extends TestCase {
	private string $dataPath = '';

	#[\Override]
	protected function setUp(): void {
		$this->dataPath = sys_get_temp_dir() . '/freshrss-db-restore-' . bin2hex(random_bytes(4));
		putenv('DATA_PATH=' . $this->dataPath);
		self::cli('prepare.php');
	}

	#[\Override]
	protected function tearDown(): void {
		putenv('DATA_PATH');
		recursive_unlink($this->dataPath);
	}

	private static function cli(string $command): string {
		return shell_exec(escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg(dirname(__DIR__, 2) . '/cli/') . $command . ' 2>&1') ?: '';
	}

	public function testMissingBackupDoesNotAffectNextUsers(): void {
		self::cli('create-user.php --user alice --no-default-feeds');
		self::cli('create-user.php --user bob --no-default-feeds');
		self::cli('db-backup.php --quiet');
		unlink($this->dataPath . '/users/alice/backup.sqlite');
		self::assertFileExists($this->dataPath . '/users/bob/backup.sqlite');

		$output = self::cli('db-restore.php --delete-backup --force-overwrite');
		self::assertStringContainsString('backup not found for user “alice”', $output);
		self::assertStringNotContainsString('already exists for user “bob”', $output);
		self::assertStringContainsString('db-restore.php failed!', $output);
		self::assertFileDoesNotExist($this->dataPath . '/users/bob/backup.sqlite');
	}
}
