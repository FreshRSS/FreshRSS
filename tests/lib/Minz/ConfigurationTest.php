<?php
declare(strict_types=1);
use PHPUnit\Framework\TestCase;

class ConfigurationTest extends TestCase {
	/** @var array<string,string> */
	private array $files = [];

	#[\Override]
	protected function setUp(): void {
		$directory = sys_get_temp_dir() . '/freshrss-config-test-' . bin2hex(random_bytes(8));
		mkdir($directory);
		$this->files['directory'] = $directory;
		$this->files['config'] = $directory . '/config.php';
		$this->files['default'] = $directory . '/default.php';
		$this->files['backup'] = $this->files['config'] . '.bak.php';
		file_put_contents($this->files['default'], "<?php\nreturn ['title' => 'Default'];\n");
	}

	#[\Override]
	protected function tearDown(): void {
		foreach ($this->files as $file) {
			if (is_file($file)) {
				@unlink($file);
			}
		}
		@rmdir($this->files['directory']);
	}

	private function configuration(): Minz_Configuration {
		$namespace = 'test-' . bin2hex(random_bytes(8));
		Minz_Configuration::register($namespace, $this->files['config'], $this->files['default']);
		return Minz_Configuration::get($namespace);
	}

	public function testSaveBacksUpThePreviousConfiguration(): void {
		$previous = "<?php\nreturn ['title' => 'Previous'];\n";
		file_put_contents($this->files['config'], $previous);

		$configuration = $this->configuration();
		$configuration->title = 'Current';
		self::assertTrue($configuration->save());

		self::assertSame($previous, file_get_contents($this->files['backup']));
		self::assertSame(['title' => 'Current'], include $this->files['config']);
		self::assertSame([], glob($this->files['directory'] . '/*.tmp.php'));
	}

	public function testSaveKeepsTheBackupWhenTheConfigurationIsEmpty(): void {
		$goodBackup = "<?php\nreturn ['title' => 'Good backup'];\n";
		file_put_contents($this->files['backup'], $goodBackup);
		file_put_contents($this->files['config'], '');

		$configuration = $this->configuration();
		$configuration->title = 'Recovered';
		self::assertTrue($configuration->save());

		self::assertSame($goodBackup, file_get_contents($this->files['backup']));
		self::assertSame(['title' => 'Recovered'], include $this->files['config']);
	}

	public function testSaveReplacesTheFilesInsteadOfWritingIntoThem(): void {
		$previous = "<?php\nreturn ['title' => 'Previous'];\n";
		$previousBackup = "<?php\nreturn ['title' => 'Previous backup'];\n";
		file_put_contents($this->files['config'], $previous);
		file_put_contents($this->files['backup'], $previousBackup);
		$this->files['tmp'] = $this->files['config'] . '.tmp.php';
		file_put_contents($this->files['tmp'], 'other save in progress');
		$config = fopen($this->files['config'], 'rb');
		$backup = fopen($this->files['backup'], 'rb');
		self::assertIsResource($config);
		self::assertIsResource($backup);

		$configuration = $this->configuration();
		$configuration->title = 'Current';
		self::assertTrue($configuration->save());

		// Handles opened before the save still read the previous files, as these were replaced and not rewritten
		self::assertSame($previous, stream_get_contents($config));
		self::assertSame($previousBackup, stream_get_contents($backup));
		fclose($config);
		fclose($backup);
		self::assertSame($previous, file_get_contents($this->files['backup']));
		self::assertSame('other save in progress', file_get_contents($this->files['tmp']));
	}

	public function testSaveDoesNotWriteTemporaryValues(): void {
		file_put_contents($this->files['config'], "<?php\nreturn ['auth_type' => 'form'];\n");
		$configuration = $this->configuration();
		$configuration->_temporaryAttribute('auth_type', 'http_auth');
		$configuration->_temporaryAttribute('auth_type', 'none');
		$configuration->_temporaryAttribute('new_key', true);
		$configuration->title = 'Saved by an extension';
		self::assertSame('Saved by an extension', $configuration->title);
		self::assertSame('none', $configuration->attributeString('auth_type'));
		self::assertTrue($configuration->save());

		self::assertSame(['title' => 'Saved by an extension', 'auth_type' => 'form'], include $this->files['config']);
		self::assertSame('none', $configuration->attributeString('auth_type'));
	}

	public function testSaveWritesValuesSetAfterTemporaryOnes(): void {
		file_put_contents($this->files['config'], "<?php\nreturn ['title' => 'Title', 'sticky_post' => true, 'sort' => 'id'];\n");
		$configuration = $this->configuration();
		$configuration->_temporaryAttribute('title', 'Temporary');
		$configuration->_temporaryAttribute('sticky_post', false);
		$configuration->_temporaryAttribute('sort', 'date');
		self::assertSame('Temporary', $configuration->title);
		self::assertFalse($configuration->attributeBool('sticky_post'));
		self::assertSame('date', $configuration->attributeString('sort'));

		$configuration->title = 'Changed by the user';
		$configuration->_attribute('sort', null);
		$configuration->_temporaryAttribute('new_key', null);
		$configuration->_attribute('new_key', null);
		self::assertSame('Changed by the user', $configuration->title);
		self::assertFalse($configuration->hasParam('sort'));
		self::assertTrue($configuration->save());

		self::assertSame(['title' => 'Changed by the user', 'sticky_post' => true], include $this->files['config']);
		self::assertFalse($configuration->attributeBool('sticky_post'));
	}
}
