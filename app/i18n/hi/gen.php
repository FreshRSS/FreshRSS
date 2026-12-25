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
		'actualize' => 'फ़ीड अपडेट करें',
		'add' => 'जोड़ें',
		'back_to_rss_feeds' => '← अपनी RSS फ़ीड पर वापस जाएं',
		'cancel' => 'रद्द करें',
		'close' => 'बंद करें',
		'create' => 'बनाएं',
		'delete_all_feeds' => 'सभी फ़ीड हटाएं',
		'delete_errored_feeds' => 'त्रुटि वाली फ़ीड हटाएं',
		'delete_muted_feeds' => 'म्यूट की गई फ़ीड हटाएं',
		'demote' => 'नीचे करें',
		'disable' => 'बंद करें',
		'download' => 'डाउनलोड करें',
		'empty' => 'खाली करें',
		'enable' => 'चालू करें',
		'export' => 'एक्सपोर्ट करें',
		'filter' => 'फ़िल्टर करें',
		'import' => 'इम्पोर्ट करें',
		'load_default_shortcuts' => 'डिफ़ॉल्ट शॉर्टकट लोड करें',
		'manage' => 'मैनेज करें',
		'mark_read' => 'पढ़ा हुआ मार्क करें',
		'menu' => array(
			'open' => 'मेन्यू खोलें',
		),
		'mute_all_feeds' => 'Mute all feeds',	// TODO
		'nav_buttons' => array(
			'next' => 'अगला लेख',
			'prev' => 'पिछला लेख',
			'up' => 'ऊपर जाएं',
		),
		'open_url' => 'URL खोलें',
		'promote' => 'ऊपर करें',
		'purge' => 'हटाएं',
		'read_in_freshrss' => 'FreshRSS में पढ़ें',
		'refresh_opml' => 'OPML रीफ़्रेश करें',
		'remove' => 'हटाएं',
		'rename' => 'नाम बदलें',
		'see_website' => 'वेबसाइट देखें',
		'submit' => 'सबमिट करें',
		'truncate' => 'सभी लेख हटाएं',
		'unmute_all_feeds' => 'Unmute all feeds',	// TODO
		'update' => 'अपडेट करें',
	),
	'auth' => array(
		'accept_tos' => 'मुझे <a href="%s">सेवा की शर्तें</a> स्वीकार हैं।',
		'email' => 'ईमेल पता',
		'keep_logged_in' => 'मुझे लॉगिन रखें <small>(%s दिन)</small>',
		'login' => 'लॉगिन',
		'logout' => 'लॉगआउट',
		'password' => array(
			'_' => 'पासवर्ड',
			'format' => '<small>कम से कम 7 अक्षर</small>',
		),
		'reauth' => array(
			'confirm_discard' => 'Discard the entered password?',	// TODO
			'exit' => 'Exit reauthentication',	// TODO
			'for' => 'Required for: %s',	// TODO
			'for_item' => 'Required for: %1$s (“%2$s”)',	// TODO
			'header' => 'फिर से प्रमाणीकरण ज़रूरी है',
			'tip' => 'अगले <u>%d मिनट</u> तक आपसे दोबारा साइन इन करने को नहीं कहा जाएगा',
			'title' => 'फिर से प्रमाणीकरण',
		),
		'registration' => array(
			'_' => 'नया खाता',
			'ask' => 'खाता बनाएं?',
			'title' => 'खाता बनाना',
		),
		'username' => array(
			'_' => 'यूज़रनेम',
			'format' => '<small>1-39 अक्षर: अक्षर, अंक, और <code>. _ @ -</code></small>',
		),
	),
	'date' => array(
		'Apr' => 'अप्रैल',
		'Aug' => 'अगस्त',
		'Dec' => 'दिसंबर',
		'Feb' => 'फ़रवरी',
		'Jan' => 'जनवरी',
		'Jul' => 'जुलाई',
		'Jun' => 'जून',
		'Mar' => 'मार्च',
		'May' => 'मई',
		'Nov' => 'नवंबर',
		'Oct' => 'अक्टूबर',
		'Sep' => 'सितंबर',
		'apr' => 'अप्रैल',
		'april' => 'अप्रैल',
		'aug' => 'अगस्त',
		'august' => 'अगस्त',
		'before_yesterday' => 'कल से पहले',
		'dec' => 'दिसंबर',
		'december' => 'दिसंबर',
		'feb' => 'फ़रवरी',
		'february' => 'फ़रवरी',
		'format_date' => 'j %s Y',	// IGNORE
		'format_date_hour' => 'j %s Y, H\\:i',
		'fri' => 'शुक्र',
		'jan' => 'जनवरी',
		'january' => 'जनवरी',
		'jul' => 'जुलाई',
		'july' => 'जुलाई',
		'jun' => 'जून',
		'june' => 'जून',
		'last_2_year' => 'पिछले दो साल',
		'last_3_month' => 'पिछले तीन महीने',
		'last_3_year' => 'पिछले तीन साल',
		'last_5_year' => 'पिछले पांच साल',
		'last_6_month' => 'पिछले छह महीने',
		'last_month' => 'पिछला महीना',
		'last_week' => 'पिछला हफ़्ता',
		'last_year' => 'पिछला साल',
		'mar' => 'मार्च',
		'march' => 'मार्च',
		'may' => 'मई',
		'may_' => 'मई',
		'mon' => 'सोम',
		'month' => 'महीने',
		'nov' => 'नवंबर',
		'november' => 'नवंबर',
		'oct' => 'अक्टूबर',
		'october' => 'अक्टूबर',
		'sat' => 'शनि',
		'sep' => 'सितंबर',
		'september' => 'सितंबर',
		'sun' => 'रवि',
		'thu' => 'गुरु',
		'today' => 'आज',
		'tue' => 'मंगल',
		'wed' => 'बुध',
		'yesterday' => 'कल',
	),
	'dir' => 'ltr',	// IGNORE
	'freshrss' => array(
		'_' => 'FreshRSS',	// IGNORE
		'about' => 'FreshRSS के बारे में',
	),
	'interval' => array(
		'day' => array(
			0 => '%d दिन पहले',
			1 => '%d दिन पहले',
		),
		'hour' => array(
			0 => '%d घंटा पहले',
			1 => '%d घंटे पहले',
		),
		'justnow' => 'अभी-अभी',
		'minute' => array(
			0 => '%d मिनट पहले',
			1 => '%d मिनट पहले',
		),
		'month' => array(
			0 => '%d महीना पहले',
			1 => '%d महीने पहले',
		),
		'second' => array(
			0 => '%d सेकंड पहले',
			1 => '%d सेकंड पहले',
		),
		'year' => array(
			0 => '%d साल पहले',
			1 => '%d साल पहले',
		),
	),
	'js' => array(
		'category_empty' => 'खाली श्रेणी',
		'confirm_action' => 'क्या आप सच में यह कार्रवाई करना चाहते हैं? इसे वापस नहीं लिया जा सकता!',
		'confirm_action_feed_cat' => 'क्या आप सच में यह कार्रवाई करना चाहते हैं? इससे जुड़े पसंदीदा लेख और यूज़र क्वेरी खो जाएंगी। इसे वापस नहीं लिया जा सकता!',
		'confirm_exit_slider' => 'क्या आप सच में बिना सहेजी सेटिंग्स छोड़ना चाहते हैं?',
		'feedback' => array(
			'body_new_articles' => array(
				0 => 'FreshRSS पर पढ़ने के लिए %d नया लेख है।',
				1 => 'FreshRSS पर पढ़ने के लिए %d नए लेख हैं।',
			),
			'body_unread_articles' => array(
				0 => '(अपठित: %d)',
				1 => '(अपठित: %d)',
			),
			'request_failed' => 'एक अनुरोध विफल रहा, शायद इंटरनेट कनेक्शन की समस्या के कारण।',
			'title_new_articles' => 'FreshRSS: नए लेख!',
		),
		'labels_empty' => 'कोई लेबल नहीं',
		'new_article' => 'नए लेख उपलब्ध हैं, पेज रीफ़्रेश करने के लिए क्लिक करें।',
		'should_be_activated' => 'JavaScript चालू होना चाहिए',
		'unsafe_csp_header' => 'इस्तेमाल हो रहा CSP हेडर असुरक्षित है और FreshRSS पर XSS हमलों का खतरा हो सकता है। <a target="_blank" href="https://freshrss.github.io/FreshRSS/en/admins/10_ServerConfig.html#security">दस्तावेज़ देखें</a>',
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
		'about' => 'जानकारी',
		'account' => 'खाता',
		'admin' => 'एडमिनिस्ट्रेशन',
		'advanced_search' => 'एडवांस्ड खोज',
		'archiving' => 'आर्काइविंग',
		'authentication' => 'प्रमाणीकरण',
		'check_install' => 'इंस्टॉलेशन की जांच',
		'configuration' => 'कॉन्फ़िगरेशन',
		'display' => 'डिस्प्ले',
		'extensions' => 'एक्सटेंशन',
		'logs' => 'लॉग',
		'privacy' => 'प्राइवेसी',
		'queries' => 'यूज़र क्वेरी',
		'reading' => 'पढ़ना',
		'search' => 'शब्द या #टैग खोजें',
		'search_help' => 'एडवांस्ड <a href="https://freshrss.github.io/FreshRSS/en/users/10_filter.html#with-the-search-field" target="_blank">खोज पैरामीटर</a> के लिए दस्तावेज़ देखें',
		'sharing' => 'शेयरिंग',
		'shortcuts' => 'शॉर्टकट',
		'stats' => 'आंकड़े',
		'system' => 'सिस्टम कॉन्फ़िगरेशन',
		'update' => 'अपडेट',
		'user_management' => 'यूज़र मैनेज करें',
		'user_profile' => 'प्रोफ़ाइल',
	),
	'period' => array(
		'days' => 'दिन',
		'hours' => 'घंटे',
		'months' => 'महीने',
		'weeks' => 'हफ़्ते',
		'years' => 'साल',
	),
	'readme' => array(
		'contribute' => 'योगदान दें',
		'language' => 'भाषा',
		'translated' => 'प्रगति',
	),
	'search' => array(
		'advanced_search_help' => 'यह फ़ॉर्म खोज क्वेरी बनाने में मदद करता है, लेकिन खुद लिखी गई क्वेरी इससे भी ज़्यादा ताकतवर होती हैं।',
		'authors' => 'लेखक',
		'categories' => 'श्रेणियां',
		'content' => 'कंटेंट',
		'date_from' => 'से',
		'date_modified' => 'सर्वर पर बदलाव की तारीख',
		'date_past' => 'पिछले',
		'date_published' => 'प्रकाशन की तारीख',
		'date_range' => 'तारीख की सीमा',
		'date_received' => 'मिलने की तारीख',
		'date_to' => 'तक',
		'date_user' => 'यूज़र के बदलाव की तारीख',
		'feeds' => 'फ़ीड',
		'free_text' => 'मुक्त टेक्स्ट',
		'free_text_help' => 'शीर्षक और कंटेंट दोनों में खोजें',
		'full_documentation' => '<a href="https://freshrss.github.io/FreshRSS/en/users/10_filter.html#with-the-search-field" target="_blank">खोज का पूरा दस्तावेज़</a> देखें',
		'labels' => 'मेरे लेबल',
		'multiple_help' => 'एक या ज़्यादा चुनें (<kbd>Ctrl</kbd> या <kbd>Cmd</kbd> दबाकर रखें)',
		'sources' => 'स्रोत',
		'tags' => 'लेख के टैग',
		'text' => 'टेक्स्ट खोज',
		'text_help' => 'कई लाइनें तार्किक <i>or</i> से जोड़ी जाती हैं। <a href="https://freshrss.github.io/FreshRSS/en/users/10_filter.html#regex" target="_blank">रेगुलर एक्सप्रेशन</a> भी समर्थित हैं।',
		'text_placeholder' => 'कीवर्ड',
		'title' => 'शीर्षक',
		'url' => 'URL',	// IGNORE
		'user_queries' => 'यूज़र क्वेरी',
	),
	'share' => array(
		'Known' => 'Known पर आधारित साइट',
		'archiveIS' => 'archive.is',	// IGNORE
		'archiveORG' => 'archive.org',	// IGNORE
		'archivePH' => 'archive.ph',	// IGNORE
		'bluesky' => 'Bluesky',	// IGNORE
		'buffer' => 'Buffer',	// IGNORE
		'clipboard' => 'क्लिपबोर्ड',
		'diaspora' => 'Diaspora*',	// IGNORE
		'email' => 'ईमेल',
		'email-webmail-firefox-fix' => 'ईमेल (वेबमेल - Firefox के लिए सुधार)',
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
		'print' => 'प्रिंट करें',
		'raindrop' => 'Raindrop.io',	// IGNORE
		'reddit' => 'Reddit',	// IGNORE
		'shaarli' => 'Shaarli',	// IGNORE
		'telegram' => 'Telegram',	// IGNORE
		'twitter' => 'Twitter',	// IGNORE
		'wallabag' => 'wallabag v1',	// IGNORE
		'wallabagv2' => 'wallabag v2',	// IGNORE
		'web-sharing-api' => 'सिस्टम शेयरिंग',
		'whatsapp' => 'Whatsapp',	// IGNORE
		'xing' => 'Xing',	// IGNORE
	),
	'short' => array(
		'attention' => 'चेतावनी!',
		'blank_to_disable' => 'बंद करने के लिए खाली छोड़ें',
		'by_author' => 'लेखक:',
		'by_default' => 'डिफ़ॉल्ट रूप से',
		'damn' => 'ओह!',
		'default_category' => 'बिना श्रेणी',
		'no' => 'नहीं',
		'not_applicable' => 'उपलब्ध नहीं',
		'ok' => 'ठीक है!',
		'or' => 'या',
		'yes' => 'हां',
	),
	'stream' => array(
		'load_more' => 'और लेख लोड करें',
		'mark_all_read' => 'सभी को पढ़ा हुआ मार्क करें',
		'nothing_to_load' => 'और कोई लेख नहीं है',
	),
);
