<?php
declare(strict_types=1);

use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

#[RunTestsInSeparateProcesses]
#[PreserveGlobalState(false)]
final class entryControllerTest extends \PHPUnit\Framework\TestCase {
	private string $username;

	#[\Override]
	protected function setUp(): void {
		FreshRSS_Context::initSystem();
		FreshRSS_Context::systemConf()->db = ['type' => 'sqlite'] + FreshRSS_Context::systemConf()->db;
		Minz_Session::init('FreshRSS', volatile: true);
		Minz_Translate::init(Minz_Translate::DEFAULT_LANGUAGE);
		$this->username = 'phpunit-entry-' . bin2hex(random_bytes(4));
		self::assertTrue(FreshRSS_user_Controller::createUser($this->username, null, '', insertDefaultFeeds: false));
		FreshRSS_Context::initUser($this->username);
	}

	#[\Override]
	protected function tearDown(): void {
		recursive_unlink(USERS_PATH . '/' . $this->username);
	}

	/**
	 * @param array<string,mixed> $params
	 * @return array<mixed,mixed>
	 */
	private function runReadAction(array $params): array {
		$code = 'require ' . var_export(dirname(__DIR__, 2) . '/bootstrap.php', true) . ';' .
			'FreshRSS_Context::systemConf()->db = ["type" => "sqlite"] + FreshRSS_Context::systemConf()->db;' .
			'Minz_Session::init("FreshRSS", volatile: true);' .
			'Minz_Translate::init("en");' .
			'FreshRSS_Context::initUser(' . var_export($this->username, true) . ');' .
			'$_SERVER["REQUEST_METHOD"] = "POST";' .
			'Minz_Request::_params(' . var_export($params, true) . ');' .
			'register_shutdown_function(static function (): void { echo json_encode(Minz_Request::originalRequest()); });' .
			'(new FreshRSS_entry_Controller())->readAction();';
		$out = shell_exec(escapeshellarg(PHP_BINARY) . ' -r ' . escapeshellarg($code));
		self::assertIsString($out);
		$decoded = json_decode($out, true);
		self::assertIsArray($decoded, 'Unexpected output: ' . $out);
		return $decoded;
	}

	private function addFeed(int $categoryId, string $name, string $url, int $priority = FreshRSS_Feed::PRIORITY_MAIN_STREAM): int {
		$feedDAO = FreshRSS_Factory::createFeedDao();
		$feedId = $feedDAO->addFeed([
			'url' => $url,
			'kind' => FreshRSS_Feed::KIND_RSS,
			'category' => $categoryId,
			'name' => $name,
			'website' => 'https://example.net/',
			'description' => '',
			'lastUpdate' => 0,
			'priority' => $priority,
			'pathEntries' => '',
			'httpAuth' => '',
			'error' => 0,
			'ttl' => FreshRSS_Feed::TTL_DEFAULT,
			'attributes' => [],
		]);
		self::assertIsInt($feedId);
		return $feedId;
	}

	private function addEntry(int $feedId, string $guid, int $date, string $id, int $isFavorite = 0): void {
		$entryDAO = FreshRSS_Factory::createEntryDao();
		$ok = $entryDAO->addEntry([
			'id' => $id,
			'guid' => $guid,
			'title' => $guid,
			'author' => '',
			'content' => 'Body',
			'link' => 'https://example.net/' . $guid,
			'date' => $date,
			'lastSeen' => $date,
			'hash' => md5($guid),
			'is_read' => 0,
			'is_favorite' => $isFavorite,
			'id_feed' => $feedId,
			'tags' => '',
		], useTmpTable: false);
		self::assertTrue($ok);
	}

