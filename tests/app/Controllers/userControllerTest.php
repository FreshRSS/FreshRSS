<?php
declare(strict_types=1);

final class userControllerTest extends \PHPUnit\Framework\TestCase {

	public function testTokenFromFormKeepsTokenWhenBlank(): void {
		// The master token is never sent to the browser, so a blank field must not disable it
		self::assertNull(FreshRSS_user_Controller::tokenFromForm('', remove: false));
	}

	public function testTokenFromFormReplacesToken(): void {
		self::assertSame('new-token', FreshRSS_user_Controller::tokenFromForm('new-token', remove: false));
	}

	public function testTokenFromFormRemovesToken(): void {
		self::assertSame('', FreshRSS_user_Controller::tokenFromForm('', remove: true));
		self::assertSame('', FreshRSS_user_Controller::tokenFromForm('ignored', remove: true));
	}
}
