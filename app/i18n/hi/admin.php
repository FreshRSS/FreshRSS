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
	'auth' => array(
		'allow_anonymous' => 'डिफ़ॉल्ट यूज़र के लेखों को बिना लॉगिन पढ़ने दें (%s)',
		'allow_anonymous_refresh' => 'लेखों को बिना लॉगिन रीफ़्रेश करने दें',
		'api_enabled' => '<abbr>API</abbr> एक्सेस की अनुमति दें <small>(मोबाइल ऐप और यूज़र क्वेरी शेयर करने के लिए ज़रूरी)</small>',
		'form' => 'वेब फ़ॉर्म (पारंपरिक)',
		'http' => 'HTTP (एडवांस्ड: वेब सर्वर, OIDC, SSO… से नियंत्रित)',
		'none' => 'कोई नहीं (खतरनाक)',
		'title' => 'प्रमाणीकरण',
		'token' => 'मास्टर प्रमाणीकरण टोकन',
		'token_help' => 'यूज़र के सभी RSS आउटपुट तक पहुंच देता है और बिना प्रमाणीकरण के फ़ीड रीफ़्रेश करने देता है:',
		'token_not_set' => 'No token set',	// TODO
		'token_remove' => 'Remove the token',	// TODO
		'token_set' => 'Token set: leave blank to keep it',	// TODO
		'type' => 'प्रमाणीकरण का तरीका',
	),
	'extensions' => array(
		'author' => 'लेखक',
		'community' => 'उपलब्ध कम्युनिटी एक्सटेंशन',
		'description' => 'विवरण',
		'disabled' => 'बंद',
		'empty_list' => 'कोई एक्सटेंशन इंस्टॉल नहीं है',
		'empty_list_help' => 'एक्सटेंशन की सूची खाली होने का कारण जानने के लिए लॉग देखें।',
		'enabled' => 'चालू',
		'is_compatible' => 'संगत है',
		'latest' => 'इंस्टॉल है',
		'name' => 'नाम',
		'no_configure_view' => 'इस एक्सटेंशन को कॉन्फ़िगर नहीं किया जा सकता।',
		'system' => array(
			'_' => 'सिस्टम एक्सटेंशन',
			'no_rights' => 'सिस्टम एक्सटेंशन (आपके पास ज़रूरी अनुमतियां नहीं हैं)',
		),
		'title' => 'एक्सटेंशन',
		'update' => 'अपडेट उपलब्ध है',
		'user' => 'यूज़र एक्सटेंशन',
		'version' => 'वर्शन',
	),
	'stats' => array(
		'_' => 'आंकड़े',
		'all_feeds' => 'सभी फ़ीड',
		'average' => 'Average (%.2f)',	// TODO
		'category' => 'श्रेणी',
		'date_published' => 'प्रकाशन की तारीख',
		'date_received' => 'मिलने की तारीख',
		'entry_count' => 'लेखों की संख्या',
		'entry_per_category' => 'हर श्रेणी में लेख',
		'entry_per_day' => 'हर दिन लेख (पिछले 30 दिन)',
		'entry_per_day_of_week' => 'हफ़्ते के हर दिन के हिसाब से (औसत: %.2f लेख)',
		'entry_per_hour' => 'हर घंटे के हिसाब से (औसत: %.2f लेख)',
		'entry_per_month' => 'हर महीने के हिसाब से (औसत: %.2f लेख)',
		'entry_repartition' => 'लेखों का बंटवारा',
		'feed' => 'फ़ीड',
		'feed_per_category' => 'हर श्रेणी में फ़ीड',
		'idle' => 'निष्क्रिय फ़ीड',
		'main' => 'मुख्य आंकड़े',
		'main_stream' => 'मुख्य स्ट्रीम',
		'nb_unreads' => 'अपठित लेखों की संख्या',
		'no_idle' => 'कोई निष्क्रिय फ़ीड नहीं है!',
		'number_entries' => '%d लेख',
		'overview' => 'सारांश',
		'percent_of_total' => 'कुल का %',
		'repartition' => 'लेखों का बंटवारा: %s',
		'status_favorites' => 'पसंदीदा',
		'status_read' => 'पढ़े गए',
		'status_total' => 'कुल',
		'status_unread' => 'अपठित',
		'title' => 'आंकड़े',
		'top_feed' => 'टॉप दस फ़ीड',
		'unread_dates' => 'सबसे ज़्यादा अपठित लेखों वाली तारीखें',
	),
	'system' => array(
		'_' => 'सिस्टम कॉन्फ़िगरेशन',
		'auto-update-url' => 'ऑटो-अपडेट सर्वर URL',
		'base-url' => array(
			'_' => 'बेस URL',
			'recommendation' => 'अपने-आप मिला सुझाव: <kbd>%s</kbd>',
		),
		'closed_registration_message' => 'रजिस्ट्रेशन बंद होने पर दिखने वाला संदेश',
		'cookie-duration' => array(
			'help' => 'सेकंड में',
			'number' => 'लॉगिन बनाए रखने की अवधि',
		),
		'default_closed_registration_message' => 'यह सर्वर अभी नए रजिस्ट्रेशन नहीं ले रहा है।',
		'force_email_validation' => 'ईमेल पते का सत्यापन ज़रूरी करें',
		'instance-name' => 'इंस्टेंस का नाम',
		'internal-host-allowlist' => array(
			'_' => 'आंतरिक होस्ट की अनुमति सूची',
			'help' => 'हर लाइन में एक एंट्री:<ul><li>एक <code>host:port</code>। जैसे <code>127.0.0.1:8080</code> या <code>rss-bridge:80</code></li><li>एक CIDR नोटेशन। जैसे किसी भी IPv4 की अनुमति के लिए <code>0.0.0.0/0</code>, किसी भी IPv6 की अनुमति के लिए <code>::/0</code></li><li>किसी भी होस्ट की अनुमति के लिए <code>*</code> (असुरक्षित)</li></ul>',
		),
		'max-categories' => 'हर यूज़र के लिए श्रेणियों की अधिकतम संख्या',
		'max-feeds' => 'हर यूज़र के लिए फ़ीड की अधिकतम संख्या',
		'override-by-env-var' => 'यह सेटिंग एनवायरनमेंट वेरिएबल <kbd>%s</kbd> से सेट होती है।',
		'registration' => array(
			'number' => 'खातों की अधिकतम संख्या',
			'select' => array(
				'label' => 'रजिस्ट्रेशन फ़ॉर्म',
				'option' => array(
					'noform' => 'बंद: कोई रजिस्ट्रेशन फ़ॉर्म नहीं',
					'nolimit' => 'चालू: खातों की कोई सीमा नहीं',
					'setaccountsnumber' => 'खातों की अधिकतम संख्या सेट करें',
				),
			),
			'status' => array(
				'disabled' => 'फ़ॉर्म बंद है',
				'enabled' => 'फ़ॉर्म चालू है',
			),
			'title' => 'यूज़र रजिस्ट्रेशन फ़ॉर्म',
		),
		'sensitive-parameter' => 'संवेदनशील पैरामीटर। <kbd>./data/config.php</kbd> में खुद बदलें',
		'tos' => array(
			'disabled' => 'नहीं दी गई हैं',
			'enabled' => '<a href="./?a=tos">चालू हैं</a>',
			'help' => '<a href="https://freshrss.github.io/FreshRSS/en/admins/12_User_management.html#enable-terms-of-service-tos" target="_blank">सेवा की शर्तें चालू करने</a> का तरीका',
		),
		'websub' => array(
			'help' => '<a href="https://freshrss.github.io/FreshRSS/en/users/WebSub.html" target="_blank">WebSub</a> के बारे में',
		),
	),
	'update' => array(
		'_' => 'FreshRSS अपडेट करें',
		'apply' => 'अपडेट शुरू करें',
		'changelog' => 'बदलावों की सूची',
		'check' => 'नए अपडेट जांचें',
		'copiedFromURL' => 'update.php को %s से ./data में कॉपी किया गया',
		'current_version' => 'अभी इंस्टॉल वर्शन',
		'last' => 'पिछली जांच',
		'loading' => 'अपडेट हो रहा है…',
		'none' => 'कोई अपडेट उपलब्ध नहीं है',
		'releaseChannel' => array(
			'_' => 'रिलीज़ चैनल',
			'edge' => 'रोलिंग रिलीज़ (“edge”)',
			'latest' => 'वर्शन वाली रिलीज़ (“latest”)',
		),
		'title' => 'FreshRSS अपडेट करें',
		'viaGit' => 'git और GitHub.com से अपडेट शुरू हुआ',
	),
	'user' => array(
		'admin' => 'एडमिनिस्ट्रेटर',
		'article_count' => 'लेख',
		'back_to_manage' => '← यूज़र सूची पर वापस जाएं',
		'create' => 'नया यूज़र बनाएं',
		'database_size' => 'डेटाबेस का आकार',
		'email' => 'ईमेल पता',
		'enabled' => 'चालू',
		'feed_count' => 'फ़ीड',
		'is_admin' => 'एडमिन है',
		'language' => 'भाषा',
		'last_user_activity' => 'यूज़र की पिछली गतिविधि',
		'list' => 'यूज़र सूची',
		'number' => '%d खाता बनाया गया है',
		'numbers' => '%d खाते बनाए गए हैं',
		'password_form' => 'पासवर्ड<br /><small>(वेब-फ़ॉर्म लॉगिन तरीके के लिए)</small>',
		'password_format' => 'कम से कम 7 अक्षर',
		'title' => 'यूज़र मैनेज करें',
		'username' => 'यूज़रनेम',
	),
);
