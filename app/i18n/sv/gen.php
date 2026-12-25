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
		'actualize' => 'Uppdatera flöden',
		'add' => 'Lägg till',
		'back_to_rss_feeds' => '← Tillbaka till dina RSS-flöden',
		'cancel' => 'Avbryt',
		'close' => 'Stäng',
		'create' => 'Skapa',
		'delete_all_feeds' => 'Ta bort alla flöden',
		'delete_errored_feeds' => 'Ta bort flöden med fel',
		'delete_muted_feeds' => 'Ta bort tystade flöden',
		'demote' => 'Ta bort admin',
		'disable' => 'Inaktivera',
		'download' => 'Ladda ner',
		'empty' => 'Töm',
		'enable' => 'Aktivera',
		'export' => 'Exportera',
		'filter' => 'Filtrera',
		'import' => 'Importera',
		'load_default_shortcuts' => 'Läs in standardkortkommandon',
		'manage' => 'Hantera',
		'mark_read' => 'Markera som läst',
		'menu' => array(
			'open' => 'Öppna meny',
		),
		'mute_all_feeds' => 'Mute all feeds',	// TODO
		'nav_buttons' => array(
			'next' => 'Nästa artikel',
			'prev' => 'Föregående artikel',
			'up' => 'Gå upp',
		),
		'open_url' => 'Öppna URL',
		'promote' => 'Gör till admin',
		'purge' => 'Rensa',
		'read_in_freshrss' => 'Läs i FreshRSS',
		'refresh_opml' => 'Uppdatera OPML',
		'remove' => 'Ta bort',
		'rename' => 'Byt namn',
		'see_website' => 'Visa webbplats',
		'submit' => 'Bekräfta',
		'truncate' => 'Ta bort alla artiklar',
		'unmute_all_feeds' => 'Unmute all feeds',	// TODO
		'update' => 'Uppdatera',
	),
	'auth' => array(
		'accept_tos' => 'Jag godkänner <a href="%s">användarvillkoren</a>.',
		'email' => 'E-postadress',
		'keep_logged_in' => 'Håll mig inloggad <small>(%s dagar)</small>',
		'login' => 'Logga in',
		'logout' => 'Logga ut',
		'password' => array(
			'_' => 'Lösenord',
			'format' => '<small>Minst 7 tecken</small>',
		),
		'reauth' => array(
			'confirm_discard' => 'Discard the entered password?',	// TODO
			'exit' => 'Exit reauthentication',	// TODO
			'for' => 'Required for: %s',	// TODO
			'for_item' => 'Required for: %1$s (“%2$s”)',	// TODO
			'header' => 'Ny autentisering krävs',
			'tip' => 'Du behöver inte logga in igen på <u>%d minuter</u>',
			'title' => 'Ny autentisering',
		),
		'registration' => array(
			'_' => 'Nytt konto',
			'ask' => 'Skapa ett konto?',
			'title' => 'Skapa konto',
		),
		'username' => array(
			'_' => 'Användarnamn',
			'format' => '<small>1–39 tecken: bokstäver, siffror och <code>. _ @ -</code></small>',
		),
	),
	'date' => array(
		'Apr' => '\\a\\p\\r\\i\\l',
		'Aug' => '\\a\\u\\g\\u\\s\\t\\i',
		'Dec' => '\\d\\e\\c\\e\\m\\b\\e\\r',
		'Feb' => '\\f\\e\\b\\r\\u\\a\\r\\i',
		'Jan' => '\\j\\a\\n\\u\\a\\r\\i',
		'Jul' => '\\j\\u\\l\\i',
		'Jun' => '\\j\\u\\n\\i',
		'Mar' => '\\m\\a\\r\\s',
		'May' => '\\m\\a\\j',
		'Nov' => '\\n\\o\\v\\e\\m\\b\\e\\r',
		'Oct' => '\\o\\k\\t\\o\\b\\e\\r',
		'Sep' => '\\s\\e\\p\\t\\e\\m\\b\\e\\r',
		'apr' => 'apr.',
		'april' => 'april',
		'aug' => 'aug.',
		'august' => 'augusti',
		'before_yesterday' => 'I förrgår',
		'dec' => 'dec.',
		'december' => 'december',
		'feb' => 'feb.',
		'february' => 'februari',
		'format_date' => 'j %s Y',	// IGNORE
		'format_date_hour' => 'j %s Y \\k\\l\\. H\\:i',
		'fri' => 'fre',
		'jan' => 'jan.',
		'january' => 'januari',
		'jul' => 'juli',
		'july' => 'juli',
		'jun' => 'juni',
		'june' => 'juni',
		'last_2_year' => 'Senaste två åren',
		'last_3_month' => 'Senaste tre månaderna',
		'last_3_year' => 'Senaste tre åren',
		'last_5_year' => 'Senaste fem åren',
		'last_6_month' => 'Senaste sex månaderna',
		'last_month' => 'Senaste månaden',
		'last_week' => 'Senaste veckan',
		'last_year' => 'Senaste året',
		'mar' => 'mars',
		'march' => 'mars',
		'may' => 'maj',
		'may_' => 'maj',
		'mon' => 'mån',
		'month' => 'månader',
		'nov' => 'nov.',
		'november' => 'november',
		'oct' => 'okt.',
		'october' => 'oktober',
		'sat' => 'lör',
		'sep' => 'sep.',
		'september' => 'september',
		'sun' => 'sön',
		'thu' => 'tor',
		'today' => 'Idag',
		'tue' => 'tis',
		'wed' => 'ons',
		'yesterday' => 'Igår',
	),
	'dir' => 'ltr',	// IGNORE
	'freshrss' => array(
		'_' => 'FreshRSS',	// IGNORE
		'about' => 'Om FreshRSS',
	),
	'interval' => array(
		'day' => array(
			0 => 'för %d dag sedan',
			1 => 'för %d dagar sedan',
		),
		'hour' => array(
			0 => 'för %d timme sedan',
			1 => 'för %d timmar sedan',
		),
		'justnow' => 'just nu',
		'minute' => array(
			0 => 'för %d minut sedan',
			1 => 'för %d minuter sedan',
		),
		'month' => array(
			0 => 'för %d månad sedan',
			1 => 'för %d månader sedan',
		),
		'second' => array(
			0 => 'för %d sekund sedan',
			1 => 'för %d sekunder sedan',
		),
		'year' => array(
			0 => 'för %d år sedan',
			1 => 'för %d år sedan',
		),
	),
	'js' => array(
		'category_empty' => 'Tom kategori',
		'confirm_action' => 'Vill du utföra den här åtgärden? Den kan inte ångras!',
		'confirm_action_feed_cat' => 'Vill du utföra den här åtgärden? Du förlorar tillhörande favoriter och användarsökningar. Åtgärden kan inte ångras!',
		'confirm_exit_slider' => 'Vill du förkasta osparade inställningar?',
		'feedback' => array(
			'body_new_articles' => array(
				0 => 'Det finns %d ny artikel att läsa i FreshRSS.',
				1 => 'Det finns %d nya artiklar att läsa i FreshRSS.',
			),
			'body_unread_articles' => array(
				0 => '(oläst: %d)',
				1 => '(olästa: %d)',
			),
			'request_failed' => 'En förfrågan misslyckades, vilket kan bero på problem med internetanslutningen.',
			'title_new_articles' => 'FreshRSS: nya artiklar!',
		),
		'labels_empty' => 'Inga etiketter',
		'new_article' => 'Det finns nya artiklar tillgängliga. Klicka för att uppdatera sidan.',
		'should_be_activated' => 'JavaScript måste vara aktiverat',
		'unsafe_csp_header' => 'Den CSP-header som används är osäker och FreshRSS kan vara sårbart för XSS-attacker. <a target="_blank" href="https://freshrss.github.io/FreshRSS/en/admins/10_ServerConfig.html#security">Se dokumentationen</a>',
	),
	'lang' => array(
		'ar' => 'العربية',	// IGNORE
		'az' => 'Azərbaycanca',	// IGNORE
		'be' => 'Беларуская',	// IGNORE
		'cs' => 'Čeština',	// IGNORE
		'de' => 'Deutsch',	// IGNORE
		'el' => 'Ελληνικά',	// IGNORE
		'en' => 'English',	// IGNORE
		'en-US' => 'English (United States)',	// IGNORE
		'es' => 'Español',	// IGNORE
		'fa' => 'فارسی',	// IGNORE
		'fi' => 'Suomi',	// IGNORE
		'fr' => 'Français',	// IGNORE
		'he' => 'עברית',	// IGNORE
		'hi' => 'हिन्दी',	// IGNORE
		'hu' => 'Magyar',	// IGNORE
		'id' => 'Bahasa Indonesia',	// IGNORE
		'it' => 'Italiano',	// IGNORE
		'ja' => '日本語',	// IGNORE
		'ko' => '한국어',	// IGNORE
		'lt' => 'Lietuvių',	// IGNORE
		'lv' => 'Latviešu',	// IGNORE
		'nl' => 'Nederlands',	// IGNORE
		'oc' => 'Occitan',	// IGNORE
		'pl' => 'Polski',	// IGNORE
		'pt-BR' => 'Português (Brasil)',	// IGNORE
		'pt-PT' => 'Português (Portugal)',	// IGNORE
		'ro' => 'Română',	// IGNORE
		'ru' => 'Русский',	// IGNORE
		'sk' => 'Slovenčina',	// IGNORE
		'sv' => 'Svenska',	// IGNORE
		'tr' => 'Türkçe',	// IGNORE
		'uk' => 'Українська',	// IGNORE
		'zh-CN' => '简体中文',	// IGNORE
		'zh-TW' => '正體中文',	// IGNORE
	),
	'menu' => array(
		'about' => 'Om',
		'account' => 'Konto',
		'admin' => 'Administration',	// IGNORE
		'advanced_search' => 'Avancerad sökning',
		'archiving' => 'Arkivering',
		'authentication' => 'Autentisering',
		'check_install' => 'Installationskontroll',
		'configuration' => 'Konfiguration',
		'display' => 'Visning',
		'extensions' => 'Tillägg',
		'logs' => 'Loggar',
		'privacy' => 'Integritet',
		'queries' => 'Användarsökningar',
		'reading' => 'Läsning',
		'search' => 'Sök ord eller #taggar',
		'search_help' => 'Se dokumentationen för avancerade <a href="https://freshrss.github.io/FreshRSS/en/users/10_filter.html#with-the-search-field" target="_blank">sökparametrar</a>',
		'sharing' => 'Delning',
		'shortcuts' => 'Kortkommandon',
		'stats' => 'Statistik',
		'system' => 'Systemkonfiguration',
		'update' => 'Uppdatera',
		'user_management' => 'Hantera användare',
		'user_profile' => 'Profil',
	),
	'period' => array(
		'days' => 'dagar',
		'hours' => 'timmar',
		'months' => 'månader',
		'weeks' => 'veckor',
		'years' => 'år',
	),
	'readme' => array(
		'contribute' => 'bidra',
		'language' => 'Språk',
		'translated' => 'Framsteg',
	),
	'search' => array(
		'advanced_search_help' => 'Det här formuläret hjälper dig att bygga sökfrågor, men manuella sökfrågor är ännu kraftfullare.',
		'authors' => 'Författare',
		'categories' => 'Kategorier',
		'content' => 'Innehåll',
		'date_from' => 'Från',
		'date_modified' => 'Ändringsdatum på servern',
		'date_past' => 'Tidigare',
		'date_published' => 'Publiceringsdatum',
		'date_range' => 'Datumintervall',
		'date_received' => 'Mottagningsdatum',
		'date_to' => 'Till',
		'date_user' => 'Ändringsdatum av användaren',
		'feeds' => 'Flöden',
		'free_text' => 'Fritext',
		'free_text_help' => 'Sök i både titel och innehåll',
		'full_documentation' => 'Visa <a href="https://freshrss.github.io/FreshRSS/en/users/10_filter.html#with-the-search-field" target="_blank">fullständig sökdokumentation</a>',
		'labels' => 'Mina etiketter',
		'multiple_help' => 'Välj en eller flera (håll nere <kbd>Ctrl</kbd> eller <kbd>Cmd</kbd>)',
		'sources' => 'Källor',
		'tags' => 'Artikeltaggar',
		'text' => 'Textsökning',
		'text_help' => 'Flera rader kombineras med logiskt <i>eller</i>. Stöder även <a href="https://freshrss.github.io/FreshRSS/en/users/10_filter.html#regex" target="_blank">reguljära uttryck</a>.',
		'text_placeholder' => 'Sökord',
		'title' => 'Titel',
		'url' => 'URL',	// IGNORE
		'user_queries' => 'Användarsökningar',
	),
	'share' => array(
		'Known' => 'Known-baserade webbplatser',
		'archiveIS' => 'archive.is',	// IGNORE
		'archiveORG' => 'archive.org',	// IGNORE
		'archivePH' => 'archive.ph',	// IGNORE
		'bluesky' => 'Bluesky',	// IGNORE
		'buffer' => 'Buffer',	// IGNORE
		'clipboard' => 'Urklipp',
		'diaspora' => 'Diaspora*',	// IGNORE
		'email' => 'E-post',
		'email-webmail-firefox-fix' => 'E-post (webbmejl – korrigering för Firefox)',
		'facebook' => 'Facebook',	// IGNORE
		'gnusocial' => 'GNU social',	// IGNORE
		'jdh' => 'Journal du hacker',	// IGNORE
		'lemmy' => 'Lemmy',	// IGNORE
		'linkace' => 'LinkAce',	// IGNORE
		'linkding' => 'Linkding',	// IGNORE
		'linkedin' => 'LinkedIn',	// IGNORE
		'mastodon' => 'Mastodon',	// IGNORE
		'movim' => 'Movim',	// IGNORE
		'nextcloud-bookmarks' => 'Nextcloud Bookmarks',	// IGNORE
		'omnivore' => 'Omnivore',	// IGNORE
		'piefed' => 'PieFed',	// IGNORE
		'pinboard' => 'Pinboard',	// IGNORE
		'pinterest' => 'Pinterest',	// IGNORE
		'print' => 'Skriv ut',
		'raindrop' => 'Raindrop.io',	// IGNORE
		'reddit' => 'Reddit',	// IGNORE
		'shaarli' => 'Shaarli',	// IGNORE
		'telegram' => 'Telegram',	// IGNORE
		'twitter' => 'Twitter',	// IGNORE
		'wallabag' => 'wallabag v1',	// IGNORE
		'wallabagv2' => 'wallabag v2',	// IGNORE
		'web-sharing-api' => 'Systemdelning',
		'whatsapp' => 'Whatsapp',	// IGNORE
		'xing' => 'Xing',	// IGNORE
	),
	'short' => array(
		'attention' => 'Varning!',
		'blank_to_disable' => 'Lämna tomt för att inaktivera',
		'by_author' => 'Av:',
		'by_default' => 'Standard',
		'damn' => 'Hoppsan!',
		'default_category' => 'Okategoriserade',
		'no' => 'Nej',
		'not_applicable' => 'Ej tillgänglig',
		'ok' => 'OK!',
		'or' => 'eller',
		'yes' => 'Ja',
	),
	'stream' => array(
		'load_more' => 'Läs in fler artiklar',
		'mark_all_read' => 'Markera alla som lästa',
		'nothing_to_load' => 'Det finns inga fler artiklar',
	),
);
