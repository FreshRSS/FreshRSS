<?php
declare(strict_types=1);

class FreshRSS_RegexLimit_Exception extends Minz_Exception {
	public function __construct(string $message) {
		parent::__construct($message, Minz_Exception::WARNING);
	}

	/**
	 * Answers HTTP 500 with the same message for the user in all views, also once the output has started (where the session cannot carry a message anymore).
	 * The details (pattern, error of the database) are only in the log, as they may come from a search the user does not see (e.g. of a shared user query).
	 * @param bool $redirect see `Minz_Error::error()`
	 */
	public static function answerError(bool $redirect = true): void {
		Minz_Request::forward(['c' => 'error', 'params' => ['code' => 500, 'reason' => 'regex_limit']], $redirect, httpCode: 500);
	}
}
