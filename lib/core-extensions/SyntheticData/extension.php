<?php
declare(strict_types=1);

/**
 * Synthetic data generator, called through `p/api/misc.php` (hook ApiMisc):
 * `?ext=SyntheticData&mode=opml` plans a category of feeds;
 * `?ext=SyntheticData&mode=atom&feed=f&seed=s&n=x` provides a feed;
 * `?ext=SyntheticData&mode=html&feed=f&i=y` provides the article page.
 * All outputs are reproducible for a same URL (also good for HTTP 304),
 * and sizes and response latency are controlled by GET parameters.
 */
final class SyntheticDataExtension extends Minz_Extension {
	private const EPOCH = 1577836800;	// 2020-01-01T00:00:00Z
	private const LOREM = <<<'IPSUM'
		lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod tempor incididunt ut labore
		et dolore magna aliqua ut enim ad minim veniam quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea
		commodo consequat duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat
		nulla pariatur excepteur sint occaecat cupidatat non proident sunt in culpa qui officia deserunt mollit anim id est laborum
		IPSUM;
	/** @var list<string> */
	private static array $lexicon = [];

	#[\Override]
	public function init(): void {
		parent::init();
		$this->registerHook(Minz_HookType::ApiMisc, $this->hookApiMisc(...));
	}

	#[\Override]
	public function handleConfigureAction(): void {
		parent::handleConfigureAction();
		$this->registerTranslates();
	}

	public function hookApiMisc(): void {
		Minz_Request::init();

		$delay = Minz_Request::paramInt('delay');
		if ($delay > 0) {
			usleep($delay * 1000);
		}

		$len = Minz_Request::paramIntNull('len') ?? 200;
		$base = Minz_Request::paramStringNull('base', plaintext: true) ?: Minz_Request::getBaseUrl();
		if (strlen($base) < 12) {
			// Fall back to the current request host, as in Minz_Url::display()
			$base = preg_replace('%/api$%', '', Minz_Request::guessBaseUrl()) ?? '';
		}
		$p = [
			'seed' => Minz_Request::paramIntNull('seed') ?? 1,
			'feeds' => Minz_Request::paramIntNull('feeds') ?? 10,
			'n' => Minz_Request::paramIntNull('n') ?? 10,
			'len' => $len,
			'hlen' => Minz_Request::paramIntNull('hlen') ?? $len,
			'dist' => Minz_Request::paramStringNull('dist', plaintext: true) ?? '',
			'delay' => $delay,
			'base' => $base,
		];
		$feed = max(1, Minz_Request::paramIntNull('feed') ?? 1);
		$i = max(1, Minz_Request::paramIntNull('i') ?? 1);
		$mode = Minz_Request::paramStringNull('mode', plaintext: true);

		require_once LIB_PATH . '/http-conditional.php';
		$mtime = self::EPOCH + 60 * match ($mode) {
			'opml' => $p['feeds'], 'atom' => $p['n'], default => $i,
		};
		if (httpConditional($mtime, 0, 0, feedMode: true)) {
			exit;	// 304 Not Modified, 412 Precondition Failed, or HEAD request
		}

		switch ($mode) {
			case 'opml':
				header('Content-Type: application/xml; charset=UTF-8');
				echo self::opml($p);
				break;
			case 'atom':
				header('Content-Type: application/atom+xml; charset=UTF-8');
				self::atom($p, $feed);
				break;
			case 'html':
				header('Content-Type: text/html; charset=UTF-8');
				echo self::article($p['seed'], $feed, $i, $p['hlen'], $p['dist']);
				break;
			default:
				header('Content-Type: text/plain; charset=UTF-8');
				echo 'Fake test data. Append mode=opml, mode=atom, or mode=html. Other parameters: seed, feeds, n, len, hlen, dist=exp, delay, feed, i, base.',
					' Feeds and article numbering starts at 1.';
		}
	}

	/**
	 * Synthetic category of tests feeds, to import into FreshRSS as dynamic OPML.
	 * @param array{seed:int, feeds:int, n:int, len:int, hlen:int, dist:string, delay:int, base:string} $p
	 */
	private static function opml(array $p): string {
		$feeds = [];
		for ($f = 1; $f <= $p['feeds']; $f++) {
			// One draw per feed from a dedicated RNG stream, as article streams start at i = 1
			$n = self::sample(self::rng($p['seed'], $f, 0), $p['n'], $p['dist']);
			$feeds[] = [
				'text' => 'Synthetic feed ' . $f,
				'type' => 'rss',
				'xmlUrl' => self::url(['n' => $n] + $p, 'atom', feed: $f),
			];
		}
		$libopml = new \marienfressinaud\LibOpml\LibOpml(strict: false);
		/** @var string $opml */
		$opml = $libopml->render([
			'namespaces' => ['frss' => FreshRSS_Export_Service::FRSS_NAMESPACE],
			'head' => ['title' => 'Synthetic'],
			'body' => [['text' => 'Synthetic', 'frss:opmlUrl' => self::url($p, 'opml'), '@outlines' => $feeds]],
		]);
		return $opml;
	}

