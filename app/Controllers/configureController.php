<?php
declare(strict_types=1);

/**
 * Controller to handle every configuration options.
 */
class FreshRSS_configure_Controller extends FreshRSS_ActionController {
	/**
	 * This action is called before every other action in that class. It is
	 * the common boilerplate for every action. It is triggered by the
	 * underlying framework.
	 */
	#[\Override]
	public function firstAction(): void {
		if (!FreshRSS_Auth::hasAccess()) {
			Minz_Error::error(403);
		}
	}

	/**
	 * This action handles the display configuration page.
	 *
	 * It displays the display configuration page.
	 * If this action is reached through a POST request, it stores all new
	 * configuration values then sends a notification to the user.
	 *
	 * The options available on the page are:
	 *   - language (default: en)
	 *   - theme (default: Origin)
	 *   - darkMode (default: auto)
	 *   - content width (default: thin)
	 *   - display of read action in header
	 *   - display of favorite action in header
	 *   - display of date in header
	 *   - display of open action in header
	 *   - display of read action in footer
	 *   - display of favorite action in footer
	 *   - display of sharing action in footer
	 *   - display of article tags in footer
	 *   - display of my Labels in footer
	 *   - display of date in footer
	 *   - display of open action in footer
	 *   - display of feed title (default: above title)
	 *   - display of authors and date (default: none)
	 *   - display of article icons position (default: above title)
	 *   - display of tags (default: none)
	 *   - html5 notification timeout (default: 0)
	 * Default values are false unless specified.
	 */
	public function displayAction(): void {
		if (Minz_Request::isPost()) {
			$language = Minz_Request::paramString('language') ?: Minz_Translate::DEFAULT_LANGUAGE;
			if (Minz_Translate::exists($language)) {
				FreshRSS_Context::userConf()->language = $language;
			}
			FreshRSS_Context::userConf()->timezone = Minz_Request::paramString('timezone');
			$theme = Minz_Request::paramString('theme') ?: FreshRSS_Themes::$defaultTheme;
			if (FreshRSS_Themes::exists($theme)) {
				FreshRSS_Context::userConf()->theme = $theme;
			}
			FreshRSS_Context::userConf()->darkMode = Minz_Request::paramString('darkMode') ?: 'auto';
			FreshRSS_Context::userConf()->content_width = Minz_Request::paramString('content_width') ?: 'thin';
			FreshRSS_Context::userConf()->topline_read = Minz_Request::paramBoolean('topline_read');
			FreshRSS_Context::userConf()->topline_favorite = Minz_Request::paramBoolean('topline_favorite');
			FreshRSS_Context::userConf()->topline_myLabels = Minz_Request::paramBoolean('topline_myLabels');
			FreshRSS_Context::userConf()->topline_sharing = Minz_Request::paramBoolean('topline_sharing');
			FreshRSS_Context::userConf()->topline_date = Minz_Request::paramBoolean('topline_date');
			FreshRSS_Context::userConf()->topline_link = Minz_Request::paramBoolean('topline_link');
			FreshRSS_Context::userConf()->topline_website = Minz_Request::paramString('topline_website');
			FreshRSS_Context::userConf()->topline_thumbnail = Minz_Request::paramString('topline_thumbnail');
			FreshRSS_Context::userConf()->topline_summary = Minz_Request::paramBoolean('topline_summary');
			FreshRSS_Context::userConf()->topline_display_authors = Minz_Request::paramBoolean('topline_display_authors');
			FreshRSS_Context::userConf()->show_tags = Minz_Request::paramStringNull('show_tags') ?? '0';
			FreshRSS_Context::userConf()->show_tags_max = Minz_Request::paramInt('show_tags_max');
			FreshRSS_Context::userConf()->show_author_date = Minz_Request::paramStringNull('show_author_date') ?? '0';
			FreshRSS_Context::userConf()->show_feed_name = Minz_Request::paramStringNull('show_feed_name') ?? 't';
			FreshRSS_Context::userConf()->show_article_icons = Minz_Request::paramStringNull('show_article_icons') ?? 't';
			FreshRSS_Context::userConf()->bottomline_read = Minz_Request::paramBoolean('bottomline_read');
			FreshRSS_Context::userConf()->bottomline_favorite = Minz_Request::paramBoolean('bottomline_favorite');
			FreshRSS_Context::userConf()->bottomline_sharing = Minz_Request::paramBoolean('bottomline_sharing');
			FreshRSS_Context::userConf()->bottomline_tags = Minz_Request::paramBoolean('bottomline_tags');
			FreshRSS_Context::userConf()->bottomline_myLabels = Minz_Request::paramBoolean('bottomline_myLabels');
			FreshRSS_Context::userConf()->bottomline_date = Minz_Request::paramBoolean('bottomline_date');
			FreshRSS_Context::userConf()->bottomline_link = Minz_Request::paramBoolean('bottomline_link');
			FreshRSS_Context::userConf()->show_nav_buttons = Minz_Request::paramBoolean('show_nav_buttons');
			FreshRSS_Context::userConf()->show_title_unread = Minz_Request::paramBoolean('show_title_unread');
			$showUnreadCount = Minz_Request::paramString('show_unread_count');
			if (in_array($showUnreadCount, ['all', 'important', 'none'], true)) {
				FreshRSS_Context::userConf()->show_unread_count = $showUnreadCount;
			}
			FreshRSS_Context::userConf()->sidebar_hidden_by_default = Minz_Request::paramBoolean('sidebar_hidden_by_default');
			FreshRSS_Context::userConf()->html5_notif_timeout = max(0, Minz_Request::paramInt('html5_notif_timeout'));
			FreshRSS_Context::userConf()->html5_enable_notif = Minz_Request::paramBoolean('html5_enable_notif');
			FreshRSS_Context::userConf()->good_notification_timeout = max(0, Minz_Request::paramInt('good_notification_timeout'));
			FreshRSS_Context::userConf()->bad_notification_timeout = max(1, Minz_Request::paramInt('bad_notification_timeout'));
			FreshRSS_Context::userConf()->save();

			Minz_Session::_param('language', FreshRSS_Context::userConf()->language);
			Minz_Translate::reset(FreshRSS_Context::userConf()->language);
			invalidateHttpCache();

			Minz_Request::good(
				_t('feedback.conf.updated'),
				[ 'c' => 'configure', 'a' => 'display' ],
				notificationName: 'displayAction',
				showNotification: FreshRSS_Context::userConf()->good_notification_timeout > 0);
		}

		$this->view->themes = FreshRSS_Themes::get();

		FreshRSS_View::prependTitle(_t('conf.display.title') . ' · ');
	}

