<?php
declare(strict_types=1);

/**
 * MINZ - Copyright 2011 Marien Fressinaud
 * Licensed under AGPL3 <https://www.gnu.org/licenses/>
 */

// TODO: Extend Pdo\Mysql when moving to PHP 8.4+
class Minz_PdoMysql extends PDO implements Minz_PdoInterface {
	use Minz_PdoTrait;

	/**
	 * @param array<int,int|string|bool>|null $options
	 * @throws PDOException
	 */
	public function __construct(string $dsn, ?string $username = null, #[\SensitiveParameter] ?string $passwd = null, ?array $options = null) {
		parent::__construct($dsn, $username, $passwd, $options);
		$this->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
		$this->setBufferedQuery(false);
	}

	/** Whether the results of the next queries are all fetched when they are executed (buffered), or only while they are read */
	public function setBufferedQuery(bool $buffered): void {
		if (class_exists('Pdo\Mysql')) {
			assert(is_int(Pdo\Mysql::ATTR_USE_BUFFERED_QUERY));	// For PHPStan with PHP 8.4+
			$this->setAttribute(Pdo\Mysql::ATTR_USE_BUFFERED_QUERY, $buffered);
		} else {
			$this->setAttribute(PDO::MYSQL_ATTR_USE_BUFFERED_QUERY, $buffered);	// PHP < 8.4
		}
	}

	#[\Override]
	public function dbType(): string {
		return 'mysql';
	}

	#[\Override]
	protected function preSqlReplace(string $statement): string {
		return $statement;
	}

	/**
	 * @throws PDOException if the attribute `PDO::ATTR_ERRMODE` is set to `PDO::ERRMODE_EXCEPTION`
	 */
	#[\Override]
	public function lastInsertId(?string $name = null): string|false {
		return parent::lastInsertId();	//We discard the name, only used by PostgreSQL
	}
}
