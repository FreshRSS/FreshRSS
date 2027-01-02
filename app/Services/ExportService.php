<?php
declare(strict_types=1);

/**
 * Provide useful methods to generate files to export.
 */
class FreshRSS_Export_Service {

	private readonly FreshRSS_CategoryDAO $category_dao;

	private readonly FreshRSS_FeedDAO $feed_dao;

	private readonly FreshRSS_EntryDAO $entry_dao;

	private readonly FreshRSS_TagDAO $tag_dao;

	final public const FRSS_NAMESPACE = 'https://freshrss.org/opml';
	final public const TYPE_HTML_XPATH = 'HTML+XPath';
	final public const TYPE_XML_XPATH = 'XML+XPath';
	final public const TYPE_RSS_ATOM = 'rss';
	final public const TYPE_JSON_DOTPATH = 'JSON+DotPath';	// Legacy 1.24.0-dev
	final public const TYPE_JSON_DOTNOTATION = 'JSON+DotNotation';
	final public const TYPE_JSONFEED = 'JSONFeed';
	final public const TYPE_HTML_XPATH_JSON_DOTNOTATION = 'HTML+XPath+JSON+DotNotation';
	final public const TYPE_PLAIN_TEXT = 'text';
	final public const TYPE_LABEL = 'label';
	final public const TYPE_FILTER = 'filter';

	final public const PRIORITY_IMPORTANT = 'important';
	final public const PRIORITY_MAIN_STREAM = 'main';
	final public const PRIORITY_CATEGORY = 'category';
	final public const PRIORITY_FEED = 'feed';
	final public const PRIORITY_HIDDEN = 'hidden';