	/**
	 * This action handles the reading configuration page.
	 *
	 * It displays the reading configuration page.
	 * If this action is reached through a POST request, it stores all new
	 * configuration values then sends a notification to the user.
	 *
	 * The options available on the page are:
	 *   - number of posts per page (default: 10)
	 *   - view mode (default: normal)
	 *   - default article view (default: all)
	 *   - load automatically articles
	 *   - display expanded articles
	 *   - display expanded categories
	 *   - hide categories and feeds without unread articles
	 *   - jump on next category or feed when marked as read
	 *   - image lazy loading
	 *   - stick open articles to the top
	 *   - display a confirmation when reading all articles
	 *   - auto remove article after reading
	 *   - article order (default: DESC)
	 *   - mark articles as read when:
	 *       - displayed
	 *       - opened on site
	 *       - scrolled
	 *       - received
	 *       - focus
	 * Default values are false unless specified.
	 */
	public function readingAction(): void {
		if (Minz_Request::isPost()) {
			FreshRSS_Context::userConf()->posts_per_page = Minz_Request::paramInt('posts_per_page') ?: 10;
			$viewMode = Minz_Request::paramString('view_mode') ?: FreshRSS_ViewMode::DEFAULT_VIEW_MODE;
			if (FreshRSS_ViewMode::exists($viewMode)) {
				FreshRSS_Context::userConf()->view_mode = $viewMode;
			}
			FreshRSS_Context::userConf()->default_view = Minz_Request::paramStringNull('default_view') ?? 'adaptive';
			FreshRSS_Context::userConf()->show_fav_unread = Minz_Request::paramBoolean('show_fav_unread');
			FreshRSS_Context::userConf()->auto_load_more = Minz_Request::paramBoolean('auto_load_more');
			FreshRSS_Context::userConf()->display_posts = Minz_Request::paramBoolean('display_posts');
			FreshRSS_Context::userConf()->display_categories = Minz_Request::paramStringNull('display_categories') ?? 'active';
			FreshRSS_Context::userConf()->hide_read_feeds = Minz_Request::paramBoolean('hide_read_feeds');
			$sidebarSortFeedsBy = Minz_Request::paramStringNull('sidebar_sort_feeds_by', plaintext: true);
			FreshRSS_Context::userConf()->sidebar_sort_feeds_by = $sidebarSortFeedsBy === 'unread' ? 'unread' : 'alpha';
			FreshRSS_Context::userConf()->onread_jump_next = Minz_Request::paramBoolean('onread_jump_next');
			FreshRSS_Context::userConf()->lazyload = Minz_Request::paramBoolean('lazyload');
			FreshRSS_Context::userConf()->sides_close_article = Minz_Request::paramBoolean('sides_close_article');
			FreshRSS_Context::userConf()->title_opens_website = Minz_Request::paramBoolean('title_opens_website');
			FreshRSS_Context::userConf()->sticky_post = Minz_Request::paramBoolean('sticky_post');
			FreshRSS_Context::userConf()->sticky_sort = Minz_Request::paramBoolean('sticky_sort');
			$markReadButton = Minz_Request::paramStringNull('mark_read_button', plaintext: true);
			FreshRSS_Context::userConf()->mark_read_button = in_array($markReadButton, ['big', 'small', 'none'], true) ? $markReadButton : 'big';
			FreshRSS_Context::userConf()->reading_confirm = Minz_Request::paramBoolean('reading_confirm');
			FreshRSS_Context::userConf()->auto_remove_article = Minz_Request::paramBoolean('auto_remove_article');
			FreshRSS_Context::userConf()->mark_updated_article_unread = Minz_Request::paramBoolean('mark_updated_article_unread');

			$sorting = Minz_Request::paramString('primary_sort', plaintext: true);
			if (str_ends_with($sorting, '_asc')) {
				FreshRSS_Context::userConf()->sort_order = 'ASC';
				$sorting = substr($sorting, 0, -strlen('_asc'));
			} elseif (str_ends_with($sorting, '_desc')) {
				FreshRSS_Context::userConf()->sort_order = 'DESC';
				$sorting = substr($sorting, 0, -strlen('_desc'));
			} else {
				FreshRSS_Context::userConf()->sort_order = 'DESC';
			}
			if (in_array($sorting, ['id', 'c.name', 'date', 'f.name', 'length', 'link', 'title', 'rand'], true)) {
				FreshRSS_Context::userConf()->sort = $sorting;
			} else {
				FreshRSS_Context::userConf()->sort = 'id';
			}

			$sorting = Minz_Request::paramString('secondary_sort', plaintext: true);
			if (str_ends_with($sorting, '_asc')) {
				FreshRSS_Context::userConf()->secondary_sort_order = 'ASC';
				$sorting = substr($sorting, 0, -strlen('_asc'));
			} elseif (str_ends_with($sorting, '_desc')) {
				FreshRSS_Context::userConf()->secondary_sort_order = 'DESC';
				$sorting = substr($sorting, 0, -strlen('_desc'));
			} else {
				FreshRSS_Context::userConf()->secondary_sort_order = 'DESC';
			}
			if (in_array($sorting, ['id', 'date', 'link', 'title'], true)) {
				FreshRSS_Context::userConf()->secondary_sort = $sorting;
			} else {
				FreshRSS_Context::userConf()->secondary_sort = 'id';
			}

			FreshRSS_Context::userConf()->mark_when = [
				'article' => Minz_Request::paramBoolean('mark_open_article'),
				'gone' => Minz_Request::paramBoolean('read_upon_gone'),
				'max_n_unread' => Minz_Request::paramBoolean('enable_keep_max_n_unread') ? Minz_Request::paramInt('keep_max_n_unread') : false,
				'reception' => Minz_Request::paramBoolean('mark_upon_reception'),
				'same_title_in_feed' => Minz_Request::paramBoolean('enable_read_when_same_title_in_feed') ?
					Minz_Request::paramInt('read_when_same_title_in_feed') : false,
				'scroll' => Minz_Request::paramBoolean('mark_scroll'),
				'site' => Minz_Request::paramBoolean('mark_open_site'),
				'focus' => Minz_Request::paramBoolean('mark_focus'),
			];
			FreshRSS_Context::userConf()->_filtersAction('read', Minz_Request::paramTextToArray('filteractions_read', plaintext: true));
			FreshRSS_Context::userConf()->_filtersAction('star', Minz_Request::paramTextToArray('filteractions_star', plaintext: true));
			FreshRSS_Context::userConf()->save();
			invalidateHttpCache();

			Minz_Request::good(
				_t('feedback.conf.updated'),
				[ 'c' => 'configure', 'a' => 'reading' ],
				showNotification: FreshRSS_Context::userConf()->good_notification_timeout > 0
			);
		}

		$this->view->viewModes = FreshRSS_ViewMode::getAllModes();
		FreshRSS_View::prependTitle(_t('conf.reading.title') . ' · ');
	}

