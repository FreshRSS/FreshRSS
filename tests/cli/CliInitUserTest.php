<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class CliInitUserTest extends TestCase {
	private const USER = 'phpunit-cli-timezone';

	#[\Override]
	protected function setUp(): void {
		mkdir(USERS_PATH . '/' . self::USER);
		file_put_contents(USERS_PATH . '/' . self::USER . '/config.php',
			'<?php return ' . var_export(['timezone' => 'Asia/Kathmandu'], true) . ';');
	}

	#[\Override]
	protected function tearDown(): void {
		recursive_unlink(USERS_PATH . '/' . self::USER);
	}

	public function testUserTimeZone(): void {
		$output = shell_exec(escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg(dirname(__DIR__, 2) . '/cli/user-info.php') .
			' --user ' . self::USER . ' --human-readable --no-db-size --no-db-counts 2>&1');
		self::assertIsString($output);
		self::assertStringContainsString('+05:45', $output);
	}

	public function testCreateUserWithSimilarName(): void {
		$username = str_replace('-', '.', self::USER);
		try {
			$output = shell_exec(escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg(dirname(__DIR__, 2) . '/cli/create-user.php') .
				' --user ' . $username . ' --no-default-feeds 2>&1');
			self::assertIsString($output);
			self::assertFileExists(USERS_PATH . '/' . $username . '/config.php', $output);
		} finally {
			recursive_unlink(USERS_PATH . '/' . $username);
		}
	}
}
