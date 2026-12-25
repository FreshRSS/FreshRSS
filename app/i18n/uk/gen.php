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
		'actualize' => 'Оновити стрічки',
		'add' => 'Додати',
		'back_to_rss_feeds' => '← Повернутися до RSS-стрічок',
		'cancel' => 'Скасувати',
		'close' => 'Закрити',
		'create' => 'Створити',
		'delete_all_feeds' => 'Видалити всі стрічки',
		'delete_errored_feeds' => 'Видалити стрічки з помилками',
		'delete_muted_feeds' => 'Видалити зупинені стрічки',
		'demote' => 'Забрати повноваження',
		'disable' => 'Вимкнути',
		'download' => 'Завантажити',
		'empty' => 'Спорожнити',
		'enable' => 'Увімкнути',
		'export' => 'Експортувати',
		'filter' => 'Фільтрувати',
		'import' => 'Імпортувати',
		'load_default_shortcuts' => 'Відновити типові клавіші',
		'manage' => 'Керувати',
		'mark_read' => 'Позначити прочитаними',
		'menu' => array(
			'open' => 'Відкрити меню',
		),
		'mute_all_feeds' => 'Mute all feeds',	// TODO
		'nav_buttons' => array(
			'next' => 'Наступна стаття',
			'prev' => 'Попередня стаття',
			'up' => 'Вгору',
		),
		'open_url' => 'Відкрити URL-адресу',
		'promote' => 'Підвищити',
		'purge' => 'Застосувати політику видалення',
		'read_in_freshrss' => 'Read in FreshRSS',	// TODO
		'refresh_opml' => 'Оновити OPML',
		'remove' => 'Вилучити',
		'rename' => 'Перейменувати',
		'see_website' => 'Переглянути вебсайт',
		'submit' => 'Надіслати',
		'truncate' => 'Видалити всі статті',
		'unmute_all_feeds' => 'Unmute all feeds',	// TODO
		'update' => 'Оновити',
	),
	'auth' => array(
		'accept_tos' => 'Погоджуюся з <a href="%s">умовами надання послуг</a>.',
		'email' => 'Адреса електронної пошти',
		'keep_logged_in' => 'Памʼятати мене <small>(%s днів)</small>',
		'login' => 'Увійти',
		'logout' => 'Вийти',
		'password' => array(
			'_' => 'Пароль',
			'format' => '<small>Принаймні 7 символів</small>',
		),
		'reauth' => array(
			'confirm_discard' => 'Discard the entered password?',	// TODO
			'exit' => 'Exit reauthentication',	// TODO
			'for' => 'Required for: %s',	// TODO
			'for_item' => 'Required for: %1$s (“%2$s”)',	// TODO
			'header' => 'Слід перезайти',
			'tip' => 'Система не проситиме вас перезаходити найближчі <u>%d хвилин</u>',
			'title' => 'Повторний вхід',
		),
		'registration' => array(
			'_' => 'Новий обліковий запис',
			'ask' => 'Створити обліковий запис?',
			'title' => 'Створення облікового запису',
		),
		'username' => array(
			'_' => 'Користувацьке імʼя',
			'format' => '<small>1-39 characters: letters, digits, and <code>. _ @ -</code></small>',	// TODO
		),
	),
	'date' => array(
		'Apr' => '\\к\\в\\і\\т\\н\\я',
		'Aug' => '\\с\\е\\р\\п\\н\\я',
		'Dec' => '\\г\\р\\у\\д\\н\\я',
		'Feb' => '\\л\\ю\\т\\о\\г\\о',
		'Jan' => '\\с\\і\\ч\\н\\я',
		'Jul' => '\\л\\и\\п\\н\\я',
		'Jun' => '\\ч\\е\\р\\в\\н\\я',
		'Mar' => '\\б\\е\\р\\е\\з\\н\\я',
		'May' => '\\т\\р\\а\\в\\н\\я',
		'Nov' => '\\л\\и\\с\\т\\о\\п\\а\\д\\а',
		'Oct' => '\\ж\\о\\в\\т\\н\\я',
		'Sep' => '\\в\\е\\р\\е\\с\\н\\я',
		'apr' => 'кві',
		'april' => 'квітня',
		'aug' => 'сер',
		'august' => 'серпня',
		'before_yesterday' => 'Раніше за вчора',
		'dec' => 'гру',
		'december' => 'грудня',
		'feb' => 'лют',
		'february' => 'лютого',
		'format_date' => 'j %s Y',	// IGNORE
		'format_date_hour' => 'j %s Y \\о H\\:i',
		'fri' => 'Пт',
		'jan' => 'січ',
		'january' => 'січня',
		'jul' => 'лип',
		'july' => 'липня',
		'jun' => 'чер',
		'june' => 'червня',
		'last_2_year' => 'Минулі два роки',
		'last_3_month' => 'Минулі три місяці',
		'last_3_year' => 'Минулі три роки',
		'last_5_year' => 'Минулі пʼять років',
		'last_6_month' => 'Минулі шість місяців',
		'last_month' => 'Минулий місяць',
		'last_week' => 'Минулий тиждень',
		'last_year' => 'Минулий рік',
		'mar' => 'бер',
		'march' => 'березня',
		'may' => 'тра',
		'may_' => 'травня',
		'mon' => 'Пн',
		'month' => 'місяці',
		'nov' => 'лис',
		'november' => 'листопада',
		'oct' => 'жов',
		'october' => 'жовтня',
		'sat' => 'Сб',
		'sep' => 'вер',
		'september' => 'вересня',
		'sun' => 'Нд',
		'thu' => 'Чт',
		'today' => 'Сьогодні',
		'tue' => 'Вт',
		'wed' => 'Ср',
		'yesterday' => 'Вчора',
	),
	'dir' => 'ltr',	// IGNORE
	'freshrss' => array(
		'_' => 'FreshRSS',	// IGNORE
		'about' => 'Про FreshRSS',
	),
	'interval' => array(
		'day' => array(
			0 => '%d день тому',
			1 => '%d дні тому',
			2 => '%d днів тому',
		),
		'hour' => array(
			0 => '%d година тому',
			1 => '%d години тому',
			2 => '%d годин тому',
		),
		'justnow' => 'щойно',
		'minute' => array(
			0 => '%d хвилина тому',
			1 => '%d хвилини тому',
			2 => '%d хвилин тому',
		),
		'month' => array(
			0 => '%d місяць тому',
			1 => '%d місяці тому',
			2 => '%d місяців тому',
		),
		'second' => array(
			0 => '%d секунда тому',
			1 => '%d секунди тому',
			2 => '%d секунд тому',
		),
		'year' => array(
			0 => '%d рік тому',
			1 => '%d роки тому',
			2 => '%d років тому',
		),
	),
	'js' => array(
		'category_empty' => 'Порожня категорія',
		'confirm_action' => 'Точно виконати цю дію? Її неможливо скасувати!',
		'confirm_action_feed_cat' => 'Точно виконати цю дію? Ви втратите повʼязані вподобання й користувацькі запити. Дію неможливо скасувати!',
		'confirm_exit_slider' => 'Точно відкинути незбережені параметри?',
		'feedback' => array(
			'body_new_articles' => array(
				0 => 'Наявні нові статті (%d) у FreshRSS.',	// DIRTY - There is %d new article to read on FreshRSS.
				1 => 'Наявні нові статті (%d) у FreshRSS.',	// DIRTY - There are %d new articles to read on FreshRSS.
				2 => 'Наявні нові статті (%d) у FreshRSS.',	// DIRTY - There are %d new articles to read on FreshRSS.
			),
			'body_unread_articles' => array(
				0 => '(непрочитано: %d)',	// DIRTY - (unread: %d)
				1 => '(непрочитано: %d)',	// DIRTY - (unread: %d)
				2 => '(непрочитано: %d)',	// DIRTY - (unread: %d)
			),
			'request_failed' => 'Не вдалося виконати запит. Можливо, інтернет-зʼєднання нестабільне.',
			'title_new_articles' => 'FreshRSS: нові статті!',
		),
		'labels_empty' => 'Міток нема',
		'new_article' => 'Наявні нові статті. Натисніть, щоб оновити сторінку.',
		'should_be_activated' => 'Слід увімкнути JavaScript',
		'unsafe_csp_header' => 'Через використовуваний CSP-заголовок FreshRSS під загрозою XSS-атак. <a target="_blank" href="https://freshrss.github.io/FreshRSS/en/admins/10_ServerConfig.html#security">Переглянути документацію</a>',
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
		'lt' => 'Lietuvių',	// TODO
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
		'about' => 'Про програму',
		'account' => 'Обліковий запис',
		'admin' => 'Адміністрування',
		'advanced_search' => 'Розширений пошук',
		'archiving' => 'Архівування',
		'authentication' => 'Вхід',
		'check_install' => 'Перевірка встановлення',
		'configuration' => 'Налаштування',
		'display' => 'Оформлення',
		'extensions' => 'Розширення',
		'logs' => 'Журнали',
		'privacy' => 'Приватність',
		'queries' => 'Користувацькі запити',
		'reading' => 'Читання',
		'search' => 'Шукати слова або #теги',
		'search_help' => 'Перегляньте документацію складніших <a href="https://freshrss.github.io/FreshRSS/en/users/10_filter.html#with-the-search-field" target="_blank">параметрів пошуку</a>',
		'sharing' => 'Поширення',
		'shortcuts' => 'Клавіші',
		'stats' => 'Статистика',
		'system' => 'Налаштування системи',
		'update' => 'Оновити',
		'user_management' => 'Керувати користувачами',
		'user_profile' => 'Профіль',
	),
	'period' => array(
		'days' => 'д.',
		'hours' => 'год',
		'months' => 'міс.',
		'weeks' => 'тижд',
		'years' => 'р.',
	),
	'readme' => array(
		'contribute' => 'долучитися',
		'language' => 'Мова',
		'translated' => 'Поступ',
	),
	'search' => array(
		'advanced_search_help' => 'Форма допомагає складати пошукові запити. Але вручну написані запити ще потужніші.',
		'authors' => 'Автори',
		'categories' => 'Категорії',
		'content' => 'Текст',
		'date_from' => 'Від',
		'date_modified' => 'Дата зміни на сервері',
		'date_past' => 'У минулому',
		'date_published' => 'Дата оприлюденння',
		'date_range' => 'Часовий проміжок',
		'date_received' => 'Дата отримання',
		'date_to' => 'До',
		'date_user' => 'Дата користувацької зміни',
		'feeds' => 'Стрічки',
		'free_text' => 'Вільний текст',
		'free_text_help' => 'Пошук і в заголовку, і в тексті',
		'full_documentation' => 'Докладніше в <a href="https://freshrss.github.io/FreshRSS/en/users/10_filter.html#with-the-search-field" target="_blank">документації з пошуку</a>',
		'labels' => 'Мої мітки',
		'multiple_help' => 'Виберіть одне чи декілька (затиснувши <kbd>Ctrl</kbd> чи <kbd>Cmd</kbd>)',
		'sources' => 'Джерела',
		'tags' => 'Теги статей',
		'text' => 'Текстовий пошук',
		'text_help' => 'Декілька рядків сполучаються логічним <i>або</i>. Також підтримуються <a href="https://freshrss.github.io/FreshRSS/en/users/10_filter.html#regex" target="_blank">регулярні вирази</a>.',
		'text_placeholder' => 'Ключове слово',
		'title' => 'Заголовок',
		'url' => 'URL-адреса',
		'user_queries' => 'Користувацькі запити',
	),
	'share' => array(
		'Known' => 'Сайти на Known',
		'archiveIS' => 'archive.is',	// IGNORE
		'archiveORG' => 'archive.org',	// IGNORE
		'archivePH' => 'archive.ph',	// IGNORE
		'bluesky' => 'Bluesky',	// IGNORE
		'buffer' => 'Buffer',	// IGNORE
		'clipboard' => 'Копіювати посилання',
		'diaspora' => 'Diaspora*',	// IGNORE
		'email' => 'Електронна пошта',
		'email-webmail-firefox-fix' => 'Електронна пошта (веб-версія — виправлення для Firefox)',
		'facebook' => 'Facebook',	// IGNORE
		'gnusocial' => 'GNU social',	// IGNORE
		'jdh' => 'Journal du hacker',	// IGNORE
		'lemmy' => 'Lemmy',	// IGNORE
		'linkace' => 'LinkAce',	// IGNORE
		'linkding' => 'Linkding',	// IGNORE
		'linkedin' => 'LinkedIn',	// IGNORE
		'mastodon' => 'Mastodon',	// IGNORE
		'movim' => 'Movim',	// IGNORE
		'nextcloud-bookmarks' => 'Nextcloud Закладки',	// DIRTY - Nextcloud Bookmarks
		'omnivore' => 'Omnivore',	// IGNORE
		'piefed' => 'PieFed',	// IGNORE
		'pinboard' => 'Pinboard',	// IGNORE
		'pinterest' => 'Pinterest',	// IGNORE
		'print' => 'Друк',
		'raindrop' => 'Raindrop.io',	// IGNORE
		'reddit' => 'Reddit',	// IGNORE
		'shaarli' => 'Shaarli',	// IGNORE
		'telegram' => 'Telegram',	// IGNORE
		'twitter' => 'X (Twitter)',	// IGNORE
		'wallabag' => 'wallabag v1',	// IGNORE
		'wallabagv2' => 'wallabag v2',	// IGNORE
		'web-sharing-api' => 'Системне поширення',
		'whatsapp' => 'Whatsapp',	// IGNORE
		'xing' => 'Xing',	// IGNORE
	),
	'short' => array(
		'attention' => 'Увага!',
		'blank_to_disable' => 'Щоб вимкнути, залиште порожнім',
		'by_author' => 'Від:',
		'by_default' => 'Типово',
		'damn' => 'Йой!',
		'default_category' => 'Без категорії',
		'no' => 'Ні',
		'not_applicable' => 'Недоступно',
		'ok' => 'Гаразд!',
		'or' => 'чи',
		'yes' => 'Так',
	),
	'stream' => array(
		'load_more' => 'Завантажити більше статей',
		'mark_all_read' => 'Позначити всі прочитаними',
		'nothing_to_load' => 'Більше статей нема',
	),
);
