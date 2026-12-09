<?php
declare(strict_types=1);

use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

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

	private function refresh(string $published): FreshRSS_Entry {
		$publishedTag = $published === '' ? '' : "<published>$published</published>";
		$xml = <<<XML
			<feed xmlns="http://www.w3.org/2005/Atom">
				<id>https://example.net/video.xml</id>
				<title>Videos</title>
				<entry>
					<id>video-001</id>
					<title>Scheduled video</title>
					<link href="https://example.net/video"/>
					$publishedTag
				</entry>
			</feed>
			XML;
		$simplePie = new FreshRSS_SimplePieCustom();
		$simplePie->enable_cache(false);
		$simplePie->set_raw_data($xml);
		self::assertTrue($simplePie->init());
		FreshRSS_feed_Controller::actualizeFeedsAndCommit($this->feedId, simplePiePush: $simplePie);
		$entry = FreshRSS_Factory::createEntryDao()->searchByGuid($this->feedId, 'video-001');
		self::assertNotNull($entry);
		return $entry;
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
}
