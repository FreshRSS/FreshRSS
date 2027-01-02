<?php
declare(strict_types=1);

/**
 * Contains Boolean search from the search form.
 */
class FreshRSS_BooleanSearch implements \Stringable {

	/** The keyword `OR`, but not inside words such as `d'Or`, `señor`, `example.or.jp` */
	private const OR_REGEX = '(?<![^\\s()"])OR(?![^\\s()"!-])';

	private string $raw_input = '';
	/** @var list<FreshRSS_BooleanSearch|FreshRSS_Search> */
	private array $searches = [];
	/** Whether this search may lower the minimum visibility (priority) of the feeds, see needVisibility() */
	private bool $affectsVisibility = true;

	/**
	 * @param 'AND'|'OR'|'AND NOT'|'OR NOT' $operator
	 * @throws Minz_BadRequestException if the search is too long or if the parentheses are nested too deeply
	 */
	public function __construct(
		string $input,
		int $level = 0,
		private readonly string $operator = 'AND',
		bool $allowUserQueries = true,
		bool $expandUserQueries = true
	) {
		$input = trim($input);
		$input = ltrim($input, ' )');
		$input = rtrim($input, ' (\\');
		if ($input === '') {
			return;
		}
		$this->raw_input = $input;

		if ($level === 0) {
			if (strlen($input) > FreshRSS_Context::systemConf()->limits['max_search_length']) {
				throw new Minz_BadRequestException('Search is too long!');
			}
			$input = self::escapeLiterals($input);
			if ($expandUserQueries || !$allowUserQueries) {
				$input = $this->parseUserQueryNames($input, $allowUserQueries);
				$input = $this->parseUserQueryIds($input, $allowUserQueries);
			}
			$input = trim($input);
		}

		$input = self::consistentOrParentheses($input);

		// Either parse everything as a series of BooleanSearch’s combined by implicit AND
		// or parse everything as a series of Search’s combined by explicit OR
		$this->parseParentheses($input, $level) || $this->parseOrSegments($input);
	}

	public function __clone() {
		foreach ($this->searches as $key => $search) {
			$this->searches[$key] = clone $search;
		}
		$this->expanded = null;
		$this->notExpanded = null;
	}

	/** @param array{get?:string,search?:string} $query */
	private static function userQuerySearch(array $query): string {
		$search = trim($query['search'] ?? '');
		if (preg_match('/^([fc])_([0-9]+)$/D', $query['get'] ?? '', $matches)) {
			return $matches[1] . ':' . $matches[2] . ($search === '' ? '' : ' (' . $search . ')');
		}
		return $search;
	}

	/**
	 * Parse the user queries (saved searches) by name and expand them in the input string.
	 */
	private function parseUserQueryNames(string $input, bool $allowUserQueries = true): string {
		$all_matches = [];
		if (preg_match_all('/\bsearch:(?P<delim>[\'"])(?P<search>.*)(?P=delim)/U', $input, $matchesFound)) {
			$all_matches[] = $matchesFound;
		}
		if (preg_match_all('/\bsearch:(?P<search>(?:[^\s"\'()]|(?<=\\\\)[()])*)/', $input, $matchesFound)) {
			$all_matches[] = $matchesFound;
		}

		if (!empty($all_matches)) {
			$queries = [];
			foreach (FreshRSS_Context::userConf()->queries as $raw_query) {
				$search = self::userQuerySearch($raw_query);
				if (($raw_query['name'] ?? '') !== '' && $search !== '') {
					$queries[htmlspecialchars_decode($raw_query['name'], ENT_QUOTES)] = $search;
				}
			}

			$fromS = [];
			$toS = [];
			foreach ($all_matches as $matches) {
				for ($i = count($matches['search']) - 1; $i >= 0; $i--) {
					$name = trim($matches['search'][$i]);
					$name = self::unescapeLiterals($name);
					$fromS[] = $matches[0][$i];
					if ($allowUserQueries) {
						if (empty($queries[$name])) {
							$toS[] = '(e:0)';	// Set to impossible for non-existent user query
						} else {
							$toS[] = '(' . self::escapeLiterals($queries[$name]) . ')';
						}
					} else {
						$toS[] = '';
					}
				}
			}

			$input = strtr($input, array_combine($fromS, $toS));
		}
		return $input;
	}

