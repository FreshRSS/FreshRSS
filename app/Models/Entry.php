<?php
declare(strict_types=1);

class FreshRSS_Entry extends Minz_Model {
	use FreshRSS_AttributesTrait;

	public const STATE_READ = 1;
	public const STATE_NOT_READ = 2;
	public const STATE_ALL = 3;
	public const STATE_FAVORITE = 4;
	public const STATE_NOT_FAVORITE = 8;
	public const STATE_ANDS = self::STATE_READ | self::STATE_NOT_READ | self::STATE_FAVORITE | self::STATE_NOT_FAVORITE;
	public const STATE_OR_NOT_READ = 32;
	public const STATE_OR_FAVORITE = 64;
	public const STATE_ORS = self::STATE_OR_NOT_READ | self::STATE_OR_FAVORITE;

	/** @var numeric-string */
	private string $id = '0';
	private string $guid;
	private string $title;
	/** @var array<string> */
	private array $authors;
	private string $content;
	private string $link;
	private int $date;
	private bool $hasExplicitDate;
	private int $lastSeen = 0;
	private ?int $lastModified = null;
	private ?int $lastUserModified = null;
	/** In microseconds */
	private string $date_added = '0';
	private string $hash = '';
	private ?int $sqlContentLength = null;
	private ?bool $is_read;
	private ?bool $is_favorite;
	private bool $is_updated = false;
	private int $feedId;
	private ?FreshRSS_Feed $feed;
	/** @var array<string> */
	private array $tags = [];
	/** @var list<array{id:int,name:string}>|false Labels of the entry, or false while not yet fetched */
	private array|false $labels = false;

	/**
	 * @param string|array<string> $tags
	 * @param int|numeric-string $pubdate
	 */
	public function __construct(int $feedId = 0, string $guid = '', string $title = '', string $authors = '', string $content = '',
			string $link = '', int|string $pubdate = 0, bool|int|null $is_read = false, bool|int|null $is_favorite = false, $tags = '') {
		$this->_title($title);
		$this->_authors($authors);
		$this->_content($content);
		$this->_link($link);
		$this->_date($pubdate);
		$this->_isRead($is_read);
		$this->_isFavorite($is_favorite);
		$this->_feedId($feedId);
		$this->_tags($tags);
		$this->_guid($guid);
	}

	/** @param array{id?:string,guid?:string,title?:string,author?:string,content?:string,link?:string,
	 * 		date?:int|string,lastSeen?:int,lastModified?:int,lastUserModified?:int,
	 * 		hash?:string,is_read?:bool|int,is_favorite?:bool|int,id_feed?:int,
	 * 		tags?:string|array<string>,attributes?:?string,
	 * 		thumbnail?:string,timestamp?:string,
	 * 		content_length?:int} $dao */
	public static function fromArray(array $dao): FreshRSS_Entry {
		if (empty($dao['content']) || !is_string($dao['content'])) {
			$dao['content'] = '';
		}

		if (!is_numeric($dao['date'] ?? null)) {
			$dao['date'] = 0;
		}

		$dao['attributes'] = empty($dao['attributes']) ? [] : json_decode($dao['attributes'], true);
		if (is_array($dao['attributes'])) {
			$dao['attributes'] = array_filter($dao['attributes'], is_string(...), ARRAY_FILTER_USE_KEY);
		} else {
			$dao['attributes'] = [];
		}

		if (!empty($dao['thumbnail'])) {
			$dao['attributes']['thumbnail'] = [
				'url' => $dao['thumbnail'],
			];
		}
		$entry = new FreshRSS_Entry(
			$dao['id_feed'] ?? 0,
			$dao['guid'] ?? '',
			$dao['title'] ?? '',
			$dao['author'] ?? '',
			$dao['content'],
			$dao['link'] ?? '',
			$dao['date'] ?? 0,
			$dao['is_read'] ?? false,
			$dao['is_favorite'] ?? false,
			$dao['tags'] ?? ''
		);
		if (!empty($dao['id']) && is_numeric($dao['id'])) {
			$entry->_id($dao['id']);
		}
		if (!empty($dao['timestamp'])) {
			$entry->_date(strtotime($dao['timestamp']) ?: 0);
		}
		if (empty($dao['lastSeen'])) {
			$entry->_lastSeen($entry->id() == '0' ?
				0 :
				(int)substr($entry->id(), 0, -6));	// Microseconds to seconds
		} else {
			$entry->_lastSeen($dao['lastSeen']);
		}
		if (!empty($dao['lastModified'])) {
			$entry->_lastModified($dao['lastModified']);
		}
		if (!empty($dao['lastUserModified'])) {
			$entry->_lastUserModified($dao['lastUserModified']);
		}
		if (!empty($dao['attributes'])) {
			$entry->_attributes($dao['attributes']);
		}
		if (!empty($dao['hash'])) {
			$entry->_hash($dao['hash']);
		}
		if (isset($dao['content_length']) && is_numeric($dao['content_length'])) {
			$entry->_sqlContentLength((int)$dao['content_length']);
		}
		return $entry;
	}

	/**
	 * @param Traversable<array{id?:string,guid?:string,title?:string,author?:string,content?:string,link?:string,
	 * 	date?:int|string,lastSeen?:int,lastModified?:int,lastUserModified?:int,hash?:string,is_read?:bool|int,
	 * 	is_favorite?:bool|int,id_feed?:int,tags?:string|array<string>,attributes?:?string,
	 * 	thumbnail?:string,timestamp?:string}> $daos
	 * @return Traversable<FreshRSS_Entry>
	 */
	public static function fromTraversable(Traversable $daos): Traversable {
		foreach ($daos as $dao) {
			yield FreshRSS_Entry::fromArray($dao);
		}
	}

	/** @return numeric-string */
	public function id(): string {
		return $this->id;
	}
	public function guid(): string {
		return $this->guid;
	}
	public function title(bool $raw = false): string {
		if ($raw) {
			return $this->title;
		}
		if ($this->title === '') {
			// used while fetching the article from feed and store it in the database
			// The GUID of entries imported by older versions might not be HTML-encoded
			$title = htmlspecialchars($this->guid, ENT_COMPAT, 'UTF-8', double_encode: false);
		} else {
			// used while fetching from the database
			if ($this->title !== $this->guid) {
				$title = $this->title;
			} else {
				$content = trim(strip_tags($this->content(false)));
				$title = trim(mb_substr($content, 0, MAX_CHARS_EMPTY_FEED_TITLE, 'UTF-8'));

				if ($title === '') {
					// The GUID of entries imported by older versions might not be HTML-encoded
					$title = htmlspecialchars($this->guid, ENT_COMPAT, 'UTF-8', double_encode: false);
				} elseif (strlen($content) > strlen($title)) {
					$title .= '…';
				}
			}
		}
		return $title;
	}

	#[Deprecated('Use authors() instead')]
	public function author(): string {
		return $this->authors(true);
	}
	/**
	 * @return ($asString is true ? string : array<string>)
	 */
	public function authors(bool $asString = false): string|array {
		if ($asString) {
			return $this->authors == null ? '' : ';' . implode('; ', $this->authors);
		} else {
			return $this->authors;
		}
	}

	/**
	 * Basic test without ambition to catch all cases such as unquoted addresses, variants of entities, HTML comments, etc.
	 */
	private static function containsLink(string $html, string $link): bool {
		return preg_match('/(?P<delim>[\'"])' . preg_quote($link, '/') . '(?P=delim)/', $html) == 1;
	}