	public function viewFilterAction(): void {
		$search = '';
		$filters_name = Minz_Request::paramString('filters_name', plaintext: true);
		$filteractions = Minz_Request::paramTextToArray($filters_name, plaintext: true);
		$filteractions = array_map(fn(string $action): string => trim($action), $filteractions);
		$filteractions = array_filter($filteractions, fn(string $action): bool => $action !== '');
		foreach ($filteractions as $action) {
			$search .= "($action) OR ";
		}
		$search = preg_replace('/ OR $/', '', $search);
		Minz_Request::forward([
			'c' => 'index',
			'a' => 'index',
			'params' => [
				'search' => $search,
			],
		], redirect: true);
	}

	/**
	 * This action handles the integration configuration page.
	 *
	 * It displays the integration configuration page.
	 * If this action is reached through a POST request, it stores all
	 * configuration values then sends a notification to the user.
	 *
	 * Before v1.16, we used sharing instead of integration. This has
	 * some unwanted behavior when the end-user was using an ad-blocker.
	 */
	public function integrationAction(): void {
		FreshRSS_View::appendScript(Minz_Url::display('/scripts/integration.js?' . @filemtime(PUBLIC_PATH . '/scripts/integration.js')));
		FreshRSS_View::appendScript(Minz_Url::display('/scripts/draggable.js?' . @filemtime(PUBLIC_PATH . '/scripts/draggable.js')));

		if (Minz_Request::isPost()) {
			$share = $_POST['share'] ?? [];
			if (is_array($share)) {
				$share = array_filter($share, fn($value, $key): bool =>
					is_int($key) && is_array($value) &&
					is_array_values_string($value),
					ARRAY_FILTER_USE_BOTH);
				/** @var array<int,array<string,string>> $share */
				FreshRSS_Context::userConf()->sharing = $share;
				FreshRSS_Context::userConf()->save();
				invalidateHttpCache();
			}

			Minz_Request::good(
				_t('feedback.conf.updated'),
				[ 'c' => 'configure', 'a' => 'integration' ],
				showNotification: FreshRSS_Context::userConf()->good_notification_timeout > 0
			);
		}

		FreshRSS_View::prependTitle(_t('conf.sharing.title') . ' · ');
	}

