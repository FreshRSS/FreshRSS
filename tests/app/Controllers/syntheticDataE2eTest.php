<?php
declare(strict_types=1);

use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * End-to-end test using the SyntheticData core extension, self-consumed over HTTP by the same FreshRSS instance:
 * a dynamic OPML is served by FreshRSS itself, imported as a category,
 * its Atom feeds are refreshed into articles,
 * and the result is published through the public output of a shared user query,
 * exported back as OPML, and served by a minimum set of the GReader and Fever APIs.
 */
#[RunTestsInSeparateProcesses]
#[PreserveGlobalState(false)]
final class syntheticDataE2eTest extends \PHPUnit\Framework\TestCase {
	private string $username = '';
	private string $serverBase = '';
	private int $serverPort = 0;
	private string $serverLog = '';
	private string $serverDataPath = '';
	/** @var resource|null */
	private $serverProcess;

	#[\Override]
	protected function setUp(): void {
		FreshRSS_Context::initSystem();
		Minz_Session::init('FreshRSS', volatile: true);
		Minz_Translate::init(Minz_Translate::DEFAULT_LANGUAGE);
		$this->username = 'phpunit-synthetic-e2e-' . bin2hex(random_bytes(4));
		self::assertTrue(FreshRSS_user_Controller::createUser($this->username, null, '', insertDefaultFeeds: false),
			'Cannot create the test user');
		FreshRSS_Context::initUser($this->username);
	}

	#[\Override]
	protected function tearDown(): void {
		$serverProcess = $this->serverProcess;
		if ($serverProcess !== null) {
			proc_terminate($serverProcess);
			proc_close($serverProcess);
			$this->serverProcess = null;
		}
		if ($this->serverDataPath !== '') {
			recursive_unlink($this->serverDataPath);
			$this->serverDataPath = '';
		}
		putenv('INTERNAL_HOST_ALLOWLIST');
		if ($this->username !== '') {
			recursive_unlink(USERS_PATH . '/' . $this->username);
		}
	}