	/**
	 * Parse HTML known to be UTF-8 already, typically content that went through the sanitizer.
	 * A leading UTF-8 BOM wins over the charset detection of the HTML parser, which would otherwise trust the content,
	 * including a `<meta charset>` that is merely text in it.
	 */
	private static function parseUtf8Html(string $html, int $options): Dom\HTMLDocument {
		// An empty content gets no BOM, because the polyfill for PHP < 8.4 would turn a lone BOM into text
		return Dom\HTMLDocument::createFromString(($html === '' ? '' : "\xEF\xBB\xBF") . $html, $options);
	}

	/** @param array{url?:string,length?:int,medium?:string,type?:string} $enclosure */
	private static function enclosureIsImage(array $enclosure): bool {
		$elink = $enclosure['url'] ?? '';
		$length = $enclosure['length'] ?? 0;
		$medium = $enclosure['medium'] ?? '';
		$mime = $enclosure['type'] ?? '';

		return ($elink != '' && $medium === 'image') || str_starts_with($mime, 'image') ||
			($mime == '' && $length == 0 && preg_match('/[.](avif|gif|jpe?g|png|svg|webp)([?#]|$)/i', $elink));
	}

	/**
	 * Provides the original content without additional content potentially added by loadCompleteContent().
	 * In the style of MIME multipart boundaries, stored in the `full_content_delimiter` attribute.
	 */
	public function originalContent(): string {
		$originalContent = $this->attributeString('original_content');
		if ($originalContent !== null) {
			return $originalContent;
		}
		$html = $this->content;
		if (!str_contains($html, '<!-- FULLCONTENT ')) {
			return $html;
		}
		$delimiter = $this->attributeString('full_content_delimiter');
		if ($delimiter === null || $delimiter === '') {
			// Legacy unsafe markers
			$startMarker = '<!-- FULLCONTENT start //-->';
			$endMarker = '<!-- FULLCONTENT end //-->';
		} else {
			$startMarker = "<!-- FULLCONTENT {$delimiter} start //-->";
			$endMarker = "<!-- FULLCONTENT {$delimiter} end //-->";
		}
		$startPos = strpos($html, $startMarker);
		if ($startPos === false) {
			return $html;	// Could not find the start boundary, so return the HTML as-is
		}
		$endPos = strpos($html, $endMarker, $startPos + strlen($startMarker));
		if ($endPos === false) {
			return $html;	// Could not find the end boundary, so return the HTML as-is
		}
		$html = substr($html, 0, $startPos) . substr($html, $endPos + strlen($endMarker));
		if ($delimiter === null || $delimiter === '') {
			// Legacy unsafe markers: The remainder is not sanitized HTML until sanitized again
			$base = $this->link() ?: ($this->feed()?->url(includeCredentials: false) ?? '');
			$html = FreshRSS_SimplePieCustom::sanitizeHTML($html, htmlspecialchars_decode($base, ENT_QUOTES));
		}
		return $html;
	}

	/**
	 * @param bool $withEnclosures Set to true to include the enclosures in the returned HTML, false otherwise.
	 * @param bool $allowDuplicateEnclosures Set to false to remove obvious enclosure duplicates (based on simple string comparison), true otherwise.
	 * @return string HTML content
	 */
	public function content(bool $withEnclosures = true, bool $allowDuplicateEnclosures = false): string {
		if (!$withEnclosures) {
			return $this->content;
		}

		$content = $this->content;

		$thumbnailAttribute = $this->attributeArray('thumbnail') ?? [];
		if (!empty($thumbnailAttribute['url'])) {
			$elink = $thumbnailAttribute['url'];
			if (is_string($elink) && \SimplePie\Misc::is_remote_uri($elink) &&
				($allowDuplicateEnclosures || !self::containsLink($content, $elink))) {
				$content .= <<<HTML
					<figure class="enclosure">
						<p class="enclosure-content">
							<img class="enclosure-thumbnail" src="{$elink}" alt="" />
						</p>
					</figure>
					HTML;
			}
		}

		$attributeEnclosures = $this->attributeArray('enclosures');
		if (empty($attributeEnclosures)) {
			return $content;
		}

		foreach ($attributeEnclosures as $enclosure) {
			if (!is_array($enclosure)) {
				continue;
			}
			$elink = $enclosure['url'] ?? '';
			if ($elink == '' || !is_string($elink) || !\SimplePie\Misc::is_remote_uri($elink)) {
				continue;
			}
			if (!$allowDuplicateEnclosures && self::containsLink($content, $elink)) {
				continue;
			}
			$credits = $enclosure['credit'] ?? '';
			$description = is_string($enclosure['description'] ?? null) ? nl2br($enclosure['description'], true) : '';
			$length = is_numeric($enclosure['length'] ?? null) ? (int)$enclosure['length'] : 0;
			$medium = is_string($enclosure['medium'] ?? null) ? $enclosure['medium'] : '';
			$mime = is_string($enclosure['type'] ?? null) ? $enclosure['type'] : '';
			$thumbnails = $enclosure['thumbnails'] ?? null;
			if (!is_array($thumbnails)) {
				$thumbnails = [];
			}
			$etitle = is_string($enclosure['title'] ?? null) ? $enclosure['title'] : '';

			$content .= "\n";
			$content .= '<figure class="enclosure">';

			foreach ($thumbnails as $thumbnail) {
				if (is_string($thumbnail) && \SimplePie\Misc::is_remote_uri($thumbnail)) {
					// No title here: it is output once with the enclosure itself below, not once more for each thumbnail
					$content .= '<p><img class="enclosure-thumbnail" src="' . $thumbnail . '" alt="" /></p>';
				}
			}

			if (self::enclosureIsImage(['url' => $elink, 'length' => $length, 'medium' => $medium, 'type' => $mime])) {
				$content .= '<p class="enclosure-content"><img src="' . $elink . '" alt="" title="' . $etitle . '" /></p>';
			} elseif ($medium === 'audio' || str_starts_with($mime, 'audio')) {
				$content .= '<p class="enclosure-content"><audio preload="none" src="' . $elink
					. ($length == null ? '' : '" data-length="' . $length)
					. ($mime == '' ? '' : '" data-type="' . htmlspecialchars($mime, ENT_COMPAT, 'UTF-8'))
					. '" controls="controls" title="' . $etitle . '"></audio> <a download="" href="' . $elink . '">💾</a></p>';
			} elseif ($medium === 'video' || str_starts_with($mime, 'video')) {
				$content .= '<p class="enclosure-content"><video preload="none" src="' . $elink
					. ($length == null ? '' : '" data-length="' . $length)
					. ($mime == '' ? '' : '" data-type="' . htmlspecialchars($mime, ENT_COMPAT, 'UTF-8'))
					. '" controls="controls" title="' . $etitle . '"></video> <a download="" href="' . $elink . '">💾</a></p>';
			} else {	//e.g. application, text, unknown
				$content .= '<p class="enclosure-content"><a download="" href="' . $elink
					. ($mime == '' ? '' : '" data-type="' . htmlspecialchars($mime, ENT_COMPAT, 'UTF-8'))
					. ($medium == '' ? '' : '" data-medium="' . htmlspecialchars($medium, ENT_COMPAT, 'UTF-8'))
					. '" title="' . $etitle . '">💾</a></p>';
			}

			if ($credits != '') {
				if (!is_array($credits)) {
					$credits = [$credits];
				}
				foreach ($credits as $credit) {
					if (is_string($credit)) {
						$content .= '<p class="enclosure-credits">© ' . $credit . '</p>';
					}
				}
			}
			if ($description != '') {
				$content .= '<figcaption class="enclosure-description">' . $description . '</figcaption>';
			}
			$content .= "</figure>\n";
		}

		return $content;
	}

