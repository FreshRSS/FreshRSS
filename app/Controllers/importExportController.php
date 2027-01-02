<?php
declare(strict_types=1);

/**
 * Controller to handle every import and export actions.
 */
class FreshRSS_importExport_Controller extends FreshRSS_ActionController {

	private FreshRSS_EntryDAO $entryDAO;

	private FreshRSS_FeedDAO $feedDAO;

	private FreshRSS_CategoryDAO $categoryDAO;

	/**
	 * ZIP import safety limits (defence against ZIP bombs / decompression DoS).
	 * A legitimate export is an OPML plus one JSON file per feed, so these ceilings
	 * sit far above any realistic export while keeping import memory bounded.
	 */
	private const IMPORT_ZIP_MAX_MEMBERS = 5000;
	private const IMPORT_ZIP_MEMBER_MAX_SIZE = 64 * 1024 * 1024;
	private const IMPORT_ZIP_TOTAL_MAX_SIZE = 128 * 1024 * 1024;
	private const IMPORT_ZIP_MAX_RATIO = 100;

	/**
	 * Read a ZIP member by name through a stream, aborting once the decompressed
	 * content exceeds $maxBytes. Returns null on read error or when the cap is
	 * exceeded, so a forged/under-reported uncompressed size in the archive
	 * metadata cannot be used to force unbounded memory allocation.
	 */
	private static function readZipMemberCapped(ZipArchive $zip, string $name, int $maxBytes): ?string {
		$stream = $zip->getStream($name);
		if ($stream === false) {
			return null;
		}
		$content = '';
		try {
			while (!feof($stream)) {
				$chunk = fread($stream, 1 << 16);
				if ($chunk === false) {
					return null;
				}
				$content .= $chunk;
				if (strlen($content) > $maxBytes) {
					return null;
				}
			}
		} finally {
			fclose($stream);
		}
		return $content;
	}

	/**
	 * This action is called before every other action in that class. It is
	 * the common boilerplate for every action. It is triggered by the
	 * underlying framework.
	 */
	#[\Override]
	public function firstAction(): void {
		if (!FreshRSS_Auth::hasAccess()) {
			Minz_Error::error(403);
		}

		$this->entryDAO = FreshRSS_Factory::createEntryDao();
		$this->feedDAO = FreshRSS_Factory::createFeedDao();
		$this->categoryDAO = FreshRSS_Factory::createCategoryDao();
	}

	/**
	 * This action displays the main page for import / export system.
	 */
	public function indexAction(): void {
		$this->view->categories = array_filter(
			$this->categoryDAO->listCategories(),
			static fn(FreshRSS_Category $category): bool => !empty($category->feeds()),
		);
		$this->view->feedCount = array_sum(array_map(static fn(FreshRSS_Category $category): int => count($category->feeds()), $this->view->categories));
		FreshRSS_View::prependTitle(_t('sub.import_export.title') . ' · ');
		$this->listSqliteArchives();
	}

	private static function minimumMemory(int|string $mb): void {
		$mb = (int)$mb;
		// `ini_get('memory_limit')` returns e.g. `128M`, or `-1` for unlimited
		$ini = (int)(ini_parse_quantity(ini_get('memory_limit') ?: '0') / 1048576);
		if ($ini >= 0 && $ini < $mb) {
			ini_set('memory_limit', $mb . 'M');
		}
	}