	/**
	 * Parse the user queries (saved searches) by ID and expand them in the input string.
	 */
	private function parseUserQueryIds(string $input, bool $allowUserQueries = true): string {
		$all_matches = [];

		if (preg_match_all('/\bS:(?P<search>[0-9,]+)/', $input, $matchesFound)) {
			$all_matches[] = $matchesFound;
		}

		if (!empty($all_matches)) {
			$queries = [];
			foreach (FreshRSS_Context::userConf()->queries as $key => $raw_query) {
				$queries[$key] = self::userQuerySearch($raw_query);
			}

			$fromS = [];
			$toS = [];
			foreach ($all_matches as $matches) {
				if (empty($matches['search'])) {	// @phpstan-ignore empty.offset (for additional safety)
					continue;
				}
				for ($i = count($matches['search']) - 1; $i >= 0; $i--) {
					$ids = explode(',', $matches['search'][$i]);
					$ids = array_map(intval(...), $ids);

					$matchedQueries = [];
					foreach ($ids as $id) {
						if (!empty($queries[$id])) {
							$matchedQueries[] = $queries[$id];
						}
					}

					$fromS[] = $matches[0][$i];
					if ($allowUserQueries) {
						if (empty($matchedQueries)) {
							$toS[] = '(e:0)';	// Set to impossible for non-existent user query
						} else {
							$escapedQueries = array_map(fn(string $query): string => self::escapeLiterals($query), $matchedQueries);
							$toS[] = '((' . implode(') OR (', $escapedQueries) . '))';
						}
					} else {
						$toS[] = '';
					}
				}
			}

			$input = strtr($input, array_combine($fromS, $toS));
		}
		return $input;
	}

	private static function hasOpenDoubleQuote(string $segment, bool $firstPart): bool {
		if (substr_count($segment, '"') % 2 === 0) {
			return false;
		}
		// Avoid re-scanning an unfinished phrase after each OR.
		if (!$firstPart || !str_contains($segment, "'")) {
			return true;
		}
		// A double quote in a single-quoted phrase like '13" monitor' is literal.
		$unescaped = self::unescapeLiterals($segment);
		$outside = preg_replace('%(?<=[\\s(:#!-]|^)(?<![\\\\]|date:)\'[^\'\\\\\r\n]++\'(?=[\\s()]|$)%', ' ', $unescaped) ?? $segment;
		return substr_count($outside, '"') % 2 !== 0;
	}

	/**
	 * Temporarily escape parentheses and 'OR' used in regex expressions or inside "quoted strings",
	 * and normalise whitespace outside "quoted strings" and regex expressions to plain spaces.
	 */
	public static function escapeLiterals(string $input): string {
		$input = preg_replace('%(?<=[\s(:#!-]|^)(?<![\\\\]|date:)([\'"/]).+?(?<!\\\\)\1(*SKIP)(*FAIL)|\s%u', ' ', $input) ?? $input;
		return preg_replace_callback('%(?<=[\\s(:#!-]|^)(?<![\\\\]|date:)(?P<delim>[\'"/]).+?(?<!\\\\)(?P=delim)[im]*%',
			function (array $matches): string {
				$match = $matches[0];
				$match = str_replace(['(', ')', ':', '#'], ['\\u0028', '\\u0029', '\\u003a', '\\u0023'], $match);
				return preg_replace_callback('/\bOR\b/i', fn(array $ms): string =>
					str_replace(['O', 'o', 'R', 'r'], ['\\u004f', '\\u006f', '\\u0052', '\\u0072'], $ms[0]),
					$match
				) ?? '';
			},
			$input
		) ?? '';
	}

	/**
	 * @param string|list<string> $input
	 * @return ($input is string ? string : list<string>)
	 */
	public static function unescapeLiterals(string|array $input): string|array {
		if (is_array($input)) {
			return array_map(self::unescapeLiterals(...), $input);
		}
		return str_replace(
			['\\u0028', '\\u0029', '\\u004f', '\\u006f', '\\u0052', '\\u0072', '\\u003a', '\\u0023'],
			['(', ')', 'O', 'o', 'R', 'r', ':', '#'],
			$input
		);
	}