	/**
	 * Build the RSS outlines of a list of feeds.
	 * @param array<FreshRSS_Feed> $feeds
	 * @param bool $includeSensitiveCurlParams whether to include sensitive cURL parameters and credentials
	 * @return list<array<string,string|bool|int>>
	 */
	public static function feedsToOutlines(array $feeds, bool $excludeMutedFeeds = false,
			bool $includeSensitiveCurlParams = false, bool $includeFeedIds = false): array {
		$outlines = [];
		foreach ($feeds as $feed) {
			if ($feed->mute() && $excludeMutedFeeds) {
				continue;
			}

			$outline = [
				'text' => htmlspecialchars_decode($feed->name(), ENT_QUOTES),
				'type' => self::TYPE_RSS_ATOM,
				'xmlUrl' => htmlspecialchars_decode($feed->url($includeSensitiveCurlParams), ENT_QUOTES),
				'htmlUrl' => htmlspecialchars_decode($feed->website(), ENT_QUOTES),
				'description' => htmlspecialchars_decode($feed->description(), ENT_QUOTES),
			];
			if ($includeFeedIds) {
				$outline['frss:id'] = (string)$feed->id();
			}
			if (!$includeSensitiveCurlParams) {
				// Attempt to also remove credentials from other potentially credential-bearing fields, e.g. imported from third-party OPML
				$outline['htmlUrl'] = \SimplePie\Misc::url_remove_credentials($outline['htmlUrl']);
				$outline['description'] = \SimplePie\Misc::url_remove_credentials($outline['description']);
			}

			switch ($feed->kind()) {
				case FreshRSS_Feed::KIND_HTML_XPATH:
					$outline['type'] = self::TYPE_HTML_XPATH;
					break;
				case FreshRSS_Feed::KIND_XML_XPATH:
					$outline['type'] = self::TYPE_XML_XPATH;
					break;
				case FreshRSS_Feed::KIND_JSON_DOTNOTATION:
					$outline['type'] = self::TYPE_JSON_DOTNOTATION;
					break;
				case FreshRSS_Feed::KIND_JSONFEED:
					$outline['type'] = self::TYPE_JSONFEED;
					break;
				case FreshRSS_Feed::KIND_HTML_XPATH_JSON_DOTNOTATION:
					$outline['type'] = self::TYPE_HTML_XPATH_JSON_DOTNOTATION;
					break;
				case FreshRSS_Feed::KIND_PLAIN_TEXT:
					$outline['type'] = FreshRSS_Export_Service::TYPE_PLAIN_TEXT;
					break;
			}

			$outline['frss:priority'] = match ($feed->priority()) {
				FreshRSS_Feed::PRIORITY_IMPORTANT => self::PRIORITY_IMPORTANT,
				FreshRSS_Feed::PRIORITY_MAIN_STREAM => null,	// Default
				FreshRSS_Feed::PRIORITY_CATEGORY => self::PRIORITY_CATEGORY,
				FreshRSS_Feed::PRIORITY_FEED => self::PRIORITY_FEED,
				FreshRSS_Feed::PRIORITY_HIDDEN => self::PRIORITY_HIDDEN,
				default => null,
			};

			if ($feed->attributeString('unicityCriteria') != '' && $feed->attributeString('unicityCriteria') !== 'id') {
				$outline['frss:unicityCriteria'] = $feed->attributeString('unicityCriteria');
			}

			if ($feed->attributeBoolean('unicityCriteriaForced')) {
				$outline['frss:unicityCriteriaForced'] = 'true';
			}

			// Refresh interval (TTL), signed: a negative value indicates a muted feed
			if ($feed->ttl(raw: true) !== FreshRSS_Feed::TTL_DEFAULT) {
				$outline['frss:ttl'] = (string)$feed->ttl(raw: true);
			}

			if ($feed->kind() === FreshRSS_Feed::KIND_HTML_XPATH || $feed->kind() === FreshRSS_Feed::KIND_XML_XPATH) {
				/** @var array<string,string> */
				$xPathSettings = $feed->attributeArray('xpath') ?? [];
				$outline['frss:xPathItem'] = $xPathSettings['item'] ?? null;
				$outline['frss:xPathItemTitle'] = $xPathSettings['itemTitle'] ?? null;
				$outline['frss:xPathItemContent'] = $xPathSettings['itemContent'] ?? null;
				$outline['frss:xPathItemUri'] = $xPathSettings['itemUri'] ?? null;
				$outline['frss:xPathItemAuthor'] = $xPathSettings['itemAuthor'] ?? null;
				$outline['frss:xPathItemTimestamp'] = $xPathSettings['itemTimestamp'] ?? null;
				$outline['frss:xPathItemTimeFormat'] = $xPathSettings['itemTimeFormat'] ?? null;
				$outline['frss:xPathItemTimeLanguage'] = $xPathSettings['itemTimeLanguage'] ?? null;
				$outline['frss:xPathItemThumbnail'] = $xPathSettings['itemThumbnail'] ?? null;
				$outline['frss:xPathItemCategories'] = $xPathSettings['itemCategories'] ?? null;
				$outline['frss:xPathItemUid'] = $xPathSettings['itemUid'] ?? null;
			} elseif ($feed->kind() === FreshRSS_Feed::KIND_JSON_DOTNOTATION || $feed->kind() === FreshRSS_Feed::KIND_HTML_XPATH_JSON_DOTNOTATION) {
				/** @var array<string,string> */
				$jsonSettings = $feed->attributeArray('json_dotnotation') ?? [];
				$outline['frss:jsonItem'] = $jsonSettings['item'] ?? null;
				$outline['frss:jsonItemTitle'] = $jsonSettings['itemTitle'] ?? null;
				$outline['frss:jsonItemContent'] = $jsonSettings['itemContent'] ?? null;
				$outline['frss:jsonItemUri'] = $jsonSettings['itemUri'] ?? null;
				$outline['frss:jsonItemAuthor'] = $jsonSettings['itemAuthor'] ?? null;
				$outline['frss:jsonItemTimestamp'] = $jsonSettings['itemTimestamp'] ?? null;
				$outline['frss:jsonItemTimeFormat'] = $jsonSettings['itemTimeFormat'] ?? null;
				$outline['frss:jsonItemThumbnail'] = $jsonSettings['itemThumbnail'] ?? null;
				$outline['frss:jsonItemCategories'] = $jsonSettings['itemCategories'] ?? null;
				$outline['frss:jsonItemUid'] = $jsonSettings['itemUid'] ?? null;
				if ($feed->kind() === FreshRSS_Feed::KIND_HTML_XPATH_JSON_DOTNOTATION) {
					$outline['frss:xPathToJson'] = $feed->attributeString('xPathToJson');
				}
			}

			if (!empty($feed->filtersAction('read'))) {
				$filters = '';
				foreach ($feed->filtersAction('read') as $filterRead) {
					$filters .= $filterRead->toString(expandUserQueries: false) . "\n";
				}
				$filters = trim($filters);
				$outline['frss:filtersActionRead'] = $filters;
			}

			if ($feed->pathEntries() != '') {
				$outline['frss:cssFullContent'] = htmlspecialchars_decode($feed->pathEntries(), ENT_QUOTES);
			}

			if (in_array($feed->attributeString('content_action'), ['append', 'prepend'], true)) {
				$outline['frss:cssFullContentAction'] = $feed->attributeString('content_action');
			}

			if (!empty($feed->attributeArray('path_entries_conditions'))) {
				$conditions = '';
				foreach ($feed->attributeArray('path_entries_conditions') as $condition) {
					if (is_string($condition)) {
						$conditions .= $condition . "\n";
					}
				}
				$conditions = trim($conditions);
				$outline['frss:cssFullContentConditions'] = $conditions;
			}

			if ($feed->attributeString('path_entries_filter') != '') {
				$outline['frss:cssContentFilter'] = $feed->attributeString('path_entries_filter');
			}

			$curl_params = FreshRSS_http_Util::sanitizeCurlParams($feed->attributeArray('curl_params') ?? []);
			// NB: Only include sensitive cURL parameters for private exports, not for public shares
			if ($includeSensitiveCurlParams && !empty($curl_params)) {
				$outline['frss:CURLOPT_COOKIE'] = $curl_params[CURLOPT_COOKIE] ?? null;
				$outline['frss:CURLOPT_COOKIEFILE'] = isset($curl_params[CURLOPT_COOKIEFILE]) ? '1' : null;
				$outline['frss:CURLOPT_FOLLOWLOCATION'] = $curl_params[CURLOPT_FOLLOWLOCATION] ?? null;
				$outline['frss:CURLOPT_MAXREDIRS'] = $curl_params[CURLOPT_MAXREDIRS] ?? null;
				$outline['frss:CURLOPT_POST'] = $curl_params[CURLOPT_POST] ?? null;
				$outline['frss:CURLOPT_POSTFIELDS'] = $curl_params[CURLOPT_POSTFIELDS] ?? null;
				$outline['frss:CURLOPT_PROXY'] = $curl_params[CURLOPT_PROXY] ?? null;
				$outline['frss:CURLOPT_PROXYTYPE'] = $curl_params[CURLOPT_PROXYTYPE] ?? null;
				if ($outline['frss:CURLOPT_PROXYTYPE'] === 3) {	// Legacy for NONE
					$outline['frss:CURLOPT_PROXYTYPE'] = -1;
				}
				$outline['frss:CURLOPT_USERAGENT'] = $curl_params[CURLOPT_USERAGENT] ?? null;

				if (!empty($curl_params[CURLOPT_HTTPHEADER]) && is_array($curl_params[CURLOPT_HTTPHEADER])) {
					$headers = '';
					foreach ($curl_params[CURLOPT_HTTPHEADER] as $header) {
						if (is_string($header)) {
							$headers .= $header . "\n";
						}
					}
					$headers = trim($headers);
					$outline['frss:CURLOPT_HTTPHEADER'] = $headers;
				}
			}

			// Remove null or invalid attributes
			$outline = array_filter($outline, static function ($value): bool { return (is_string($value) || is_int($value) || is_bool($value)) && $value !== ''; });

			$outlines[] = $outline;
		}

		return $outlines;
	}

