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
		'_' => 'Arkivering',
		'exception' => 'Rensningsundantag',
		'help' => 'Fler alternativ finns i inställningarna för varje enskilt flöde',
		'keep_favourites' => 'Ta aldrig bort favoriter',
		'keep_labels' => 'Ta aldrig bort artiklar med etiketter',
		'keep_max' => 'Högsta antal artiklar att behålla per flöde',
		'keep_min_by_feed' => 'Minsta antal artiklar att behålla per flöde',
		'keep_period' => 'Högsta ålder på artiklar att behålla',
		'keep_unreads' => 'Ta aldrig bort olästa artiklar',
		'maintenance' => 'Underhåll',
		'optimize' => 'Optimera databasen',
		'optimize_help' => 'Kör då och då för att minska databasens storlek',
		'policy' => 'Rensningspolicy',
		'policy_warning' => 'Om ingen rensningspolicy väljs kommer alla artiklar att behållas.',
		'purge_now' => 'Rensa nu',
		'title' => 'Arkivering',
		'ttl' => 'Uppdatera inte automatiskt oftare än',
	),
	'display' => array(
		'_' => 'Visning',
		'article' => array(
			'authors_date' => array(
				'_' => 'Författare och datum',
				'both' => 'I artikelhuvud och artikelfot',
				'footer' => 'I artikelfot',
				'header' => 'I artikelhuvud',
				'none' => 'Ingen',
			),
			'feed_name' => array(
				'above_title' => 'Ovanför titel/taggar',
				'none' => 'Ingen',
				'with_authors' => 'På raden för författare och datum',
			),
			'feed_title' => 'Flödestitel',
			'icons' => array(
				'_' => 'Placering av artikelikoner<br /><small>(Endast läsvy)</small>',
				'above_title' => 'Ovanför titeln',
				'with_authors' => 'På raden för författare och datum',
			),
			'tags' => array(
				'_' => 'Taggar',
				'both' => 'I artikelhuvud och artikelfot',
				'footer' => 'I artikelfot',
				'header' => 'I artikelhuvud',
				'none' => 'Ingen',
			),
			'tags_max' => array(
				'_' => 'Max antal taggar som visas',
				'help' => '0 innebär: visa alla taggar och fäll inte ihop dem',
			),
		),
		'darkMode' => array(
			'_' => 'Automatiskt mörkt läge',
			'auto' => 'Automatiskt',
			'help' => 'Endast för kompatibla teman',
			'no' => 'Nej',
		),
		'date_format' => array(
			'_' => 'Date format',	// TODO
			'help' => 'An <a href="https://unicode-org.github.io/icu/userguide/format_parse/datetime/#date-field-symbol-table" target="_blank">ICU pattern</a> such as <kbd>yyyy-MM-dd HH:mm</kbd>, or leave blank for the default of the language. Requires the PHP <code>intl</code> extension.',	// TODO
		),
		'display_enclosures' => 'Visa bilagor',
		'headline' => array(
			'articles_header_footer' => 'Artiklar: huvud/fot',
		),
		'icon' => array(
			'bottom_line' => 'Nedre raden',
			'display_authors' => 'Författare',
			'entry' => 'Artikelikoner',
			'publication_date' => 'Publiceringsdatum',
			'related_tags' => 'Artikeltaggar',
			'sharing' => 'Delning',
			'summary' => 'Sammanfattning',
			'top_line' => 'Övre raden',
		),
		'language' => 'Språk',
		'notif_html5' => array(
			'seconds' => 'sekunder (0 innebär ingen tidsgräns)',
			'timeout' => 'Tidsgräns för HTML5-avisering',
		),
		'show_nav_buttons' => 'Visa navigeringsknapparna',
		'show_title_unread' => 'Visa antal olästa artiklar i sidtiteln',
		'show_unread_count' => array(
			'_' => 'Visa antal olästa i sidopanelen',
			'all' => 'För alla kategorier och flöden',
			'important' => 'Endast för viktiga flöden',
			'important_locked' => 'Viktiga flöden visar alltid antalet olästa.',
			'none' => 'Aldrig',
		),
		'sidebar_hidden_by_default' => 'Dölj sidopanelen som standard',
		'theme' => array(
			'_' => 'Tema',
			'deprecated' => array(
				'_' => 'Utfasat',
				'description' => 'Det här temat stöds inte längre och kommer inte längre att finnas tillgängligt i en <a href="https://freshrss.github.io/FreshRSS/en/users/05_Configuration.html#theme" target="_blank">framtida version av FreshRSS</a>',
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
		'theme_not_available' => 'Temat ”%s” är inte längre tillgängligt. Välj ett annat tema.',
		'thumbnail' => array(
			'label' => 'Miniatyrbild',
			'landscape' => 'Liggande',
			'none' => 'Ingen',
			'portrait' => 'Stående',
			'square' => 'Kvadratisk',
		),
		'timezone' => 'Tidszon',
		'title' => 'Visning',
		'website' => array(
			'full' => 'Ikon och namn',
			'icon' => 'Endast ikon',
			'label' => 'Webbplats',
			'name' => 'Endast namn',
			'none' => 'Ingen',
		),
		'width' => array(
			'content' => 'Innehållsbredd',
			'large' => 'Bred',
			'medium' => 'Medel',
			'no_limit' => 'Full bredd',
			'thin' => 'Smal',
		),
	),
	'logs' => array(
		'loglist' => array(
			'level' => 'Loggnivå',
			'message' => 'Loggmeddelande',
			'timestamp' => 'Tidsstämpel',
		),
		'pagination' => array(
			'first' => 'Första',
			'last' => 'Sista',
			'next' => 'Nästa',
			'previous' => 'Föregående',
		),
	),
	'mark_read_button' => array(
		'_' => 'Knappen ”Markera alla som lästa”',
		'big' => 'Stor',
		'none' => 'Ingen',
		'small' => 'Liten',
	),
	'notification' => array(
		'html5_enable_notif' => 'Aktivera avisering',
	),
	'notification_timeout' => array(
		'bad' => array(
			'label' => 'Visa varningsbanner',
			'seconds' => 'sekunder (minst 1)',
		),
		'good' => array(
			'label' => 'Visa bekräftelsebanner',
			'seconds' => 'sekunder (0 innebär visas inte)',
		),
	),
	'privacy' => array(
		'_' => 'Integritet',
		'retrieve_extension_list' => 'Hämta tilläggslistan',
		'send_referrer_allowlist' => 'Webbplatser som får se din serveradress (%s)',
	),
	'profile' => array(
		'_' => 'Profilhantering',
		'api' => array(
			'_' => 'Extern åtkomst via API',
			'api_not_set' => 'API-lösenord har inte angetts',
			'api_set' => 'API-lösenord har angetts',
			'check_link' => 'Kontrollera API-status via: <kbd><a href="../api/" target="_blank">%s</a></kbd>',
			'disabled' => 'API-åtkomst är inaktiverad.',
			'documentation_link' => 'Se <a href="https://freshrss.github.io/FreshRSS/en/users/06_Mobile_access.html#access-via-mobile-app" target="_blank">dokumentationen och listan över kända appar</a>',
			'help' => 'Se <a href="https://freshrss.github.io/FreshRSS/en/users/06_Mobile_access.html#access-via-mobile-app" target=_blank>dokumentationen</a>',
			'security_warning' => 'Använd HTTPS. API-lösenordet överförs i klartext och kan hamna i serverloggar om det skickas via GET.',
		),
		'change_password' => 'Ändra lösenord',
		'confirm_new_password' => 'Bekräfta nytt lösenord',
		'current_password' => 'Nuvarande lösenord<br /><small>(för inloggning via webbformulär)</small>',
		'delete' => array(
			'_' => 'Borttagning av konto',
			'warn' => 'Ditt konto och alla tillhörande data kommer att tas bort.',
		),
		'email' => 'E-postadress',
		'new_password' => 'Nytt lösenord',
		'password_api' => 'API-lösenord<br /><small>(t.ex. för mobilappar)</small>',
		'password_format' => 'Minst 7 tecken',
		'title' => 'Profil',
	),
	'query' => array(
		'_' => 'Användarsökningar',
		'create' => 'Skapa ny användarsökning',
		'deprecated' => 'Den här sökningen är inte längre giltig. Den kategori eller det flöde som sökningen hänvisar till har tagits bort.',
		'description' => 'Beskrivning',
		'filter' => array(
			'_' => 'Tillämpat filter:',
			'categories' => 'Visa efter kategori',
			'feeds' => 'Visa efter flöde',
			'include_article_tags_label' => 'Inkludera artikeltaggar från flöden',
			'include_user_labels_label' => 'Inkludera användaretiketter med prefixet:',
			'order' => 'Sortera efter',
			'search' => 'Uttryck',
			'shareOpml' => 'Aktivera delning via OPML av motsvarande kategorier och flöden',
			'shareRss' => 'Aktivera delning via HTML &amp; RSS',
			'state' => 'Tillstånd',
			'tags' => 'Visa efter etikett',
			'type' => 'Typ',
		),
		'get_A' => 'Visa alla flöden, även de som visas i sin kategori',
		'get_Z' => 'Visa alla flöden, även arkiverade',
		'get_all' => 'Visa alla artiklar',
		'get_all_labels' => 'Visa artiklar med någon etikett',
		'get_category' => 'Visa kategorin ”%s”',
		'get_favorite' => 'Visa favoritartiklar',
		'get_feed' => 'Visa flödet ”%s”',
		'get_important' => 'Visa artiklar från viktiga flöden',
		'get_label' => 'Visa artiklar med etiketten ”%s”',
		'help' => 'Se <a href="https://freshrss.github.io/FreshRSS/en/users/user_queries.html" target="_blank">dokumentationen för användarsökningar och vidaredelning via HTML / RSS / OPML</a>.',
		'image_url' => 'Bild-URL',
		'name' => 'Namn',
		'no_filter' => 'Inget filter',
		'no_queries' => array(
			'_' => 'Inga användarsökningar har sparats ännu.',
			'help' => 'Se <a href="https://freshrss.github.io/FreshRSS/en/users/user_queries.html" target="_blank">dokumentationen</a>',
		),
		'number' => 'Sökning nr %d',
		'order_asc' => 'Visa äldsta artiklar först',
		'order_desc' => 'Visa nyaste artiklar först',
		'search' => 'Sök efter ”%s”',
		'share' => array(
			'_' => 'Dela den här sökningen via länk',
			'disabled' => array(
				'_' => 'inaktiverad',
				'title' => 'Delning',
			),
			'greader' => 'Delningsbar länk till GReader JSON',
			'help' => 'Dela den här länken om du vill dela sökningen med andra',
			'html' => 'Delningsbar länk till HTML-sidan',
			'opml' => 'Delningsbar länk till OPML-listan över flöden',
			'rss' => 'Delningsbar länk till RSS-flödet',
		),
		'state_all' => 'Visa alla artiklar',
		'state_favorite' => 'Visa favoritartiklar',
		'state_not_favorite' => 'Visa artiklar som inte är favoriter',
		'state_read' => 'Visa lästa artiklar',
		'state_read_favorite' => 'Visa lästa favoritartiklar',
		'state_read_not_favorite' => 'Visa lästa artiklar som inte är favoriter',
		'state_unread' => 'Visa olästa artiklar',
		'state_unread_favorite' => 'Visa olästa favoritartiklar',
		'state_unread_not_favorite' => 'Visa olästa artiklar som inte är favoriter',
		'title' => 'Användarsökningar',
	),
	'reading' => array(
		'_' => 'Läsning',
		'after_onread' => 'Efter ”Markera alla som lästa”,',
		'always_show_favorites' => 'Visa alltid alla artiklar i favoriter som standard',
		'apply_to_individual_feed' => 'Gäller flöden individuellt',
		'articles_per_page' => 'Antal artiklar per sida',
		'auto_load_more' => 'Läs in fler artiklar längst ner på sidan',
		'auto_remove_article' => 'Dölj artiklar efter läsning',
		'confirm_enabled' => 'Visa en bekräftelsedialog vid ”Markera alla som lästa”',
		'display_articles_unfolded' => 'Visa artiklar utfällda som standard',
		'display_categories_unfolded' => 'Kategorier att fälla ut',
		'headline' => array(
			'articles' => 'Artiklar: Öppna/stäng',
			'categories' => 'Vänsternavigering: Kategorier',
			'mark_as_read' => 'Markera artikel som läst',
			'misc' => 'Övrigt',
			'view' => 'Vy',
		),
		'hide_read_feeds' => 'Dölj kategorier och flöden utan olästa artiklar (fungerar inte tillsammans med ”Visa alla artiklar”)',
		'img_with_lazyload' => 'Använd <em>lazy load</em> för att läsa in bilder',
		'jump_next' => 'gå till nästa olästa i listan',
		'mark_updated_article_unread' => 'Markera uppdaterade artiklar som olästa',
		'number_divided_when_reader' => 'Delas med 2 i läsvyn.',
		'read' => array(
			'article_open_on_website' => 'när artikeln öppnas på sin ursprungliga webbplats',
			'article_viewed' => 'när artikeln visas',
			'focus' => 'när den fokuseras (utom för viktiga flöden)',
			'keep_max_n_unread' => 'Max antal artiklar att behålla som olästa',
			'scroll' => 'vid skrollning (utom för viktiga flöden)',
			'upon_gone' => 'när den inte längre finns kvar i källflödet',
			'upon_reception' => 'vid mottagning av artikeln',
			'when' => 'Markera en artikel som läst…',
			'when_same_guid_in_category' => 'om ett identiskt GUID redan finns bland de <i>n</i> senaste artiklarna i kategorin',
			'when_same_title_in_category' => 'om en identisk titel redan finns bland de <i>n</i> senaste artiklarna i kategorin',
			'when_same_title_in_feed' => 'om en identisk titel redan finns bland de <i>n</i> senaste artiklarna i flödet',
		),
		'show' => array(
			'_' => 'Artiklar att visa',
			'active_category' => 'Aktiv kategori',
			'adaptive' => 'Visa olästa om det finns några, annars alla artiklar',
			'all_articles' => 'Visa alla artiklar',
			'all_categories' => 'Alla kategorier',
			'no_category' => 'Ingen kategori',
			'remember_categories' => 'Kom ihåg öppna kategorier',
			'unread' => 'Visa olästa',
			'unread_or_favorite' => 'Visa olästa och favoriter',
		),
		'show_fav_unread_help' => 'Gäller även för etiketter',
		'sides_close_article' => 'Klick utanför artikelns textområde stänger artikeln',
		'star' => array(
			'when' => 'Markera en artikel som favorit…',
		),
		'sticky_post' => 'Fäst artikeln överst när den öppnas',
		'sticky_sort' => 'Behåll anpassad sorteringsordning vid navigering',
		'sticky_sort_help' => 'Avgör om den senast valda sorteringsordningen hålls aktiv eller om varje kategori eller flöde alltid använder sin egen standard- eller globala inställning.',
		'title' => 'Läsning',
		'title_opens_website' => 'Klick på artikelns titel öppnar den på dess ursprungliga webbplats',
		'view' => array(
			'default' => 'Standardvy',
			'global' => 'Global vy',
			'normal' => 'Normalvy',
			'reader' => 'Läsvy',
		),
	),
	'sharing' => array(
		'_' => 'Delning',
		'add' => 'Lägg till en delningsmetod',
		'bluesky' => 'Bluesky',	// IGNORE
		'deprecated' => 'Den här tjänsten är utfasad och kommer att tas bort från FreshRSS i en <a href="https://freshrss.github.io/FreshRSS/en/users/08_sharing_services.html" title="Öppna dokumentationen för mer information" target="_blank">framtida version</a>.',
		'diaspora' => 'Diaspora*',	// IGNORE
		'email' => 'E-post',
		'facebook' => 'Facebook',	// IGNORE
		'more_information' => 'Mer information',
		'print' => 'Skriv ut',
		'raindrop' => 'Raindrop.io',	// IGNORE
		'remove' => 'Ta bort delningsmetod',
		'shaarli' => 'Shaarli',	// IGNORE
		'share_name' => 'Delningsnamn som visas',
		'share_url' => 'Delnings-URL att använda',
		'title' => 'Delning',
		'twitter' => 'Twitter',	// IGNORE
		'wallabag' => 'wallabag',	// IGNORE
	),
	'shortcut' => array(
		'_' => 'Kortkommandon',
		'article_action' => 'Artikelåtgärder',
		'auto_share' => 'Dela',
		'auto_share_help' => 'Om det bara finns ett delningssätt används det direkt. Annars nås delningssätten med sina siffror.',
		'close_menus' => 'Stäng menyer',
		'collapse_article' => 'Fäll ihop',
		'first_article' => 'Öppna första artikeln',
		'focus_search' => 'Fokusera sökfältet',
		'global_view' => 'Växla till global vy',
		'help' => 'Visa dokumentation',
		'javascript' => 'JavaScript måste vara aktiverat för att använda kortkommandon',
		'last_article' => 'Öppna sista artikeln',
		'load_more' => 'Läs in fler artiklar',
		'mark_favorite' => 'Växla favorit',
		'mark_read' => 'Växla läst',
		'navigation' => 'Navigering',
		'navigation_help' => 'Med väljartangenten <kbd>⇧ Skift</kbd> gäller navigeringskortkommandon för flöden.<br/>Med väljartangenten <kbd>Alt ⎇</kbd> gäller navigeringskortkommandon för kategorier.',
		'navigation_no_mod_help' => 'Följande navigeringskortkommandon stöder inte väljartangenter.',
		'next_article' => 'Öppna nästa artikel',
		'next_unread_article' => 'Öppna nästa olästa artikel',
		'non_standard' => 'Vissa tangenter (<kbd>%s</kbd>) kanske inte fungerar som kortkommandon.',
		'normal_view' => 'Växla till normalvy',
		'other_action' => 'Övriga åtgärder',
		'previous_article' => 'Öppna föregående artikel',
		'reading_view' => 'Växla till läsvy',
		'rss_view' => 'Öppna som RSS-flöde',
		'see_on_website' => 'Visa på ursprunglig webbplats',
		'shift_for_all_read' => '+ <kbd>Alt ⎇</kbd> för att markera föregående artiklar som lästa<br />+ <kbd>⇧ Skift</kbd> för att markera alla artiklar som lästa',
		'skip_next_article' => 'Fokusera nästa utan att öppna',
		'skip_previous_article' => 'Fokusera föregående utan att öppna',
		'title' => 'Kortkommandon',
		'toggle_aside' => 'Växla sidopanel',
		'toggle_media' => 'Spela upp/pausa media',
		'user_filter' => 'Öppna användarsökningar',
		'user_filter_help' => 'Om det bara finns en användarsökning används den direkt. Annars nås användarsökningarna med sina siffror.',
		'views' => 'Vyer',
	),
	'user' => array(
		'articles_and_size' => 'Artiklar: %s (%s)',
		'current' => 'Nuvarande användare',
		'is_admin' => 'är administratör',
		'users' => 'Användare',
	),
);
