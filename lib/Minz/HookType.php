<?php
declare(strict_types=1);

enum Minz_HookType: string {
	case ActionExecute = 'action_execute'; // function(Minz_ActionController $controller): bool
	case ApiMisc = 'api_misc';	// function(): void
	case AutofillField = 'autofill_field';	// function(string $field_name): string | bool | null
	case BeforeLoginBtn = 'before_login_btn';	// function(): string
	case BeforeLoginFields = 'before_login_fields';	// function(): string
	case CheckUrlBeforeAdd = 'check_url_before_add';	// function(string $url) -> string | null
	case CustomFaviconBtnUrl = 'custom_favicon_btn_url';	// function(FreshRSS_Feed $feed): string | null
	case CustomFaviconHash = 'custom_favicon_hash';	// function(FreshRSS_Feed $feed): string | null
	case EntriesFavorite = 'entries_favorite';	// function(array $ids, bool $is_favorite): void
	case EntriesRead = 'entries_read';	// function(array $ids, bool $is_read): void
	case EntryAutoRead = 'entry_auto_read';	// function(FreshRSS_Entry $entry, string $why): void
	case EntryAutoUnread = 'entry_auto_unread';	// function(FreshRSS_Entry $entry, string $why): void
	case EntryBeforeAdd = 'entry_before_add';	// function(FreshRSS_Entry $entry) -> FreshRSS_Entry | null
	case EntryBeforeDisplay = 'entry_before_display';	// function(FreshRSS_Entry $entry) -> FreshRSS_Entry | null
	case EntryBeforeInsert = 'entry_before_insert';	// function(FreshRSS_Entry $entry) -> FreshRSS_Entry | null
	case EntryBeforeUpdate = 'entry_before_update';	// function(FreshRSS_Entry $entry) -> FreshRSS_Entry | null
	case FeedBeforeActualize = 'feed_before_actualize';	// function(FreshRSS_Feed $feed) -> FreshRSS_Feed | null
	case FeedBeforeInsert = 'feed_before_insert';	// function(FreshRSS_Feed $feed) -> FreshRSS_Feed | null
	case FeedsAfterActualize = 'feeds_after_actualize';	// function(array $feeds, int $nbNewArticles): void
	case FeedsListBeforeActualize = 'feeds_list_before_actualize';	// function(array $feedsList) -> array
	case FreshrssInit = 'freshrss_init';	// function() -> none
	case FreshrssUserMaintenance = 'freshrss_user_maintenance';	// function() -> none
	case JsVars = 'js_vars';	// function($vars = array) -> array | null
	case MenuAdminEntry = 'menu_admin_entry';	// function() -> string
	case MenuConfigurationEntry = 'menu_configuration_entry';	// function() -> string
	case MenuOtherEntry = 'menu_other_entry';	// function() -> string
	case NavEntries = 'nav_entries'; // function() -> string
	case NavMenu = 'nav_menu';	// function() -> string
	case NavReadingModes = 'nav_reading_modes';	// function($readingModes = array) -> array | null
	case PlainTextDiff = 'plain_text_diff';	// function(list<string> $previousLines, list<string> $lines): string | null
	case PostUpdate = 'post_update';	// function(none) -> none
	case SimplepieAfterInit = 'simplepie_after_init';	// function(FreshRSS_SimplePieCustom $simplePie, FreshRSS_Feed $feed, bool $result): void
	case SimplepieBeforeInit = 'simplepie_before_init';	// function(FreshRSS_SimplePieCustom $simplePie, FreshRSS_Feed $feed): void
	case ViewModes = 'view_modes';	// function($viewModes = array) -> array | null

	public function signature(): Minz_HookSignature {
		switch ($this) {
			case self::ApiMisc:
			case self::FreshrssInit:
			case self::FreshrssUserMaintenance:
			case self::PostUpdate:
				return Minz_HookSignature::NoneToNone;
			case self::BeforeLoginBtn:
			case self::BeforeLoginFields:
			case self::MenuAdminEntry:
			case self::MenuConfigurationEntry:
			case self::MenuOtherEntry:
			case self::NavEntries:
			case self::NavMenu:
				return Minz_HookSignature::NoneToString;
			case self::ActionExecute:
			case self::CheckUrlBeforeAdd:
			case self::EntryBeforeAdd:
			case self::EntryBeforeDisplay:
			case self::EntryBeforeInsert:
			case self::EntryBeforeUpdate:
			case self::FeedBeforeActualize:
			case self::FeedBeforeInsert:
			case self::FeedsListBeforeActualize:
			case self::JsVars:
			case self::NavReadingModes:
			case self::ViewModes:
				return Minz_HookSignature::OneToOne;
			case self::AutofillField:
			case self::CustomFaviconBtnUrl:
			case self::CustomFaviconHash:
			case self::EntriesFavorite:
			case self::EntriesRead:
			case self::EntryAutoRead:
			case self::EntryAutoUnread:
			case self::FeedsAfterActualize:
			case self::PlainTextDiff:
			case self::SimplepieAfterInit:
			case self::SimplepieBeforeInit:
				return Minz_HookSignature::PassArguments;
			default:
				throw new \RuntimeException('The hook is not configured!');
		}
	}
}