	/**
	 * Example: 'ab cd OR ef OR "gh ij"' becomes '(ab cd) OR (ef) OR ("gh ij")'
	 */
	public static function addOrParentheses(string $input): string {
		$input = trim($input);
		if ($input === '') {
			return '';
		}
		$splits = preg_split('/(' . self::OR_REGEX . ')/i', $input, -1, PREG_SPLIT_DELIM_CAPTURE) ?: [];
		$ns = count($splits);
		if ($ns <= 1) {
			return $input;
		}
		$result = '';
		$segment = '';
		for ($i = 0; $i < $ns; $i++) {
			$segment .= $splits[$i];
			if (trim($segment) === '') {
				$segment = '';
			} elseif (strcasecmp($segment, 'OR') === 0) {
				$result .= $segment . ' ';
				$segment = '';
			} else {
				if (!self::hasOpenDoubleQuote($segment, $segment === $splits[$i])) {
					$segment = trim($segment);
					if (in_array($segment, ['!', '-'], true)) {
						$result .= $segment;
					} else {
						$result .= '(' . $segment . ') ';
					}
					$segment = '';
				}
			}
		}
		$segment = trim($segment);
		if (in_array($segment, ['!', '-'], true)) {
			$result .= $segment;
		} elseif ($segment !== '') {
			$result .= '(' . $segment . ')';
		}
		return trim($result);
	}

	/**
	 * If the query contains a mix of `OR` expressions with and without parentheses,
	 * then add parentheses to make the query consistent.
	 * Example: '(ab (cd OR ef)) OR gh OR ij OR (kl)' becomes '(ab ((cd) OR (ef))) OR (gh) OR (ij) OR (kl)'
	 *
	 * @throws Minz_BadRequestException if the search is too long or if the parentheses are nested too deeply
	 */
	public static function consistentOrParentheses(string $input): string {
		if (strlen($input) > FreshRSS_Context::systemConf()->limits['max_search_length']) {
			throw new Minz_BadRequestException('Search is too long!');
		}
		if (!preg_match('/(?<!\\\\)\\(/', $input)) {
			// No unescaped parentheses in the input
			return trim($input);
		}
		$parenthesesCount = 0;
		$result = '';
		$segment = '';
		$length = strlen($input);

		for ($i = 0; $i < $length; $i++) {
			$c = $input[$i];
			$backslashed = $i >= 1 && $input[$i - 1] === '\\';
			if (!$backslashed) {
				if ($c === '(') {
					if ($parenthesesCount === 0) {
						if ($segment !== '') {
							$result = rtrim($result) . ' ' . self::addOrParentheses($segment);
							$negation = preg_match('/[!-]$/', $result);
							if (!$negation) {
								$result .= ' ';
							}
							$segment = '';
						}
						$c = '';
					}
					if ($parenthesesCount >= FreshRSS_Context::systemConf()->limits['max_search_parentheses_depth']) {
						throw new Minz_BadRequestException('Search has too deeply nested parentheses!');
					}
					$parenthesesCount++;
				} elseif ($c === ')') {
					$parenthesesCount--;
					if ($parenthesesCount === 0) {
						$segment = self::consistentOrParentheses($segment);
						if ($segment !== '') {
							$result .= '(' . $segment . ')';
							$segment = '';
						}
						$c = '';
					}
				}
			}
			$segment .= $c;
		}
		if (trim($segment) !== '') {
			$result = rtrim($result);
			$negation = preg_match('/[!-]$/', $segment);
			if (!$negation) {
				$result .= ' ';
			}
			$result .= self::addOrParentheses($segment);
		}
		return trim($result);
	}