	/**
	 * @throws FreshRSS_Zip_Exception
	 * @throws FreshRSS_ZipMissing_Exception
	 * @throws Minz_ConfigurationNamespaceException
	 * @throws Minz_PDOConnectionException
	 */
	public function importFile(string $name, string $path, ?string $username = null): bool {
		self::minimumMemory(256);

		$this->entryDAO = FreshRSS_Factory::createEntryDao($username);
		$this->feedDAO = FreshRSS_Factory::createFeedDao($username);
		$this->categoryDAO = FreshRSS_Factory::createCategoryDao($username);

		$type_file = self::guessFileType($name);

		$list_files = [
			'opml' => [],
			'json_starred' => [],
			'json_feed' => [],
			'ttrss_starred' => [],
		];

		// We try to list all files according to their type
		$skipped = false;
		if ('zip' === $type_file && extension_loaded('zip')) {
			$zip = new ZipArchive();
			$result = $zip->open($path);
			if (true !== $result) {
				// zip_open cannot open file: something is wrong
				throw new FreshRSS_Zip_Exception($result);
			}
			$accepted = 0;
			$totalUncompressed = 0;
			for ($i = 0; $i < $zip->numFiles; $i++) {
				$entryName = $zip->getNameIndex($i);
				if ($entryName === false) {
					continue;
				}
				$type_zipfile = self::guessFileType($entryName);
				if ('unknown' === $type_zipfile) {
					continue;
				}
				if ($zip->locateName($entryName) !== $i) {
					// Duplicate entry name: keep only the first occurrence
					continue;
				}
				// Reject obvious ZIP bombs cheaply from the central-directory metadata...
				$stat = $zip->statIndex($i);
				$declaredSize = is_array($stat) ? (int)($stat['size'] ?? 0) : 0;
				$compSize = is_array($stat) ? (int)($stat['comp_size'] ?? 0) : 0;
				if ($declaredSize > self::IMPORT_ZIP_MEMBER_MAX_SIZE
					|| ($compSize > 0 && $declaredSize / $compSize > self::IMPORT_ZIP_MAX_RATIO)) {
					Minz_Log::warning('Import: skipping oversized/over-compressed ZIP member: ' . $entryName);
					$skipped = true;
					continue;
				}
				if ($accepted >= self::IMPORT_ZIP_MAX_MEMBERS) {
					Minz_Log::warning('Import: ZIP member budget reached, remaining members skipped');
					$skipped = true;
					break;
				}
				// ...then enforce the real decompressed size while streaming, since the
				// declared metadata above is attacker-controlled and can under-report.
				$content = self::readZipMemberCapped($zip, $entryName, self::IMPORT_ZIP_MEMBER_MAX_SIZE);
				if ($content === null) {
					Minz_Log::warning('Import: skipping unreadable/over-limit ZIP member: ' . $entryName);
					$skipped = true;
					continue;
				}
				$totalUncompressed += strlen($content);
				if ($totalUncompressed > self::IMPORT_ZIP_TOTAL_MAX_SIZE) {
					Minz_Log::warning('Import: ZIP total size reached, remaining members skipped');
					$skipped = true;
					break;
				}
				$list_files[$type_zipfile][] = $content;
				$accepted++;
			}
			$zip->close();
		} elseif ('zip' === $type_file) {
			// ZIP extension is not loaded
			throw new FreshRSS_ZipMissing_Exception();
		} elseif ('txt' === $type_file) {
			$contents = file_get_contents($path);
			if (is_string($contents)) {
				$list_files['opml'][] = self::txtToOpml($contents);
			}
		} elseif ('unknown' !== $type_file) {
			$list_files[$type_file][] = file_get_contents($path);
		}

		// Import file contents.
		// OPML first(so categories and feeds are imported)
		// Starred articles then so the "favourite" status is already set
		// And finally all other files.
		$ok = !$skipped;

		$importService = new FreshRSS_Import_Service($username);

		foreach ($list_files['opml'] as $opml_file) {
			if ($opml_file === false) {
				continue;
			}
			$importService->importOpml($opml_file, trusted_source: true);
			if (!$importService->lastStatus()) {
				$ok = false;
				if (FreshRSS_Context::$isCli) {
					fwrite(STDERR, 'FreshRSS error during OPML import' . "\n");
				} else {
					Minz_Log::warning('Error during OPML import');
				}
			}
		}
		foreach ($list_files['json_starred'] as $article_file) {
			if (!is_string($article_file) || !$this->importJson($article_file, true)) {
				$ok = false;
				if (FreshRSS_Context::$isCli) {
					fwrite(STDERR, 'FreshRSS error during JSON stars import' . "\n");
				} else {
					Minz_Log::warning('Error during JSON stars import');
				}
			}
		}
		foreach ($list_files['json_feed'] as $article_file) {
			if (!is_string($article_file) || !$this->importJson($article_file)) {
				$ok = false;
				if (FreshRSS_Context::$isCli) {
					fwrite(STDERR, 'FreshRSS error during JSON feeds import' . "\n");
				} else {
					Minz_Log::warning('Error during JSON feeds import');
				}
			}
		}
		foreach ($list_files['ttrss_starred'] as $article_file) {
			$json = is_string($article_file) ? $this->ttrssXmlToJson($article_file) : false;
			if ($json === false || !$this->importJson($json, true)) {
				$ok = false;
				if (FreshRSS_Context::$isCli) {
					fwrite(STDERR, 'FreshRSS error during TT-RSS articles import' . "\n");
				} else {
					Minz_Log::warning('Error during TT-RSS articles import');
				}
			}
		}

		return $ok;
	}

