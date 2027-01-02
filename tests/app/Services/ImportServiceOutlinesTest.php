<?php
declare(strict_types=1);

final class ImportServiceOutlinesTest extends PHPUnit\Framework\TestCase {

	#[\Override]
	protected function setUp(): void {
		if (!FreshRSS_Context::hasSystemConf()) {
			FreshRSS_Context::initSystem();
		}
		// Prevents any actual database connection
		FreshRSS_DatabaseDAO::$dummyConnection = true;
	}

	/**
	 * @return array{0:array<array-key,array<string,string>>,1:array<array-key,list<array<string,string>>>}
	 */
	private static function loadFromOutlines(string $opml): array {
		$libopml = new \marienfressinaud\LibOpml\LibOpml(strict: false);
		$opml_array = $libopml->parseString($opml);
		$labels = [];
		$importService = new FreshRSS_Import_Service();
		$method = new ReflectionMethod($importService, 'loadFromOutlines');
		/** @var array{0:array<array-key,array<string,string>>,1:array<array-key,list<array<string,string>>>} */
		return $method->invokeArgs($importService, [$opml_array['body'], '', &$labels]);
	}

	/**
	 * numeric-string names for categories and feeds must survive OPML parsing and the merging of sibling outlines.
	 */
	public function test_numeric_names_are_preserved(): void {
		[$categories_elements, $categories_to_feeds] = self::loadFromOutlines(<<<'XML'
			<?xml version="1.0" encoding="UTF-8"?>
			<opml version="2.0">
				<head><title>Test</title></head>
				<body>
					<outline text="90">
						<outline text="Feed 90" type="rss" xmlUrl="https://example.net/90.xml" />
					</outline>
					<outline text="42">
						<outline text="42 feed" type="rss" xmlUrl="https://example.net/42.xml" />
					</outline>
					<outline text="Github">
						<outline text="12345" type="rss" xmlUrl="https://example.net/gh.xml" />
					</outline>
				</body>
			</opml>
			XML);

		self::assertCount(3, $categories_elements);
		self::assertCount(3, $categories_to_feeds);
		self::assertSame([90, 42, 'Github'], array_keys($categories_elements), 'Numeric category keys are preserved while merging sibling outlines');
		self::assertSame('90', $categories_elements[90]['text']);
		self::assertSame('42', $categories_elements[42]['text']);

		foreach ($categories_to_feeds as $category_name => $feeds) {
			self::assertCount(1, $feeds, "Category `{$category_name}` keeps its feed");
		}
		self::assertSame('Feed 90', $categories_to_feeds[90][0]['text']);
		self::assertSame('42 feed', $categories_to_feeds[42][0]['text']);
		self::assertSame('12345', $categories_to_feeds['Github'][0]['text'], 'Numeric feed name is preserved');
		self::assertSame('https://example.net/90.xml', $categories_to_feeds[90][0]['xmlUrl']);
		self::assertSame('https://example.net/42.xml', $categories_to_feeds[42][0]['xmlUrl']);
		self::assertSame('https://example.net/gh.xml', $categories_to_feeds['Github'][0]['xmlUrl']);
	}

	public function test_dynamic_opml_without_feeds_is_preserved(): void {
		[$categories_elements, $categories_to_feeds] = self::loadFromOutlines(<<<'XML'
			<?xml version="1.0" encoding="UTF-8"?>
			<opml xmlns:frss="https://freshrss.org/opml" version="2.0">
				<head><title>Test</title></head>
				<body>
					<outline text="Dynamic" frss:opmlUrl="https://example.net/list.opml" />
				</body>
			</opml>
			XML);

		self::assertSame('https://example.net/list.opml', $categories_elements['Dynamic']['frss:opmlUrl'] ?? null);
		self::assertSame(['Dynamic' => []], $categories_to_feeds);
	}

	public function test_unicityCriteria_is_imported(): void {
		$importService = new FreshRSS_Import_Service();
		$method = new ReflectionMethod($importService, 'createFeed');
		$outline = ['text' => 'Feed', 'xmlUrl' => 'https://example.net/', 'frss:unicityCriteria' => 'sha1:link_published'];
		$feed = $method->invoke($importService, $outline, new FreshRSS_Category('Category'), true);
		self::assertInstanceOf(FreshRSS_Feed::class, $feed);
		self::assertSame('sha1:link_published', $feed->attributeString('unicityCriteria'));
	}

	public function test_content_action_survives_export_and_import(): void {
		$feed = new FreshRSS_Feed('https://example.net/', validate: false);
		$feed->_pathEntries('article');
		$feed->_attribute('content_action', 'append');
		[$outline] = FreshRSS_Export_Service::feedsToOutlines([$feed]);

		$method = new ReflectionMethod(FreshRSS_Import_Service::class, 'createFeed');
		$imported = $method->invoke(new FreshRSS_Import_Service(), $outline, new FreshRSS_Category('Category'), true);
		self::assertInstanceOf(FreshRSS_Feed::class, $imported);
		self::assertSame('append', $imported->attributeString('content_action'));
	}

	/**
	 * Every read of an attribute would expand, with no limit, the XML entities that an OPML document declares.
	 */
	public function test_xml_entities_are_refused(): void {
		$this->expectException(\marienfressinaud\LibOpml\Exception::class);
		self::loadFromOutlines(<<<'XML'
			<?xml version="1.0" encoding="UTF-8"?>
			<!DOCTYPE opml [<!ENTITY a "AAAAAAAAAA">]>
			<opml version="2.0">
				<head><title>Test</title></head>
				<body>
					<outline text="&a;&a;&a;" type="rss" xmlUrl="https://example.net/rss.xml" />
				</body>
			</opml>
			XML);
	}
}
