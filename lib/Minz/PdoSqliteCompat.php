<?php
declare(strict_types=1);

/**
 * Fallback implementation of {@see Minz_PdoSqlite} for PHP < 8.4,
 * not extending the native `Pdo\Sqlite` class, which does not exist there.
 *
 * {@see lib/Minz/PdoSqliteNative.php} for PHP 8.4+
 */
/* phpcs:disable Generic.Classes.DuplicateClassName.Found -- Two versions for PHP < 8.4 and PHP 8.4+ */
class Minz_PdoSqlite extends PDO implements Minz_PdoInterface {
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
