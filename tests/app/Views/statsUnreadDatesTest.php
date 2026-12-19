<?php
declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

#[RunTestsInSeparateProcesses]
#[PreserveGlobalState(false)]
final class statsUnreadDatesTest extends \PHPUnit\Framework\TestCase {

	/** @return Traversable<string,array{array<string,string>,string,string}> */
	public static function provideScopes(): Traversable {
		yield 'default visibility' => [[], 'Z', 'date:2026-05-26'];
		yield 'default visibility after submitting the form' => [['min_priority' => ''], 'Z', 'date:2026-05-26'];
		yield 'hidden feeds' => [['min_priority' => (string)FreshRSS_Feed::PRIORITY_HIDDEN], 'Z', 'date:2026-05-26'];
		yield 'feed visibility falls back to all feeds' => [['min_priority' => (string)FreshRSS_Feed::PRIORITY_FEED], 'Z', 'date:2026-05-26'];
		yield 'category visibility' => [['min_priority' => (string)FreshRSS_Feed::PRIORITY_CATEGORY], 'A', 'date:2026-05-26'];
		yield 'main stream' => [['min_priority' => (string)FreshRSS_Feed::PRIORITY_MAIN_STREAM], 'a', 'date:2026-05-26'];
		yield 'important feeds' => [['min_priority' => (string)FreshRSS_Feed::PRIORITY_IMPORTANT], 'i', 'date:2026-05-26'];
		yield 'publication date' => [['field' => 'date'], 'Z', 'pubdate:2026-05-26'];
	}

	/** @param array<string,string> $request */
	#[DataProvider('provideScopes')]
	public function testDateLinkUsesTheSameFeedScopeAsTheCount(array $request, string $get, string $search): void {
		FreshRSS_Context::initSystem();
		Minz_Translate::init('en');
		Minz_Request::_params($request);

		$view = new FreshRSS_ViewStats();
		$view->_path('stats/unreadDates.phtml');
		$view->categories = [];
		$view->unreadDates = [['granularity' => '2026-05-26', 'unread_count' => 3]];
		$doc = Dom\HTMLDocument::createFromString('<!DOCTYPE html>' . $view->renderToString(), Dom\HTML_NO_DEFAULT_NS);
		$link = $doc->querySelector('main table a');
		self::assertInstanceOf(Dom\Element::class, $link);
		$query = parse_url($link->getAttribute('href') ?? '', PHP_URL_QUERY);
		self::assertIsString($query);
		parse_str($query, $params);
		self::assertSame($get, $params['get'] ?? null);
		self::assertSame($search, $params['search'] ?? null);
	}
}
