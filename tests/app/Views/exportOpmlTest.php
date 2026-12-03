<?php
declare(strict_types=1);

use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

#[RunTestsInSeparateProcesses]
#[PreserveGlobalState(false)]
final class exportOpmlTest extends \PHPUnit\Framework\TestCase {

	private const SECRET = 'SYNTHSECRET9317';

	private static function initContext(): void {
		FreshRSS_Context::initSystem();
		Minz_Session::init('FreshRSS', volatile: true);
		FreshRSS_Context::setUserConf(clone FreshRSS_UserConfiguration::default());
		Minz_Translate::init('en');
	}

	private static function renderOpml(bool $includeSensitiveCurlParams, ?FreshRSS_Category $category = null): string {
		self::initContext();
		$view = new FreshRSS_View();
		$view->_path('helpers/export/opml.phtml');
		$view->categories = $category === null ? [] : [$category];
		$secret = self::SECRET;
		$view->feeds = [
			new FreshRSS_Feed("https://user:{$secret}@example.org/feed.xml", validate: false),
		];
		$view->excludeMutedFeeds = false;
		$view->includeSensitiveCurlParams = $includeSensitiveCurlParams;
		/** @var string */
		return $view->renderToString();
	}

	public function testPublicOpmlDoesNotLeakCredentials(): void {
		$opml = self::renderOpml(includeSensitiveCurlParams: false);
		self::assertStringContainsString('xmlUrl="https://example.org/feed.xml"', $opml);
		self::assertStringNotContainsString(self::SECRET, $opml);
	}

	public function testPrivateOpmlKeepsCredentials(): void {
		$opml = self::renderOpml(includeSensitiveCurlParams: true);
		// The private export remains mutual: full URL with credentials
		$secret = self::SECRET;
		self::assertStringContainsString("https://user:{$secret}@example.org/feed.xml", $opml);
	}

	public function testPublicDynamicOpmlOmitsUpstreamUrl(): void {
		self::initContext();	// Needed before the category creation because of the default-category translation
		$category = new FreshRSS_Category('dyn', 1, []);
		$category->_kind(FreshRSS_Category::KIND_DYNAMIC_OPML);
		$category->_attribute('opml_url', 'https://token-holder:another@upstream.example/' . self::SECRET . '/opml');

		$public = self::renderOpml(includeSensitiveCurlParams: false, category: $category);
		self::assertStringNotContainsString('frss:opmlUrl', $public);
		self::assertStringNotContainsString(self::SECRET, $public);

		$private = self::renderOpml(includeSensitiveCurlParams: true, category: $category);
		self::assertStringContainsString('frss:opmlUrl', $private);
	}
}