	/** @return bool True if some parenthesis logic took over, false otherwise */
	private function parseParentheses(string $input, int $level): bool {
		$input = trim($input);
		$length = strlen($input);
		$i = 0;
		$before = '';
		$hasParenthesis = false;
		$nextOperator = 'AND';
		while ($i < $length) {
			$c = $input[$i];
			$backslashed = $i >= 1 && $input[$i - 1] === '\\';

			if ($c === '(' && !$backslashed) {
				$hasParenthesis = true;

				$before = trim($before);
				if (preg_match('/[!-]$/', $before)) {
					// Trim trailing negation
					$before = rtrim($before, ' !-');
					$isOr = preg_match('/' . self::OR_REGEX . '$/i', $before);
					if ($isOr) {
						// Trim trailing OR
						$before = substr($before, 0, -2);
					}

					// The text prior to the negation is a BooleanSearch
					$searchBefore = new FreshRSS_BooleanSearch($before, $level + 1, $nextOperator);
					if (count($searchBefore->searches()) > 0) {
						$this->searches[] = $searchBefore;
					}
					$before = '';

					// The next BooleanSearch will have to be combined with AND NOT or OR NOT instead of default AND
					$nextOperator = $isOr ? 'OR NOT' : 'AND NOT';
				} elseif (preg_match('/' . self::OR_REGEX . '$/i', $before)) {
					// Trim trailing OR
					$before = substr($before, 0, -2);

					// The text prior to the OR is a BooleanSearch
					$searchBefore = new FreshRSS_BooleanSearch($before, $level + 1, $nextOperator);
					if (count($searchBefore->searches()) > 0) {
						$this->searches[] = $searchBefore;
					}
					$before = '';

					// The next BooleanSearch will have to be combined with OR instead of default AND
					$nextOperator = 'OR';
				} elseif ($before !== '') {
					// The text prior to the opening parenthesis is a BooleanSearch
					$searchBefore = new FreshRSS_BooleanSearch($before, $level + 1, $nextOperator);
					if (count($searchBefore->searches()) > 0) {
						$this->searches[] = $searchBefore;
					}
					$before = '';
				}

				// Search the matching closing parenthesis
				$parentheses = 1;
				$sub = '';
				$i++;
				while ($i < $length) {
					$c = $input[$i];
					$backslashed = $input[$i - 1] === '\\';
					if ($c === '(' && !$backslashed) {
						// One nested level deeper
						$parentheses++;
						$sub .= $c;
					} elseif ($c === ')' && !$backslashed) {
						$parentheses--;
						if ($parentheses === 0) {
							// Found the matching closing parenthesis
							$searchSub = new FreshRSS_BooleanSearch($sub, $level + 1, $nextOperator);
							$nextOperator = 'AND';
							if (count($searchSub->searches()) > 0) {
								$this->searches[] = $searchSub;
							}
							break;
						} else {
							$sub .= $c;
						}
					} else {
						$sub .= $c;
					}
					$i++;
				}
				// $sub = trim($sub);
				// if ($sub !== '') {
				// 	// TODO: Consider throwing an error or warning in case of non-matching parenthesis
				// }
			// } elseif ($c === ')') {
			// 	// TODO: Consider throwing an error or warning in case of non-matching parenthesis
			} else {
				$before .= $c;
			}
			$i++;
		}
		if ($hasParenthesis) {
			$before = trim($before);
			if (preg_match('/^' . self::OR_REGEX . '/i', $before)) {
				// The next BooleanSearch will have to be combined with OR instead of default AND
				$nextOperator = 'OR';
				// Trim leading OR
				$before = substr($before, 2);
			}

			// The remaining text after the last parenthesis is a BooleanSearch
			$searchBefore = new FreshRSS_BooleanSearch($before, $level + 1, $nextOperator);
			if (count($searchBefore->searches()) > 0) {
				$this->searches[] = $searchBefore;
			}
			return true;
		}
		// There was no parenthesis logic to apply
		return false;
	}