	/**
	 * This action handles import action.
	 *
	 * It must be reached by a POST request.
	 *
	 * Parameters are:
	 *   - file (default: nothing!)
	 *   - opml_url (default: nothing!), used instead of file
	 * Available file types are: zip, json or xml.
	 */
	public function importAction(): void {
		if (!Minz_Request::isPost()) {
			Minz_Request::forward(['c' => 'importExport', 'a' => 'index'], true);
		}

		$opml_url = Minz_Request::paramString('opml_url', plaintext: true);
		if ($opml_url !== '') {
			$this->importOpmlUrl($opml_url);
			return;
		}

		$file = $_FILES['file'] ?? null;
		$status_file = is_array($file) ? $file['error'] ?? -1 : -1;

		if (!is_array($file) || $status_file !== 0 || !is_string($file['name'] ?? null) || !is_string($file['tmp_name'] ?? null)) {
			Minz_Log::warning('File cannot be uploaded. Error code: ' . (is_numeric($status_file) ? $status_file : -1));
			Minz_Request::bad(_t('feedback.import_export.file_cannot_be_uploaded'), [ 'c' => 'importExport', 'a' => 'index' ]);
			return;
		}

		if (function_exists('set_time_limit')) {
			@set_time_limit(300);
		}

		$error = false;
		try {
			$error = !$this->importFile($file['name'], $file['tmp_name']);
		} catch (FreshRSS_ZipMissing_Exception) {
			Minz_Request::bad(
				_t('feedback.import_export.no_zip_extension'),
				['c' => 'importExport', 'a' => 'index']
			);
		} catch (FreshRSS_Zip_Exception $ze) {
			Minz_Log::warning('ZIP archive cannot be imported. Error code: ' . $ze->zipErrorCode());
			Minz_Request::bad(
				_t('feedback.import_export.zip_error'),
				['c' => 'importExport', 'a' => 'index']
			);
		}

		// And finally, we get import status and redirect to the home page
		$content_notif = $error ? _t('feedback.import_export.feeds_imported_with_errors') : _t('feedback.import_export.feeds_imported');
		Minz_Request::good(
			$content_notif,
			showNotification: FreshRSS_Context::userConf()->good_notification_timeout > 0
		);
	}

	/**
	 * @param non-empty-string $url
	 */
	private function importOpmlUrl(string $url): void {
		$opml = FreshRSS_http_Util::httpGet($url, type: 'opml')['body'];
		if (!str_contains($opml, '<opml')) {
			Minz_Request::bad(
				_t('feedback.sub.feed.not_added', htmlspecialchars($url, ENT_COMPAT, 'UTF-8')),
				['c' => 'importExport', 'a' => 'index']
			);
			return;
		}

		$importService = new FreshRSS_Import_Service();
		$importService->importOpml($opml);
		Minz_Request::good(
			$importService->lastStatus() ? _t('feedback.import_export.feeds_imported') : _t('feedback.import_export.feeds_imported_with_errors'),
			showNotification: FreshRSS_Context::userConf()->good_notification_timeout > 0
		);
	}

	/**
	 * This method tries to guess the file type based on its name.
	 *
	 * It is a *very* basic guess file type function. Only based on filename.
	 * That could be improved but should be enough for what we have to do.
	 */
	private static function guessFileType(string $filename): string {
		if (str_ends_with($filename, '.zip')) {
			return 'zip';
		} elseif (str_ends_with($filename, '.txt')) {
			return 'txt';
		} elseif (stripos($filename, 'opml') !== false) {
			return 'opml';
		} elseif (str_ends_with($filename, '.json')) {
			if (str_contains($filename, 'starred')) {
				return 'json_starred';
			} else {
				return 'json_feed';
			}
		} elseif (str_ends_with($filename, '.xml')) {
			if (preg_match('/Tiny|tt-?rss/i', $filename)) {
				return 'ttrss_starred';
			} else {
				return 'opml';
			}
		}
		return 'unknown';
	}

	/**
	 * Wraps a newline-separated list of feed URLs into a minimal OPML document
	 * so it can be imported through the existing OPML pipeline.
	 */
	private static function txtToOpml(string $contents): string {
		$utf8BOM = "\xEF\xBB\xBF";
		$contents = preg_replace('/^' . $utf8BOM . '/', '', $contents) ?? $contents;
		$outlines = '';
		foreach (preg_split('/\R/', $contents) ?: [] as $line) {
			$url = trim($line);
			if ($url === '' || str_starts_with($url, '#') || str_starts_with($url, '<')) {
				continue;
			}
			if (filter_var($url, FILTER_VALIDATE_URL) === false) {
				$message = 'TXT import: skipping invalid URL “' . \SimplePie\Misc::url_remove_credentials($url) . '”';
				if (FreshRSS_Context::$isCli) {
					fwrite(STDERR, $message . "\n");
				} else {
					Minz_Log::warning($message);
				}
				continue;
			}
			$escaped = htmlspecialchars($url, ENT_COMPAT | ENT_XML1, 'UTF-8');
			$outlines .= '<outline type="rss" text="' . $escaped . '" xmlUrl="' . $escaped . '" />' . "\n";
		}
		return '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
			. '<opml version="2.0"><body>' . "\n"
			. $outlines
			. '</body></opml>' . "\n";
	}

