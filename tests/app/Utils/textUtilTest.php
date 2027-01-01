<?php
declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;

final class textUtilTest extends PHPUnit\Framework\TestCase {

	/** @return array<string,array{0:list<string>,1:list<string>,2:string}> */
	public static function provideDiffPlainText(): array {
		return [
			'unchanged' => [
				['a', 'b', 'c'], ['a', 'b', 'c'],
				'',
			],
			'added line' => [
				['a', 'c'], ['a', 'b', 'c'],
				"➕\nb",
			],
			'deleted line' => [
				['a', 'b', 'c'], ['a', 'c'],
				"➖\nb",
			],
			'replaced lines' => [
				['a', 'old', 'c'], ['a', 'new', 'c'],
				"➕\nnew\n➖\nold",
			],
			'HTML escaped' => [
				['<b>'], [],
				"➖\n&lt;b&gt;",
			],
			'duplicated line added' => [
				['a', 'b', 'c'], ['a', 'b', 'b', 'c'],
				"➕\nb",
			],
			'duplicated line removed' => [
				['a', 'b', 'b', 'c'], ['a', 'b', 'c'],
				"➖\nb",
			],
		];
	}

	/**
	 * @param list<string> $previousLines
	 * @param list<string> $lines
	 */
	#[DataProvider('provideDiffPlainText')]
	public static function testDiffPlainText(array $previousLines, array $lines, string $expected): void {
		self::assertSame($expected, FreshRSS_text_Util::diffPlainText($previousLines, $lines));
	}

	public static function testHookDiffWinsOverFallback(): void {
		Minz_ExtensionManager::addHook(Minz_HookType::PlainTextDiff, static fn (array $previousLines, array $lines): string => 'hook diff');
		self::assertSame('hook diff', FreshRSS_text_Util::diffPlainText(['a'], ['b']));
		self::assertSame('hook diff', FreshRSS_text_Util::diffPlainText(['a'], ['a']));	// Any string is passed through, even when there are no changes
		Minz_ExtensionManager::init();	// Resets the hooks of this test
	}

	public static function testNullHookFallsBack(): void {
		Minz_ExtensionManager::addHook(Minz_HookType::PlainTextDiff, static fn (array $previousLines, array $lines): ?string => null);
		self::assertSame("➕\nb\n➖\na", FreshRSS_text_Util::diffPlainText(['a'], ['b']));
		Minz_ExtensionManager::init();	// Resets the hooks of this test
	}
}