	/**
	 * For the API clients, which do not have the JavaScript of the Web UI: gives their `id` back to the elements that the article
	 * links to with its own URL and a fragment (e.g. from a table of contents or to a footnote), so that a client can scroll to them.
	 * The links are not changed, and the other elements keep their `data-sanitized-id`.
	 * @param string $html Sanitized HTML content of this entry, e.g. from {@see FreshRSS_Entry::content()}
	 */
	public function restoreLinkedIds(string $html): string {
		$link = htmlspecialchars_decode($this->link(), ENT_QUOTES);
		if ($link === '' || !str_contains($html, ' data-sanitized-id="') ||
			preg_match_all('/<a(?=\s)[^<>]*?\shref="([^"<>]*#[^"<>]+)"/i', $html, $matches) < 1) {
			return $html;
		}
		$ids = [];
		foreach ($matches[1] as $href) {
			$href = html_entity_decode($href, ENT_QUOTES | ENT_HTML5, 'UTF-8');
			if (str_starts_with($href, $link . '#')) {
				// The fragment may be percent-encoded, unlike the ID
				$ids[rawurldecode(substr($href, strlen($link) + 1))] = true;
			}
		}
		if ($ids === []) {
			return $html;
		}
		return preg_replace_callback('/(<[a-z][^<>]*?\s)data-sanitized-id="([^"<>]*)"/i',
			static fn(array $m): string => isset($ids[html_entity_decode($m[2], ENT_QUOTES | ENT_HTML5, 'UTF-8')]) ? $m[1] . 'id="' . $m[2] . '"' : $m[0],
			$html) ?? $html;
	}

	/** @return Traversable<array{'url':string,'type'?:string,'medium'?:string,'length'?:int,'title'?:string,'description'?:string,'credit'?:string|array<string>,'height'?:int,'width'?:int,'thumbnails'?:array<string>}> */
	public function enclosures(bool $searchBodyImages = false): Traversable {
		$attributeEnclosures = $this->attributeArray('enclosures');
		if (is_array($attributeEnclosures)) {
			// FreshRSS 1.20.1+: The enclosures are saved as attributes
			/** @var list<array{'url':string,'type'?:string,'medium'?:string,'length'?:int,'title'?:string,'description'?:string,'credit'?:string|array<string>,'height'?:int,'width'?:int,'thumbnails'?:array<string>}> $attributeEnclosures */
			yield from $attributeEnclosures;
		}
		try {
			$searchEnclosures = !is_iterable($attributeEnclosures) && (str_contains($this->content, '<p class="enclosure-content'));
			// No need for more than the head of the content for the thumbnail search, and it bounds the cost of the parsing
			$html = $searchEnclosures ? $this->content : mb_strcut($this->content, 0, 65536, 'UTF-8');
			$searchBodyImages &= (stripos($html, '<img') !== false);
			$doc = null;
			if ($searchEnclosures || $searchBodyImages) {
				$doc = self::parseUtf8Html($html, LIBXML_NOERROR | Dom\HTML_NO_DEFAULT_NS);
			}
			if ($searchEnclosures && $doc !== null) {
				// Legacy code for database entries < FreshRSS 1.20.1
				$enclosures = $doc->querySelectorAll('div.enclosure > p.enclosure-content > [src]');
				if ($enclosures->length > 0) {
					foreach ($enclosures as $enclosure) {
						if (!($enclosure instanceof Dom\Element)) {
							continue;
						}
						$result = [
							'url' => $enclosure->getAttribute('src') ?? '',
							'type' => $enclosure->getAttribute('data-type') ?? '',
							'medium' => $enclosure->getAttribute('data-medium') ?? '',
							'length' => (int)($enclosure->getAttribute('data-length') ?? ''),
						];
						if (empty($result['medium'])) {
							switch (strtolower($enclosure->nodeName)) {
								case 'img': $result['medium'] = 'image'; break;
								case 'video': $result['medium'] = 'video'; break;
								case 'audio': $result['medium'] = 'audio'; break;
							}
						}
						yield Minz_Helper::htmlspecialchars_utf8($result);
					}
				}
			}
			if ($searchBodyImages && $doc !== null) {
				$images = $doc->querySelectorAll('img');
				if ($images->length > 0) {
					foreach ($images as $img) {
						if (!($img instanceof Dom\Element)) {
							continue;
						}
						$src = $img->getAttribute('src') ?? '';
						if ($src === '') {
							$src = $img->getAttribute('data-src') ?? '';
						}
						if ($src !== '') {
							$result = [
								'url' => $src,
								'medium' => 'image',
							];
							yield Minz_Helper::htmlspecialchars_utf8($result);
						}
					}
				}
			}
		} catch (Exception $ex) {
			Minz_Log::debug(__METHOD__ . ' ' . $ex->getMessage());
		}
	}

	/**
	 * @return array{'url':string,'height'?:int,'width'?:int,'time'?:string}|null
	 */
	public function thumbnail(bool $searchEnclosures = true): ?array {
		$thumbnail = $this->attributeArray('thumbnail') ?? [];
		// First, use the provided thumbnail, if any
		if (is_string($thumbnail['url'] ?? null)) {
			/** @var array{'url':string,'height'?:int,'width'?:int,'time'?:string} $thumbnail */
			return $thumbnail;
		}
		if ($searchEnclosures) {
			foreach ($this->enclosures(true) as $enclosure) {
				// Second, search each enclosure’s thumbnails
				if (!empty($enclosure['thumbnails'][0])) {
					foreach ($enclosure['thumbnails'] as $src) {
						if (is_string($src)) {
							return [
								'url' => $src,
								'medium' => 'image',
							];
						}
					}
				}
				// Third, check whether each enclosure itself is an appropriate image
				if (self::enclosureIsImage($enclosure)) {
					return $enclosure;
				}
			}
		}
		return null;
	}

	/**
	 * @param bool $raw Set to true to return the raw link,
	 *  false (default) to attempt a fallback to the GUID if the link is empty.
	 * @return string HTML-encoded link of the entry
	 */
	public function link(bool $raw = false): string {
		if ($this->link === '' && !$raw) {
			// Use the GUID as a fallback if it looks like a URL
			if (filter_var($this->guid, FILTER_VALIDATE_URL, FILTER_NULL_ON_FAILURE) !== null) {
				// The GUID of entries imported by older versions might not be HTML-encoded
				return htmlspecialchars($this->guid, ENT_COMPAT, 'UTF-8', double_encode: false);
			}
		}
		return $this->link;
	}

	/**
	 * @return ($raw is false ? string : int)
	 */
	public function date(bool $raw = false): int|string {
		if ($raw) {
			return $this->date;
		}
		return timestamptodate($this->date);
	}

	public function explicitDate(): ?int {
		return $this->hasExplicitDate ? $this->date : null;
	}

	public function machineReadableDate(): string {
		return @date(DATE_ATOM, $this->date);
	}

	public function lastSeen(): int {
		return $this->lastSeen;
	}

	public function lastModified(): ?int {
		return $this->lastModified;
	}

	public function lastUserModified(): ?int {
		return $this->lastUserModified;
	}

	/**
	 * @return ($raw is false ? string : ($microsecond is true ? string : int))
	 */
	public function dateAdded(bool $raw = false, bool $microsecond = false): int|string {
		if ($raw) {
			if ($microsecond) {
				return $this->date_added;
			} else {
				return (int)substr($this->date_added, 0, -6);
			}
		} else {
			$date = (int)substr($this->date_added, 0, -6);
			return timestamptodate($date);
		}
	}
	public function isRead(): ?bool {
		return $this->is_read;
	}
	public function isFavorite(): ?bool {
		return $this->is_favorite;
	}

