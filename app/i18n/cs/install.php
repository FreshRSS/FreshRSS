<?php

/******************************************************************************
 * Each entry of that file can be associated with a comment to indicate its   *
 * state. When there is no comment, it means the entry is fully translated.   *
 * The recognized comments are (comment matching is case-insensitive):        *
 *   + TODO: the entry has never been translated.                             *
 *   + DIRTY: the entry has been translated but needs to be updated.          *
 *   + IGNORE: the entry does not need to be translated.                      *
 * When a comment is not recognized, it is discarded.                         *
 ******************************************************************************/

return array(
	'action' => array(
		'finish' => 'Dokončit instalaci',
		'fix_errors_before' => 'Opravte prosím všechny chyby před přechodem na další krok.',
		'keep_install' => 'Zachovat předchozí nastavení',
		'next_step' => 'Přejít na další krok',
		'reinstall' => 'Přeinstalovat FreshRSS',
	),
	'bdd' => array(
		'_' => 'Databáze',
		'conf' => array(
			'_' => 'Nastavení databáze',
			'ko' => 'Ověřte nastavení své databáze.',
			'ok' => 'Nastavení databáze bylo uloženo.',
		),
		'host' => 'Hostitel',
		'password' => 'Heslo databáze',
		'prefix' => 'Předpona tabulek',
		'type' => 'Typ databáze',
		'username' => 'Uživatel databáze',
	),
	'check' => array(
		'_' => 'Kontrola',
		'already_installed' => 'Zjistili jsme, že FreshRSS je již nainstalováno!',
		'cache' => array(
			'nok' => 'Zkontrolujte oprávnění adresáře <em>%s</em>. Server HTTP musí mít oprávnění pro zápis.',
			'ok' => 'Oprávnění adresáře cache jsou v pořádku.',
		),
		'ctype' => array(
			'nok' => 'Nelze nalézt požadovanou knihovnu pro kontrolu typu znaků (php-ctype).',
			'ok' => 'Máte požadovanou knihovnu pro kontrolu typu znaků (ctype).',
		),
		'curl' => array(
			'nok' => 'Nelze nalézt knihovnu cURL (balíček php-curl).',
			'ok' => 'Máte knihovnu cURL.',
		),
		'data' => array(
			'nok' => 'Zkontrolujte oprávnění adresáře <em>%1$s</em> pro uživatele <em>%2$s</em>. Server HTTP musí mít oprávnění pro zápis.',
			'ok' => 'Oprávnění adresáře data jsou v pořádku.',
		),
		'database-connection' => array(
			'nok' => 'Database connection error.',	// TODO
			'ok' => 'Database connection is good.',	// TODO
		),
		'database-table' => array(
			'nok' => 'Database table "%s" is incomplete.',	// TODO
			'ok' => 'Database table "%s" is good.',	// TODO
		),
		'database-tables' => array(
			'nok' => 'Some database tables are missing.',	// TODO
			'ok' => 'All database tables exist.',	// TODO
		),
		'database-title' => 'Database',	// TODO
		'docroot' => array(
			'nok' => 'Your web server document root does not seem to point to the <code>./p/</code> folder. Other folders such as <code>./data/</code> may be publicly accessible.',	// TODO
			'ok' => 'Your web server document root correctly points to the <code>./p/</code> folder.',	// TODO
		),
		'dom' => array(
			'nok' => 'Nelze nalézt požadovanou knihovnu pro procházení DOM.',
			'ok' => 'Máte požadovanou knihovnu pro procházení DOM.',
		),
		'favicons' => array(
			'nok' => 'Zkontrolujte oprávnění adresáře <em>%1$s</em> pro uživatele <em>%2$s</em>. Server HTTP musí mít oprávnění pro zápis.',
			'ok' => 'Oprávnění adresáře favicons jsou v pořádku.',
		),
		'fileinfo' => array(
			'nok' => 'Nelze nalézt knihovnu PHP fileinfo (balíček fileinfo).',
			'ok' => 'Máte knihovnu fileinfo.',
		),
		'files' => 'Instalace souborů',
		'gmp' => array(
			'nok' => 'Cannot find the required GMP extension for 32-bit PHP (php-gmp package).',	// TODO
			'ok' => 'You have the GMP extension required for 32-bit PHP.',	// TODO
		),
		'intl-data' => array(
			'nok' => 'The recommended PHP library php-intl is present, but with a reduced locale dataset. Consider installing the package <code>icu-data-full</code> to support more languages.',	// TODO
			'ok' => 'You have the recommended PHP library php-intl with a complete locale dataset.',	// TODO
		),
		'intl' => array(
			'nok' => 'Cannot find the recommended library php-intl for internationalisation.',	// TODO
			'ok' => 'You have the recommended library php-intl for internationalisation.',	// TODO
		),
		'json' => array(
			'nok' => 'Nelze nalézt doporučenou knihovnu pro analýzu JSON.',
			'ok' => 'Máte doporučenou knihovnu pro analýzu JSON.',
		),
		'mbstring' => array(
			'nok' => 'Nelze nalézt doporučenou knihovnu mbstring pro Unicode.',
			'ok' => 'Máte doporučenou knihovnu mbstring pro Unicode.',
		),
		'pcre' => array(
			'nok' => 'Nelze nalézt požadovanou knihovnu pro regulární výrazy (php-pcre).',
			'ok' => 'Máte požadovanou knihovnu pro regulární výrazy (PCRE).',
		),
		'pdo-mysql' => array(
			'nok' => 'Cannot find the required PDO driver for MySQL/MariaDB.',	// TODO
		),
		'pdo-pgsql' => array(
			'nok' => 'Cannot find the required PDO driver for PostgreSQL.',	// TODO
		),
		'pdo-sqlite' => array(
			'nok' => 'Cannot find the PDO driver for SQLite.',	// TODO
			'ok' => 'You have the PDO driver for SQLite.',	// TODO
		),
		'pdo' => array(
			'nok' => 'Nelze nalézt PDO nebo některý z podporovaných ovladačů (pdo_sqlite, pdo_pgsql, pdo_mysql).',
			'ok' => 'Máte PDO a alespoň jeden z podporovaných ovladačů (pdo_sqlite, pdo_pgsql, pdo_mysql).',
		),
		'php' => array(
			'_' => 'Instalace PHP',
			'nok' => 'Vaše verze PHP je %s, ale FreshRSS vyžaduje alespoň verzi %s.',
			'ok' => 'Vaše verze PHP je %s a je kompatibilní s FreshRSS.',
		),
		'reload' => 'Znovu zkontrolujte',
		'tmp' => array(
			'nok' => 'Zkontrolujte oprávnění adresáře <em>%1$s</em> pro uživatele <em>%2$s</em>. Server HTTP musí mít oprávnění pro zápis.',
			'ok' => 'Oprávnění adresáře temp jsou v pořádku.',
		),
		'tokens' => array(
			'nok' => 'Zkontrolujte oprávnění adresáře <em>./data/tokens</em>. Server HTTP musí mít oprávnění pro zápis.',
			'ok' => 'Oprávnění adresáře tokens jsou v pořádku.',
		),
		'unknown_process_username' => 'neznámý',
		'users' => array(
			'nok' => 'Zkontrolujte oprávnění adresáře <em>%1$s</em> pro uživatele <em>%2$s</em>. Server HTTP musí mít oprávnění pro zápis.',
			'ok' => 'Oprávnění adresáře users jsou v pořádku.',
		),
		'xml' => array(
			'nok' => 'Nelze nalézt požadovanou knihovnu pro analýzu XML.',
			'ok' => 'Máte požadovanou knihovnu pro analýzu XML.',
		),
		'zip' => array(
			'nok' => 'Nelze nalézt rozšíření ZIP (balíček php-zip).',
			'ok' => 'Máte rozšíření ZIP.',
		),
	),
	'conf' => array(
		'_' => 'Obecná nastavení',
		'ok' => 'Obecná nastavení byla uložena.',
	),
	'congratulations' => 'Gratulujeme!',
	'default_user' => array(
		'_' => 'Uživatelské jméno výchozího uživatele',
		'max_char' => '1-39 characters: letters, digits, and <code>. _ @ -</code>',	// TODO
	),
	'fix_errors_before' => 'Opravte prosím všechny chyby před přechodem na další krok.',
	'javascript_is_better' => 'Práce s FreshRSS je příjemnější se zapnutým JavaScript',
	'js' => array(
		'confirm_reinstall' => 'Přeinstalací FreshRSS ztratíte předchozí nastavení. Opravdu chcete pokračovat?',
	),
	'language' => array(
		'_' => 'Jazyk',
		'choose' => 'Zvolte jazyk pro FreshRSS',
		'defined' => 'Jazyk byl nastaven.',
	),
	'missing_applied_migrations' => 'Něco se pokazilo; měli byste vytvořit prázdný soubor <em>%s</em> ručně.',
	'ok' => 'Instalace byla úspěšná.',
	'session' => array(
		'nok' => 'Webový server se zdá být nesprávně nastavený pro cookies vyžadované pro relace PHP!',
	),
	'step' => '%d. krok',
	'steps' => 'Kroky',
	'this_is_the_end' => 'Toto je konec',
	'title' => 'Instalace · FreshRSS',
);