	private const SHORTCUT_KEYS = [
			'0', '1', '2', '3', '4', '5', '6', '7', '8', '9',
			'a', 'b', 'c', 'd', 'e', 'f', 'g', 'h', 'i', 'j', 'k', 'l', 'm',
			'n', 'o', 'p', 'q', 'r', 's', 't', 'u', 'v', 'w', 'x', 'y', 'z',
			'F1', 'F2', 'F3', 'F4', 'F5', 'F6', 'F7', 'F8', 'F9', 'F10', 'F11', 'F12',
			'ArrowDown', 'ArrowLeft', 'ArrowRight', 'ArrowUp', 'Backspace', 'Delete',
			'End', 'Enter', 'Escape', 'Home', 'Insert', 'PageDown', 'PageUp', 'Space', 'Tab',
		];

	/**
	 * @param array<string> $shortcuts
	 * @return list<string>
	 */
	public static function getNonStandardShortcuts(array $shortcuts): array {
		$standard = strtolower(implode(' ', self::SHORTCUT_KEYS));

		$nonStandard = array_filter($shortcuts, static function (string $shortcut) use ($standard): bool {
			$shortcut = trim($shortcut);
			return $shortcut !== '' && stripos($standard, $shortcut) === false;
		});

		return array_values($nonStandard);
	}

	/**
	 * This action handles the shortcut configuration page.
	 *
	 * It displays the shortcut configuration page.
	 * If this action is reached through a POST request, it stores all new
	 * configuration values then sends a notification to the user.
	 *
	 * The authorized values for shortcuts are letters (a to z), numbers (0
	 * to 9), function keys (f1 to f12), backspace, delete, down, end, enter,
	 * escape, home, insert, left, page down, page up, return, right, space,
	 * tab and up.
	 */
	public function shortcutAction(): void {
		$this->view->list_keys = self::SHORTCUT_KEYS;

		if (Minz_Request::isPost()) {
			$shortcuts = Minz_Request::paramArray('shortcuts', plaintext: true);
			if (Minz_Request::paramBoolean('load_default_shortcuts')) {
				$default = Minz_Configuration::load(FRESHRSS_PATH . '/config-user.default.php');
				$shortcuts = $default['shortcuts'];
			}
			/** @var array<string,string> $shortcuts */
			FreshRSS_Context::userConf()->shortcuts = array_map(trim(...), $shortcuts);
			FreshRSS_Context::userConf()->save();
			invalidateHttpCache();

			Minz_Request::good(
				_t('feedback.conf.shortcuts_updated'),
				['c' => 'configure', 'a' => 'shortcut'],
				showNotification: FreshRSS_Context::userConf()->good_notification_timeout > 0
			);
		}

		FreshRSS_View::prependTitle(_t('conf.shortcut.title') . ' · ');
	}