	public function testMarkOlderThanOneDayStaysInCategoryWhenUnreadRemain(): void {
		$catDAO = FreshRSS_Factory::createCategoryDao();
		$feedDAO = FreshRSS_Factory::createFeedDao();

		$cat1 = $catDAO->addCategory(['name' => 'Cat 1']);
		$cat2 = $catDAO->addCategory(['name' => 'Cat 2']);
		self::assertIsInt($cat1);
		self::assertIsInt($cat2);

		$feed1 = $this->addFeed($cat1, 'Feed 1', 'https://example.net/f1.xml');
		$feed2 = $this->addFeed($cat2, 'Feed 2', 'https://example.net/f2.xml');

		$today = strtotime('today');
		self::assertIsInt($today);
		$oldDate = $today - 172800;
		$newDate = $today + 3600;

		$this->addEntry($feed1, 'old-1', $oldDate, $oldDate . '000001');
		$this->addEntry($feed1, 'new-1', $newDate, $newDate . '000001');
		$this->addEntry($feed2, 'cat2-1', $newDate, $newDate . '000002');
		$feedDAO->updateCachedValues($feed1);
		$feedDAO->updateCachedValues($feed2);

		$redirect = $this->runReadAction([
			'get' => 'c_' . $cat1,
			'nextGet' => 'c_' . $cat2,
			'idMax' => $newDate . '999999',
			'maxPubDate' => (string)$today,
		]);
		$params = is_array($redirect['params'] ?? null) ? $redirect['params'] : [];
		self::assertSame('c_' . $cat1, $params['get'] ?? null);

		$redirectAll = $this->runReadAction([
			'get' => 'c_' . $cat1,
			'nextGet' => 'c_' . $cat2,
			'idMax' => $newDate . '999999',
		]);
		$paramsAll = is_array($redirectAll['params'] ?? null) ? $redirectAll['params'] : [];
		self::assertSame('c_' . $cat2, $paramsAll['get'] ?? null);
	}

	public function testMarkOlderThanOneDayStaysInFeedWhenUnreadRemain(): void {
		$catDAO = FreshRSS_Factory::createCategoryDao();
		$feedDAO = FreshRSS_Factory::createFeedDao();

		$cat1 = $catDAO->addCategory(['name' => 'Cat 1']);
		self::assertIsInt($cat1);

		$feed1 = $this->addFeed($cat1, 'Feed 1', 'https://example.net/f1.xml');
		$feed2 = $this->addFeed($cat1, 'Feed 2', 'https://example.net/f2.xml');

		$today = strtotime('today');
		self::assertIsInt($today);
		$oldDate = $today - 172800;
		$newDate = $today + 3600;

		$this->addEntry($feed1, 'old-1', $oldDate, $oldDate . '000001');
		$this->addEntry($feed1, 'new-1', $newDate, $newDate . '000001');
		$this->addEntry($feed2, 'feed2-1', $newDate, $newDate . '000002');
		$feedDAO->updateCachedValues($feed1);
		$feedDAO->updateCachedValues($feed2);

		$redirect = $this->runReadAction([
			'get' => 'f_' . $feed1,
			'nextGet' => 'f_' . $feed2,
			'idMax' => $today . '000000',
		]);
		$params = is_array($redirect['params'] ?? null) ? $redirect['params'] : [];
		self::assertSame('f_' . $feed1, $params['get'] ?? null);

		$redirectAll = $this->runReadAction([
			'get' => 'f_' . $feed1,
			'nextGet' => 'f_' . $feed2,
			'idMax' => $newDate . '999999',
		]);
		$paramsAll = is_array($redirectAll['params'] ?? null) ? $redirectAll['params'] : [];
		self::assertSame('f_' . $feed2, $paramsAll['get'] ?? null);
	}

	public function testMarkOlderThanOneDayStaysInTagWhenUnreadRemain(): void {
		$catDAO = FreshRSS_Factory::createCategoryDao();
		$feedDAO = FreshRSS_Factory::createFeedDao();
		$tagDAO = FreshRSS_Factory::createTagDao();

		$cat1 = $catDAO->addCategory(['name' => 'Cat 1']);
		self::assertIsInt($cat1);
		$feed1 = $this->addFeed($cat1, 'Feed 1', 'https://example.net/f1.xml');

		$tag1 = $tagDAO->addTag(['name' => 'Tag 1']);
		$tag2 = $tagDAO->addTag(['name' => 'Tag 2']);
		self::assertIsInt($tag1);
		self::assertIsInt($tag2);

		$today = strtotime('today');
		self::assertIsInt($today);
		$oldDate = $today - 172800;
		$newDate = $today + 3600;

		$oldId = $oldDate . '000001';
		$newId = $newDate . '000001';
		$tag2Id = $newDate . '000002';

		$this->addEntry($feed1, 'old-1', $oldDate, $oldId);
		$this->addEntry($feed1, 'new-1', $newDate, $newId);
		$this->addEntry($feed1, 'tag2-1', $newDate, $tag2Id);
		$tagDAO->tagEntry($tag1, $oldId, true);
		$tagDAO->tagEntry($tag1, $newId, true);
		$tagDAO->tagEntry($tag2, $tag2Id, true);
		$feedDAO->updateCachedValues($feed1);

		$redirect = $this->runReadAction([
			'get' => 't_' . $tag1,
			'nextGet' => 'a',
			'idMax' => $newDate . '999999',
			'maxPubDate' => (string)$today,
		]);
		$params = is_array($redirect['params'] ?? null) ? $redirect['params'] : [];
		self::assertSame('t_' . $tag1, $params['get'] ?? null);

		$redirectAll = $this->runReadAction([
			'get' => 't_' . $tag1,
			'nextGet' => 'a',
			'idMax' => $newDate . '999999',
		]);
		$paramsAll = is_array($redirectAll['params'] ?? null) ? $redirectAll['params'] : [];
		self::assertSame('t_' . $tag2, $paramsAll['get'] ?? null);
	}

