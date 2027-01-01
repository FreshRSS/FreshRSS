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
		'finish' => 'इंस्टॉलेशन पूरा करें',
		'fix_errors_before' => 'अगले चरण पर जाने से पहले कृपया सभी त्रुटियां ठीक करें।',
		'keep_install' => 'पिछला कॉन्फ़िगरेशन रखें',
		'next_step' => 'अगले चरण पर जाएं',
		'reinstall' => 'FreshRSS फिर से इंस्टॉल करें',
	),
	'bdd' => array(
		'_' => 'डेटाबेस',
		'conf' => array(
			'_' => 'डेटाबेस कॉन्फ़िगरेशन',
			'ko' => 'अपना डेटाबेस कॉन्फ़िगरेशन जांचें।',
			'ok' => 'डेटाबेस कॉन्फ़िगरेशन सहेज लिया गया है।',
		),
		'host' => 'होस्ट',
		'password' => 'डेटाबेस पासवर्ड',
		'prefix' => 'टेबल प्रीफ़िक्स',
		'type' => 'डेटाबेस का प्रकार',
		'username' => 'डेटाबेस यूज़रनेम',
	),
	'check' => array(
		'_' => 'जांच',
		'already_installed' => 'हमें पता चला है कि FreshRSS पहले से इंस्टॉल है!',
		'cache' => array(
			'nok' => '<em>%2$s</em> यूज़र के लिए <em>%1$s</em> डायरेक्टरी की अनुमतियां जांचें। HTTP सर्वर के पास लिखने की अनुमति होनी चाहिए।',
			'ok' => 'कैश डायरेक्टरी की अनुमतियां ठीक हैं।',
		),
		'ctype' => array(
			'nok' => 'अक्षरों के प्रकार की जांच के लिए ज़रूरी लाइब्रेरी (php-ctype) नहीं मिली।',
			'ok' => 'अक्षरों के प्रकार की जांच के लिए ज़रूरी लाइब्रेरी (ctype) आपके पास है।',
		),
		'curl' => array(
			'nok' => 'ज़रूरी cURL लाइब्रेरी (php-curl पैकेज) नहीं मिली।',
			'ok' => 'ज़रूरी cURL लाइब्रेरी आपके पास है।',
		),
		'data' => array(
			'nok' => '<em>%2$s</em> यूज़र के लिए <em>%1$s</em> डायरेक्टरी की अनुमतियां जांचें। HTTP सर्वर के पास लिखने की अनुमति होनी चाहिए।',
			'ok' => 'डेटा डायरेक्टरी की अनुमतियां ठीक हैं।',
		),
		'database-connection' => array(
			'nok' => 'डेटाबेस कनेक्शन में त्रुटि।',
			'ok' => 'डेटाबेस कनेक्शन ठीक है।',
		),
		'database-table' => array(
			'nok' => 'डेटाबेस टेबल "%s" अधूरी है।',
			'ok' => 'डेटाबेस टेबल "%s" ठीक है।',
		),
		'database-tables' => array(
			'nok' => 'कुछ डेटाबेस टेबल मौजूद नहीं हैं।',
			'ok' => 'सभी डेटाबेस टेबल मौजूद हैं।',
		),
		'database-title' => 'डेटाबेस',
		'docroot' => array(
			'nok' => 'आपके वेब सर्वर का डॉक्यूमेंट रूट <code>./p/</code> फ़ोल्डर की ओर इशारा करता नहीं दिखता। <code>./data/</code> जैसे दूसरे फ़ोल्डर सार्वजनिक रूप से खुले हो सकते हैं।',
			'ok' => 'आपके वेब सर्वर का डॉक्यूमेंट रूट सही तरह से <code>./p/</code> फ़ोल्डर की ओर इशारा करता है।',
		),
		'dom' => array(
			'nok' => 'DOM ब्राउज़ करने के लिए ज़रूरी लाइब्रेरी नहीं मिली।',
			'ok' => 'DOM ब्राउज़ करने के लिए ज़रूरी लाइब्रेरी आपके पास है।',
		),
		'favicons' => array(
			'nok' => '<em>%2$s</em> यूज़र के लिए <em>%1$s</em> डायरेक्टरी की अनुमतियां जांचें। HTTP सर्वर के पास लिखने की अनुमति होनी चाहिए।',
			'ok' => 'फ़ेविकॉन डायरेक्टरी की अनुमतियां ठीक हैं।',
		),
		'fileinfo' => array(
			'nok' => 'सुझाई गई PHP fileinfo लाइब्रेरी (fileinfo पैकेज) नहीं मिली।',
			'ok' => 'सुझाई गई PHP fileinfo लाइब्रेरी (fileinfo पैकेज) आपके पास है।',
		),
		'files' => 'फ़ाइल इंस्टॉलेशन',
		'gmp' => array(
			'nok' => '32-बिट PHP के लिए ज़रूरी GMP एक्सटेंशन (php-gmp पैकेज) नहीं मिला।',
			'ok' => '32-बिट PHP के लिए ज़रूरी GMP एक्सटेंशन आपके पास है।',
		),
		'intl-data' => array(
			'nok' => 'The recommended PHP library php-intl is present, but with a reduced locale dataset. Consider installing the package <code>icu-data-full</code> to support more languages.',	// TODO
			'ok' => 'You have the recommended PHP library php-intl with a complete locale dataset.',	// TODO
		),
		'intl' => array(
			'nok' => 'अंतरराष्ट्रीयकरण के लिए सुझाई गई php-intl लाइब्रेरी नहीं मिली।',
			'ok' => 'अंतरराष्ट्रीयकरण के लिए सुझाई गई php-intl लाइब्रेरी आपके पास है।',
		),
		'json' => array(
			'nok' => 'JSON पार्स करने के लिए ज़रूरी लाइब्रेरी नहीं मिली।',
			'ok' => 'JSON पार्स करने के लिए ज़रूरी लाइब्रेरी आपके पास है।',
		),
		'mbstring' => array(
			'nok' => 'Unicode के लिए सुझाई गई mbstring लाइब्रेरी नहीं मिली।',
			'ok' => 'Unicode के लिए सुझाई गई mbstring लाइब्रेरी आपके पास है।',
		),
		'pcre' => array(
			'nok' => 'रेगुलर एक्सप्रेशन के लिए ज़रूरी लाइब्रेरी (php-pcre) नहीं मिली।',
			'ok' => 'रेगुलर एक्सप्रेशन के लिए ज़रूरी लाइब्रेरी (PCRE) आपके पास है।',
		),
		'pdo-mysql' => array(
			'nok' => 'MySQL/MariaDB के लिए ज़रूरी PDO ड्राइवर नहीं मिला।',
		),
		'pdo-pgsql' => array(
			'nok' => 'PostgreSQL के लिए ज़रूरी PDO ड्राइवर नहीं मिला।',
		),
		'pdo-sqlite' => array(
			'nok' => 'SQLite के लिए PDO ड्राइवर नहीं मिला।',
			'ok' => 'SQLite के लिए PDO ड्राइवर आपके पास है।',
		),
		'pdo' => array(
			'nok' => 'PDO या समर्थित ड्राइवरों (pdo_sqlite, pdo_pgsql, pdo_mysql) में से कोई एक नहीं मिला।',
			'ok' => 'PDO और समर्थित ड्राइवरों (pdo_sqlite, pdo_pgsql, pdo_mysql) में से कम से कम एक आपके पास है।',
		),
		'php' => array(
			'_' => 'PHP इंस्टॉलेशन',
			'nok' => 'आपका PHP वर्शन %s है, लेकिन FreshRSS को कम से कम वर्शन %s चाहिए।',
			'ok' => 'आपका PHP वर्शन (%s) FreshRSS के साथ संगत है।',
		),
		'reload' => 'फिर से जांचें',
		'tmp' => array(
			'nok' => '<em>%2$s</em> यूज़र के लिए <em>%1$s</em> डायरेक्टरी की अनुमतियां जांचें। HTTP सर्वर के पास लिखने की अनुमतियां होनी चाहिए।',
			'ok' => 'अस्थायी डायरेक्टरी की अनुमतियां ठीक हैं।',
		),
		'tokens' => array(
			'nok' => '<em>./data/tokens</em> डायरेक्टरी की अनुमतियां जांचें। HTTP सर्वर के पास लिखने की अनुमति होनी चाहिए',
			'ok' => 'टोकन डायरेक्टरी की अनुमतियां ठीक हैं।',
		),
		'unknown_process_username' => 'अज्ञात',
		'users' => array(
			'nok' => '<em>%2$s</em> यूज़र के लिए <em>%1$s</em> डायरेक्टरी की अनुमतियां जांचें। HTTP सर्वर के पास लिखने की अनुमतियां होनी चाहिए।',
			'ok' => 'यूज़र डायरेक्टरी की अनुमतियां ठीक हैं।',
		),
		'xml' => array(
			'nok' => 'XML पार्स करने के लिए ज़रूरी लाइब्रेरी नहीं मिली।',
			'ok' => 'XML पार्स करने के लिए ज़रूरी लाइब्रेरी आपके पास है।',
		),
		'zip' => array(
			'nok' => 'ZIP के लिए सुझाया गया एक्सटेंशन (php-zip पैकेज) नहीं मिला।',
			'ok' => 'ZIP के लिए सुझाया गया एक्सटेंशन (php-zip पैकेज) आपके पास है।',
		),
	),
	'conf' => array(
		'_' => 'सामान्य कॉन्फ़िगरेशन',
		'ok' => 'सामान्य कॉन्फ़िगरेशन सहेज लिया गया है।',
	),
	'congratulations' => 'बधाई हो!',
	'default_user' => array(
		'_' => 'डिफ़ॉल्ट यूज़र का यूज़रनेम',
		'max_char' => '1-39 अक्षर: अक्षर, अंक, और <code>. _ @ -</code>',
	),
	'fix_errors_before' => 'अगले चरण पर जाने से पहले कृपया त्रुटियां ठीक करें।',
	'javascript_is_better' => 'JavaScript चालू होने पर FreshRSS इस्तेमाल करना ज़्यादा आसान है',
	'js' => array(
		'confirm_reinstall' => 'FreshRSS फिर से इंस्टॉल करने पर आपका पिछला कॉन्फ़िगरेशन खो जाएगा। क्या आप सच में जारी रखना चाहते हैं?',
	),
	'language' => array(
		'_' => 'भाषा',
		'choose' => 'FreshRSS के लिए भाषा चुनें',
		'defined' => 'भाषा सेट कर दी गई है।',
	),
	'missing_applied_migrations' => 'कुछ गलत हो गया; आपको खुद एक खाली फ़ाइल <em>%s</em> बनानी चाहिए।',
	'ok' => 'इंस्टॉलेशन सफल रहा।',
	'session' => array(
		'nok' => 'PHP सेशन के लिए ज़रूरी कुकीज़ के लिहाज़ से वेब सर्वर का कॉन्फ़िगरेशन गलत लगता है!',
	),
	'step' => 'चरण %d',
	'steps' => 'चरण',
	'this_is_the_end' => 'यह अंत है',
	'title' => 'इंस्टॉलेशन · FreshRSS',
);