	/**
	 * This action handles the archive configuration page.
	 *
	 * It displays the archive configuration page.
	 * If this action is reached through a POST request, it stores all new
	 * configuration values then sends a notification to the user.
	 *
	 * The options available on that page are:
	 *   - duration to retain old article (default: 3)
	 *   - number of article to retain per feed (default: 0)
	 *   - refresh frequency (default: 0)
	 */
	public function archivingAction(): void {
		if (Minz_Request::isPost()) {
			if (Minz_Request::paramBoolean('enable_keep_max')) {
				$keepMax = Minz_Request::paramInt('keep_max') ?: FreshRSS_Feed::ARCHIVING_RETENTION_COUNT_LIMIT;
			} else {
				$keepMax = false;
			}
			if (Minz_Request::paramBoolean('enable_keep_period')) {
				$keepPeriod = FreshRSS_Feed::ARCHIVING_RETENTION_PERIOD;
				if (is_numeric(Minz_Request::paramString('keep_period_count')) && preg_match('/^PT?1[YMWDH]$/', Minz_Request::paramString('keep_period_unit'))) {
					$keepPeriod = str_replace('1', Minz_Request::paramString('keep_period_count'), Minz_Request::paramString('keep_period_unit'));
				}
			} else {
				$keepPeriod = false;
			}

			FreshRSS_Context::userConf()->ttl_default = Minz_Request::paramInt('ttl_default') ?: FreshRSS_Feed::TTL_DEFAULT;
			FreshRSS_Context::userConf()->archiving = [
				'keep_period' => $keepPeriod,
				'keep_max' => $keepMax,
				'keep_min' => Minz_Request::paramInt('keep_min_default'),
				'keep_favourites' => Minz_Request::paramBoolean('keep_favourites'),
				'keep_labels' => Minz_Request::paramBoolean('keep_labels'),
				'keep_unreads' => Minz_Request::paramBoolean('keep_unreads'),
			];
			FreshRSS_Context::userConf()->keep_history_default = null;	//Legacy < FreshRSS 1.15
			FreshRSS_Context::userConf()->old_entries = null;	//Legacy < FreshRSS 1.15
			FreshRSS_Context::userConf()->save();
			invalidateHttpCache();

			Minz_Request::good(
				_t('feedback.conf.updated'),
				[ 'c' => 'configure', 'a' => 'archiving' ],
				showNotification: FreshRSS_Context::userConf()->good_notification_timeout > 0
			);
		}

		$volatile = [
				'enable_keep_period' => false,
				'keep_period_count' => '3',
				'keep_period_unit' => 'P1M',
			];
		if (!empty(FreshRSS_Context::userConf()->archiving['keep_period'])) {
			$keepPeriod = FreshRSS_Context::userConf()->archiving['keep_period'];
			if (preg_match('/^PT?(?P<count>\d+)[YMWDH]$/', $keepPeriod, $matches)) {
				$volatile = [
					'enable_keep_period' => true,
					'keep_period_count' => $matches['count'],
					'keep_period_unit' => str_replace($matches['count'], '1', $keepPeriod),
				];
			}
		}
		FreshRSS_Context::userConf()->volatile = $volatile;

		$entryDAO = FreshRSS_Factory::createEntryDao();
		$this->view->nb_total = $entryDAO->count();

		$databaseDAO = FreshRSS_Factory::createDatabaseDAO();
		$this->view->size_user = $databaseDAO->size();

		if (FreshRSS_Auth::hasAccess('admin')) {
			$this->view->size_total = $databaseDAO->size(all: true);
		}

		FreshRSS_View::prependTitle(_t('conf.archiving.title') . ' · ');
	}

	/**
	 * This action handles the user queries configuration page.
	 *
	 * If this action is reached through a POST request, it stores all new
	 * configuration values then sends a notification to the user then
	 * redirect to the same page.
	 * If this action is not reached through a POST request, it displays the
	 * configuration page and verifies that every user query is runnable by
	 * checking if categories and feeds are still in use.
	 */
	public function queriesAction(): void {
		FreshRSS_View::appendScript(Minz_Url::display('/scripts/draggable.js?' . @filemtime(PUBLIC_PATH . '/scripts/draggable.js')));

		if (Minz_Request::isPost()) {
			/** @var array<int,array{get?:string,name?:string,order?:string,sort?:string,search?:string,state?:int,url?:string,token?:string,
			 * 		shareRss?:bool|numeric-string,shareOpml?:bool|numeric-string,description?:string,imageUrl?:string}> $params */
			$params = Minz_Request::paramArray('queries');

			$queries = [];
			foreach ($params as $key => $query) {
				$key = (int)$key;
				if (empty($query['name'])) {
					$query['name'] = _t('conf.query.number', $key + 1);
				}
				if (!empty($query['search'])) {
					$query['search'] = urldecode($query['search']);
				}
				$shareRss = $query['shareRss'] ?? null;
				$query['shareRss'] = (is_string($shareRss) && ctype_digit($shareRss)) ? (bool)$shareRss : false;
				$shareOpml = $query['shareOpml'] ?? null;
				$query['shareOpml'] = (is_string($shareOpml) && ctype_digit($shareOpml)) ? (bool)$shareOpml : false;
				$queries[$key] = (new FreshRSS_UserQuery($query, FreshRSS_Context::categories(), FreshRSS_Context::labels()))->toArray();
			}
			FreshRSS_Context::userConf()->queries = $queries;
			FreshRSS_Context::userConf()->save();

			Minz_Request::good(
				_t('feedback.conf.updated'),
				[ 'c' => 'configure', 'a' => 'queries' ],
				showNotification: FreshRSS_Context::userConf()->good_notification_timeout > 0
			);
		} else {
			$this->view->queries = [];
			foreach (FreshRSS_Context::userConf()->queries as $key => $query) {
				$this->view->queries[intval($key)] = new FreshRSS_UserQuery($query, FreshRSS_Context::categories(), FreshRSS_Context::labels());
			}
		}

		$this->view->categories = FreshRSS_Context::categories();
		$this->view->feeds = FreshRSS_Context::feeds();
		$this->view->tags = FreshRSS_Context::labels();

		if (Minz_Request::paramTernary('id') !== null) {
			$id = Minz_Request::paramInt('id');
			$this->view->query = $this->view->queries[$id];
			$this->view->queryId = $id;
			$this->view->displaySlider = true;
		} else {
			$this->view->displaySlider = false;
		}

		FreshRSS_View::prependTitle(_t('conf.query.title') . ' · ');
	}