	/**
	 * @return string|false JSON, or false if the file is invalid XML
	 */
	private function ttrssXmlToJson(string $xml): string|false {
		try {
			$dom = @Dom\XMLDocument::createFromString($xml, LIBXML_NOERROR);
		} catch (Throwable $ex) { // @phpstan-ignore catch.neverThrown (Dom\XMLDocument::createFromString() does throw)
			Minz_Log::warning('Error during TT-RSS articles import: ' . $ex->getMessage());
			return false;
		}
		if (($dom->doctype?->entities->length ?? 0) > 0) {
			// Every read of a value would expand, with no limit, the entities that the document declares
			Minz_Log::warning('Error during TT-RSS articles import: XML entities are not supported');
			return false;
		}
		$domElement = $dom->documentElement;
		$table = ['items' => []];
		if ($domElement !== null) {
			foreach ($domElement->childNodes as $article) {
				if (!$article instanceof Dom\Element || $article->nodeName !== 'article') {
					continue;
				}
				$item = [];
				foreach ($article->childNodes as $child) {
					if ($child instanceof Dom\Element) {
						$item[$child->nodeName] = $child->textContent;
					}
				}
				$item = array_filter($item, static fn($v): bool => trim($v) !== '');
				$item['updated'] = isset($item['updated']) ? strtotime($item['updated']) : '';
				$item['published'] = $item['updated'];
				$item['content'] = ['content' => $item['content'] ?? ''];
				$item['categories'] = is_string($item['tag_cache'] ?? null) ? array_map(trim(...), explode(',', $item['tag_cache'])) : [];
				if (!empty($item['marked'])) {
					$item['categories'][] = 'user/-/state/com.google/starred';
				}
				if (!empty($item['published'])) {
					$item['categories'][] = 'user/-/state/com.google/broadcast';
				}
				if (is_string($item['label_cache'] ?? null)) {
					$labels_cache = json_decode($item['label_cache'], true);
					if (is_array($labels_cache)) {
						foreach ($labels_cache as $label_cache) {
							if (is_array($label_cache) && !empty($label_cache[1]) && is_string($label_cache[1])) {
								$item['categories'][] = 'user/-/label/' . trim($label_cache[1]);
							}
						}
					}
				}
				$item['alternate'] = [['href' => $item['link'] ?? '']];
				$item['origin'] = [
					'title' => $item['feed_title'] ?? '',
					'feedUrl' => $item['feed_url'] ?? '',
				];
				$item['id'] = $item['guid'] ?? ($item['feed_url'] ?? $item['published']);
				$item['guid'] = $item['id'];
				$table['items'][] = $item;
			}
		}
		return json_encode($table);
	}

