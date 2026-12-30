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
		'finish' => 'مراحل نصب به پایان رسید',
		'fix_errors_before' => 'لطفاً تمام خطاها را قبل از رفتن به مرحله بعد برطرف کنید.',
		'keep_install' => 'پیکربندی قبلی را حفظ کنید',
		'next_step' => 'به مرحله بعد بروید',
		'reinstall' => 'نصب مجدد FreshRSS',
	),
	'bdd' => array(
		'_' => 'پایگاه داده',
		'conf' => array(
			'_' => 'پیکربندی پایگاه داده',
			'ko' => 'پیکربندی پایگاه داده خود را بررسی کنید.',
			'ok' => 'تنظیمات پایگاه داده ذخیره شد.',
		),
		'host' => 'هاست',
		'password' => 'رمز عبور پایگاه داده',
		'prefix' => 'پیشوند جدول',
		'type' => 'نوع پایگاه داده',
		'username' => 'نام کاربری پایگاه داده',
	),
	'check' => array(
		'_' => 'بررسی‌ها',
		'already_installed' => 'تشخیص دادیم که FreshRSS قبلاً نصب شده است.',
		'cache' => array(
			'nok' => 'مجوزهای دایرکتوری <em>%1$s</em> را برای کاربر <em>%2$s</em> بررسی کنید. سرور وب به دسترسی نوشتن نیاز دارد.',
			'ok' => 'مجوزهای موجود در فهرست حافظه پنهان خوب است.',
		),
		'ctype' => array(
			'nok' => 'کتابخانه مورد نیاز برای بررسی نوع کاراکتر (php-ctype) را نمی‌توان پیدا کرد.',
			'ok' => 'شما کتابخانه مورد نیاز برای بررسی نوع کاراکتر (ctype) را دارید.',
		),
		'curl' => array(
			'nok' => 'کتابخانه cURL (بسته php-curl) پیدا نشد.',
			'ok' => 'شما کتابخانه cURL را دارید.',
		),
		'data' => array(
			'nok' => 'مجوزهای دایرکتوری <em>%1$s</em> را برای کاربر <em>%2$s</em> بررسی کنید. سرور HTTP باید مجوز نوشتن داشته باشد.',
			'ok' => 'مجوزهای مربوط به دایرکتوری داده خوب است.',
		),
		'database-connection' => array(
			'nok' => 'خطا در اتصال به پایگاه داده.',
			'ok' => 'اتصال به پایگاه داده درست است.',
		),
		'database-table' => array(
			'nok' => 'جدول پایگاه داده "%s" ناقص است.',
			'ok' => 'جدول پایگاه داده "%s" درست است.',
		),
		'database-tables' => array(
			'nok' => 'برخی جدول‌های پایگاه داده وجود ندارند.',
			'ok' => 'همه جدول‌های پایگاه داده وجود دارند.',
		),
		'database-title' => 'پایگاه داده',
		'docroot' => array(
			'nok' => 'Your web server document root does not seem to point to the <code>./p/</code> folder. Other folders such as <code>./data/</code> may be publicly accessible.',	// TODO
			'ok' => 'Your web server document root correctly points to the <code>./p/</code> folder.',	// TODO
		),
		'dom' => array(
			'nok' => 'کتابخانه مورد نیاز برای مرور DOM را نمی‌توان پیدا کرد.',
			'ok' => 'شما کتابخانه مورد نیاز برای مرور DOM را دارید.',
		),
		'favicons' => array(
			'nok' => 'مجوزهای دایرکتوری <em>%1$s</em> را برای کاربر <em>%2$s</em> بررسی کنید. سرور HTTP باید مجوز نوشتن داشته باشد.',
			'ok' => 'دسترسی‌ها به پوشه‌ی favicons خوب است.',
		),
		'fileinfo' => array(
			'nok' => 'نمی‌توانم کتابخانه‌ی PHP fileinfo (بسته‌ی fileinfo) را پیدا کنم.',
			'ok' => 'شما کتابخانه fileinfo را دارید.',
		),
		'files' => ' نصب فایل',
		'gmp' => array(
			'nok' => 'Cannot find the required GMP extension for 32-bit PHP (php-gmp package).',	// TODO
			'ok' => 'You have the GMP extension required for 32-bit PHP.',	// TODO
		),
		'intl-data' => array(
			'nok' => 'The recommended PHP library php-intl is present, but with a reduced locale dataset. Consider installing the package <code>icu-data-full</code> to support more languages.',	// TODO
			'ok' => 'You have the recommended PHP library php-intl with a complete locale dataset.',	// TODO
		),
		'intl' => array(
			'nok' => 'کتابخانه پیشنهادی php-intl برای بین‌المللی‌سازی پیدا نشد.',
			'ok' => 'کتابخانه پیشنهادی php-intl برای بین‌المللی‌سازی روی سیستم شما نصب است.',
		),
		'json' => array(
			'nok' => 'کتابخانه پیشنهادی برای تجزیه JSON پیدا نشد.',
			'ok' => 'شما کتابخانه پیشنهادی برای تجزیه JSON را دارید.',
		),
		'mbstring' => array(
			'nok' => 'کتابخانه ضروری mbstring جهت پشتیبانی از یونیکد پیدا نشد',
			'ok' => 'کتابخانه توصیه شده mbstring برای یونیکد روی سیستم شما نصب است.',
		),
		'pcre' => array(
			'nok' => 'کتابخانه مورد نیاز برای عبارات منظم (php-pcre) را نمی‌توان پیدا کرد',
			'ok' => 'شما کتابخانه مورد نیاز برای عبارات منظم (PCRE) را دارید.',
		),
		'pdo-mysql' => array(
			'nok' => 'درایور PDO مورد نیاز برای MySQL/MariaDB پیدا نشد.',
		),
		'pdo-pgsql' => array(
			'nok' => 'درایور PDO مورد نیاز برای PostgreSQL پیدا نشد.',
		),
		'pdo-sqlite' => array(
			'nok' => 'درایور PDO برای SQLite پیدا نشد.',
			'ok' => 'درایور PDO برای SQLite روی سیستم شما نصب است.',
		),
		'pdo' => array(
			'nok' => 'نمی‌توان PDO یا یکی از درایورهای پشتیبانی‌شده (pdo_mysql، pdo_sqlite، pdo_pgsql) را پیدا کرد.',
			'ok' => 'شما PDO و حداقل یکی از درایورهای پشتیبانی شده (pdo_mysql، pdo_sqlite، pdo_pgsql) را دارید.',
		),
		'php' => array(
			'_' => 'نصب PHP',
			'nok' => ' نسخه PHP شما %s است اما FreshRSS حداقل به نسخه %s نیاز دارد.',
			'ok' => ' نسخه PHP شما (%s) با FreshRSS سازگار است.',
		),
		'reload' => 'دوباره بررسی کنید',
		'tmp' => array(
			'nok' => 'مجوزهای دایرکتوری <em>%1$s</em> را برای کاربر <em>%2$s</em> بررسی کنید. سرور HTTP باید مجوزهای نوشتن داشته باشد.',
			'ok' => 'مجوزهای مربوط به دایرکتوری موقت خوب است.',
		),
		'tokens' => array(
			'nok' => ' مجوزهای دایرکتوری <em>./data/tokens</em> را بررسی کنید. سرور HTTP باید مجوز نوشتن داشته باشد',
			'ok' => ' مجوزهای دایرکتوری توکن ها خوب است.',
		),
		'unknown_process_username' => 'ناشناخته',
		'users' => array(
			'nok' => 'مجوزهای دایرکتوری <em>%1$s</em> را برای کاربر <em>%2$s</em> بررسی کنید. سرور HTTP باید مجوزهای نوشتن داشته باشد.',
			'ok' => 'مجوزهای مربوط به دایرکتوری کاربران خوب است.',
		),
		'xml' => array(
			'nok' => 'کتابخانه مورد نیاز برای تجزیه XML پیدا نمی‌شود.',
			'ok' => 'شما کتابخانه مورد نیاز برای تجزیه XML را دارید.',
		),
		'zip' => array(
			'nok' => ' نمی توان پسوند ZIP (بسته php-zip) را پیدا کرد.',
			'ok' => ' شما پسوند ZIP را دارید.',
		),
	),
	'conf' => array(
		'_' => 'پیکربندی عمومی',
		'ok' => 'پیکربندی عمومی ذخیره شده است.',
	),
	'congratulations' => 'تبریک می‌گویم!',
	'default_user' => array(
		'_' => 'نام کاربری کاربر پیش‌فرض',
		'max_char' => '1-39 characters: letters, digits, and <code>. _ @ -</code>',	// TODO
	),
	'fix_errors_before' => 'لطفا قبل از رفتن به مرحله بعدی، خطاها را برطرف کنید.',
	'javascript_is_better' => 'FreshRSS با فعال بودن جاوااسکریپت کارآمدتر است.',
	'js' => array(
		'confirm_reinstall' => 'با نصب مجدد FreshRSS، تنظیمات قبلی خود را از دست خواهید داد. آیا مطمئن هستید که می‌خواهید ادامه دهید؟',
	),
	'language' => array(
		'_' => 'زبان',
		'choose' => 'یک زبان برای FreshRSS انتخاب کنید',
		'defined' => 'زبان تعریف شده است.',
	),
	'missing_applied_migrations' => 'مشکلی پیش آمده است؛ شما باید یک فایل خالی <em>%s</em> به صورت دستی ایجاد کنید.',
	'ok' => 'مراحل نصب با موفقیت انجام شد.',
	'session' => array(
		'nok' => 'به نظر می‌رسد وب سرور برای کوکی‌های مورد نیاز برای جلسات PHP به طور نادرست پیکربندی شده است!',
	),
	'step' => 'مرحله %d',
	'steps' => 'مراحل',
	'this_is_the_end' => 'پایان',
	'title' => 'نصب · FreshRSS',
);
