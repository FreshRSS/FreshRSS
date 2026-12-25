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
		'actualize' => 'Actualizează fluxurile',
		'add' => 'Adaugă',
		'back_to_rss_feeds' => '← Înapoi la fluxurile tale RSS',
		'cancel' => 'Anulează',
		'close' => 'Închide',
		'create' => 'Creează',
		'delete_all_feeds' => 'Șterge toate fluxurile',
		'delete_errored_feeds' => 'Șterge fluxurile cu erori',
		'delete_muted_feeds' => 'Șterge fluxurile suspendate',
		'demote' => 'Retrogradează',
		'disable' => 'Dezactivează',
		'download' => 'Descarcă',
		'empty' => 'Golește',
		'enable' => 'Activează',
		'export' => 'Exportă',
		'filter' => 'Filtrează',
		'import' => 'Importă',
		'load_default_shortcuts' => 'Încarcă comenzile rapide implicite',
		'manage' => 'Gestionează',
		'mark_read' => 'Marchează ca citit',
		'menu' => array(
			'open' => 'Deschide meniul',
		),
		'mute_all_feeds' => 'Mute all feeds',	// TODO
		'nav_buttons' => array(
			'next' => 'Articolul următor',
			'prev' => 'Articolul anterior',
			'up' => 'Mergi sus',
		),
		'open_url' => 'Deschide URL',
		'promote' => 'Promovează',
		'purge' => 'Curăță',
		'read_in_freshrss' => 'Citește în FreshRSS',
		'refresh_opml' => 'Reîmprospătează OPML',
		'remove' => 'Elimină',
		'rename' => 'Redenumește',
		'see_website' => 'Vezi site-ul',
		'submit' => 'Trimite',
		'truncate' => 'Șterge toate articolele',
		'unmute_all_feeds' => 'Unmute all feeds',	// TODO
		'update' => 'Actualizează',
	),
	'auth' => array(
		'accept_tos' => 'Accept <a href="%s">Termenii și condițiile</a>.',
		'email' => 'Adresă de e-mail',
		'keep_logged_in' => 'Ține-mă autentificat <small>(%s zile)</small>',
		'login' => 'Autentificare',
		'logout' => 'Deconectare',
		'password' => array(
			'_' => 'Parolă',
			'format' => '<small>Cel puțin 7 caractere</small>',
		),
		'reauth' => array(
			'confirm_discard' => 'Discard the entered password?',	// TODO
			'exit' => 'Exit reauthentication',	// TODO
			'for' => 'Required for: %s',	// TODO
			'for_item' => 'Required for: %1$s (“%2$s”)',	// TODO
			'header' => 'Este necesară reautentificarea',
			'tip' => 'Nu ți se va mai cere să te autentifici timp de <u>%d minute</u>',
			'title' => 'Reautentificare',
		),
		'registration' => array(
			'_' => 'Cont nou',
			'ask' => 'Creezi un cont?',
			'title' => 'Creare cont',
		),
		'username' => array(
			'_' => 'Nume de utilizator',
			'format' => '<small>1-39 caractere: litere, cifre și <code>. _ @ -</code></small>',
		),
	),
	'date' => array(
		'Apr' => '\\a\\p\\r\\i\\l\\i\\e',
		'Aug' => '\\a\\u\\g\\u\\s\\t',
		'Dec' => '\\d\\e\\c\\e\\m\\b\\r\\i\\e',
		'Feb' => '\\f\\e\\b\\r\\u\\a\\r\\i\\e',
		'Jan' => '\\i\\a\\n\\u\\a\\r\\i\\e',
		'Jul' => '\\i\\u\\l\\i\\e',
		'Jun' => '\\i\\u\\n\\i\\e',
		'Mar' => '\\m\\a\\r\\t\\i\\e',
		'May' => '\\m\\a\\i',
		'Nov' => '\\n\\o\\i\\e\\m\\b\\r\\i\\e',
		'Oct' => '\\o\\c\\t\\o\\m\\b\\r\\i\\e',
		'Sep' => '\\s\\e\\p\\t\\e\\m\\b\\r\\i\\e',
		'apr' => 'Apr.',	// IGNORE
		'april' => 'Aprilie',
		'aug' => 'Aug.',	// IGNORE
		'august' => 'August',	// IGNORE
		'before_yesterday' => 'Înainte de ieri',
		'dec' => 'Dec.',	// IGNORE
		'december' => 'Decembrie',
		'feb' => 'Feb.',	// IGNORE
		'february' => 'Februarie',
		'format_date' => 'j %s Y',	// IGNORE
		'format_date_hour' => 'j %s Y \\l\\a H\\:i',
		'fri' => 'Vin',
		'jan' => 'Ian.',
		'january' => 'Ianuarie',
		'jul' => 'Iul.',
		'july' => 'Iulie',
		'jun' => 'Iun.',
		'june' => 'Iunie',
		'last_2_year' => 'Ultimii doi ani',
		'last_3_month' => 'Ultimele trei luni',
		'last_3_year' => 'Ultimii trei ani',
		'last_5_year' => 'Ultimii cinci ani',
		'last_6_month' => 'Ultimele șase luni',
		'last_month' => 'Luna trecută',
		'last_week' => 'Săptămâna trecută',
		'last_year' => 'Anul trecut',
		'mar' => 'Mar.',	// IGNORE
		'march' => 'Martie',
		'may' => 'Mai',
		'may_' => 'Mai',
		'mon' => 'Lun',
		'month' => 'luni',
		'nov' => 'Noi.',
		'november' => 'Noiembrie',
		'oct' => 'Oct.',	// IGNORE
		'october' => 'Octombrie',
		'sat' => 'Sâm',
		'sep' => 'Sept.',	// IGNORE
		'september' => 'Septembrie',
		'sun' => 'Dum',
		'thu' => 'Joi',
		'today' => 'Astăzi',
		'tue' => 'Mar',
		'wed' => 'Mie',
		'yesterday' => 'Ieri',
	),
	'dir' => 'ltr',	// IGNORE
	'freshrss' => array(
		'_' => 'FreshRSS',	// IGNORE
		'about' => 'Despre FreshRSS',
	),
	'interval' => array(
		'day' => array(
			0 => 'acum %d zi',
			1 => 'acum %d zile',
			2 => 'acum %d de zile',
		),
		'hour' => array(
			0 => 'acum %d oră',
			1 => 'acum %d ore',
			2 => 'acum %d de ore',
		),
		'justnow' => 'chiar acum',
		'minute' => array(
			0 => 'acum %d minut',
			1 => 'acum %d minute',
			2 => 'acum %d de minute',
		),
		'month' => array(
			0 => 'acum %d lună',
			1 => 'acum %d luni',
			2 => 'acum %d de luni',
		),
		'second' => array(
			0 => 'acum %d secundă',
			1 => 'acum %d secunde',
			2 => 'acum %d de secunde',
		),
		'year' => array(
			0 => 'acum %d an',
			1 => 'acum %d ani',
			2 => 'acum %d de ani',
		),
	),
	'js' => array(
		'category_empty' => 'Categorie goală',
		'confirm_action' => 'Ești sigur că vrei să efectuezi această acțiune? Nu poate fi anulată!',
		'confirm_action_feed_cat' => 'Ești sigur că vrei să efectuezi această acțiune? Vei pierde favoritele și interogările utilizatorului asociate. Nu poate fi anulată!',
		'confirm_exit_slider' => 'Ești sigur că vrei să renunți la setările nesalvate?',
		'feedback' => array(
			'body_new_articles' => array(
				0 => 'Există %d articol nou de citit pe FreshRSS.',
				1 => 'Există %d articole noi de citit pe FreshRSS.',
				2 => 'Există %d de articole noi de citit pe FreshRSS.',
			),
			'body_unread_articles' => array(
				0 => '(necitite: %d)',
				1 => '(necitite: %d)',
				2 => '(necitite: %d)',
			),
			'request_failed' => 'O cerere a eșuat; este posibil să fi fost cauzată de probleme cu conexiunea la internet.',
			'title_new_articles' => 'FreshRSS: articole noi!',
		),
		'labels_empty' => 'Fără etichete',
		'new_article' => 'Sunt disponibile articole noi, dă clic pentru a reîmprospăta pagina.',
		'should_be_activated' => 'JavaScript trebuie să fie activat',
		'unsafe_csp_header' => 'Antetul CSP utilizat este nesigur, iar FreshRSS poate fi vulnerabil la atacuri XSS. <a target="_blank" href="https://freshrss.github.io/FreshRSS/en/admins/10_ServerConfig.html#security">Vezi documentația</a>',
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
		'about' => 'Despre',
		'account' => 'Cont',
		'admin' => 'Administrare',
		'advanced_search' => 'Căutare avansată',
		'archiving' => 'Arhivare',
		'authentication' => 'Autentificare',
		'check_install' => 'Verificare instalare',
		'configuration' => 'Configurare',
		'display' => 'Afișare',
		'extensions' => 'Extensii',
		'logs' => 'Jurnale',
		'privacy' => 'Confidențialitate',
		'queries' => 'Interogări utilizator',
		'reading' => 'Citire',
		'search' => 'Caută cuvinte sau #tag-uri',
		'search_help' => 'Vezi documentația pentru <a href="https://freshrss.github.io/FreshRSS/en/users/10_filter.html#with-the-search-field" target="_blank">parametrii avansați de căutare</a>',
		'sharing' => 'Distribuire',
		'shortcuts' => 'Comenzi rapide',
		'stats' => 'Statistici',
		'system' => 'Configurare sistem',
		'update' => 'Actualizare',
		'user_management' => 'Gestionare utilizatori',
		'user_profile' => 'Profil',
	),
	'period' => array(
		'days' => 'zile',
		'hours' => 'ore',
		'months' => 'luni',
		'weeks' => 'săptămâni',
		'years' => 'ani',
	),
	'readme' => array(
		'contribute' => 'contribuie',
		'language' => 'Limbă',
		'translated' => 'Progres',
	),
	'search' => array(
		'advanced_search_help' => 'Acest formular ajută la construirea interogărilor de căutare, dar interogările manuale sunt și mai puternice.',
		'authors' => 'Autori',
		'categories' => 'Categorii',
		'content' => 'Conținut',
		'date_from' => 'De la',
		'date_modified' => 'Data modificării pe server',
		'date_past' => 'În trecut',
		'date_published' => 'Data publicării',
		'date_range' => 'Interval de date',
		'date_received' => 'Data primirii',
		'date_to' => 'Până la',
		'date_user' => 'Data modificării de către utilizator',
		'feeds' => 'Fluxuri',
		'free_text' => 'Text liber',
		'free_text_help' => 'Caută atât în titlu, cât și în conținut',
		'full_documentation' => 'Vezi <a href="https://freshrss.github.io/FreshRSS/en/users/10_filter.html#with-the-search-field" target="_blank">documentația completă de căutare</a>',
		'labels' => 'Etichetele mele',
		'multiple_help' => 'Selectează una sau mai multe (ține apăsat <kbd>Ctrl</kbd> sau <kbd>Cmd</kbd>)',
		'sources' => 'Surse',
		'tags' => 'Tag-uri articol',
		'text' => 'Căutare text',
		'text_help' => 'Mai multe linii sunt combinate printr-un <i>sau</i> logic. Suportă și <a href="https://freshrss.github.io/FreshRSS/en/users/10_filter.html#regex" target="_blank">expresii regulate</a>.',
		'text_placeholder' => 'Cuvânt cheie',
		'title' => 'Titlu',
		'url' => 'URL',	// IGNORE
		'user_queries' => 'Interogări utilizator',
	),
	'share' => array(
		'Known' => 'Site-uri bazate pe Known',
		'archiveIS' => 'archive.is',	// IGNORE
		'archiveORG' => 'archive.org',	// IGNORE
		'archivePH' => 'archive.ph',	// IGNORE
		'bluesky' => 'Bluesky',	// IGNORE
		'buffer' => 'Buffer',	// IGNORE
		'clipboard' => 'Clipboard',	// IGNORE
		'diaspora' => 'Diaspora*',	// IGNORE
		'email' => 'E-mail',
		'email-webmail-firefox-fix' => 'E-mail (webmail - corecție pentru Firefox)',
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
		'print' => 'Imprimă',
		'raindrop' => 'Raindrop.io',	// IGNORE
		'reddit' => 'Reddit',	// IGNORE
		'shaarli' => 'Shaarli',	// IGNORE
		'telegram' => 'Telegram',	// IGNORE
		'twitter' => 'X (Twitter)',	// IGNORE
		'wallabag' => 'wallabag v1',	// IGNORE
		'wallabagv2' => 'wallabag v2',	// IGNORE
		'web-sharing-api' => 'Distribuire de sistem',
		'whatsapp' => 'Whatsapp',	// IGNORE
		'xing' => 'Xing',	// IGNORE
	),
	'short' => array(
		'attention' => 'Atenție!',
		'blank_to_disable' => 'Lasă gol pentru a dezactiva',
		'by_author' => 'De:',
		'by_default' => 'Implicit',
		'damn' => 'Fir-ar!',
		'default_category' => 'Fără categorie',
		'no' => 'Nu',
		'not_applicable' => 'Indisponibil',
		'ok' => 'OK!',
		'or' => 'sau',
		'yes' => 'Da',
	),
	'stream' => array(
		'load_more' => 'Încarcă mai multe articole',
		'mark_all_read' => 'Marchează totul ca citit',
		'nothing_to_load' => 'Nu mai există articole',
	),
);
