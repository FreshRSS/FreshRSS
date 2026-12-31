<?php
declare(strict_types=1);

use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

#[RunTestsInSeparateProcesses]
#[PreserveGlobalState(false)]
final class categoryControllerTest extends \PHPUnit\Framework\TestCase {
	private string $username;

	#[\Override]
	protected function setUp(): void {
		FreshRSS_Context::initSystem();
		FreshRSS_Context::systemConf()->db = ['type' => 'sqlite'] + FreshRSS_Context::systemConf()->db;
		Minz_Session::init('FreshRSS', volatile: true);
		Minz_Translate::init(Minz_Translate::DEFAULT_LANGUAGE);
		$this->username = 'phpunit-category-' . bin2hex(random_bytes(4));
		self::assertTrue(FreshRSS_user_Controller::createUser($this->username, null, '', insertDefaultFeeds: false));
		FreshRSS_Context::initUser($this->username);
	}

	#[\Override]
	protected function tearDown(): void {
		recursive_unlink(USERS_PATH . '/' . $this->username);
	}

	public function testUpdateKeepsPositionZero(): void {
		$categoryDAO = FreshRSS_Factory::createCategoryDao();
		$id = $categoryDAO->addCategory(['name' => 'First', 'attributes' => ['position' => 0]]);
		self::assertIsInt($id);

		foreach (['0' => 0, '' => null] as $submitted => $expected) {
			$params = ['id' => (string)$id, 'name' => 'First', 'position' => (string)$submitted, 'use_default_purge_options' => '1'];
			// In another process, because the action ends with a redirection
			$code = 'require ' . var_export(dirname(__DIR__, 2) . '/bootstrap.php', true) . ';' .
				'FreshRSS_Context::systemConf()->db = ["type" => "sqlite"] + FreshRSS_Context::systemConf()->db;' .
				'Minz_Session::init("FreshRSS", volatile: true);' .
				'Minz_Translate::init("en");' .
				'FreshRSS_Context::initUser(' . var_export($this->username, true) . ');' .
				'$_SERVER["REQUEST_METHOD"] = "POST";' .
				'Minz_Request::_params(' . var_export($params, true) . ');' .
				'(new FreshRSS_category_Controller())->updateAction();';
			self::assertEmpty(shell_exec(escapeshellarg(PHP_BINARY) . ' -r ' . escapeshellarg($code)));
			self::assertSame($expected, $categoryDAO->searchById($id)?->attributeInt('position'));
		}
	}
}
