<?php
declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

#[RunTestsInSeparateProcesses]
#[PreserveGlobalState(false)]
final class indexControllerTest extends \PHPUnit\Framework\TestCase {

	/**
	 * @return array<string,array{string,string,string}>
	 */
	public static function providePublishedTransitions(): array {
		return [
			'short day before tomorrow' => ['2026-03-08 12:00', '2026-03-09 00:30', 'Published in the future — 9 March 2026'],
			'long day before today' => ['2026-11-02 12:00', '2026-11-01 00:30', 'Published yesterday — 1 November 2026'],
		];
	}

	#[DataProvider('providePublishedTransitions')]
	public function testPublishedTransitionsUseLocalMidnight(string $requestDate, string $publicationDate, string $expected): void {
		date_default_timezone_set('America/New_York');
		$_SERVER['REQUEST_TIME'] = (new DateTimeImmutable($requestDate))->getTimestamp();
		FreshRSS_Context::$sort = 'date';
		Minz_Translate::init('en');
		$entry = new FreshRSS_Entry(pubdate: (new DateTimeImmutable($publicationDate))->getTimestamp());

		self::assertSame($expected, FreshRSS_index_Controller::transition($entry));
	}

	public function testUnknownViewModeIsEncodedInNotification(): void {
		FreshRSS_Context::initSystem();
		FreshRSS_Context::setUserConf(clone FreshRSS_UserConfiguration::default());
		FreshRSS_Context::userConf()->view_mode = '<form action="https://example.net/">';
		Minz_Translate::init('en');

		(new FreshRSS_index_Controller())->indexAction();

		$notification = Minz_Request::getNotification();
		self::assertNotNull($notification);
		self::assertStringContainsString('&lt;form action=&quot;https://example.net/&quot;&gt;', $notification['content']);
		self::assertStringNotContainsString('<', $notification['content']);
	}
}