	/**
	 * This method import a JSON-based file (Google Reader format).
	 *
	 * $article_file the JSON file content.
	 * true if articles from the file must be starred.
	 * @return bool false if an error occurred, true otherwise.
	 * @throws Minz_ConfigurationNamespaceException
	 * @throws Minz_PDOConnectionException
	 */
	private function importJson(string $article_file, bool $starred = false): bool {
		$article_object = json_decode($article_file, true);
		if (!is_array($article_object)) {
			if (FreshRSS_Context::$isCli) {
				fwrite(STDERR, 'FreshRSS error trying to import a non-JSON file' . "\n");
			} else {
				Minz_Log::warning('Try to import a non-JSON file');
			}
			return false;
		}
		$items = $article_object['items'] ?? $article_object;
		unset($article_object);
		if (!is_array($items)) {
			$items = [];
		}

		$mark_as_read = FreshRSS_Context::userConf()->mark_when['reception'] ? 1 : 0;

		$error = false;
		$article_to_feed = [];

		$feeds = $this->feedDAO->listFeeds();
		$nb_feeds = count($feeds);
		// JSON exports do not contain the credentials of the feed URLs
		$feedsByPublicUrl = array_combine(array_map(static fn(FreshRSS_Feed $f): string => $f->url(includeCredentials: false), $feeds), $feeds);
		$newFeedGuids = [];
		$limits = FreshRSS_Context::systemConf()->limits;

		// First, we check feeds of articles are in DB (and add them if needed).
		foreach ($items as $k => &$item) {
			if (!is_array($item)) {
				continue;
			}
			if (!is_string($item['guid'] ?? null) && is_string($item['id'] ?? null)) {
				$item['guid'] = $item['id'];
			}
			if (!is_string($item['guid'] ?? null)) {
				continue;
			}
			$item['guid'] = htmlspecialchars($item['guid'], ENT_COMPAT, 'UTF-8', double_encode: false);
			if (!is_array($item['origin'] ?? null)) {
				$item['origin'] = [];
			}
			if (!is_string($item['origin']['title'] ?? null) || trim($item['origin']['title']) === '') {
				$item['origin']['title'] = 'Import';
			}
			if (is_string($item['origin']['feedUrl'] ?? null)) {
				$feedUrl = $item['origin']['feedUrl'];
			} elseif (is_string($item['origin']['streamId'] ?? null) && str_starts_with($item['origin']['streamId'], 'feed/')) {
				$feedUrl = substr($item['origin']['streamId'], 5);	//Google Reader
				$item['origin']['feedUrl'] = $feedUrl;
			} elseif (is_string($item['origin']['htmlUrl'] ?? null)) {
				$feedUrl = $item['origin']['htmlUrl'];
			} else {
				$feedUrl = 'http://import.localhost/import.xml';
				$item['origin']['feedUrl'] = $feedUrl;
				$item['origin']['disable'] = 'true';
			}
			$feedUrlOriginal = $feedUrl;
			$feedUrl = Minz_Helper::htmlspecialchars_utf8(FreshRSS_http_Util::checkUrl($feedUrl) ?: '');
			try {
				$feed = new FreshRSS_Feed($feedUrl);
			} catch (FreshRSS_BadUrl_Exception) {
				Minz_Log::warning('Could not add feed with invalid URL "' . \SimplePie\Misc::url_remove_credentials($feedUrlOriginal) . '" during JSON import');
				continue;
			}
			$feed = $this->feedDAO->searchByUrl($feed->url()) ?? $feedsByPublicUrl[$feed->url()] ?? null;

			if ($feed === null) {
				// Feed does not exist in DB,we should to try to add it.
				if ((!FreshRSS_Context::$isCli) && ($nb_feeds >= $limits['max_feeds'])) {
					// Oops, no more place!
					Minz_Log::warning(_t('feedback.sub.feed.over_max', $limits['max_feeds']));
				} else {
					$origin = array_filter($item['origin'], fn($value, $key): bool => is_string($key) && is_string($value), ARRAY_FILTER_USE_BOTH);
					$feed = $this->addFeedJson($origin);
				}

				if ($feed === null) {
					// Still null? It means something went wrong.
					$error = true;
				} else {
					$nb_feeds++;
				}
			}

			if ($feed !== null) {
				$article_to_feed[$k] = $feed->id();
				$newFeedGuids['f_' . $feed->id()] ??= [];
				$newFeedGuids['f_' . $feed->id()][] = safe_ascii($item['guid']);
			}
		}
		unset($item);

		$tagDAO = FreshRSS_Factory::createTagDao();
		$labels = FreshRSS_Context::labels();
		$knownLabels = [];
		foreach ($labels as $label) {
			$knownLabels[$label->name()]['id'] = $label->id();
			$knownLabels[$label->name()]['articles'] = [];
		}
		unset($labels);

		// For each feed, check existing GUIDs already in database.
		$existingHashForGuids = [];
		foreach ($newFeedGuids as $feedId => $newGuids) {
			$existingHashForGuids[$feedId] = $this->entryDAO->listHashForFeedGuids((int)substr($feedId, 2), $newGuids);
		}
		unset($newFeedGuids);

		// Then, articles are imported.
		$newGuids = [];
		$this->entryDAO->beginTransaction();
		foreach ($items as $k => $item) {
			unset($items[$k]);
			if (!is_array($item) || empty($item['guid']) || !is_string($item['guid']) || empty($article_to_feed[$k])) {
				// Related feed does not exist for this entry, do nothing.
				continue;
			}

			$feed_id = $article_to_feed[$k];
			$author = is_string($item['author'] ?? null) ? Minz_Helper::htmlspecialchars_utf8(htmlspecialchars_decode($item['author'], ENT_QUOTES)) : '';
			$is_starred = null; // null is used to preserve the current state if that item exists and is already starred
			$is_read = null;
			$tags = is_array($item['categories'] ?? null) ? $item['categories'] : [];
			$labels = [];
			for ($i = count($tags) - 1; $i >= 0; $i--) {
				$tag = $tags[$i];
				if (!is_string($tag)) {
					unset($tags[$i]);
					continue;
				}
				$tag = trim($tag);
				if (preg_match('%^user/[A-Za-z0-9_-]+/%', $tag)) {
					if (preg_match('%^user/[A-Za-z0-9_-]+/state/com.google/starred$%', $tag)) {
						$is_starred = true;
					} elseif (preg_match('%^user/[A-Za-z0-9_-]+/state/com.google/read$%', $tag)) {
						$is_read = true;
					} elseif (preg_match('%^user/[A-Za-z0-9_-]+/state/com.google/unread$%', $tag)) {
						$is_read = false;
					} elseif (preg_match('%^user/[A-Za-z0-9_-]+/label/\s*(?P<tag>.+?)\s*$%', $tag, $matches)) {
						$labels[] = Minz_Helper::htmlspecialchars_utf8($matches['tag']);
					}
					unset($tags[$i]);
				}
			}
			$tags = Minz_Helper::htmlspecialchars_utf8(array_values(array_filter($tags, is_string(...))));
			if ($starred && !$is_starred) {
				//If the article has no label, mark it as starred (old format)
				$is_starred = empty($labels);
			}
			$is_read ??= isset($existingHashForGuids['f_' . $feed_id][trim($item['guid'])]) ? null : $mark_as_read;	// null as above

			if (is_array($item['alternate'] ?? null) && is_array($item['alternate'][0] ?? null) && is_string($item['alternate'][0]['href'] ?? null)) {
				$url = $item['alternate'][0]['href'];
			} elseif (is_string($item['url'] ?? null)) {
				$url = $item['url'];	//FeedBin
			} else {
				$url = '';
			}
			$url = Minz_Helper::htmlspecialchars_utf8(FreshRSS_http_Util::checkUrl($url) ?: '');

			$title = is_string($item['title'] ?? null) ? $item['title'] : $url;
			$title = Minz_Helper::htmlspecialchars_utf8(htmlspecialchars_decode($title, ENT_QUOTES));

			if (is_array($item['content'] ?? null) && is_string($item['content']['content'] ?? null)) {
				$content = $item['content']['content'];
			} elseif (is_array($item['summary'] ?? null) && is_string($item['summary']['content'] ?? null)) {
				$content = $item['summary']['content'];
			} elseif (is_string($item['content'] ?? null)) {
				$content = $item['content'];	//FeedBin
			} else {
				$content = '';
			}
			$content = FreshRSS_SimplePieCustom::sanitizeHTML($content, $url);

			if (is_int($item['published'] ?? null) || is_string($item['published'] ?? null)) {
				$published = (string)$item['published'];
			} elseif (is_int($item['timestampUsec'] ?? null) || is_string($item['timestampUsec'] ?? null)) {
				$published = substr((string)$item['timestampUsec'], 0, -6);
			} elseif (is_int($item['updated'] ?? null) || is_string($item['updated'] ?? null)) {
				$published = (string)$item['updated'];
			} else {
				$published = '0';
			}
			if (!ctype_digit($published)) {
				$published = (string)(strtotime($published) ?: 0);
			}
			if (strlen($published) > 10) {	// Milliseconds, e.g. Feedly
				$published = substr($published, 0, -3);
				if (!is_numeric($published)) {
					$published = '0';	// For PHPStan
				}
			}

			$entry = new FreshRSS_Entry(
				$feed_id, $item['guid'], $title, $author,
				$content, $url, $published, $is_read, $is_starred
			);
			$entry->_id(uTimeString());
			$entry->_tags($tags);

			if (isset($newGuids[$feed_id][$entry->guid()])) {
				continue;	//Skip subsequent articles with same GUID in the same feed
			}
			$newGuids[$feed_id][$entry->guid()] = true;

			$enclosures = [];
			foreach (is_array($item['enclosure'] ?? null) ? $item['enclosure'] : [] as $media) {
				if (is_array($media) && is_string($media['href'] ?? null) && \SimplePie\Misc::is_remote_uri($media['href'])) {
					$enclosure = ['url' => Minz_Helper::htmlspecialchars_utf8(htmlspecialchars_decode($media['href'], ENT_QUOTES))];
					if (is_string($media['type'] ?? null) && $media['type'] !== '') {
						$enclosure['type'] = $media['type'];
					}
					if (is_numeric($media['length'] ?? null)) {
						$enclosure['length'] = (int)$media['length'];
					}
					$enclosures[] = $enclosure;
				}
			}
			if ($enclosures !== []) {
				$entry->_attribute('enclosures', $enclosures);
			}

			$entry = Minz_ExtensionManager::callHook(Minz_HookType::EntryBeforeInsert, $entry);
			if (!($entry instanceof FreshRSS_Entry)) {
				// An extension has returned a null value, there is nothing to insert.
				continue;
			}

			$entry->_lastSeen(time());
			if (isset($existingHashForGuids['f_' . $feed_id][$entry->guid()])) {
				$entry = Minz_ExtensionManager::callHook(Minz_HookType::EntryBeforeUpdate, $entry);
				if (!($entry instanceof FreshRSS_Entry)) {
					// An extension has returned a null value, there is nothing to insert.
					continue;
				}

				$ok = $this->entryDAO->updateEntry($entry->toArray());
			} else {
				$entry = Minz_ExtensionManager::callHook(Minz_HookType::EntryBeforeAdd, $entry);
				if (!($entry instanceof FreshRSS_Entry)) {
					// An extension has returned a null value, there is nothing to insert.
					continue;
				}

				$ok = $this->entryDAO->addEntry($entry->toArray());
			}

			foreach ($labels as $labelName) {
				if (empty($knownLabels[$labelName]['id'])) {
					$labelId = $tagDAO->searchByName($labelName)?->id() ?? $tagDAO->addTag(['name' => $labelName]);
					$knownLabels[$labelName]['id'] = $labelId;
					$knownLabels[$labelName]['articles'] = [];
				}
				$knownLabels[$labelName]['articles'][] = [
					//'id' => $entry->id(),	//ID changes after commitNewEntries()
					'id_feed' => $entry->feedId(),
					'guid' => $entry->guid(),
				];
			}

			$error |= ($ok === false);
			unset($entry, $tags, $enclosures, $content);
		}
		unset($items, $existingHashForGuids, $article_to_feed, $newGuids);
		$this->entryDAO->commit();

		$this->entryDAO->beginTransaction();
		$this->entryDAO->commitNewEntries();
		$this->feedDAO->updateCachedValues();
		$this->entryDAO->commit();

		$this->entryDAO->beginTransaction();
		foreach ($knownLabels as $labelName => $knownLabel) {
			$labelId = $knownLabel['id'];
			if (!$labelId) {
				continue;
			}
			foreach ($knownLabel['articles'] as $article) {
				$entryId = $this->entryDAO->searchIdByGuid($article['id_feed'], $article['guid']);
				if ($entryId != null) {
					$tagDAO->tagEntry($labelId, $entryId);
				} else {
					Minz_Log::warning('Could not add label "' . $labelName . '" to entry "' . $article['guid'] . '" in feed ' . $article['id_feed']);
				}
			}
		}
		$this->entryDAO->commit();

		return !$error;
	}