	/**
	 * Returns whether the entry has been modified since it was inserted in database.
	 * @returns bool `true` if the entry already existed (and has been modified), `false` if the entry is new (or unmodified).
	 */
	public function isUpdated(): ?bool {
		return $this->is_updated;
	}

	public function _isUpdated(bool $value): void {
		$this->is_updated = $value;
	}

	public function feed(): ?FreshRSS_Feed {
		if ($this->feed === null) {
			$feedDAO = FreshRSS_Factory::createFeedDao();
			$this->feed = $feedDAO->searchById($this->feedId);
		}
		return $this->feed;
	}

	public function feedId(): int {
		return $this->feedId;
	}

	/**
	 * @return ($asString is true ? string : array<string>)
	 */
	public function tags(bool $asString = false): array|string {
		if ($asString) {
			return $this->tags == null ? '' : '#' . implode(' #', $this->tags);
		} else {
			return $this->tags;
		}
	}

	public function hash(): string {
		if ($this->hash === '') {
			$attributes = empty($this->attributeArray('enclosures')) ? '' : json_encode($this->attributes(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
			//Do not include $this->date because it may be automatically generated when lacking
			$this->hash = md5($this->link . $this->title . $this->authors(true) . $this->originalContent() . $this->tags(true) . $attributes);
		}
		return $this->hash;
	}

	public function sqlContentLength(): ?int {
		return $this->sqlContentLength;
	}

	public function _hash(string $value): string {
		$value = trim($value);
		if (ctype_xdigit($value)) {
			$this->hash = substr($value, 0, 32);
		}
		return $this->hash;
	}

	public function _sqlContentLength(int $value): void {
		$this->sqlContentLength = $value > 0 ? $value : null;
	}

	/** @param int|numeric-string $value String is for compatibility with 32-bit platforms */
	public function _id(int|string $value): void {
		if (is_int($value)) {
			$value = (string)$value;
		}
		$this->id = $value;
		$this->labels = false;
		if ($this->date_added == 0) {
			$this->date_added = $value;
		}
	}

	public function _guid(string $value): void {
		$this->guid = trim($value);
	}

	public function _title(string $value): void {
		$this->hash = '';
		$this->title = trim($value);
	}

	#[Deprecated('Use _authors() instead')]
	public function _author(string $value): void {
		$this->_authors($value);
	}
	/** @param array<string>|string $value */
	public function _authors(array|string $value): void {
		$this->hash = '';
		if (!is_array($value)) {
			if (str_contains($value, ';')) {
				$value = htmlspecialchars_decode($value, ENT_QUOTES);
				$value = preg_split('/\s*[;]\s*/', $value, -1, PREG_SPLIT_NO_EMPTY) ?: [];
				$value = Minz_Helper::htmlspecialchars_utf8($value);
			} else {
				$value = preg_split('/\s*[,]\s*/', $value, -1, PREG_SPLIT_NO_EMPTY) ?: [];
			}
		}
		$this->authors = $value;
	}
	public function _content(string $value): void {
		$this->hash = '';
		$this->content = $value;
	}
	public function _link(string $value): void {
		$this->hash = '';
		$this->link = trim($value);
	}
	/** @param int|numeric-string $value */
	public function _date(int|string $value): void {
		$value = (int)$value;
		$this->hasExplicitDate = $value > 1;
		$this->date = $this->hasExplicitDate ? $value : time();
	}

	/**
	 * @param int|numeric-string $value
	 * 32-bit systems provide a string and will fail in year 2038
	 */
	public function _lastSeen(int|string $value): void {
		$value = (int)$value;
		$this->lastSeen = $value > 0 ? $value : 0;
	}

	public function _lastModified(int|string $value): void {
		$value = (int)$value;
		$this->lastModified = $value > 0 ? $value : null;
	}

	public function _lastUserModified(int|string $value): void {
		$value = (int)$value;
		$this->lastUserModified = $value > 0 ? $value : null;
	}

	/** @param int|numeric-string $value */
	public function _dateAdded(int|string $value, bool $microsecond = false): void {
		if ($microsecond) {
			$this->date_added = (string)($value);
		} else {
			$this->date_added = $value . '000000';
		}
	}

	public function _isRead(bool|int|null $value): void {
		$this->is_read = $value === null ? null : (bool)$value;
	}

	public function _isFavorite(bool|int|null $value): void {
		$this->is_favorite = $value === null ? null : (bool)$value;
	}

	public function _feed(?FreshRSS_Feed $feed): void {
		$this->feed = $feed;
		$this->feedId = $this->feed == null ? 0 : $this->feed->id();
	}

	private function _feedId(int $id): void {
		$this->feed = null;
		$this->feedId = $id;
	}

	/** @param array<string>|string $value */
	public function _tags(array|string $value): void {
		$this->hash = '';
		if (!is_array($value)) {
			$value = preg_split('/\s*(?:(?<![^\s,])#+|,)\s*/', $value, -1, PREG_SPLIT_NO_EMPTY) ?: [];
		}
		$this->tags = $value;
	}

	/**
	 * Require a database query, so not supposed to be used in main cases.
	 * Note that incoming articles (the main case of filter actions) do not have labels yet.
	 * @return list<array{id:int,name:string}>
	 */
	private function labels(): array {
		if ($this->labels === false) {
			$this->labels = [];
			if ($this->id !== '0') {
				foreach (FreshRSS_Factory::createTagDao()->getTagsForEntry($this->id) as $label) {
					if ($label['checked']) {
						$this->labels[] = [
							'id' => $label['id'],
							'name' => $label['name'],
						];
					}
				}
			}
		}
		return $this->labels;
	}

	public function matches(FreshRSS_BooleanSearch $booleanSearch): bool {
		static $databaseDao = null;
		if (!($databaseDao instanceof FreshRSS_DatabaseDAO)) {
			$databaseDao = FreshRSS_Factory::createDatabaseDAO();
		}
		$ok = true;
		foreach ($booleanSearch->searches() as $i => $filter) {
			if ($filter instanceof FreshRSS_BooleanSearch) {
				// BooleanSearches are combined by AND (default) or OR or AND NOT (special cases) operators and are recursive
				if ($ok && $i > 0 && in_array($filter->operator(), ['OR', 'OR NOT'], true)) {
					return true;	// AND has precedence over OR
				}
				match ($filter->operator()) {
					'AND' => $ok &= $this->matches($filter),
					'OR' => $ok = $this->matches($filter),
					'AND NOT' => $ok &= !$this->matches($filter),
					'OR NOT' => $ok = !$this->matches($filter),
					default => $ok &= $this->matches($filter),
				};
			} elseif ($filter instanceof FreshRSS_Search) {
				// Searches are combined by OR and are not recursive
				$ok = true;
				if ($filter->getEntryIds() !== null) {
					$ok &= $this->id !== '0' && in_array($this->id, $filter->getEntryIds(), true);
				}
				if ($ok && $filter->getNotEntryIds() !== null) {
					$ok &= $this->id !== '0' && !in_array($this->id, $filter->getNotEntryIds(), true);
				}
				if ($ok && $filter->getMinDate() !== null) {
					$ok &= $this->id !== '0' && strnatcmp($this->id, $filter->getMinDate() . '000000') >= 0;
				}
				if ($ok && $filter->getMaxDate() !== null) {
					$ok &= $this->id !== '0' && strnatcmp($this->id, $filter->getMaxDate() . '000000') <= 0;
				}
				if ($ok && ($filter->getNotMinDate() !== null || $filter->getNotMaxDate() !== null)) {
					$ok &= ($filter->getNotMinDate() !== null && strnatcmp($this->id, $filter->getNotMinDate() . '000000') < 0) ||
						($filter->getNotMaxDate() !== null && strnatcmp($this->id, $filter->getNotMaxDate() . '000000') > 0);
				}
				if ($ok && $filter->getMinPubdate() !== null) {
					$ok &= $this->date >= $filter->getMinPubdate();
				}
				if ($ok && $filter->getMaxPubdate() !== null) {
					$ok &= $this->date <= $filter->getMaxPubdate();
				}
				if ($ok && ($filter->getNotMinPubdate() !== null || $filter->getNotMaxPubdate() !== null)) {
					$ok &= ($filter->getNotMinPubdate() !== null && $this->date < $filter->getNotMinPubdate()) ||
						($filter->getNotMaxPubdate() !== null && $this->date > $filter->getNotMaxPubdate());
				}
				if ($ok && $filter->getMinModifiedDate() !== null) {
					$ok &= ($this->lastModified ?? 0) >= $filter->getMinModifiedDate();
				}
				if ($ok && $filter->getMaxModifiedDate() !== null) {
					$ok &= ($this->lastModified ?? 0) <= $filter->getMaxModifiedDate();
				}
				if ($ok && ($filter->getNotMinModifiedDate() !== null || $filter->getNotMaxModifiedDate() !== null)) {
					$ok &= ($filter->getNotMinModifiedDate() !== null && ($this->lastModified ?? 0) < $filter->getNotMinModifiedDate()) ||
						($filter->getNotMaxModifiedDate() !== null && ($this->lastModified ?? 0) > $filter->getNotMaxModifiedDate());
				}
				if ($ok && $filter->getMinUserdate() !== null) {
					$ok &= ($this->lastUserModified ?? 0) >= $filter->getMinUserdate();
				}
				if ($ok && $filter->getMaxUserdate() !== null) {
					$ok &= ($this->lastUserModified ?? 0) <= $filter->getMaxUserdate();
				}
				if ($ok && ($filter->getNotMinUserdate() !== null || $filter->getNotMaxUserdate() !== null)) {
					$ok &= ($filter->getNotMinUserdate() !== null && ($this->lastUserModified ?? 0) < $filter->getNotMinUserdate()) ||
						($filter->getNotMaxUserdate() !== null && ($this->lastUserModified ?? 0) > $filter->getNotMaxUserdate());
				}
				if ($ok && $filter->getFeedIds() !== null) {
					$ok &= $this->feedId !== 0 && in_array($this->feedId, $filter->getFeedIds(), true);
				}
				if ($ok && $filter->getNotFeedIds() !== null) {
					$ok &= $this->feedId !== 0 && !in_array($this->feedId, $filter->getNotFeedIds(), true);
				}
				if ($ok && $filter->getCategoryIds() !== null) {
					$ok &= in_array($this->feed()?->categoryId(), $filter->getCategoryIds(), true);
				}
				if ($ok && $filter->getNotCategoryIds() !== null) {
					$ok &= !in_array($this->feed()?->categoryId(), $filter->getNotCategoryIds(), true);
				}
				if ($ok && $filter->getAuthor() !== null) {
					foreach ($filter->getAuthor() as $author) {
						$ok &= $databaseDao::strilike(implode(';', $this->authors), $author, contains: true);
					}
				}
				if ($ok && $filter->getAuthorRegex() !== null) {
					foreach ($filter->getAuthorRegex() as $author) {
						$ok &= $this->regexMatch($author, implode("\n", $this->authors), $booleanSearch) === 1;
					}
				}
				if ($ok && $filter->getNotAuthor() !== null) {
					foreach ($filter->getNotAuthor() as $author) {
						$ok &= !$databaseDao::strilike(implode(';', $this->authors), $author, contains: true);
					}
				}
				if ($ok && $filter->getNotAuthorRegex() !== null) {
					foreach ($filter->getNotAuthorRegex() as $author) {
						$ok &= $this->regexMatch($author, implode("\n", $this->authors), $booleanSearch) === 0;
					}
				}
				if ($ok && $filter->getIntitle() !== null) {
					foreach ($filter->getIntitle() as $title) {
						$ok &= $databaseDao::strilike($this->title, $title, contains: true);
					}
				}
				if ($ok && $filter->getIntitleRegex() !== null) {
					foreach ($filter->getIntitleRegex() as $title) {
						$ok &= $this->regexMatch($title, $this->title, $booleanSearch) === 1;
					}
				}
				if ($ok && $filter->getNotIntitle() !== null) {
					foreach ($filter->getNotIntitle() as $title) {
						$ok &= !$databaseDao::strilike($this->title, $title, contains: true);
					}
				}
				if ($ok && $filter->getNotIntitleRegex() !== null) {
					foreach ($filter->getNotIntitleRegex() as $title) {
						$ok &= $this->regexMatch($title, $this->title, $booleanSearch) === 0;
					}
				}
				if ($ok && $filter->getIntext() !== null) {
					foreach ($filter->getIntext() as $content) {
						$ok &= $databaseDao::strilike($this->content, $content, contains: true);
					}
				}
				if ($ok && $filter->getIntextRegex() !== null) {
					foreach ($filter->getIntextRegex() as $content) {
						$ok &= $this->regexMatch($content, $this->content, $booleanSearch) === 1;
					}
				}
				if ($ok && $filter->getNotIntext() !== null) {
					foreach ($filter->getNotIntext() as $content) {
						$ok &= !$databaseDao::strilike($this->content, $content, contains: true);
					}
				}
				if ($ok && $filter->getNotIntextRegex() !== null) {
					foreach ($filter->getNotIntextRegex() as $content) {
						$ok &= $this->regexMatch($content, $this->content, $booleanSearch) === 0;
					}
				}
				if ($ok && $filter->getTags() !== null) {
					foreach ($filter->getTags() as $tag2) {
						$found = false;
						foreach ($this->tags as $tag1) {
							$tag1 = ltrim($tag1, '#');
							if ($databaseDao::strilike($tag1, $tag2, contains: false)) {
								$found = true;
								break;
							}
						}
						$ok &= $found;
					}
				}
				if ($ok && $filter->getTagsRegex() !== null) {
					foreach ($filter->getTagsRegex() as $tag2) {
						$found = false;
						foreach ($this->tags as $tag1) {
							$tag1 = ltrim($tag1, '#');
							if ($this->regexMatch($tag2, $tag1, $booleanSearch) === 1) {
								$found = true;
								break;
							}
						}
						$ok &= $found;
					}
				}
				if ($ok && $filter->getNotTags() !== null) {
					foreach ($filter->getNotTags() as $tag2) {
						$found = false;
						foreach ($this->tags as $tag1) {
							$tag1 = ltrim($tag1, '#');
							if ($databaseDao::strilike($tag1, $tag2, contains: false)) {
								$found = true;
								break;
							}
						}
						$ok &= !$found;
					}
				}
				if ($ok && $filter->getNotTagsRegex() !== null) {
					foreach ($filter->getNotTagsRegex() as $tag2) {
						$found = false;
						foreach ($this->tags as $tag1) {
							$tag1 = ltrim($tag1, '#');
							if ($this->regexMatch($tag2, $tag1, $booleanSearch) === 1) {
								$found = true;
								break;
							}
						}
						$ok &= !$found;
					}
				}
				if ($ok && $filter->getInurl() !== null) {
					foreach ($filter->getInurl() as $url) {
						$ok &= stripos($this->link, $url) !== false;
					}
				}
				if ($ok && $filter->getInurlRegex() !== null) {
					foreach ($filter->getInurlRegex() as $url) {
						$ok &= $this->regexMatch($url, $this->link, $booleanSearch) === 1;
					}
				}
				if ($ok && $filter->getNotInurl() !== null) {
					foreach ($filter->getNotInurl() as $url) {
						$ok &= stripos($this->link, $url) === false;
					}
				}
				if ($ok && $filter->getNotInurlRegex() !== null) {
					foreach ($filter->getNotInurlRegex() as $url) {
						$ok &= $this->regexMatch($url, $this->link, $booleanSearch) === 0;
					}
				}
				if ($ok && $filter->getSearch() !== null) {
					foreach ($filter->getSearch() as $needle) {
						$ok &= ($databaseDao::strilike($this->title, $needle, contains: true) || $databaseDao::strilike($this->content, $needle, contains: true));
					}
				}
				if ($ok && $filter->getNotSearch() !== null) {
					foreach ($filter->getNotSearch() as $needle) {
						$ok &= (!$databaseDao::strilike($this->title, $needle, contains: true) && !$databaseDao::strilike($this->content, $needle, contains: true));
					}
				}
				if ($ok && $filter->getSearchRegex() !== null) {
					foreach ($filter->getSearchRegex() as $needle) {
						$ok &= ($this->regexMatch($needle, $this->title, $booleanSearch) === 1 || $this->regexMatch($needle, $this->content, $booleanSearch) === 1);
					}
				}
				if ($ok && $filter->getNotSearchRegex() !== null) {
					foreach ($filter->getNotSearchRegex() as $needle) {
						$ok &= ($this->regexMatch($needle, $this->title, $booleanSearch) === 0 && $this->regexMatch($needle, $this->content, $booleanSearch) === 0);
					}
				}
				// Labels are not supposed to be used in this function, but implemented here for flexibility, though with slow DB lookup
				if ($ok && $filter->getLabelIds() !== null) {
					$labelIds = array_column($this->labels(), 'id');
					foreach ($filter->getLabelIds() as $label_ids) {
						if ($label_ids === '*') {
							$ok &= $labelIds !== [];
						} else {
							$ok &= array_intersect($labelIds, $label_ids) !== [];
						}
					}
				}
				if ($ok && $filter->getNotLabelIds() !== null) {
					$labelIds = array_column($this->labels(), 'id');
					foreach ($filter->getNotLabelIds() as $label_ids) {
						if ($label_ids === '*') {
							$ok &= $labelIds === [];
						} else {
							$ok &= array_intersect($labelIds, $label_ids) === [];
						}
					}
				}
				if ($ok && $filter->getLabelNames() !== null) {
					$labelNames = array_column($this->labels(), 'name');
					foreach ($filter->getLabelNames() as $label_names) {
						$ok &= array_intersect($labelNames, $label_names) !== [];
					}
				}
				if ($ok && $filter->getNotLabelNames() !== null) {
					$labelNames = array_column($this->labels(), 'name');
					foreach ($filter->getNotLabelNames() as $label_names) {
						$ok &= array_intersect($labelNames, $label_names) === [];
					}
				}
				if ($ok) {
					return true;
				}
			}
		}
		return (bool)$ok;
	}

	/**
	 * Handle `preg_match()` errors with better logging
	 * @return int|false Same return values as preg_match()
	 */
	private function regexMatch(string $pattern, string $subject, FreshRSS_BooleanSearch $booleanSearch): int|false {
		/** @var array<string,bool> */
		static $loggedRegexes = [];

		$result = @preg_match($pattern, $subject);
		if ($result === false && preg_last_error() === PREG_INTERNAL_ERROR) {
			if (!isset($loggedRegexes[$pattern])) {
				$loggedRegexes[$pattern] = true;	// Log only once per run
				Minz_Log::warning(__METHOD__ . ' Invalid PCRE regex `' . $pattern . '`; ' .
					(error_get_last()['message'] ?? preg_last_error_msg()) .
					'; in search: `' . $booleanSearch . '`' .
					'; first triggered by entry ' . $this->id() . ' of feed ' . $this->feedId());
			}
		}
		return $result;
	}

	/**
	 * @param array<string,bool|int> $titlesAsRead
	 * @param array<string,bool|int> $guidsAsRead
	 */
	public function applyFilterActions(array $titlesAsRead = [], array $guidsAsRead = []): void {
		$feed = $this->feed;
		if ($feed === null) {
			return;
		}
		if (!$this->isRead()) {
			if ($feed->attributeBoolean('read_upon_reception') ?? FreshRSS_Context::userConf()->mark_when['reception']) {
				$this->_isRead(true);
				Minz_ExtensionManager::callHook(Minz_HookType::EntryAutoRead, $this, 'upon_reception');
			}
			if (!empty($titlesAsRead[$this->title()])) {
				Minz_Log::debug('Mark title as read: ' . $this->title());
				$this->_isRead(true);
				Minz_ExtensionManager::callHook(Minz_HookType::EntryAutoRead, $this, 'same_title_in_feed');
			}
			if (!empty($guidsAsRead[$this->guid()])) {
				Minz_Log::debug('Mark GUID as read: ' . $this->guid());
				$this->_isRead(true);
				Minz_ExtensionManager::callHook(Minz_HookType::EntryAutoRead, $this, 'same_guid_in_category');
			}
		}
		FreshRSS_Context::userConf()->applyFilterActions($this);
		$feed->category()?->applyFilterActions($this);
		$feed->applyFilterActions($this);
	}

	/**
	 * @param string $url Overridden URL. Will default to the entry URL.
	 * @throws Minz_Exception
	 */
	public function getContentByParsing(string $url = '', int $maxRedirs = 4): string {
		$url = $url ?: htmlspecialchars_decode($this->link(), ENT_QUOTES);
		$feed = $this->feed();
		if ($url === '' || $feed === null || $feed->pathEntries() === '') {
			return '';
		}

		$conditions = $feed->attributeArray('path_entries_conditions') ?? [];
		$conditions = array_filter($conditions, fn($v): bool => (is_string($v) ? trim($v) : '') !== '');
		if (count($conditions) > 0) {
			$found = false;
			foreach ($conditions as $condition) {
				if (!is_string($condition) || trim($condition) === '') {
					continue;
				}
				$booleanSearch = new FreshRSS_BooleanSearch($condition);
				if ($this->matches($booleanSearch)) {
					$found = true;
					break;
				}
			}
			if (!$found) {
				return '';
			}
		}

		$cachePath = $feed->cacheFilename($url . '#' . $feed->pathEntries());
		$attributes = $feed->attributes();
		$curlOptions = $feed->curlOptions();
		$feedUrl = htmlspecialchars_decode($feed->url(), ENT_QUOTES);
		// Articles on another origin than the feed:
		// do not send the feed’s credentials, cookies, HTTP headers and POST data there
		if (is_array($attributes['curl_params'] ?? null)) {
			$attributes['curl_params'] = \SimplePie\Misc::curl_options_for_origin(
				array_filter($attributes['curl_params'], is_int(...), ARRAY_FILTER_USE_KEY), $feedUrl, $url);
		}
		$curlOptions = \SimplePie\Misc::curl_options_for_origin($curlOptions, $feedUrl, $url);
		$response = FreshRSS_http_Util::httpGet($url, $cachePath, 'html', $attributes, $curlOptions);
		$html = $response['body'];
		if ($html !== '') {
			$doc = Dom\HTMLDocument::createFromString($html, LIBXML_NOERROR);
			$doc->characterSet = 'UTF-8';

			// Account for HTTP redirections
			$url = $response['effective_url'] ?: $url;
			$maxRedirs -= $response['redirect_count'];
			if ($maxRedirs > 0) {
				//Follow any HTML redirection
				$metas = $doc->querySelectorAll('meta[content]');
				foreach ($metas as $meta) {
					if (!$meta instanceof Dom\Element) {
						continue;
					}
					if (strtolower(trim($meta->getAttribute('http-equiv') ?? '')) === 'refresh') {
						$refresh = preg_replace('/^[0-9.; ]*\s*(url\s*=)?\s*/i', '', trim($meta->getAttribute('content') ?? ''));
						$refresh = is_string($refresh) ? \SimplePie\Misc::absolutize_url(trim($refresh, " '\""), $url) : false;
						if ($refresh != false && $refresh !== $url) {
							return $this->getContentByParsing($refresh, $maxRedirs - 1);
						}
					}
				}
			}

			$base = '';
			$baseNode = $doc->querySelector('base[href]');
			if ($baseNode instanceof Dom\Element) {
				$base = trim($baseNode->getAttribute('href') ?? '');
			}
			if ($base === '') {
				$base = $url;
			} else {
				$resolvedBase = \SimplePie\Misc::absolutize_url($base, $url);
				$baseScheme = is_string($resolvedBase) ? strtolower((string)(parse_url($resolvedBase, PHP_URL_SCHEME) ?? '')) : '';
				$base = ($resolvedBase !== false && ($baseScheme === 'http' || $baseScheme === 'https')) ? $resolvedBase : $url;
			}

			$html = '';
			$cssSelector = htmlspecialchars_decode($feed->pathEntries(), ENT_QUOTES);
			$cssSelector = trim($cssSelector, ', ');
			$path_entries_filter = trim($feed->attributeString('path_entries_filter') ?? '', ', ');
			$nodeList = $doc->querySelectorAll($cssSelector);
			if ($nodeList->length === 0) {
				Minz_Log::warning('CSS content retrieval matched no elements for feed “' . $feed->name() . '” and article URL ' . $url . ': ' . $cssSelector);
			} else {
				foreach ($nodeList as $node) {
					if (!($node instanceof Dom\Element)) {
						continue;
					}
					if ($path_entries_filter !== '' && $node->matches($path_entries_filter)) {
						// Remove unwanted elements once before sanitizing, for CSS selectors to also match original content
						continue;
					}
					if ($path_entries_filter !== '') {
						$filterednodeList = $node->querySelectorAll($path_entries_filter);
						foreach ($filterednodeList as $filterednode) {
							if (!($filterednode instanceof Dom\Element) || $filterednode->ownerDocument !== $doc || $filterednode->parentNode === null) {
								continue;
							}
							$filterednode->remove();
						}
					}
					if ($node->ownerDocument !== $doc || $node->parentNode === null) {
						continue;
					}
					$html .= $doc->saveHTML($node) . "\n";
				}
			}

			unset($doc);
			$html = FreshRSS_SimplePieCustom::sanitizeHTML($html, $base);
			if ($nodeList->length > 0 && trim($html) === '') {
				Minz_Log::warning('CSS content retrieval returned no content for feed “' . $feed->name() . '” and article URL ' . $url . ': ' . $cssSelector);
			}

			if ($path_entries_filter !== '') {
				// Remove unwanted elements again after sanitizing, for CSS selectors to also match sanitized content
				$modified = false;
				$doc = self::parseUtf8Html($html, LIBXML_NOERROR);
				$doc->characterSet = 'UTF-8';
				$filterednodeList = $doc->querySelectorAll($path_entries_filter);
				foreach ($filterednodeList as $filterednode) {
					if (!($filterednode instanceof Dom\Element) || $filterednode->ownerDocument !== $doc || $filterednode->parentNode === null) {
						continue;
					}
					$filterednode->remove();
					$modified = true;
				}
				if ($modified) {
					$bodyNode = $doc->querySelector('body');
					$html = $doc->saveHTML($bodyNode ?? $doc->firstElementChild) ?: $html;
				}
			}

			return trim($html);
		} else {
			throw new Minz_Exception();
		}
	}

	/**
	 * @return bool True if the content was modified, false otherwise
	 */
	public function loadCompleteContent(bool $force = false): bool {
		// Content handling
		// Trying to fetch full article content even when feeds do not propose it
		$feed = $this->feed();
		if ($feed === null) {
			return false;
		}
		if (trim($feed->pathEntries()) != '') {
			$entryDAO = FreshRSS_Factory::createEntryDao();
			$entry = $force ? null : $entryDAO->searchByGuid($this->feedId, $this->guid);
			if ($entry !== null) {
				// The article already exists in the database, so simply reload its content
				$this->_attribute('original_content', $this->content);
				$this->content = $entry->content(false);
			} else {
				try {
					// The article is not yet in the database, so let’s fetch it
					$fullContent = $this->getContentByParsing();
					if ('' !== $fullContent) {
						$originalContent = $this->originalContent();
						// Unique delimiter, inspired by MIME multipart boundaries
						$delimiter = bin2hex(random_bytes(16));
						$this->_attribute('full_content_delimiter', $delimiter);
						$fullContent = "<!-- FULLCONTENT {$delimiter} start //-->{$fullContent}<!-- FULLCONTENT {$delimiter} end //-->";
						switch ($feed->attributeString('content_action')) {
							case 'prepend':
								$this->_attribute('original_content');
								$this->content = $fullContent . $originalContent;
								break;
							case 'append':
								$this->_attribute('original_content');
								$this->content = $originalContent . $fullContent;
								break;
							case 'replace':
							default:
								$this->_attribute('original_content', $originalContent);
								$this->content = $fullContent;
								break;
						}
						return true;
					}
				} catch (Exception $e) {
					// Nothing to do: the request failed, so keep the previous content
					Minz_Log::warning($e->getMessage());
				}
			}
		} elseif (trim($feed->attributeString('path_entries_filter') ?? '') !== '') {
			$originalContent = $this->attributeString('original_content') ?? $this->content;
			$doc = self::parseUtf8Html($originalContent, LIBXML_NOERROR | Dom\HTML_NO_DEFAULT_NS);
			$doc->characterSet = 'UTF-8';
			$pathEntriesFilter = $feed->attributeString('path_entries_filter');
			$filterednodeList = $doc->querySelectorAll($pathEntriesFilter);
			foreach ($filterednodeList as $filterednode) {
				if (!($filterednode instanceof Dom\Element) || $filterednode->ownerDocument !== $doc || $filterednode->parentNode === null) {
					continue;
				}
				$filterednode->remove();
			}
			$bodyNode = $doc->querySelector('body');
			$html = $doc->saveHTML($bodyNode ?? $doc->firstElementChild) ?: '';
			$html = preg_replace('%^\s*<body>\s*|\s*</body>\s*$%i', '', $html) ?? '';
			$this->_attribute('original_content');
			if (is_string($html) && $this->content !== $html) {
				$this->_attribute('original_content', $originalContent);
				$this->content = $html;
				return true;
			}
		} else {
			$originalContent = $this->originalContent();
			if ($originalContent !== $this->content) {
				$this->content = $originalContent;
				return true;
			}
		}
		return false;
	}

	/**
	 * @return array{id:string,guid:string,title:string,author:string,content:string,link:string,date:int,
	 * 	lastSeen:int,lastModified:?int,lastUserModified:?int,
	 * 	hash:string,is_read:?bool,is_favorite:?bool,id_feed:int,tags:string,attributes:array<string,mixed>}
	 */
	public function toArray(): array {
		return [
			'id' => $this->id(),
			'guid' => $this->guid(),
			'title' => $this->title(),
			'author' => $this->authors(true),
			'content' => $this->content(false),
			'link' => $this->link(raw: true),
			'date' => $this->date(true),
			'lastSeen' => $this->lastSeen(),
			'lastModified' => $this->lastModified(),
			'lastUserModified' => $this->lastUserModified(),
			'hash' => $this->hash(),
			'is_read' => $this->isRead(),
			'is_favorite' => $this->isFavorite(),
			'id_feed' => $this->feedId(),
			'tags' => $this->tags(true),
			'attributes' => $this->attributes(),
		];
	}

	/**
	 * @return array{array<string>,array<string>} Array of first tags to show, then array of remaining tags
	 */
	public function tagsFormattingHelper(): array {
		$firstTags = [];
		$remainingTags = [];

		if (FreshRSS_Context::hasUserConf() && in_array(FreshRSS_Context::userConf()->show_tags, ['b', 'f', 'h'], true)) {
			$maxTagsDisplayed = (int)FreshRSS_Context::userConf()->show_tags_max;
			$tags = $this->tags();
			if (!empty($tags)) {
				if ($maxTagsDisplayed > 0) {
					$firstTags = array_slice($tags, 0, $maxTagsDisplayed);
					$remainingTags = array_slice($tags, $maxTagsDisplayed);
				} else {
					$firstTags = $tags;
				}
			}
		}
		return [$firstTags,$remainingTags];
	}

	/**
	 * Integer format conversion for Google Reader API format
	 * @param numeric-string|int $dec Decimal number
	 * @return string 64-bit hexa https://github.com/mihaip/google-reader-api
	 */
	private static function dec2hex(string|int $dec): string {
		return PHP_INT_SIZE < 8 ? // 32-bit ?
			str_pad(gmp_strval(gmp_init($dec, 10), 16), 16, '0', STR_PAD_LEFT) :
			str_pad(dechex((int)($dec)), 16, '0', STR_PAD_LEFT);
	}

	/**
	 * Some clients (tested with News+) would fail if sending too long item content
	 * @var int
	 */
	public const API_MAX_COMPAT_CONTENT_LENGTH = 500000;

	/**
	 * N.B.: To avoid expensive lookups, ensure to set `$entry->_feed($feed)` before calling this function.
	 * @param string $mode Set to `'compat'` to use an alternative Unicode representation for problematic HTML special characters not decoded by some clients;
	 * 	set to `'freshrss'` for using FreshRSS additions for internal use (e.g. export/import).
	 * @param array<string> $labels List of labels associated to this entry.
	 * @param bool $includeUserState Set to false to omit the read, favourite, and priority states, e.g. for shared user queries.
	 * @return array<string,mixed> A representation of this entry in a format compatible with Google Reader API
	 */
	public function toGReader(string $mode = '', array $labels = [], bool $includeUserState = true): array {

		$feed = $this->feed();
		$category = $feed == null ? null : $feed->category();

		$item = [
			'frss:id' => $this->id(),
			'id' => 'tag:google.com,2005:reader/item/' . self::dec2hex($this->id()),
			'crawlTimeMsec' => substr($this->dateAdded(true, true), 0, -3),
			'timestampUsec' => '' . $this->dateAdded(true, true), //EasyRSS & Reeder
			'published' => $this->date(true),
			// 'updated' => $this->date(true),
			'title' => $this->title(),
			'canonical' => [
				['href' => htmlspecialchars_decode($this->link(), ENT_QUOTES)],
			],
			'alternate' => [
				[
					'href' => htmlspecialchars_decode($this->link(), ENT_QUOTES),
					'type' => 'text/html',
				],
			],
			'categories' => [
				'user/-/state/com.google/reading-list',
			],
			'origin' => [
				'streamId' => 'feed/' . $this->feedId,
			],
		];
		if ($mode === 'compat') {
			$item['title'] = escapeToUnicodeAlternative($this->title(), false);
			unset($item['alternate'][0]['type']);
			$item['summary'] = [
				'content' => mb_strcut($this->restoreLinkedIds($this->attributeString('diff')
					?? $this->content($feed?->attributeBoolean('display_enclosures') ?? true)), 0, self::API_MAX_COMPAT_CONTENT_LENGTH, 'UTF-8'),
			];
		} else {
			$item['content'] = [
				// No diff here, export full content.
				'content' => $this->content(false),
			];
		}
		if ($mode === 'freshrss') {
			$item['guid'] = $this->guid();
		}
		if ($category != null && $mode !== 'freshrss') {
			$item['categories'][] = 'user/-/label/' . htmlspecialchars_decode($category->name(), ENT_QUOTES);
		}
		if ($feed !== null) {
			$item['origin']['htmlUrl'] = htmlspecialchars_decode($feed->website(includeCredentials: false));
			$item['origin']['title'] = $feed->name();	//EasyRSS
			if ($mode === 'compat') {
				$item['origin']['title'] = escapeToUnicodeAlternative($feed->name(), true);
			} elseif ($mode === 'freshrss') {
				$item['origin']['feedUrl'] = htmlspecialchars_decode($feed->url(includeCredentials: false));
			}
			if ($includeUserState && $feed->priority() >= FreshRSS_Feed::PRIORITY_MAIN_STREAM) {
				$item['categories'][] = 'user/-/state/org.freshrss/main';
				if ($feed->priority() >= FreshRSS_Feed::PRIORITY_IMPORTANT) {
					$item['categories'][] = 'user/-/state/org.freshrss/important';
				}
			} elseif ($includeUserState && $feed->priority() <= FreshRSS_Feed::PRIORITY_HIDDEN) {
				$item['categories'][] = 'user/-/state/org.freshrss/hidden';
			}
		}
		foreach ($this->enclosures() as $enclosure) {
			if (!empty($enclosure['url'])) {
				$media = [
						'href' => htmlspecialchars_decode($enclosure['url'], ENT_QUOTES),
						'type' => $enclosure['type'] ?? $enclosure['medium'] ??
							(self::enclosureIsImage($enclosure) ? 'image' : ''),
					];
				if (!empty($enclosure['length'])) {
					$media['length'] = (int)$enclosure['length'];
				}
				$item['enclosure'][] = $media;
			}
		}
		$author = $this->authors(true);
		$author = ltrim($author, '; ');
		if ($author != '') {
			if ($mode === 'compat') {
				$item['author'] = escapeToUnicodeAlternative($author, false);
			} else {
				$item['author'] = $author;
			}
		}
		if ($includeUserState && $this->isRead()) {
			$item['categories'][] = 'user/-/state/com.google/read';
		} elseif ($includeUserState && $mode === 'freshrss') {
			$item['categories'][] = 'user/-/state/com.google/unread';
		}
		if ($includeUserState && $this->isFavorite()) {
			$item['categories'][] = 'user/-/state/com.google/starred';
		}
		foreach ($labels as $labelName) {
			$item['categories'][] = 'user/-/label/' . htmlspecialchars_decode($labelName, ENT_QUOTES);
		}
		foreach ($this->tags() as $tagName) {
			$item['categories'][] = htmlspecialchars_decode($tagName, ENT_QUOTES);
		}
		return $item;
	}
}