	public function testSelfServedDynamicOpmlRefreshAndSharedUserQuery(): void {
		$port = 29000 + random_int(0, 1999);
		$this->serverBase = 'http://127.0.0.1:' . $port;
		// Authorise the loopback address for the HTTP self-access in both directions, like an admin would do
		putenv('INTERNAL_HOST_ALLOWLIST=127.0.0.1:' . $port);

		$this->startServer($port);
		// `httpGet` wraps `text/plain` responses in a `<pre class="text-plain">` block
		self::assertStringContainsString('Fake test data.', $this->fetch('/api/misc.php?ext=SyntheticData'));

		// 1. Generate a small synthetic dynamic OPML, self-addressed as in real deployments.
		$opml = $this->fetch('/api/misc.php?ext=SyntheticData&mode=opml&base=' . rawurlencode($this->serverBase) .
			'&feeds=2&n=3&len=20', type: 'opml');
		self::assertStringContainsString('<title>Synthetic</title>', $opml);
		self::assertStringContainsString('frss:opmlUrl', $opml);
		self::assertStringContainsString($this->serverBase . '/api/misc.php?ext=SyntheticData&mode=atom',
			html_entity_decode($opml));	// OPML attributes are XML-encoded

		// 2. Import it as a trusted dynamic OPML, as done for a local file imported in the Web UI.
		$importService = new FreshRSS_Import_Service();
		$importService->importOpml($opml, trusted_source: true);
		self::assertTrue($importService->lastStatus(), 'OPML import failed');
		FreshRSS_Context::initUser($this->username);	// Re-load categories after import

		$categories = array_values(array_filter(
			FreshRSS_Context::categories(),
			static fn(FreshRSS_Category $category): bool => $category->kind() === FreshRSS_Category::KIND_DYNAMIC_OPML,
		));
		self::assertCount(1, $categories);
		$category = $categories[0];
		self::assertCount(2, FreshRSS_Factory::createFeedDao()->listFeeds());

		// 3. Re-synchronise the dynamic OPML from its own address, as the usual feed update does.
		FreshRSS_Context::systemConf()->_attribute('refresh_delay', 0.1);
		$start = hrtime(true);
		$refreshed = FreshRSS_category_Controller::refreshDynamicOpmls();
		self::assertSame(1, $refreshed['successes'] ?? -1);
		self::assertSame(0, $refreshed['errors'] ?? -1);

		// 4. Actualise the articles of the 2 synthetic Atom feeds, 3 articles each.
		[, , $nbNewArticles] = FreshRSS_feed_Controller::actualizeFeedsAndCommit();
		self::assertSame(6, $nbNewArticles);
		self::assertGreaterThanOrEqual(200_000_000, hrtime(true) - $start, 'Two intervals between the OPML and the two feeds');
		FreshRSS_Context::systemConf()->_attribute('refresh_delay', 0);
		[, , $nbNewArticles] = FreshRSS_feed_Controller::actualizeFeedsAndCommit();
		self::assertSame(0, $nbNewArticles, 'Second refresh must go through HTTP 304 Not Modified');

		// 5. Publish a shared user query and check its public RSS output.
		$token = FreshRSS_UserQuery::generateToken('synthetic');
		$userConf = FreshRSS_Context::userConf();
		$queries = is_array($userConf->queries) ? $userConf->queries : [];
		$queries[] = [	// A whole-array assignment, as an append on the overloaded property would be lost
			'name' => 'Synthetic E2E',
			'get' => 'c_' . $category->id(),
			'token' => $token,
			'shareRss' => true,
		];
		$userConf->queries = $queries;
		self::assertTrue($userConf->save(), 'Cannot save the user query');
		$rss = $this->fetch('/api/query.php?user=' . rawurlencode($this->username) . '&t=' . $token . '&f=rss', type: 'xml');
		self::assertSame(6, substr_count($rss, '<item>'));
		self::assertSame(2, substr_count($rss, '#2</title>'), 'Each feed must contain the article #2');
		self::assertStringContainsString('<channel>', $rss);

		// 6. Export the same data as OPML, as done by the account export in the Web UI.
		$exportService = new FreshRSS_Export_Service($this->username);
		[$exportFilename, $exportFile] = $exportService->generateOpml();
		$exportedOpml = (string)file_get_contents($exportFile);
		unlink($exportFile);
		self::assertMatchesRegularExpression('/^feeds_[0-9]{4}-[0-9]{2}-[0-9]{2}\.opml\.xml$/', $exportFilename);
		$decodedExport = html_entity_decode($exportedOpml);	// OPML attributes are XML-encoded
		self::assertStringContainsString('<outline text="Synthetic"', $exportedOpml);	// The dynamic OPML category
		self::assertStringContainsString('frss:opmlUrl=', $exportedOpml);	// Private export keeps the dynamic OPML address
		self::assertSame(2, substr_count($decodedExport, 'text="Synthetic feed '));
		self::assertSame(3, substr_count($decodedExport, 'ext=SyntheticData&mode='));	// 2 Atom feeds plus the dynamic OPML address

		// 7. Test a minimum set of the GReader API over HTTP, as a mobile client would.
		$apiPassword = 'API password ' . $this->username;
		FreshRSS_Context::userConf()->apiPasswordHash = FreshRSS_password_Util::hash($apiPassword);
		self::assertTrue(FreshRSS_Context::userConf()->save(), 'Cannot save the API password');

		$clientLogin = $this->fetch('/api/greader.php/accounts/ClientLogin', type: 'text', curlOptions: [
			CURLOPT_POST => true,
			CURLOPT_POSTFIELDS => http_build_query(['Email' => $this->username, 'Passwd' => $apiPassword]),
		]);
		$auth = '';
		foreach (explode("\n", $clientLogin) as $line) {
			[$key, $value] = array_pad(explode('=', trim($line), 2), 2, '');
			if ($key === 'Auth') {
				// The auth string is salted with the private salt of the test server, so can only be obtained through ClientLogin
				$auth = $value;
			}
		}
		self::assertStringStartsWith($this->username . '/', $auth);
		self::assertSame(["SID=$auth", 'LSID=null', "Auth=$auth"], explode("\n", $clientLogin), 'Exactly the three expected lines');

		$headers = ['Authorization: GoogleLogin auth=' . $auth];
		$userInfo = json_decode($this->fetch('/api/greader.php/reader/api/0/user-info', type: 'json', curlOptions: [CURLOPT_HTTPHEADER => $headers]),
			true, 8, JSON_THROW_ON_ERROR);
		self::assertIsArray($userInfo);
		$userId = $userInfo['userId'] ?? '';
		self::assertIsString($userId);
		self::assertSame($this->username, $userId);

		$subscriptions = $this->fetch('/api/greader.php/reader/api/0/subscription/list?output=json', type: 'json', curlOptions: [CURLOPT_HTTPHEADER => $headers]);
		self::assertSame(1, substr_count($subscriptions, '"subscriptions":['));
		self::assertSame(2, substr_count($subscriptions, '"label":"Synthetic"'), 'One subscription per synthetic feed');
		self::assertSame(2, substr_count($subscriptions, '"title":"Synthetic feed '));
		self::assertSame(2, substr_count($subscriptions, 'ext=SyntheticData&mode=atom&seed=1&feed='));

		$unreadCounts = json_decode($this->fetch('/api/greader.php/reader/api/0/unread-count?output=json',
			type: 'json', curlOptions: [CURLOPT_HTTPHEADER => $headers]),
			true, 8, JSON_THROW_ON_ERROR);
		self::assertIsArray($unreadCounts);
		$max = $unreadCounts['max'] ?? -1;
		self::assertIsInt($max);
		self::assertSame(6, $max);

		$itemsIds = '/api/greader.php/reader/api/0/stream/items/ids?output=json&s=user/-/state/com.google/reading-list';
		self::assertSame(6, substr_count($this->fetch($itemsIds . '&ot=1&nt=4102444800', type: 'json', curlOptions: [CURLOPT_HTTPHEADER => $headers]), '"id"'));
		self::assertSame(0, substr_count($this->fetch($itemsIds . '&ot=1&nt=2', type: 'json', curlOptions: [CURLOPT_HTTPHEADER => $headers]), '"id"'),
			'`ot` and `nt` must be combined with AND');
		$entryDAO = FreshRSS_Factory::createEntryDao();
		self::assertSame(1, $entryDAO->markFavorite($entryDAO->listIdsWhere(limit: 1) ?? []));
		$state = 'user/-/state/com.google/';
		foreach (["xt={$state}starred" => 5, "it={$state}starred&xt={$state}read" => 1, "it={$state}starred&xt={$state}unread" => 0] as $filter => $expected) {
			self::assertSame($expected, substr_count($this->fetch($itemsIds . '&' . $filter,
				type: 'json', curlOptions: [CURLOPT_HTTPHEADER => $headers]), '"id"'), $filter);
		}

		$apiToken = trim($this->fetch('/api/greader.php/reader/api/0/token', type: 'text', curlOptions: [CURLOPT_HTTPHEADER => $headers]));
		self::assertNotFalse(FreshRSS_Factory::createTagDao()->addTag(['name' => 'Later']));
		foreach (['Synthetic' => 'Later', 'Later' => 'Synthetic'] as $source => $target) {
			$renamed = FreshRSS_http_Util::httpGet($this->serverBase . '/api/greader.php/reader/api/0/rename-tag', null, 'text', [], [
				CURLOPT_HTTPHEADER => $headers,
				CURLOPT_POST => true,
				CURLOPT_POSTFIELDS => http_build_query(['T' => $apiToken, 's' => 'user/-/label/' . $source, 'dest' => 'user/-/label/' . $target]),
			]);
			self::assertSame(400, $renamed['status'], 'A refused rename must not answer OK');
		}

		$entryId = FreshRSS_Factory::createEntryDao()->listIdsWhere()[0] ?? '';
		foreach (['a' => 1, 'r' => 0] as $action => $expectedEntries) {
			$this->fetch('/api/greader.php/reader/api/0/edit-tag', type: 'text', curlOptions: [
				CURLOPT_HTTPHEADER => $headers,
				CURLOPT_POST => true,
				CURLOPT_POSTFIELDS => http_build_query(['T' => $apiToken, 'i' => $entryId, $action => 'user/' . $this->username . '/label/User/Prefix']),
			]);
			$tag = FreshRSS_Factory::createTagDao()->searchByName('User/Prefix');
			self::assertNotNull($tag);
			self::assertSame($expectedEntries, FreshRSS_Factory::createTagDao()->countEntries($tag->id()));
			$labelled = $this->fetch('/api/greader.php/reader/api/0/stream/contents/user/' . $this->username . '/label/User%2FPrefix',
				type: 'json', curlOptions: [CURLOPT_HTTPHEADER => $headers]);
			self::assertSame($expectedEntries, substr_count($labelled, '"timestampUsec"'));
			$labelled = $this->fetch('/api/greader.php/reader/api/0/stream/contents?s=user/-/label/User%2FPrefix',
				type: 'json', curlOptions: [CURLOPT_HTTPHEADER => $headers]);
			self::assertSame($expectedEntries, substr_count($labelled, '"timestampUsec"'), 'BazQux stream ID query form');
		}

		$feedDAO = FreshRSS_Factory::createFeedDao();
		$feedId = (int)array_key_first($feedDAO->listFeeds());
		self::assertSame($category->id(), $feedDAO->searchById($feedId)?->categoryId());
		foreach (['user/' . $this->username . '/label/Synthetic', 'user/-/label/Synthetic'] as $remove) {
			$this->fetch('/api/greader.php/reader/api/0/subscription/edit', type: 'text', curlOptions: [
				CURLOPT_HTTPHEADER => $headers,
				CURLOPT_POST => true,
				CURLOPT_POSTFIELDS => http_build_query(['T' => $apiToken, 'ac' => 'edit', 's' => 'feed/' . $feedId, 'r' => $remove]),
			]);
			self::assertSame(FreshRSS_CategoryDAO::DEFAULTCATEGORYID, $feedDAO->searchById($feedId)?->categoryId(), $remove);
			self::assertTrue($feedDAO->updateFeed($feedId, ['category' => $category->id()]), 'Reset the feed category');
		}

		$feedUrl = $this->serverBase . '/api/misc.php?ext=SyntheticData&mode=atom&feed=3';
		$quickadd = json_decode($this->fetch('/api/greader.php/reader/api/0/subscription/quickadd', type: 'json', curlOptions: [
			CURLOPT_HTTPHEADER => $headers,
			CURLOPT_POST => true,
			CURLOPT_POSTFIELDS => http_build_query(['quickadd' => $feedUrl]),
		]), true, 8, JSON_THROW_ON_ERROR);
		self::assertIsArray($quickadd);
		self::assertSame($feedUrl, $quickadd['query'] ?? null);

		$labels = ['Temp A', 'Temp B'];
		$queries = [];
		foreach ($labels as $label) {
			$labelId = FreshRSS_Factory::createTagDao()->addTag(['name' => $label]);
			self::assertNotFalse($labelId);
			$queries[] = ['get' => 't_' . $labelId];
		}
		$tempCategoryId = FreshRSS_Factory::createCategoryDao()->addCategory(['name' => 'Temp C']);
		self::assertNotFalse($tempCategoryId);
		$queries[] = ['get' => 'c_' . $tempCategoryId];
		$queries[] = ['get' => 'a'];
		FreshRSS_Context::userConf()->queries = $queries;
		self::assertTrue(FreshRSS_Context::userConf()->save());
		$disabled = FreshRSS_http_Util::httpGet($this->serverBase . '/api/greader.php/reader/api/0/disable-tag', null, 'text', [], [
			CURLOPT_HTTPHEADER => $headers,
			CURLOPT_POST => true,
			CURLOPT_POSTFIELDS => http_build_query(['T' => $apiToken]) . '&s=user/-/label/Temp%20A&s=user/-/label/Temp%20B&s=user/-/label/Temp%20C',
		]);
		self::assertSame(200, $disabled['status']);
		foreach ($labels as $label) {
			self::assertNull(FreshRSS_Factory::createTagDao()->searchByName($label), 'Every disabled label must be deleted');
		}
		FreshRSS_Context::initUser($this->username);
		self::assertSame([3 => ['get' => 'a']], FreshRSS_Context::userConf()->queries, 'Related user queries must be deleted');

		// 8. Test a minimum set of the Fever API. Only the Fever group 0 means all articles.
		$feverKey = md5($this->username . ':' . $apiPassword);
		FreshRSS_Context::userConf()->feverKey = $feverKey;
		self::assertTrue(FreshRSS_Context::userConf()->save(), 'Cannot save the user configuration');
		mkdir($this->serverDataPath . '/fever');
		// The key file must be in the data path of the test server, like the one managed by FreshRSS_fever_Util in production
		file_put_contents($this->serverDataPath . '/fever/.key-' . sha1('Test salt for SyntheticData E2E') . "-{$feverKey}.txt", $this->username);

		$fever = fn(string $fields): array => (array)json_decode($this->fetch('/api/fever.php?api', type: 'json', curlOptions: [
			CURLOPT_POST => true,
			CURLOPT_POSTFIELDS => "api_key={$feverKey}&{$fields}",
		]), true, 8, JSON_THROW_ON_ERROR);
		$feverUnread = static fn(string $fields): mixed => $fever($fields)['unread_item_ids'] ?? null;
		$unread = $feverUnread('unread_item_ids');
		self::assertNotEmpty($unread);
		foreach (['&id=-1' => $unread, '' => $unread, '&with_ids=1,2' => $unread, '&id=0' => ''] as $id => $expected) {
			self::assertSame($expected, $feverUnread('mark=group&as=read' . $id), $id);
		}

		$emptyId = FreshRSS_Factory::createCategoryDao()->addCategory(['name' => 'Empty']);
		foreach (['' => true, '&group_ids=0' => true, "&group_ids={$emptyId}" => false, '&group_ids=999' => false, '&feed_ids=a' => false] as $filter => $expected) {
			self::assertSame($expected, !empty($fever('items' . $filter)['items']), $filter);
		}

		$feedDAO = FreshRSS_Factory::createFeedDao();
		$hiddenId = (int)array_key_first($feedDAO->listFeeds());
		self::assertTrue($feedDAO->updateFeed($hiddenId, ['priority' => FreshRSS_Feed::PRIORITY_HIDDEN]));
		$fetched = $fever('items&since_id=0');
		$feedIds = array_column((array)($fetched['items'] ?? []), 'feed_id');
		self::assertNotEmpty($feedIds);
		self::assertNotContains($hiddenId, $feedIds, 'Hidden feeds are not listed in `feeds`, so neither must be their items');
		self::assertSame(count($feedIds), $fetched['total_items'] ?? null);
	}