	/**
	 * This method import a JSON-based feed (Google Reader format).
	 *
	 * @param array<string,string> $origin represents a feed.
	 * @return FreshRSS_Feed|null if feed is in database at the end of the process, else null.
	 */
	private function addFeedJson(array $origin): ?FreshRSS_Feed {
		$return = null;
		if (!empty($origin['feedUrl'])) {
			$url = $origin['feedUrl'];
		} elseif (!empty($origin['htmlUrl'])) {
			$url = $origin['htmlUrl'];
		} else {
			return null;
		}
		$url = Minz_Helper::htmlspecialchars_utf8(FreshRSS_http_Util::checkUrl($url) ?: '');
		if (!empty($origin['htmlUrl'])) {
			$website = $origin['htmlUrl'];
		} elseif (!empty($origin['feedUrl'])) {
			$website = $origin['feedUrl'];
		} else {
			$website = '';
		}
		$website = Minz_Helper::htmlspecialchars_utf8(FreshRSS_http_Util::checkUrl($website) ?: '');
		$name = empty($origin['title']) ? $website : $origin['title'];
		$name = Minz_Helper::htmlspecialchars_utf8(htmlspecialchars_decode($name, ENT_QUOTES));

		$cat_id = FreshRSS_CategoryDAO::DEFAULTCATEGORYID;
		$cat_name = Minz_Helper::htmlspecialchars_utf8(trim($origin['category'] ?? ''));
		if ($cat_name !== '') {
			$new_cat = $this->categoryDAO->searchByName($cat_name);
			$cat_id = $new_cat?->id() ?: 0;
			if ($cat_id === 0) {
				$limits = FreshRSS_Context::systemConf()->limits;
				if ($limits['max_categories'] > 0 && $this->categoryDAO->count() >= $limits['max_categories']) {
					Minz_Log::warning(_t('feedback.sub.category.over_max', $limits['max_categories']));
				} else {
					$cat_id = $this->categoryDAO->addCategory(['name' => $cat_name]) ?: 0;
				}
			}
			if ($cat_id === 0) {
				$cat_id = FreshRSS_CategoryDAO::DEFAULTCATEGORYID;
			}
		}

		try {
			// Create a Feed object and add it in database.
			$feed = new FreshRSS_Feed($url);
			$feed->_categoryId($cat_id);
			$feed->_name($name);
			$feed->_website($website);
			if (!empty($origin['disable'])) {
				$feed->_mute(true);
			}

			// Call the extension hook
			$feed = Minz_ExtensionManager::callHook(Minz_HookType::FeedBeforeInsert, $feed);
			if ($feed instanceof FreshRSS_Feed) {
				// addFeedObject checks if feed is already in DB so nothing else to
				// check here.
				$id = $this->feedDAO->addFeedObject($feed);

				if ($id !== false) {
					$feed->_id($id);
					$return = $feed;
				}
			}
		} catch (FreshRSS_Feed_Exception $e) {
			if (FreshRSS_Context::$isCli) {
				fwrite(STDERR, 'FreshRSS error during JSON feed import: ' . $e->getMessage() . "\n");
			} else {
				Minz_Log::warning($e->getMessage());
			}
		}

		return $return;
	}

