<?php
declare(strict_types=1);

use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

#[RunTestsInSeparateProcesses]
#[PreserveGlobalState(false)]
final class configureControllerTest extends \PHPUnit\Framework\TestCase {
	private string $username;

	#[\Override]
	protected function setUp(): void {
		FreshRSS_Context::initSystem();
		FreshRSS_Context::systemConf()->db = ['type' => 'sqlite'] + FreshRSS_Context::systemConf()->db;
		Minz_Session::init('FreshRSS', volatile: true);
		Minz_Translate::init(Minz_Translate::DEFAULT_LANGUAGE);
		$this->username = 'phpunit-configure-' . bin2hex(random_bytes(4));
		self::assertTrue(FreshRSS_user_Controller::createUser($this->username, null, '', insertDefaultFeeds: false));
		FreshRSS_Context::initUser($this->username);
	}

	#[\Override]
	protected function tearDown(): void {
		recursive_unlink(USERS_PATH . '/' . $this->username);
	}

	/** The form submitted by drag & drop contains only some fields of the queries */
	public function testReorderingUserQueriesKeepsAllTheirFields(): void {
		$query = ['search' => 'test', 'url' => 'https://example.net/', 'shareRss' => true];
		$notInForm = ['includeUserLabels' => true, 'excludeArticleTags' => true, 'userLabelPrefix' => 'label/',
			'description' => 'My description', 'imageUrl' => 'https://example.net/image.png'];
		$queries = [
			0 => ['name' => 'First'] + $query + $notInForm,
			1 => ['name' => 'Second'] + $query,
		];
		FreshRSS_Context::userConf()->queries = $queries;
		self::assertTrue(FreshRSS_Context::userConf()->save());

		// In another process, because the action ends with a redirection
		$params = ['queries' => [
			1 => ['name' => 'Second', 'shareRss' => '1', 'shareOpml' => '0'] + $query,
			0 => ['name' => 'First', 'shareRss' => '1', 'shareOpml' => '0'] + $query,
		]];
		$code = 'require ' . var_export(dirname(__DIR__, 2) . '/bootstrap.php', true) . ';' .
			'FreshRSS_Context::systemConf()->db = ["type" => "sqlite"] + FreshRSS_Context::systemConf()->db;' .
			'Minz_Session::init("FreshRSS", volatile: true);' .
			'Minz_Translate::init("en");' .
			'FreshRSS_Context::initUser(' . var_export($this->username, true) . ');' .
			'$_SERVER["REQUEST_METHOD"] = "POST";' .
			'Minz_Request::_params(' . var_export($params, true) . ');' .
			'(new FreshRSS_configure_Controller())->queriesAction();';
		self::assertEmpty(shell_exec(escapeshellarg(PHP_BINARY) . ' -r ' . escapeshellarg($code)));

		$saved = Minz_Configuration::load(USERS_PATH . '/' . $this->username . '/config.php')['queries'];
		self::assertSame(array_reverse($queries, preserve_keys: true), $saved);

		$bookmark = str_replace('queriesAction', 'bookmarkQueryAction', $code);
		$code = '$_GET = ["state" => "4"];' . $bookmark;
		self::assertEmpty(shell_exec(escapeshellarg(PHP_BINARY) . ' -r ' . escapeshellarg($code)));
		self::assertStringContainsString("'state' => 4,", (string)file_get_contents(USERS_PATH . '/' . $this->username . '/config.php'));

		$code = '$_GET = ["state" => ["8", "2"]];' . $bookmark;
		self::assertEmpty(shell_exec(escapeshellarg(PHP_BINARY) . ' -r ' . escapeshellarg($code)));
		self::assertStringContainsString("'state' => 10,", (string)file_get_contents(USERS_PATH . '/' . $this->username . '/config.php'));
	}

	public function testDeletingALabelRemovesItsUserQueries(): void {
		FreshRSS_Context::systemConf()->auth_type = 'none';
		self::assertTrue(FreshRSS_Auth::giveAccess());
		$tagId = FreshRSS_Factory::createTagDao()->addTag(['name' => 'My label']);
		self::assertIsInt($tagId);
		FreshRSS_Context::userConf()->queries = [
			1 => ['get' => 't_' . $tagId],
			3 => ['get' => 'a'],
		];

		$_SERVER['REQUEST_METHOD'] = 'POST';
		Minz_Request::_params(['id_tag' => (string)$tagId, 'ajax' => '1']);
		$controller = new FreshRSS_tag_Controller();
		$controller->firstAction();
		$controller->deleteAction();

		self::assertSame([3 => ['get' => 'a']], FreshRSS_Context::userConf()->queries);
	}

	public function testAddingALabelNamedLikeACategoryFails(): void {
		self::assertIsInt(FreshRSS_Factory::createCategoryDao()->addCategory(['name' => 'News']));
		// In another process, because the action ends with a redirection
		$params = ['name_tag' => 'News', 'id_entry' => '1', 'checked' => '1', 'ajax' => '1'];
		$code = 'require ' . var_export(dirname(__DIR__, 2) . '/bootstrap.php', true) . ';' .
			'FreshRSS_Context::systemConf()->db = ["type" => "sqlite"] + FreshRSS_Context::systemConf()->db;' .
			'FreshRSS_Context::systemConf()->auth_type = "none";' .
			'Minz_Session::init("FreshRSS", volatile: true);' .
			'FreshRSS_Context::initUser(' . var_export($this->username, true) . ');' .
			'FreshRSS_Auth::giveAccess();' .
			'$_SERVER["REQUEST_METHOD"] = "POST";' .
			'Minz_Request::_params(' . var_export($params, true) . ');' .
			'(new FreshRSS_tag_Controller())->tagEntryAction();';
		self::assertStringContainsString('<title>400</title>', (string)shell_exec(escapeshellarg(PHP_BINARY) . ' -r ' . escapeshellarg($code)));
	}

	public function testSharedQueryCanExcludeArticleTags(): void {
		FreshRSS_Context::systemConf()->api_enabled = true;
		$view = new FreshRSS_View();
		$view->_path('helpers/configure/query.phtml');
		$view->query = new FreshRSS_UserQuery(['shareRss' => true, 'token' => 'test'], [], []);
		self::assertStringContainsString('<input type="hidden" name="query[includeArticleTags]" value="0"', $view->renderToString());
	}
}
