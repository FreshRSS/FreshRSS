<?php
declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;

final class BooleanSearchTest extends \PHPUnit\Framework\TestCase {

	#[\Override]
	protected function setUp(): void {
		if (!FreshRSS_Context::hasSystemConf()) {
			FreshRSS_Context::initSystem();
		}
	}

	/**
	 * `FreshRSS_BooleanSearch::prepend()` is used to restrict an existing search with an extra condition,
	 * such as the maximum publication date of the “mark as read → articles older than one day/week” action.
	 * @return list<array{string,string,list<string|int>}>
	 */
	public static function providePrependMaxPubdate(): array {
		return [
			['', '(e.date <= ?)', [1700000000]],
			['intitle:sale', '(e.date <= ?) AND ((e.title LIKE ?))', [1700000000, '%sale%']],
			['intitle:a OR intitle:b', '(e.date <= ?) AND ((e.title LIKE ?) OR (e.title LIKE ?))', [1700000000, '%a%', '%b%']],
		];
	}

	/** @param list<string|int> $expectedValues */
	#[DataProvider('providePrependMaxPubdate')]
	public function test_prepend_restrictsTheSearchInsteadOfWideningIt(string $input, string $expectedSql, array $expectedValues): void {
		$booleanSearch = new FreshRSS_BooleanSearch($input);
		$maxPubdate = new FreshRSS_Search('');
		$maxPubdate->setMaxPubdate(1700000000);
		$booleanSearch->prepend($maxPubdate);

		[$values, $sql] = FreshRSS_EntryDAO::sqlBooleanSearch('e.', $booleanSearch);
		self::assertSame($expectedSql, trim($sql));
		self::assertSame($expectedValues, $values);
	}

	/** @return list<array{string,string,int|null}> */
	public static function provideIgnoredVisibility(): array {
		return [
			['', 'f:1', null],
			['', 'f:0 OR -f:0', null],
			['', 'c:2', null],
			['intitle:a', '(f:1) OR c:2', null],
			['f:1', 'intitle:a', FreshRSS_Feed::PRIORITY_HIDDEN],
			['c:2', 'f:1', FreshRSS_Feed::PRIORITY_CATEGORY],
		];
	}

	/**
	 * The search added by a visitor of a shared user query must only filter the results, not include feeds with a lower visibility,
	 * while the search of the user query itself keeps its effect on the visibility.
	 */
	#[DataProvider('provideIgnoredVisibility')]
	public function test_ignoreVisibility_keepsOnlyTheVisibilityOfTheOtherSearch(string $querySearch, string $userSearch, ?int $expected): void {
		$filter = (new FreshRSS_BooleanSearch($userSearch, 0, 'AND', allowUserQueries: false))->ignoreVisibility();
		self::assertNull($filter->needVisibility());
		self::assertSame($userSearch === '' ? '' : (string)new FreshRSS_BooleanSearch($userSearch), (string)$filter);

		$combined = new FreshRSS_BooleanSearch('');
		$combined->add(new FreshRSS_BooleanSearch($querySearch));
		$combined->add($filter);
		self::assertSame($expected, $combined->needVisibility());
		self::assertSame($expected, (clone $combined)->needVisibility());
	}

	/** @return list<array{string,bool}> */
	public static function provideSharedQuerySearches(): array {
		return [
			['', true],
			['word "two words" -other', true],
			['intitle:a intext:b inurl:c author:"d e" #f -intitle:g -#h', true],
			['e:1639310674957894 f:1,2 -f:3 c:4 -c:5', true],
			['date:P1W pubdate:2024/ mdate:P1D -date:P1D', true],
			['(intitle:a OR author:b) -(c d)', true],
			['/regex/', false],
			['-/regex/i', false],
			['intitle:/a/', false],
			['intext:/a/', false],
			['inurl:/a/', false],
			['author:/a/m', false],
			['#/a/', false],
			['word (intitle:a OR intext:/b/)', false],
			['-(a OR /b/)', false],
			['L:1', false],
			['L:*', false],
			['-L:*', false],
			['label:a', false],
			['labels:"a,b"', false],
			['-label:a', false],
			['userdate:P1Y', false],
			['-userdate:P1Y', false],
			['a OR userdate:2024/', false],
		];
	}

	#[DataProvider('provideSharedQuerySearches')]
	public function test_isAllowedInSharedQuery(string $input, bool $expected): void {
		$search = new FreshRSS_BooleanSearch($input, 0, 'AND', allowUserQueries: false);
		self::assertSame($expected, $search->isAllowedInSharedQuery());
	}

	/** @return list<array{string,int}> */
	public static function provideTermCounts(): array {
		return [
			['', 0],
			['a', 1],
			['a b -c "d e"', 4],
			['a intitle:b date:P1W', 3],
			['f:1,2 -f:3', 3],
			['date:P1Y -date:P1M pubdate:2024/', 3],
			['(a OR b) -(c d) OR e', 5],
			[str_repeat('-a ', 100), 100],
		];
	}

	#[DataProvider('provideTermCounts')]
	public function test_countTerms(string $input, int $expected): void {
		self::assertSame($expected, (new FreshRSS_BooleanSearch($input))->countTerms());
	}

	public function test_constructor_acceptsSearchesAtTheLimits(): void {
		$input = str_repeat('a', FreshRSS_Context::systemConf()->limits['max_search_length']);
		self::assertSame($input, (string)new FreshRSS_BooleanSearch($input));
		$input = str_repeat('(', FreshRSS_Context::systemConf()->limits['max_search_parentheses_depth']) . 'ab' .
			str_repeat(')', FreshRSS_Context::systemConf()->limits['max_search_parentheses_depth']);
		self::assertSame('ab', (string)new FreshRSS_BooleanSearch($input));
	}

	/** @return list<list{string}> */
	public static function provideTooLongOrTooDeepSearches(): array {
		if (!FreshRSS_Context::hasSystemConf()) {
			FreshRSS_Context::initSystem();
		}
		$tooLong = str_repeat('a', FreshRSS_Context::systemConf()->limits['max_search_length'] + 1);
		$tooDeep = str_repeat('(', FreshRSS_Context::systemConf()->limits['max_search_parentheses_depth'] + 1) . 'ab' .
			str_repeat(')', FreshRSS_Context::systemConf()->limits['max_search_parentheses_depth'] + 1);
		return [
			[$tooLong],
			[$tooDeep],
		];
	}

	#[DataProvider('provideTooLongOrTooDeepSearches')]
	public function test_constructor_rejectsTooLongOrTooDeepSearches(string $input): void {
		self::expectException(Minz_BadRequestException::class);
		new FreshRSS_BooleanSearch($input);
	}
}
