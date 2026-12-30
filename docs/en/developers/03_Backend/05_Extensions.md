# Writing extensions

## About FreshRSS

FreshRSS is an RSS / Atom feed aggregator written in PHP dating back to October 2012. The official site is located at [freshrss.org](https://freshrss.org) and the official repository is hosted on GitHub: [github.com/FreshRSS/FreshRSS](https://github.com/FreshRSS/FreshRSS).

## The problem

FreshRSS is limited in its technical possibilities by various factors:

* The number of developers
* The will to integrate certain changes
* The level of "hacking" required to integrate marginal features

While the first limitation can, in theory, be lifted by the participation of new contributors to the project, it depends on the willingness of contributors to take an interest in the source code of the entire project. In order to remove the other two limitations, most of the time it will be necessary to create a "fork".

Another solution consists of an extension system. By allowing users to write their own extension without taking an interest in the core of the basic software, we allow for:

1. Reducing the amount of source code a new contributor has to take in
2. Unofficial integration of novelties
3. No forking or main developer approval required.

Note: it is quite conceivable that the functionalities of an extension can later be officially integrated into the FreshRSS code. Extensions make it easy to propose a proof of concept.

## Minz Framework

see [Minz documentation](../Minz/index.md)

## Write an extension for FreshRSS

Here we are! We’ve talked about the most useful features of Minz and how to run FreshRSS correctly and it’s about time to address the extensions themselves.

An extension allows you to easily add functionality to FreshRSS without having to touch the core of the project directly.

### Make it work in Docker

When working on an extension, it’s easier to see it working directly in its environment. With Docker, you can leverage the use of the ```volume``` option when starting the container. Hopefully, you can use it without Docker-related knowledge by using the Makefile rule:
```sh
make start extensions="/full/path/to/extension/1 /full/path/to/extension/2"
```

### Basic files and folders

The first thing to note is that **all** extensions **must** be located in the `extensions` directory, at the base of the FreshRSS tree.
An extension is a directory containing a set of mandatory (and optional) files and subdirectories.
The convention requires that the main directory name be preceded by an "x" to indicate that it is not an extension included by default in FreshRSS.

The main directory of an extension must contain at least two **mandatory** files:

* A `metadata.json` file that contains a description of the extension. This file is written in JSON.
* An `extension.php` file containing the entry point of the extension (which is a class that inherits Minz_Extension).

Please note that there is a not a required link between the directory name of the extension and the name of the class inside `extension.php`,
but you should follow our best practice:
If you want to write a `HelloWorld` extension, the directory name should be `xExtension-HelloWorld` and the base class name `HelloWorldExtension`.

In the file `freshrss/extensions/xExtension-HelloWorld/extension.php` you need the structure:
```php
final class HelloWorldExtension extends Minz_Extension {
	#[\Override]
	public function init(): void {
		parent::init();

		// your code here
	}
}
```

There is an example HelloWorld extension that you can download from [our GitHub repo](https://github.com/FreshRSS/xExtension-HelloWorld).

You may also need additional files or subdirectories depending on your needs:

* `configure.phtml` is the file containing the form to parameterize your extension
* A `static/` directory containing CSS and JavaScript files that you will need for your extension (note that if you need to write a lot of CSS it may be more interesting to write a complete theme)
* A `Controllers` directory containing additional controllers
* An `i18n` directory containing additional translations (see [Translations](#translations))
* `layout` and `views` directories to define new views or to overwrite the current views

In addition, it is good to have a `LICENSE` file indicating the license under which your extension is distributed and a `README` file giving a detailed description of it.

### The metadata.json file

The `metadata.json` file defines your extension through a number of important elements. It must contain a valid JSON array containing the following entries:

* `name`: the name of your extension
* `author`: your name, your e-mail address … but there is no specific format to adopt
* `description`: a description of your extension
* `version`: the current version number of the extension
* `entrypoint`: Indicates the entry point of your extension. It must match the name of the class contained in the file `extension.php` without the suffix `Extension`
(so if the entry point is `HelloWorld`, your class will be called `HelloWorldExtension`)
* `type`: Defines the type of your extension. There are two types: `system` and `user`. We will study this difference right after.

Only the `name` and `entrypoint` fields are required.

### Choosing between `system` and `user`

A *user* extension can be enabled by some users and not by others (typically for user preferences).

A *system* extension in comparison is enabled for every account.

### Writing your own extension.php

This file is the core of your extension.
It must define some key elements to be loaded by the extension system:

1. The class name must be the `entrypoint` value defined in the `metadata.json` file suffixed by `Extension` (if your `entrypoint` value is `HelloWorld`, your class name will be `HelloWorldExtension`).
1. The class must extend the `Minz_Extension` abstract class which defines the core methods and properties of a FreshRSS extension.
1. The class must define the `init` method. This method is called **only** if the extension is loaded. Its purpose is to initialize the extension and its behavior during every page load.

The `Minz_Extension` abstract class defines a set of methods that can be overridden to fit your needs:
* the `install` method is called when the user enables the extension in the configuration page. It must return `true` when successful and a string containing an error message when not. Its purpose is to prepare FreshRSS for the extension (adding a table to the database, creating a folder tree, …).
* the `uninstall` method is called when the user disables the extension in the configuration page. It must return `true` when successful and a string containing an error message when not. Its purpose is to clean FreshRSS (removing a table from the database, deleting a folder tree, …). Usually it reverts changes introduced by the `install` method.
* the `handleConfigureAction` method is called when a user loads the extension configuration panel, and when its form is submitted. It contains the logic to validate and store the submitted values defined in the `configure.phtml` file (see the section *Writing your own configure.phtml* below).

> If your extension code is scattered in different classes, you need to load their source before using them. Of course you could include the files manually, but it’s more efficient to load them automatically. To do so, you just need to define the `autoload` method which will include them when needed. This method will be registered automatically when the extension is enabled.

The `Minz_Extension` abstract class defines another set of methods that should not be overridden:
* the `getName`, `getEntrypoint`, `getPath`, `getAuthor`, `getDescription`, `getVersion`, and `getType` methods return the extension internal properties. Those properties are extracted from the `metadata.json` file.
* `getFileUrl(string $filename, bool $isStatic = true): string` will return the URL to a file in the `static` directory.
	The first parameter is the name of the file (without `static/`).
	Set `$isStatic` to true for user-independent files, and to `false` for files saved in a user’s own directory.
* the `registerController` method registers an extension controller in FreshRSS. The selected controller must be defined in the extension *Controllers* folder, its file name must be `<name>Controller.php`, and its class name must be `FreshExtension_<name>_Controller`.
* the `registerViews` method registers the extension views in FreshRSS.
* the `registerTranslates` method registers the extension translation files in FreshRSS.
* the `registerHook` method registers hook actions in different part of the application.
* the `getSystemConfiguration*()` family of methods retrieve typed extension configuration values for the system.
* the `setSystemConfigurationValue()` method stores an extension configuration value for the system.
* the `removeSystemConfiguration` method removes the extension configuration for the system.
* the `getUserConfiguration*()` family of methods retrieve typed extension configuration values for the current user.
* the `setUserConfigurationValue()` method stores an extension configuration value for the current user.
* the `removeUserConfiguration` method removes the extension configuration for the current user.

> Note that if you modify the later set of methods, you might break the extension system. Thus making FreshRSS unusable. So it’s highly recommended to let those unmodified.

### The "hooks" system

You can register at the FreshRSS event system in an extensions `init()` method, to manipulate data when some of the core functions are executed.
The last parameter is the priority of the hook when triggered.
The hook with the lowest priority value are triggered first.
The default priority is 0.

```php
final class HelloWorldExtension extends Minz_Extension
{
	#[\Override]
	public function init(): void {
		parent::init();

		$this->registerHook(Minz_HookType::EntryBeforeDisplay, $this->renderEntry(...), 10);
		$this->registerHook(Minz_HookType::CheckUrlBeforeAdd, self::checkUrlBeforeAdd(...), -10);
	}

	public function renderEntry(FreshRSS_Entry $entry): FreshRSS_Entry {
		$message = $this->getUserConfigurationString('message');
		$entry->_content("<h1>{$message}</h1>" . $entry->content());
		return $entry;
	}

	public static function checkUrlBeforeAdd(string $url): ?string {
		if (str_starts_with($url, 'https://')) {
			return $url;
		}
		return null;
	}
}
```

The following events are available:

* `Minz_HookType::ActionExecute` (`function(Minz_ActionController $controller): bool`): Called before an action is executed in `Minz_Dispatcher::launchAction()`.
	By returning `true`, you allow the original action to proceed further; `false` stops further execution of the action.
	This hook can be used for adding extra functionality to an existing action. See also: `Minz_Request::is()`, `Minz_Request::controllerName()`, `Minz_Request::actionName()`.
* `Minz_HookType::ApiMisc` (`function(): void`): to allow extensions to have their own API endpoint
* `Minz_HookType::AutofillField` (`function(string $field_name): string | bool | null`): For autofilling a field in a form, to be used for example in the authentication views,
	or to keep what was entered when an extension shows a form again in the response to its POST (e.g. after a wrong captcha).
	If it gets called with a `username` value, you may return `demo` to autofill the username field.
	Return plain text (FreshRSS escapes it), and `null` for the fields you don't fill in:
	the first value other than `null` is used (by order of hook priority, then of the extensions), even an empty string.
	Currently supported fields:
	* `username` - in `register/formLogin/reauth`
	* `password` - in `register/formLogin/reauth`
	* `email` - in `register`
	* `language` - in `register`: a language code of FreshRSS, such as `en` or `pt-BR` (ignored if not available)
	* `timezone` - in `register`: a time zone identifier, such as `Europe/Paris` (ignored if not valid), or an empty string for the default one
	* `accept_tos` - in `register`: `true` (or any non-empty value) ticks the box accepting the terms of service, `false` leaves it unticked
* `Minz_HookType::BeforeLoginBtn` (`function(): string`): Allows to insert HTML before the login button. Applies to the create button on the register page as well. Example use case is inserting a captcha widget.
* `Minz_HookType::BeforeLoginFields` (`function(): string`): Allows to insert HTML inside the login form, before the username field.
	Applies to the register page as well (after the language and time zone fields). Example use case is offering to fill in the username and password.
* `Minz_HookType::CheckUrlBeforeAdd` (`function(string $url) -> string | null`): will be executed every time a URL is added. The URL itself will be passed as parameter. This way a website known to have feeds which doesn’t advertise it in the header can still be automatically supported.
* `Minz_HookType::CustomFaviconBtnUrl` (`function(FreshRSS_Feed $feed): string | null`): Allows extensions to implement a button for setting a custom favicon for individual feeds by providing an URL. The URL will be sent a POST request with the `extAction` field set to either `query_icon_info` or `update_icon`, along with an `id` field which describes the feed's ID.
Example response for a `query_icon_info` request:
```json
{"extName":"YouTube Video Feed","iconUrl":"../f.php?h=7fYbyMvIWCI"}
```
* `Minz_HookType::CustomFaviconHash` (`function(FreshRSS_Feed $feed): string | null`): Enables the modification of custom favicon hashes by returning params from the hook function. The hook should check if the `customFaviconExt` attribute of `$feed` is set to the extension's name before returning a custom value. Otherwise, the return value should be null.
* `Minz_HookType::EntriesFavorite` (`function(array $ids, bool $is_favorite): void`):
	will be executed when some entries are marked or unmarked as favorites (starred)
* `Minz_HookType::EntriesRead` (`function(array $ids, bool $is_read): void`):
	will be executed when some entries are marked or unmarked as read
* `Minz_HookType::EntryAutoRead` (`function(FreshRSS_Entry $entry, string $why): void`): Triggered when an entry is automatically marked as read. The *why* parameter supports the rules {`filter`, `upon_reception`, `same_title_in_feed`, `same_guid_in_category`}.
* `Minz_HookType::EntryAutoUnread` (`function(FreshRSS_Entry $entry, string $why): void`): Triggered when an entry is automatically marked as unread. The *why* parameter supports the rules {`updated_article`}.
* `Minz_HookType::EntryBeforeDisplay` (`function(FreshRSS_Entry $entry) -> FreshRSS_Entry | null`): will be executed every time an entry is rendered. The entry itself (instance of FreshRSS\_Entry) will be passed as parameter.
* `Minz_HookType::EntryBeforeInsert` (`function(FreshRSS_Entry $entry) -> FreshRSS_Entry | null`): will be executed when a feed is refreshed and new entries will be imported into the database. The new entry (instance of FreshRSS\_Entry) will be passed as parameter.
* `Minz_HookType::EntryBeforeAdd` (`function(FreshRSS_Entry $entry) -> FreshRSS_Entry | null`): will be executed when a feed is refreshed and just before an entry is added to the database. Useful for reading the final state of the entry after filter actions have been applied. The new entry (instance of FreshRSS\_Entry) will be passed as parameter.
* `Minz_HookType::EntryBeforeUpdate` (`function(FreshRSS_Entry $entry) -> FreshRSS_Entry | null`): will be executed when a feed is refreshed and just before an entry is updated in the database. Useful for reading the final state of the entry after filter actions have been applied. The updated entry (instance of FreshRSS\_Entry) will be passed as parameter.
* `Minz_HookType::FeedBeforeActualize` (`function(FreshRSS_Feed $feed) -> FreshRSS_Feed | null`): will be executed when a feed is updated. The feed (instance of FreshRSS\_Feed) will be passed as parameter.
* `Minz_HookType::FeedBeforeInsert` (`function(FreshRSS_Feed $feed) -> FreshRSS_Feed | null`): will be executed when a new feed is imported into the database. The new feed (instance of FreshRSS\_Feed) will be passed as parameter.
* `Minz_HookType::FeedsAfterActualize` (`function(array $feeds, int $nbNewArticles): void`):
	will be executed at the end of a refresh (cron, web interface, API, CLI, WebSub), once the new articles are committed
	and therefore visible to queries and the API. `$feeds` lists the refreshed feeds whose articles changed,
	`$nbNewArticles` counts the new articles. `$feeds` is empty when the web interface commits the articles of feeds it refreshed
	in earlier requests. Useful for extensions that process new articles in bulk.
* `Minz_HookType::FeedsListBeforeActualize` (`function(array<FreshRSS_Feed> $feedList) -> array | null`): will be executed before FreshRSS tries to update feeds. The list of feeds (array of `FreshRSS_Feed`) to update will be passed as a parameter. Useful for modifying the order in which the feeds will be updated.
* `Minz_HookType::FreshrssInit` (`function() -> none`): will be executed at the end of the initialization of FreshRSS, useful to initialize components or to do additional access checks.
* `Minz_HookType::FreshrssUserMaintenance` (`function() -> none`): will be executed for each user during the `actualize_script`, useful to run some maintenance tasks on the user.
* `Minz_HookType::JsVars` (`function($vars = array) -> array | null`): will be executed if the `jsonVars` in the header will be generated.
* `Minz_HookType::MenuAdminEntry` (`function() -> string`): add an entry at the end of the "Administration" menu, the returned string must be valid HTML (e.g. `<li class="item active"><a href="url">New entry</a></li>`).
* `Minz_HookType::MenuConfigurationEntry` (`function() -> string`): add an entry at the end of the "Configuration" menu, the returned string must be valid HTML (e.g. `<li class="item active"><a href="url">New entry</a></li>`).
* `Minz_HookType::MenuOtherEntry` (`function() -> string`): add an entry at the end of the header dropdown menu (i.e. after the "About" entry), the returned string must be valid HTML (e.g. `<li class="item active"><a href="url">New entry</a></li>`).
* `Minz_HookType::NavEntries` (`function() -> string`): will add DOM elements before the navigation buttons.
* `Minz_HookType::NavMenu` (`function() -> string`): will be executed if the navigation was built.
* `Minz_HookType::NavReadingModes` (`function(array<FreshRSS_ReadingMode> $readingModes) -> array | null`): will be executed when the navigation menu of the normal, reader and global views is rendered,
	to change the buttons switching between these reading modes. The buttons (instances of `FreshRSS_ReadingMode`, by default those of the three views) will be passed as parameter:
	return them (or a list with buttons added, removed, reordered or modified). Returning `null` shows the default buttons.
	A `FreshRSS_ReadingMode` is created with an ID (the CSS class of the button, and the name of its default icon), a title (the tooltip),
	the URL parameters of its link (`['c' => …, 'a' => …, 'params' => […]]`), and whether it is shown as active; `setName()` replaces the content of the button.
	The name and the title are inserted as HTML, so escape text taken from elsewhere (e.g. with `htmlspecialchars()`).
	```php
	$this->registerHook(Minz_HookType::NavReadingModes, static function (array $readingModes): array {
		$readingModes[] = (new FreshRSS_ReadingMode(
			'view-gallery',
			'Gallery',
			['c' => 'gallery', 'a' => 'index', 'params' => []],
			Minz_Request::controllerName() === 'gallery'
		))->setName('🖼️');
		return $readingModes;
	});
	```
* `Minz_HookType::PlainTextDiff` (`function(list<string> $previousLines, list<string> $lines): string | null`): called when a diff of the lines of a plain text feed (feed kind “Plain text (show diff)”) is computed during actualization. The hook must return null when it declines to handle the case, in which case the next extension or a basic list of inserted (➕) and deleted (➖) lines is used; otherwise it returns a string of already HTML-escaped inner HTML, which FreshRSS core wraps in `<pre class="text-plain">` (an empty string means a handled case with no changes).
* `Minz_HookType::PostUpdate` (`function() -> none`): will be executed at the end of an update of FreshRSS through the web interface (*Administration → Update*),
	in the request following the installation of the new version, so with the code of the new version: after the `do_post_update()` function of the update script
	(or, for a Git installation, after checking that no update is left), whether this step succeeded or not.
	The extensions that are called are the system ones and the user extensions of the administrator running the update.
	Useful for instance to clear a cache or to migrate the data of an extension. It is not executed when FreshRSS is updated otherwise (e.g. with `git pull` or a new Docker image).
* `Minz_HookType::SimplepieAfterInit` (`function(FreshRSS_SimplePieCustom $simplePie, FreshRSS_Feed $feed, bool $result): void`): Triggered after fetching an RSS/Atom feed with SimplePie. Useful for instance to get the HTTP response headers (e.g. `$simplePie->data['headers']`).
* `Minz_HookType::SimplepieBeforeInit` (`function(FreshRSS_SimplePieCustom $simplePie, FreshRSS_Feed $feed): void`): Triggered before fetching an RSS/Atom feed with SimplePie.
* `Minz_HookType::ViewModes` (`function(array<FreshRSS_ViewMode> $viewModes): array|null`): Allow extensions to register additional view modes than *normal*, *reader*, *global*.

> ℹ️ Note: the `Minz_HookType::Simplepie*` hooks are only fired for feeds using SimplePie via pull, i.e. normal RSS/Atom feeds. This excludes WebSub (push), and the various HTML or JSON Web scraping methods.

### Asking for the password again (reauthentication)

Before a sensitive action (e.g. one changing credentials, or running code), call `FreshRSS_Auth::requestReauth()`,
and stop if it returns `true`: the user is then asked for their password again, and comes back afterwards
to the URL of the request (without submitted form data), or to the optional `redirect` given
(an `ajax` request gets a 403 instead). It returns `false` when a recent reauthentication is still valid, or when none is required.

```php
// In an action of a controller of your extension, or in `handleConfigureAction()`
if (FreshRSS_Auth::requestReauth()) {
	return;
}

// In an `ActionExecute` hook for an action of FreshRSS
if (Minz_Request::is('configure', 'display') && Minz_Request::isPost() &&
	FreshRSS_Auth::requestReauth(reason: _t('ext.my_extension.reauth_reason'))) {
	return false;
}
```

The reauthentication prompt says what the password is required for: the actions of FreshRSS it knows about,
the name of your extension for its own controllers, or else the optional `reason` (plain text) given to `requestReauth()`, which is kept in the session and never taken from a URL.

For a form submitted to such an action, add `data-reauth="1"` to the `<form>` element:
the password is then asked in a dialog before submitting, so that the user does not lose what they typed.
Likewise for a link to a page asking for the password when it loads, e.g. in a menu (`<a href="…" data-reauth="1">`):
the dialog is shown instead of leaving the page for the reauthentication page.

### JavaScript events

```javascript
function use_context() {
	// Something that refers to the window.context
}

if (document.readyState && document.readyState !== 'loading' && typeof window.context !== 'undefined' && typeof window.context.extensions !== 'undefined') {
	use_context();
} else {
	document.addEventListener('freshrss:globalContextLoaded', use_context, false);
}
```

The following events are available:

* `freshrss:globalContextLoaded`: will be dispatched after load the global `context` variable, useful for referencing variables injected with the `Minz_HookType::JsVars` hook.
* `freshrss:entryStateChange`: will be dispatched on `document` after an entry has finished being marked as read or unread (i.e. once the underlying AJAX request has completed). The `detail` property of the event contains `id` (the entry ID) and `isRead` (the new read state). Useful for extensions that display their own read/unread indicator outside of the main article list, e.g. in a custom reading pane.

### Injecting CDN content

When using the `init` method, it is possible to inject scripts from CDN using the `Minz_View::appendScript` directive.
FreshRSS will include the script in the page but will not load it since it will be blocked by the default content security policy (**CSP**).
To amend the existing CSP, you need to define the extension CSP policies:
```php
// in the extension.php file
protected array $csp_policies = [
	'default-src' => 'example.org',
];
```
This will only amend the extension CSP to FreshRSS CSP.

### Translations

An extension provides its translations in its `i18n` directory, with a directory per language, named like the ones of FreshRSS (e.g. `en`, `pl`, `pt-BR`).
They are loaded with `$this->registerTranslates()`, usually in the `init` method.

Each file of a language directory is a top-level key, returning a PHP array: the keys of `i18n/en/ext.php` are used with `_t('ext.…')`.
Put the keys of your extension under a key of its own in `ext.php`, e.g. `i18n/en/ext.php`:

```php
<?php
return [
	'hello_world' => [
		'greeting' => 'Greeting',
		'greeting_empty' => 'The greeting must not be empty',
		'saved' => 'Greeting saved for %s',
	],
];
```

and the same keys in `i18n/pl/ext.php`:

```php
<?php
return [
	'hello_world' => [
		'greeting' => 'Powitanie',
		'greeting_empty' => 'Powitanie nie może być puste',
		'saved' => 'Zapisano powitanie dla %s',
	],
];
```

`_t('ext.hello_world.greeting')` then returns the text in the language of the user, and `_t('ext.hello_world.saved', $username)` replaces `%s` (like `sprintf()`).

A key must be in **every** language directory of your extension:

* A key missing in the language of the user is shown as the key itself (e.g. `ext.hello_world.greeting_empty`): there is no fallback to English for a single key.
* English is only used when your extension has no directory for the language of the user, so always provide `en`.

The `make i18n-*` commands of FreshRSS do that with the `i18n-path` variable, e.g. to add a key (with the English text in every language, marked with `// TODO`):

```sh
make i18n-add-key key=ext.hello_world.greeting value='Greeting' i18n-path=extensions/xExtension-HelloWorld/i18n
```

See [Translations of an extension](../../internationalization.md#translations-of-an-extension) for the other commands (adding a language, checking the translations, …).

Keep the keys of your extension in its own files.
A file named like one of FreshRSS (e.g. `gen.php`) is merged with it, so an extension could also add keys there or change the texts of FreshRSS.
Avoid it: a changed text applies to all of FreshRSS, and the English one also replaces the translation of FreshRSS in the languages that your extension does not provide.

### Writing your own configure.phtml

When you want to support user configurations for your extension or simply display some information, you have to create the `configure.phtml` file.

FreshRSS shows it in the configuration panel of your extension: in the slider of the extensions page, or on a page of its own (e.g. when following a link to it).
Inside the file, `$this` is your extension object.

A form in `configure.phtml` must be sent with `POST` to the `extension/configure` action, with the CSRF token:

```php
<?php
	declare(strict_types=1);
	/** @var HelloWorldExtension $this */
?>
<form action="<?= _url('extension', 'configure', 'e', urlencode($this->getName())) ?>" method="post" data-auto-leave-validation="1">
	<input type="hidden" name="_csrf" value="<?= FreshRSS_Auth::csrfToken() ?>" />
	<div class="form-group">
		<label class="group-name" for="greeting"><?= _t('ext.hello_world.greeting') ?></label>
		<div class="group-controls">
			<input type="text" name="greeting" id="greeting"
				value="<?= htmlspecialchars($this->getUserConfigurationString('greeting') ?? '', ENT_COMPAT, 'UTF-8') ?>" />
		</div>
	</div>

	<div class="form-group form-actions">
		<div class="group-controls">
			<button type="submit" class="btn btn-important"><?= _t('gen.action.submit') ?></button>
			<button type="reset" class="btn"><?= _t('gen.action.cancel') ?></button>
		</div>
	</div>
</form>
```

In the slider, the `reset` button also closes the slider.

Keep the `data-auto-leave-validation="1"` attribute of the form:
it remembers the values of its fields, so that FreshRSS asks for confirmation before closing the slider or leaving the page with unsaved changes.
Without it, they are lost without a warning.
A field can be left out with a `data-no-leave-validation` attribute.

The `extension/configure` action calls the `handleConfigureAction` method of your extension, both to show the form and when it is submitted.
This is where the submitted values are validated and saved:

```php
#[\Override]
public function handleConfigureAction(): void {
	$this->registerTranslates();

	if (Minz_Request::isPost()) {
		$greeting = trim(Minz_Request::paramString('greeting', plaintext: true));
		if ($greeting === '') {
			Minz_Request::setBadNotification(_t('ext.hello_world.greeting_empty'));
			return;
		}
		$this->setUserConfigurationValue('greeting', $greeting);
		Minz_Request::setGoodNotification(_t('feedback.conf.updated'));
	}
}
```

* The `init` method is only called for an enabled extension, but the configuration panel of a disabled extension can be opened too:
	register what the panel needs (e.g. the translations) in `handleConfigureAction` as well.
* A *system* extension can only be configured by an administrator.
* For sensitive settings, start `handleConfigureAction` with `if (FreshRSS_Auth::requestReauth()) { return; }`,
	so that the user is asked for their password again when the administrator requires it.

To save and read the values, use the methods of `Minz_Extension`:

* `setUserConfigurationValue($key, $value)` saves a value for the current user, and `setSystemConfigurationValue($key, $value)` for all users (e.g. by a *system* extension).
	The configuration is saved right away, and a `null` value removes the key.
* `getUserConfigurationString($key)`, `getUserConfigurationInt($key)`, `getUserConfigurationBool($key)` and `getUserConfigurationArray($key)`
	(and the same `getSystemConfiguration*()` methods) return a saved value, or `null` when it is not set or does not fit the type.
* `removeUserConfiguration()` and `removeSystemConfiguration()` remove all the values of the extension.

These values are kept under the name of the extension in the `extensions` entry of the configuration, so they cannot collide with the settings of FreshRSS or of other extensions.
Writing attributes of the configuration directly also works
(`FreshRSS_Context::userConf()->_attribute($key, $value)` or `FreshRSS_Context::systemConf()->_attribute($key, $value)`, followed by `->save()`),
and many existing extensions do so, but the methods of `Minz_Extension` above are recommended.

To replace a setting of FreshRSS for the current request only (e.g. in the `init` of a *user* extension), use `_temporaryAttribute($key, $value)` instead of `_attribute()` (since FreshRSS 1.31.2):

```php
FreshRSS_Context::userConf()->_temporaryAttribute('theme', 'Nord');
```

FreshRSS then uses this value, but it is never saved, even when something else saves the configuration during the same request, so the user gets their own setting back when your extension is disabled.
Setting the value normally afterwards saves it as usual. This includes the settings pages of FreshRSS: their forms show the temporary value, and submitting them saves it.

After `handleConfigureAction`, FreshRSS shows the response itself, in the same request:
the extensions page with the form in the slider when the form was submitted from the slider (forms loaded in the slider get a hidden `slider` field),
and the configuration page of the extension otherwise.
So there is no need for a redirect after saving, and the notification set with `Minz_Request::setGoodNotification()` or `Minz_Request::setBadNotification()` is shown on that response.

Two things can still show old values after saving:

* The response is built in the same request as the save, after `init`.
	If `init` copies settings into properties of your extension, update them when saving, or read the settings when showing the form,
	otherwise the form shows the old values.
	`getUserConfiguration*()` and `getSystemConfiguration*()` already return the values saved with `setUserConfigurationValue()` and `setSystemConfigurationValue()`.
* If you save settings outside of the configuration (e.g. a file saved with `saveFile()`), call `FreshRSS_UserDAO::touch()` after saving.
	The pages of FreshRSS are cached by the browser until the configuration of the user changes, so other pages would keep showing the old settings.

If you do need a redirect (e.g. so that the next page is built after the save, like the *User CSS* extension, to load the updated stylesheet),
keep the `slider` parameter, otherwise a form submitted from the slider leads to the configuration page of the extension:

```php
$params = ['e' => $this->getName()];
if (Minz_Request::paramBoolean('slider')) {
	$params += ['slider' => '1', '#' => 'slider'];
}
Minz_Request::good(_t('feedback.conf.updated'), ['c' => 'extension', 'a' => 'configure', 'params' => $params]);
```
