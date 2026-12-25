<?php
declare(strict_types=1);

final class userControllerTest extends \PHPUnit\Framework\TestCase {
	private const USER = 'phpunit-restore';
	private const CONFIG = USERS_PATH . '/' . self::USER . '/config.php';
	private const CONTENT = "<?php\nreturn ['posts_per_page' => 77];";

	#[\Override]
	protected function setUp(): void {
		mkdir(dirname(self::CONFIG));
	}

	#[\Override]
	protected function tearDown(): void {
		recursive_unlink(dirname(self::CONFIG));
	}

	public function testUserExistsRestoresAnEmptyConfigurationFromItsBackup(): void {
		file_put_contents(self::CONFIG, '');
		file_put_contents(self::CONFIG . '.bak.php', self::CONTENT);
		self::assertTrue(FreshRSS_user_Controller::userExists(self::USER));
		self::assertStringEqualsFile(self::CONFIG, self::CONTENT);
	}

	public function testUserExistsKeepsAConfigurationThatIsNotEmpty(): void {
		file_put_contents(self::CONFIG, self::CONTENT);
		file_put_contents(self::CONFIG . '.bak.php', "<?php\nreturn [];");
		self::assertTrue(FreshRSS_user_Controller::userExists(self::USER));
		self::assertStringEqualsFile(self::CONFIG, self::CONTENT);
	}

	public function testUserExistsWithAnEmptyConfigurationAndNoBackup(): void {
		file_put_contents(self::CONFIG, '');
		self::assertTrue(FreshRSS_user_Controller::userExists(self::USER));
	}
}