	private function parseOrSegments(string $input): void {
		$input = trim($input);
		if ($input === '') {
			return;
		}
		$splits = preg_split('/(' . self::OR_REGEX . ')/i', $input, -1, PREG_SPLIT_DELIM_CAPTURE) ?: [];
		$segment = '';
		$ns = count($splits);
		for ($i = 0; $i < $ns; $i++) {
			$segment = $segment . $splits[$i];
			if (trim($segment) === '' || strcasecmp($segment, 'OR') === 0) {
				$segment = '';
			} else {
				if (!self::hasOpenDoubleQuote($segment, $segment === $splits[$i])) {
					$segment = trim($segment);
					$this->searches[] = new FreshRSS_Search($segment);
					$segment = '';
				}
			}
		}
		$segment = trim($segment);
		if ($segment !== '') {
			$this->searches[] = new FreshRSS_Search($segment);
		}
	}

	/**
	 * Either a list of FreshRSS_BooleanSearch combined by implicit AND
	 * or a series of FreshRSS_Search combined by explicit OR
	 * @return list<FreshRSS_BooleanSearch|FreshRSS_Search>
	 */
	public function searches(): array {
		return $this->searches;
	}

	/** @return 'AND'|'OR'|'AND NOT'|'OR NOT' depending on how this BooleanSearch should be combined */
	public function operator(): string {
		return $this->operator;
	}

	/**
	 * Wrap the existing searches in a single BooleanSearch if needed,
	 * so that another search can be added as an additional restriction (AND).
	 */
	private function wrapSearches(): void {
		if (count($this->searches) > 1 || (count($this->searches) > 0 && $this->searches[0] instanceof FreshRSS_Search)) {
			$wrap = new FreshRSS_BooleanSearch('');
			foreach ($this->searches as $existingSearch) {
				$wrap->add($existingSearch);
			}
			if (count($wrap->searches) > 0) {
				$this->searches = [$wrap];
			}
		}
	}

	/**
	 * Add a search at the beginning of the Boolean expression, as an additional restriction (AND).
	 */
	public function prepend(FreshRSS_BooleanSearch|FreshRSS_Search $search): void {
		$this->wrapSearches();
		array_unshift($this->searches, $search);
	}

	/**
	 * Add a search at the end of the Boolean expression.
	 * `FreshRSS_Search` siblings are combined by OR,
	 * while `FreshRSS_BooleanSearch` siblings are combined by their own operator (AND by default).
	 */
	public function add(FreshRSS_BooleanSearch|FreshRSS_Search $search): void {
		$this->searches[] = $search;
	}

	/**
	 * Modify the first compatible search of the Boolean expression, or add it at the beginning.
	 * Useful to modify some search parameters.
	 * @return FreshRSS_BooleanSearch a new instance, modified.
	 */
	public function enforce(FreshRSS_Search $search): self {
		$result = clone $this;
		$result->raw_input = '';
		$result->expanded = null;
		$result->notExpanded = null;

		if (count($result->searches) === 1 && $result->searches[0] instanceof FreshRSS_Search) {
			$result->searches[0] = $result->searches[0]->enforce($search);
			return $result;
		}
		if (count($result->searches) === 2) {
			foreach ($result->searches as $booleanSearch) {
				if (!($booleanSearch instanceof FreshRSS_BooleanSearch)) {
					break;
				}
				if ($booleanSearch->operator() === 'AND') {
					if (count($booleanSearch->searches) === 1 && $booleanSearch->searches[0] instanceof FreshRSS_Search &&
						$booleanSearch->searches[0]->hasSameOperators($search)) {
						$booleanSearch->searches[0] = $search;
						return $result;
					}
				}
			}
		}

		$result->wrapSearches();
		array_unshift($result->searches, $search);
		return $result;
	}

	/**
	 * Remove the first compatible search of the Boolean expression, if any.
	 * Useful to modify some search parameters.
	 * @return FreshRSS_BooleanSearch a new instance, modified.
	 */
	public function remove(FreshRSS_Search $search): self {
		$result = clone $this;
		$result->raw_input = '';
		$result->expanded = null;
		$result->notExpanded = null;

		if (count($result->searches) === 1 && $result->searches[0] instanceof FreshRSS_Search) {
			$result->searches[0] = $result->searches[0]->remove($search);
			return $result;
		}
		if (count($result->searches) === 2) {
			foreach ($result->searches as $booleanSearch) {
				if (!($booleanSearch instanceof FreshRSS_BooleanSearch)) {
					break;
				}
				if ($booleanSearch->operator() === 'AND') {
					if (count($booleanSearch->searches) === 1 && $booleanSearch->searches[0] instanceof FreshRSS_Search &&
						$booleanSearch->searches[0]->hasSameOperators($search)) {
						array_shift($booleanSearch->searches);
						return $result;
					}
				}
			}
		}
		return $result;
	}

