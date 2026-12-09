<?php
declare(strict_types=1);

class FreshRSS_EntryDAOPGSQL extends FreshRSS_EntryDAOSQLite {

	#[\Override]
	public static function hasNativeHex(): bool {
		return true;
	}

	#[\Override]
	public static function sqlHexDecode(string $x): string {
		return 'decode(' . $x . ", 'hex')";
	}

	#[\Override]
	public static function sqlHexEncode(string $x): string {
		return 'encode(' . $x . ", 'hex')";
	}

	#[\Override]
	public static function sqlIgnoreConflict(string $sql): string {
		return rtrim($sql, ' ;') . ' ON CONFLICT DO NOTHING';
	}

	#[\Override]
	protected static function sqlLimitAll(): string {
		// https://www.postgresql.org/docs/current/queries-limit.html
		return 'ALL';
	}

	#[\Override]
	public static function sqlRandom(): string {
		return 'RANDOM()';
	}

	#[\Override]
	protected static function sqlRegex(string $expression, string $regex, array &$values): string {
		$matches = static::regexToSql($regex);
		if (isset($matches['pattern'])) {
			$replacements = [	// Convert some of the PCRE regex syntax to PostgreSQL
				'\\b' => '\\y', // matches only at the beginning or end of a word (was: backspace)
				'\\B' => '\\Y', // matches only at a point that is not the beginning or end of a word (was: backslash)
			];
			$matches['pattern'] = str_replace(array_keys($replacements), array_values($replacements), $matches['pattern']);

			$matchType = $matches['matchType'] ?? '';
			if (str_contains($matchType, 'm')) {
				// newline-sensitive matching
				$matches['pattern'] = '(?m)' . $matches['pattern'];
			}
			$values[] = $matches['pattern'];
			if (str_contains($matchType, 'i')) {
				// case-insensitive matching
				return "{$expression} ~* ?";
			} else {
				// case-sensitive matching
				return "{$expression} ~ ?";
			}
		}
		return '';
	}

	#[\Override]
	protected function registerSqlFunctions(string $sql): void {
		// Nothing to do for PostgreSQL
	}

	/**
	 * The regex engine of PostgreSQL has no limit of its own, so a regex search is bounded in time instead,
	 * which also stops it in PostgreSQL.
	 * @param array<int|string,mixed>|null $values
	 * @throws FreshRSS_RegexLimit_Exception
	 */
	#[\Override]
	protected function executeSearch(PDOStatement $stm, ?array $values = null): bool {
		if (preg_match('/ ~\*? \?/', $stm->queryString) !== 1) {
			return parent::executeSearch($stm, $values);
		}
		$timeout = (int)(FreshRSS_Context::systemConf()->limits['regex_statement_timeout'] ?? 0);
		if ($timeout <= 0) {
			return parent::executeSearch($stm, $values);
		}
		$this->pdo->exec('SET statement_timeout = ' . $timeout);
		try {
			if (parent::executeSearch($stm, $values)) {
				return true;
			}
			if ($stm->errorCode() === FreshRSS_DatabaseDAOPGSQL::QUERY_CANCELED) {
				$info = $stm->errorInfo();
				self::regexLimitHit(is_string($info[2] ?? null) ? $info[2] : '');
			}
			return false;
		} finally {
			// In a failed transaction, this fails, but its rollback restores the previous value as well
			$this->pdo->exec('SET statement_timeout = DEFAULT');
		}
	}

	/** @param array{0:string,1:int,2:string} $errorInfo */
	#[\Override]
	protected function autoUpdateDb(array $errorInfo): bool {
		if (isset($errorInfo[0])) {
			if ($errorInfo[0] === FreshRSS_DatabaseDAO::ER_BAD_FIELD_ERROR || $errorInfo[0] === FreshRSS_DatabaseDAOPGSQL::UNDEFINED_COLUMN) {
				$errorLines = explode("\n", $errorInfo[2], 2);	// The relevant column name is on the first line, other lines are noise
				foreach (['attributes', 'lastUserModified', 'lastModified'] as $column) {
					if (str_contains($errorLines[0], $column)) {
						return $this->addColumn($column);
					}
				}
			}
		}
		return false;
	}

	#[\Override]
	public function commitNewEntries(): bool {
		$sql = <<<'SQL'
			DO $$
			DECLARE
			maxrank bigint := (SELECT MAX(id) FROM `_entrytmp`);
			rank bigint := (SELECT maxrank - COUNT(*) FROM `_entrytmp`);
			BEGIN
				INSERT INTO `_entry`
					(id, guid, title, author, content, link, date, `lastSeen`, hash, is_read, is_favorite, id_feed, tags, attributes)
					(SELECT rank + row_number() OVER(ORDER BY etmp.date, etmp.id) AS id, guid, title, author, content,
						link, date, `lastSeen`, hash, is_read, is_favorite, id_feed, tags, attributes
						FROM `_entrytmp` AS etmp
						ORDER BY etmp.date, etmp.id)
					ON CONFLICT DO NOTHING;
				DELETE FROM `_entrytmp` WHERE id <= maxrank;
			END $$;
			SQL;
		$hadTransaction = $this->pdo->inTransaction();
		if (!$hadTransaction) {
			$this->pdo->beginTransaction();
		}
		$result = $this->pdo->exec($sql) !== false;
		if (!$hadTransaction) {
			$this->pdo->commit();
		}
		return $result;
	}
}
