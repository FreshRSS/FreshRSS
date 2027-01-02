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
	'archiving' => array(
		'_' => 'Arhivare',
		'exception' => 'Excepție de la curățare',
		'help' => 'Mai multe opțiuni sunt disponibile în setările individuale ale fiecărui flux',
		'keep_favourites' => 'Nu șterge niciodată favoritele',
		'keep_labels' => 'Nu șterge niciodată articolele cu etichete',
		'keep_max' => 'Număr maxim de articole de păstrat per flux',
		'keep_min_by_feed' => 'Număr minim de articole de păstrat per flux',
		'keep_period' => 'Vechime maximă a articolelor de păstrat',
		'keep_unreads' => 'Nu șterge niciodată articolele necitite',
		'maintenance' => 'Mentenanță',
		'optimize' => 'Optimizează baza de date',
		'optimize_help' => 'Rulează ocazional pentru a reduce dimensiunea bazei de date',
		'policy' => 'Politică de curățare',
		'policy_warning' => 'Dacă nu este selectată nicio politică de curățare, toate articolele vor fi păstrate.',
		'purge_now' => 'Curăță acum',
		'title' => 'Arhivare',
		'ttl' => 'Nu reîmprospăta automat mai des de',
	),
	'display' => array(
		'_' => 'Afișare',
		'article' => array(
			'authors_date' => array(
				'_' => 'Autori și dată',
				'both' => 'În antet și subsol',
				'footer' => 'În subsol',
				'header' => 'În antet',
				'none' => 'Niciunde',
			),
			'feed_name' => array(
				'above_title' => 'Deasupra titlului/tag-urilor',
				'none' => 'Niciunde',
				'with_authors' => 'Pe rândul cu autori și dată',
			),
			'feed_title' => 'Titlu flux',
			'icons' => array(
				'_' => 'Poziția pictogramelor articolului<br /><small>(Doar în vizualizarea de citire)</small>',
				'above_title' => 'Deasupra titlului',
				'with_authors' => 'Pe rândul cu autori și dată',
			),
			'tags' => array(
				'_' => 'Tag-uri',
				'both' => 'În antet și subsol',
				'footer' => 'În subsol',
				'header' => 'În antet',
				'none' => 'Niciunde',
			),
			'tags_max' => array(
				'_' => 'Număr maxim de tag-uri afișate',
				'help' => '0 înseamnă: afișează toate tag-urile fără a le restrânge',
			),
		),
		'darkMode' => array(
			'_' => 'Mod întunecat automat',
			'auto' => 'Automat',
			'help' => 'Doar pentru teme compatibile',
			'no' => 'Nu',
		),
		'date_format' => array(
			'_' => 'Date format',	// TODO
			'help' => 'An <a href="https://unicode-org.github.io/icu/userguide/format_parse/datetime/#date-field-symbol-table" target="_blank">ICU pattern</a> such as <kbd>yyyy-MM-dd HH:mm</kbd>, or leave blank for the default of the language. Requires the PHP <code>intl</code> extension.',	// TODO
		),
		'display_enclosures' => 'Afișează fișierele atașate',
		'headline' => array(
			'articles_header_footer' => 'Articole: antet/subsol',
		),
		'icon' => array(
			'bottom_line' => 'Linia de jos',
			'display_authors' => 'Autori',
			'entry' => 'Pictograme articol',
			'publication_date' => 'Data publicării',
			'related_tags' => 'Tag-uri articol',
			'sharing' => 'Distribuire',
			'summary' => 'Rezumat',
			'top_line' => 'Linia de sus',
		),
		'language' => 'Limbă',
		'notif_html5' => array(
			'seconds' => 'secunde (0 înseamnă fără expirare)',
			'timeout' => 'Durata notificărilor HTML5',
		),
		'show_nav_buttons' => 'Afișează butoanele de navigare',
		'show_title_unread' => 'Afișează numărul de articole necitite în titlu',
		'show_unread_count' => array(
			'_' => 'Afișează contoarele de necitite în bara laterală',
			'all' => 'Pentru toate categoriile și fluxurile',
			'important' => 'Doar pentru fluxurile importante',
			'important_locked' => 'Fluxurile importante își afișează întotdeauna numărul de necitite.',
			'none' => 'Niciodată',
		),
		'sidebar_hidden_by_default' => 'Ascunde bara laterală implicit',
		'theme' => array(
			'_' => 'Temă',
			'deprecated' => array(
				'_' => 'Învechită',
				'description' => 'Această temă nu mai este suportată și nu va mai fi disponibilă într-o <a href="https://freshrss.github.io/FreshRSS/en/users/05_Configuration.html#theme" target="_blank">versiune viitoare a FreshRSS</a>',
			),
			'description' => array(
				'alternative_dark' => 'Save my eyes!!!',	// TODO
				'ansum' => 'Sandy theme',	// TODO
				'atelier' => 'Modern light and dark theme in neutral colors',	// TODO
				'dark' => 'The dark side of the “Origine” theme with low contrast colors.',	// TODO
				'dark_pink' => 'Nice dawk pink theme. &gt;_&lt; UwU',	// TODO
				'flat' => 'Flat theme for FreshRSS',	// TODO
				'mapco' => 'Theme for FreshRSS',	// TODO
				'nord' => 'A simple theme based on Nord’s color scheme',	// TODO
				'origine' => 'The default theme for FreshRSS',	// TODO
				'origine_compact' => 'A theme that tries to use the screen size more efficiently, based on Origine',	// TODO
				'pafat' => 'A theme for FreshRSS',	// TODO
				'reed' => 'Calm, warm theme with automatic dark mode',	// TODO
				'reed_compact' => 'Reed with one-line article rows',	// TODO
				'swage' => 'A Fresh take on the interface, inspired by the Flat Theme.',	// TODO
			),
		),
		'theme_not_available' => 'Tema „%s” nu mai este disponibilă. Te rugăm să alegi o altă temă.',
		'thumbnail' => array(
			'label' => 'Miniatură',
			'landscape' => 'Peisaj',
			'none' => 'Fără',
			'portrait' => 'Portret',
			'square' => 'Pătrat',
		),
		'timezone' => 'Fus orar',
		'title' => 'Afișare',
		'website' => array(
			'full' => 'Pictogramă și nume',
			'icon' => 'Doar pictogramă',
			'label' => 'Site web',
			'name' => 'Doar nume',
			'none' => 'Niciuna',
		),
		'width' => array(
			'content' => 'Lățime conținut',
			'large' => 'Largă',
			'medium' => 'Medie',
			'no_limit' => 'Lățime completă',
			'thin' => 'Îngustă',
		),
	),
	'logs' => array(
		'loglist' => array(
			'level' => 'Nivel jurnal',
			'message' => 'Mesaj jurnal',
			'timestamp' => 'Marcaj temporal',
		),
		'pagination' => array(
			'first' => 'Prima',
			'last' => 'Ultima',
			'next' => 'Următoarea',
			'previous' => 'Anterioara',
		),
	),
	'mark_read_button' => array(
		'_' => 'Butonul „Marchează totul ca citit”',
		'big' => 'Mare',
		'none' => 'Fără',
		'small' => 'Mic',
	),
	'notification' => array(
		'html5_enable_notif' => 'Activează notificările',
	),
	'notification_timeout' => array(
		'bad' => array(
			'label' => 'Afișează bannerul de avertizare',
			'seconds' => 'secunde (cel puțin 1)',
		),
		'good' => array(
			'label' => 'Afișează bannerul de confirmare',
			'seconds' => 'secunde (0 înseamnă nu se afișează)',
		),
	),
	'privacy' => array(
		'_' => 'Confidențialitate',
		'retrieve_extension_list' => 'Preia lista de extensii',
		'send_referrer_allowlist' => 'Site-uri care au permisiunea să vadă adresa serverului tău (%s)',
	),
	'profile' => array(
		'_' => 'Gestionare profil',
		'api' => array(
			'_' => 'Gestionare API',
			'api_not_set' => 'Parola API nu este setată',
			'api_set' => 'Parola API este setată',
			'check_link' => 'Verifică starea API prin: <kbd><a href="../api/" target="_blank">%s</a></kbd>',
			'disabled' => 'Accesul API este dezactivat.',
			'documentation_link' => 'Vezi <a href="https://freshrss.github.io/FreshRSS/en/users/06_Mobile_access.html#access-via-mobile-app" target="_blank">documentația și lista de aplicații cunoscute</a>',
			'help' => 'Vezi <a href="https://freshrss.github.io/FreshRSS/en/users/06_Mobile_access.html#access-via-mobile-app" target=_blank>documentația</a>',
			'security_warning' => 'Folosește HTTPS. Parola API este transmisă în text clar și poate apărea în jurnalele serverului dacă este trimisă prin GET.',
		),
		'change_password' => 'Schimbă parola',
		'confirm_new_password' => 'Confirmă parola nouă',
		'current_password' => 'Parola curentă<br /><small>(pentru metoda de autentificare prin formular web)</small>',
		'delete' => array(
			'_' => 'Ștergere cont',
			'warn' => 'Contul tău și toate datele asociate vor fi șterse.',
		),
		'email' => 'Adresă de e-mail',
		'new_password' => 'Parolă nouă',
		'password_api' => 'Parolă API<br /><small>(de ex., pentru aplicații mobile)</small>',
		'password_format' => 'Cel puțin 7 caractere',
		'title' => 'Profil',
	),
	'query' => array(
		'_' => 'Interogări utilizator',
		'create' => 'Creează o interogare nouă',
		'deprecated' => 'Această interogare nu mai este validă. Categoria sau fluxul la care face referire a fost șters.',
		'description' => 'Descriere',
		'filter' => array(
			'_' => 'Filtru aplicat:',
			'categories' => 'Afișare după categorie',
			'feeds' => 'Afișare după flux',
			'include_article_tags_label' => 'Include tag-urile articolelor din fluxuri',
			'include_user_labels_label' => 'Include etichetele utilizatorului, cu prefixul:',
			'order' => 'Sortează după',
			'search' => 'Expresie',
			'shareOpml' => 'Activează distribuirea prin OPML a categoriilor și fluxurilor corespunzătoare',
			'shareRss' => 'Activează distribuirea prin HTML &amp; RSS',
			'state' => 'Stare',
			'tags' => 'Afișare după etichetă',
			'type' => 'Tip',
		),
		'get_A' => 'Afișează toate fluxurile, inclusiv cele afișate în categoria lor',
		'get_Z' => 'Afișează toate fluxurile, inclusiv cele arhivate',
		'get_all' => 'Afișează toate articolele',
		'get_all_labels' => 'Afișează articolele cu orice etichetă',
		'get_category' => 'Afișează categoria „%s”',
		'get_favorite' => 'Afișează articolele favorite',
		'get_feed' => 'Afișează fluxul „%s”',
		'get_important' => 'Afișează articolele din fluxurile importante',
		'get_label' => 'Afișează articolele cu eticheta „%s”',
		'help' => 'Vezi <a href="https://freshrss.github.io/FreshRSS/en/users/user_queries.html" target="_blank">documentația pentru interogări utilizator și redistribuire prin HTML / RSS / OPML</a>.',
		'image_url' => 'URL imagine',
		'name' => 'Nume',
		'no_filter' => 'Fără filtru',
		'no_queries' => array(
			'_' => 'Nu există încă interogări salvate.',
			'help' => 'Vezi <a href="https://freshrss.github.io/FreshRSS/en/users/user_queries.html" target="_blank">documentația</a>',
		),
		'number' => 'Interogarea nr. %d',
		'order_asc' => 'Afișează mai întâi cele mai vechi articole',
		'order_desc' => 'Afișează mai întâi cele mai noi articole',
		'search' => 'Caută „%s”',
		'share' => array(
			'_' => 'Distribuie această interogare prin link',
			'disabled' => array(
				'_' => 'dezactivat',
				'title' => 'Distribuire',
			),
			'greader' => 'Link distribuibil către GReader JSON',
			'help' => 'Oferă acest link dacă vrei să distribui această interogare oricui',
			'html' => 'Link distribuibil către pagina HTML',
			'opml' => 'Link distribuibil către lista OPML de fluxuri',
			'rss' => 'Link distribuibil către fluxul RSS',
		),
		'state_all' => 'Afișează toate articolele',
		'state_favorite' => 'Afișează articolele favorite',
		'state_not_favorite' => 'Afișează articolele nefavorite',
		'state_read' => 'Afișează articolele citite',
		'state_read_favorite' => 'Afișează articolele favorite citite',
		'state_read_not_favorite' => 'Afișează articolele nefavorite citite',
		'state_unread' => 'Afișează articolele necitite',
		'state_unread_favorite' => 'Afișează articolele favorite necitite',
		'state_unread_not_favorite' => 'Afișează articolele nefavorite necitite',
		'title' => 'Interogări utilizator',
	),
	'reading' => array(
		'_' => 'Citire',
		'after_onread' => 'După „marchează totul ca citit”,',
		'always_show_favorites' => 'Afișează implicit toate articolele în favorite',
		'apply_to_individual_feed' => 'Se aplică fluxurilor individual',
		'articles_per_page' => 'Număr de articole pe pagină',
		'auto_load_more' => 'Încarcă mai multe articole în partea de jos a paginii',
		'auto_remove_article' => 'Ascunde articolele după citire',
		'confirm_enabled' => 'Afișează un dialog de confirmare pentru acțiunile „marchează totul ca citit”',
		'display_articles_unfolded' => 'Afișează implicit articolele extinse',
		'display_categories_unfolded' => 'Categorii de extins',
		'headline' => array(
			'articles' => 'Articole: Deschidere/Închidere',
			'categories' => 'Navigare stânga: Categorii',
			'mark_as_read' => 'Marchează articolul ca citit',
			'misc' => 'Diverse',
			'view' => 'Vizualizare',
		),
		'hide_read_feeds' => 'Ascunde categoriile și fluxurile fără articole necitite (nu funcționează cu setarea „Afișează toate articolele”)',
		'img_with_lazyload' => 'Folosește modul <em>lazy load</em> pentru încărcarea imaginilor',
		'jump_next' => 'sari la următorul element necitit',
		'mark_updated_article_unread' => 'Marchează articolele actualizate ca necitite',
		'number_divided_when_reader' => 'Se împarte la 2 în vizualizarea de citire.',
		'read' => array(
			'article_open_on_website' => 'când articolul este deschis pe site-ul său original',
			'article_viewed' => 'când articolul este vizualizat',
			'focus' => 'la focalizare (cu excepția fluxurilor importante)',
			'keep_max_n_unread' => 'Număr maxim de articole de păstrat necitite',
			'scroll' => 'în timpul derulării (cu excepția fluxurilor importante)',
			'upon_gone' => 'când nu mai există în fluxul sursă de știri',
			'upon_reception' => 'la primirea articolului',
			'when' => 'Marchează un articol ca citit…',
			'when_same_guid_in_category' => 'dacă există deja un GUID identic în primele <i>n</i> cele mai noi articole din categorie',
			'when_same_title_in_category' => 'dacă există deja un titlu identic în primele <i>n</i> cele mai noi articole din categorie',
			'when_same_title_in_feed' => 'dacă există deja un titlu identic în primele <i>n</i> cele mai noi articole din flux',
		),
		'show' => array(
			'_' => 'Articole de afișat',
			'active_category' => 'Categoria activă',
			'adaptive' => 'Afișează necititele dacă există, altfel toate articolele',
			'all_articles' => 'Afișează toate articolele',
			'all_categories' => 'Toate categoriile',
			'no_category' => 'Nicio categorie',
			'remember_categories' => 'Reține categoriile deschise',
			'unread' => 'Afișează necititele',
			'unread_or_favorite' => 'Afișează necititele și favoritele',
		),
		'show_fav_unread_help' => 'Se aplică și etichetelor',
		'sides_close_article' => 'Clicul în afara zonei de text a articolului închide articolul',
		'star' => array(
			'when' => 'Marchează un articol ca favorit…',
		),
		'sticky_post' => 'Fixează articolul în partea de sus când este deschis',
		'sticky_sort' => 'Păstrează ordinea de sortare personalizată în timpul navigării',
		'sticky_sort_help' => 'Determină dacă ultima ordine de sortare personalizată rămâne activă sau dacă fiecare categorie sau flux folosește întotdeauna propria setare implicită ori pe cea globală.',
		'title' => 'Citire',
		'title_opens_website' => 'Clicul pe titlul articolului îl deschide pe site-ul său original',
		'view' => array(
			'default' => 'Vizualizare implicită',
			'global' => 'Vizualizare globală',
			'normal' => 'Vizualizare normală',
			'reader' => 'Vizualizare de citire',
		),
	),
	'sharing' => array(
		'_' => 'Distribuire',
		'add' => 'Adaugă o metodă de distribuire',
		'bluesky' => 'Bluesky',	// IGNORE
		'deprecated' => 'Acest serviciu este învechit și va fi eliminat din FreshRSS într-o <a href="https://freshrss.github.io/FreshRSS/en/users/08_sharing_services.html" title="Deschide documentația pentru mai multe informații" target="_blank">versiune viitoare</a>.',
		'diaspora' => 'Diaspora*',	// IGNORE
		'email' => 'E-mail',
		'facebook' => 'Facebook',	// IGNORE
		'more_information' => 'Mai multe informații',
		'print' => 'Imprimă',
		'raindrop' => 'Raindrop.io',	// IGNORE
		'remove' => 'Elimină metoda de distribuire',
		'shaarli' => 'Shaarli',	// IGNORE
		'share_name' => 'Numele metodei de distribuire de afișat',
		'share_url' => 'URL-ul de distribuire de utilizat',
		'title' => 'Distribuire',
		'twitter' => 'X (Twitter)',	// IGNORE
		'wallabag' => 'wallabag',	// IGNORE
	),
	'shortcut' => array(
		'_' => 'Comenzi rapide',
		'article_action' => 'Acțiuni articol',
		'auto_share' => 'Distribuie',
		'auto_share_help' => 'Dacă există o singură metodă de distribuire, este folosită aceea. Altfel, metodele sunt accesibile prin numărul lor.',
		'close_menus' => 'Închide meniurile',
		'collapse_article' => 'Restrânge',
		'first_article' => 'Deschide primul articol',
		'focus_search' => 'Accesează caseta de căutare',
		'global_view' => 'Comută la vizualizarea globală',
		'help' => 'Afișează documentația',
		'javascript' => 'JavaScript trebuie să fie activat pentru a folosi comenzile rapide',
		'last_article' => 'Deschide ultimul articol',
		'load_more' => 'Încarcă mai multe articole',
		'mark_favorite' => 'Comută favorit',
		'mark_read' => 'Comută citit',
		'navigation' => 'Navigare',
		'navigation_help' => 'Cu modificatorul <kbd>⇧ Shift</kbd>, comenzile rapide de navigare se aplică fluxurilor.<br/>Cu modificatorul <kbd>Alt ⎇</kbd>, comenzile rapide de navigare se aplică categoriilor.',
		'navigation_no_mod_help' => 'Următoarele comenzi rapide de navigare nu suportă modificatori.',
		'next_article' => 'Deschide articolul următor',
		'next_unread_article' => 'Deschide următorul articol necitit',
		'non_standard' => 'Este posibil ca unele taste (<kbd>%s</kbd>) să nu funcționeze drept comenzi rapide.',
		'normal_view' => 'Comută la vizualizarea normală',
		'other_action' => 'Alte acțiuni',
		'previous_article' => 'Deschide articolul anterior',
		'reading_view' => 'Comută la vizualizarea de citire',
		'rss_view' => 'Deschide ca flux RSS',
		'see_on_website' => 'Vezi pe site-ul original',
		'shift_for_all_read' => '+ <kbd>Alt ⎇</kbd> pentru a marca articolele anterioare ca citite<br />+ <kbd>⇧ Shift</kbd> pentru a marca toate articolele ca citite',
		'skip_next_article' => 'Focalizează următorul fără a-l deschide',
		'skip_previous_article' => 'Focalizează anteriorul fără a-l deschide',
		'title' => 'Comenzi rapide',
		'toggle_aside' => 'Comută bara laterală',
		'toggle_media' => 'Redare/pauză media',
		'user_filter' => 'Accesează interogările utilizatorului',
		'user_filter_help' => 'Dacă există o singură interogare utilizator, este folosită aceea. Altfel, interogările sunt accesibile prin numărul lor.',
		'views' => 'Vizualizări',
	),
	'user' => array(
		'articles_and_size' => '%s articole (%s)',
		'current' => 'Utilizator curent',
		'is_admin' => 'este administrator',
		'users' => 'Utilizatori',
	),
);
