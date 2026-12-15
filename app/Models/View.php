<?php
declare(strict_types=1);

/**
 * @phpstan-import-type ExtensionFullMetadata from FreshRSS_extension_Controller
 */
class FreshRSS_View extends Minz_View {

	// Main views
	/** @var callable */
	public $callbackBeforeEntries;
	/** @var callable|null */
	public $callbackBeforeFeeds;
	/** @var callable */
	public $callbackBeforePagination;
	/** @var array<int,FreshRSS_Category> where the key is the category ID */
	public array $categories = [];
	public ?FreshRSS_Category $category = null;
	public ?FreshRSS_Tag $tag = null;
	public string $current_user = '';
	/** @var iterable<FreshRSS_Entry> */
	public $entries;
	public ?FreshRSS_Entry $entry = null;
	public ?FreshRSS_Feed $feed = null;
	/** @var array<int,FreshRSS_Feed> where the key is the feed ID */
	public array $feeds = [];
	/**
	 * The keys are the feed IDs that have entries matching the current state and search filters (global view).
	 * @var array<int,int>|null
	 */
	public ?array $feedIdsMatching = null;
	public int $nbUnreadTags = 0;
	/** @var array<int,FreshRSS_Tag> where the key is the label ID */
	public array $tags = [];
	/** @var list<array{id:int,name:string,checked:bool}> */
	public array $tagsForEntry = [];
	/** @var array<string,array<string>> */
	public array $tagsForEntries = [];
	public bool $excludeMutedFeeds = false;
	public bool $includeSensitiveCurlParams = false;

	// Search
	/** @var array<int,FreshRSS_Tag> where the key is the label ID */
	public array $labels = [];

	// Subscriptions
	public string $cfrom = '';
	public bool $displaySlider = false;
	public bool $load_ok = false;
	public bool $onlyFeedsWithError = false;
	public bool $signalError = false;

	// Manage users
	/** @var array{feed_count:?int,article_count:?int,database_size:?int,language:string,mail_login:string,enabled:bool,is_admin:bool,last_user_activity:string,is_default:bool} */
	public array $details = ['feed_count' => null, 'article_count' => null, 'database_size' => null, 'language' => '', 'mail_login' => '',
		'enabled' => false, 'is_admin' => false, 'last_user_activity' => '', 'is_default' => false];
	public bool $disable_aside = false;
	public bool $show_email_field = false;
	public string $username = '';
	/** @var array<array{language:string,enabled:bool,is_admin:bool,enabled:bool,article_count:?int,database_size:?int,last_user_activity:string,mail_login:string,feed_count:?int,is_default:bool}> */
	public array $users = [];

	// Updates
	public string $last_update_time = '';
	/** @var array<string,'ok'|'ko'|'warn'> */
	public array $status_files = [];
	/** @var array<string,'ok'|'ko'|'warn'> */
	public array $status_php = [];
	public bool $update_to_apply = false;
	/** @var array<string,array<string, bool>|bool> */
	public array $status_database = [];
	public bool $is_release_channel_stable = false;

	// Archiving
	public int $nb_total = 0;
	public int $size_total = 0;
	public int $size_user = 0;

	// Display
	/** @var array<string,array{id:string,name:string,author:string,description:string,version:float|string,files:array<string>,theme-color?:string|array{dark?:string,light?:string,default?:string}}> */
	public array $themes = [];

	// Shortcuts
	/** @var array<int, string> */
	public array $list_keys = [];

	// User queries
	/** @var array<int,FreshRSS_UserQuery> where the key is the query ID */
	public array $queries = [];
	/**  @var FreshRSS_UserQuery|null */
	public ?FreshRSS_UserQuery $query = null;

	// Export / Import
	public string $content = '';
	public string $exportPath = '';
	public int $feedCount = 0;
	/** @var array<string,array<string>> */
	public array $entryIdsTagNames = [];
	public string $list_title = '';
	public int $queryId = 0;
	public string $type = '';
	/** @var null|array<array{name:string,size:int,mtime:int}> */
	public ?array $sqliteArchives = null;
	public string $sqlitePath = '';
	public string $sqliteName = '';

	// Form auth
	/** @var array{username: string, password: string} */
	public array $auth_autofills = ['username' => '', 'password' => ''];
	/** @var array{secondsLeft: int|null, reason: string, csrf: string} for the reauthentication dialog */
	public array $reauthStatus = ['secondsLeft' => null, 'reason' => '', 'csrf' => ''];
	/** @var array{c:string,a:string,params:array<string,string>} Target of the Cancel button of the reauthentication page */
	public array $reauth_cancel = ['c' => 'index', 'a' => 'index', 'params' => []];
	/** What the reauthentication page is shown for (plain text), or '' if unknown */
	public string $reauth_reason = '';

	// Form login
	public int $cookie_days = 0;

	// Registration
	public bool $can_register = false;
	public string $preferred_language = '';
	/** @var array{email: string, timezone: string, accept_tos: bool} Not escaped */
	public array $register_autofills = ['email' => '', 'timezone' => '', 'accept_tos' => false];
	public bool $show_tos_checkbox = false;
	public string $terms_of_service = '';
	public string $site_title = '';
	public string $validation_url = '';

	// Logs
	public int $currentPage = 0;
	public ?Minz_Paginator $logsPaginator = null;
	public int $pageCount = 0;
	public string $logSearch = '';

	// RSS view
	public ?FreshRSS_UserQuery $userQuery = null;
	public string $html_url = '';
	public string $rss_title = '';
	public string $rss_url = '';
	public string $rss_base = '';
	public bool $internal_rendering = false;
	public string $description = '';
	public string $image_url = '';
	public bool $includeUserLabels = false;
	public bool $excludeArticleTags = false;
	public string $userLabelPrefix = '';

	// Content preview
	public string $fatalError = '';
	public string $htmlContent = '';
	public bool $selectorSuccess = false;

	// Extensions
	/** @var list<ExtensionFullMetadata> */
	public array $available_extensions = [];
	public ?Minz_Extension $ext_details = null;
	/** @var array{system:array<Minz_Extension>,user:array<Minz_Extension>} */
	public array $extension_list = ['system' => [], 'user' => []];
	public ?Minz_Extension $extension = null;
	/** @var array<string,string> */
	public array $extensions_installed = [];

	// Errors
	public string $code = '';
	public string $errorMessage = '';
	/** @var array<string,string> */
	public array $message = [];

	// View modes
	/** @var array<FreshRSS_ViewMode> */
	public array $viewModes = [];
}
