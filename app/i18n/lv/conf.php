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
		'_' => 'Arhivēšana',
		'exception' => 'Iztīrīt izņēmumu',
		'help' => 'Vairākas opcijas ir pieejamas atsevišķas barotnes iestatījumos.',
		'keep_favourites' => 'Nekad neizdzēst mīļākos',
		'keep_labels' => 'Nekad neizdzēst birkas',
		'keep_max' => 'Maksimālais saglabājamo rakstu skaits',	// DIRTY - Maximum number of articles to keep per feed
		'keep_min_by_feed' => 'Minimālais rakstu skaits, kas jāsaglabā vienā barotnē',
		'keep_period' => 'Maksimālais saglabājamo rakstu vecums',
		'keep_unreads' => 'Nekad neizdzēst nelasītos rakstus',
		'maintenance' => 'Uzturēšana',
		'optimize' => 'Optimizēt datubāzi',
		'optimize_help' => 'Periodiski palaist, lai samazinātu datubāzes lielumu.',
		'policy' => 'Iztīrīšanas politika',
		'policy_warning' => 'Ja nav izvēlēta iztīrīšanas politika, katrs raksts tiks saglabāts..',
		'purge_now' => 'Iztīrīt tagad',
		'title' => 'Arhivēšana',
		'ttl' => 'Automātiski neatjaunināt biežāk nekā',
	),
	'display' => array(
		'_' => 'Ekrāns',
		'article' => array(
			'authors_date' => array(
				'_' => 'Autori un datums',
				'both' => 'Virsrakstā un kājenē',
				'footer' => 'Kājienē',
				'header' => 'Virsrakstā',
				'none' => 'Nekāds',
			),
			'feed_name' => array(
				'above_title' => 'Virs titula/birkām',
				'none' => 'Nekāds',
				'with_authors' => 'Autoru un datuma rindā',
			),
			'feed_title' => 'Barotnes tituls',
			'icons' => array(
				'_' => 'Article icons position<br /><small>(Reading view only)</small>',	// TODO
				'above_title' => 'Above title',	// TODO
				'with_authors' => 'In authors and date row',	// TODO
			),
			'tags' => array(
				'_' => 'Birkas',
				'both' => 'Virsrakstā un kājenē',
				'footer' => 'Kājienē',
				'header' => 'Virsrakstā',
				'none' => 'Nekāds',
			),
			'tags_max' => array(
				'_' => 'Maksimālais rādīto birku skaits',
				'help' => '0 nozīmē: rādīt visas birkas un nesalocīt tās',
			),
		),
		'darkMode' => array(
			'_' => 'Automātiskais tumšais režīms',
			'auto' => 'Auto',	// IGNORE
			'help' => 'Tikai saderīgām tēmām',
			'no' => 'Nē',
		),
		'date_format' => array(
			'_' => 'Date format',	// TODO
			'help' => 'An <a href="https://unicode-org.github.io/icu/userguide/format_parse/datetime/#date-field-symbol-table" target="_blank">ICU pattern</a> such as <kbd>yyyy-MM-dd HH:mm</kbd>, or leave blank for the default of the language. Requires the PHP <code>intl</code> extension.',	// TODO
		),
		'display_enclosures' => 'Show enclosures',	// TODO
		'headline' => array(
			'articles_header_footer' => 'Raksti: virsraksts/kājotne',
		),
		'icon' => array(
			'bottom_line' => 'Apakšējā līnija',
			'display_authors' => 'Autori',
			'entry' => 'Raksta ikonas',
			'publication_date' => 'Publicēšanas datums',
			'related_tags' => 'Raksta birkas',
			'sharing' => 'Dalīšanās',
			'summary' => 'Kopsavilkums',
			'top_line' => 'Augšējā līnija',
		),
		'language' => 'Valoda',
		'notif_html5' => array(
			'seconds' => 'sekundes (0 nozīmē, ka nav laika ierobežojuma)',
			'timeout' => 'HTML5 paziņojuma laika ierobežojums',
		),
		'show_nav_buttons' => 'Rādīt navigācijas pogas',
		'show_title_unread' => 'Rādīt nelasīto rakstu skaitu virsrakstā',
		'show_unread_count' => array(
			'_' => 'Show unread counts in sidebar',	// TODO
			'all' => 'For all categories and feeds',	// TODO
			'important' => 'For important feeds only',	// TODO
			'important_locked' => 'Important feeds always show their unread count.',	// TODO
			'none' => 'Never',	// TODO
		),
		'sidebar_hidden_by_default' => 'Hide sidebar by default',	// TODO
		'theme' => array(
			'_' => 'Tēma',
			'deprecated' => array(
				'_' => 'Novecojis',
				'description' => 'Šī tēma vairs netiek atbalstīta un vairs nebūs pieejama <a href="https://freshrss.github.io/FreshRSS/en/users/05_Configuration.html#theme" target="_blank">nākamajā FreshRSS versijā</a>.',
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
		'theme_not_available' => 'Tēma "%s" vairs nav pieejama. Lūdzu, izvēlieties citu tēmu.',
		'thumbnail' => array(
			'label' => 'Sīktēls',
			'landscape' => 'Ainavas',
			'none' => 'Nekāds',
			'portrait' => 'Portreta',
			'square' => 'Kvadrāta',
		),
		'timezone' => 'Laika josla',
		'title' => 'Ekrāns',
		'website' => array(
			'full' => 'Ikona un vārds',
			'icon' => 'Tikai ikona',
			'label' => 'Mājaslapa',
			'name' => 'Tikai vārds',
			'none' => 'Nekāds',
		),
		'width' => array(
			'content' => 'Satura platums',
			'large' => 'Plats',
			'medium' => 'Vidējs',
			'no_limit' => 'Pilna platuma',
			'thin' => 'Šaurs',
		),
	),
	'logs' => array(
		'loglist' => array(
			'level' => 'Žurnāla līmenis',
			'message' => 'Žurnāla ziņa',
			'timestamp' => 'Laika zīmogs',
		),
		'pagination' => array(
			'first' => 'Pirmais',
			'last' => 'Pēdējais',
			'next' => 'Nākamais',
			'previous' => 'Iepriekšējais',
		),
	),
	'mark_read_button' => array(
		'_' => '"atzīmēt visus kā izlasītus" button',	// DIRTY - “Mark all as read” button
		'big' => 'Big',	// TODO
		'none' => 'None',	// TODO
		'small' => 'Small',	// TODO
	),
	'notification' => array(
		'html5_enable_notif' => 'Enable notification',	// TODO
	),
	'notification_timeout' => array(
		'bad' => array(
			'label' => 'Show warning banner',	// TODO
			'seconds' => 'seconds (at least 1)',	// TODO
		),
		'good' => array(
			'label' => 'Show acknowledgement banner',	// TODO
			'seconds' => 'seconds (0 means not shown)',	// TODO
		),
	),
	'privacy' => array(
		'_' => 'Privacy',	// TODO
		'retrieve_extension_list' => 'Retrieve extension list',	// TODO
		'send_referrer_allowlist' => 'Sites allowed to see your server address (%s)',	// TODO
	),
	'profile' => array(
		'_' => 'Profila pārvalde',
		'api' => array(
			'_' => 'API pārvalde',
			'api_not_set' => 'API password not set',	// TODO
			'api_set' => 'API password set',	// TODO
			'check_link' => 'Check API status via: <kbd><a href="../api/" target="_blank">%s</a></kbd>',	// TODO
			'disabled' => 'The API access is disabled.',	// TODO
			'documentation_link' => 'See the <a href="https://freshrss.github.io/FreshRSS/en/users/06_Mobile_access.html#access-via-mobile-app" target="_blank">documentation and list of known apps</a>',	// TODO
			'help' => 'See <a href="https://freshrss.github.io/FreshRSS/en/users/06_Mobile_access.html#access-via-mobile-app" target=_blank>documentation</a>',	// TODO
			'security_warning' => 'Use HTTPS. The API password is transmitted in clear text and may appear in server logs if sent via GET.',	// TODO
		),
		'change_password' => 'Change password',	// TODO
		'confirm_new_password' => 'Confirm new password',	// TODO
		'current_password' => 'Current password<br /><small>(for the Web-form login method)</small>',	// TODO
		'delete' => array(
			'_' => 'Konta dzēšana',
			'warn' => 'Jūsu konts un visi saistītie dati tiks dzēsti..',
		),
		'email' => 'E-pasta adrese',
		'new_password' => 'New password',	// TODO
		'password_api' => 'API parole<br /><small>(piem., priekš mobilajām lietotnēm)</small>',
		'password_format' => 'Vismaz 7 rakstzīmes',
		'title' => 'Profils',
	),
	'query' => array(
		'_' => 'Lietotāja pieprasījumi',
		'create' => 'Create new user query',	// TODO
		'deprecated' => 'Šis pieprasījums vairs nav derīgs. Norādītā kategorija vai barotne ir dzēsta.',
		'description' => 'Apraksts',
		'filter' => array(
			'_' => 'Piemērotais filtrs:',
			'categories' => 'Rādīt pēc kategorijas',
			'feeds' => 'Rādīt pēc barotnes',
			'include_article_tags_label' => 'Include article tags from feeds',	// TODO
			'include_user_labels_label' => 'Include user labels, with prefix:',	// TODO
			'order' => 'Sort by',	// TODO
			'search' => 'Izteiksme',
			'shareOpml' => 'Iespējot dalīšanos, izmantojot OPML atbilstošajām kategorijām un barotnēm',
			'shareRss' => 'Iespējojiet koplietošanu ar HTML &amp; RSS',
			'state' => 'Stāvoklis',
			'tags' => 'Rādīt pēc birkas',
			'type' => 'Veids',
		),
		'get_A' => 'Show all feeds, also those shown in their category',	// TODO
		'get_Z' => 'Show all feeds, also archived ones',	// TODO
		'get_all' => 'Rādīt visus rakstus',
		'get_all_labels' => 'Rādīt rakstus ar jebkuru birku',
		'get_category' => 'Rādīt kategoriju “%s”',
		'get_favorite' => 'Rādīt mīļākos rakstus',
		'get_feed' => 'Rādīt barotni “%s”',
		'get_important' => 'Rādīt rakstus no svarīgām barotnēm',
		'get_label' => 'Rādīt rakstus ar “%s” birku',
		'help' => 'Skatiet <a href="https://freshrss.github.io/FreshRSS/en/users/user_queries.html" target="_blank">lietotāju pieprasījumu un koplietošanas dokumentāciju, izmantojot HTML / RSS / OPML</a>.',
		'image_url' => 'Attēla URL',
		'name' => 'Vārds',
		'no_filter' => 'Bez filtra',
		'no_queries' => array(
			'_' => 'No user queries are saved yet.',	// TODO
			'help' => 'See <a href="https://freshrss.github.io/FreshRSS/en/users/user_queries.html" target="_blank">documentation</a>',	// TODO
		),
		'number' => 'Pieprasījums nr. %d',
		'order_asc' => 'Vispirms rādīt vecākos rakstus',
		'order_desc' => 'Vispirms rādīt jaunākos rakstus',
		'search' => 'Meklēt “%s”',
		'share' => array(
			'_' => 'Kopīgot šo pieprasījumu ar saiti',
			'disabled' => array(
				'_' => 'disabled',	// TODO
				'title' => 'Sharing',	// TODO
			),
			'greader' => 'Shareable link to the GReader JSON',	// TODO
			'help' => 'Dodiet šo saiti, ja vēlaties kopīgot šo vaicājumu ar jebkuru',
			'html' => 'Kopīgojama saite uz HTML lapu',
			'opml' => 'Kopīgojama saite uz OPML barotņu sarakstu',
			'rss' => 'Kopīgojama saite uz RSS barotni',
		),
		'state_all' => 'Rādīt visus rakstus',
		'state_favorite' => 'Rādīt mīļākos rakstus',
		'state_not_favorite' => 'Rādīt ne mīļākos rakstus',
		'state_read' => 'Rādīt lasītos rakstus',
		'state_read_favorite' => 'Rādīt lasītos mīļākos rakstus',
		'state_read_not_favorite' => 'Rādīt lasītos ne mīļākos rakstus',
		'state_unread' => 'Rādīt nelasītos rakstus',
		'state_unread_favorite' => 'Rādīt nelasītos mīļākos rakstus',
		'state_unread_not_favorite' => 'Rādīt nelasītos ne mīļākos rakstus',
		'title' => 'Lietotāja pieprasījumi',
	),
	'reading' => array(
		'_' => 'Lasīšana',
		'after_onread' => 'Pēc "atzīmēt visus kā izlasītus",',
		'always_show_favorites' => 'Pēc noklusējuma rādīt visus rakstus mīļāko sadaļā',
		'apply_to_individual_feed' => 'Applies to feeds individually',	// TODO
		'articles_per_page' => 'Rakstu skaits lapā',
		'auto_load_more' => 'Ielādēt vairāk rakstu lapas apakšā',
		'auto_remove_article' => 'Paslēpt rakstus pēc izlasīšanas',
		'confirm_enabled' => 'Parādīt apstiprinājuma dialoglodziņu darbībai "atzīmēt visus kā izlasītus"',
		'display_articles_unfolded' => 'Pēc noklusējuma rādīt nesalocītus rakstus',
		'display_categories_unfolded' => 'Nesalocītās kategorijas',
		'headline' => array(
			'articles' => 'Raksti: Atvērt/Aizvērt',
			'categories' => 'Kreisā navigācija: Kategorijas',
			'mark_as_read' => 'Atzīmēt rakstu kā izlasītu',
			'misc' => 'Citi',
			'view' => 'Skatīt',
		),
		'hide_read_feeds' => 'Paslēpt kategorijas un barotnes, kurās nav nelasītu rakstu (nedarbojas ar konfigurāciju "Rādīt visus rakstus")',
		'img_with_lazyload' => 'Izmantot <em>slinkās ielādes</em> režīmu, lai ielādētu attēlus',
		'jump_next' => 'pāriet uz nākamo nelasīto radinieku',
		'mark_updated_article_unread' => 'Atjauninātos rakstus atzīmēt kā nelasītus',
		'number_divided_when_reader' => 'Dalīt ar 2 lasīšanas skatā.',
		'read' => array(
			'article_open_on_website' => 'kad raksts tiek atvērts tā sākotnējā mājaslapā',
			'article_viewed' => 'kad raksts tiek skatīts',
			'focus' => 'kad fokusēts (izņemot svarīgas barotnes)',
			'keep_max_n_unread' => 'Maksimālais nelasīto rakstu skaits',
			'scroll' => 'ritināšanas laikā (izņemot svarīgas barotnes)',
			'upon_gone' => 'kad tas vairs nav augšupējā ziņu barotnē',
			'upon_reception' => 'pēc raksta saņemšanas',
			'when' => 'Atzīmēt rakstu kā izlasītu…',
			'when_same_guid_in_category' => 'if an identical GUID already exists in the top <i>n</i> newest articles of the category',	// TODO
			'when_same_title_in_category' => 'if an identical title already exists in the top <i>n</i> newest articles of the category',	// TODO
			'when_same_title_in_feed' => 'ja identisks virsraksts jau ir jaunākajos <i>n</i> rakstos (of the feed)',	// DIRTY - if an identical title already exists in the top <i>n</i> newest articles of the feed
		),
		'show' => array(
			'_' => 'Rādāmie raksti',
			'active_category' => 'Aktīvā kategorija',
			'adaptive' => 'Show unreads if any, all articles otherwise',	// TODO
			'all_articles' => 'Rādīt visus rakstus',
			'all_categories' => 'Visas kategorijas',
			'no_category' => 'Bez kategorijas',
			'remember_categories' => 'Iegaumēt atvērtās kategorijas',
			'unread' => 'Rādīt tikai nelasītos',
			'unread_or_favorite' => 'Show unreads and favourites',	// TODO
		),
		'show_fav_unread_help' => 'Attiecas arī uz birkām',
		'sides_close_article' => 'Spiežot ārpus raksta teksta apgabala, raksts tiek aizvērts',
		'star' => array(
			'when' => 'Mark an article as favourite…',	// TODO
		),
		'sticky_post' => 'Uzlīmēt rakstu augšā, kad atvērts',
		'sticky_sort' => 'Saglabāt manuālo kārtošanas secību navigācijas laikā',	// DIRTY - Keep custom sort order during navigation
		'sticky_sort_help' => 'Nosaka, vai tiek saglabāta pēdējā manuālā kārtošanas secība, vai arī katra kategorija vai plūsma vienmēr izmanto savu noklusējuma vai globālo iestatījumu.',	// DIRTY - Determines whether the last custom sort order is kept active or whether each category or feed always uses its own default or global setting.
		'title' => 'Lasīšana',
		'title_opens_website' => 'Clicking on the article title opens it on its original website',	// TODO
		'view' => array(
			'default' => 'Noklusējuma skats',
			'global' => 'Globālais skats',
			'normal' => 'Parastais skats',
			'reader' => 'Lasīšanas skats',
		),
	),
	'sharing' => array(
		'_' => 'Dalīšanās',
		'add' => 'Pievienojat dalīšanās metodi',
		'bluesky' => 'Bluesky',	// IGNORE
		'deprecated' => 'Šis pakalpojums ir novecojis un tiks noņemts no FreshRSS kādā <a href="https://freshrss.github.io/FreshRSS/en/users/08_sharing_services.html" title="Atvērt dokumentāciju, lai iegūtu vairāk informācijas" target="_blank">nākamajā versijā</a>.',
		'diaspora' => 'Diaspora*',	// IGNORE
		'email' => 'E-pasts',
		'facebook' => 'Facebook',	// IGNORE
		'more_information' => 'Vairāk informācija',
		'print' => 'Drukāt',
		'raindrop' => 'Raindrop.io',	// IGNORE
		'remove' => 'Noņemt dalīšanās metodi',
		'shaarli' => 'Shaarli',	// IGNORE
		'share_name' => 'Rādāmā dalīšanās nosaukums',
		'share_url' => 'Dalīšanās URL, ko izmantot',
		'title' => 'Dalīšanās',
		'twitter' => 'X (Twitter)',	// IGNORE
		'wallabag' => 'wallabag',	// IGNORE
	),
	'shortcut' => array(
		'_' => 'Saīsnes',
		'article_action' => 'Raksta darbības',
		'auto_share' => 'Dalīties',
		'auto_share_help' => 'Ja ir tikai viens dalīšanās režīms, tiek izmantots tas režīms. Pretējā gadījumā režīmi ir pieejami pēc to numura If there is only one sharing mode, it is used.',
		'close_menus' => 'Aizvērt izvēlnes',
		'collapse_article' => 'Salocīt',
		'first_article' => 'Atvērt pirmo rakstu',
		'focus_search' => 'Piekļuve meklēšanas lodziņam',
		'global_view' => 'Pāriet uz globālo skatu',
		'help' => 'Ekrāna dokumentācija',
		'javascript' => 'Lai izmantotu saīsnes, ir jābūt iespējotam JavaScript.',
		'last_article' => 'Atvērt pēdējo rakstu',
		'load_more' => 'Ielādēt vairāk rakstus',
		'mark_favorite' => 'Pārslēgt mīļāko',
		'mark_read' => 'Pārslēgt izlasītu',
		'navigation' => 'Navigācija',
		'navigation_help' => 'Izmantojot modifikatoru <kbd>⇧ Shift</kbd>, navigācijas saīsnes attiecas uz barotnēm.<br/>Izmantojot modifikatoru <kbd>Alt ⎇</kbd>, navigācijas saīsnes attiecas uz kategorijām.',
		'navigation_no_mod_help' => 'Sekojošās navigācijas saīsnes neatbalsta modifikatorus.',
		'next_article' => 'Atvērt nākamo rakstu',
		'next_unread_article' => 'Atvērt nākamo neizlasīto rakstu',
		'non_standard' => 'Dažas pogas (<kbd>%s</kbd>) var nestrādāt kā saīsnes.',
		'normal_view' => 'Pārslēgt uz parasto skatu',
		'other_action' => 'Citas rīcības',
		'previous_article' => 'Atvērt iepriekšējo skatui',
		'reading_view' => 'Pārslēgt uz lasīšanas režīmu',
		'rss_view' => 'Atvērt RSS barotni',
		'see_on_website' => 'Redzēt sākotnējā mājaslapā',
		'shift_for_all_read' => '+ <kbd>Alt ⎇</kbd>, lai atzīmētu iepriekšējos rakstus kā izlasītus<br />+ <kbd>⇧ Shift</kbd>, lai atzīmētu visus rakstus kā izlasītus',
		'skip_next_article' => 'Fokusēt nākamo bez atvēršanas',
		'skip_previous_article' => 'Fokusēt iepriekšējo bez atvēršanas',
		'title' => 'Saīsnes',
		'toggle_aside' => 'Toggle sidebar',	// TODO
		'toggle_media' => 'Mēdiju atskaņošana/pauze',
		'user_filter' => 'Piekļuve lietotāju pieprasījumiem',
		'user_filter_help' => 'Ja ir tikai viens lietotāja pieprasījums, tiek izmantots tas. Pretējā gadījumā pieprasījumi ir pieejami pēc to numura.',
		'views' => 'Skati',
	),
	'user' => array(
		'articles_and_size' => '%s raksti (%s)',
		'current' => 'Pašreizējais lietotājs',
		'is_admin' => 'ir administrators',
		'users' => 'Lietotāji',
	),
);
