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
		'_' => 'Arkistointi',
		'exception' => 'Poiston poikkeukset',
		'help' => 'Lisäasetuksia on yksittäisen syötteen asetuksissa',
		'keep_favourites' => 'Älä koskaan poista suosikkeja',
		'keep_labels' => 'Älä koskaan poista merkintöjä',
		'keep_max' => 'Enimmäismäärä säilytettäviä artikkeleita syötettä kohti',
		'keep_min_by_feed' => 'Vähimmäismäärä säilytettäviä artikkeleita syötettä kohti',
		'keep_period' => 'Vanhimmat säilytettävät artikkelit',
		'keep_unreads' => 'Älä koskaan poista lukemattomia artikkeleita',
		'maintenance' => 'Ylläpito',
		'optimize' => 'Optimoi tietokanta',
		'optimize_help' => 'Voit pienentää tietokannan kokoa ajamalla toiminnon silloin tällöin',
		'policy' => 'Poistokäytäntö',
		'policy_warning' => 'Jos poistokäytäntöä ei ole valittu, kaikki artikkelit säilytetään.',
		'purge_now' => 'Poista artikkelit nyt',
		'title' => 'Arkistointi',
		'ttl' => 'Älä päivitä automaattisesti useammin kuin',
	),
	'display' => array(
		'_' => 'Näkymä',
		'article' => array(
			'authors_date' => array(
				'_' => 'Kirjoittajat ja päiväys',
				'both' => 'Ylä- ja alatunnisteessa',
				'footer' => 'Alatunnisteessa',
				'header' => 'Ylätunnisteessa',
				'none' => 'Älä näytä',
			),
			'feed_name' => array(
				'above_title' => 'Otsikon/tunnisteiden yläpuolella',
				'none' => 'Älä näytä',
				'with_authors' => 'Kirjoittajien ja päiväysten rivillä',
			),
			'feed_title' => 'Syötteen otsikko',
			'icons' => array(
				'_' => 'Artikkelin kuvakkeiden asettelu<br /><small>(vain lukunäkymä)</small>',
				'above_title' => 'Otsikon yläpuolella',
				'with_authors' => 'Kirjoittajien ja päiväysten rivillä',
			),
			'tags' => array(
				'_' => '#Tunnisteet',
				'both' => 'Ylä- ja alatunnisteessa',
				'footer' => 'Alatunnisteessa',
				'header' => 'Ylätunnisteessa',
				'none' => 'Älä näytä',
			),
			'tags_max' => array(
				'_' => 'Enimmäismäärä näytettäviä tunnisteita',
				'help' => '0 - näytä kaikki tunnisteet tiivistämättä',
			),
		),
		'darkMode' => array(
			'_' => 'Automaattinen tumma tila',
			'auto' => 'Automaattinen',
			'help' => 'Toimii vain yhteensopivissa teemoissa',
			'no' => 'Ei',
		),
		'date_format' => array(
			'_' => 'Date format',	// TODO
			'help' => 'An <a href="https://unicode-org.github.io/icu/userguide/format_parse/datetime/#date-field-symbol-table" target="_blank">ICU pattern</a> such as <kbd>yyyy-MM-dd HH:mm</kbd>, or leave blank for the default of the language. Requires the PHP <code>intl</code> extension.',	// TODO
		),
		'display_enclosures' => 'Show enclosures',	// TODO
		'headline' => array(
			'articles_header_footer' => 'Artikkelit: ylätunniste/alatunniste',
		),
		'icon' => array(
			'bottom_line' => 'Alin rivi',
			'display_authors' => 'Kirjoittajat',
			'entry' => 'Artikkelien kuvakkeet',
			'publication_date' => 'Julkaisupäivä',
			'related_tags' => 'Artikkelin tunnisteet',
			'sharing' => 'Jakaminen',
			'summary' => 'Yhteenveto',
			'top_line' => 'Ylin rivi',
		),
		'language' => 'Kieli',
		'notif_html5' => array(
			'seconds' => 'sekuntia (0 - ei taukoa)',
			'timeout' => 'Tauko HTML5-ilmoitusten välissä',
		),
		'show_nav_buttons' => 'Näytä siirtymispainikkeet',
		'show_title_unread' => 'Show number of unread articles in the title',	// TODO
		'show_unread_count' => array(
			'_' => 'Show unread counts in sidebar',	// TODO
			'all' => 'For all categories and feeds',	// TODO
			'important' => 'For important feeds only',	// TODO
			'important_locked' => 'Important feeds always show their unread count.',	// TODO
			'none' => 'Never',	// TODO
		),
		'sidebar_hidden_by_default' => 'Hide sidebar by default',	// TODO
		'theme' => array(
			'_' => 'Teema',
			'deprecated' => array(
				'_' => 'Vanhentunut',
				'description' => 'Teema ei ole enää tuettu, eikä se ole enää käytettävissä <a href="https://freshrss.github.io/FreshRSS/en/users/05_Configuration.html#theme" target="_blank">tulevissa FreshRSS-versioissa</a>',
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
		'theme_not_available' => 'Teema “%s” ei ole enää käytettävissä. Valitse toinen teema.',
		'thumbnail' => array(
			'label' => 'Pikkukuva',
			'landscape' => 'Vaakasuunta',
			'none' => 'Ei mitään',
			'portrait' => 'Pystysuunta',
			'square' => 'Neliö',
		),
		'timezone' => 'Aikavyöhyke',
		'title' => 'Näkymä',
		'website' => array(
			'full' => 'Kuvake ja nimi',
			'icon' => 'Vain kuvake',
			'label' => 'Sivusto',
			'name' => 'Vain nimi',
			'none' => 'Ei mitään',
		),
		'width' => array(
			'content' => 'Sisällön leveys',
			'large' => 'Leveä',
			'medium' => 'Keskisuuri',
			'no_limit' => 'Täysi leveys',
			'thin' => 'Kapea',
		),
	),
	'logs' => array(
		'loglist' => array(
			'level' => 'Lokien tarkkuus',
			'message' => 'Lokiviesti',
			'timestamp' => 'Aikaleima',
		),
		'pagination' => array(
			'first' => 'Ensimmäinen',
			'last' => 'Viimeinen',
			'next' => 'Seuraava',
			'previous' => 'Edellinen',
		),
	),
	'mark_read_button' => array(
		'_' => '“Merkitse kaikki luetuiksi” -painike',
		'big' => 'Iso',
		'none' => 'Ei mitään',
		'small' => 'Pieni',
	),
	'notification' => array(
		'html5_enable_notif' => 'Enable notification',	// TODO
	),
	'notification_timeout' => array(
		'bad' => array(
			'label' => 'Näytä varoituspalkki',
			'seconds' => 'sekuntia (vähintään 1)',
		),
		'good' => array(
			'label' => 'Näytä hyväksyntäpalkki',
			'seconds' => 'sekuntia (0 - ei näytetä)',
		),
	),
	'privacy' => array(
		'_' => 'Tietosuoja',
		'retrieve_extension_list' => 'Nouda laajennusluettelo',
		'send_referrer_allowlist' => 'Sites allowed to see your server address (%s)',	// TODO
	),
	'profile' => array(
		'_' => 'Profiilien hallinta',
		'api' => array(
			'_' => 'API-hallinta',
			'api_not_set' => 'API-salasanaa ei ole määritetty',
			'api_set' => 'API-salasana on määritetty',
			'check_link' => 'Tarkista API:n tila: <kbd><a href="../api/" target="_blank">%s</a></kbd>',
			'disabled' => 'API on poistettu käytöstä.',
			'documentation_link' => 'Katso lisätietoja <a href="https://freshrss.github.io/FreshRSS/en/users/06_Mobile_access.html#access-via-mobile-app" target="_blank">ohjeesta ja tunnettujen sovellusten luettelosta</a>',
			'help' => 'Katso <a href="https://freshrss.github.io/FreshRSS/en/users/06_Mobile_access.html#access-via-mobile-app" target=_blank>ohje</a>',
			'security_warning' => 'Use HTTPS. The API password is transmitted in clear text and may appear in server logs if sent via GET.',	// TODO
		),
		'change_password' => 'Vaihda salasana',
		'confirm_new_password' => 'Vahvista uusi salasana',
		'current_password' => 'Nykyinen salasana<br /><small>(web-lomakekirjautumista varten)</small>',
		'delete' => array(
			'_' => 'Tilin poisto',
			'warn' => 'Tilisi ja kaikki siihen kuuluvat tiedot poistetaan.',
		),
		'email' => 'Sähköpostiosoite',
		'new_password' => 'Uusi salasana',
		'password_api' => 'API-salasana<br /><small>(esimerkiksi kännykkäsovelluksille)</small>',
		'password_format' => 'Vähintään 7 merkkiä',
		'title' => 'Profiili',
	),
	'query' => array(
		'_' => 'Käyttäjän kyselyt',
		'create' => 'Create new user query',	// TODO
		'deprecated' => 'Kysely ei enää kelpaa. Siinä käytetty luokka tai syöte on poistettu.',
		'description' => 'Kuvaus',
		'filter' => array(
			'_' => 'Suodatin käytössä:',
			'categories' => 'Näytä luokan mukaan',
			'feeds' => 'Näytä syötteen mukaan',
			'include_article_tags_label' => 'Include article tags from feeds',	// TODO
			'include_user_labels_label' => 'Include user labels, with prefix:',	// TODO
			'order' => 'Sort by',	// TODO
			'search' => 'Lauseke',
			'shareOpml' => 'Jaa kyselyä vastaavat luokat ja syötteet OPML-muodossa',
			'shareRss' => 'Jaa HTML &amp; RSS -muodossa',
			'state' => 'Tila',
			'tags' => 'Näytä merkinnän mukaan',
			'type' => 'Laji',
		),
		'get_A' => 'Näytä kaikki syötteet, myös ne, jotka näkyvät omassa luokassaan',
		'get_Z' => 'Näytä kaikki syötteet, myös arkistoidut',
		'get_all' => 'Näytä kaikki artikkelit',
		'get_all_labels' => 'Näytä artikkelit, joissa on mikä tahansa merkintä',
		'get_category' => 'Näytä luokka “%s”',
		'get_favorite' => 'Näytä suosikkiartikkelit',
		'get_feed' => 'Näytä syöte “%s”',
		'get_important' => 'Näytä artikkelit tärkeistä syötteistä',
		'get_label' => 'Näytä artikkelit, joissa on merkintä “%s”',
		'help' => 'Lisätietoja <a href="https://freshrss.github.io/FreshRSS/en/users/user_queries.html" target="_blank">käyttäjän kyselyistä ja edelleenjakamisesta HTML/RSS/OPML-muodossa</a> on ohjeessa.',
		'image_url' => 'Kuvan URL',
		'name' => 'Nimi',
		'no_filter' => 'Ei suodatinta',
		'no_queries' => array(
			'_' => 'Käyttäjän kyselyitä ei ole vielä tallennettu.',
			'help' => 'Katso <a href="https://freshrss.github.io/FreshRSS/en/users/user_queries.html" target="_blank">ohje</a>',
		),
		'number' => 'Kysely %d',
		'order_asc' => 'Näytä vanhimmat artikkelit ensin',
		'order_desc' => 'Näytä uusimmat artikkelit ensin',
		'search' => 'Hae sanaa “%s”',
		'share' => array(
			'_' => 'Jaa kysely linkin avulla',
			'disabled' => array(
				'_' => 'poistettu käytöstä',
				'title' => 'Jakaminen',
			),
			'greader' => 'Linkki GReader JSON -muotoon jaettavaksi',
			'help' => 'Voit jakaa kyselyn muiden kanssa antamalla heille tämän linkin',
			'html' => 'Jaettava linkki HTML-sivuun',
			'opml' => 'Jaettava linkki syötteiden OPML-luetteloon',
			'rss' => 'Jaettava linkki RSS-syötteeseen',
		),
		'state_all' => 'Näytä kaikki artikkelit',
		'state_favorite' => 'Näytä suosikkiartikkelit',
		'state_not_favorite' => 'Näytä muut kuin suosikkiartikkelit',
		'state_read' => 'Näytä luetut artikkelit',
		'state_read_favorite' => 'Näytä luetut suosikkiartikkelit',
		'state_read_not_favorite' => 'Näytä luetut muut kuin suosikkiartikkelit',
		'state_unread' => 'Näytä lukemattomat artikkelit',
		'state_unread_favorite' => 'Näytä lukemattomat suosikkiartikkelit',
		'state_unread_not_favorite' => 'Näytä lukemattomat muut kuin suosikkiartikkelit',
		'title' => 'Käyttäjän kyselyt',
	),
	'reading' => array(
		'_' => 'Lukeminen',
		'after_onread' => 'Kun valitset “merkitse kaikki luetuiksi”',
		'always_show_favorites' => 'Näytä oletusarvoisesti kaikki suosikkiartikkelit',
		'apply_to_individual_feed' => 'Asetus vaikuttaa jokaiseen syötteeseen erikseen',
		'articles_per_page' => 'Artikkelien määrä sivulla',
		'auto_load_more' => 'Lataa lisää artikkeleita sivun lopussa',
		'auto_remove_article' => 'Piilota artikkelit lukemisen jälkeen',
		'confirm_enabled' => 'Pyydä vahvistusta “merkitse kaikki luetuiksi” -toiminnoille',
		'display_articles_unfolded' => 'Näytä artikkelit oletusarvoisesti kokonaan',
		'display_categories_unfolded' => 'Luokat, joiden artikkelit näytetään kokonaan',
		'headline' => array(
			'articles' => 'Artikkelit: avaa/sulje',
			'categories' => 'Vasen siirtymisvalikko: luokat',
			'mark_as_read' => 'Merkitse artikkeli luetuksi',
			'misc' => 'Sekalaista',
			'view' => 'Näkymä',
		),
		'hide_read_feeds' => 'Piilota luokat ja syötteet, joissa ei ole lukemattomia artikkeleita (ei toimi jos “Näytä kaikki artikkelit” on määritetty)',
		'img_with_lazyload' => 'Lataa kuvat <em>vain tarvittaessa</em>',
		'jump_next' => 'siirry seuraavaan lukemattomaan artikkeliin samassa näkymässä',
		'mark_updated_article_unread' => 'Merkitse päivitetyt artikkelit lukemattomiksi',
		'number_divided_when_reader' => 'Jaa kahdella lukunäkymässä.',
		'read' => array(
			'article_open_on_website' => 'kun artikkeli avataan alkuperäisellä sivustolla',
			'article_viewed' => 'kun artikkeli näytetään',
			'focus' => 'kun artikkeli valitaan (paitsi tärkeät syötteet)',
			'keep_max_n_unread' => 'Lukemattomana pidettävien artikkelien enimmäismäärä',
			'scroll' => 'vieritettäessä näkymää (paitsi tärkeät syötteet)',
			'upon_gone' => 'kun artikkeli ei ole enää alkuperäisessä uutissyötteessä',
			'upon_reception' => 'kun artikkeli on vastaanotettu',
			'when' => 'Merkitse artikkeli luetuksi…',
			'when_same_guid_in_category' => 'if an identical GUID already exists in the top <i>n</i> newest articles of the category',	// TODO
			'when_same_title_in_category' => 'jos jollakin luokan <i>n</i> uusimmalla artikkelilla on sama otsikko',
			'when_same_title_in_feed' => 'jos jollakin syötteen <i>n</i> uusimmalla artikkelilla on sama otsikko',
		),
		'show' => array(
			'_' => 'Näytettävät artikkelit',
			'active_category' => 'Käytössä oleva luokka',
			'adaptive' => 'Näytä lukemattomat (jos on, muutoin kaikki artikkelit)',
			'all_articles' => 'Näytä kaikki artikkelit',
			'all_categories' => 'Kaikki luokat',
			'no_category' => 'Ei luokkaa',
			'remember_categories' => 'Muista avoinna olevat luokat',
			'unread' => 'Näytä vain lukemattomat',
			'unread_or_favorite' => 'Näytä lukemattomat ja suosikit',
		),
		'show_fav_unread_help' => 'Koskee myös merkintöjä',
		'sides_close_article' => 'Artikkeli sulkeutuu napsauttamalla sen ulkopuolelle',
		'star' => array(
			'when' => 'Merkitse artikkeli suosikiksi…',
		),
		'sticky_post' => 'Kiinnitä artikkeli ylimmäksi avattaessa',
		'sticky_sort' => 'Säilytä manuaalinen lajittelujärjestys navigoinnin aikana',	// DIRTY - Keep custom sort order during navigation
		'sticky_sort_help' => 'Määrittää, pysyykö viimeisin manuaalinen lajittelu käytössä vai käyttääkö jokainen luokka tai syöte aina omaa oletus- tai yleisasetustaan.',	// DIRTY - Determines whether the last custom sort order is kept active or whether each category or feed always uses its own default or global setting.
		'title' => 'Lukeminen',
		'title_opens_website' => 'Clicking on the article title opens it on its original website',	// TODO
		'view' => array(
			'default' => 'Oletusnäkymä',
			'global' => 'Yleinen näkymä',
			'normal' => 'Tavallinen näkymä',
			'reader' => 'Lukunäkymä',
		),
	),
	'sharing' => array(
		'_' => 'Jakaminen',
		'add' => 'Lisää jakamistapa',
		'bluesky' => 'Bluesky',	// IGNORE
		'deprecated' => 'Tämä palvelu on vanhentunut, ja se poistetaan FreshRSS-sovelluksen <a href="https://freshrss.github.io/FreshRSS/en/users/08_sharing_services.html" title="Lisätietoja ohjeissa" target="_blank">tulevasta versiosta</a>.',
		'diaspora' => 'Diaspora*',	// IGNORE
		'email' => 'Sähköposti',
		'facebook' => 'Facebook',	// IGNORE
		'more_information' => 'Lisätietoja',
		'print' => 'Tulostus',
		'raindrop' => 'Raindrop.io',	// IGNORE
		'remove' => 'Poista jakamistapa',
		'shaarli' => 'Shaarli',	// IGNORE
		'share_name' => 'Näytettävä jakamistavan nimi',
		'share_url' => 'Käytettävä jakamistavan URL-osoite',
		'title' => 'Jakaminen',
		'twitter' => 'X (Twitter)',	// IGNORE
		'wallabag' => 'wallabag',	// IGNORE
	),
	'shortcut' => array(
		'_' => 'Pikanäppäimet',
		'article_action' => 'Artikkelitoiminnot',
		'auto_share' => 'Jaa',
		'auto_share_help' => 'Jos jakamistapoja on vain yksi, sitä käytetään automaattisesti. Muussa tapauksessa jakamistavan voi valita numerolla.',
		'close_menus' => 'Sulje valikot',
		'collapse_article' => 'Sulje',
		'first_article' => 'Avaa ensimmäinen artikkeli',
		'focus_search' => 'Siirry hakukenttään',
		'global_view' => 'Vaihda yleiseen näkymään',
		'help' => 'Avaa ohje',
		'javascript' => 'Pikanäppäinten käyttö vaatii JavaScriptin',
		'last_article' => 'Avaa viimeinen artikkeli',
		'load_more' => 'Lataa lisää artikkeleita',
		'mark_favorite' => 'Suosikki / Ei suosikki',
		'mark_read' => 'Luettu / Lukematon',
		'navigation' => 'Siirtyminen',
		'navigation_help' => 'Kun <kbd>⇧ Shift</kbd> -näppäin on painettuna, siirtymisen pikanäppäimet koskevat syötteitä.<br/>Kun <kbd>Alt ⎇</kbd> -näppäin on painettuna, siirtymisen pikanäppäimet koskevat luokkia.',
		'navigation_no_mod_help' => 'Seuraavat siirtymisen pikanäppäimet eivät tue Shift/Alt-näppäintoimintoa.',
		'next_article' => 'Avaa seuraava artikkeli',
		'next_unread_article' => 'Avaa seuraava lukematon artikkeli',
		'non_standard' => 'Jotkin näppäimet (<kbd>%s</kbd>) eivät ehkä toimi pikanäppäiminä.',
		'normal_view' => 'Vaihda normaaliin näkymään',
		'other_action' => 'Muut toiminnot',
		'previous_article' => 'Avaa edellinen artikkeli',
		'reading_view' => 'Vaihda lukunäkymään',
		'rss_view' => 'Avaa RSS-syötteenä',
		'see_on_website' => 'Avaa alkuperäiseen sivustoon',
		'shift_for_all_read' => '+ <kbd>Alt ⎇</kbd> - merkitse edelliset artikkelit luetuiksi<br />+ <kbd>⇧ Shift</kbd> - merkitse kaikki artikkelit luetuiksi',
		'skip_next_article' => 'Siirry seuraavaan, mutta älä avaa',
		'skip_previous_article' => 'Siirry edelliseen, mutta älä avaa',
		'title' => 'Pikanäppäimet',
		'toggle_aside' => 'Toggle sidebar',	// TODO
		'toggle_media' => 'Toista/keskeytä media',
		'user_filter' => 'Siirry käyttäjän kyselyihin',
		'user_filter_help' => 'Jos kyselyitä on vain yksi, sitä käytetään automaattisesti. Muussa tapauksessa kyselyn voi valita numerolla.',
		'views' => 'Näkymät',
	),
	'user' => array(
		'articles_and_size' => '%s artikkelia (%s)',
		'current' => 'Nykyinen käyttäjä',
		'is_admin' => 'on pääkäyttäjä',
		'users' => 'Käyttäjät',
	),
);