	/** Starts a loopback test server serving the real `/api/greader.php`, `/api/fever.php`, `/api/misc.php`, and `/api/query.php` endpoints. */
	private function startServer(int $port): void {
		$this->serverPort = $port;
		$testPath = FRESHRSS_PATH;
		$router = tempnam(sys_get_temp_dir(), 'freshrss-router') ?: self::fail('Cannot create the router script');
		file_put_contents($router, <<<PHP
			<?php
			declare(strict_types=1);
			/* Test-only router: let the real FreshRSS public API endpoints bootstrap FreshRSS themselves. */
			\$_SERVER['PATH_INFO'] = '';
			\$apiPath = (string)parse_url(\$_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
			if (str_starts_with(\$apiPath, '/api/greader.php')) {
				try {
					\$_SERVER['PATH_INFO'] = \$apiPath;	// The GReader API relies on sub-paths, e.g. /api/greader.php/reader/api/0/user-info
					require '{$testPath}/p/api/greader.php';
				} catch (Throwable \$t) {
					header('HTTP/1.1 500 Internal Server Error', true, 500);
					header('Content-Type: text/plain; charset=UTF-8');
					echo \$t::class . ': ' . \$t->getMessage() . PHP_EOL . \$t->getTraceAsString();
					exit(1);
				}
			}
			switch (\$apiPath) {
				case '/api/misc.php':
					require '{$testPath}/p/api/misc.php';
					break;
				case '/api/fever.php':
					require '{$testPath}/p/api/fever.php';
					break;
				case '/api/query.php':
					require '{$testPath}/p/api/query.php';
					break;
				default:
					return false;
			}
			PHP);
		$serverDataPath = sys_get_temp_dir() . '/freshrss-e2e-data-' . bin2hex(random_bytes(4));
		self::assertTrue(mkdir($serverDataPath . '/cache', 0700, true), 'Cannot create the test data directory');
		self::assertTrue(mkdir($serverDataPath . '/users/_', 0770, true), 'Cannot create the test users directory');
		$configuration = [
			'db' => ['type' => 'sqlite'],
			'api_enabled' => true,
			'extensions_enabled' => ['SyntheticData' => true],
			'salt' => 'Test salt for SyntheticData E2E',
			'base_url' => $this->serverBase,
			'internal_host_allowlist' => ['127.0.0.1:' . $port],
		];
		file_put_contents($serverDataPath . '/config.php',
			'<?php return ' . var_export($configuration, true) . ';');
		self::assertTrue(symlink(USERS_PATH . '/' . $this->username, $serverDataPath . '/users/' . $this->username),
			'Cannot link the test user');
		$this->serverDataPath = $serverDataPath;
		$serverLog = tempnam(sys_get_temp_dir(), 'freshrss-server') ?: self::fail('Cannot create the server log');
		$this->serverLog = $serverLog;
		$process = proc_open(
			// NB: opcache.enable=0 because opcache_invalidate() only affects the current process
			'exec php -d opcache.enable=0 -S 127.0.0.1:' . $port . ' -t ' . escapeshellarg(FRESHRSS_PATH) . ' ' . escapeshellarg($router),
			[1 => ['file', $this->serverLog, 'w'], 2 => ['file', $this->serverLog, 'a']],
			$pipes,
			FRESHRSS_PATH,
			// NB: PHP_CLI_SERVER_WORKERS > 1 needed for concurrent requests (e.g. download RSS and use API simultaneously)
			array_merge(getenv(), ['DATA_PATH' => $this->serverDataPath, 'FRESHRSS_ENV' => 'silent', 'PHP_CLI_SERVER_WORKERS' => '2']),
		);
		if (!is_resource($process)) {
			self::fail('Cannot start the test server: ' . $this->serverLogContent());
		}
		$this->serverProcess = $process;
	}

	/**
	 * Fetches through the loopback server, re-trying while the server is starting.
	 * @param non-empty-string $request
	 * @param string $type {json,opml,text,xml} Fetch type, selecting the Accept header and the encoding post-processing
	 * @param array<int,mixed> $curlOptions cURL options, e.g. for a POST request or an Authorization header
	 */
	private function fetch(string $request, string $type = 'text', array $curlOptions = []): string {
		$url = 'http://127.0.0.1:' . $this->serverPort . $request;
		$deadline = microtime(true) + 8;
		while (microtime(true) < $deadline) {
			$fetched = FreshRSS_http_Util::httpGet($url, null, $type, [], $curlOptions);
			if (!$fetched['fail'] && $fetched['status'] === 200) {
				return $fetched['body'];
			}
			usleep(100_000);
		}
		self::fail('Loopback request failed: ' . $url . PHP_EOL . $this->serverLogContent());
	}

	private function serverLogContent(): string {
		return (string)@file_get_contents($this->serverLog);
	}
}
