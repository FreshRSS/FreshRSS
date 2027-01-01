<?php
declare(strict_types=1);
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ExtensionTest extends TestCase
{
	#[DataProvider('provideIsCore')]
	public static function testIsCore(string $path, bool $expected): void {
		$extension = new class (['name' => 'User CSS', 'entrypoint' => 'UserCSS', 'path' => $path]) extends Minz_Extension {};
		self::assertSame($expected, $extension->isCore());
	}

	/** @return list<array{string,bool}> */
	public static function provideIsCore(): array {
		return [
			[CORE_EXTENSIONS_PATH . '/UserCSS', true],
			[THIRDPARTY_EXTENSIONS_PATH . '/UserCSS', false],
			[CORE_EXTENSIONS_PATH . '-custom/UserCSS', false],
		];
	}

	public static function testLoadedCoreExtensionIsCore(): void {
		Minz_ExtensionManager::init();
		self::assertTrue(Minz_ExtensionManager::findExtension('User CSS')?->isCore());
	}
}