	/**
	 * This action handles export action.
	 *
	 * This action must be reached by a POST request.
	 *
	 * Parameters are:
	 *   - export_opml (default: false)
	 *   - export_starred (default: false)
	 *   - export_labelled (default: false)
	 *   - export_feeds (default: []) a list of feed ids
	 */
	public function exportAction(): void {
		if (!Minz_Request::isPost()) {
			Minz_Request::forward(['c' => 'importExport', 'a' => 'index'], true);
			return;
		}

		$username = Minz_User::name() ?? '_';
		$export_service = new FreshRSS_Export_Service($username);

		$export_opml = Minz_Request::paramBoolean('export_opml');
		$export_starred = Minz_Request::paramBoolean('export_starred');
		$export_labelled = Minz_Request::paramBoolean('export_labelled');
		/** @var array<numeric-string> */
		$export_feeds = Minz_Request::paramArray('export_feeds');
		$max_number_entries = 50;

		$exported_files = [];

		if ($export_opml) {
			[$filename, $path] = $export_service->generateOpml();
			$exported_files[$filename] = $path;
		}

		// Starred and labelled entries are merged in the same `starred` file
		// to avoid duplication of content.
		if ($export_starred && $export_labelled) {
			[$filename, $path] = $export_service->generateStarredEntries('ST');
			$exported_files[$filename] = $path;
		} elseif ($export_starred) {
			[$filename, $path] = $export_service->generateStarredEntries('S');
			$exported_files[$filename] = $path;
		} elseif ($export_labelled) {
			[$filename, $path] = $export_service->generateStarredEntries('T');
			$exported_files[$filename] = $path;
		}

		foreach ($export_feeds as $feed_id) {
			$result = $export_service->generateFeedEntries((int)$feed_id, $max_number_entries);
			if ($result === null) {
				// It means the actual feed_id doesn’t correspond to any existing feed
				continue;
			}

			[$filename, $path] = $result;
			$exported_files[$filename] = $path;
		}

		$nb_files = count($exported_files);
		if ($nb_files <= 0) {
			// There’s nothing to do, there are no files to export
			Minz_Request::forward(['c' => 'importExport', 'a' => 'index'], true);
			return;
		}

		if ($nb_files === 1) {
			// If we only have one file, we just export it as it is
			$filename = key($exported_files);
			$path = $exported_files[$filename];
		} else {
			// More files? Let’s compress them in a Zip archive
			if (!extension_loaded('zip')) {
				// Oops, there is no ZIP extension!
				Minz_Request::bad(
					_t('feedback.import_export.export_no_zip_extension'),
					['c' => 'importExport', 'a' => 'index']
				);
				return;
			}

			[$filename, $path] = $export_service->zip($exported_files);
		}

		if (!is_string($path)) {
			Minz_Request::bad(_t('feedback.import_export.zip_error'), ['c' => 'importExport', 'a' => 'index']);
			return;
		}

		$content_type = self::filenameToContentType($filename);
		header('Content-Type: ' . $content_type);
		header('Content-disposition: attachment; filename="' . $filename . '"');

		$this->view->_layout(null);
		$this->view->exportPath = $path;
	}

