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
		$feed = new FreshRSS_Feed('https://user:' . self::SECRET . '@example.org/feed.xml', validate: false);
		$feed->_attribute('curl_params', [CURLOPT_COOKIEFILE => '']);
		$view->feeds = [$feed];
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
		self::assertStringContainsString('https://user:' . self::SECRET . '@example.org/feed.xml', $opml);
		self::assertStringContainsString('frss:CURLOPT_COOKIEFILE="1"', $opml);
	}

	/** A feed with a stored name that is a credential-bearing URL, as produced by a title-less feed or an OPML import. */
	public function testPublicOpmlDoesNotLeakCredentialsInFeedName(): void {
		self::initContext();
		$url = 'https://user:' . self::SECRET . '@example.org/private.xml';
		$feed = new FreshRSS_Feed($url, validate: false);
		$feed->_name($url);
		$view = new FreshRSS_View();
		$view->_path('helpers/export/opml.phtml');
		$view->categories = [];
		$view->feeds = [$feed];
		$view->excludeMutedFeeds = false;
		$view->includeSensitiveCurlParams = false;
		$opml = $view->renderToString();
		self::assertStringContainsString('text="https://example.org/private.xml"', $opml);
		self::assertStringNotContainsString(self::SECRET, $opml);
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

	/** Characters that XML 1.0 does not allow, even escaped, can come from feeds, e.g. in Base64-encoded titles */
	public function testOpmlIsWellFormedWithControlCharacters(): void {
		self::initContext();
		$feed = new FreshRSS_Feed('https://example.org/feed.xml', validate: false);
		$feed->_name("The bell \x07 rings\u{FFFE}");
		$feed->_description("Description \x1B with escape");
		$category = new FreshRSS_Category("Category \x08", 2, []);
		$category->_feeds([$feed]);
		$view = new FreshRSS_View();
		$view->_path('helpers/export/opml.phtml');
		$view->categories = [$category];
		$view->feeds = [];
		$view->excludeMutedFeeds = false;
		$view->includeSensitiveCurlParams = false;
		$opml = $view->renderToString();

		$previous = libxml_use_internal_errors(true);
		libxml_clear_errors();
		$dom = new DOMDocument();
		$loaded = $dom->loadXML($opml, LIBXML_NONET);
		$errors = array_map(static fn(LibXMLError $error) => trim($error->message), libxml_get_errors());
		libxml_clear_errors();
		libxml_use_internal_errors($previous);
		self::assertTrue($loaded && $errors === [], "OPML is not well-formed XML:\n" . implode("\n", $errors) . "\n" . $opml);

		$xpath = new DOMXPath($dom);
		self::assertSame('Category ', $xpath->evaluate('string(/opml/body/outline/@text)'));
		self::assertSame('The bell  rings', $xpath->evaluate('string(/opml/body/outline/outline/@text)'));
		self::assertSame('Description  with escape', $xpath->evaluate('string(/opml/body/outline/outline/@description)'));
	}
}