	/**
	 * Initialize the service for the given user.
	 */
	public function __construct(private readonly string $username) {
		$this->category_dao = FreshRSS_Factory::createCategoryDao($this->username);
		$this->feed_dao = FreshRSS_Factory::createFeedDao($this->username);
		$this->entry_dao = FreshRSS_Factory::createEntryDao($this->username);
		$this->tag_dao = FreshRSS_Factory::createTagDao($this->username);
	}

	/**
	 * Generate OPML file.
	 * @return array{0:string,1:string} First item is the filename, second item is the path of a temporary file with the content
	 * @throws Minz_PermissionDeniedException
	 */
	public function generateOpml(): array {
		$view = new FreshRSS_View();
		$day = date('Y-m-d');
		$view->categories = $this->category_dao->listSortedCategories(prePopulateFeeds: true, details: true);
		$view->excludeMutedFeeds = false;
		$view->includeSensitiveCurlParams = true;
		$view->opmlLabels = $this->tag_dao->listTags();

		return [
			"feeds_{$day}.opml.xml",
			self::helperToTempFile($view, 'export/opml'),
		];
	}

	/**
	 * Generate the starred and labelled entries file.
	 *
	 * Both starred and labelled entries are put into a "starred" file, that’s
	 * why there is only one method for both.
	 *
	 * @phpstan-param 'S'|'T'|'ST' $type
	 * @param string $type must be one of:
	 *     'S' (starred/favourite),
	 *     'T' (taggued/labelled),
	 *     'ST' (starred or labelled)
	 * @return array{0:string,1:string} First item is the filename, second item is the path of a temporary file with the content
	 * @throws Minz_PermissionDeniedException
	 */
	public function generateStarredEntries(string $type): array {
		$view = new FreshRSS_View();
		$view->categories = $this->category_dao->listCategories(prePopulateFeeds: true);
		$day = date('Y-m-d');

		$view->list_title = _t('sub.import_export.starred_list');
		$view->type = 'starred';
		$entriesId = $this->entry_dao->listIdsWhere($type, 0, FreshRSS_Entry::STATE_ALL, order: 'ASC', limit: -1) ?? [];
		$view->entryIdsTagNames = $this->tag_dao->getEntryIdsTagNames($entriesId);
		// The following is a streamable query, i.e. must be last
		$view->entries = $this->entry_dao->listWhere(
			$type, 0, FreshRSS_Entry::STATE_ALL, order: 'ASC', limit: -1
		);

		return [
			"starred_{$day}.json",
			self::helperToTempFile($view, 'export/articles'),
		];
	}

