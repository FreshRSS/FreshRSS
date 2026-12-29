<?php
declare(strict_types=1);

/**
 * Loader for `{@see Minz_PdoSqlite}`:
 * {@see lib/Minz/PdoSqliteNative.php} for PHP 8.4+
 * {@see lib/Minz/PdoSqliteCompat.php} for PHP < 8.4
 */

if (defined('__PHPSTAN_RUNNING__')) {
	return;
}
if (class_exists(\Pdo\Sqlite::class, false)) {	// PHP 8.4+
	require_once __DIR__ . '/PdoSqliteNative.php';
} else {	// PHP < 8.4
	require_once __DIR__ . '/PdoSqliteCompat.php';
}
