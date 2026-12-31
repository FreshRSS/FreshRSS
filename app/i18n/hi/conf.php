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
		'_' => 'आर्काइविंग',
		'exception' => 'हटाने के अपवाद',
		'help' => 'हर फ़ीड की अपनी सेटिंग्स में और विकल्प उपलब्ध हैं',
		'keep_favourites' => 'पसंदीदा लेख कभी न हटाएं',
		'keep_labels' => 'लेबल वाले लेख कभी न हटाएं',
		'keep_max' => 'हर फ़ीड में रखे जाने वाले लेखों की अधिकतम संख्या',
		'keep_min_by_feed' => 'हर फ़ीड में रखे जाने वाले लेखों की न्यूनतम संख्या',
		'keep_period' => 'रखे जाने वाले लेखों की अधिकतम उम्र',
		'keep_unreads' => 'अपठित लेख कभी न हटाएं',
		'maintenance' => 'रखरखाव',
		'optimize' => 'डेटाबेस ऑप्टिमाइज़ करें',
		'optimize_help' => 'डेटाबेस का आकार कम करने के लिए कभी-कभी चलाएं',
		'policy' => 'हटाने की नीति',
		'policy_warning' => 'अगर हटाने की कोई नीति नहीं चुनी गई, तो हर लेख रखा जाएगा।',
		'purge_now' => 'अभी हटाएं',
		'title' => 'आर्काइविंग',
		'ttl' => 'इससे ज़्यादा बार अपने-आप रीफ़्रेश न करें',
	),
	'display' => array(
		'_' => 'डिस्प्ले',
		'article' => array(
			'authors_date' => array(
				'_' => 'लेखक और तारीख',
				'both' => 'हेडर और फ़ुटर में',
				'footer' => 'फ़ुटर में',
				'header' => 'हेडर में',
				'none' => 'कहीं नहीं',
			),
			'feed_name' => array(
				'above_title' => 'शीर्षक/टैग के ऊपर',
				'none' => 'कहीं नहीं',
				'with_authors' => 'लेखक और तारीख वाली पंक्ति में',
			),
			'feed_title' => 'फ़ीड का शीर्षक',
			'icons' => array(
				'_' => 'लेख के आइकन की जगह<br /><small>(सिर्फ़ रीडिंग व्यू में)</small>',
				'above_title' => 'शीर्षक के ऊपर',
				'with_authors' => 'लेखक और तारीख वाली पंक्ति में',
			),
			'tags' => array(
				'_' => 'टैग',
				'both' => 'हेडर और फ़ुटर में',
				'footer' => 'फ़ुटर में',
				'header' => 'हेडर में',
				'none' => 'कहीं नहीं',
			),
			'tags_max' => array(
				'_' => 'दिखाए जाने वाले टैग की अधिकतम संख्या',
				'help' => '0 का मतलब: सभी टैग दिखाएं और उन्हें समेटें नहीं',
			),
		),
		'darkMode' => array(
			'_' => 'ऑटोमैटिक डार्क मोड',
			'auto' => 'ऑटो',
			'help' => 'सिर्फ़ संगत थीम के लिए',
			'no' => 'नहीं',
		),
		'date_format' => array(
			'_' => 'Date format',	// TODO
			'help' => 'An <a href="https://unicode-org.github.io/icu/userguide/format_parse/datetime/#date-field-symbol-table" target="_blank">ICU pattern</a> such as <kbd>yyyy-MM-dd HH:mm</kbd>, or leave blank for the default of the language. Requires the PHP <code>intl</code> extension.',	// TODO
		),
		'display_enclosures' => 'अटैचमेंट (enclosures) दिखाएं',
		'headline' => array(
			'articles_header_footer' => 'लेख: हेडर/फ़ुटर',
		),
		'icon' => array(
			'bottom_line' => 'नीचे की पंक्ति',
			'display_authors' => 'लेखक',
			'entry' => 'लेख के आइकन',
			'publication_date' => 'प्रकाशन की तारीख',
			'related_tags' => 'लेख के टैग',
			'sharing' => 'शेयरिंग',
			'summary' => 'सारांश',
			'top_line' => 'ऊपर की पंक्ति',
		),
		'language' => 'भाषा',
		'notif_html5' => array(
			'seconds' => 'सेकंड (0 का मतलब कोई टाइमआउट नहीं)',
			'timeout' => 'HTML5 सूचना का टाइमआउट',
		),
		'show_nav_buttons' => 'नेविगेशन बटन दिखाएं',
		'show_title_unread' => 'शीर्षक में अपठित लेखों की संख्या दिखाएं',
		'show_unread_count' => array(
			'_' => 'साइडबार में अपठित गिनती दिखाएं',
			'all' => 'सभी श्रेणियों और फ़ीड के लिए',
			'important' => 'सिर्फ़ महत्वपूर्ण फ़ीड के लिए',
			'important_locked' => 'महत्वपूर्ण फ़ीड हमेशा अपनी अपठित गिनती दिखाती हैं।',
			'none' => 'कभी नहीं',
		),
		'sidebar_hidden_by_default' => 'साइडबार डिफ़ॉल्ट रूप से छिपाएं',
		'theme' => array(
			'_' => 'थीम',
			'deprecated' => array(
				'_' => 'अप्रचलित',
				'description' => 'यह थीम अब सपोर्ट नहीं की जाती और <a href="https://freshrss.github.io/FreshRSS/en/users/05_Configuration.html#theme" target="_blank">FreshRSS की किसी आने वाली रिलीज़</a> में उपलब्ध नहीं रहेगी',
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
		'theme_not_available' => '“%s” थीम अब उपलब्ध नहीं है। कृपया कोई दूसरी थीम चुनें।',
		'thumbnail' => array(
			'label' => 'थंबनेल',
			'landscape' => 'लैंडस्केप',
			'none' => 'कोई नहीं',
			'portrait' => 'पोर्ट्रेट',
			'square' => 'वर्गाकार',
		),
		'timezone' => 'टाइम ज़ोन',
		'title' => 'डिस्प्ले',
		'website' => array(
			'full' => 'आइकन और नाम',
			'icon' => 'सिर्फ़ आइकन',
			'label' => 'वेबसाइट',
			'name' => 'सिर्फ़ नाम',
			'none' => 'कुछ नहीं',
		),
		'width' => array(
			'content' => 'कंटेंट की चौड़ाई',
			'large' => 'चौड़ा',
			'medium' => 'मध्यम',
			'no_limit' => 'पूरी चौड़ाई',
			'thin' => 'संकरा',
		),
	),
	'logs' => array(
		'loglist' => array(
			'level' => 'लॉग लेवल',
			'message' => 'लॉग संदेश',
			'timestamp' => 'टाइमस्टैम्प',
		),
		'pagination' => array(
			'first' => 'पहला',
			'last' => 'आखिरी',
			'next' => 'अगला',
			'previous' => 'पिछला',
		),
	),
	'mark_read_button' => array(
		'_' => '“सभी को पढ़ा हुआ मार्क करें” बटन',
		'big' => 'बड़ा',
		'none' => 'कोई नहीं',
		'small' => 'छोटा',
	),
	'notification' => array(
		'html5_enable_notif' => 'सूचना चालू करें',
	),
	'notification_timeout' => array(
		'bad' => array(
			'label' => 'चेतावनी बैनर दिखाएं',
			'seconds' => 'सेकंड (कम से कम 1)',
		),
		'good' => array(
			'label' => 'पुष्टि बैनर दिखाएं',
			'seconds' => 'सेकंड (0 का मतलब नहीं दिखेगा)',
		),
	),
	'privacy' => array(
		'_' => 'प्राइवेसी',
		'retrieve_extension_list' => 'एक्सटेंशन की सूची लाएं',
		'send_referrer_allowlist' => 'वे साइट जिन्हें आपके सर्वर का पता देखने की अनुमति है (%s)',
	),
	'profile' => array(
		'_' => 'प्रोफ़ाइल मैनेजमेंट',
		'api' => array(
			'_' => 'API से बाहरी एक्सेस',
			'api_not_set' => 'API पासवर्ड सेट नहीं है',
			'api_set' => 'API पासवर्ड सेट है',
			'check_link' => 'API की स्थिति यहां जांचें: <kbd><a href="../api/" target="_blank">%s</a></kbd>',
			'disabled' => 'API एक्सेस बंद है।',
			'documentation_link' => '<a href="https://freshrss.github.io/FreshRSS/en/users/06_Mobile_access.html#access-via-mobile-app" target="_blank">दस्तावेज़ और जाने-माने ऐप की सूची</a> देखें',
			'help' => '<a href="https://freshrss.github.io/FreshRSS/en/users/06_Mobile_access.html#access-via-mobile-app" target=_blank>दस्तावेज़</a> देखें',
			'security_warning' => 'HTTPS इस्तेमाल करें। API पासवर्ड सादे टेक्स्ट में भेजा जाता है और GET से भेजने पर सर्वर लॉग में दिख सकता है।',
		),
		'change_password' => 'पासवर्ड बदलें',
		'confirm_new_password' => 'नए पासवर्ड की पुष्टि करें',
		'current_password' => 'मौजूदा पासवर्ड<br /><small>(वेब-फ़ॉर्म लॉगिन तरीके के लिए)</small>',
		'delete' => array(
			'_' => 'खाता हटाना',
			'warn' => 'आपका खाता और उससे जुड़ा सारा डेटा हटा दिया जाएगा।',
		),
		'email' => 'ईमेल पता',
		'new_password' => 'नया पासवर्ड',
		'password_api' => 'API पासवर्ड<br /><small>(जैसे, मोबाइल ऐप के लिए)</small>',
		'password_format' => 'कम से कम 7 अक्षर',
		'title' => 'प्रोफ़ाइल',
	),
	'query' => array(
		'_' => 'यूज़र क्वेरी',
		'create' => 'नई यूज़र क्वेरी बनाएं',
		'deprecated' => 'यह क्वेरी अब मान्य नहीं है। इसमें बताई गई श्रेणी या फ़ीड हटा दी गई है।',
		'description' => 'विवरण',
		'filter' => array(
			'_' => 'लागू फ़िल्टर:',
			'categories' => 'श्रेणी के अनुसार दिखाएं',
			'feeds' => 'फ़ीड के अनुसार दिखाएं',
			'include_article_tags_label' => 'फ़ीड से आए लेख टैग शामिल करें',
			'include_user_labels_label' => 'यूज़र लेबल इस प्रीफ़िक्स के साथ शामिल करें:',
			'order' => 'इसके अनुसार क्रमबद्ध करें',
			'search' => 'एक्सप्रेशन',
			'shareOpml' => 'संबंधित श्रेणियों और फ़ीड को OPML से शेयर करना चालू करें',
			'shareRss' => 'HTML &amp; RSS से शेयर करना चालू करें',
			'state' => 'स्थिति',
			'tags' => 'लेबल के अनुसार दिखाएं',
			'type' => 'प्रकार',
		),
		'get_A' => 'सभी फ़ीड दिखाएं, वे भी जो अपनी श्रेणी में दिखती हैं',
		'get_Z' => 'सभी फ़ीड दिखाएं, आर्काइव की गई फ़ीड भी',
		'get_all' => 'सभी लेख दिखाएं',
		'get_all_labels' => 'किसी भी लेबल वाले लेख दिखाएं',
		'get_category' => '“%s” श्रेणी दिखाएं',
		'get_favorite' => 'पसंदीदा लेख दिखाएं',
		'get_feed' => '“%s” फ़ीड दिखाएं',
		'get_important' => 'महत्वपूर्ण फ़ीड के लेख दिखाएं',
		'get_label' => '“%s” लेबल वाले लेख दिखाएं',
		'help' => '<a href="https://freshrss.github.io/FreshRSS/en/users/user_queries.html" target="_blank">यूज़र क्वेरी और HTML / RSS / OPML से दोबारा शेयर करने का दस्तावेज़</a> देखें।',
		'image_url' => 'इमेज URL',
		'name' => 'नाम',
		'no_filter' => 'कोई फ़िल्टर नहीं',
		'no_queries' => array(
			'_' => 'अभी तक कोई यूज़र क्वेरी सहेजी नहीं गई है।',
			'help' => '<a href="https://freshrss.github.io/FreshRSS/en/users/user_queries.html" target="_blank">दस्तावेज़</a> देखें',
		),
		'number' => 'क्वेरी नंबर %d',
		'order_asc' => 'सबसे पुराने लेख पहले दिखाएं',
		'order_desc' => 'सबसे नए लेख पहले दिखाएं',
		'search' => '“%s” खोजें',
		'share' => array(
			'_' => 'यह क्वेरी लिंक से शेयर करें',
			'disabled' => array(
				'_' => 'बंद',
				'title' => 'शेयरिंग',
			),
			'greader' => 'GReader JSON का शेयर करने योग्य लिंक',
			'help' => 'अगर आप यह क्वेरी किसी के साथ शेयर करना चाहते हैं, तो यह लिंक दें',
			'html' => 'HTML पेज का शेयर करने योग्य लिंक',
			'opml' => 'फ़ीड की OPML सूची का शेयर करने योग्य लिंक',
			'rss' => 'RSS फ़ीड का शेयर करने योग्य लिंक',
		),
		'state_all' => 'सभी लेख दिखाएं',
		'state_favorite' => 'पसंदीदा लेख दिखाएं',
		'state_not_favorite' => 'वे लेख दिखाएं जो पसंदीदा नहीं हैं',
		'state_read' => 'पढ़े गए लेख दिखाएं',
		'state_read_favorite' => 'पढ़े गए पसंदीदा लेख दिखाएं',
		'state_read_not_favorite' => 'पढ़े गए वे लेख दिखाएं जो पसंदीदा नहीं हैं',
		'state_unread' => 'अपठित लेख दिखाएं',
		'state_unread_favorite' => 'अपठित पसंदीदा लेख दिखाएं',
		'state_unread_not_favorite' => 'अपठित वे लेख दिखाएं जो पसंदीदा नहीं हैं',
		'title' => 'यूज़र क्वेरी',
	),
	'reading' => array(
		'_' => 'पढ़ना',
		'after_onread' => '“सभी को पढ़ा हुआ मार्क करें” के बाद,',
		'always_show_favorites' => 'पसंदीदा में डिफ़ॉल्ट रूप से सभी लेख दिखाएं',
		'apply_to_individual_feed' => 'हर फ़ीड पर अलग-अलग लागू होता है',
		'articles_per_page' => 'हर पेज पर लेखों की संख्या',
		'auto_load_more' => 'पेज के नीचे पहुंचने पर और लेख लोड करें',
		'auto_remove_article' => 'पढ़ने के बाद लेख छिपाएं',
		'confirm_enabled' => '“सभी को पढ़ा हुआ मार्क करें” कार्रवाई पर पुष्टि का डायलॉग दिखाएं',
		'display_articles_unfolded' => 'लेख डिफ़ॉल्ट रूप से खुले हुए दिखाएं',
		'display_categories_unfolded' => 'खुली रहने वाली श्रेणियां',
		'headline' => array(
			'articles' => 'लेख: खोलें/बंद करें',
			'categories' => 'बायां नेविगेशन: श्रेणियां',
			'mark_as_read' => 'लेख को पढ़ा हुआ मार्क करें',
			'misc' => 'अन्य',
			'view' => 'व्यू',
		),
		'hide_read_feeds' => 'बिना अपठित लेख वाली श्रेणियां और फ़ीड छिपाएं (“सभी लेख दिखाएं” कॉन्फ़िगरेशन के साथ काम नहीं करता)',
		'img_with_lazyload' => 'तस्वीरें लोड करने के लिए <em>lazy load</em> मोड इस्तेमाल करें',
		'jump_next' => 'अगली अपठित श्रेणी या फ़ीड पर जाएं',
		'mark_updated_article_unread' => 'अपडेट हुए लेखों को अपठित मार्क करें',
		'number_divided_when_reader' => 'रीडिंग व्यू में 2 से भाग दें।',
		'read' => array(
			'article_open_on_website' => 'जब लेख उसकी मूल वेबसाइट पर खोला जाए',
			'article_viewed' => 'जब लेख देखा जाए',
			'focus' => 'जब उस पर फ़ोकस हो (महत्वपूर्ण फ़ीड को छोड़कर)',
			'keep_max_n_unread' => 'अपठित रखे जाने वाले लेखों की अधिकतम संख्या',
			'scroll' => 'स्क्रॉल करते समय (महत्वपूर्ण फ़ीड को छोड़कर)',
			'upon_gone' => 'जब वह मूल न्यूज़ फ़ीड में न रहे',
			'upon_reception' => 'लेख मिलते ही',
			'when' => 'किसी लेख को पढ़ा हुआ मार्क करें…',
			'when_same_guid_in_category' => 'अगर श्रेणी के सबसे नए <i>n</i> लेखों में वही GUID पहले से मौजूद हो',
			'when_same_title_in_category' => 'अगर श्रेणी के सबसे नए <i>n</i> लेखों में वही शीर्षक पहले से मौजूद हो',
			'when_same_title_in_feed' => 'अगर फ़ीड के सबसे नए <i>n</i> लेखों में वही शीर्षक पहले से मौजूद हो',
		),
		'show' => array(
			'_' => 'दिखाए जाने वाले लेख',
			'active_category' => 'सक्रिय श्रेणी',
			'adaptive' => 'अपठित हों तो वे दिखाएं, नहीं तो सभी लेख',
			'all_articles' => 'सभी लेख दिखाएं',
			'all_categories' => 'सभी श्रेणियां',
			'no_category' => 'कोई श्रेणी नहीं',
			'remember_categories' => 'खुली श्रेणियां याद रखें',
			'unread' => 'अपठित दिखाएं',
			'unread_or_favorite' => 'अपठित और पसंदीदा दिखाएं',
		),
		'show_fav_unread_help' => 'लेबल पर भी लागू होता है',
		'sides_close_article' => 'लेख के टेक्स्ट से बाहर क्लिक करने पर लेख बंद हो जाता है',
		'star' => array(
			'when' => 'किसी लेख को पसंदीदा मार्क करें…',
		),
		'sticky_post' => 'खुलने पर लेख को सबसे ऊपर चिपकाए रखें',
		'sticky_sort' => 'नेविगेशन के दौरान कस्टम क्रम बनाए रखें',
		'sticky_sort_help' => 'तय करता है कि आखिरी कस्टम क्रम सक्रिय रहेगा, या हर श्रेणी और फ़ीड हमेशा अपनी डिफ़ॉल्ट या ग्लोबल सेटिंग इस्तेमाल करेगी।',
		'title' => 'पढ़ना',
		'title_opens_website' => 'लेख के शीर्षक पर क्लिक करने से वह अपनी मूल वेबसाइट पर खुलता है',
		'view' => array(
			'default' => 'डिफ़ॉल्ट व्यू',
			'global' => 'ग्लोबल व्यू',
			'normal' => 'सामान्य व्यू',
			'reader' => 'रीडिंग व्यू',
		),
	),
	'sharing' => array(
		'_' => 'शेयरिंग',
		'add' => 'शेयर करने का तरीका जोड़ें',
		'bluesky' => 'Bluesky',	// IGNORE
		'deprecated' => 'यह सेवा अप्रचलित है और <a href="https://freshrss.github.io/FreshRSS/en/users/08_sharing_services.html" title="Open documentation for more information" target="_blank">आने वाली किसी रिलीज़</a> में FreshRSS से हटा दी जाएगी।',
		'diaspora' => 'Diaspora*',	// IGNORE
		'email' => 'ईमेल',
		'facebook' => 'Facebook',	// IGNORE
		'more_information' => 'ज़्यादा जानकारी',
		'print' => 'प्रिंट करें',
		'raindrop' => 'Raindrop.io',	// IGNORE
		'remove' => 'शेयर करने का तरीका हटाएं',
		'shaarli' => 'Shaarli',	// IGNORE
		'share_name' => 'दिखाया जाने वाला शेयर नाम',
		'share_url' => 'इस्तेमाल होने वाला शेयर URL',
		'title' => 'शेयरिंग',
		'twitter' => 'Twitter',	// IGNORE
		'wallabag' => 'wallabag',	// IGNORE
	),
	'shortcut' => array(
		'_' => 'शॉर्टकट',
		'article_action' => 'लेख की कार्रवाइयां',
		'auto_share' => 'शेयर करें',
		'auto_share_help' => 'अगर शेयर करने का सिर्फ़ एक तरीका है, तो वही इस्तेमाल होता है। नहीं तो, तरीके उनके नंबर से चुने जा सकते हैं।',
		'close_menus' => 'मेन्यू बंद करें',
		'collapse_article' => 'समेटें',
		'first_article' => 'पहला लेख खोलें',
		'focus_search' => 'खोज बॉक्स पर जाएं',
		'global_view' => 'ग्लोबल व्यू पर जाएं',
		'help' => 'दस्तावेज़ दिखाएं',
		'javascript' => 'शॉर्टकट इस्तेमाल करने के लिए JavaScript चालू होना चाहिए',
		'last_article' => 'आखिरी लेख खोलें',
		'load_more' => 'और लेख लोड करें',
		'mark_favorite' => 'पसंदीदा टॉगल करें',
		'mark_read' => 'पढ़ा हुआ टॉगल करें',
		'navigation' => 'नेविगेशन',
		'navigation_help' => '<kbd>⇧ Shift</kbd> के साथ, नेविगेशन शॉर्टकट फ़ीड पर लागू होते हैं।<br/><kbd>Alt ⎇</kbd> के साथ, नेविगेशन शॉर्टकट श्रेणियों पर लागू होते हैं।',
		'navigation_no_mod_help' => 'नीचे दिए नेविगेशन शॉर्टकट मॉडिफ़ायर कुंजियों के साथ काम नहीं करते।',
		'next_article' => 'अगला लेख खोलें',
		'next_unread_article' => 'अगला अपठित लेख खोलें',
		'non_standard' => 'कुछ कुंजियां (<kbd>%s</kbd>) शायद शॉर्टकट के रूप में काम न करें।',
		'normal_view' => 'सामान्य व्यू पर जाएं',
		'other_action' => 'दूसरी कार्रवाइयां',
		'previous_article' => 'पिछला लेख खोलें',
		'reading_view' => 'रीडिंग व्यू पर जाएं',
		'rss_view' => 'RSS फ़ीड के रूप में खोलें',
		'see_on_website' => 'मूल वेबसाइट पर देखें',
		'shift_for_all_read' => '+ <kbd>Alt ⎇</kbd>: पिछले लेखों को पढ़ा हुआ मार्क करें<br />+ <kbd>⇧ Shift</kbd>: सभी लेखों को पढ़ा हुआ मार्क करें',
		'skip_next_article' => 'खोले बिना अगले पर फ़ोकस करें',
		'skip_previous_article' => 'खोले बिना पिछले पर फ़ोकस करें',
		'title' => 'शॉर्टकट',
		'toggle_aside' => 'साइडबार टॉगल करें',
		'toggle_media' => 'मीडिया चलाएं/रोकें',
		'user_filter' => 'यूज़र क्वेरी पर जाएं',
		'user_filter_help' => 'अगर सिर्फ़ एक यूज़र क्वेरी है, तो वही इस्तेमाल होती है। नहीं तो, क्वेरी उनके नंबर से चुनी जा सकती हैं।',
		'views' => 'व्यू',
	),
	'user' => array(
		'articles_and_size' => '%s लेख (%s)',
		'current' => 'मौजूदा यूज़र',
		'is_admin' => 'एडमिनिस्ट्रेटर है',
		'users' => 'यूज़र',
	),
);
