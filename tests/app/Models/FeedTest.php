<?php
declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;

final class FeedTest extends \PHPUnit\Framework\TestCase {

	#[\Override]
	protected function setUp(): void {
		FreshRSS_Context::initSystem(reload: true);
		FreshRSS_Context::systemConf()->_attribute('simplepie_syslog_enabled', false);
	}

	#[\Override]
	protected function tearDown(): void {
		FreshRSS_Context::initSystem(reload: true);	// Restore the default curl_options
		FreshRSS_Context::systemConf()->_attribute('simplepie_syslog_enabled', false);
	}

	#[DataProvider('provideStoredAndRequestedUrls')]
	public function test_load_obeysRetryAfter(string $storedUrl, string $requestedUrl, string $systemProxy = ''): void {
		if ($systemProxy !== '') {
			FreshRSS_Context::systemConf()->_attribute('curl_options', [CURLOPT_PROXY => $systemProxy]);
		}
		$getRetryAfterFile = new ReflectionMethod(FreshRSS_http_Util::class, 'getRetryAfterFile');
		$file = $getRetryAfterFile->invoke(null, $requestedUrl, $systemProxy);
		self::assertIsString($file);
		self::assertTrue(touch($file, time() + 600));
		try {
			(new FreshRSS_Feed($storedUrl, validate: false))->load();
			self::fail('The feed was loaded during its Retry-After');
		} catch (FreshRSS_Feed_Exception $e) {
			self::assertStringContainsString('will first retry after', $e->getMessage());
		} finally {
			unlink($file);
		}
	}

	/** @return array<string,array{0:string,1:string,2?:string}> */
	public static function provideStoredAndRequestedUrls(): array {
		// On a local network, where Retry-After is per URL
		return [
			'HTML-encoded' => ['http://192.168.1.2/?action=display&amp;bridge=Example', 'http://192.168.1.2/?action=display&bridge=Example'],
			'force_feed' => ['http://192.168.1.2/feed#force_feed', 'http://192.168.1.2/feed'],
			'system proxy' => ['http://192.168.1.2/feed', 'http://192.168.1.2/feed', 'proxy.example.test:3128'],
		];
	}

	public function test_hashFavicon_isKeyedBySalt(): void {
		FreshRSS_Context::initSystem();
		$systemConf = FreshRSS_Context::systemConf();
		$originalSalt = $systemConf->salt;
		$systemConf->_attribute('salt', 'test-instance-salt');

		try {
			$feed = new FreshRSS_Feed('http://example.net/feed.xml', validate: false);
			$feed->_website('https://example.com/', validate: false);

			$hash = $feed->hashFavicon();
			self::assertMatchesRegularExpression('/^[A-Za-z0-9_-]{11}$/', $hash);
			$hmac = substr(hash_hmac('sha256', 'https://example.com/' . $feed->proxyParam(), 'test-instance-salt', true), 0, 8);
			self::assertSame(rtrim(strtr(base64_encode($hmac), '+/', '-_'), '='), $hash);
			$feed->_website('https://example.org/', validate: false);
			self::assertNotSame($hash, $feed->hashFavicon());
			$hash = $feed->hashFavicon();

			$systemConf->_attribute('salt', 'another-instance-salt');
			self::assertNotSame($hash, $feed->hashFavicon(skipCache: true));
		} finally {
			$systemConf->_attribute('salt', $originalSalt);
		}
	}

	public function test_favicon_migratesLegacyCustomIconWithoutDeletingSharedSource(): void {
		FreshRSS_Context::initSystem();
		require_once LIB_PATH . '/favicons.php';
		$feed = new FreshRSS_Feed('http://example.net/feed.xml', validate: false);
		$feed->_id(987654);
		$contents = file_get_contents(DEFAULT_FAVICON);
		self::assertIsString($contents);
		$newPath = $feed->setCustomFavicon($contents, updateFeed: false);
		self::assertIsString($newPath);
		unlink($newPath);
		$legacyPath = FAVICONS_DIR . hash('crc32b', FreshRSS_Context::systemConf()->salt . $feed->id() . Minz_User::name()) . '.ico';
		file_put_contents($legacyPath, $contents);

		$feed->favicon();

		self::assertSame($contents, file_get_contents($newPath));
		self::assertSame($contents, file_get_contents($legacyPath));
		unlink($legacyPath);
		unlink($newPath);
	}

