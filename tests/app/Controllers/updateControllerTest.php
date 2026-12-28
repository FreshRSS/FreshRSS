<?php
declare(strict_types=1);

final class updateControllerTest extends \PHPUnit\Framework\TestCase {
	public function testCheckReadsAnswerWithCharset(): void {
		$server = proc_open([PHP_BINARY, '-r', '$server = stream_socket_server("tcp://127.0.0.1:0");
			echo stream_socket_get_name($server, false), "\n";
			$client = stream_socket_accept($server, 5);
			fread($client, 8192);
			fwrite($client, "HTTP/1.1 200 OK\r\nContent-Type: text/plain; charset=utf-8\r\nConnection: close\r\n\r\nUPDATE dev\n<?php // Script");'],
			[1 => ['pipe', 'w']], $serverPipes);
		self::assertIsResource($server);
		$address = trim((string)fgets($serverPipes[1]));

		// Installation without `.git`, because the update server is not used for Git installations
		$path = sys_get_temp_dir() . '/freshrss-update-' . bin2hex(random_bytes(4));
		mkdir($path . '/data', 0700, true);
		copy(FRESHRSS_PATH . '/constants.php', $path . '/constants.php');
		$links = ['app', 'lib', 'config.default.php'];
		foreach ($links as $link) {
			symlink(FRESHRSS_PATH . '/' . $link, $path . '/' . $link);
		}
		try {
			$check = proc_open([PHP_BINARY, '-r', 'require $argv[1] . "/constants.php";
				require LIB_PATH . "/lib_rss.php";
				FreshRSS_Context::initSystem();
				FreshRSS_Context::systemConf()->auto_update_url = "http://" . $argv[2];
				Minz_Translate::init("en");
				$_SERVER["REQUEST_METHOD"] = "POST";
				(new FreshRSS_update_Controller())->checkAction();', $path, $address],
				[1 => ['pipe', 'w']], $checkPipes, null,
				['DATA_PATH' => $path . '/data', 'FRESHRSS_ENV' => 'silent', 'INTERNAL_HOST_ALLOWLIST' => $address] + getenv());
			self::assertIsResource($check);
			$output = (string)stream_get_contents($checkPipes[1]);
			proc_close($check);
			self::assertFileExists($path . '/data/update.php', $output);
			self::assertSame('<?php // Script', file_get_contents($path . '/data/update.php'));
			self::assertSame('dev', file_get_contents($path . '/data/last_update.txt'));
		} finally {
			proc_terminate($server);
			proc_close($server);
			foreach ($links as $link) {
				unlink($path . '/' . $link);
			}
			recursive_unlink($path);
		}
	}
}
