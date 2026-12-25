<?php
declare(strict_types=1);

final class searchControllerTest extends \PHPUnit\Framework\TestCase {

	public function testUnitsOfPastPeriods(): void {
		self::assertSame('date:P3M pubdate:P3M mdate:P3M userdate:P3M', self::submitPastPeriod(3, 'M'));
		self::assertSame('date:PT5H pubdate:PT5H mdate:PT5H userdate:PT5H', self::submitPastPeriod(5, 'H'));
	}

	public function testSpecialCharacters(): void {
		self::assertSame('intitle:"Don\'t stop" author:AT&T', self::submit(['title' => "Don't stop", 'authors' => 'AT&T']));
	}

	private static function submitPastPeriod(int $number, string $unit): string {
		$params = [];
		foreach (['date', 'pubdate', 'mdate', 'userdate'] as $field) {
			$params[$field . '_number'] = (string)$number;
			$params[$field . '_unit'] = $unit;
		}
		return self::submit($params);
	}

	/**
	 * In another process, because the action ends with a redirection
	 * @param array<string,string> $params
	 */
	private static function submit(array $params): string {
		$code = 'require ' . var_export(dirname(__DIR__, 2) . '/bootstrap.php', true) . ';' .
			'$_SERVER["REQUEST_METHOD"] = "POST";' .
			'Minz_Request::_params(' . var_export($params, true) . ');' .
			'register_shutdown_function(static function () { echo Minz_Request::originalRequest()["params"]["search"]; });' .
			'(new FreshRSS_search_Controller())->submitAction();';
		return (string)shell_exec(escapeshellarg(PHP_BINARY) . ' -r ' . escapeshellarg($code));
	}
}
