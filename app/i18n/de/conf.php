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
		'_' => 'Archivierung',
		'exception' => 'Bereinigungsausnahme',
		'help' => 'Weitere Optionen sind in den Einstellungen der individuellen Feeds verfügbar.',
		'keep_favourites' => 'Favoriten niemals löschen',
		'keep_labels' => 'Artikel mit Label niemals löschen',
		'keep_max' => 'Maximale Anzahl an Artikeln, die pro Feed behalten werden',
		'keep_min_by_feed' => 'Minimale Anzahl an Artikeln, die pro Feed behalten werden',
		'keep_period' => 'Maximales Alter der zu behaltenden Artikel',
		'keep_unreads' => 'Ungelesene Artikel niemals löschen',
		'maintenance' => 'Wartung',
		'optimize' => 'Datenbank optimieren',
		'optimize_help' => 'Sollte gelegentlich durchgeführt werden, um die Größe der Datenbank zu reduzieren.',
		'policy' => 'Bereinigungsrichtlinien',
		'policy_warning' => 'Ohne Bereinigungsrichtlinien werden alle Artikel behalten',
		'purge_now' => 'Jetzt bereinigen',
		'title' => 'Archivierung',
		'ttl' => 'Automatisch aktualisieren nicht öfter als',
	),
	'display' => array(
		'_' => 'Anzeige',
		'article' => array(
			'authors_date' => array(
				'_' => 'Autoren und Datum',
				'both' => 'In Kopf- und Fußzeile',
				'footer' => 'In Fußzeile',
				'header' => 'In Kopfzeile',
				'none' => 'Nicht anzeigen',
			),
			'feed_name' => array(
				'above_title' => 'Oberhalb der Überschrift und Tags',
				'none' => 'Nicht anzeigen',
				'with_authors' => 'In der Zeile mit Autoren und Datum',
			),
			'feed_title' => 'Feed-Titel',
			'icons' => array(
				'_' => 'Artikel-Icon-Position<br /><small>(Nur in der Lese-Ansicht)</small>',
				'above_title' => 'Über dem Titel',
				'with_authors' => 'In der Autoren- und Datumszeile',
			),
			'tags' => array(
				'_' => 'Tags',	// IGNORE
				'both' => 'In Kopf- und Fußzeile',
				'footer' => 'In Fußzeile',
				'header' => 'In Kopfzeile',
				'none' => 'Nicht anzeigen',
			),
			'tags_max' => array(
				'_' => 'Max. Anzahl angezeigter Tags',
				'help' => '0 bedeutet, dass alle Tags angezeigt und nicht eingeklappt werden',
			),
		),
		'darkMode' => array(
			'_' => 'Automatischer Dunkel-Modus',
			'auto' => 'Automatisch',
			'help' => 'Nur für kompatible Themes',
			'no' => 'Nein',
		),
		'date_format' => array(
			'_' => 'Date format',	// TODO
			'help' => 'An <a href="https://unicode-org.github.io/icu/userguide/format_parse/datetime/#date-field-symbol-table" target="_blank">ICU pattern</a> such as <kbd>yyyy-MM-dd HH:mm</kbd>, or leave blank for the default of the language. Requires the PHP <code>intl</code> extension.',	// TODO
		),
		'display_enclosures' => 'Anhänge anzeigen',
		'headline' => array(
			'articles_header_footer' => 'Artikel: Kopf- und Fußzeile',
		),
		'icon' => array(
			'bottom_line' => 'Fußzeile',
			'display_authors' => 'Autoren',
			'entry' => 'Artikel-Icon',
			'publication_date' => 'Datum der Veröffentlichung',
			'related_tags' => 'Tags',
			'sharing' => 'Teilen',
			'summary' => 'Zusammenfassung',
			'top_line' => 'Kopfzeile',
		),
		'language' => 'Sprache',
		'notif_html5' => array(
			'seconds' => 'Sekunden (0 bedeutet keine Zeitüberschreitung)',
			'timeout' => 'Zeitüberschreitung für HTML5-Benachrichtigung',
		),
		'show_nav_buttons' => 'Navigationsschaltflächen anzeigen',
		'show_title_unread' => 'Anzahl ungelesener Artikel im Titel anzeigen',
		'show_unread_count' => array(
			'_' => 'Zeige Anzahl ungelesener Artikel in der Seitenleiste',
			'all' => 'Für alle Kategorien und Feeds',
			'important' => 'Nur für Wichtige Feeds',
			'important_locked' => 'Bei Wichtige Feeds immer anzeigen.',
			'none' => 'Nicht anzeigen',
		),
		'sidebar_hidden_by_default' => 'Seitenleiste standardmäßig ausblenden',
		'theme' => array(
			'_' => 'Layout',
			'deprecated' => array(
				'_' => 'Veraltet',
				'description' => 'Dieses Layout wird nicht mehr unterstützt und wird in einer <a href="https://freshrss.github.io/FreshRSS/en/users/05_Configuration.html#theme" target="_blank">zukünftigen Version von FreshRSS</a> nicht mehr verfügbar sein.',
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
		'theme_not_available' => 'Das Erscheinungsbild „%s“ ist nicht mehr verfügbar. Bitte ein anderes auswählen.',
		'thumbnail' => array(
			'label' => 'Vorschaubild',
			'landscape' => 'Querformat',
			'none' => 'Keins',
			'portrait' => 'Hochformat',
			'square' => 'Quadrat',
		),
		'timezone' => 'Zeitzone',
		'title' => 'Anzeige',
		'website' => array(
			'full' => 'Icon und Name',
			'icon' => 'Nur Icon',
			'label' => 'Website',	// IGNORE
			'name' => 'Nur Name',
			'none' => 'Keine',
		),
		'width' => array(
			'content' => 'Inhaltsbreite',
			'large' => 'Groß',
			'medium' => 'Mittel',
			'no_limit' => 'Volle Breite',
			'thin' => 'Klein',
		),
	),
	'logs' => array(
		'loglist' => array(
			'level' => 'Protokollstufe',
			'message' => 'Protokollnachricht',
			'timestamp' => 'Zeitstempel',
		),
		'pagination' => array(
			'first' => 'Erste Seite',
			'last' => 'Letzte Seite',
			'next' => 'Nächste Seite',
			'previous' => 'Vorherige Seite',
		),
	),
	'mark_read_button' => array(
		'_' => 'Schaltfläche „Alle als gelesen markieren“',
		'big' => 'Groß',
		'none' => 'Keiner',
		'small' => 'Klein',
	),
	'notification' => array(
		'html5_enable_notif' => 'Benachrichtigungen aktivieren',
	),
	'notification_timeout' => array(
		'bad' => array(
			'label' => 'Warnhinweis anzeigen',
			'seconds' => 'Sekunden (mind. 1)',
		),
		'good' => array(
			'label' => 'Bestätigungshinweis anzeigen',
			'seconds' => 'Sekunden (0 = wird nicht angezeigt)',
		),
	),
	'privacy' => array(
		'_' => 'Privatsphäre',
		'retrieve_extension_list' => 'Erweiterungsliste abrufen',
		'send_referrer_allowlist' => 'Websites, die Ihre Serveradresse sehen dürfen (%s)',
	),
	'profile' => array(
		'_' => 'Profilverwaltung',
		'api' => array(
			'_' => 'API-Zugriff',
			'api_not_set' => 'API-Passwort ist nicht gesetzt',
			'api_set' => 'API-Passwort ist gesetzt',
			'check_link' => 'API-Status prüfen: <kbd><a href="../api/" target="_blank">%s</a></kbd>',
			'disabled' => 'Der API-Zugriff ist deaktiviert.',
			'documentation_link' => 'Siehe die <a href="https://freshrss.github.io/FreshRSS/en/users/06_Mobile_access.html#access-via-mobile-app" target="_blank">Dokumentation und die Liste der bekannten Apps</a>',
			'help' => 'Siehe <a href="https://freshrss.github.io/FreshRSS/en/users/06_Mobile_access.html#access-via-mobile-app" target=_blank>Dokumentation</a>',
			'security_warning' => 'Verwenden Sie HTTPS. Das API-Passwort wird im Klartext übertragen und kann in Server-Logs erscheinen, wenn es per GET gesendet wird.',
		),
		'change_password' => 'Passwort ändern',
		'confirm_new_password' => 'Neues Passwort bestätigen',
		'current_password' => 'Aktuelles Passwort<br /><small>(für die Web-Formular-Anmeldemethode)</small>',
		'delete' => array(
			'_' => 'Accountlöschung',
			'warn' => 'Dieser Account und alle zugehörigen Daten werden gelöscht.',
		),
		'email' => 'E-Mail-Adresse',
		'new_password' => 'Neues Passwort',
		'password_api' => 'API-Passwort<br /><small>(z.B. für mobile Anwendungen)</small>',
		'password_format' => 'mindestens 7 Zeichen',
		'title' => 'Profil',
	),
	'query' => array(
		'_' => 'Benutzerabfragen',
		'create' => 'Neue Benutzerabfrage erstellen',
		'deprecated' => 'Diese Abfrage ist nicht länger gültig. Die referenzierte Kategorie oder der Feed ist gelöscht worden.',
		'description' => 'Beschreibung',
		'filter' => array(
			'_' => 'Angewendeter Filter:',
			'categories' => 'Nach Kategorie filtern',
			'feeds' => 'Nach Feed filtern',
			'include_article_tags_label' => 'Artikel-Tags aus den Feeds berücksichtigen',
			'include_user_labels_label' => 'Eigene Labels berücksichtigen, mit Präfix:',
			'order' => 'Sortieren nach',
			'search' => 'Suchbegriff',
			'shareOpml' => 'Teilen via OPML mit zugehörigen Kategorien und Feeds aktivieren',
			'shareRss' => 'Teilen via HTML &amp; RSS aktivieren',
			'state' => 'Eigenschaft',
			'tags' => 'Nach Labels filtern',
			'type' => 'Filter-Typ',
		),
		'get_A' => 'Alle Feeds anzeigen, auch die in ihrer Kategorie angezeigten',
		'get_Z' => 'Alle Feeds anzeigen, auch archivierte',
		'get_all' => 'Alle Artikel anzeigen',
		'get_all_labels' => 'Alle Artikel mit beliebigem Label anzeigen',
		'get_category' => 'Kategorie „%s“ anzeigen',
		'get_favorite' => 'Favoriten-Artikel anzeigen',
		'get_feed' => 'Feed „%s“ anzeigen',
		'get_important' => 'Alle Artikel aus „Wichtige Feeds“ anzeigen',
		'get_label' => 'Artikel mit dem Label “%s” anzeigen',
		'help' => 'Siehe die <a href="https://freshrss.github.io/FreshRSS/en/users/user_queries.html" target="_blank">Dokumentation für Benutzerabfragen und Teilen via HTML / RSS / OPML</a>.',
		'image_url' => 'Bild-URL',
		'name' => 'Name',	// IGNORE
		'no_filter' => 'Kein Filter',
		'no_queries' => array(
			'_' => 'Noch keine Benutzerabfragen gespeichert.',
			'help' => 'Siehe <a href="https://freshrss.github.io/FreshRSS/en/users/user_queries.html" target="_blank">Dokumentation</a>',
		),
		'number' => 'Abfrage Nr. %d',
		'order_asc' => 'Älteste Artikel zuerst anzeigen',
		'order_desc' => 'Neueste Artikel zuerst anzeigen',
		'search' => 'Suche nach „%s“',
		'share' => array(
			'_' => 'Diese Benutzerabfrage per Link teilen',
			'disabled' => array(
				'_' => 'deaktiviert',
				'title' => 'Teilen',
			),
			'greader' => 'Freigabelink zum GReader-JSON',
			'help' => 'Diesen Link weitergeben, wenn Sie diese Abfrage teilen möchten',
			'html' => 'Freigabelink zur HTML-Seite',
			'opml' => 'Freigabelink zur OPML-Liste der Feeds',
			'rss' => 'Freigabelink zum RSS-Feed',
		),
		'state_all' => 'Alle Artikel anzeigen',
		'state_favorite' => 'Favoritenartikel anzeigen',
		'state_not_favorite' => 'Keine Favoritenartikel anzeigen',
		'state_read' => 'Gelesene Artikel anzeigen',
		'state_read_favorite' => 'Gelesene Favoritenartikel anzeigen',
		'state_read_not_favorite' => 'Gelesene ohne Favoritenartikel anzeigen',
		'state_unread' => 'Ungelesene Artikel anzeigen',
		'state_unread_favorite' => 'Ungelesene Favoritenartikel anzeigen',
		'state_unread_not_favorite' => 'Ungelesene ohne Favoritenartikel anzeigen',
		'title' => 'Benutzerabfragen',
	),
	'reading' => array(
		'_' => 'Lesen',
		'after_onread' => 'Nach „Alle als gelesen markieren“,',
		'always_show_favorites' => 'Favoriten immer anzeigen',
		'apply_to_individual_feed' => 'Betrifft die Feeds einzeln.',
		'articles_per_page' => 'Anzahl der Artikel pro Seite',
		'auto_load_more' => 'Die nächsten Artikel am Seitenende laden',
		'auto_remove_article' => 'Artikel nach dem Lesen verstecken',
		'confirm_enabled' => 'Bei der Aktion „Alle als gelesen markieren“ einen Bestätigungsdialog anzeigen',
		'display_articles_unfolded' => 'Artikel standardmäßig ausgeklappt zeigen',
		'display_categories_unfolded' => 'Ausgeklappte Kategorien',
		'headline' => array(
			'articles' => 'Artikel: Öffnen/Schließen',
			'categories' => 'Linke Navigation: Kategorien',
			'mark_as_read' => 'Artikel als gelesen markieren',
			'misc' => 'Sonstiges',
			'view' => 'Ansicht',
		),
		'hide_read_feeds' => 'Kategorien & Feeds ohne ungelesene Artikel verstecken (funktioniert nicht mit der Einstellung „Alle Artikel zeigen“)',
		'img_with_lazyload' => '<em>Lazy Load</em> zum Laden von Bildern verwenden',
		'jump_next' => 'zum nächsten ungelesenen Nachbarelement springen',
		'mark_updated_article_unread' => 'Aktualisierte Artikel als ungelesen markieren',
		'number_divided_when_reader' => 'Geteilt durch 2 in der Lese-Ansicht.',
		'read' => array(
			'article_open_on_website' => 'wenn der Artikel auf der Original-Website geöffnet wird',
			'article_viewed' => 'wenn der Artikel angesehen wird',
			'focus' => 'wenn ausgewählt (außer für „Wichtige Feeds“)',
			'keep_max_n_unread' => 'Max. Anzahl von ungelesenen Artikeln',
			'scroll' => 'beim Scrollen oder Überspringen (außer für „Wichtige Feeds“)',
			'upon_gone' => 'wenn der Artikel nicht mehr im Feed enthalten ist',
			'upon_reception' => 'beim Empfang des Artikels',
			'when' => 'Artikel als gelesen markieren…',
			'when_same_guid_in_category' => 'wenn bereits eine identische GUID unter den <i>n</i> neuesten Artikeln der Kategorie vorhanden ist',
			'when_same_title_in_category' => 'falls der identische Titel bereits in den <i>n</i> neuesten Artikeln der Kategorie vorhanden ist.',
			'when_same_title_in_feed' => 'falls der identische Titel bereits in den <i>n</i> neuesten Artikeln des Feeds vorhanden ist.',
		),
		'show' => array(
			'_' => 'Anzuzeigende Artikel',
			'active_category' => 'Aktive Kategorie',
			'adaptive' => 'Ungelesene Artikel anzeigen, falls vorhanden, sonst alle Artikel',
			'all_articles' => 'Alle Artikel zeigen',
			'all_categories' => 'Alle Kategorien',
			'no_category' => 'Keine Kategorie',
			'remember_categories' => 'Geöffnete Kategorien merken',
			'unread' => 'Ungelesene zeigen',
			'unread_or_favorite' => 'Ungelesene Artikel und Favoriten anzeigen',
		),
		'show_fav_unread_help' => 'Auch auf Labels anwenden',
		'sides_close_article' => 'Klick außerhalb des Artikel-Textes schließt den Artikel',
		'star' => array(
			'when' => 'Artikel als Favorit markieren…',
		),
		'sticky_post' => 'Wenn geöffnet, den Artikel ganz oben anheften',
		'sticky_sort' => 'Manuelle Sortierung bei der Navigation beibehalten',
		'sticky_sort_help' => 'Legt fest, ob die letzte manuelle Sortierung aktiv bleibt oder ob jede Kategorie bzw. jeder Feed immer die eigene Standard- oder globale Einstellung verwendet.',
		'title' => 'Lesen',
		'title_opens_website' => 'Klick auf den Artikel-Titel öffnet dessen Website',
		'view' => array(
			'default' => 'Standard-Ansicht',
			'global' => 'Globale Ansicht',
			'normal' => 'Normale Ansicht',
			'reader' => 'Lese-Ansicht',
		),
	),
	'sharing' => array(
		'_' => 'Teilen',
		'add' => 'Einen Freigabedienst hinzufügen',
		'bluesky' => 'Bluesky',	// IGNORE
		'deprecated' => 'Dieser Dienst ist veraltet und wird in einer <a href="https://freshrss.github.io/FreshRSS/en/users/08_sharing_services.html" title="Open documentation for more information" target="_blank">zukünftigen FreshRSS-Version</a> entfernt.',
		'diaspora' => 'Diaspora*',	// IGNORE
		'email' => 'E-Mail',
		'facebook' => 'Facebook',	// IGNORE
		'more_information' => 'Weitere Informationen',
		'print' => 'Drucken',
		'raindrop' => 'Raindrop.io',	// IGNORE
		'remove' => 'Freigabedienst entfernen',
		'shaarli' => 'Shaarli',	// IGNORE
		'share_name' => 'Anzuzeigender Freigabename',
		'share_url' => 'Zu verwendende Freigabe-URL',
		'title' => 'Teilen',
		'twitter' => 'X (Twitter)',	// IGNORE
		'wallabag' => 'wallabag',	// IGNORE
	),
	'shortcut' => array(
		'_' => 'Tastenkombination',
		'article_action' => 'Artikel',
		'auto_share' => 'Teilen',
		'auto_share_help' => 'Wenn es nur eine Option zum Teilen gibt, wird diese verwendet. Ansonsten sind die Optionen über ihre Nummer erreichbar.',
		'close_menus' => 'Menüs schließen',
		'collapse_article' => 'Einklappen',
		'first_article' => 'Zum ersten Artikel springen',
		'focus_search' => 'Auf das Suchfeld zugreifen',
		'global_view' => 'Zur globalen Ansicht wechseln',
		'help' => 'Dokumentation anzeigen',
		'javascript' => 'JavaScript muss aktiviert sein, um Tastaturkürzel benutzen zu können',
		'last_article' => 'Zum letzten Artikel springen',
		'load_more' => 'Weitere Artikel laden',
		'mark_favorite' => 'Favoriten-Status umschalten',
		'mark_read' => 'Als (un-)gelesen markieren',
		'navigation' => 'Navigation',	// IGNORE
		'navigation_help' => 'Mit der <kbd>⇧ Umschalttaste</kbd> finden die Tastenkombinationen auf Feeds Anwendung.<br/>Mit der <kbd>Alt ⎇</kbd>-Taste finden die Tastenkombinationen auf Kategorien Anwendung.',
		'navigation_no_mod_help' => 'Die folgenden Navigationsverknüpfungen unterstützen keine Modifikatoren.',
		'next_article' => 'Zum nächsten Artikel springen',
		'next_unread_article' => 'Zum nächsten ungelesenen Artikel springen',
		'non_standard' => 'Einige Tasten (<kbd>%s</kbd>) können nicht als Tastenkürzel verwendet werden.',
		'normal_view' => 'Zur normalen Ansicht wechseln',
		'other_action' => 'Andere Aktionen',
		'previous_article' => 'Zum vorherigen Artikel springen',
		'reading_view' => 'Zur Lese-Ansicht wechseln',
		'rss_view' => 'Als RSS-Feed öffnen',
		'see_on_website' => 'Auf der Original-Website ansehen',
		'shift_for_all_read' => '+ <kbd>Alt ⎇</kbd> um vorherige Artikel als gelesen zu markieren<br />+ <kbd>⇧ Shift</kbd> um alle Artikel als gelesen zu markieren',
		'skip_next_article' => 'Zum nächsten springen, ohne zu öffnen',
		'skip_previous_article' => 'Zum vorherigen springen, ohne zu öffnen',
		'title' => 'Tastenkombination',
		'toggle_aside' => 'Seitenleiste an/aus',
		'toggle_media' => 'Medien abspielen/anhalten',
		'user_filter' => 'Zu Benutzerabfragen wechseln',
		'user_filter_help' => 'Wenn es nur eine Benutzerabfrage gibt, wird diese verwendet. Ansonsten sind die Abfragen über ihre Nummer erreichbar.',
		'views' => 'Ansichten',
	),
	'user' => array(
		'articles_and_size' => '%s Artikel (%s)',
		'current' => 'Aktueller Benutzer',
		'is_admin' => 'ist Administrator',
		'users' => 'Benutzer',
	),
);
