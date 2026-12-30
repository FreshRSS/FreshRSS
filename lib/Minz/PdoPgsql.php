<?php
declare(strict_types=1);

/**
 * MINZ - Copyright 2011 Marien Fressinaud
 * Licensed under AGPL3 <https://www.gnu.org/licenses/>
 */

// TODO: Extend Pdo\Pgsql when moving to PHP 8.4+
class Minz_PdoPgsql extends PDO implements Minz_PdoInterface {
	use Minz_PdoTrait;

	/**
	 * @param array<int,int|string|bool>|null $options
	 * @throws PDOException
	 */
	public function __construct(string $dsn, ?string $username = null, #[\SensitiveParameter] ?string $passwd = null, ?array $options = null) {
		parent::__construct($dsn, $username, $passwd, $options);
		$this->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
		$this->exec("SET NAMES 'UTF8'; SET TIME ZONE 'UTC';");
	}

	#[\Override]
	public function dbType(): string {
		return 'pgsql';
	}

	#[\Override]
	protected function preSqlReplace(string $statement): string {
		return str_replace(['`', ' LIKE '], ['"', ' ILIKE '], $statement);
	}
}
