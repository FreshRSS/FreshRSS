<?php
declare(strict_types=1);

// Polyfill PHP 8.4+ `Dom\` classes, including the CSS selector API,
// maintained together with the vendored SimplePie fork:
require_once LIB_PATH . '/simplepie/simplepie/compat/dom.php';

if (!function_exists('mb_strcut')) {
	function mb_strcut(string $str, int $start, ?int $length = null, string $_encoding = 'UTF-8'): string {
		return substr($str, $start, $length) ?: '';
	}
}

if (!function_exists('syslog')) {
	if (COPY_SYSLOG_TO_STDERR && !defined('STDERR')) {
		define('STDERR', fopen('php://stderr', 'w'));
	}
	function syslog(int $_priority, string $message): bool {
		if (COPY_SYSLOG_TO_STDERR && defined('STDERR') && is_resource(STDERR)) {
			return fwrite(STDERR, $message . "\n") != false;
		}
		return false;
	}
}

if (function_exists('openlog')) {
	if (COPY_SYSLOG_TO_STDERR) {
		openlog('FreshRSS', LOG_CONS | LOG_ODELAY | LOG_PID | LOG_PERROR, LOG_USER);
	} else {
		openlog('FreshRSS', LOG_CONS | LOG_ODELAY | LOG_PID, LOG_USER);
	}
}

/**
 * Build a directory path by concatenating a list of directory names.
 *
 * @param string ...$path_parts a list of directory names
 * @return string corresponding to the final pathname
 */
function join_path(...$path_parts): string {
	return join(DIRECTORY_SEPARATOR, $path_parts);
}

/**
 * Build the mutex path for an actualisation run.
 *
 * The data path identifies a FreshRSS instance, while the temporary path only
 * determines where its mutex is stored.
 */
function actualize_mutex_file(string $tmpPath, string $dataPath): string {
	return $tmpPath . '/actualize.' . hash('sha256', realpath($dataPath) ?: $dataPath) . '.freshrss.lock';
}

/**
 * Disable stream wrappers that the application does not need.
 *
 * For temporary usage of a previously unregistered wrapper, `stream_wrapper_restore()` can be used.
 */
function unregister_unsafe_protocols(): void {
	$registered_wrappers = stream_get_wrappers();
	$allowed_wrappers = ['file', 'php'];
	if (defined('__PHPSTAN_RUNNING__')) {
		// Needed for PHPStan compatibility PHP < 8.4
		$allowed_wrappers[] = 'phar';
	}
	foreach ($registered_wrappers as $protocol) {
		if (!in_array($protocol, $allowed_wrappers, true)) {
			stream_wrapper_unregister($protocol);
		}
	}
}

if (!defined('WITH_COMPOSER')) {
	unregister_unsafe_protocols();
}

//<Auto-loading>
function classAutoloader(string $class): void {
	$include = '';
	if (str_starts_with($class, 'FreshRSS')) {
		$components = explode('_', $class);
		switch (count($components)) {
			case 1:
				$include = APP_PATH . '/' . $components[0] . '.php';
				break;
			case 2:
				$include = APP_PATH . '/Models/' . $components[1] . '.php';
				break;
			case 3:	//Controllers, Exceptions
				$include = APP_PATH . '/' . $components[2] . 's/' . $components[1] . $components[2] . '.php';
				break;
		}
	} elseif (str_starts_with($class, 'Minz')) {
		$include = LIB_PATH . '/' . str_replace('_', '/', $class) . '.php';
	} elseif (str_starts_with($class, 'SimplePie\\')) {
		$prefix = 'SimplePie\\';
		$base_dir = LIB_PATH . '/simplepie/simplepie/src/';
		$relative_class_name = substr($class, strlen($prefix));
		$include = $base_dir . str_replace('\\', '/', $relative_class_name) . '.php';
	} elseif (str_starts_with($class, 'GT\\CssXPath\\')) {
		$prefix = 'GT\\CssXPath\\';
		$base_dir = LIB_PATH . '/phpgt/cssxpath/src/';
		$relative_class_name = substr($class, strlen($prefix));
		$include = $base_dir . str_replace('\\', '/', $relative_class_name) . '.php';
	} elseif (str_starts_with($class, 'marienfressinaud\\LibOpml\\')) {
		$prefix = 'marienfressinaud\\LibOpml\\';
		$base_dir = LIB_PATH . '/marienfressinaud/lib_opml/src/LibOpml/';
		$relative_class_name = substr($class, strlen($prefix));
		$include = $base_dir . str_replace('\\', '/', $relative_class_name) . '.php';
	} elseif (str_starts_with($class, 'PHPMailer\\PHPMailer\\')) {
		$prefix = 'PHPMailer\\PHPMailer\\';
		$base_dir = LIB_PATH . '/phpmailer/phpmailer/src/';
		$relative_class_name = substr($class, strlen($prefix));
		$include = $base_dir . str_replace('\\', '/', $relative_class_name) . '.php';
	}
	if ($include !== '' && is_file($include)) {
		include $include;
	}
}