	/**
	 * Return the minimum visibility (priority) level needed for this Boolean search, or null if it does not require any specific visibility level.
	 * For instance, if the search includes some feed IDs then it will return PRIORITY_HIDDEN,
	 * and if it includes some category IDs then it will return PRIORITY_CATEGORY.
	 */
	public function needVisibility(): ?int {
		if (!$this->affectsVisibility) {
			return null;
		}
		$minVisibility = FreshRSS_Feed::PRIORITY_IMPORTANT + 1;
		foreach ($this->searches as $search) {
			if ($search instanceof FreshRSS_BooleanSearch) {
				$visibility = $search->needVisibility();
				if ($visibility !== null) {
					$minVisibility = min($minVisibility, $visibility);
				}
			} elseif ($search instanceof FreshRSS_Search) {
				$visibility = $search->needVisibility();
				if ($visibility !== null) {
					$minVisibility = min($minVisibility, $visibility);
				}
			}
		}
		return $minVisibility < FreshRSS_Feed::PRIORITY_IMPORTANT ? $minVisibility : null;
	}

	/**
	 * Make this search a pure filter, which does not lower the minimum visibility (priority) of the feeds,
	 * e.g. for the search added by a visitor of a shared user query, which must not see more than what is shared.
	 */
	public function ignoreVisibility(): self {
		$this->affectsVisibility = false;
		return $this;
	}

	/**
	 * Whether this search only uses operators that a visitor of a shared user query may use to filter its results:
	 * no regular expressions (they are evaluated by the database, possibly also on articles outside of the share),
	 * and no operators on the private state of the owner (user labels, date of user modification).
	 */
	public function isAllowedInSharedQuery(): bool {
		foreach ($this->searches as $search) {
			if (!$search->isAllowedInSharedQuery()) {
				return false;
			}
		}
		return true;
	}

	/** Number of terms of this search, in all its parts */
	public function countTerms(): int {
		$count = 0;
		foreach ($this->searches as $search) {
			$count += $search->countTerms();
		}
		return $count;
	}

	private ?string $expanded = null;

	#[\Override]
	public function __toString(): string {
		if ($this->expanded === null) {
			$result = '';
			foreach ($this->searches as $search) {
				$part = $search->__toString();
				if ($part === '') {
					continue;
				}
				$operator = $search instanceof FreshRSS_BooleanSearch ? $search->operator : 'OR';

				if ((str_contains($part, ' ') || str_starts_with($part, '-')) && (count($this->searches) > 1 || in_array($operator, ['OR NOT', 'AND NOT'], true))) {
					$part = '(' . $part . ')';
				}

				$result .= match ($operator) {
					'OR' => $result === '' ? '' : ' OR ',
					'OR NOT' => $result === '' ? '-' : ' OR -',
					'AND NOT' => $result === '' ? '-' : ' -',
					'AND' => $result === '' ? '' : ' ',
					default => throw new InvalidArgumentException('Invalid operator: ' . $operator),
				} . $part;
			}
			$this->expanded = trim($result);
		}
		return $this->expanded;
	}

	private ?string $notExpanded = null;

	/**
	 * @param bool $expandUserQueries Whether to expand user queries (saved searches) or not
	 * @throws Minz_BadRequestException if the search is too long or if the parentheses are nested too deeply
	 */
	public function toString(bool $expandUserQueries = true): string {
		if ($expandUserQueries) {
			return $this->__toString();
		}
		$this->notExpanded ??= (new FreshRSS_BooleanSearch($this->raw_input, expandUserQueries: false))->__toString();
		return $this->notExpanded;
	}

	/** @return string Plain text search query. Must be XML-encoded or URL-encoded depending on the situation */
	#[Deprecated('Use __toString(expanded: false) instead')]
	public function getRawInput(): string {
		return $this->raw_input;
	}
}
