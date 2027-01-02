<?php
declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use PHPUnit\Framework\Attributes\TestWith;

#[RunTestsInSeparateProcesses]
#[PreserveGlobalState(false)]
final class feedControllerTest extends \PHPUnit\Framework\TestCase {
	private string $username;
	private int $feedId;

	#[\Override]
	protected function setUp(): void {
		FreshRSS_Context::initSystem();
		FreshRSS_Context::systemConf()->db = ['type' => 'sqlite'] + FreshRSS_Context::systemConf()->db;
		Minz_Session::init('FreshRSS', volatile: true);
		Minz_Translate::init(Minz_Translate::DEFAULT_LANGUAGE);
		$this->username = 'phpunit-feed-refresh-' . bin2hex(random_bytes(4));
		self::assertTrue(FreshRSS_user_Controller::createUser($this->username, null, '', insertDefaultFeeds: false));
		FreshRSS_Context::initUser($this->username);

		$feed = new FreshRSS_Feed('https://example.net/video.xml', validate: false);
		$feed->_categoryId(1);
		$feed->_attribute('mark_updated_article_unread', true);
		$feedId = FreshRSS_Factory::createFeedDao()->addFeedObject($feed);
		self::assertIsInt($feedId);
		$this->feedId = $feedId;
	}

	#[\Override]
	protected function tearDown(): void {
		recursive_unlink(USERS_PATH . '/' . $this->username);
	}

	private static function simplePie(string $xml): FreshRSS_SimplePieCustom {
		$simplePie = new FreshRSS_SimplePieCustom();
		$simplePie->enable_cache(false);
		$simplePie->set_raw_data($xml);
		self::assertTrue($simplePie->init());
		return $simplePie;
	}

	private function refresh(string $published, string $subtitle = '', string $summary = '',
		string $title = 'Scheduled video', string $guid = 'video-001'): FreshRSS_Entry {
		$publishedTag = $published === '' ? '' : "<published>$published</published>";
		$subtitleTag = $subtitle === '' ? '' : "<subtitle>$subtitle</subtitle>";
		$summaryTag = $summary === '' ? '' : "<summary>$summary</summary>";
		$xml = <<<XML
			<feed xmlns="http://www.w3.org/2005/Atom">
				<id>https://example.net/video.xml</id>
				<title>Videos</title>
				$subtitleTag
				<entry>
					<id>$guid</id>
					<title>$title</title>
					<link href="https://example.net/video"/>
					$publishedTag
					$summaryTag
				</entry>
			</feed>
			XML;
		FreshRSS_feed_Controller::actualizeFeedsAndCommit($this->feedId, simplePiePush: self::simplePie($xml));
		$entry = FreshRSS_Factory::createEntryDao()->searchByGuid($this->feedId, $guid);
		self::assertNotNull($entry);
		return $entry;
	}

	public function testArticlesAddedInTheSameMicrosecondAreAllKept(): void {
		$entryDAO = FreshRSS_Factory::createEntryDao();
		$id = uTimeString();	// Two refreshes in parallel can get the same one
		foreach (['first', 'second'] as $guid) {
			$entry = new FreshRSS_Entry($this->feedId, $guid, $guid);
			$entry->_id($id);
			$entry->_lastSeen(time());
			self::assertTrue($entryDAO->addEntry($entry->toArray()));
		}
		self::assertSame(2, $entryDAO->countNewEntries());
		self::assertSame(2, FreshRSS_feed_Controller::commitNewEntries());
		self::assertNotNull($entryDAO->searchByGuid($this->feedId, 'first'));
		self::assertNotNull($entryDAO->searchByGuid($this->feedId, 'second'));
	}