	/**
	 * Handles query configuration.
	 * It displays the query configuration page and handles modifications
	 * applied to the selected query.
	 */
	public function queryAction(): void {
		if (Minz_Request::paramBoolean('ajax')) {
			$this->view->_layout(null);
		}

		$id = Minz_Request::paramInt('id');
		if (Minz_Request::paramTernary('id') === null || empty(FreshRSS_Context::userConf()->queries[$id])) {
			Minz_Error::error(404);
			return;
		}

		$query = new FreshRSS_UserQuery(FreshRSS_Context::userConf()->queries[$id], FreshRSS_Context::categories(), FreshRSS_Context::labels());
		$this->view->query = $query;
		$this->view->queryId = $id;
		$this->view->categories = FreshRSS_Context::categories();
		$this->view->feeds = FreshRSS_Context::feeds();
		$this->view->tags = FreshRSS_Context::labels();

		if (Minz_Request::isPost()) {
			$params = Minz_Request::paramArray('query');
			$queryParams = [];
			$name = Minz_Request::paramString('name') ?: _t('conf.query.number', $id + 1);
			if ('' === $name) {
				$name = _t('conf.query.number', $id + 1);
			}
			if (!empty($params['get']) && is_string($params['get'])) {
				$queryParams['get'] = $params['get'];
			}
			// Order direction may arrive on its own when bookmarking the current view.
			if (is_string($params['order'] ?? null) && in_array($params['order'], ['ASC', 'DESC'], true)) {
				$queryParams['order'] = $params['order'];
			}
			// The query form submits a combined sort value (e.g. 'date_desc' or 'rand');
			// bookmarking the current view passes the sort field on its own instead.
			$sorting = $params['sort'] ?? '';
			if (is_string($sorting) && $sorting !== '') {
				if ($sorting === 'rand') {
					$sortField = 'rand';
				} elseif (str_ends_with($sorting, '_asc')) {
					$queryParams['order'] = 'ASC';
					$sortField = substr($sorting, 0, -strlen('_asc'));
				} elseif (str_ends_with($sorting, '_desc')) {
					$queryParams['order'] = 'DESC';
					$sortField = substr($sorting, 0, -strlen('_desc'));
				} else {
					$sortField = $sorting;
				}
				if (in_array($sortField, ['id', 'c.name', 'date', 'f.name', 'length', 'link', 'title', 'rand'], true)) {
					$queryParams['sort'] = $sortField;
				}
			}
			if (!empty($params['search']) && is_string($params['search'])) {
				// Search must be as plain text to be XML-encoded or URL-encoded depending on the situation
				$queryParams['search'] = htmlspecialchars_decode($params['search'], ENT_QUOTES);
			}
			if (!empty($params['state']) && is_array($params['state'])) {
				$queryParams['state'] = (int)array_sum(array_map(intval(...), $params['state']));
			}
			if (empty($params['token']) || !is_string($params['token'])) {
				$queryParams['token'] = FreshRSS_UserQuery::generateToken($name);
			} else {
				$queryParams['token'] = $params['token'];
			}
			$queryParams['url'] = Minz_Url::display(['params' => $queryParams]);
			$queryParams['name'] = $name;
			if (!empty($params['description']) && is_string($params['description'])) {
				$queryParams['description'] = $params['description'];
			}
			if (!empty($params['imageUrl']) && is_string($params['imageUrl'])) {
				$queryParams['imageUrl'] = $params['imageUrl'];
			}
			if (!empty($params['shareOpml']) && ctype_digit($params['shareOpml'])) {
				$queryParams['shareOpml'] = (bool)$params['shareOpml'];
			}
			if (!empty($params['shareRss']) && ctype_digit($params['shareRss'])) {
				$queryParams['shareRss'] = (bool)$params['shareRss'];
			}

			if (isset($params['includeUserLabels'])) {
				$queryParams['includeUserLabels'] = !empty($params['includeUserLabels']);
			}
			if (isset($params['includeArticleTags'])) {
				// Reversed logic to ease default value
				$queryParams['excludeArticleTags'] = empty($params['includeArticleTags']);
			}
			if (is_string($params['userLabelPrefix'] ?? null)) {
				$queryParams['userLabelPrefix'] = trim($params['userLabelPrefix']);
			}

			$queries = FreshRSS_Context::userConf()->queries;
			$queries[$id] = (new FreshRSS_UserQuery($queryParams, FreshRSS_Context::categories(), FreshRSS_Context::labels()))->toArray();
			FreshRSS_Context::userConf()->queries = $queries;
			FreshRSS_Context::userConf()->save();

			Minz_Request::good(
				_t('feedback.conf.updated'),
				[ 'c' => 'configure', 'a' => Minz_Request::paramStringNull('from') ?? 'queries', 'params' => ['id' => (string)$id] ],
				showNotification: FreshRSS_Context::userConf()->good_notification_timeout > 0);
		}

		FreshRSS_View::prependTitle($query->getName() . ' · ' . _t('conf.query.title') . ' · ');
	}

