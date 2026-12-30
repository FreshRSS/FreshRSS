<?php
declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

#[RunTestsInSeparateProcesses]
#[PreserveGlobalState(false)]
final class AuthTest extends \PHPUnit\Framework\TestCase {
	private const USERS = ['phpunit-alice', 'phpunit-mallory'];

	#[\Override]
	protected function setUp(): void {
		foreach (self::USERS as $user) {
			mkdir(USERS_PATH . '/' . $user);
			file_put_contents(USERS_PATH . '/' . $user . '/config.php',
				'<?php return ' . var_export(['passwordHash' => "hash-$user", 'token' => "token-$user"], true) . ';');
		}
	}

	#[\Override]
	protected function tearDown(): void {
		foreach (self::USERS as $user) {
			recursive_unlink(USERS_PATH . '/' . $user);
		}
	}

	public function testRefusedSessionWithTokenLoadsConfigurationOfTokenUser(): void {
		FreshRSS_Context::initSystem();
		FreshRSS_Context::systemConf()->auth_type = 'form';
		Minz_Session::init('FreshRSS', volatile: true);
		Minz_Session::_params([
			Minz_User::CURRENT_USER => 'phpunit-mallory',
			'loginOk' => true,
			'passwordHash' => 'outdated',
		]);
		Minz_Request::_params(['user' => 'phpunit-alice', 'token' => 'token-phpunit-alice']);

		self::assertFalse(FreshRSS_Auth::init());
		self::assertSame('phpunit-alice', Minz_User::name());
		self::assertSame('hash-phpunit-alice', FreshRSS_Context::userConf()->passwordHash);
	}

	public function testFormAuthRefusesSessionWhenPasswordHashIsEmpty(): void {
		file_put_contents(USERS_PATH . '/phpunit-alice/config.php',
			'<?php return ' . var_export(['passwordHash' => ''], true) . ';');
		FreshRSS_Context::initSystem();
		FreshRSS_Context::systemConf()->auth_type = 'form';
		Minz_Session::init('FreshRSS', volatile: true);
		Minz_Session::_params([
			Minz_User::CURRENT_USER => 'phpunit-alice',
			'loginOk' => true,
			'passwordHash' => '',
		]);

		self::assertFalse(FreshRSS_Auth::init());
	}

	/** @return array<string,array{string,bool}> */
	public static function provideSessionsFromBeforeNoAuthentication(): array {
		return [
			'previous default user' => ['phpunit-mallory', true],
			'login page' => [Minz_User::INTERNAL_USER, false],
			'internal user' => [Minz_User::INTERNAL_USER, true],
		];
	}

	#[DataProvider('provideSessionsFromBeforeNoAuthentication')]
	public function testNoAuthenticationAlwaysUsesTheDefaultUser(string $sessionUser, bool $loginOk): void {
		FreshRSS_Context::initSystem();
		FreshRSS_Context::systemConf()->auth_type = 'none';
		FreshRSS_Context::systemConf()->default_user = 'phpunit-alice';
		Minz_Session::init('FreshRSS', volatile: true);
		Minz_Session::_params([
			Minz_User::CURRENT_USER => $sessionUser,
			'loginOk' => $loginOk,
			'csrf' => 'previous',
			'lastReauth' => time(),
		]);

		self::assertTrue(FreshRSS_Auth::init());
		self::assertSame('phpunit-alice', Minz_User::name());
		self::assertSame('hash-phpunit-alice', FreshRSS_Context::userConf()->passwordHash);
		self::assertFalse(FreshRSS_Auth::isCsrfOk('previous'));
		self::assertSame(0, Minz_Session::paramInt('lastReauth'));
	}

	public function testNoAuthenticationKeepsTheUserWhoWasAlreadyGivenAccess(): void {
		FreshRSS_Context::initSystem();
		FreshRSS_Context::systemConf()->auth_type = 'none';
		FreshRSS_Context::systemConf()->default_user = 'phpunit-alice';
		Minz_Session::init('FreshRSS', volatile: true);

		// Like `actualize_script.php`
		foreach (self::USERS as $user) {
			FreshRSS_Context::initUser($user);
			FreshRSS_Auth::giveAccess();
			self::assertTrue(FreshRSS_Auth::init());
			self::assertSame($user, Minz_User::name());
			self::assertSame("hash-$user", FreshRSS_Context::userConf()->passwordHash);
		}
	}

	public function testReauthenticationIsBoundToTheUserWhoPerformedIt(): void {
		FreshRSS_Context::initSystem();
		FreshRSS_Context::systemConf()->auth_type = 'form';
		Minz_Session::init('FreshRSS', volatile: true);
		Minz_Session::_params([
			Minz_User::CURRENT_USER => 'phpunit-alice',
			'lastReauth' => time(),
			'lastReauthUser' => 'phpunit-mallory',
		]);

		// A reauthentication previously performed by another user of the same session does not count
		self::assertTrue(FreshRSS_Auth::needsReauth());

		Minz_Session::_param('lastReauthUser', 'phpunit-alice');
		self::assertFalse(FreshRSS_Auth::needsReauth());
	}

	public function testOidcAccountIsBoundToTheIdentityProviderSubject(): void {
		FreshRSS_Context::initSystem();
		FreshRSS_Context::systemConf()->auth_type = 'oidc';
		Minz_Session::init('FreshRSS', volatile: true);
		Minz_Session::_params([
			'oidc_user' => 'phpunit-alice',
			'oidc_sub' => 'subject-1',
			'oidc_login_time' => time(),
			'oidc_last_seen' => time(),
		]);
		self::assertTrue(FreshRSS_Auth::init());
		self::assertSame('subject-1', FreshRSS_UserConfiguration::getForUser('phpunit-alice')?->attributeString('oidc_sub'));

		// Another identity-provider subject cannot take over the same local account
		Minz_Session::init('FreshRSS', volatile: true);
		Minz_Session::_params([
			'oidc_user' => 'phpunit-alice',
			'oidc_sub' => 'subject-2',
			'oidc_login_time' => time(),
			'oidc_last_seen' => time(),
		]);
		self::assertFalse(FreshRSS_Auth::init());
	}

	public function testOidcLoginRestoresAMissingConfigurationFromItsBackup(): void {
		FreshRSS_Context::initSystem();
		FreshRSS_Context::systemConf()->auth_type = 'oidc';
		$config = USERS_PATH . '/phpunit-alice/config.php';
		rename($config, $config . '.bak.php');
		Minz_Session::init('FreshRSS', volatile: true);
		Minz_Session::_params([
			'oidc_user' => 'phpunit-alice',
			'oidc_sub' => 'subject-1',
			'oidc_login_time' => time(),
			'oidc_last_seen' => time(),
		]);
		self::assertTrue(FreshRSS_Auth::init());
		self::assertSame('hash-phpunit-alice', FreshRSS_Context::userConf()->passwordHash);
	}
}