	/**
	 * @param array{seed:int, feeds:int, n:int, len:int, hlen:int, dist:string, delay:int, base:string} $p
	 */
	private static function atom(array $p, int $feed): void {
		$esc = static fn(string $s): string => Minz_Helper::htmlspecialchars_utf8($s);
		$date = static fn(int $i): string => gmdate('Y-m-d\TH:i:s\Z', self::EPOCH + 3600 * $i);
		echo <<<XML
			<?xml version="1.0" encoding="UTF-8"?>
			<feed xmlns="http://www.w3.org/2005/Atom">
				<id>{$esc(self::url($p, 'atom', feed: $feed))}</id>
				<title>Synthetic feed {$feed}</title>
				<updated>{$date($p['n'] - 1)}</updated>

			XML;
		for ($i = 1; $i <= $p['n']; $i++) {
			$guid = self::url($p, 'html', feed: $feed, i: $i);
			echo <<<XML
				<entry>
					<id>{$esc($guid)}</id>
					<title>{$esc(self::title($p['seed'], $feed, $i))}</title>
					<link href="{$esc($guid)}"/>
					<published>{$date($i - 1)}</published>
					<updated>{$date($i - 1)}</updated>
					<content type="html">{$esc(self::article($p['seed'], $feed, $i, $p['len'], $p['dist']))}</content>
				</entry>

				XML;
		}
		echo '</feed>';
	}

	/**
	 * URL of each mode knowing which of the parameters it consumes.
	 * @param array{seed:int, feeds:int, n:int, len:int, hlen:int, dist:string, delay:int, base:string} $p
	 */
	private static function url(array $p, string $mode, int $feed = 0, int $i = 0): string {
		return $p['base'] . '/api/misc.php?' . http_build_query(['ext' => 'SyntheticData', 'mode' => $mode]
			+ match ($mode) {
				'opml' => ['seed' => $p['seed'], 'feeds' => $p['feeds'], 'n' => $p['n'],
					'len' => $p['len'], 'hlen' => $p['hlen'], 'dist' => $p['dist'], 'delay' => $p['delay']],
				'atom' => ['seed' => $p['seed'], 'feed' => $feed, 'n' => $p['n'],
					'len' => $p['len'], 'dist' => $p['dist'], 'delay' => $p['delay']],
				default => ['seed' => $p['seed'], 'feed' => $feed, 'i' => $i,
					'hlen' => $p['hlen'], 'dist' => $p['dist'], 'delay' => $p['delay']],
			}, '', '&');
	}

	private static function article(int $seed, int $feed, int $i, int $avgWords, string $dist): string {
		$rng = self::rng($seed, $feed, $i);
		$html = '<h1>' . self::words($rng, 4) . ' #' . $i . '</h1>';
		for ($c = self::sample($rng, $avgWords, $dist); $c > 0; $c -= 40) {
			$html .= '<p>' . self::words($rng, min(40, $c)) . '</p>';
		}
		return $html;
	}

	private static function title(int $seed, int $feed, int $i): string {
		return self::words(self::rng($seed, $feed, $i), 4) . ' #' . $i;
	}

	private static function words(\Random\Randomizer $rng, int $count): string {
		if (self::$lexicon === []) {
			self::$lexicon = preg_split('/\s+/', self::LOREM, -1, PREG_SPLIT_NO_EMPTY) ?: [];
		}
		$high = count(self::$lexicon) - 1;
		$words = [];
		for (; $count > 0; $count--) {
			$words[] = self::$lexicon[$rng->getInt(0, $high)];
		}
		return implode(' ', $words);
	}

	private static function sample(\Random\Randomizer $rng, int $mean, string $dist): int {
		if ($dist === 'exp') {
			// Exponential with mean $mean: `-log(U)` has mean 1 for `U` uniform over (0,1]
			return max(1, (int)round($mean * -log($rng->getInt(1, PHP_INT_MAX) / PHP_INT_MAX)));
		}
		return $mean;
	}

	private static function rng(int $seed, int $feed, int $i): \Random\Randomizer {
		return new \Random\Randomizer(new \Random\Engine\Xoshiro256StarStar($seed + 7919 * $feed + $i));
	}
}
