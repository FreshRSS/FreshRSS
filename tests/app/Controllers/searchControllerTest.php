<?php
declare(strict_types=1);

use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

#[RunTestsInSeparateProcesses]
#[PreserveGlobalState(false)]
final class searchControllerTest extends \PHPUnit\Framework\TestCase {
	private string $username = '';

	#[\Override]
	protected function tearDown(): void {
		if ($this->username !== '') {
			recursive_unlink(USERS_PATH . '/' . $this->username);
		}
	}

	public function testUnitsOfPastPeriods(): void {
		self::assertSame('date:P3M pubdate:P3M mdate:P3M userdate:P3M', self::submitPastPeriod(3, 'M'));
		self::assertSame('date:PT5H pubdate:PT5H mdate:PT5H userdate:PT5H', self::submitPastPeriod(5, 'H'));
	}

	public function testSpecialCharacters(): void {
		self::assertSame('intitle:"Don\'t stop" author:AT&T', self::submit(['title' => "Don't stop", 'authors' => 'AT&T']));
		self::assertSame('("search:News OR Neutral" OR "Other news")', self::submit(['free_text' => "search:News OR Neutral\nOther news"]));
		// \u{3000} is full-width space character
		self::assertSame("intitle:\"猫\u{3000}犬\"", self::submit(['title' => "猫\u{3000}犬"]));
	}

	/** Full scenario: form submission, query parsing, SQL retrieval from the database */
	public function testDatabaseSearch(): void {
		FreshRSS_Context::initSystem();
		FreshRSS_Context::systemConf()->db = ['type' => 'sqlite'] + FreshRSS_Context::systemConf()->db;
		Minz_Session::init('FreshRSS', volatile: true);
		Minz_Translate::init(Minz_Translate::DEFAULT_LANGUAGE);
		$this->username = 'phpunit-search-e2e-' . bin2hex(random_bytes(4));
		self::assertTrue(FreshRSS_user_Controller::createUser($this->username, null, '', insertDefaultFeeds: false));
		FreshRSS_Context::initUser($this->username);

		$feed = new FreshRSS_Feed('https://example.net/news.xml', validate: false);
		$feed->_categoryId(1);
		$feedId = FreshRSS_Factory::createFeedDao()->addFeedObject($feed);
		self::assertIsInt($feedId);

		$xml = <<<XML
			<feed xmlns="http://www.w3.org/2005/Atom">
				<id>https://example.net/news.xml</id>
				<title>News</title>
				<entry>
					<id>1</id>
					<title>a &lt;&amp;&gt;'(#: /-! x y&quot;z</title>
					<author><name>a &lt;&amp;&gt;'(#: /-! x y&quot;z</name></author>
					<link rel="alternate" href="https://example.net/1?a=%3C%26%3E%27%28%29%23%3A/-%21%22"/>
					<content type="html">a &lt;&amp;&gt;'(#: /-! x y&quot;z</content>
					<category term="t &lt;&amp;&gt;'(#: /-!"/>
					<category term="t y&quot;z"/>
					<published>2026-12-25T10:00:00Z</published>
				</entry>
				<entry>
					<id>2</id>
					<title>Other news</title>
					<author><name>John Doe</name></author>
					<link href="https://example.net/2"/>
					<published>2026-12-25T11:00:00Z</published>
				</entry>
			</feed>
			XML;
		$simplePie = new FreshRSS_SimplePieCustom();
		$simplePie->enable_cache(false);
		$simplePie->set_raw_data($xml);
		self::assertTrue($simplePie->init());
		FreshRSS_feed_Controller::actualizeFeedsAndCommit($feedId, simplePiePush: $simplePie);

		// A single fielded search cannot represent a value containing both ' and ", as the double quote cannot match the HTML-encoded columns
		$specialChars = 'a <&>\'(#: /-!';
		$query = self::submit([
			'free_text' => $specialChars,
			'title' => $specialChars,
			'content' => $specialChars,
			'url' => '%3C%26%3E%27%28%29%23%3A/-%21%22',
			'authors' => $specialChars,
			'tags' => 't <&>\'(#: /-!',
		]);
		self::assertSame(<<<'QUERY'
			"a <&>'(#: /-!" intitle:"a <&>'(#: /-!" intext:"a <&>'(#: /-!" inurl:%3C%26%3E%27%28%29%23%3A/-%21%22 author:"a <&>'(#: /-!" #"t <&>'(#: /-!"
			QUERY, $query);

		$filters = new FreshRSS_BooleanSearch($query);
		$entries = iterator_to_array(FreshRSS_Factory::createEntryDao()->listWhere(filters: $filters, limit: 2));
		self::assertCount(1, $entries);
		self::assertSame("a &lt;&amp;&gt;'(#: /-! x y&quot;z", $entries[0]->title());

		// The double quote is stored unencoded in the content, so it cannot apply to the title, authors, and tags
		$query = self::submit(['free_text' => 'x y"z', 'content' => 'x y"z']);
		self::assertSame("'x y\"z' intext:'x y\"z'", $query);

		$filters = new FreshRSS_BooleanSearch($query);
		$entries = iterator_to_array(FreshRSS_Factory::createEntryDao()->listWhere(filters: $filters, limit: 2));
		self::assertCount(1, $entries);

		// Each line matches a different entry, so a broken parsing side would return only one result
		$query = self::submit(['title' => $specialChars . "\nOther news"]);
		self::assertSame(<<<'QUERY'
			(intitle:"a <&>'(#: /-!" OR intitle:"Other news")
			QUERY, $query);

		$filters = new FreshRSS_BooleanSearch($query);
		$entries = iterator_to_array(FreshRSS_Factory::createEntryDao()->listWhere(filters: $filters, limit: 2));
		self::assertCount(2, $entries);

		// No SQL wildcards
		$filters = new FreshRSS_BooleanSearch('intitle:Other_news OR intitle:Other%news');
		$entries = iterator_to_array(FreshRSS_Factory::createEntryDao()->listWhere(filters: $filters, limit: 2));
		self::assertCount(0, $entries);
	}

	private static function submitPastPeriod(int $number, string $unit): string {
		$params = [];
		foreach (['date', 'pubdate', 'mdate', 'userdate'] as $field) {
			$params[$field . '_number'] = (string)$number;
			$params[$field . '_unit'] = $unit;
		}
		return self::submit($params);
	}

	/**
	 * In another process, because the action ends with a redirection
	 * @param array<string,string> $params
	 */
	private static function submit(array $params): string {
		$code = 'require ' . var_export(dirname(__DIR__, 2) . '/bootstrap.php', true) . ';' .
			'$_SERVER["REQUEST_METHOD"] = "POST";' .
			'Minz_Request::_params(' . var_export($params, true) . ');' .
			'register_shutdown_function(static function () { echo Minz_Request::originalRequest()["params"]["search"]; });' .
			'(new FreshRSS_search_Controller())->submitAction();';
		return (string)shell_exec(escapeshellarg(PHP_BINARY) . ' -r ' . escapeshellarg($code));
	}
}
