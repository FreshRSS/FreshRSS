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
	'auth' => array(
		'allow_anonymous' => 'Tillåt anonym läsning av standardanvändarens artiklar (%s)',
		'allow_anonymous_refresh' => 'Tillåt anonym uppdatering av artiklar',
		'api_enabled' => 'Tillåt <abbr>API</abbr>-åtkomst <small>(krävs för mobilappar och delning av användarsökningar)</small>',
		'form' => 'Webbformulär (traditionellt)',
		'http' => 'HTTP (avancerat: hanteras av webbserver, OIDC, SSO…)',
		'none' => 'Ingen (osäkert)',
		'title' => 'Autentisering',
		'token' => 'Huvudtoken för autentisering',
		'token_help' => 'Ger åtkomst till alla RSS-utdata för användaren samt uppdatering av flöden utan autentisering:',
		'token_not_set' => 'No token set',	// TODO
		'token_remove' => 'Remove the token',	// TODO
		'token_set' => 'Token set: leave blank to keep it',	// TODO
		'type' => 'Autentiseringsmetod',
	),
	'extensions' => array(
		'author' => 'Författare',
		'community' => 'Tillgängliga gemenskapstillägg',
		'description' => 'Beskrivning',
		'disabled' => 'Inaktiverat',
		'empty_list' => 'Inga tillägg är installerade',
		'empty_list_help' => 'Kontrollera loggarna för att ta reda på varför tilläggslistan är tom.',
		'enabled' => 'Aktiverat',
		'is_compatible' => 'Kompatibelt',
		'latest' => 'Installerat',
		'name' => 'Namn',
		'no_configure_view' => 'Det här tillägget kan inte konfigureras.',
		'system' => array(
			'_' => 'Systemtillägg',
			'no_rights' => 'Systemtillägg (du har inte nödvändiga behörigheter)',
		),
		'title' => 'Tillägg',
		'update' => 'Uppdatering tillgänglig',
		'user' => 'Användartillägg',
		'version' => 'Version',	// IGNORE
	),
	'stats' => array(
		'_' => 'Statistik',
		'all_feeds' => 'Alla flöden',
		'average' => 'Average (%.2f)',	// TODO
		'category' => 'Kategori',
		'date_published' => 'Publiceringsdatum',
		'date_received' => 'Mottagningsdatum',
		'entry_count' => 'Antal artiklar',
		'entry_per_category' => 'Artiklar per kategori',
		'entry_per_day' => 'Artiklar per dag (senaste 30 dagarna)',
		'entry_per_day_of_week' => 'Per veckodag (genomsnitt: %.2f artiklar)',
		'entry_per_hour' => 'Per timme (genomsnitt: %.2f artiklar)',
		'entry_per_month' => 'Per månad (genomsnitt: %.2f artiklar)',
		'entry_repartition' => 'Artikelfördelning',
		'feed' => 'Flöde',
		'feed_per_category' => 'Flöden per kategori',
		'idle' => 'Inaktiva flöden',
		'main' => 'Huvudstatistik',
		'main_stream' => 'Huvudflöde',
		'nb_unreads' => 'Antal olästa artiklar',
		'no_idle' => 'Det finns inga inaktiva flöden!',
		'number_entries' => 'Artiklar: %d',
		'overview' => 'Översikt',
		'percent_of_total' => '% av totalt',
		'repartition' => 'Artikelfördelning: %s',
		'status_favorites' => 'Favoriter',
		'status_read' => 'Lästa',
		'status_total' => 'Totalt',
		'status_unread' => 'Olästa',
		'title' => 'Statistik',
		'top_feed' => 'Tio största flödena',
		'unread_dates' => 'Datum med flest olästa artiklar',
	),
	'system' => array(
		'_' => 'Systemkonfiguration',
		'auto-update-url' => 'URL till server för automatisk uppdatering',
		'base-url' => array(
			'_' => 'Bas-URL',
			'recommendation' => 'Automatisk rekommendation: <kbd>%s</kbd>',
		),
		'closed_registration_message' => 'Meddelande när registrering är stängd',
		'cookie-duration' => array(
			'help' => 'i sekunder',
			'number' => 'Tid att förbli inloggad',
		),
		'default_closed_registration_message' => 'Den här servern tar för närvarande inte emot nya registreringar.',
		'force_email_validation' => 'Kräv verifiering av e-postadress',
		'instance-name' => 'Instansnamn',
		'internal-host-allowlist' => array(
			'_' => 'Tillåtna interna värdar',
			'help' => 'En post per rad:<ul><li><code>host:port</code>, till exempel <code>127.0.0.1:8080</code> eller <code>rss-bridge:80</code></li><li>CIDR-notation, till exempel <code>0.0.0.0/0</code> för att tillåta alla IPv4-adresser eller <code>::/0</code> för att tillåta alla IPv6-adresser</li><li><code>*</code> för att tillåta alla värdar (osäkert)</li></ul>',
		),
		'max-categories' => 'Max antal kategorier per användare',
		'max-feeds' => 'Max antal flöden per användare',
		'override-by-env-var' => 'Den här inställningen styrs av miljövariabeln <kbd>%s</kbd>.',
		'registration' => array(
			'number' => 'Max antal konton',
			'select' => array(
				'label' => 'Registreringsformulär',
				'option' => array(
					'noform' => 'Inaktiverat: Inget registreringsformulär',
					'nolimit' => 'Aktiverat: Ingen gräns för antal konton',
					'setaccountsnumber' => 'Ange max antal konton',
				),
			),
			'status' => array(
				'disabled' => 'Formulär inaktiverat',
				'enabled' => 'Formulär aktiverat',
			),
			'title' => 'Registreringsformulär för användare',
		),
		'sensitive-parameter' => 'Känslig parameter. Redigera manuellt i <kbd>./data/config.php</kbd>',
		'tos' => array(
			'disabled' => 'har inte angetts',
			'enabled' => '<a href="./?a=tos">är aktiverade</a>',
			'help' => 'Så <a href="https://freshrss.github.io/FreshRSS/en/admins/12_User_management.html#enable-terms-of-service-tos" target="_blank">aktiverar du användarvillkoren</a>',
		),
		'websub' => array(
			'help' => 'Om <a href="https://freshrss.github.io/FreshRSS/en/users/WebSub.html" target="_blank">WebSub</a>',
		),
	),
	'update' => array(
		'_' => 'Uppdatera FreshRSS',
		'apply' => 'Starta uppdatering',
		'changelog' => 'Ändringslogg',
		'check' => 'Sök efter uppdateringar',
		'copiedFromURL' => 'update.php kopierades från %s till ./data',
		'current_version' => 'Nuvarande installerad version',
		'last' => 'Senaste kontroll',
		'loading' => 'Uppdaterar…',
		'none' => 'Ingen uppdatering tillgänglig',
		'releaseChannel' => array(
			'_' => 'Utgivningskanal',
			'edge' => 'Löpande utgåva (”edge”)',
			'latest' => 'Versionssatt utgåva (”latest”)',
		),
		'title' => 'Uppdatera FreshRSS',
		'viaGit' => 'Uppdatering via git och GitHub.com har startats',
	),
	'user' => array(
		'admin' => 'Administratör',
		'article_count' => 'Artiklar',
		'back_to_manage' => '← Tillbaka till användarlistan',
		'create' => 'Skapa ny användare',
		'database_size' => 'Databasstorlek',
		'email' => 'E-postadress',
		'enabled' => 'Aktiverad',
		'feed_count' => 'Flöden',
		'is_admin' => 'Är administratör',
		'language' => 'Språk',
		'last_user_activity' => 'Senaste användaraktivitet',
		'list' => 'Användarlista',
		'number' => '%d konto har skapats',
		'numbers' => '%d konton har skapats',
		'password_form' => 'Lösenord<br /><small>(för inloggning via webbformulär)</small>',
		'password_format' => 'Minst 7 tecken',
		'title' => 'Hantera användare',
		'username' => 'Användarnamn',
	),
);