	public function test_favicon_migrationDoesNotOverwriteDestination(): void {
		FreshRSS_Context::initSystem();
		require_once LIB_PATH . '/favicons.php';
		$feed = new FreshRSS_Feed('http://example.net/feed.xml', validate: false);
		$feed->_id(987655);
		$contents = file_get_contents(DEFAULT_FAVICON);
		self::assertIsString($contents);
		$newPath = $feed->setCustomFavicon($contents, updateFeed: false);
		self::assertIsString($newPath);
		$destination = 'destination-icon';
		file_put_contents($newPath, $destination);
		$legacyPath = FAVICONS_DIR . hash('crc32b', FreshRSS_Context::systemConf()->salt . $feed->id() . Minz_User::name()) . '.ico';
		file_put_contents($legacyPath, $contents);

		$feed->favicon();

		self::assertSame($destination, file_get_contents($newPath));
		self::assertSame($contents, file_get_contents($legacyPath));
		unlink($legacyPath);
		unlink($newPath);
	}

	public function test_name_urlFallbackDoesNotIncludeCredentials(): void {
		$feed = new FreshRSS_Feed('https://alice:SYNTHSECRET@example.org/feed.xml', validate: false);
		self::assertSame('example.org/feed.xml', $feed->name());
	}

	/** The raw getter, e.g. for SQL comparisons during keyset paging, must return the name as it is in the database */
	public function test_name_credentialsRemovedForDisplayButKeptRaw(): void {
		$url = 'https://alice:SYNTHSECRET@example.org/feed.xml';
		$feed = new FreshRSS_Feed($url, validate: false);
		$feed->_name($url);
		self::assertSame('https://example.org/feed.xml', $feed->name());
		self::assertSame($url, $feed->name(raw: true));
	}

	public function test_lock_isPerUserAndOutlivesAnError(): void {
		$feed = new FreshRSS_Feed('http://example.net/feed.xml', validate: false);
		$sameUrl = new FreshRSS_Feed('http://example.net/feed.xml', validate: false);
		$alice = 'phpunit-lock-alice-' . bin2hex(random_bytes(4));
		$bob = 'phpunit-lock-bob-' . bin2hex(random_bytes(4));
		try {
			Minz_User::change($alice);
			self::assertTrue($feed->lock());
			self::assertFalse($sameUrl->lock(), 'Another refresh of the same feed by the same user must wait');
			Minz_User::change($bob);
			self::assertTrue($sameUrl->lock(), 'The refresh of the same feed URL by another user must not wait');
			self::assertTrue($sameUrl->unlock());
			Minz_User::change($alice);
			self::assertTrue($feed->unlock());
			self::assertTrue($feed->lock());
			// A refresh that ends without unlocking (e.g. a fatal error)
			self::assertFalse($sameUrl->lock(), 'The same user must wait for the lock left by a refresh that has ended with an error');
		} finally {
			Minz_User::change($alice);
			@unlink(TMP_PATH . '/' . sha1($feed->hash() . "\0" . $alice) . '.freshrss.lock');
			Minz_User::change();
		}
	}

	public function test_lockFetch_isSharedByUsersAndReleasedWithItsHolder(): void {
		$url = 'http://example.net/feed-' . bin2hex(random_bytes(4)) . '.xml';
		$feed = new FreshRSS_Feed($url, validate: false);
		$path = TMP_PATH . '/' . $feed->hash() . '.freshrss.lock';
		try {
			self::assertTrue($feed->lockFetch());
			$other = new FreshRSS_Feed($url, validate: false);	// Of any user: the lock does not depend on the user
			self::assertFalse($other->lockFetch(), 'Another fetch of the same feed URL must wait, for the shared cache');
			$feed->unlockFetch();
			self::assertFileDoesNotExist($path);
			self::assertTrue($other->lockFetch());
			$other->unlockFetch();

			// A fetch that ends without unlocking (e.g. a fatal error): the system releases the lock, its file stays
			$crashed = new FreshRSS_Feed($url, validate: false);
			self::assertTrue($crashed->lockFetch());
			unset($crashed);
			self::assertFileExists($path);
			self::assertTrue($other->lockFetch(), 'A fetch must not wait for the lock of a fetch that has ended');
			self::assertFalse($feed->lockFetch());
			$other->unlockFetch();
			self::assertFileDoesNotExist($path);

			// Read-only is enough, e.g. for a file left by another system user
			self::assertTrue(touch($path) && chmod($path, 0444));
			self::assertTrue($feed->lockFetch());
			self::assertFalse($other->lockFetch());
			$feed->unlockFetch();
		} finally {
			@unlink($path);
		}
	}