	/**
	 * Handles query deletion
	 */
	public function deleteQueryAction(): void {
		if (!Minz_Request::isPost()) {
			Minz_Error::error(403);
			return;
		}
		$id = Minz_Request::paramInt('id');
		if (Minz_Request::paramTernary('id') === null || empty(FreshRSS_Context::userConf()->queries[$id])) {
			Minz_Error::error(404);
			return;
		}

		$queries = FreshRSS_Context::userConf()->queries;
		unset($queries[$id]);
		FreshRSS_Context::userConf()->queries = $queries;
		FreshRSS_Context::userConf()->save();

		Minz_Request::good(
			_t('feedback.conf.updated'),
			[ 'c' => 'configure', 'a' => 'queries' ],
			showNotification: FreshRSS_Context::userConf()->good_notification_timeout > 0
		);
	}

	/**
	 * This action handles the creation of a user query.
	 *
	 * It gets the GET or POST parameters and stores them in the configuration query
	 * storage.
	 */
	public function bookmarkQueryAction(): void {
		if (!Minz_Request::isPost()) {
			Minz_Error::error(403);
			return;
		}

		$queries = FreshRSS_Context::userConf()->queries;
		$id = empty($queries) ? 0 : (max(array_keys($queries)) + 1);

		/** @var array{get?:string,name?:string,order?:string,sort?:string,search?:string,state?:int,shareRss?:bool,shareOpml?:bool,description?:string,imageUrl?:string} $params */
		$params = Minz_Request::paramArray('query') ?:
			Minz_Helper::htmlspecialchars_utf8(array_intersect_key($_GET, array_flip(['get', 'order', 'sort', 'search', 'state'])));
		$name = ($params['name'] ?? '') ?: _t('conf.query.number', $id + 1);
		$queryParams = [];

		if (is_string($params['get'] ?? null)) {
			$queryParams['get'] = $params['get'];
		}
		// Order direction may arrive on its own when bookmarking the current view.
		if (is_string($params['order'] ?? null) && in_array($params['order'], ['ASC', 'DESC'], true)) {
			$queryParams['order'] = $params['order'];
		}
		// The query form submits a combined sort value (e.g. 'date_desc' or 'rand');
		// bookmarking the current view passes the sort field on its own instead.
		$sorting = $params['sort'] ?? '';
		if (is_string($sorting) && $sorting !== '') {
			if ($sorting === 'rand') {
				$sortField = 'rand';
			} elseif (str_ends_with($sorting, '_asc')) {
				$queryParams['order'] = 'ASC';
				$sortField = substr($sorting, 0, -strlen('_asc'));
			} elseif (str_ends_with($sorting, '_desc')) {
				$queryParams['order'] = 'DESC';
				$sortField = substr($sorting, 0, -strlen('_desc'));
			} else {
				$sortField = $sorting;
			}
			if (in_array($sortField, ['id', 'c.name', 'date', 'f.name', 'length', 'link', 'title', 'rand'], true)) {
				$queryParams['sort'] = $sortField;
			}
		}
		if (is_string($params['search'] ?? null)) {
			// Search must be as plain text to be XML-encoded or URL-encoded depending on the situation
			$queryParams['search'] = htmlspecialchars_decode($params['search'], ENT_QUOTES);
		}
		if (is_array($params['state'] ?? null)) {
			$queryParams['state'] = (int)array_sum(array_map(intval(...), $params['state']));
		}
		$queryParams['token'] = FreshRSS_UserQuery::generateToken($name);
		$queryParams['url'] = Minz_Url::display(['params' => $queryParams]);
		$queryParams['name'] = $name;
		if (is_string($params['description'] ?? null)) {
			$queryParams['description'] = $params['description'];
		}
		if (is_string($params['imageUrl'] ?? null)) {
			$queryParams['imageUrl'] = $params['imageUrl'];
		}
		if (ctype_digit($params['shareOpml'] ?? '')) {
			$queryParams['shareOpml'] = (bool)$params['shareOpml'];
		}
		if (ctype_digit($params['shareRss'] ?? '')) {
			$queryParams['shareRss'] = (bool)$params['shareRss'];
		}

		$queries[$id] = (new FreshRSS_UserQuery($queryParams, FreshRSS_Context::categories(), FreshRSS_Context::labels()))->toArray();

		FreshRSS_Context::userConf()->queries = $queries;
		FreshRSS_Context::userConf()->save();

		Minz_Request::good(
			_t('feedback.conf.query_created', $name),
			[ 'c' => 'configure', 'a' => 'queries' ],
			showNotification: FreshRSS_Context::userConf()->good_notification_timeout > 0
		);
	}

