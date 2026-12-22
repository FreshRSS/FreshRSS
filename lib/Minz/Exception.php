<?php
declare(strict_types=1);

class Minz_Exception extends Exception {
	public const ERROR = 0;
	public const WARNING = 10;
	public const NOTICE = 20;

	public function __construct(string $message = '', int $code = self::ERROR, ?Throwable $previous = null) {
		if ($code !== self::ERROR
			&& $code !== self::WARNING
			&& $code !== self::NOTICE) {
			$code = self::ERROR;
		}

		parent::__construct($message, $code, $previous);
	}
}
