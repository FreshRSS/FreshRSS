<?php
declare(strict_types=1);

use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

#[RunTestsInSeparateProcesses]
#[PreserveGlobalState(false)]
final class categoryControllerTest extends \PHPUnit\Framework\TestCase {
	private string $username;
	/** @var list<string> */
	private array $favicons = [];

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
		array_map('unlink', array_filter($this->favicons, 'file_exists'));
		recursive_unlink(USERS_PATH . '/' . $this->username);
	}

	private function addFeedWithCustomFavicon(string $url, bool $disallowDelete): string {
		$feedDAO = FreshRSS_Factory::createFeedDao();
		$feed = new FreshRSS_Feed($url, validate: false);
		$feed->_categoryId(FreshRSS_CategoryDAO::DEFAULTCATEGORYID);
		$feed = $feedDAO->searchById((int)$feedDAO->addFeedObject($feed));
		self::assertNotNull($feed);
		$values = [];
		$path = $feed->setCustomFavicon((string)file_get_contents(PUBLIC_PATH . '/favicon.ico'), values: $values, disallowDelete: $disallowDelete);
		self::assertIsString($path);
		self::assertFileExists($path);
		$this->favicons[] = $path;
		return $path;
	}

	public function testEmptyingCategoryDeletesCustomFavicons(): void {
		$deletable = $this->addFeedWithCustomFavicon('https://example.net/1.xml', disallowDelete: false);
		$protected = $this->addFeedWithCustomFavicon('https://example.net/2.xml', disallowDelete: true);

		// In another process, because the action ends with a redirection
		$code = 'require ' . var_export(dirname(__DIR__, 2) . '/bootstrap.php', true) . ';' .
			'FreshRSS_Context::systemConf()->db = ["type" => "sqlite"] + FreshRSS_Context::systemConf()->db;' .
			'Minz_Session::init("FreshRSS", volatile: true);' .
			'Minz_Translate::init("en");' .
			'FreshRSS_Context::initUser(' . var_export($this->username, true) . ');' .
			'$_SERVER["REQUEST_METHOD"] = "POST";' .
			'Minz_Request::_params(["id" => "' . FreshRSS_CategoryDAO::DEFAULTCATEGORYID . '"]);' .
			'(new FreshRSS_category_Controller())->emptyAction();';
		self::assertEmpty(shell_exec(escapeshellarg(PHP_BINARY) . ' -r ' . escapeshellarg($code)));

		self::assertSame([], FreshRSS_Factory::createFeedDao()->listByCategory(FreshRSS_CategoryDAO::DEFAULTCATEGORYID));
		self::assertFileDoesNotExist($deletable);
		self::assertFileExists($protected);
	}
}