	public function testArticlesLeftByAnotherRefreshAreCounted(): void {
		$feedDAO = FreshRSS_Factory::createFeedDao();
		$feed = new FreshRSS_Feed('https://example.net/other.xml', validate: false);
		$feed->_categoryId(1);
		$feed->_attribute('keep_max_n_unread', 2);
		$otherId = $feedDAO->addFeedObject($feed);
		self::assertIsInt($otherId);

		// The web interface refreshes each feed without commit, and was closed before its final commit
		$items = '';
		for ($i = 1; $i <= 3; $i++) {
			$items .= "<item><guid isPermaLink=\"false\">other-$i</guid><title>Other $i</title></item>";
		}
		$xml = "<rss version=\"2.0\"><channel><title>Other</title>$items</channel></rss>";
		[, , $nbNewArticles] = FreshRSS_feed_Controller::actualizeFeeds($otherId, simplePiePush: self::simplePie($xml));
		self::assertSame(3, $nbNewArticles);

		$this->refresh('2024-02-01T12:30:00Z');

		$other = $feedDAO->searchById($otherId);
		self::assertNotNull($other);
		self::assertSame(3, $other->nbEntries());
		self::assertSame(2, $other->nbNotRead());
		$refreshed = $feedDAO->searchById($this->feedId);
		self::assertNotNull($refreshed);
		self::assertSame(1, $refreshed->nbNotRead());
	}

	public function testLeftoverArticlesAreCommittedWithoutNewArticles(): void {
		$feedDAO = FreshRSS_Factory::createFeedDao();
		$feed = new FreshRSS_Feed('https://example.net/other.xml', validate: false);
		$feed->_categoryId(1);
		$feed->_attribute('keep_max_n_unread', 2);
		$otherId = $feedDAO->addFeedObject($feed);
		self::assertIsInt($otherId);

		$ownXml = '<rss version="2.0"><channel><title>Videos</title><item>' .
			'<guid>a</guid><title>A</title><pubDate>Thu, 01 Feb 2024 12:30:00 +0000</pubDate></item></channel></rss>';
		$otherXml = '<rss version="2.0"><channel><title>Other</title>' .
			'<item><guid isPermaLink="false">other-1</guid><title>Other 1</title></item>' .
			'<item><guid isPermaLink="false">other-2</guid><title>Other 2</title></item>' .
			'<item><guid isPermaLink="false">other-3</guid><title>Other 3</title></item></channel></rss>';

		FreshRSS_feed_Controller::actualizeFeedsAndCommit($this->feedId, simplePiePush: self::simplePie($ownXml));
		// The web interface refreshes the other feed without commit, and was closed before its final commit
		FreshRSS_feed_Controller::actualizeFeeds($otherId, simplePiePush: self::simplePie($otherXml));
		self::assertSame(3, FreshRSS_Factory::createEntryDao()->countNewEntries());

		// Re-refreshing the unchanged feed adds no new article: the pending articles of the other feed must still be committed and counted
		FreshRSS_feed_Controller::actualizeFeedsAndCommit($this->feedId, simplePiePush: self::simplePie($ownXml));

		self::assertSame(0, FreshRSS_Factory::createEntryDao()->countNewEntries());
		$other = $feedDAO->searchById($otherId);
		self::assertNotNull($other);
		self::assertSame(3, $other->nbEntries());
		self::assertSame(2, $other->nbNotRead());
	}

	public function testRefreshContainsAnUnexpectedErrorToTheFeed(): void {
		$simplePie = new FreshRSS_SimplePieCustom();
		$simplePie->enable_cache(false);
		$simplePie->set_raw_data('<feed xmlns="http://www.w3.org/2005/Atom" xmlns:itunes="http://www.itunes.com/dtds/podcast-1.0.dtd"><title>Videos</title>' .
			'<entry><title>A</title><link rel="enclosure" href="https://example.net/a.mp3"/>' .
			'<itunes:duration>9223372036854775807:00</itunes:duration></entry></feed>');
		self::assertTrue($simplePie->init());

		[$nbUpdatedFeeds, $feed] = FreshRSS_feed_Controller::actualizeFeedsAndCommit($this->feedId, simplePiePush: $simplePie);
		self::assertSame(0, $nbUpdatedFeeds);
		self::assertInstanceOf(FreshRSS_Feed::class, $feed);
		self::assertTrue(FreshRSS_Factory::createFeedDao()->searchById($this->feedId)?->inError());
		self::assertTrue($feed->lock(), 'The lock of the feed must be released');
		$feed->unlock();
	}

