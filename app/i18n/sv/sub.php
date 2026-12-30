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
	'api' => array(
		'documentation' => 'Kopiera följande URL för att använda den i ett externt verktyg.',
		'title' => 'API',	// IGNORE
	),
	'bookmarklet' => array(
		'documentation' => 'Dra den här knappen till bokmärkesfältet eller högerklicka på den och välj ”Bokmärk den här länken”. Klicka sedan på knappen ”Prenumerera” på valfri sida du vill prenumerera på.',
		'label' => 'Prenumerera',
		'title' => 'Bookmarklet',	// IGNORE
	),
	'category' => array(
		'_' => 'Kategori',
		'add' => 'Lägg till en kategori',
		'archiving' => 'Arkivering',
		'dynamic_opml' => array(
			'_' => 'Dynamisk OPML',
			'help' => 'Ange URL:en till en <a href="https://opml.org/" target="_blank">OPML-fil</a> för att dynamiskt fylla den här kategorin med flöden',
		),
		'empty' => 'Tom kategori',
		'error' => 'Den här dynamiska OPML-kategorin har stött på ett problem. Kontrollera att OPML-URL:en fortfarande går att nå och att max antal flöden per användare inte har överskridits.',
		'expand' => 'Fäll ut kategori',
		'information' => 'Information',	// IGNORE
		'open' => 'Öppna kategori',
		'opml_url' => 'OPML-URL',
		'position' => 'Visningsposition',
		'position_help' => 'För att styra kategoriernas sorteringsordning',
		'title' => 'Titel',
	),
	'feed' => array(
		'accept_cookies' => 'Acceptera kakor',
		'accept_cookies_help' => 'Tillåt flödesservern att sätta kakor (lagras endast i minnet under själva begäran)',
		'add' => 'Lägg till ett flöde',
		'advanced' => 'Avancerat',
		'archiving' => 'Arkivering',
		'auth' => array(
			'configuration' => 'Inloggning',
			'help' => 'Ger åtkomst till HTTP-skyddade RSS-flöden',
			'http' => 'HTTP-autentisering',
			'password' => 'HTTP-lösenord',
			'username' => 'HTTP-användarnamn',
		),
		'change_favicon' => 'Ändra…',
		'clear_cache' => 'Rensa alltid cachen',
		'content_action' => array(
			'_' => 'Innehållsåtgärd vid hämtning av artikelinnehåll',
			'append' => 'Lägg till efter befintligt innehåll',
			'prepend' => 'Lägg till före befintligt innehåll',
			'replace' => 'Ersätt befintligt innehåll',
		),
		'content_retrieval' => 'Innehållshämtning',
		'css_cookie' => 'Använd kakor vid hämtning av artikelinnehåll',
		'css_cookie_help' => 'Exempel: <kbd>foo=bar; gdpr_consent=true; cookie=value</kbd>',
		'css_help' => 'Hämtar fullständigt innehåll för avkortade RSS-flöden (observera att detta tar längre tid!)',
		'css_path' => 'CSS-selektor för artiklar på ursprunglig webbplats',
		'css_path_filter' => array(
			'_' => 'CSS-selektor för element som ska tas bort',
			'help' => 'En CSS-selektor kan vara en lista som: <kbd>footer, aside, p[data-sanitized-class~="menu"]</kbd>',
		),
		'description' => 'Beskrivning',
		'empty' => 'Det här flödet är tomt. Kontrollera att det fortfarande underhålls.',
		'error' => 'Det här flödet har stött på ett problem. Om problemet kvarstår, kontrollera att flödet fortfarande går att nå.',
		'export-as-opml' => array(
			'download' => 'Ladda ner',
			'help' => 'XML-fil (delmängd av data. <a href="https://freshrss.github.io/FreshRSS/en/developers/OPML.html" target="_blank">Se dokumentationen</a>)',
			'label' => 'Exportera som OPML',
		),
		'ext_favicon' => 'Ställs in automatiskt',
		'favicon_changed_by_ext' => 'Ikonen har ställts in av tillägget <b>%s</b>.',
		'filteractions' => array(
			'_' => 'Filteråtgärder',
			'help' => 'Skriv ett sökfilter per rad. För operatorer, <a href="https://freshrss.github.io/FreshRSS/en/users/10_filter.html#with-the-search-field" target="_blank">se dokumentationen</a>.',
			'view_filter' => 'Förhandsgranska filter på befintliga artiklar (nytt fönster)',
		),
		'global_hint' => 'Använd <a href="%s">den globala vyn</a> för att se hur många artiklar i varje flöde som matchar ett tillstånd eller sökuttryck',
		'http_headers' => 'HTTP-huvuden',
		'http_headers_help' => 'Huvuden avgränsas med radbrytning, och namn och värde för ett huvud avgränsas med kolon (t.ex.: <kbd><code>Accept: application/atom+xml<br />Authorization: Bearer some-token</code></kbd>).',
		'icon' => 'Ikon',
		'information' => 'Information',	// IGNORE
		'keep_adding_feed' => 'Lägg sedan till fler flöden',
		'keep_min' => 'Minsta antal artiklar att behålla',
		'kind' => array(
			'_' => 'Typ av flödeskälla',
			'html_json' => array(
				'_' => 'HTML + XPath + JSON-punktnotation (JSON i HTML)',
				'xpath' => array(
					'_' => 'XPath för JSON i HTML',
					'help' => 'Exempel: <code>normalize-space(//script[@type="application/json"])</code> (ett enda JSON-objekt)<br />eller: <code>//script[@type="application/ld+json"]</code> (ett JSON-objekt per artikel)',
				),
			),
			'html_xpath' => array(
				'_' => 'HTML + XPath (webbskrapning)',
				'feed_title' => array(
					'_' => 'flödestitel',
					'help' => 'Exempel: <code>//title</code> eller en statisk sträng: <code>"Mitt anpassade flöde"</code>',
				),
				'help' => '<dfn><a href="https://www.w3.org/TR/xpath-10/" target="_blank">XPath 1.0</a></dfn> är ett standardiserat frågespråk för avancerade användare som FreshRSS stöder för webbskrapning.',
				'item' => array(
					'_' => 'hitta <strong>nyhetsartiklar</strong><br /><small>(viktigast)</small>',
					'help' => 'Exempel: <code>//div[@class="news-item"]</code>',
				),
				'item_author' => array(
					'_' => 'artikelns författare',
					'help' => 'Kan även vara en statisk sträng. Exempel: <code>"Anonym"</code>',
				),
				'item_categories' => 'artikelns taggar',
				'item_content' => array(
					'_' => 'artikelns innehåll',
					'help' => 'Exempel för att hämta hela artikeln: <code>.</code>',
				),
				'item_thumbnail' => array(
					'_' => 'artikelns miniatyrbild',
					'help' => 'Exempel: <code>descendant::img/@src</code>',
				),
				'item_timeFormat' => array(
					'_' => 'Anpassat datum-/tidsformat',
					'help' => 'Valfritt. Ett format som stöds av <a href="https://www.php.net/datetime.createfromformat" target="_blank"><code>DateTime::createFromFormat()</code></a>, till exempel <code>d-m-Y H:i:s</code>',
				),
				'item_timeLanguage' => array(
					'_' => 'Date language',	// TODO
					'help' => 'Optional. Language code such as <code>de</code>, to parse dates such as <code>12. März 2026</code>. The custom date/time format must then be an <a href="https://unicode-org.github.io/icu/userguide/format_parse/datetime/#date-field-symbol-table" target="_blank">ICU pattern</a> with day, month and year such as <code>d. MMMM y</code>, or be left empty to use the long date format of the language.',	// TODO
				),
				'item_timestamp' => array(
					'_' => 'artikelns datum',
					'help' => 'Resultatet tolkas av <a href="https://www.php.net/strtotime" target="_blank"><code>strtotime()</code></a>',
				),
				'item_title' => array(
					'_' => 'artikelns titel',
					'help' => 'Använd särskilt <a href="https://developer.mozilla.org/docs/Web/XML/XPath/Reference/Axes" target="_blank">XPath-axeln</a> <code>descendant::</code>, till exempel <code>descendant::h2</code>',
				),
				'item_uid' => array(
					'_' => 'artikelns unika ID',
					'help' => 'Valfritt. Exempel: <code>descendant::div/@data-uri</code>',
				),
				'item_uri' => array(
					'_' => 'artikelns länk (URL)',
					'help' => 'Exempel: <code>descendant::a/@href</code>',
				),
				'relative' => 'XPath (relativt artikeln) för:',
				'xpath' => 'XPath för:',
			),
			'json_dotnotation' => array(
				'_' => 'JSON (punktnotation)',
				'feed_title' => array(
					'_' => 'flödestitel',
					'help' => 'Exempel: <code>meta.title</code> eller en statisk sträng: <code>"Mitt anpassade flöde"</code>',
				),
				'help' => 'JSON-punktnotation använder punkter mellan objekt och hakparenteser för listor (t.ex. <code>data.items[0].title</code>)',
				'item' => array(
					'_' => 'hitta <strong>nyhetsartiklar</strong><br /><small>(viktigast)</small>',
					'help' => 'JSON-sökväg till listan som innehåller artiklarna, t.ex. <code>$</code> eller <code>newsItems</code>',
				),
				'item_author' => 'artikelns författare',
				'item_categories' => 'artikelns taggar',
				'item_content' => array(
					'_' => 'artikelns innehåll',
					'help' => 'Nyckel där innehållet finns, t.ex. <code>content</code>',
				),
				'item_thumbnail' => array(
					'_' => 'artikelns miniatyrbild',
					'help' => 'Exempel: <code>image</code>',
				),
				'item_timeFormat' => array(
					'_' => 'Anpassat datum-/tidsformat',
					'help' => 'Valfritt. Ett format som stöds av <a href="https://www.php.net/datetime.createfromformat" target="_blank"><code>DateTime::createFromFormat()</code></a>, till exempel <code>d-m-Y H:i:s</code>',
				),
				'item_timestamp' => array(
					'_' => 'artikelns datum',
					'help' => 'Resultatet tolkas av <a href="https://www.php.net/strtotime" target="_blank"><code>strtotime()</code></a>',
				),
				'item_title' => 'artikelns titel',
				'item_uid' => 'artikelns unika ID',
				'item_uri' => array(
					'_' => 'artikelns länk (URL)',
					'help' => 'Exempel: <code>permalink</code>',
				),
				'json' => 'punktnotation för:',
				'relative' => 'punktnoterad sökväg (relativt artikeln) för:',
			),
			'jsonfeed' => 'JSON Feed',	// IGNORE
			'plain_text' => 'Oformaterad text (visa skillnader)',
			'rss' => 'RSS / Atom (standard)',
			'xml_xpath' => 'XML + XPath',	// IGNORE
		),
		'last-entry-publication-date' => 'Senaste artikel publicerad <time datetime="%1$s" title="%1$s">%2$s</time>.',
		'last-entry-received-date' => 'Senaste artikel mottagen <time datetime="%1$s" title="%1$s">%2$s</time>.',
		'last-error-date' => 'Senaste felaktiga uppdatering <time datetime="%1$s" title="%1$s">%2$s</time>.',
		'last-update' => 'Senaste lyckade uppdatering <time datetime="%1$s" title="%1$s">%2$s</time>.',
		'maintenance' => array(
			'clear_cache' => 'Rensa cache',
			'clear_cache_help' => 'Rensa cachen för det här flödet.',
			'reload_articles' => 'Ladda om artiklar',
			'reload_articles_help' => 'Ladda om så här många artiklar och hämta fullständigt innehåll om en selektor är angiven.',
			'title' => 'Underhåll',
		),
		'max_http_redir' => 'Max antal HTTP-omdirigeringar',
		'max_http_redir_help' => 'Ange 0 eller lämna tomt för att inaktivera, -1 för obegränsat antal omdirigeringar',
		'method' => array(
			'_' => 'HTTP-metod',
		),
		'method_help' => 'POST-nyttolasten har automatiskt stöd för <code>application/x-www-form-urlencoded</code> och <code>application/json</code>',
		'method_postparams' => 'Nyttolast för POST',
		'moved_category_deleted' => 'När du tar bort en kategori flyttas dess flöden automatiskt till <em>%s</em>.',
		'mute' => array(
			'_' => 'tysta',
			'state_is_muted' => 'Det här flödet är tystat',
		),
		'no_selected' => 'Inget flöde valt.',
		'number_entries' => 'Artiklar: %d',
		'open_feed' => 'Öppna flödet %s',
		'path_entries_conditions' => 'Villkor för innehållshämtning',
		'proxy' => 'Ange en proxy för att hämta det här flödet',
		'proxy_help' => 'Välj ett protokoll (t.ex. SOCKS5) och ange proxyadressen (t.ex. <kbd>127.0.0.1:1080</kbd> eller <kbd>användarnamn:lösenord@127.0.0.1:1080</kbd>)',
		'reset_favicon' => 'Återställ till standard',
		'selector_preview' => array(
			'show_raw' => 'Visa källkod',
			'show_rendered' => 'Visa innehåll',
		),
		'show' => array(
			'all' => 'Alla flöden',
			'error' => 'Visa endast flöden med fel',
		),
		'showing' => array(
			'error' => 'Visar endast flöden med fel',
		),
		'ssl_verify' => 'Verifiera SSL-säkerhet',
		'stats' => 'Statistik',
		'think_to_add' => 'Du kan lägga till några flöden.',
		'timeout' => 'Tidsgräns i sekunder',
		'title' => 'Titel',
		'title_add' => 'Lägg till ett RSS-flöde',
		'ttl' => 'Uppdatera inte automatiskt oftare än',
		'unicityCriteria' => array(
			'_' => 'Unikhetskriterium för artiklar',
			'forced' => '<span title="Tvinga unikhetskriteriet även när flödet innehåller dubblettartiklar">tvingat</span>',
			'help' => 'Relevant för ogiltiga flöden.<br />⚠️ Att ändra policyn kommer att skapa dubbletter.',
			'id' => 'Standard-ID (förvalt)',
			'link' => 'Länk',
			'sha1:content' => 'Innehåll',
			'sha1:content_published' => 'Innehåll + Datum',
			'sha1:link_published' => 'Länk + Datum',
			'sha1:link_published_title' => 'Länk + Datum + Titel',
			'sha1:link_published_title_content' => 'Länk + Datum + Titel + Innehåll',
			'sha1:published' => 'Datum',
			'sha1:title' => 'Titel',
			'sha1:title_published' => 'Titel + Datum',
			'sha1:title_published_content' => 'Titel + Datum + Innehåll',
		),
		'url' => 'Flödets URL',
		'useragent' => 'Ange användaragent (User-Agent) för att hämta det här flödet',
		'useragent_help' => 'Exempel: <kbd>Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:86.0)</kbd>',
		'validator' => 'Kontrollera flödets giltighet',
		'website' => 'Webbplatsens URL',
		'websub' => 'Direktaviseringar med WebSub',
		'websub_pending' => 'Prenumererar på WebSub. Väntar på första aviseringen.',
	),
	'import_export' => array(
		'export' => array(
			'_' => 'Exportera',
			'sqlite' => 'Ladda ner användardatabasen som SQLite',
		),
		'export_labelled' => 'Exportera dina etiketterade artiklar',
		'export_opml' => 'Exportera flödeslista (OPML)',
		'export_starred' => 'Exportera dina favoriter',
		'feed_list' => 'Lista över artiklar i %s',
		'file_to_import' => 'Fil att importera<br />(OPML, JSON eller ZIP)',
		'file_to_import_no_zip' => 'Fil att importera<br />(OPML eller JSON)',
		'import' => 'Importera',
		'starred_list' => 'Lista över favoritartiklar',
		'title' => 'Import / export',	// IGNORE
	),
	'menu' => array(
		'add' => 'Lägg till flöde eller kategori',
		'import_export' => 'Import / export',	// IGNORE
		'label_management' => 'Etiketthantering',
		'stats' => array(
			'idle' => 'Inaktiva flöden',
			'main' => 'Huvudstatistik',
			'repartition' => 'Artikelfördelning',
			'unread_dates' => 'Datum med olästa',
		),
		'subscription_management' => 'Prenumerationshantering',
		'subscription_tools' => 'Prenumerationsverktyg',
	),
	'priority' => array(
		'_' => 'Visibility',	// TODO
		'category' => 'Show in its category',	// TODO
		'feed' => 'Show in its feed',	// TODO
		'hidden' => 'Do not show',	// TODO
		'important' => 'Show in important feeds',	// TODO
		'main_stream' => 'Show in main stream',	// TODO
		'use_category_setting' => array(
			'_' => 'Use category setting',	// TODO
			'help' => 'Category setting: %s',	// TODO
		),
	),
	'tag' => array(
		'auto_label' => 'Lägg till den här etiketten på nya artiklar',
		'name' => 'Namn',
		'new_name' => 'Nytt namn',
		'old_name' => 'Gammalt namn',
	),
	'title' => array(
		'_' => 'Prenumerationshantering',
		'add' => 'Lägg till flöde eller kategori',
		'add_category' => 'Lägg till en kategori',
		'add_dynamic_opml' => 'Lägg till dynamisk OPML',
		'add_feed' => 'Lägg till ett flöde',
		'add_label' => 'Lägg till en etikett',
		'add_opml_category' => 'OPML-kategorinamn',
		'delete_label' => 'Ta bort den här etiketten',
		'feed_management' => 'Hantering av RSS-flöden',
		'subscription_tools' => 'Prenumerationsverktyg',
	),
);