	/** The charset of the page is only declared in its HTML, not over HTTP (issue #9678) */
	public function test_loadHtmlXpath_returnsUtf8ForLegacyCharsetDeclaredInHtml(): void {
		Minz_Translate::init('en');
		$feed = new FreshRSS_Feed('https://example.net/news.html', validate: false);
		$feed->_kind(FreshRSS_Feed::KIND_HTML_XPATH);
		$feed->_attribute('xpath', ['item' => '//article', 'itemTitle' => './h2', 'itemContent' => './p']);

		// Page as cached after download, with “日本語” in Shift_JIS
		$cacheFile = $feed->cacheFilename();
		self::assertNotFalse(file_put_contents($cacheFile, '<!DOCTYPE html><html><head>' .
			'<meta http-equiv="Content-Type" content="text/html; charset=shift_jis"><title>T</title></head>' .
			'<body><article><h2>' . "\x93\xFA\x96\x7B" . '</h2><p>' . "\x93\xFA\x96\x7B\x8C\xEA" . '</p></article></body></html>'));
		try {
			$simplePie = $feed->loadHtmlXpath();
		} finally {
			unlink($cacheFile);
		}
		self::assertNotNull($simplePie);
		$item = $simplePie->get_item(0);
		self::assertNotNull($item);
		self::assertSame('日本', $item->get_title());
		self::assertStringContainsString('<p>日本語</p>', $item->get_content() ?? '');
	}

	/**
	 * The page declares a charset in its HTML that is not converted to UTF-8 before parsing.
	 * The native parser (PHP 8.4+) decodes `windows-1251`; the polyfill path pre-converts via `mbstring`/`iconv`
	 */
	public function test_loadHtmlXpath_returnsUtf8ForUnconvertedCharsetDeclaredInHtml(): void {
		Minz_Translate::init('en');
		$feed = new FreshRSS_Feed('https://example.net/news.html', validate: false);
		$feed->_kind(FreshRSS_Feed::KIND_HTML_XPATH);
		$feed->_attribute('xpath', ['item' => '//article', 'itemTitle' => './h2', 'itemContent' => './p']);

		// Page as cached after download, with “Привет” in windows-1251
		$cacheFile = $feed->cacheFilename();
		self::assertNotFalse(file_put_contents($cacheFile, '<!DOCTYPE html><html><head>' .
			'<meta http-equiv="Content-Type" content="text/html; charset=windows-1251"><title>T</title></head>' .
			'<body><article><h2>' . "\xCC\xE8\xF0" . '</h2><p>' . "\xCF\xF0\xE8\xE2\xE5\xF2" . '</p></article></body></html>'));
		try {
			$simplePie = $feed->loadHtmlXpath();
		} finally {
			unlink($cacheFile);
		}
		self::assertNotNull($simplePie);
		$item = $simplePie->get_item(0);
		self::assertNotNull($item);
		self::assertSame('Мир', $item->get_title());
		self::assertStringContainsString('<p>Привет</p>', $item->get_content() ?? '');
	}

