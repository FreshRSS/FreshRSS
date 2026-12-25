<?php
declare(strict_types=1);

use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

#[RunTestsInSeparateProcesses]
#[PreserveGlobalState(false)]
final class javascriptControllerTest extends \PHPUnit\Framework\TestCase {
	private string $username;

	#[\Override]
	protected function setUp(): void {
		FreshRSS_Context::initSystem();
		FreshRSS_Context::systemConf()->db = ['type' => 'sqlite'] + FreshRSS_Context::systemConf()->db;
		Minz_Session::init('FreshRSS', volatile: true);
		Minz_Translate::init(Minz_Translate::DEFAULT_LANGUAGE);
		$this->username = 'phpunit-javascript-' . bin2hex(random_bytes(4));
		self::assertTrue(FreshRSS_user_Controller::createUser($this->username, null, '', insertDefaultFeeds: false));
		FreshRSS_Context::initUser($this->username);
		FreshRSS_Context::systemConf()->auth_type = 'none';
		self::assertTrue(FreshRSS_Auth::giveAccess());
	}

	#[\Override]
	protected function tearDown(): void {
		recursive_unlink(USERS_PATH . '/' . $this->username);
	}

	public function testRefreshIsLimitedToTheCurrentCategory(): void {
		$categoryDAO = FreshRSS_Factory::createCategoryDao();
		$feedDAO = FreshRSS_Factory::createFeedDao();
		$feedIds = [];
		foreach (['Normal' => FreshRSS_Category::KIND_NORMAL, 'Dynamic' => FreshRSS_Category::KIND_DYNAMIC_OPML] as $name => $kind) {
			$categoryId = $categoryDAO->addCategory(['name' => $name, 'kind' => $kind]);
			self::assertIsInt($categoryId);
			$feed = new FreshRSS_Feed("https://example.net/{$name}.xml", validate: false);
			$feed->_categoryId($categoryId);
			$feedId = $feedDAO->addFeedObject($feed);
			self::assertIsInt($feedId);
			$feedIds[$categoryId] = $feedId;
		}
		$dynamicId = array_key_last($feedIds);

		foreach ($feedIds as $categoryId => $feedId) {
			Minz_Request::_params(['get' => 'c_' . $categoryId]);
			$controller = new FreshRSS_javascript_Controller();
			$controller->actualizeAction();
			$view = $controller->view();
			self::assertInstanceOf(FreshRSS_ViewJavascript::class, $view);
			self::assertSame([$feedId], array_keys($view->feeds));
			self::assertSame($categoryId === $dynamicId ? [$dynamicId] : [], array_keys($view->categories));
		}
	}
}