	public function testRefreshAppliesChangedPublicationDateForSameGuid(): void {
		$before = $this->refresh('2024-02-01T12:30:00Z');
		self::assertSame(strtotime('2024-02-01T12:30:00Z'), $before->date(raw: true));
		self::assertSame(1, FreshRSS_Factory::createEntryDao()->markRead($before->id()));

		$after = $this->refresh('2024-02-01T12:45:00Z');
		self::assertSame($before->id(), $after->id());
		self::assertSame(strtotime('2024-02-01T12:45:00Z'), $after->date(raw: true));
		self::assertFalse($after->isRead());
	}

	public function testRefreshDoesNotReplaceAnUnchangedEntryDateWithAFallback(): void {
		$before = $this->refresh('2024-02-01T12:30:00Z');
		self::assertSame(1, FreshRSS_Factory::createEntryDao()->markRead($before->id()));

		$after = $this->refresh('');
		self::assertSame($before->date(raw: true), $after->date(raw: true));
		self::assertTrue($after->isRead());
	}

	/** Feed with no publication date at all: FreshRSS generates a fallback date, unknown to the publisher */
	public function testRefreshDoesNotTriggerDateChangeForDatelessEntries(): void {
		$before = $this->refresh('');
		self::assertSame(1, FreshRSS_Factory::createEntryDao()->markRead($before->id()));

		// On the next refresh, the new automatically-generated fallback date must not be seen as a publication date change
		$after = $this->refresh('');
		self::assertSame($before->id(), $after->id());
		self::assertSame($before->date(raw: true), $after->date(raw: true));
		self::assertTrue($after->isRead());
	}

	#[TestWith(['2024', '2024', true])]
	#[TestWith(['2024', '0', false])]
	public function testSameTitleAsReadWithNumericTitles(string $existingTitle, string $newTitle, bool $expected): void {
		$feedDAO = FreshRSS_Factory::createFeedDao();
		self::assertTrue($feedDAO->updateFeed($this->feedId, ['attributes' => ['read_when_same_title_in_feed' => 10]]));
		$this->refresh('', title: $existingTitle, guid: 'existing');
		self::assertSame($expected, $this->refresh('', title: $newTitle)->isRead());
	}

	public function testUnreadCountWhenAFilterMarksAnUpdatedArticleAsRead(): void {
		$feedDAO = FreshRSS_Factory::createFeedDao();
		$feed = $feedDAO->searchById($this->feedId);
		self::assertNotNull($feed);
		$feed->_filtersAction('read', ['pubdate:2024-03']);
		self::assertTrue($feedDAO->updateFeed($this->feedId, ['attributes' => $feed->attributes()]));

		self::assertFalse($this->refresh('2024-02-01T12:30:00Z')->isRead());
		self::assertSame(1, $feedDAO->searchById($this->feedId)?->nbNotRead());

		self::assertTrue($this->refresh('2024-03-01T12:30:00Z')->isRead());
		self::assertSame(0, $feedDAO->searchById($this->feedId)?->nbNotRead());
	}

	#[TestWith(['append', 'New summary<article>Full</article>'])]
	#[TestWith(['prepend', '<article>Full</article>New summary'])]
	#[TestWith(['replace', '<article>Full</article>'])]
	public function testUpdatedArticleKeepsASingleFullContent(string $contentAction, string $expected): void {
		$feedDAO = FreshRSS_Factory::createFeedDao();
		self::assertTrue($feedDAO->updateFeed($this->feedId, [
			'pathEntries' => 'article',
			'attributes' => ['content_action' => $contentAction],
		]));
		$cacheFile = $feedDAO->searchById($this->feedId)?->cacheFilename('https://example.net/video#article') ?? '';
		self::assertNotFalse(file_put_contents($cacheFile, '<!DOCTYPE html><html><body><article>Full</article></body></html>'));
		try {
			$this->refresh('2024-02-01T12:30:00Z', summary: 'Old summary');
			$after = $this->refresh('2024-02-01T12:30:00Z', summary: 'New summary');
		} finally {
			unlink($cacheFile);
		}
		self::assertSame($expected, preg_replace('/<!--.*?-->/', '', $after->content(withEnclosures: false)));
		self::assertSame('New summary', $after->originalContent());
	}

