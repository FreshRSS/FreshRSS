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

	private static function setSalt(string $salt): void {
		FreshRSS_Context::systemConf()->__set('salt', $salt);	// Read-only property
	}

	public function testCookieNamesAreSpecificToTheSalt(): void {
		FreshRSS_Context::initSystem();
		self::setSalt('');
		self::assertSame('FreshRSS', FreshRSS_Auth::sessionName());
		self::assertSame('FreshRSS_login', FreshRSS_FormAuth::cookieName());

		self::setSalt('phpunit-salt-1');
		$id = substr(hash_hmac('sha256', 'cookie', 'phpunit-salt-1'), 0, 8);
		self::assertSame('FreshRSS_' . $id, FreshRSS_Auth::sessionName());
		self::assertSame('FreshRSS_login_' . $id, FreshRSS_FormAuth::cookieName());
		self::assertMatchesRegularExpression('/^FreshRSS_[0-9a-f]{8}$/', FreshRSS_Auth::sessionName());

		self::setSalt('phpunit-salt-2');
		self::assertNotSame('FreshRSS_' . $id, FreshRSS_Auth::sessionName());
	}

	/** @param array<string,mixed> $data */
	private static function createLegacySession(array $data): string {
		session_name(FreshRSS_Auth::LEGACY_SESSION_NAME);
		session_start();
		$_SESSION = $data;
		$id = session_id() ?: '';
		session_write_close();
		session_id('');
		$_SESSION = [];
		return $id;
	}

	/** @return array<string,array{array<string,mixed>,bool}> */
	public static function provideLegacySessions(): array {
		$login = [Minz_User::CURRENT_USER => 'phpunit-alice', 'loginOk' => true, 'passwordHash' => 'hash-phpunit-alice', 'language' => 'pl'];
		return [
			'login on this instance' => [$login, true],
			'other password hash (e.g. another instance)' => [['passwordHash' => 'hash-of-another-instance'] + $login, false],
			'unknown user' => [[Minz_User::CURRENT_USER => 'phpunit-unknown'] + $login, false],
			'not logged in' => [['loginOk' => false] + $login, false],
			'without password hash' => [['passwordHash' => ''] + $login, false],
		];
	}

	/** @param array<string,mixed> $data */
	#[\PHPUnit\Framework\Attributes\DataProvider('provideLegacySessions')]
	public function testLegacySessionIsContinuedOnlyIfLoginOnThisInstance(array $data, bool $continued): void {
		$savePath = sys_get_temp_dir() . '/frss_test_sessions_' . bin2hex(random_bytes(4));
		mkdir($savePath, 0700);
		ini_set('session.save_path', $savePath);
		ini_set('session.use_strict_mode', '1');
		FreshRSS_Context::initSystem();
		FreshRSS_Context::systemConf()->auth_type = 'form';
		self::setSalt('phpunit-salt');

		$legacyId = self::createLegacySession($data);
		$legacyFile = $savePath . '/sess_' . $legacyId;
		$legacyContent = file_get_contents($legacyFile);
		$_COOKIE = [FreshRSS_Auth::LEGACY_SESSION_NAME => $legacyId];

		FreshRSS_Auth::initSession();

		self::assertSame(FreshRSS_Auth::sessionName(), session_name());
		self::assertNotSame($legacyId, session_id(), 'The session must get a new ID');
		self::assertSame($continued ? 'hash-phpunit-alice' : '', Minz_Session::paramString('passwordHash'));
		self::assertSame($continued ? 'pl' : '', Minz_Session::paramString('language'));
		self::assertSame($legacyContent, file_get_contents($legacyFile), 'The legacy session must not be changed');

		recursive_unlink($savePath);
	}

	public function testUnknownLegacySessionIDIsNotAccepted(): void {
		$savePath = sys_get_temp_dir() . '/frss_test_sessions_' . bin2hex(random_bytes(4));
		mkdir($savePath, 0700);
		ini_set('session.save_path', $savePath);
		FreshRSS_Context::initSystem();
		FreshRSS_Context::systemConf()->auth_type = 'form';
		self::setSalt('phpunit-salt');
		$attackerId = str_repeat('a1', 16);
		$_COOKIE = [FreshRSS_Auth::LEGACY_SESSION_NAME => $attackerId];

		FreshRSS_Auth::initSession();

		self::assertNotSame($attackerId, session_id());
		self::assertFileDoesNotExist($savePath . '/sess_' . $attackerId);
		self::assertSame([], $_SESSION);

		recursive_unlink($savePath);
	}

	public function testLegacyLoginCookieIsAcceptedOnlyWithATokenOfThisInstance(): void {
		FreshRSS_Context::initSystem();
		self::setSalt('phpunit-salt');
		Minz_Session::init('FreshRSS', volatile: true);
		$token = bin2hex(random_bytes(32));
		$tokenFile = DATA_PATH . '/tokens/' . $token . '.txt';

		$_COOKIE = ['FreshRSS_login' => $token];
		self::assertSame([], FreshRSS_FormAuth::getCredentialsFromCookie(), 'Token of another instance');

		file_put_contents($tokenFile, "phpunit-alice\thash-phpunit-alice");
		self::assertSame(['phpunit-alice', 'hash-phpunit-alice'], FreshRSS_FormAuth::getCredentialsFromCookie());

		FreshRSS_FormAuth::deleteCookie();
		self::assertFileDoesNotExist($tokenFile, 'Logging out must revoke the legacy token too');
	}
}
