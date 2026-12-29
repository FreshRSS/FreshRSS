<?php
declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Tests cliReadSecretFile() through its harness cli-secret-file-test.php run in a separate process,
 * as its failure paths call fail() which ends the process.
 */
final class CliReadSecretFileTest extends TestCase {
	private const HARNESS = __DIR__ . '/cli-secret-file-test.php';

	/**
	 * @return list<array{string,string}>
	 */
	public static function provideSecretFileContents(): array {
		return [
			['s3cr3t', 's3cr3t'],				// without line break
			['s3cr3t' . "\n", 's3cr3t'],			// with line break
			["s3cr3t\r\n", 's3cr3t'],			// with Windows line break
			['s3cr3t' . "\r\n\r\n", 's3cr3t'],		// with multiple line breaks
			[' s3cr3t ', ' s3cr3t '],			// without line break, spaces preserved
			["first line\nsecond line\n", "first line\nsecond line"],	// with interior line breaks
		];
	}

	#[DataProvider('provideSecretFileContents')]
	public function testReadFile(string $content, string $expected): void {
		$path = tempnam(sys_get_temp_dir(), 'freshrss_secret_');
		self::assertNotFalse($path);
		try {
			self::assertNotFalse(file_put_contents($path, $content));
			$lines = self::runHarness($path);
			self::assertSame('EXIT:0', $lines[1]);
			self::assertSame($expected, base64_decode($lines[0], true));
		} finally {
			unlink($path);
		}
	}

	public function testReadStandardInput(): void {
		$lines = self::runHarness('-', 's3cr3t');
		self::assertSame('EXIT:0', $lines[1]);
		self::assertSame('s3cr3t', base64_decode($lines[0], true));
	}

	public function testMissingFileFails(): void {
		$path = tempnam(sys_get_temp_dir(), 'freshrss_secret_');
		self::assertNotFalse($path);
		self::assertNotFalse(unlink($path));	// Ensure the file does not exist
		$lines = self::runHarness($path);
		self::assertSame('FreshRSS error: could not read secret from file: ' . $path, $lines[0]);
		self::assertSame('EXIT:1', $lines[1]);
	}

	public function testEmptyFileFails(): void {
		$path = tempnam(sys_get_temp_dir(), 'freshrss_secret_');	// Creates an empty file
		self::assertNotFalse($path);
		try {
			$lines = self::runHarness($path);
			self::assertSame('FreshRSS error: empty secret in file: ' . $path, $lines[0]);
			self::assertSame('EXIT:1', $lines[1]);
		} finally {
			unlink($path);
		}
	}

	public function testEmptyStandardInputFails(): void {
		$lines = self::runHarness('-', '');
		self::assertSame('FreshRSS error: empty secret in standard input', $lines[0]);
		self::assertSame('EXIT:1', $lines[1]);
	}

	/**
	 * Runs the harness in a child process and returns its merged standard output and error, line by line.
	 * The last line is `EXIT:<code>`, the captured child exit code.
	 *
	 * @return list<string>
	 */
	private static function runHarness(string $sourcePath, ?string $stdinContent = null): array {
		$pipeline = $stdinContent === null ? '' :
			'printf ' . escapeshellarg('%s' . "\n") . ' ' . escapeshellarg($stdinContent) . ' | ';
		$command = $pipeline . escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg(self::HARNESS) . ' ' .
			escapeshellarg($sourcePath) . ' 2>&1; echo EXIT:$?';
		$result = shell_exec($command);
		self::assertIsString($result);

		return explode("\n", trim($result));
	}
}
