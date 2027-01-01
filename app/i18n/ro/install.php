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
		'finish' => 'Finalizează instalarea',
		'fix_errors_before' => 'Te rugăm să remediezi toate erorile înainte de a trece la pasul următor.',
		'keep_install' => 'Păstrează configurația anterioară',
		'next_step' => 'Treci la pasul următor',
		'reinstall' => 'Reinstalează FreshRSS',
	),
	'bdd' => array(
		'_' => 'Bază de date',
		'conf' => array(
			'_' => 'Configurare bază de date',
			'ko' => 'Verifică configurația bazei de date.',
			'ok' => 'Configurația bazei de date a fost salvată.',
		),
		'host' => 'Gazdă',
		'password' => 'Parola bazei de date',
		'prefix' => 'Prefix tabele',
		'type' => 'Tipul bazei de date',
		'username' => 'Utilizatorul bazei de date',
	),
	'check' => array(
		'_' => 'Verificări',
		'already_installed' => 'Am detectat că FreshRSS este deja instalat!',
		'cache' => array(
			'nok' => 'Verifică permisiunile directorului <em>%1$s</em> pentru utilizatorul <em>%2$s</em>. Serverul HTTP trebuie să aibă permisiuni de scriere.',
			'ok' => 'Permisiunile pentru directorul cache sunt corecte.',
		),
		'ctype' => array(
			'nok' => 'Nu s-a putut găsi biblioteca necesară pentru verificarea tipului de caractere (php-ctype).',
			'ok' => 'Ai biblioteca necesară pentru verificarea tipului de caractere (ctype).',
		),
		'curl' => array(
			'nok' => 'Nu s-a putut găsi biblioteca cURL necesară (pachetul php-curl).',
			'ok' => 'Ai biblioteca cURL necesară.',
		),
		'data' => array(
			'nok' => 'Verifică permisiunile directorului <em>%1$s</em> pentru utilizatorul <em>%2$s</em>. Serverul HTTP trebuie să aibă permisiuni de scriere.',
			'ok' => 'Permisiunile pentru directorul data sunt corecte.',
		),
		'database-connection' => array(
			'nok' => 'Eroare de conectare la baza de date.',
			'ok' => 'Conexiunea la baza de date este funcțională.',
		),
		'database-table' => array(
			'nok' => 'Tabelul bazei de date „%s” este incomplet.',
			'ok' => 'Tabelul bazei de date „%s” este în regulă.',
		),
		'database-tables' => array(
			'nok' => 'Lipsesc unele tabele ale bazei de date.',
			'ok' => 'Toate tabelele bazei de date există.',
		),
		'database-title' => 'Bază de date',
		'docroot' => array(
			'nok' => 'Rădăcina documentelor serverului tău web nu pare să indice spre folderul <code>./p/</code>. Alte foldere, precum <code>./data/</code>, ar putea fi accesibile public.',
			'ok' => 'Rădăcina documentelor serverului tău web indică corect spre folderul <code>./p/</code>.',
		),
		'dom' => array(
			'nok' => 'Nu s-a putut găsi biblioteca necesară pentru parcurgerea DOM.',
			'ok' => 'Ai biblioteca necesară pentru parcurgerea DOM.',
		),
		'favicons' => array(
			'nok' => 'Verifică permisiunile directorului <em>%1$s</em> pentru utilizatorul <em>%2$s</em>. Serverul HTTP trebuie să aibă permisiuni de scriere.',
			'ok' => 'Permisiunile pentru directorul favicons sunt corecte.',
		),
		'fileinfo' => array(
			'nok' => 'Nu s-a putut găsi biblioteca PHP recomandată fileinfo (pachetul fileinfo).',
			'ok' => 'Ai biblioteca PHP recomandată fileinfo (pachetul fileinfo).',
		),
		'files' => 'Instalare fișiere',
		'gmp' => array(
			'nok' => 'Nu s-a putut găsi extensia GMP necesară pentru PHP pe 32 de biți (pachetul php-gmp).',
			'ok' => 'Ai extensia GMP necesară pentru PHP pe 32 de biți.',
		),
		'intl-data' => array(
			'nok' => 'The recommended PHP library php-intl is present, but with a reduced locale dataset. Consider installing the package <code>icu-data-full</code> to support more languages.',	// TODO
			'ok' => 'You have the recommended PHP library php-intl with a complete locale dataset.',	// TODO
		),
		'intl' => array(
			'nok' => 'Nu s-a putut găsi biblioteca recomandată php-intl pentru internaționalizare.',
			'ok' => 'Ai biblioteca recomandată php-intl pentru internaționalizare.',
		),
		'json' => array(
			'nok' => 'Nu s-a putut găsi biblioteca necesară pentru parsarea JSON.',
			'ok' => 'Ai biblioteca necesară pentru parsarea JSON.',
		),
		'mbstring' => array(
			'nok' => 'Nu s-a putut găsi biblioteca recomandată mbstring pentru Unicode.',
			'ok' => 'Ai biblioteca recomandată mbstring pentru Unicode.',
		),
		'pcre' => array(
			'nok' => 'Nu s-a putut găsi biblioteca necesară pentru expresii regulate (php-pcre).',
			'ok' => 'Ai biblioteca necesară pentru expresii regulate (PCRE).',
		),
		'pdo-mysql' => array(
			'nok' => 'Nu s-a putut găsi driverul PDO necesar pentru MySQL/MariaDB.',
		),
		'pdo-pgsql' => array(
			'nok' => 'Nu s-a putut găsi driverul PDO necesar pentru PostgreSQL.',
		),
		'pdo-sqlite' => array(
			'nok' => 'Nu s-a putut găsi driverul PDO pentru SQLite.',
			'ok' => 'Ai driverul PDO pentru SQLite.',
		),
		'pdo' => array(
			'nok' => 'Nu s-a putut găsi PDO sau unul dintre driverele suportate (pdo_sqlite, pdo_pgsql, pdo_mysql).',
			'ok' => 'Ai PDO și cel puțin unul dintre driverele suportate (pdo_sqlite, pdo_pgsql, pdo_mysql).',
		),
		'php' => array(
			'_' => 'Instalare PHP',
			'nok' => 'Versiunea ta de PHP este %s, dar FreshRSS necesită cel puțin versiunea %s.',
			'ok' => 'Versiunea ta de PHP (%s) este compatibilă cu FreshRSS.',
		),
		'reload' => 'Verifică din nou',
		'tmp' => array(
			'nok' => 'Verifică permisiunile directorului <em>%1$s</em> pentru utilizatorul <em>%2$s</em>. Serverul HTTP trebuie să aibă permisiuni de scriere.',
			'ok' => 'Permisiunile pentru directorul temporar sunt corecte.',
		),
		'tokens' => array(
			'nok' => 'Verifică permisiunile directorului <em>./data/tokens</em>. Serverul HTTP trebuie să aibă permisiune de scriere',
			'ok' => 'Permisiunile pentru directorul tokens sunt corecte.',
		),
		'unknown_process_username' => 'necunoscut',
		'users' => array(
			'nok' => 'Verifică permisiunile directorului <em>%1$s</em> pentru utilizatorul <em>%2$s</em>. Serverul HTTP trebuie să aibă permisiuni de scriere.',
			'ok' => 'Permisiunile pentru directorul users sunt corecte.',
		),
		'xml' => array(
			'nok' => 'Nu s-a putut găsi biblioteca necesară pentru parsarea XML.',
			'ok' => 'Ai biblioteca necesară pentru parsarea XML.',
		),
		'zip' => array(
			'nok' => 'Nu s-a putut găsi extensia recomandată pentru ZIP (pachetul php-zip).',
			'ok' => 'Ai extensia recomandată pentru ZIP (pachetul php-zip).',
		),
	),
	'conf' => array(
		'_' => 'Configurație generală',
		'ok' => 'Configurația generală a fost salvată.',
	),
	'congratulations' => 'Felicitări!',
	'default_user' => array(
		'_' => 'Numele de utilizator al utilizatorului implicit',
		'max_char' => '1-39 caractere: litere, cifre și <code>. _ @ -</code>',
	),
	'fix_errors_before' => 'Te rugăm să remediezi erorile înainte de a trece la pasul următor.',
	'javascript_is_better' => 'FreshRSS este mai plăcut cu JavaScript activat',
	'js' => array(
		'confirm_reinstall' => 'Vei pierde configurația anterioară prin reinstalarea FreshRSS. Ești sigur că vrei să continui?',
	),
	'language' => array(
		'_' => 'Limbă',
		'choose' => 'Alege o limbă pentru FreshRSS',
		'defined' => 'Limba a fost setată.',
	),
	'missing_applied_migrations' => 'Ceva nu a mers bine; ar trebui să creezi manual un fișier gol <em>%s</em>.',
	'ok' => 'Procesul de instalare s-a încheiat cu succes.',
	'session' => array(
		'nok' => 'Serverul web pare configurat incorect pentru cookie-urile necesare sesiunilor PHP!',
	),
	'step' => 'pasul %d',
	'steps' => 'Pași',
	'this_is_the_end' => 'Acesta este sfârșitul',
	'title' => 'Instalare · FreshRSS',
);
