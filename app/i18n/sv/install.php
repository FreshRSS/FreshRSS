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
		'finish' => 'Slutför installationen',
		'fix_errors_before' => 'Åtgärda alla fel innan du går vidare till nästa steg.',
		'keep_install' => 'Behåll tidigare konfiguration',
		'next_step' => 'Gå till nästa steg',
		'reinstall' => 'Installera om FreshRSS',
	),
	'bdd' => array(
		'_' => 'Databas',
		'conf' => array(
			'_' => 'Databaskonfiguration',
			'ko' => 'Kontrollera din databaskonfiguration.',
			'ok' => 'Databaskonfigurationen har sparats.',
		),
		'host' => 'Värd',
		'password' => 'Databaslösenord',
		'prefix' => 'Tabellprefix',
		'type' => 'Databastyp',
		'username' => 'Användarnamn för databas',
	),
	'check' => array(
		'_' => 'Kontroller',
		'already_installed' => 'Vi har upptäckt att FreshRSS redan är installerat!',
		'cache' => array(
			'nok' => 'Kontrollera behörigheterna för katalogen <em>%1$s</em> för användaren <em>%2$s</em>. HTTP-servern måste ha skrivbehörighet.',
			'ok' => 'Behörigheterna för cachekatalogen är korrekta.',
		),
		'ctype' => array(
			'nok' => 'Hittar inte det obligatoriska biblioteket för teckentypskontroll (php-ctype).',
			'ok' => 'Du har det obligatoriska biblioteket för teckentypskontroll (ctype).',
		),
		'curl' => array(
			'nok' => 'Hittar inte det obligatoriska cURL-biblioteket (paketet php-curl).',
			'ok' => 'Du har det obligatoriska cURL-biblioteket.',
		),
		'data' => array(
			'nok' => 'Kontrollera behörigheterna för katalogen <em>%1$s</em> för användaren <em>%2$s</em>. HTTP-servern måste ha skrivbehörighet.',
			'ok' => 'Behörigheterna för datakatalogen är korrekta.',
		),
		'database-connection' => array(
			'nok' => 'Databasanslutningsfel.',
			'ok' => 'Databasanslutningen fungerar.',
		),
		'database-table' => array(
			'nok' => 'Databastabellen ”%s” är ofullständig.',
			'ok' => 'Databastabellen ”%s” är korrekt.',
		),
		'database-tables' => array(
			'nok' => 'Vissa databastabeller saknas.',
			'ok' => 'Alla databastabeller finns.',
		),
		'database-title' => 'Databas',
		'docroot' => array(
			'nok' => 'Webbserverns dokumentrot verkar inte peka på mappen <code>./p/</code>. Andra mappar, såsom <code>./data/</code>, kan vara publikt åtkomliga.',
			'ok' => 'Webbserverns dokumentrot pekar korrekt på mappen <code>./p/</code>.',
		),
		'dom' => array(
			'nok' => 'Hittar inte det obligatoriska biblioteket för att bearbeta DOM.',
			'ok' => 'Du har det obligatoriska biblioteket för att bearbeta DOM.',
		),
		'favicons' => array(
			'nok' => 'Kontrollera behörigheterna för katalogen <em>%1$s</em> för användaren <em>%2$s</em>. HTTP-servern måste ha skrivbehörighet.',
			'ok' => 'Behörigheterna för katalogen favicons är korrekta.',
		),
		'fileinfo' => array(
			'nok' => 'Hittar inte det rekommenderade PHP-biblioteket fileinfo (paketet fileinfo).',
			'ok' => 'Du har det rekommenderade PHP-biblioteket fileinfo (paketet fileinfo).',
		),
		'files' => 'Filinstallation',
		'gmp' => array(
			'nok' => 'Hittar inte det obligatoriska GMP-tillägget för 32-bitars PHP (paketet php-gmp).',
			'ok' => 'Du har det GMP-tillägg som krävs för 32-bitars PHP.',
		),
		'intl-data' => array(
			'nok' => 'The recommended PHP library php-intl is present, but with a reduced locale dataset. Consider installing the package <code>icu-data-full</code> to support more languages.',	// TODO
			'ok' => 'You have the recommended PHP library php-intl with a complete locale dataset.',	// TODO
		),
		'intl' => array(
			'nok' => 'Hittar inte det rekommenderade biblioteket php-intl för internationalisering.',
			'ok' => 'Du har det rekommenderade biblioteket php-intl för internationalisering.',
		),
		'json' => array(
			'nok' => 'Hittar inte det obligatoriska biblioteket för att tolka JSON.',
			'ok' => 'Du har det obligatoriska biblioteket för att tolka JSON.',
		),
		'mbstring' => array(
			'nok' => 'Hittar inte det rekommenderade biblioteket mbstring för Unicode.',
			'ok' => 'Du har det rekommenderade biblioteket mbstring för Unicode.',
		),
		'pcre' => array(
			'nok' => 'Hittar inte det obligatoriska biblioteket för reguljära uttryck (php-pcre).',
			'ok' => 'Du har det obligatoriska biblioteket för reguljära uttryck (PCRE).',
		),
		'pdo-mysql' => array(
			'nok' => 'Hittar inte den obligatoriska PDO-drivrutinen för MySQL/MariaDB.',
		),
		'pdo-pgsql' => array(
			'nok' => 'Hittar inte den obligatoriska PDO-drivrutinen för PostgreSQL.',
		),
		'pdo-sqlite' => array(
			'nok' => 'Hittar inte PDO-drivrutinen för SQLite.',
			'ok' => 'Du har PDO-drivrutinen för SQLite.',
		),
		'pdo' => array(
			'nok' => 'Hittar inte PDO eller någon av de drivrutiner som stöds (pdo_sqlite, pdo_pgsql, pdo_mysql).',
			'ok' => 'Du har PDO och minst en av de drivrutiner som stöds (pdo_sqlite, pdo_pgsql, pdo_mysql).',
		),
		'php' => array(
			'_' => 'PHP-installation',
			'nok' => 'Din PHP-version är %s, men FreshRSS kräver minst version %s.',
			'ok' => 'Din PHP-version (%s) är kompatibel med FreshRSS.',
		),
		'reload' => 'Kontrollera igen',
		'tmp' => array(
			'nok' => 'Kontrollera behörigheterna för katalogen <em>%1$s</em> för användaren <em>%2$s</em>. HTTP-servern måste ha skrivbehörighet.',
			'ok' => 'Behörigheterna för den temporära katalogen är korrekta.',
		),
		'tokens' => array(
			'nok' => 'Kontrollera behörigheterna för katalogen <em>./data/tokens</em>. HTTP-servern måste ha skrivbehörighet.',
			'ok' => 'Behörigheterna för tokenkatalogen är korrekta.',
		),
		'unknown_process_username' => 'okänd',
		'users' => array(
			'nok' => 'Kontrollera behörigheterna för katalogen <em>%1$s</em> för användaren <em>%2$s</em>. HTTP-servern måste ha skrivbehörighet.',
			'ok' => 'Behörigheterna för användarkatalogen är korrekta.',
		),
		'xml' => array(
			'nok' => 'Hittar inte det obligatoriska biblioteket för att tolka XML.',
			'ok' => 'Du har det obligatoriska biblioteket för att tolka XML.',
		),
		'zip' => array(
			'nok' => 'Hittar inte det rekommenderade tillägget för ZIP (paketet php-zip).',
			'ok' => 'Du har det rekommenderade tillägget för ZIP (paketet php-zip).',
		),
	),
	'conf' => array(
		'_' => 'Allmän konfiguration',
		'ok' => 'Den allmänna konfigurationen har sparats.',
	),
	'congratulations' => 'Grattis!',
	'default_user' => array(
		'_' => 'Användarnamn för standardanvändaren',
		'max_char' => '1–39 tecken: bokstäver, siffror och <code>. _ @ -</code>',
	),
	'fix_errors_before' => 'Åtgärda felen innan du går vidare till nästa steg.',
	'javascript_is_better' => 'FreshRSS är trevligare att använda med JavaScript aktiverat',
	'js' => array(
		'confirm_reinstall' => 'Du förlorar din tidigare konfiguration om du installerar om FreshRSS. Vill du fortsätta?',
	),
	'language' => array(
		'_' => 'Språk',
		'choose' => 'Välj språk för FreshRSS',
		'defined' => 'Språket har ställts in.',
	),
	'missing_applied_migrations' => 'Något gick fel; du bör skapa en tom fil <em>%s</em> manuellt.',
	'ok' => 'Installationen lyckades.',
	'session' => array(
		'nok' => 'Webbservern verkar vara felkonfigurerad för de kakor som krävs för PHP-sessioner!',
	),
	'step' => 'steg %d',
	'steps' => 'Steg',
	'this_is_the_end' => 'Nu är det klart',
	'title' => 'Installation · FreshRSS',	// IGNORE
);