	/**
	 * Generate the entries file for the given feed.
	 * @return array{0:string,1:string}|null First item is the filename, second item is the path of a temporary file with the content.
	 *                    It also can return null if the feed doesn’t exist.
	 * @throws Minz_PermissionDeniedException
	 */
	public function generateFeedEntries(int $feed_id, int $max_number_entries): ?array {
		$view = new FreshRSS_View();
		$view->categories = $this->category_dao->listCategories(prePopulateFeeds: true);

		$feed = FreshRSS_Category::findFeed($view->categories, $feed_id);
		if ($feed === null) {
			return null;
		}
		$view->feed = $feed;

		$day = date('Y-m-d');
		$filename = "feed_{$day}_" . $feed->categoryId() . '_' . $feed->id() . '.json';

		$view->list_title = _t('sub.import_export.feed_list', $feed->name());
		$view->type = 'feed/' . $feed->id();
		$entriesId = $this->entry_dao->listIdsWhere(
			'f', $feed->id(), FreshRSS_Entry::STATE_ALL, order: 'ASC', limit: $max_number_entries
		) ?? [];
		$view->entryIdsTagNames = $this->tag_dao->getEntryIdsTagNames($entriesId);
		// The following is a streamable query, i.e. must be last
		$view->entries = $this->entry_dao->listWhere(
			'f', $feed->id(), FreshRSS_Entry::STATE_ALL, order: 'ASC', limit: $max_number_entries
		);

		return [
			$filename,
			self::helperToTempFile($view, 'export/articles'),
		];
	}

	/**
	 * Generate the entries files for all the feeds.
	 * @return array<string,string> Keys are filenames and values are paths of temporary files with the contents.
	 * @throws Minz_PermissionDeniedException
	 */
	public function generateAllFeedEntries(int $max_number_entries): array {
		$feed_ids = $this->feed_dao->listFeedsIds();

		$exported_files = [];
		foreach ($feed_ids as $feed_id) {
			$result = $this->generateFeedEntries($feed_id, $max_number_entries);
			if ($result === null) {
				continue;
			}

			[$filename, $path] = $result;
			$exported_files[$filename] = $path;
		}

		return $exported_files;
	}

	/**
	 * Compress several files in a Zip file.
	 * @param array<string,string> $files where the key is the filename, the value is the path of the file
	 * @return array{0:string,1:string|false} First item is the zip filename, second item is the path of a temporary zip file, or false in case of error
	 * @throws Minz_PermissionDeniedException
	 */
	public function zip(array $files): array {
		$day = date('Y-m-d');
		$zip_filename = 'freshrss_' . $this->username . '_' . $day . '_export.zip';

		$zip_file = self::tempFile();
		$zip_archive = new ZipArchive();
		$zip_archive->open($zip_file, ZipArchive::OVERWRITE);

		foreach ($files as $filename => $path) {
			$zip_archive->addFile($path, $filename);
		}

		return [
			$zip_filename,
			$zip_archive->close() ? $zip_file : false,
		];
	}

	/**
	 * Create a temporary file, which is deleted at the end of the script.
	 * @throws Minz_PermissionDeniedException
	 */
	private static function tempFile(): string {
		$filename = tempnam(TMP_PATH, 'export');
		if ($filename === false) {
			throw new Minz_PermissionDeniedException(TMP_PATH);
		}
		register_shutdown_function(static fn(): bool => @unlink($filename));
		return $filename;
	}

	/**
	 * Render a view helper into a temporary file, instead of keeping the whole content in memory.
	 * @return string The path of the temporary file
	 * @throws Minz_PermissionDeniedException
	 */
	private static function helperToTempFile(FreshRSS_View $view, string $helper): string {
		$filename = self::tempFile();
		$view->helperToFile($helper, $filename);
		return $filename;
	}
}
