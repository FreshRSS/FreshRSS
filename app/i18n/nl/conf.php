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
		'_' => 'Archivering',
		'exception' => 'Zuiveringsuitzondering',
		'help' => 'Meer opties zijn beschikbaar in de persoonlijke stroom instellingen',
		'keep_favourites' => 'Favorieten nooit verwijderen',
		'keep_labels' => 'Labels nooit verwijderen',
		'keep_max' => 'Maximaal aantal artikelen om te behouden in de feed',
		'keep_min_by_feed' => 'Minimum aantal te behouden artikelen in de feed',
		'keep_period' => 'Maximumleeftijd artikelen om te behouden',
		'keep_unreads' => 'Ongelezen artikels nooit verwijderen',
		'maintenance' => 'Onderhoud',
		'optimize' => 'Database optimaliseren',
		'optimize_help' => 'Doe dit zo af en toe om de omvang van de database te verkleinen',
		'policy' => 'Zuiveringsbeleid',
		'policy_warning' => 'Zonder zuiveringsbeleid wordt elk artikel bewaard.',
		'purge_now' => 'Schoon nu op',
		'title' => 'Archivering',
		'ttl' => 'Vernieuw niet automatisch meer dan',
	),
	'display' => array(
		'_' => 'Opmaak',
		'article' => array(
			'authors_date' => array(
				'_' => 'Auteurs en datum',
				'both' => 'In kop en voet',
				'footer' => 'In voet',
				'header' => 'In kop',
				'none' => 'Geen',
			),
			'feed_name' => array(
				'above_title' => 'Boven titel/tags',
				'none' => 'Geen',
				'with_authors' => 'In lijn met auteurs en datum',
			),
			'feed_title' => 'Feedtitel',
			'icons' => array(
				'_' => 'Positie van artikelpictogrammen<br /><small>(Alleen leesweergave)</small>',
				'above_title' => 'Boven titel',
				'with_authors' => 'In rij auteurs en datum',
			),
			'tags' => array(
				'_' => 'Tags',	// IGNORE
				'both' => 'In kop en voet',
				'footer' => 'In voet',
				'header' => 'In kop',
				'none' => 'Geen',
			),
			'tags_max' => array(
				'_' => 'Max aantal getoonde tags',
				'help' => '0 betekent: toon alle tags en verberg er geen',
			),
		),
		'darkMode' => array(
			'_' => 'Automatische dark mode',
			'auto' => 'Auto',	// IGNORE
			'help' => 'Alleen voor compatibele thema’s',
			'no' => 'Nee',
		),
		'date_format' => array(
			'_' => 'Date format',	// TODO
			'help' => 'An <a href="https://unicode-org.github.io/icu/userguide/format_parse/datetime/#date-field-symbol-table" target="_blank">ICU pattern</a> such as <kbd>yyyy-MM-dd HH:mm</kbd>, or leave blank for the default of the language. Requires the PHP <code>intl</code> extension.',	// TODO
		),
		'display_enclosures' => 'Toon bijlagen',
		'headline' => array(
			'articles_header_footer' => 'Artikelen: kop/voet',
		),
		'icon' => array(
			'bottom_line' => 'Onderaan',
			'display_authors' => 'Auteurs',
			'entry' => 'Artikel pictogrammen',
			'publication_date' => 'Publicatie datum',
			'related_tags' => 'Gerelateerde labels',
			'sharing' => 'Delen',
			'summary' => 'Samenvatting',
			'top_line' => 'Bovenaan',
		),
		'language' => 'Taal',
		'notif_html5' => array(
			'seconds' => 'seconden (0 betekent geen stop)',
			'timeout' => 'HTML5 notificatie stop',
		),
		'show_nav_buttons' => 'Toon navigatieknoppen',
		'show_title_unread' => 'Aantal ongelezen artikelen in de titel weergeven',
		'show_unread_count' => array(
			'_' => 'Aantal ongelezen artikelen in de zijbalk weergeven',
			'all' => 'Voor alle categorieën en feeds',
			'important' => 'Alleen voor belangrijke feeds',
			'important_locked' => 'Belangrijke feeds tonen altijd het aantal ongelezen artikelen.',
			'none' => 'Nooit',
		),
		'sidebar_hidden_by_default' => 'Zijbalk standaard verbergen',
		'theme' => array(
			'_' => 'Thema',
			'deprecated' => array(
				'_' => 'Verouderd',
				'description' => 'Dit thema wordt niet langer ondersteund en zal niet meer beschikbaar zijn in een <a href="https://freshrss.github.io/FreshRSS/en/users/05_Configuration.html#theme" target="_blank">toekomstige release van FreshRSS</a>.',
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
		'theme_not_available' => 'Het „%s” thema is niet meer beschikbaar. Kies een ander thema.',
		'thumbnail' => array(
			'label' => 'Miniatuur',
			'landscape' => 'Liggend',
			'none' => 'Geen',
			'portrait' => 'Staand',
			'square' => 'Vierkant',
		),
		'timezone' => 'Tijdzone',
		'title' => 'Opmaak',
		'website' => array(
			'full' => 'Icoon en naam',
			'icon' => 'Alleen icoon',
			'label' => 'Website',	// IGNORE
			'name' => 'Alleen naam',
			'none' => 'Geen',
		),
		'width' => array(
			'content' => 'Inhoud breedte',
			'large' => 'Breed',
			'medium' => 'Normaal',
			'no_limit' => 'Geen limiet',
			'thin' => 'Smal',
		),
	),
	'logs' => array(
		'loglist' => array(
			'level' => 'Logniveau',
			'message' => 'Logbericht',
			'timestamp' => 'Tijdstempel',
		),
		'pagination' => array(
			'first' => 'Eerste',
			'last' => 'Laatste',
			'next' => 'Volgende',
			'previous' => 'Vorige',
		),
	),
	'mark_read_button' => array(
		'_' => 'Knop „markeer alles als gelezen”',
		'big' => 'Groot',
		'none' => 'Geen',
		'small' => 'Klein',
	),
	'notification' => array(
		'html5_enable_notif' => 'Melding inschakelen',
	),
	'notification_timeout' => array(
		'bad' => array(
			'label' => 'Waarschuwingsbalk tonen',
			'seconds' => 'seconden (ten minste 1)',
		),
		'good' => array(
			'label' => 'Bevestigingsbalk tonen',
			'seconds' => 'seconden (0 betekent niet tonen)',
		),
	),
	'privacy' => array(
		'_' => 'Privacy',	// IGNORE
		'retrieve_extension_list' => 'Extensielijst ophalen',
		'send_referrer_allowlist' => 'Sites die het serveradres mogen zien (%s)',
	),
	'profile' => array(
		'_' => 'Profielbeheer',
		'api' => array(
			'_' => 'API-beheer',
			'api_not_set' => 'API-wachtwoord niet ingesteld',
			'api_set' => 'API-wachtwoord ingesteld',
			'check_link' => 'Controleer API-status via: <kbd><a href="../api/" target="_blank">%s</a></kbd>',
			'disabled' => 'De API-toegang is uitgeschakeld.',
			'documentation_link' => 'Zie de <a href="https://freshrss.github.io/FreshRSS/en/users/06_Mobile_access.html#access-via-mobile-app" target="_blank">documentatie en lijst met bekende apps</a>',
			'help' => 'Zie <a href="https://freshrss.github.io/FreshRSS/en/users/06_Mobile_access.html#access-via-mobile-app" target=_blank>documentatie</a>',
			'security_warning' => 'Gebruik HTTPS. Het API-wachtwoord wordt als tekst verzonden en kan in serverlogs terechtkomen als het via GET wordt verzonden.',
		),
		'change_password' => 'Wachtwoord wijzigen',
		'confirm_new_password' => 'Nieuw wachtwoord bevestigen',
		'current_password' => 'Huidig wachtwoord<br /><small>(voor de webformulier-inlogmethode)</small>',
		'delete' => array(
			'_' => 'Account verwijderen',
			'warn' => 'Uw account en alle gerelateerde gegvens worden verwijderd.',
		),
		'email' => 'Email adres',
		'new_password' => 'Nieuw wachtwoord',
		'password_api' => 'Wachtwoord API<br /><small>(e.g., voor mobiele apps)</small>',
		'password_format' => 'Ten minste 7 tekens',
		'title' => 'Profiel',
	),
	'query' => array(
		'_' => 'Gebruikersquery’s (informatie aanvragen)',
		'create' => 'Nieuwe gebruikersquery aanmaken',
		'deprecated' => 'Deze query (informatie aanvraag) is niet langer geldig. De bedoelde categorie of feed is al verwijderd.',
		'description' => 'Beschrijving',
		'filter' => array(
			'_' => 'Filter toegepast:',
			'categories' => 'Weergeven op categorie',
			'feeds' => 'Weergeven op feed',
			'include_article_tags_label' => 'Artikel-tags van feeds opnemen',
			'include_user_labels_label' => 'Gebruikerslabels opnemen, met voorvoegsel:',
			'order' => 'Sorteren op',
			'search' => 'Expressie',
			'shareOpml' => 'Via OPML delen van bijbehorende categorieën en feeds aanzetten',
			'shareRss' => 'Via HTML &amp; RSS delen aanzetten',
			'state' => 'Status',
			'tags' => 'Weergeven op label',
			'type' => 'Type',	// IGNORE
		),
		'get_A' => 'Toon alle feeds, ook die al in hun categorie worden getoond',
		'get_Z' => 'Toon alle feeds, ook gearchiveerde',
		'get_all' => 'Toon alle artikelen',
		'get_all_labels' => 'Artikelen met elk label tonen',
		'get_category' => 'Toon „%s” categorie',
		'get_favorite' => 'Toon favoriete artikelen',
		'get_feed' => 'Toon „%s” feed',
		'get_important' => 'Artikelen van belangrijke feeds tonen',
		'get_label' => 'Artikelen met het label „%s” tonen',
		'help' => 'Zie de <a href="https://freshrss.github.io/FreshRSS/en/users/user_queries.html" target="_blank">documentatie voor gebruikersqueries en delen via HTML / RSS / OPML</a>.',
		'image_url' => 'Afbeeldings-URL',
		'name' => 'Naam',
		'no_filter' => 'Geen filter',
		'no_queries' => array(
			'_' => 'Er zijn nog geen gebruikersqueries opgeslagen.',
			'help' => 'Zie de <a href="https://freshrss.github.io/FreshRSS/en/users/user_queries.html" target="_blank">documentatie</a>',
		),
		'number' => 'Query n°%d',	// IGNORE
		'order_asc' => 'Toon oudste artikelen eerst',
		'order_desc' => 'Toon nieuwste artikelen eerst',
		'search' => 'Zoek naar „%s”',
		'share' => array(
			'_' => 'Deze query delen via een link',
			'disabled' => array(
				'_' => 'uitgeschakeld',
				'title' => 'Delen',
			),
			'greader' => 'Deelbare link naar de GReader-JSON',
			'help' => 'Geef deze link als je deze query met iemand wilt delen',
			'html' => 'Deelbare link naar de HTML-pagina',
			'opml' => 'Deelbare link naar de OPML-lijst van feeds',
			'rss' => 'Deelbare link naar de RSS-feed',
		),
		'state_all' => 'Toon alle artikelen',
		'state_favorite' => 'Toon favoriete artikelen',
		'state_not_favorite' => 'Toon niet favoriete artikelen',
		'state_read' => 'Toon gelezen artikelen',
		'state_read_favorite' => 'Toon gelezen favoriete artikelen',
		'state_read_not_favorite' => 'Toon gelezen niet favoriete artikelen',
		'state_unread' => 'Toon ongelezen artikelen',
		'state_unread_favorite' => 'Toon ongelezen favoriete artikelen',
		'state_unread_not_favorite' => 'Toon ongelezen niet favoriete artikelen',
		'title' => 'Gebruikersquery’s',
	),
	'reading' => array(
		'_' => 'Lezen',
		'after_onread' => 'Na „markeer alles als gelezen”,',
		'always_show_favorites' => 'Toon alle artikelen standaard in favorieten',
		'apply_to_individual_feed' => 'Toegepast op individuele feeds',
		'articles_per_page' => 'Aantal artikelen per pagina',
		'auto_load_more' => 'Laad volgende artikel onderaan de pagina',
		'auto_remove_article' => 'Verberg artikel na lezen',
		'confirm_enabled' => 'Toon een bevestigings dialoog op „markeer alles als gelezen” acties',
		'display_articles_unfolded' => 'Artikelen standaard uitklappen',
		'display_categories_unfolded' => 'Categoriën om uit te klappen',
		'headline' => array(
			'articles' => 'Artikelen: openen/sluiten',
			'categories' => 'Linkernavigatie: categoriën',
			'mark_as_read' => 'Artikelen als gelezen markeren',
			'misc' => 'Diversen',
			'view' => 'Weergave',
		),
		'hide_read_feeds' => 'Categorieën en feeds zonder ongelezen artikelen verbergen (werkt niet met „Toon alle artikelen” configuratie)',
		'img_with_lazyload' => 'Gebruik <em>lazy load</em> methode om afbeeldingen te laden',
		'jump_next' => 'Ga naar volgende ongelezen',
		'mark_updated_article_unread' => 'Markeer vernieuwd artikel als ongelezen',
		'number_divided_when_reader' => 'Gedeeld door 2 in de lees modus.',
		'read' => array(
			'article_open_on_website' => 'als het artikel wordt geopend op de originele website',
			'article_viewed' => 'als het artikel wordt bekeken',
			'focus' => 'wanneer gefocust (behalve voor belangrijke feeds)',
			'keep_max_n_unread' => 'Max aantal artikelen ongelezen houden',
			'scroll' => 'tijdens het scrollen (behalve voor belangrijke feeds)',
			'upon_gone' => 'als het niet langer in de nieuwsfeed staat',
			'upon_reception' => 'bij ontvangst van het artikel',
			'when' => 'Markeer artikel als gelezen…',
			'when_same_guid_in_category' => 'als een identieke GUID al voorkomt in de top <i>n</i> nieuwste artikelen van de categorie',
			'when_same_title_in_category' => 'als een identieke titel al voorkomt in de top <i>n</i> nieuwste artikelen van de categorie',
			'when_same_title_in_feed' => 'als een identieke titel al voorkomt in de top <i>n</i> nieuwste artikelen van de feed',
		),
		'show' => array(
			'_' => 'Artikelen om te tonen',
			'active_category' => 'Actieve categorie',
			'adaptive' => 'Toon ongelezen indien aanwezig, anders alle artikelen',
			'all_articles' => 'Bekijk alle artikelen',
			'all_categories' => 'Alle categorieën',
			'no_category' => 'Geen categorie',
			'remember_categories' => 'Open categorieën herinneren',
			'unread' => 'Ongelezen tonen',
			'unread_or_favorite' => 'Ongelezen en favorieten tonen',
		),
		'show_fav_unread_help' => 'Ook toepassen op labels',
		'sides_close_article' => 'Sluit het artikel door buiten de artikeltekst te klikken',
		'star' => array(
			'when' => 'Markeer een artikel als favoriet…',
		),
		'sticky_post' => 'Koppel artikel aan de bovenkant als het geopend wordt',
		'sticky_sort' => 'Aangepaste sorteervolgorde behouden bij het bladeren',
		'sticky_sort_help' => 'Bepaalt of de laatste aangepaste sorteervolgorde actief blijft of dat elke categorie of feed altijd zijn eigen standaard- of algemene instelling gebruikt.',
		'title' => 'Lees modus',
		'title_opens_website' => 'Een klik op de titel opent het artikel op de oorspronkelijke website',
		'view' => array(
			'default' => 'Standaard weergave',
			'global' => 'Globale weergave',
			'normal' => 'Normale weergave',
			'reader' => 'Lees weergave',
		),
	),
	'sharing' => array(
		'_' => 'Delen',
		'add' => 'Deelmethode toevoegen',
		'bluesky' => 'Bluesky',	// IGNORE
		'deprecated' => 'Deze dienst is afgeschreven en zal uit FreshRSS worden verwijderd in een <a href="https://freshrss.github.io/FreshRSS/en/users/08_sharing_services.html" title="Open documentatie voor meer informatie" target="_blank">toekomstige versie</a>.',
		'diaspora' => 'Diaspora*',	// IGNORE
		'email' => 'Email',	// IGNORE
		'facebook' => 'Facebook',	// IGNORE
		'more_information' => 'Meer informatie',
		'print' => 'Afdrukken',	// IGNORE
		'raindrop' => 'Raindrop.io',	// IGNORE
		'remove' => 'Deelmethode verwijderen',
		'shaarli' => 'Shaarli',	// IGNORE
		'share_name' => 'Gedeelde naam om weer te geven',
		'share_url' => 'Deel URL voor gebruik',
		'title' => 'Delen',
		'twitter' => 'X (Twitter)',	// IGNORE
		'wallabag' => 'wallabag',	// IGNORE
	),
	'shortcut' => array(
		'_' => 'Snelkoppelingen',
		'article_action' => 'Artikelacties',
		'auto_share' => 'Delen',
		'auto_share_help' => 'Als er slechts één deelmethode is, dan wordt die gebruikt. Anders zijn ze toegankelijk met hun nummer.',
		'close_menus' => 'Sluit menu',
		'collapse_article' => 'Inklappen',
		'first_article' => 'Spring naar eerste artikel',
		'focus_search' => 'Toegang zoek venster',
		'global_view' => 'Schakel naar globaal aanzicht',
		'help' => 'Toon documentatie',
		'javascript' => 'JavaScript moet geactiveerd zijn om verwijzingen te gebruiken',
		'last_article' => 'Spring naar laatste artikel',
		'load_more' => 'Laad meer artikelen',
		'mark_favorite' => 'Markeer als favoriet',
		'mark_read' => 'Markeer als gelezen',
		'navigation' => 'Navigatie',
		'navigation_help' => 'Met de <kbd>⇧ Shift</kbd> toets worden navigatieverwijzingen op feeds toegepast.<br/>Met de <kbd>Alt ⎇</kbd> toets worden navigatieverwijzingen op categorieën toegepast.',
		'navigation_no_mod_help' => 'De volgende navigatiesnelkoppelingen ondersteunen geen toetsencombinaties.',
		'next_article' => 'Spring naar volgende artikel',
		'next_unread_article' => 'Spring naar volgende ongelezene artikel',
		'non_standard' => 'Sommige toetsen (<kbd>%s</kbd>) werken wellicht niet als snelkoppelingen.',
		'normal_view' => 'Schakel naar gewoon aanzicht',
		'other_action' => 'Andere acties',
		'previous_article' => 'Spring naar vorige artikel',
		'reading_view' => 'Schakel naar leesaanzicht',
		'rss_view' => 'Open als RSS-feed',
		'see_on_website' => 'Bekijk op originale website',
		'shift_for_all_read' => '+ <kbd>Alt ⎇</kbd> om voorgaande artikelen als gelezen te markeren<br />+ <kbd>⇧ Shift</kbd> om alle artikelen als gelezen te markeren',
		'skip_next_article' => 'Volgend artikel focusen zonder openen',
		'skip_previous_article' => 'Vorig artikel focusen zonder openen',
		'title' => 'Verwijzingen',
		'toggle_aside' => 'Zijbalk schakelen',
		'toggle_media' => 'Media afspelen/pauzeren',
		'user_filter' => 'Toegang gebruikers filters',
		'user_filter_help' => 'Als er slechts één gebruikersfilter is, dan wordt die gebruikt. Anders zijn ze toegankelijk met hun nummer.',
		'views' => 'Aanzichten',
	),
	'user' => array(
		'articles_and_size' => '%s artikelen (%s)',
		'current' => 'Huidige gebruiker',
		'is_admin' => 'is beheerder',
		'users' => 'Gebruikers',
	),
);
