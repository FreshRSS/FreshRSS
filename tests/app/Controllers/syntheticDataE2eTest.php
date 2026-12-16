<?php
declare(strict_types=1);

use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * End-to-end test using the SyntheticData core extension, self-consumed over HTTP by the same FreshRSS instance:
 * a dynamic OPML is served by FreshRSS itself, imported as a category,
 * its Atom feeds are refreshed into articles,
 * and the result is published through the public output of a shared user query.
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
	private $serverProcess = null;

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
			'&feeds=2&n=3&len=20');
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
		$refreshed = FreshRSS_category_Controller::refreshDynamicOpmls();
		self::assertSame(1, $refreshed['successes'] ?? -1);
		self::assertSame(0, $refreshed['errors'] ?? -1);

		// 4. Actualise the articles of the 2 synthetic Atom feeds, 3 articles each.
		[, , $nbNewArticles] = FreshRSS_feed_Controller::actualizeFeedsAndCommit();
		self::assertSame(6, $nbNewArticles);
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
		$rss = $this->fetch('/api/query.php?user=' . rawurlencode($this->username) . '&t=' . $token . '&f=rss');
		self::assertSame(6, substr_count($rss, '<item>'));
		self::assertSame(2, substr_count($rss, '#2</title>'), 'Each feed must contain the article #2');
		self::assertStringContainsString('<channel>', $rss);
	}

	/** Starts a loopback test server serving the real `/api/misc.php` and `/api/query.php` endpoints. */
	private function startServer(int $port): void {
		$this->serverPort = $port;
		$testPath = FRESHRSS_PATH;
		$router = tempnam(sys_get_temp_dir(), 'freshrss-router') ?: self::fail('Cannot create the router script');
		file_put_contents($router, <<<PHP
			<?php
			declare(strict_types=1);
			/* Test-only router: let the real FreshRSS public API endpoints bootstrap FreshRSS themselves. */
			\$_SERVER['PATH_INFO'] = '';
			switch (parse_url(\$_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH)) {
				case '/api/misc.php':
					require '{$testPath}/p/api/misc.php';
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
			'exec php -S 127.0.0.1:' . $port . ' -t ' . escapeshellarg(FRESHRSS_PATH) . ' ' . escapeshellarg($router),
			[1 => ['file', $this->serverLog, 'w'], 2 => ['file', $this->serverLog, 'a']],
			$pipes,
			FRESHRSS_PATH,
			array_merge(getenv(), ['DATA_PATH' => $this->serverDataPath, 'FRESHRSS_ENV' => 'silent']),
		);
		if (!is_resource($process)) {
			self::fail('Cannot start the test server: ' . $this->serverLogContent());
		}
		$this->serverProcess = $process;
	}

  /**
   * Fetches through the loopback server, re-trying while the server is starting.
   * @param non-empty-string $request
   */
	private function fetch(string $request): string {
		$url = 'http://127.0.0.1:' . $this->serverPort . $request;
		$deadline = microtime(true) + 8;
		while (microtime(true) < $deadline) {
			$fetched = FreshRSS_http_Util::httpGet($url, null, 'xml');	// Raw body, without the HTML post-processing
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