	/** Same as the HTML cases, but with the legacy charset declared by the XML itself, re-encoded by `saveXML()` */
	public function test_loadHtmlXpath_returnsUtf8ForLegacyCharsetDeclaredInXml(): void {
		Minz_Translate::init('en');
		$feed = new FreshRSS_Feed('https://example.net/news.xml', validate: false);
		$feed->_kind(FreshRSS_Feed::KIND_XML_XPATH);
		$feed->_attribute('xpath', ['item' => '//item', 'itemTitle' => './title', 'itemContent' => './description',
			'itemTimestamp' => './day', 'itemTimeFormat' => 'd/m/Y']);

		// Feed as cached after download, with “Día” in ISO-8859-1
		$cacheFile = $feed->cacheFilename();
		self::assertNotFalse(file_put_contents($cacheFile, '<?xml version="1.0" encoding="ISO-8859-1"?>' .
			'<rss version="2.0"><channel><item><title>D' . "\xED" . 'a</title>' .
			'<description>D' . "\xED" . 'a</description><day>03/11/2026</day></item></channel></rss>'));
		try {
			$simplePie = $feed->loadHtmlXpath();
		} finally {
			unlink($cacheFile);
		}
		self::assertNotNull($simplePie);
		$item = $simplePie->get_item(0);
		self::assertNotNull($item);
		self::assertSame('Día', $item->get_title());
		self::assertStringContainsString('Día', $item->get_content() ?? '');
		self::assertSame('2026-11-03 00:00:00', $item->get_date('Y-m-d H:i:s'));
	}

	/** Every value read by XPath would expand, with no limit, the entities that an XML document declares */
	public function test_loadHtmlXpath_refusesXmlEntities(): void {
		$feed = new FreshRSS_Feed('https://example.net/entities.xml', validate: false);
		$feed->_kind(FreshRSS_Feed::KIND_XML_XPATH);
		$feed->_attribute('xpath', ['item' => '//item', 'itemTitle' => './title', 'itemContent' => './description']);

		$cacheFile = $feed->cacheFilename();
		self::assertNotFalse(file_put_contents($cacheFile, '<?xml version="1.0" encoding="UTF-8"?>' .
			'<!DOCTYPE rss [<!ENTITY a "' . str_repeat('A', 1000) . '">]>' .
			'<rss version="2.0"><channel><item><title>T</title>' .
			'<description>' . str_repeat('&a;', 1000) . '</description></item></channel></rss>'));
		try {
			$simplePie = $feed->loadHtmlXpath();
		} finally {
			unlink($cacheFile);
		}
		self::assertNull($simplePie);
	}

	public function test_ttl_extremeValuesFromOpml(): void {
		$feed = new FreshRSS_Feed('https://example.net/feed.xml');
		$feed->_ttl(PHP_INT_MIN);
		self::assertSame(-100_000_000, $feed->ttl(raw: true));
		$feed->_ttl(PHP_INT_MAX);
		self::assertSame(100_000_000, $feed->ttl(raw: true));
	}

	#[DataProvider('provideLocalisedDates')]
	public function test_loadHtmlXpath_parsesDateInLanguage(string $language, string $format, string $date, string $expected): void {
		if (!class_exists(ResourceBundle::class) || !in_array($language, ResourceBundle::getLocales('') ?: [], true)) {
			self::markTestSkipped('The intl extension with the data of the language is required');
		}
		Minz_Translate::init('en');
		$feed = new FreshRSS_Feed('https://example.net/dates.html', validate: false);
		$feed->_kind(FreshRSS_Feed::KIND_HTML_XPATH);
		$feed->_attribute('xpath', ['item' => '//article', 'itemTitle' => './h2', 'itemTimestamp' => './time',
			'itemTimeFormat' => $format, 'itemTimeLanguage' => $language]);

		$cacheFile = $feed->cacheFilename();
		self::assertNotFalse(file_put_contents($cacheFile, '<!DOCTYPE html><html><head><meta charset="utf-8" /><title>T</title></head>' .
			'<body><article><h2>Test</h2><time>' . $date . '</time></article></body></html>'));
		try {
			$simplePie = $feed->loadHtmlXpath();
		} finally {
			unlink($cacheFile);
		}
		self::assertSame($expected, $simplePie?->get_item(0)?->get_date('Y-m-d H:i:s'));
	}

	/** @return array<string,array{string,string,string,string}> */
	public static function provideLocalisedDates(): array {
		return [
			'default format' => ['de', '', '12. März 2026', '2026-03-12 00:00:00'],
			'custom format' => ['fr', "d MMMM y 'à' HH:mm", '3 février 2026 à 14:05', '2026-02-03 14:05:00'],
			'fallback when the format does not match' => ['de', '', '2026-03-12', '2026-03-12 00:00:00'],
		];
	}
}