	public function testMaxUnreadIsAppliedByTheFinalCommitOfTheRefreshButton(): void {
		$feedDAO = FreshRSS_Factory::createFeedDao();
		self::assertTrue($feedDAO->updateFeed($this->feedId, ['attributes' => ['keep_max_n_unread' => 1]]));

		$simplePie = new FreshRSS_SimplePieCustom();
		$simplePie->enable_cache(false);
		$simplePie->set_raw_data('<rss version="2.0"><channel><title>Videos</title>' .
			'<item><guid>a</guid><title>A</title></item><item><guid>b</guid><title>B</title></item></channel></rss>');
		self::assertTrue($simplePie->init());
		FreshRSS_feed_Controller::actualizeFeeds($this->feedId, simplePiePush: $simplePie);

		Minz_Request::_params(['id' => '-1', 'ajax' => '1']);
		(new FreshRSS_feed_Controller())->actualizeAction();

		$feed = $feedDAO->searchById($this->feedId);
		self::assertSame(2, $feed?->nbEntries());
		self::assertSame(1, $feed->nbNotRead());
	}

	/**
	 * An existing feed with articles has no last update while its articles are being reloaded,
	 * or until the first refresh after an import. If saving its new metadata fails,
	 * e.g. a value too long for its column in MySQL or PostgreSQL, the feed must be kept, with its articles and stars.
	 */
	public function testDatabaseErrorDoesNotDeleteFeed(): void {
		$feedDAO = FreshRSS_Factory::createFeedDao();
		$entryDAO = FreshRSS_Factory::createEntryDao();
		$entry = $this->refresh('2024-02-01T12:30:00Z');
		self::assertSame(1, $entryDAO->markFavorite($entry->id()));

		// An already established feed, as after previous refreshes
		self::assertSame(1, $feedDAO->updateLastUpdate($this->feedId, time() - 3600));

		// *Reload articles* resets the last update, then refreshes the feed
		self::assertTrue($feedDAO->updateFeed($this->feedId, ['lastUpdate' => 1]));
		$feed = $feedDAO->searchById($this->feedId);
		self::assertNotNull($feed);
		self::assertSame(1, $feed->lastUpdate());

		// SQLite does not enforce the length of columns: reject the new description of the feed instead
		$pdo = new PDO('sqlite:' . DATA_PATH . '/users/' . $this->username . '/db.sqlite');
		$pdo->exec(<<<'SQL'
			CREATE TRIGGER reject_feed_description BEFORE UPDATE OF description ON feed
			WHEN NEW.description = 'Rejected' BEGIN SELECT RAISE(ABORT, 'Rejected description'); END
			SQL);
		unset($pdo);

		$after = $this->refresh('2024-02-01T12:30:00Z', subtitle: 'Rejected');
		self::assertSame($entry->id(), $after->id());
		self::assertTrue($after->isFavorite());
		$feed = $feedDAO->searchById($this->feedId);
		self::assertNotNull($feed);
		self::assertSame('', $feed->description());
	}

	/** @return Traversable<string,array{string}> */
	public static function providePlainTextLines(): Traversable {
		yield 'escape sequence' => ["\x1B[1mChapter\x1B[0m"];
		yield 'invalid UTF-8' => ["caf\xE9"];
	}

	/** The unchanged lines must not be in the diff, although some characters are changed before storing the content */
	#[DataProvider('providePlainTextLines')]
	public function testPlainTextDiffOnlyHasChangedLines(string $line): void {
		$feedDAO = FreshRSS_Factory::createFeedDao();
		self::assertTrue($feedDAO->updateFeed($this->feedId, ['kind' => FreshRSS_Feed::KIND_PLAIN_TEXT]));
		$feed = $feedDAO->searchById($this->feedId);
		self::assertNotNull($feed);
		$cacheFile = $feed->cacheFilename();
		try {
			foreach (["Intro\n$line", "Intro\n$line\nNew"] as $text) {
				self::assertNotFalse(file_put_contents($cacheFile, $text));
				self::assertTrue($feedDAO->updateFeed($this->feedId, ['lastUpdate' => 0]));
				FreshRSS_feed_Controller::actualizeFeedsAndCommit($this->feedId);
			}
		} finally {
			unlink($cacheFile);
		}
		$entry = FreshRSS_Factory::createEntryDao()->latestExceptGuid($this->feedId, '');
		self::assertSame("<pre class=\"text-plain\">➕\nNew</pre>", $entry?->attributeString('diff'));
	}
}
