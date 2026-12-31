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
		'finish' => 'Tee asennus loppuun',
		'fix_errors_before' => 'Korjaa kaikki virheet, ennen kuin siirryt seuraavaan vaiheeseen.',
		'keep_install' => 'Säilytä edelliset määritykset',
		'next_step' => 'Siirry seuraavaan vaiheeseen',
		'reinstall' => 'Asenna FreshRSS uudelleen',
	),
	'bdd' => array(
		'_' => 'Tietokanta',
		'conf' => array(
			'_' => 'Tietokannan määritys',
			'ko' => 'Tarkista tietokannan määritys.',
			'ok' => 'Tietokannan määritys on tallennettu.',
		),
		'host' => 'Palvelin',
		'password' => 'Tietokannan salasana',
		'prefix' => 'Taulun etuliite',
		'type' => 'Tietokannan laji',
		'username' => 'Tietokantakäyttäjän tunnus',
	),
	'check' => array(
		'_' => 'Tarkistukset',
		'already_installed' => 'FreshRSS on jo asennettu!',
		'cache' => array(
			'nok' => 'Tarkista käyttäjän <em>%2$s</em> oikeudet hakemistoon <em>%1$s</em>. HTTP-palvelimella on oltava kirjoitusoikeus.',
			'ok' => 'Cache-hakemiston oikeudet ovat oikein.',
		),
		'ctype' => array(
			'nok' => 'Merkkilajien tarkastukseen tarvittavaa kirjastoa (php-ctype) ei löydy.',
			'ok' => 'Merkkilajien tarkastukseen tarvittava kirjasto (ctype) löytyy.',
		),
		'curl' => array(
			'nok' => 'cURL-kirjastoa (php-curl-paketti) ei löydy.',
			'ok' => 'cURL-kirjasto löytyy.',
		),
		'data' => array(
			'nok' => 'Tarkista käyttäjän <em>%2$s</em> oikeudet hakemistoon <em>%1$s</em>. HTTP-palvelimella on oltava kirjoitusoikeus.',
			'ok' => 'Data-hakemiston oikeudet ovat oikein.',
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
			'nok' => 'DOM-rakenteen selaamiseen tarvittavaa kirjastoa ei löydy.',
			'ok' => 'DOM-rakenteen selaamiseen tarvittava kirjasto löytyy.',
		),
		'favicons' => array(
			'nok' => 'Tarkista käyttäjän <em>%2$s</em> oikeudet hakemistoon <em>%1$s</em>. HTTP-palvelimella on oltava kirjoitusoikeus.',
			'ok' => 'Favicons-hakemiston oikeudet ovat oikein.',
		),
		'fileinfo' => array(
			'nok' => 'PHP fileinfo -kirjastoa (fileinfo-paketti) ei löydy.',
			'ok' => 'Fileinfo-kirjasto löytyy.',
		),
		'files' => 'Tiedostojen asennus',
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
			'nok' => 'JSON-sisällön jäsentämiseen suositeltua kirjastoa ei löydy.',
			'ok' => 'JSON-sisällön jäsentämiseen suositeltu kirjasto löytyy.',
		),
		'mbstring' => array(
			'nok' => 'Unicodea varten suositeltua mbstring-kirjastoa ei löydy.',
			'ok' => 'Unicodea varten suositeltu mbstring-kirjasto löytyy.',
		),
		'pcre' => array(
			'nok' => 'Säännöllisiä lausekkeita varten tarvittavaa kirjastoa (php-pcre) ei löydy.',
			'ok' => 'Säännöllisiä lausekkeita varten tarvittava kirjasto (PCRE) löytyy.',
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
			'nok' => 'PDO:ta tai jotain tuettua ohjainta (pdo_sqlite, pdo_pgsql, pdo_mysql) ei löydy.',
			'ok' => 'PDO ja ainakin yksi tuetuista ohjaimista (pdo_sqlite, pdo_pgsql, pdo_mysql) löytyy.',
		),
		'php' => array(
			'_' => 'PHP-asennus',
			'nok' => 'Asennettu PHP-versio on %s, mutta FreshRSS edellyttää vähintään versiota %s.',
			'ok' => 'Asennettu PHP-versio (%s) on yhteensopiva FreshRSS-sovelluksen kanssa.',
		),
		'reload' => 'Tarkista uudelleen',
		'tmp' => array(
			'nok' => 'Tarkista käyttäjän <em>%2$s</em> oikeudet hakemistoon <em>%1$s</em>. HTTP-palvelimella on oltava kirjoitusoikeus.',
			'ok' => 'Temp-hakemiston oikeudet ovat oikein.',
		),
		'tokens' => array(
			'nok' => 'Tarkista hakemiston <em>./data/tokens</em> oikeudet. HTTP-palvelimella on oltava kirjoitusoikeus.',
			'ok' => 'Tokens-hakemiston oikeudet ovat oikein.',
		),
		'unknown_process_username' => 'tuntematon',
		'users' => array(
			'nok' => 'Tarkista käyttäjän <em>%2$s</em> oikeudet hakemistoon <em>%1$s</em>. HTTP-palvelimella on oltava kirjoitusoikeus.',
			'ok' => 'Users-hakemiston oikeudet ovat oikein.',
		),
		'xml' => array(
			'nok' => 'XML-sisällön jäsentämiseen tarvittavaa kirjastoa ei löydy.',
			'ok' => 'XML-sisällön jäsentämiseen tarvittava kirjasto löytyy.',
		),
		'zip' => array(
			'nok' => 'ZIP-laajennusta ei löydy (php-zip-paketti).',
			'ok' => 'ZIP-laajennus on asennettu.',
		),
	),
	'conf' => array(
		'_' => 'Yleinen määritykset',
		'ok' => 'Yleiset määritykset on tallennettu.',
	),
	'congratulations' => 'Onneksi olkoon!',
	'default_user' => array(
		'_' => 'Oletuskäyttäjän käyttäjätunnus',
		'max_char' => '1-39 characters: letters, digits, and <code>. _ @ -</code>',	// TODO
	),
	'fix_errors_before' => 'Korjaa virheet, ennen kuin siirryt seuraavaan vaiheeseen.',
	'javascript_is_better' => 'FreshRSS-sovellusta on miellyttävämpi käyttää, kun JavaScript on käytössä',
	'js' => array(
		'confirm_reinstall' => 'Jos asennat FreshRSS-sovelluksen uudelleen, menetät kaikki aiemmin tekemäsi määritykset. Haluatko varmasti jatkaa?',
	),
	'language' => array(
		'_' => 'Kieli',
		'choose' => 'Valitse FreshRSS-sovelluksen kieli',
		'defined' => 'Kieli on määritetty.',
	),
	'missing_applied_migrations' => 'Jotain meni pieleen. Luo tyhjä tiedosto <em>%s</em> itse.',
	'ok' => 'Asennus onnistui.',
	'session' => array(
		'nok' => 'Web-palvelinta ei ole määritetty oikein PHP-istuntojen tarvitsemia evästeitä varten.',
	),
	'step' => 'vaihe %d',
	'steps' => 'Vaiheet',
	'this_is_the_end' => 'Asennus päättyy tähän',
	'title' => 'Asennus · FreshRSS',
);