	public function testMarkAllReadWithStarredFilterJumpsWhenOnlyUnstarredUnreadRemain(): void {
		$catDAO = FreshRSS_Factory::createCategoryDao();
		$feedDAO = FreshRSS_Factory::createFeedDao();

		$cat1 = $catDAO->addCategory(['name' => 'Cat 1']);
		self::assertIsInt($cat1);

		$feedA = $this->addFeed($cat1, 'Feed A', 'https://example.net/fa.xml');
		$feedB = $this->addFeed($cat1, 'Feed B', 'https://example.net/fb.xml');

		$today = strtotime('today');
		self::assertIsInt($today);
		$newDate = $today + 3600;

		$this->addEntry($feedA, 'a-starred', $newDate, $newDate . '000001', isFavorite: 1);
		$this->addEntry($feedA, 'a-unstarred', $newDate, $newDate . '000002', isFavorite: 0);
		$this->addEntry($feedB, 'b-starred', $newDate, $newDate . '000003', isFavorite: 1);
		$feedDAO->updateCachedValues($feedA);
		$feedDAO->updateCachedValues($feedB);

		$redirect = $this->runReadAction([
			'get' => 'f_' . $feedA,
			'nextGet' => 'f_' . $feedB,
			'idMax' => $newDate . '999999',
			'state' => (string)(FreshRSS_Entry::STATE_NOT_READ | FreshRSS_Entry::STATE_FAVORITE),
		]);
		$params = is_array($redirect['params'] ?? null) ? $redirect['params'] : [];
		self::assertSame('f_' . $feedB, $params['get'] ?? null);
	}

	public function testMarkAllReadInCategoryJumpsWhenOnlyImportantUnreadRemain(): void {
		$catDAO = FreshRSS_Factory::createCategoryDao();
		$feedDAO = FreshRSS_Factory::createFeedDao();

		$catA = $catDAO->addCategory(['name' => 'Cat A']);
		$catB = $catDAO->addCategory(['name' => 'Cat B']);
		self::assertIsInt($catA);
		self::assertIsInt($catB);

		$ordinaryFeed = $this->addFeed($catA, 'Ordinary', 'https://example.net/ord.xml', FreshRSS_Feed::PRIORITY_MAIN_STREAM);
		$importantFeed = $this->addFeed($catA, 'Important', 'https://example.net/imp.xml', FreshRSS_Feed::PRIORITY_IMPORTANT);
		$catBFeed = $this->addFeed($catB, 'Cat B Feed', 'https://example.net/b.xml', FreshRSS_Feed::PRIORITY_MAIN_STREAM);

		$today = strtotime('today');
		self::assertIsInt($today);
		$newDate = $today + 3600;

		$this->addEntry($ordinaryFeed, 'ord-1', $newDate, $newDate . '000001');
		$this->addEntry($importantFeed, 'imp-1', $newDate, $newDate . '000002');
		$this->addEntry($catBFeed, 'b-1', $newDate, $newDate . '000003');
		$feedDAO->updateCachedValues($ordinaryFeed);
		$feedDAO->updateCachedValues($importantFeed);
		$feedDAO->updateCachedValues($catBFeed);

		$redirect = $this->runReadAction([
			'get' => 'c_' . $catA,
			'nextGet' => 'c_' . $catB,
			'idMax' => $newDate . '999999',
		]);
		$params = is_array($redirect['params'] ?? null) ? $redirect['params'] : [];
		self::assertSame('c_' . $catB, $params['get'] ?? null);
	}
}