spl_autoload_register('classAutoloader');
//</Auto-loading>

/**
 * @param array<mixed,mixed> $array
 * @phpstan-assert-if-true array<string,mixed> $array
 */
function is_array_keys_string(array $array): bool {
	foreach ($array as $key => $value) {
		if (!is_string($key)) {
			return false;
		}
	}
	return true;
}

/**
 * @param array<mixed,mixed> $array
 * @phpstan-assert-if-true array<mixed,string> $array
 */
function is_array_values_string(array $array): bool {
	foreach ($array as $value) {
		if (!is_string($value)) {
			return false;
		}
	}
	return true;
}

/**
 * Memory efficient replacement of `echo json_encode(...)`
 * @param array<mixed>|mixed $json
 * @param int $optimisationDepth Number of levels for which to perform memory optimisation
 * before calling the faster native JSON serialisation.
 * Set to negative value for infinite depth.
 */
function echoJson($json, int $optimisationDepth = -1): void {
	if ($optimisationDepth === 0 || !is_array($json)) {
		echo json_encode($json, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
		return;
	}
	$first = true;
	if (array_is_list($json)) {
		echo '[';
		foreach ($json as $item) {
			if ($first) {
				$first = false;
			} else {
				echo ',';
			}
			echoJson($item, $optimisationDepth - 1);
		}
		echo ']';
	} else {
		echo '{';
		foreach ($json as $key => $value) {
			if ($first) {
				$first = false;
			} else {
				echo ',';
			}
			echo json_encode($key, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), ':';
			echoJson($value, $optimisationDepth - 1);
		}
		echo '}';
	}
}

/**
 * @param int $maxLength Maximum length of the returned string
 * @param bool $trunc Set to true to truncate the string if it exceeds the maximum length (unsafe for URLs),
 * 	false (default) for failing with an empty string
 */
function safe_ascii(?string $text, int $maxLength = -1, bool $trunc = false): string {
	$text = $text === null ? '' : (filter_var($text, FILTER_UNSAFE_RAW, FILTER_FLAG_STRIP_LOW | FILTER_FLAG_STRIP_HIGH) ?: '');
	if ($maxLength >= 0 && strlen($text) > $maxLength) {
		if ($trunc) {
			$text = substr($text, 0, $maxLength);
		} else {
			$text = '';
		}
	}
	return $text;
}

if (function_exists('mb_convert_encoding')) {
	function safe_utf8(?string $text): string {
		return $text === null ? '' : (mb_convert_encoding($text, 'UTF-8', 'UTF-8') ?: '');
	}
} elseif (function_exists('iconv')) {
	function safe_utf8(?string $text): string {
		return $text === null ? '' : (iconv('UTF-8', 'UTF-8//IGNORE', $text) ?: '');
	}
} else {
	function safe_utf8(?string $text): string {
		return $text ?? '';
	}
}

function escapeToUnicodeAlternative(string $text, bool $extended = true): string {
	$text = htmlspecialchars_decode($text, ENT_QUOTES);

	//Problematic characters
	$problem = ['&', '<', '>'];
	//Use their fullwidth Unicode form instead:
	$replace = ['＆', '＜', '＞'];

	// https://raw.githubusercontent.com/mihaip/google-reader-api/master/wiki/StreamId.wiki
	if ($extended) {
		$problem = array_merge($problem, ["'", '"', '^', '?', '\\', '/', ',', ';']);
		$replace = array_merge($replace, ["’", '＂', '＾', '？', '＼', '／', '，', '；']);
	}

	return trim(str_replace($problem, $replace, $text));
}

function format_number(int|float $n, int $precision = 0): string {
	// number_format does not seem to be Unicode-compatible
	return str_replace(' ', ' ',	// Thin non-breaking space
		number_format((float)$n, $precision, '.', ' ')
	);
}

function format_bytes(int $bytes, int $precision = 2, string $system = 'IEC'): string {
	if ($system === 'IEC') {
		$base = 1024;
		$units = ['B', 'KiB', 'MiB', 'GiB', 'TiB'];
	} elseif ($system === 'SI') {
		$base = 1000;
		$units = ['B', 'KB', 'MB', 'GB', 'TB'];
	} else {
		return format_number($bytes, $precision);
	}
	$bytes = max(intval($bytes), 0);
	$pow = $bytes === 0 ? 0 : (int)floor(log($bytes) / log($base));
	$pow = min(max(0, $pow), count($units) - 1);
	$bytes /= pow($base, $pow);
	return format_number($bytes, $precision) . ' ' . $units[$pow];
}

function timestamptodate(int $t, bool $hour = true): string {
	$month = _t('gen.date.' . date('M', $t));
	if ($hour) {
		$date = _t('gen.date.format_date_hour', $month);
	} else {
		$date = _t('gen.date.format_date', $month);
	}

	return @date($date, $t) ?: '';
}

function timestampToMachineDate(int $t): string {
	return @date(DATE_ATOM, $t);
}

/**
 * Human readable string how long this timestamp is ago ("5 years ago").
 */
function timeago(int $timestamp, ?int $baseTimestamp = null): string {
	$baseTimestamp ??= time();
	$delta = abs($baseTimestamp - $timestamp);

	$units = [
		[31536000, 'year'],
		[2592000, 'month'],
		[86400, 'day'],
		[3600, 'hour'],
		[60, 'minute'],
	];

	$diff = '';
	foreach ($units as [$unitSeconds, $unit]) {
		if ($delta >= $unitSeconds) {
			$unitValue = intdiv($delta, $unitSeconds);
			$diff = Minz_Translate::plural('gen.interval.' . $unit, $unitValue) ?? ($unitValue . ' ' . $unit . ' ago');
			break;
		}
	}

	if ($diff === '') {
		return Minz_Translate::t('gen.interval.justnow');
	}
	return $diff;
}

/**
 * List of languages supported by IntlDateFormatter for parsing dates, indexed by locale code, with native display names.
 * Exclude regional variants whose date formatting (month names, digits, day/month order) is unchanged.
 * @return array<string,string> Empty list if the recommended PHP intl extension is not available.
 */
function date_languages(): array {
	if (!class_exists(ResourceBundle::class)) {
		return [];
	}
	$locales = ResourceBundle::getLocales('');
	if ($locales === false) {
		return [];
	}
	$names = [];
	$months = array_map(static fn(int $month): int => (int)gmmktime(12, 0, 0, $month, 15, 2026), range(1, 12));
	/** @var array<string,array<string,true>> $formats Formatting signatures of the already-kept locales, per language subtag */
	$formats = [];
	$format = static function (string $locale) use ($months): string {
		$formatter = new IntlDateFormatter($locale, IntlDateFormatter::LONG, IntlDateFormatter::NONE, 'UTC');
		$formatter->setPattern($formatter->getPattern() . ' MMM');
		$formatText = '';
		foreach ($months as $month) {
			$formatText .= $formatter->format($month) ?: '';
		}
		return $formatText;
	};
	foreach ($locales as $locale) {
		if (!is_string($locale)) {
			continue;
		}
		$cut = (int)strpos($locale . '_', '_');
		$language = substr($locale, 0, $cut);
		$formatText = $format($locale);
		if (isset($formats[$language][$formatText])) {
			continue;
		}
		$formats[$language][$formatText] = true;
		$names[$locale] = Locale::getDisplayName($locale, $locale) ?: $locale;
	}
	return $names;
}

/**
 * Decode HTML entities but preserve XML entities.
 */
function html_only_entity_decode(?string $text): string {
	/** @var array<string,string>|null $htmlEntitiesOnly */
	static $htmlEntitiesOnly = null;
	$htmlEntitiesOnly ??= array_flip(array_diff(
		get_html_translation_table(HTML_ENTITIES, ENT_NOQUOTES, 'UTF-8'),	//Decode HTML entities
		get_html_translation_table(HTML_SPECIALCHARS, ENT_NOQUOTES, 'UTF-8')	//Preserve XML entities
	));
	return $text == null ? '' : strtr($text, $htmlEntitiesOnly);
}

/**
 * Remove the characters that XML 1.0 does not allow, not even escaped, such as most control characters.
 * https://www.w3.org/TR/xml/#charsets
 */
function xml_strip_invalid_chars(string $text): string {
	$invalidChars = '/[^\x{09}\x{0A}\x{0D}\x{20}-\x{D7FF}\x{E000}-\x{FFFD}\x{10000}-\x{10FFFF}]+/u';
	return preg_replace($invalidChars, '', $text) ?? preg_replace($invalidChars, '', safe_utf8($text)) ?? '';
}

/**
 * Encode a text that is normally already HTML-encoded (as FreshRSS stores titles, links, tags…),
 * as a text node or an attribute value of an XML document.
 * Decoding it first ensures a well-formed result also with unencoded `<` or `&`, entities that only HTML knows,
 * or entities cut by a length limit, without encoding twice the texts that were correctly encoded.
 */
function xml_encode_html_text(string|int|float|bool|null $text): string {
	$text = html_entity_decode((string)$text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
	return htmlspecialchars(xml_strip_invalid_chars($text), ENT_COMPAT | ENT_XML1 | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Remove passwords in FreshRSS logs.
 * See also ../cli/sensitive-log.sh for Web server logs.
 * @param array<string,mixed>|string $log
 * @return array<string,mixed>|string
 */
function sensitive_log(array|string $log): array|string {
	if (is_array($log)) {
		foreach ($log as $k => $v) {
			if (in_array($k, ['api_key', 'Passwd', 'T'], true)) {
				$log[$k] = '██';
			} elseif ((is_array($v) && is_array_keys_string($v)) || is_string($v)) {
				$log[$k] = sensitive_log($v);
			} else {
				return '';
			}
		}
	} elseif (is_string($log)) {
		$log = preg_replace([
				'/\b(auth=.*?\/)[^&]+/i',
				'/\b(Passwd=)[^&]+/i',
				'/\b(Authorization)[^&]+/i',
			], '$1█', $log) ?? '';
	}
	return $log;
}

function cleanCache(int $hours = 720): void {
	// N.B.: GLOB_BRACE is not available on all platforms
	$files = glob(CACHE_PATH . '/*.*', GLOB_NOSORT) ?: [];
	foreach ($files as $file) {
		if (str_ends_with($file, 'index.html')) {
			continue;
		}
		$cacheMtime = @filemtime($file);
		if ($cacheMtime !== false && $cacheMtime < time() - (3600 * $hours)) {
			unlink($file);
		}
	}
}

/**
 * Add native lazy loading with a `loading="lazy"` attribute on img/image/iframe elements
 * that have neither `loading` nor `data-original`, and replace the poster of video elements and the src of track elements
 * by a placeholder, keeping the original in `data-original`, which JavaScript restores when the article is opened.
 * @param string $content Sanitized HTML of an article
 */
function lazyimg(string $content): string {
	if (preg_match('/<(?:img|image|iframe|video|track)\b/i', $content) !== 1) {
		return $content;
	}
	// With the HTML5 parser, the content is parsed in the body, not to lose what follows a stray `</div>`,
	// and with the legacy libxml2 parser, in a `<div>` like in `FreshRSS_SimplePieCustom::sanitizeHTML()`
	$html5 = class_exists(\Dom\HTMLDocument::class, false) && get_parent_class(\Dom\HTMLDocument::class) !== \DOMDocument::class;
	$containerTag = $html5 ? 'body' : 'div';
	$serialize = static function (Dom\HTMLDocument $document, Dom\Element $element) use ($containerTag): string {
		$html = $element instanceof Dom\HTMLElement ? $element->innerHTML : null;
		return is_string($html) ? $html : substr($document->saveHTML($element), strlen("<{$containerTag}>"), -strlen("</{$containerTag}>"));
	};
	/** @return array{Dom\HTMLDocument,Dom\Element,string}|null The document, the container element, and its serialized content */
	$parse = static function (string $html) use ($html5, $containerTag, $serialize): ?array {
		$document = Dom\HTMLDocument::createFromString('<!DOCTYPE html><html><head><meta http-equiv="Content-Type" content="text/html; charset=utf-8" />' .
			'</head><body>' . ($html5 ? '' : '<div>') . $html, LIBXML_NOERROR);
		$element = $document->getElementsByTagName('body')->item(0);
		$element = $html5 ? $element : $element?->firstChild;
		if (!($element instanceof Dom\Element) || $element->localName !== $containerTag || $element->attributes->length > 0) {
			return null;
		}
		return [$document, $element, $serialize($document, $element)];
	};

	try {
		[$document, $element, $html] = $parse($content) ?? [null, null, null];
		if ($document === null || $element === null || $html === null) {
			return $content;
		}
		if ($html5) {
			// Like Web browsers, but the result must be stable when parsed again
			if ($html !== $content && ($parse($html)[2] ?? null) !== $html) {
				return $content;
			}
			// Parsed with scripting disabled, unlike in Web browsers
			if ($element->getElementsByTagName('noscript')->length > 0) {
				return $content;
			}
		} elseif ($html !== $content || (new Dom\XPath($document))->query('//processing-instruction() | //script | //style | //noscript | //plaintext' .
			' | //*[self::iframe or self::noembed or self::noframes or self::textarea or self::title or self::xmp][* or comment()]' .
			// Comments such as `<!-->` or ending with `--!>` are parsed differently by Web browsers, unlike `<!-- FULLCONTENT start //-->`
			' | //comment()[contains(., "-") or contains(., "!") or contains(., "<") or contains(., ">")]')->length > 0) {
			return $content;
		}
	} catch (Throwable) {
		return $content;
	}

	$placeholder = Minz_Url::display('/themes/icons/grey.gif', 'raw');
	$changed = false;
	foreach (['img' => null, 'image' => null, 'iframe' => null, 'video' => 'poster', 'track' => 'src'] as $tagName => $urlAttribute) {
		foreach ($element->getElementsByTagName($tagName) as $node) {
			if (!($node instanceof Dom\Element) || $node->hasAttribute('data-original')) {
				continue;
			}
			if ($urlAttribute === null) {
				if (!$node->hasAttribute('loading')) {
					$node->setAttribute('loading', 'lazy');
					$changed = true;
				}
			} elseif (($url = $node->getAttribute($urlAttribute) ?? '') !== '') {
				$node->setAttribute($urlAttribute, $placeholder);
				$node->setAttribute('data-original', $url);
				$changed = true;
			}
		}
	}
	return $changed ? $serialize($document, $element) : $content;
}

/** @return numeric-string */
function uTimeString(): string {
	$t = gettimeofday();
	// @phpstan-ignore return.type
	return ((string)$t['sec']) . str_pad((string)$t['usec'], 6, '0', STR_PAD_LEFT);
}

function invalidateHttpCache(string $username = ''): bool {
	if (!FreshRSS_user_Controller::checkUsername($username)) {
		Minz_Session::_param('touch', uTimeString());
		$username = Minz_User::name() ?? Minz_User::INTERNAL_USER;
	}
	return FreshRSS_UserDAO::ctouch($username);
}

#[Deprecated('Use Minz_Request::connectionRemoteAddress() instead.')]
function connectionRemoteAddress(): string {
	return Minz_Request::connectionRemoteAddress();
}

#[Deprecated('Use FreshRSS_http_Util::checkTrustedIP() instead.')]
function checkTrustedIP(): bool {
	return FreshRSS_http_Util::checkTrustedIP();
}

/**
 * Remove a directory recursively.
 * From https://www.php.net/rmdir#110489
 */
function recursive_unlink(string $dir): bool {
	if (!is_dir($dir)) {
		return true;
	}

	if (is_link($dir)) {
		if (PHP_OS_FAMILY === "Windows") {
			return rmdir($dir);
		}

		return unlink($dir);
	}

	$files = array_diff(scandir($dir) ?: [], ['.', '..']);
	foreach ($files as $filename) {
		$filename = $dir . '/' . $filename;
		if (is_dir($filename)) {
			@chmod($filename, 0777);
			recursive_unlink($filename);
		} else {
			unlink($filename);
		}
	}

	return rmdir($dir);
}

function _i(string $icon, int $type = FreshRSS_Themes::ICON_DEFAULT): string {
	return FreshRSS_Themes::icon($icon, $type);
}

function errorMessageInfo(string $errorTitle, string $error = ''): string {
	$errorTitle = htmlspecialchars($errorTitle, ENT_NOQUOTES, 'UTF-8');

	$message = '';
	$details = '';
	$error = trim($error);
	// Prevent empty tags by checking if error is not empty first
	if ($error !== '') {
		$error = htmlspecialchars($error, ENT_NOQUOTES, 'UTF-8') . "\n";

		// First line is the main message, other lines are the details
		list($message, $details) = explode("\n", $error, 2);

		$message = "<h2>{$message}</h2>";
		$details = "<pre>{$details}</pre>";
	}

	header("Content-Security-Policy: default-src 'self'; frame-ancestors " .
		(FreshRSS_Context::systemConf()->attributeString('csp.frame-ancestors') ?? "'none'"));
	header('Referrer-Policy: same-origin');

	return <<<MSG
	<!DOCTYPE html><html><header><title>HTTP 500: {$errorTitle}</title></header><body>
	<h1>HTTP 500: {$errorTitle}</h1>
	{$message}
	{$details}
	<hr />
	<small>For help see the documentation: <a href="https://freshrss.github.io/FreshRSS/en/admins/logs_and_errors.html" target="_blank">
	https://freshrss.github.io/FreshRSS/en/admins/logs_and_errors.html</a></small>
	</body></html>
MSG;
}
