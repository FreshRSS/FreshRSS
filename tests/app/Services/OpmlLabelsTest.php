<?php
declare(strict_types=1);

use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;

final class OpmlLabelsTest extends \PHPUnit\Framework\TestCase {
	private const FEED_URL = 'https://example.net/orchard.xml';
	private const LABEL = 'Fruit &amp; &lt;tea&gt;';

	private static function seedSubscription(string $username, int $categoryId, int $feedId): void {
		$categories = FreshRSS_Factory::createCategoryDao($username);
		$categories->checkDefault();
		self::assertSame($categoryId, $categories->addCategory(['id' => $categoryId, 'name' => 'Garden']));

		$feeds = FreshRSS_Factory::createFeedDao($username);
		self::assertSame($feedId, $feeds->addFeed([
			'id' => $feedId, 'url' => self::FEED_URL, 'kind' => FreshRSS_Feed::KIND_RSS,
			'category' => $categoryId, 'name' => 'Orchard updates', 'website' => '', 'description' => '',
			'lastUpdate' => 0, 'error' => false,
		]));
	}

	#[RunInSeparateProcess]
	#[PreserveGlobalState(false)]
	public function testLabelsRoundTripUsingReceivingFeedAndCategoryIds(): void {
		FreshRSS_Context::initSystem();
		Minz_Translate::init('en');
		FreshRSS_Context::systemConf()->db = ['type' => 'sqlite'] + FreshRSS_Context::systemConf()->db;
		$username = Minz_User::INTERNAL_USER;
		Minz_User::change($username);
		self::assertTrue(FreshRSS_Factory::createUserDao($username)->createUser());
		self::seedSubscription($username, 2, 3);
		$tagDAO = FreshRSS_Factory::createTagDao($username);
		$label = new FreshRSS_Tag(self::LABEL);
		$label->_filtersAction('label', ['f:3 intitle:"apple & pear"', 'c:2 -f:3 intitle:lemon', 'f:99 blueberry']);
		$label->_filtersAction('read', ['f:3 intitle:"apple & pear"']);
		self::assertIsInt($tagDAO->addTagObject($label));
		self::assertIsInt($tagDAO->addTag(['name' => 'No rules']));
		self::assertIsInt($tagDAO->addTag(['name' => 'Existing']));

		[, $path] = (new FreshRSS_Export_Service($username))->generateOpml();
		try {
			$opml = file_get_contents($path);
			self::assertIsString($opml);
		} finally {
			unlink($path);
		}

		// Drop the shared connection so the receiving SQLite database starts empty.
		Minz_ModelPdo::clean();
		self::assertTrue(FreshRSS_Factory::createUserDao($username)->createUser());
		self::seedSubscription($username, 5, 7);
		$tagDAO = FreshRSS_Factory::createTagDao($username);
		$existing = new FreshRSS_Tag('Existing');
		$existing->_filtersAction('label', ['my existing rule']);
		self::assertIsInt($tagDAO->addTagObject($existing));

		$importer = new FreshRSS_Import_Service($username);
		$importer->importOpml($opml);
		$importer->importOpml($opml, dry_run: true, trusted_source: true);
		self::assertCount(1, $tagDAO->listTags());

		$importer->importOpml($opml, trusted_source: true);
		self::assertTrue($importer->lastStatus());
		$imported = $tagDAO->searchByName(self::LABEL);
		self::assertNotNull($imported);
		self::assertSame(['f:7 intitle:"apple & pear"', 'c:5 intitle:lemon -f:7', 'f: blueberry'],
			array_map(static fn(FreshRSS_BooleanSearch $rule): string => $rule->toString(), $imported->filtersAction('label')));
		$readFilters = $imported->filterActionsFor('read');
		self::assertCount(1, $readFilters);
		self::assertSame('f:7 intitle:"apple & pear"', $readFilters[0]->booleanSearch()->toString());
		self::assertSame(['label', 'read'], $readFilters[0]->actions());
		self::assertNotNull($tagDAO->searchByName('No rules'));
		self::assertSame('my existing rule', (string)($tagDAO->searchByName('Existing')?->filtersAction('label')[0] ?? ''));

		$importer->importOpml($opml, trusted_source: true);
		self::assertTrue($importer->lastStatus());
		self::assertCount(3, $tagDAO->listTags());
	}
}
