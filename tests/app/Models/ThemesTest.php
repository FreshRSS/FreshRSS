<?php
declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;

final class ThemesTest extends \PHPUnit\Framework\TestCase {

	private const THEMES_URL = '/themes/';

	private string $themesPath = '';

	#[\Override]
	public function setUp(): void {
		Minz_Translate::init('en');
	}

	#[\Override]
	public function tearDown(): void {
		self::setThemesUrl(self::THEMES_URL);
		if ($this->themesPath !== '') {
			unlink($this->themesPath . '/Test/metadata.json');
			rmdir($this->themesPath . '/Test');
			rmdir($this->themesPath);
		}
		Minz_Translate::init();
	}

	private static function setThemesUrl(string $url): void {
		(new ReflectionProperty(FreshRSS_Themes::class, 'themesUrl'))->setValue(null, $url);
	}

	public function testDescriptionsOfIncludedThemesAreInEnglishTranslation(): void {
		$themes = FreshRSS_Themes::get();
		self::assertNotEmpty($themes);
		foreach ($themes as $id => $theme) {
			$key = $theme['description-i18n'];
			self::assertNotSame($key, _t($key), "Unknown description-i18n of the theme $id");
			$infos = FreshRSS_Themes::get_infos($id);
			self::assertIsArray($infos);
			self::assertSame($infos['description'], _t($key), "Different description and description-i18n of the theme $id");
		}
	}

	/** @param array<string,mixed> $metadata */
	#[DataProvider('provideDescriptions')]
	public function testDescription(array $metadata, string $expected): void {
		$this->themesPath = sys_get_temp_dir() . '/freshrss_test_' . bin2hex(random_bytes(4));
		mkdir($this->themesPath . '/Test', recursive: true);
		file_put_contents($this->themesPath . '/Test/metadata.json', json_encode($metadata + [
			'name' => 'Test',
			'description' => 'Light & <b>dark</b>',
			'files' => [],
			'theme-color' => '#ffffff',
		]));
		self::setThemesUrl(str_repeat('/..', substr_count(PUBLIC_PATH, '/')) . $this->themesPath . '/');

		self::assertSame($expected, FreshRSS_Themes::get()['Test']['description'] ?? null);
	}

	/** @return Traversable<string,array{array<string,mixed>,string}> */
	public static function provideDescriptions(): Traversable {
		$fallback = 'Light &amp; &lt;b&gt;dark&lt;/b&gt;';
		yield 'translated' => [['description-i18n' => 'conf.display.theme.description.origine'], 'The default theme for FreshRSS'];
		yield 'translated as HTML' => [['description-i18n' => 'conf.display.theme.description.dark_pink'], 'Nice dawk pink theme. &gt;_&lt; UwU'];
		yield 'no key' => [[], $fallback];
		yield 'empty key' => [['description-i18n' => ''], $fallback];
		yield 'unknown key' => [['description-i18n' => 'conf.display.theme.description.unknown'], $fallback];
		yield 'key of a group of translations' => [['description-i18n' => 'conf.display.theme.description'], $fallback];
		yield 'unknown key with HTML' => [['description-i18n' => '<b>&.x'], $fallback];
		yield 'not a string' => [['description-i18n' => ['conf.display.theme.description.origine']], $fallback];
	}
}
