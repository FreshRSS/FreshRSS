<?php
declare(strict_types=1);

/**
 * Implementation of {@see Minz_PdoSqlite} as a real subclass of the native PHP 8.4+ `Pdo\Sqlite`,
 * to e.g. be able to call the instance method `Pdo\Sqlite::createFunction()`.
 */
/* phpcs:disable Generic.Classes.DuplicateClassName.Found -- Two versions for PHP < 8.4 and PHP 8.4+ */
class Minz_PdoSqlite extends \Pdo\Sqlite implements Minz_PdoInterface {
	use Minz_PdoTrait;

	/**
	 * @param array<int,int|string|bool>|null $options
	 * @throws PDOException
	 */
	public function __construct(string $dsn, ?string $username = null, #[\SensitiveParameter] ?string $passwd = null, ?array $options = null) {
		parent::__construct($dsn, $username, $passwd, $options);
		$this->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
		$this->exec('PRAGMA foreign_keys = ON;');
	}

	#[\Override]
	public function dbType(): string {
		return 'sqlite';
	}

	#[\Override]
	protected function preSqlReplace(string $statement): string {
		// Same escape character as the default one of MySQL and PostgreSQL
		return str_replace(' LIKE ?', " LIKE ? ESCAPE '\\'", $statement);
	}

	/**
	 * @throws PDOException if the attribute `PDO::ATTR_ERRMODE` is set to `PDO::ERRMODE_EXCEPTION`
	 */
	#[\Override]
	public function lastInsertId(?string $name = null): string|false {
		return parent::lastInsertId();	//We discard the name, only used by PostgreSQL
	}
}
