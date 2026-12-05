<?php
declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;

final class ShareTest extends \PHPUnit\Framework\TestCase {
	#[DataProvider('provideNextcloudUrls')]
	public function test_nextcloudBookmarkletUsesTheAppPathOnce(string $configuredUrl, string $expectedUrl): void {
		if (!FreshRSS_Context::hasSystemConf()) {
			FreshRSS_Context::initSystem();
		}
		Minz_Translate::init('en');
		FreshRSS_Share::load(APP_PATH . '/shares.php');
		$share = FreshRSS_Share::get('nextcloud-bookmarks');
		self::assertNotNull($share);
		$share = clone $share;
		$share->update(['url' => $configuredUrl, 'title' => 'News & Notes', 'link' => 'https://example.net/article']);

		self::assertSame($expectedUrl . '?url=https%3A%2F%2Fexample.net%2Farticle&amp;title=News%20%26%20Notes', $share->url());
	}

	/** @return array<string, array{string, string}> */
	public static function provideNextcloudUrls(): array {
		return [
			'instance URL' => ['https://cloud.example', 'https://cloud.example/apps/bookmarks/bookmarklet'],
			'instance URL with a trailing slash' => ['https://cloud.example/', 'https://cloud.example/apps/bookmarks/bookmarklet'],
			'app URL in a subdirectory' => ['https://cloud.example/nextcloud/apps/bookmarks/', 'https://cloud.example/nextcloud/apps/bookmarks/bookmarklet'],
			'app URL through the front controller' => [
				'https://cloud.example/index.php/apps/bookmarks',
				'https://cloud.example/index.php/apps/bookmarks/bookmarklet',
			],
		];
	}
}