	/**
	 * Return the Content-Type corresponding to a filename.
	 *
	 * If the type of the filename is not supported, it returns
	 * `application/octet-stream` by default.
	 */
	private static function filenameToContentType(string $filename): string {
		$filetype = self::guessFileType($filename);
		return match ($filetype) {
			'zip' => 'application/zip',
			'opml' => 'application/xml; charset=utf-8',
			'json_starred', 'json_feed' => 'application/json; charset=utf-8',
			default => 'application/octet-stream',
		};
	}

	private const REGEX_SQLITE_FILENAME = '/^(?![.-])[0-9a-zA-Z_.@ #&()~\-]{1,128}\.sqlite$/';

	private function listSqliteArchives(): void {
		$this->view->sqliteArchives = [];
		$files = glob(USERS_PATH . '/' . Minz_User::name() . '/*.sqlite', GLOB_NOSORT) ?: [];
		foreach ($files as $file) {
			$archive = [
				'name' => basename($file),
				'size' => @filesize($file),
				'mtime' => @filemtime($file),
			];
			if ($archive['size'] != false && $archive['mtime'] != false && preg_match(self::REGEX_SQLITE_FILENAME, $archive['name'])) {
				$this->view->sqliteArchives[] = $archive;
			}
		}
		// Sort by time, newest first:
		usort($this->view->sqliteArchives, static fn(array $a, array $b): int => $b['mtime'] <=> $a['mtime']);
	}

	public function sqliteAction(): void {
		if (!Minz_Request::isPost()) {
			Minz_Request::forward(['c' => 'importExport', 'a' => 'index'], true);
		}
		$sqlite = Minz_Request::paramString('sqlite');
		if (!preg_match(self::REGEX_SQLITE_FILENAME, $sqlite)) {
			Minz_Error::error(404);
			return;
		}
		$path = USERS_PATH . '/' . Minz_User::name() . '/' . $sqlite;
		if (!file_exists($path) || @filesize($path) == false || @filemtime($path) == false) {
			Minz_Error::error(404);
			return;
		}

		$this->view->sqlitePath = $path;
		$this->view->sqliteName = basename($path);
		if ($this->view->sqliteName === 'db.sqlite') {
			$username = Minz_User::name() ?? '_';
			$date = date('Y-m-d_H-i-s', filemtime($path) ?: time());	// @phpstan-ignore ternary.alwaysTrue (for additional safety)
			$this->view->sqliteName = 'freshrss_' . $username . '_' . $date . '_db.sqlite';
		}
		$this->view->_layout(null);
	}
}
