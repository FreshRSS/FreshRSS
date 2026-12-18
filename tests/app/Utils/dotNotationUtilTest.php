<?php
declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;

final class dotNotationUtilTest extends \PHPUnit\Framework\TestCase {

	/**
	 * @return Traversable<array{array<string,mixed>,string,string}>
	 */
	public static function provideJsonDots(): Traversable {
		$json = <<<json
		{
			"hello": "world",
			"deeper": {
				"hello": "again"
			},
			"items": [
				{
					"meta": {"title": "first"}
				},
				{
					"meta": {"title": "second"}
				}
			]
		}
		json;
		$array = json_decode($json, true);

		yield [$array, 'hello', 'world'];
		yield [$array, 'deeper.hello', 'again'];
		yield [$array, 'items.0.meta.title', 'first'];
		yield [$array, 'items[0].meta.title', 'first'];
		yield [$array, 'items.1.meta.title', 'second'];
		yield [$array, 'items[1].meta.title', 'second'];
		yield [$array, '"Hello " & hello & \'!\'', 'Hello world!'];
		yield [$array, '"Hello & goodbye " & hello & \'!\'', 'Hello & goodbye world!'];
		yield [$array, '"Hello " & hello & deeper.hello & "!"', 'Hello worldagain!'];
	}

	/**
	 * @param array<string,mixed> $array
	 */
	#[DataProvider('provideJsonDots')]
	public static function testJsonDots(array $array, string $key, string $expected): void {
		$value = FreshRSS_dotNotation_Util::get($array, $key);
		self::assertSame($expected, $value);
	}

	public static function testConvertJsonToRssEscapesCategories(): void {
		FreshRSS_Context::initSystem();
		Minz_Translate::init('en');
		$json = <<<json
		{
			"items": [
				{"title": "First", "url": "https://example.net/1", "categories": ["News & Politics", "Arts & Culture"]},
				{"title": "Second", "url": "https://example.net/2", "categories": "Science & Tech"}
			]
		}
		json;
		$jf = json_decode($json, true);
		self::assertIsArray($jf);
		$rss = FreshRSS_dotNotation_Util::convertJsonToRss($jf, 'https://example.net/', [
			'item' => 'items',
			'itemTitle' => 'title',
			'itemUri' => 'url',
			'itemCategories' => 'categories',
		], 'Test');
		self::assertIsString($rss);
		self::assertStringContainsString('<category>News &amp; Politics</category>', $rss);
		self::assertStringContainsString('<category>Arts &amp; Culture</category>', $rss);
		self::assertStringContainsString('<category>Science &amp; Tech</category>', $rss);
		try {
			$dom = Dom\XMLDocument::createFromString($rss);
		} catch (Throwable $ex) { // @phpstan-ignore catch.neverThrown (Dom\XMLDocument::createFromString() does throw)
			self::fail('Output must be valid XML: ' . $ex->getMessage());
		}
		self::assertInstanceOf(Dom\XMLDocument::class, $dom);
	}

	public static function testConvertJsonToRssKeepsAttachments(): void {
		FreshRSS_Context::initSystem();
		Minz_Translate::init('en');
		$json = <<<json
		{
			"items": [
				{
					"title": "Episode 1",
					"url": "https://example.net/1",
					"attachments": [
						{"url": "https://example.net/1.mp3?a=1&b=2", "mime_type": "audio/mpeg", "size_in_bytes": 1234}
					]
				}
			]
		}
		json;
		$jf = json_decode($json, true);
		self::assertIsArray($jf);
		$rss = FreshRSS_dotNotation_Util::convertJsonToRss($jf, 'https://example.net/', [
			'item' => 'items',
			'itemTitle' => 'title',
			'itemUri' => 'url',
			'itemAttachment' => 'attachments',
			'itemAttachmentUrl' => 'url',
			'itemAttachmentType' => 'mime_type',
			'itemAttachmentLength' => 'size_in_bytes',
		], 'Test');
		self::assertIsString($rss);
		self::assertStringContainsString(
			'<media:content url="https://example.net/1.mp3?a=1&amp;b=2" type="audio/mpeg" length="1234">', $rss);
		try {
			$dom = Dom\XMLDocument::createFromString($rss);
		} catch (Throwable $ex) { // @phpstan-ignore catch.neverThrown (the XML parser throws on malformed documents, not disclosed in the PHP stubs)
			self::fail('Output must be valid XML: ' . $ex->getMessage());
		}
		self::assertInstanceOf(Dom\XMLDocument::class, $dom);
	}

	public static function testConvertJsonToRssIgnoresNulByteInDate(): void {
		FreshRSS_Context::initSystem();
		Minz_Translate::init('en');
		$jf = ['items' => [['title' => 'First', 'url' => 'https://example.net/1', 'date' => "\0"]]];
		$rss = FreshRSS_dotNotation_Util::convertJsonToRss($jf, 'https://example.net/', [
			'item' => 'items',
			'itemTitle' => 'title',
			'itemUri' => 'url',
			'itemTimestamp' => 'date',
			'itemTimeFormat' => 'Y-m-d',
		], 'Test');
		self::assertIsString($rss);
		self::assertStringContainsString('<title>First</title>', $rss);
	}
}
