<?php
declare(strict_types=1);

class FreshRSS_CategoryDAOSQLite extends FreshRSS_CategoryDAO {

	#[\Override]
	public function sqlResetSequence(): bool {
		return true;	// Nothing to do for SQLite
	}

	/** @param array{0:string,1:int,2:string} $errorInfo */
	#[\Override]
	public function autoUpdateDb(array $errorInfo): bool {
		if (isset($errorInfo[0])) {
			$errorLines = explode("\n", $errorInfo[2], 2);	// The relevant column name is on the first line, other lines are noise
			if (str_contains($errorLines[0], 'f.') || str_contains($errorLines[0], 'cache_priority')) {	// Coming from a feed sub-query
				$feedDao = FreshRSS_Factory::createFeedDao();
				if ($feedDao->autoUpdateDb($errorInfo)) {
					return true;
				}
			}
		}
		$columns = $this->fetchColumn("PRAGMA table_info('category')", 1);
		if ($columns !== null) {
			foreach (['kind', 'lastUpdate', 'error', 'attributes', 'priority'] as $column) {
				if (!in_array($column, $columns, true)) {
					return $this->addColumn($column);
				}
			}
		}
		return false;
	}
}
