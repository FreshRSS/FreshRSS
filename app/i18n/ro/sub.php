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
		'documentation' => 'Copiază următorul URL pentru a-l folosi într-un instrument extern.',
		'title' => 'API',	// IGNORE
	),
	'bookmarklet' => array(
		'documentation' => 'Trage acest buton în bara de marcaje sau dă clic dreapta pe el și alege „Adaugă acest link la marcaje”. Apoi apasă butonul „Abonează-te” pe orice pagină la care vrei să te abonezi.',
		'label' => 'Abonează-te',
		'title' => 'Bookmarklet',	// IGNORE
	),
	'category' => array(
		'_' => 'Categorie',
		'add' => 'Adaugă o categorie',
		'archiving' => 'Arhivare',
		'dynamic_opml' => array(
			'_' => 'OPML dinamic',
			'help' => 'Furnizează URL-ul către un <a href="https://opml.org/" target="_blank">fișier OPML</a> pentru a popula dinamic această categorie cu fluxuri',
		),
		'empty' => 'Categorie goală',
		'error' => 'Această categorie OPML dinamică a întâmpinat o problemă. Verifică dacă URL-ul OPML este încă accesibil și dacă numărul maxim de fluxuri per utilizator nu a fost depășit.',
		'expand' => 'Extinde categoria',
		'information' => 'Informații',
		'open' => 'Deschide categoria',
		'opml_url' => 'URL OPML',
		'position' => 'Poziție de afișare',
		'position_help' => 'Pentru a controla ordinea de sortare a categoriilor',
		'title' => 'Titlu',
	),
	'feed' => array(
		'accept_cookies' => 'Acceptă cookie-uri',
		'accept_cookies_help' => 'Permite serverului fluxului să seteze cookie-uri (stocate în memorie doar pe durata cererii)',
		'add' => 'Adaugă un flux',
		'advanced' => 'Avansat',
		'archiving' => 'Arhivare',
		'auth' => array(
			'configuration' => 'Autentificare',
			'help' => 'Permite accesul la fluxuri RSS protejate prin HTTP',
			'http' => 'Autentificare HTTP',
			'password' => 'Parolă HTTP',
			'username' => 'Nume de utilizator HTTP',
		),
		'change_favicon' => 'Schimbă…',
		'clear_cache' => 'Golește întotdeauna cache-ul',
		'content_action' => array(
			'_' => 'Acțiune asupra conținutului la preluarea articolului',
			'append' => 'Adaugă după conținutul existent',
			'prepend' => 'Adaugă înaintea conținutului existent',
			'replace' => 'Înlocuiește conținutul existent',
		),
		'content_retrieval' => 'Preluare conținut',
		'css_cookie' => 'Folosește cookie-uri la preluarea conținutului articolului',
		'css_cookie_help' => 'Exemplu: <kbd>foo=bar; gdpr_consent=true; cookie=value</kbd>',
		'css_help' => 'Preia fluxurile RSS trunchiate (atenție, necesită mai mult timp!)',
		'css_path' => 'Selector CSS al articolului pe site-ul original',
		'css_path_filter' => array(
			'_' => 'Selector CSS al elementelor de eliminat',
			'help' => 'Un selector CSS poate fi o listă precum: <kbd>footer, aside, p[data-sanitized-class~="menu"]</kbd>',
		),
		'description' => 'Descriere',
		'empty' => 'Acest flux este gol. Te rugăm să verifici dacă mai este întreținut.',
		'error' => 'Acest flux a întâmpinat o problemă. Dacă situația persistă, te rugăm să verifici dacă mai este accesibil.',
		'export-as-opml' => array(
			'download' => 'Descarcă',
			'help' => 'Fișier XML (subset de date. <a href="https://freshrss.github.io/FreshRSS/en/developers/OPML.html" target="_blank">Vezi documentația</a>)',
			'label' => 'Exportă ca OPML',
		),
		'ext_favicon' => 'Setată automat',
		'favicon_changed_by_ext' => 'Pictograma a fost setată de extensia <b>%s</b>.',
		'filteractions' => array(
			'_' => 'Acțiuni de filtrare',
			'help' => 'Scrie câte un filtru de căutare pe linie. Operatori: <a href="https://freshrss.github.io/FreshRSS/en/users/10_filter.html#with-the-search-field" target="_blank">vezi documentația</a>.',
			'view_filter' => 'Previzualizează filtrele pe articolele existente (fereastră nouă)',
		),
		'global_hint' => 'Folosește <a href="%s">vizualizarea globală</a> pentru a vedea câte articole din fiecare flux corespund unei stări sau unei expresii de căutare',
		'http_headers' => 'Antete HTTP',
		'http_headers_help' => 'Antetele sunt separate printr-o linie nouă, iar numele și valoarea unui antet sunt separate prin două puncte (de ex.: <kbd><code>Accept: application/atom+xml<br />Authorization: Bearer some-token</code></kbd>).',
		'icon' => 'Pictogramă',
		'information' => 'Informații',
		'keep_adding_feed' => 'Apoi adaugă mai multe fluxuri',
		'keep_min' => 'Număr minim de articole de păstrat',
		'kind' => array(
			'_' => 'Tipul sursei fluxului',
			'html_json' => array(
				'_' => 'HTML + XPath + notație JSON cu puncte (JSON în HTML)',
				'xpath' => array(
					'_' => 'XPath pentru JSON în HTML',
					'help' => 'Exemplu: <code>normalize-space(//script[@type="application/json"])</code> (un singur JSON)<br />sau: <code>//script[@type="application/ld+json"]</code> (un obiect JSON per articol)',
				),
			),
			'html_xpath' => array(
				'_' => 'HTML + XPath (Web scraping)',	// IGNORE
				'feed_title' => array(
					'_' => 'titlu flux',
					'help' => 'Exemplu: <code>//title</code> sau un șir static: <code>"Fluxul meu personalizat"</code>',
				),
				'help' => '<dfn><a href="https://www.w3.org/TR/xpath-10/" target="_blank">XPath 1.0</a></dfn> este un limbaj standard de interogare pentru utilizatori avansați, suportat de FreshRSS pentru a permite extragerea datelor web (Web scraping).',
				'item' => array(
					'_' => 'identificarea <strong>articolelor</strong><br /><small>(cel mai important)</small>',
					'help' => 'Exemplu: <code>//div[@class="news-item"]</code>',
				),
				'item_author' => array(
					'_' => 'autor articol',
					'help' => 'Poate fi și un șir static. Exemplu: <code>"Anonim"</code>',
				),
				'item_categories' => 'tag-uri articol',
				'item_content' => array(
					'_' => 'conținut articol',
					'help' => 'Exemplu pentru a prelua întregul element: <code>.</code>',
				),
				'item_thumbnail' => array(
					'_' => 'miniatură articol',
					'help' => 'Exemplu: <code>descendant::img/@src</code>',
				),
				'item_timeFormat' => array(
					'_' => 'Format personalizat dată/oră',
					'help' => 'Opțional. Un format suportat de <a href="https://www.php.net/datetime.createfromformat" target="_blank"><code>DateTime::createFromFormat()</code></a>, cum ar fi <code>d-m-Y H:i:s</code>',
				),
				'item_timeLanguage' => array(
					'_' => 'Date language',	// TODO
					'help' => 'Optional. Language code such as <code>de</code>, to parse dates such as <code>12. März 2026</code>. The custom date/time format must then be an <a href="https://unicode-org.github.io/icu/userguide/format_parse/datetime/#date-field-symbol-table" target="_blank">ICU pattern</a> with day, month and year such as <code>d. MMMM y</code>, or be left empty to use the long date format of the language.',	// TODO
				),
				'item_timestamp' => array(
					'_' => 'dată articol',
					'help' => 'Rezultatul va fi analizat cu <a href="https://www.php.net/strtotime" target="_blank"><code>strtotime()</code></a>',
				),
				'item_title' => array(
					'_' => 'titlu articol',
					'help' => 'Folosește în special <a href="https://developer.mozilla.org/docs/Web/XML/XPath/Reference/Axes" target="_blank">axa XPath</a> <code>descendant::</code> precum <code>descendant::h2</code>',
				),
				'item_uid' => array(
					'_' => 'ID unic articol',
					'help' => 'Opțional. Exemplu: <code>descendant::div/@data-uri</code>',
				),
				'item_uri' => array(
					'_' => 'link articol (URL)',
					'help' => 'Exemplu: <code>descendant::a/@href</code>',
				),
				'relative' => 'XPath (relativ la articol) pentru:',
				'xpath' => 'XPath pentru:',
			),
			'json_dotnotation' => array(
				'_' => 'JSON (notație cu puncte)',
				'feed_title' => array(
					'_' => 'titlu flux',
					'help' => 'Exemplu: <code>meta.title</code> sau un șir static: <code>"Fluxul meu personalizat"</code>',
				),
				'help' => 'Notația JSON cu puncte folosește puncte între obiecte și paranteze drepte pentru tablouri (de ex. <code>data.items[0].title</code>)',
				'item' => array(
					'_' => 'identificarea <strong>articolelor</strong><br /><small>(cel mai important)</small>',
					'help' => 'Calea JSON către tabloul care conține articolele, de ex. <code>$</code> sau <code>newsItems</code>',
				),
				'item_author' => 'autor articol',
				'item_categories' => 'tag-uri articol',
				'item_content' => array(
					'_' => 'conținut articol',
					'help' => 'Cheia sub care se află conținutul, de ex. <code>content</code>',
				),
				'item_thumbnail' => array(
					'_' => 'miniatură articol',
					'help' => 'Exemplu: <code>image</code>',
				),
				'item_timeFormat' => array(
					'_' => 'Format personalizat dată/oră',
					'help' => 'Opțional. Un format suportat de <a href="https://www.php.net/datetime.createfromformat" target="_blank"><code>DateTime::createFromFormat()</code></a>, cum ar fi <code>d-m-Y H:i:s</code>',
				),
				'item_timestamp' => array(
					'_' => 'dată articol',
					'help' => 'Rezultatul va fi analizat cu <a href="https://www.php.net/strtotime" target="_blank"><code>strtotime()</code></a>',
				),
				'item_title' => 'titlu articol',
				'item_uid' => 'ID unic articol',
				'item_uri' => array(
					'_' => 'link articol (URL)',
					'help' => 'Exemplu: <code>permalink</code>',
				),
				'json' => 'notație cu puncte pentru:',
				'relative' => 'cale cu puncte (relativă la articol) pentru:',
			),
			'jsonfeed' => 'JSON Feed',	// IGNORE
			'plain_text' => 'Plain text (show diff)',	// TODO
			'rss' => 'RSS / Atom (implicit)',
			'xml_xpath' => 'XML + XPath',	// IGNORE
		),
		'last-entry-publication-date' => 'Ultimul articol publicat <time datetime="%1$s" title="%1$s">%2$s</time>.',
		'last-entry-received-date' => 'Ultimul articol primit <time datetime="%1$s" title="%1$s">%2$s</time>.',
		'last-error-date' => 'Ultima actualizare cu eroare <time datetime="%1$s" title="%1$s">%2$s</time>.',
		'last-update' => 'Ultima actualizare reușită <time datetime="%1$s" title="%1$s">%2$s</time>.',
		'maintenance' => array(
			'clear_cache' => 'Golește cache-ul',
			'clear_cache_help' => 'Golește cache-ul pentru acest flux.',
			'reload_articles' => 'Reîncarcă articolele',
			'reload_articles_help' => 'Reîncarcă atâtea articole și preia conținutul complet dacă este definit un selector.',
			'title' => 'Mentenanță',
		),
		'max_http_redir' => 'Nr. maxim de redirecționări HTTP',
		'max_http_redir_help' => 'Setează 0 sau lasă gol pentru a dezactiva, -1 pentru redirecționări nelimitate',
		'method' => array(
			'_' => 'Metodă HTTP',
		),
		'method_help' => 'Datele POST au suport automat pentru <code>application/x-www-form-urlencoded</code> și <code>application/json</code>',
		'method_postparams' => 'Date pentru POST',
		'moved_category_deleted' => 'Când elimini o categorie, fluxurile acesteia sunt clasificate automat în <em>%s</em>.',
		'mute' => array(
			'_' => 'suspendă',
			'state_is_muted' => 'Acest flux este suspendat',
		),
		'no_selected' => 'Niciun flux selectat.',
		'number_entries' => '%d articole',
		'open_feed' => 'Deschide fluxul %s',
		'path_entries_conditions' => 'Condiții pentru preluarea conținutului',
		'proxy' => 'Setează un proxy pentru preluarea acestui flux',
		'proxy_help' => 'Selectează un protocol (de ex.: SOCKS5) și introdu adresa proxy (de ex.: <kbd>127.0.0.1:1080</kbd> sau <kbd>utilizator:parola@127.0.0.1:1080</kbd>)',
		'reset_favicon' => 'Resetează la implicit',
		'selector_preview' => array(
			'show_raw' => 'Afișează codul sursă',
			'show_rendered' => 'Afișează conținutul',
		),
		'show' => array(
			'all' => 'Toate fluxurile',
			'error' => 'Afișează doar fluxurile cu erori',
		),
		'showing' => array(
			'error' => 'Se afișează doar fluxurile cu erori',
		),
		'ssl_verify' => 'Verifică securitatea SSL',
		'stats' => 'Statistici',
		'think_to_add' => 'Poți adăuga câteva fluxuri.',
		'timeout' => 'Timp de expirare în secunde',
		'title' => 'Titlu',
		'title_add' => 'Adaugă un flux RSS',
		'ttl' => 'Nu reîmprospăta automat mai des de',
		'unicityCriteria' => array(
			'_' => 'Criterii de unicitate a articolului',
			'forced' => '<span title="Blochează criteriile de unicitate, chiar și atunci când fluxul are articole duplicate">forțat</span>',
			'help' => 'Relevant pentru fluxuri nevalide.<br />⚠️ Schimbarea politicii va crea duplicate.',
			'id' => 'ID standard (implicit)',
			'link' => 'Link',	// IGNORE
			'sha1:content' => 'Conținut',
			'sha1:content_published' => 'Conținut + Dată',
			'sha1:link_published' => 'Link + Dată',
			'sha1:link_published_title' => 'Link + Dată + Titlu',
			'sha1:link_published_title_content' => 'Link + Dată + Titlu + Conținut',
			'sha1:published' => 'Dată',
			'sha1:title' => 'Titlu',
			'sha1:title_published' => 'Titlu + Dată',
			'sha1:title_published_content' => 'Titlu + Dată + Conținut',
		),
		'url' => 'URL flux',
		'useragent' => 'Setează user agent-ul pentru preluarea acestui flux',
		'useragent_help' => 'Exemplu: <kbd>Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:86.0)</kbd>',
		'validator' => 'Verifică validitatea fluxului',
		'website' => 'URL site web',
		'websub' => 'Notificări instantanee cu WebSub',
		'websub_pending' => 'Abonat la WebSub. Se așteaptă prima notificare.',
	),
	'import_export' => array(
		'export' => array(
			'_' => 'Export',	// IGNORE
			'sqlite' => 'Descarcă baza de date a utilizatorului ca SQLite',
		),
		'export_labelled' => 'Exportă articolele etichetate',
		'export_opml' => 'Exportă lista de fluxuri (OPML)',
		'export_starred' => 'Exportă favoritele',
		'feed_list' => 'Lista articolelor din %s',
		'file_to_import' => 'Fișier de importat<br />(OPML, JSON sau ZIP)',
		'file_to_import_no_zip' => 'Fișier de importat<br />(OPML sau JSON)',
		'import' => 'Import',	// IGNORE
		'starred_list' => 'Lista articolelor favorite',
		'title' => 'Import / export',	// IGNORE
	),
	'menu' => array(
		'add' => 'Adaugă un flux sau o categorie',
		'import_export' => 'Import / export',	// IGNORE
		'label_management' => 'Gestionare etichete',
		'stats' => array(
			'idle' => 'Fluxuri inactive',
			'main' => 'Statistici principale',
			'repartition' => 'Distribuția articolelor',
			'unread_dates' => 'Date cu necitite',
		),
		'subscription_management' => 'Gestionare abonamente',
		'subscription_tools' => 'Instrumente abonamente',
	),
	'priority' => array(
		'_' => 'Vizibilitate',
		'category' => 'Afișează în categoria sa',
		'feed' => 'Afișează în fluxul său',
		'hidden' => 'Nu afișa',
		'important' => 'Afișează în fluxurile importante',
		'main_stream' => 'Afișează în fluxul principal',
		'use_category_setting' => array(
			'_' => 'Use category setting',	// TODO
			'help' => 'Category setting: %s',	// TODO
		),
	),
	'tag' => array(
		'auto_label' => 'Adaugă această etichetă la articolele noi',
		'name' => 'Nume',
		'new_name' => 'Nume nou',
		'old_name' => 'Nume vechi',
	),
	'title' => array(
		'_' => 'Gestionare abonamente',
		'add' => 'Adaugă un flux sau o categorie',
		'add_category' => 'Adaugă o categorie',
		'add_dynamic_opml' => 'Adaugă OPML dinamic',
		'add_feed' => 'Adaugă un flux',
		'add_label' => 'Adaugă o etichetă',
		'add_opml_category' => 'Nume categorie OPML',
		'delete_label' => 'Șterge această etichetă',
		'feed_management' => 'Gestionare fluxuri RSS',
		'subscription_tools' => 'Instrumente abonamente',
	),
);