	/**
	 * This action handles the system configuration page.
	 *
	 * It displays the system configuration page.
	 * If this action is reach through a POST request, it stores all new
	 * configuration values then sends a notification to the user.
	 *
	 * The options available on the page are:
	 *   - instance name (default: FreshRSS)
	 *   - auto update URL (default: false)
	 *   - force emails validation (default: false)
	 *   - user limit (default: 1)
	 *   - user category limit (default: 16384)
	 *   - user feed limit (default: 16384)
	 *   - user login duration for form auth (default: FreshRSS_Auth::DEFAULT_COOKIE_DURATION)
	 *   - internal host allowlist
	 */
	public function systemAction(): void {
		if (!FreshRSS_Auth::hasAccess('admin')) {
			Minz_Error::error(403);
		}

		if (FreshRSS_Auth::requestReauth(['c' => 'configure', 'a' => 'system'])) {
			return;
		}

		if (Minz_Request::isPost()) {
			$limits = FreshRSS_Context::systemConf()->limits;
			$limits['max_registrations'] = Minz_Request::paramIntNull('max-registrations') ?? 1;
			$limits['max_feeds'] = Minz_Request::paramInt('max-feeds') ?: 16384;
			$limits['max_categories'] = Minz_Request::paramInt('max-categories') ?: 16384;
			$limits['cookie_duration'] = Minz_Request::paramInt('cookie-duration') ?: FreshRSS_Auth::DEFAULT_COOKIE_DURATION;
			FreshRSS_Context::systemConf()->limits = $limits;
			FreshRSS_Context::systemConf()->title = Minz_Request::paramString('instance-name') ?: 'FreshRSS';
			FreshRSS_Context::systemConf()->force_email_validation = Minz_Request::paramBoolean('force-email-validation');
			$internal_host_allowlist = Minz_Request::paramTextToArrayNull('internal-host-allowlist');
			if ($internal_host_allowlist !== null) {
				FreshRSS_Context::systemConf()->internal_host_allowlist = Minz_Request::paramTextToArray('internal-host-allowlist');
			}
			FreshRSS_Context::systemConf()->closed_registration_message = Minz_Request::paramString('closed_registration_message') ?: '';
			FreshRSS_Context::systemConf()->save();

			invalidateHttpCache();

			Minz_Request::good(
				_t('feedback.conf.updated'),
				[ 'c' => 'configure', 'a' => 'system' ],
				showNotification: FreshRSS_Context::userConf()->good_notification_timeout > 0
			);
		}
	}

	public function privacyAction(): void {
		if (Minz_Request::isPost()) {
			FreshRSS_Context::userConf()->retrieve_extension_list = Minz_Request::paramBoolean('retrieve_extension_list');
			FreshRSS_Context::userConf()->send_referrer_allowlist = Minz_Request::paramTextToArray('send_referrer_allowlist');
			FreshRSS_Context::userConf()->save();
			invalidateHttpCache();

			Minz_Request::good(
				_t('feedback.conf.updated'),
				['c' => 'configure', 'a' => 'privacy'],
				showNotification: FreshRSS_Context::userConf()->good_notification_timeout > 0
			);
		}

		FreshRSS_View::prependTitle(_t('conf.privacy') . ' · ');
	}
}
