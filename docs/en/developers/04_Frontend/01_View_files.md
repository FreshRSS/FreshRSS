# View files

## The .phtml files

The pages of FreshRSS are made of `.phtml` files: HTML mixed with PHP, rendered by the views of the [Minz framework](../Minz/index.md#views) (`Minz_View`).

* `app/views/<controller>/<action>.phtml` is the view of an action, picked from the `c` and `a` parameters of the URL (e.g. `app/views/index/tos.phtml` for `?c=index&a=tos`).
	A controller can pick another file with `$this->view->_path('extension/index.phtml')`.
* `app/layout/layout.phtml` is the page around the view: it writes the `<head>`, includes the header, and renders the view with `$this->render()`.
	`$this->view->_layout(null)` in a controller renders the view without the layout, e.g. for the answers to AJAX requests.
* `$this->partial('aside_configure')` includes a file of `app/layout/`, here `app/layout/aside_configure.phtml` (the sidebar of the configuration pages).
* `$this->renderHelper('feed/update')` includes a file of `app/views/helpers/`, here `app/views/helpers/feed/update.phtml`: a part shared by several views.
	`$this->helperToString()` returns it as a string instead.

Inside a `.phtml` file, `$this` is the view object of the controller: a `FreshRSS_View`, or the subclass given to the constructor of the controller (e.g. `FreshRSS_ViewStats` for `FreshRSS_stats_Controller`).
The controller passes values through the properties of `$this->view`, which are declared with their types in that class.
For example, the action of the terms of service in `app/Controllers/indexController.php`:

```php
public function tosAction(): void {
	$terms_of_service = file_get_contents(TOS_FILENAME);
	// …
	$this->view->terms_of_service = $terms_of_service;
	$this->view->can_register = !FreshRSS_user_Controller::max_registrations_reached();
	FreshRSS_View::prependTitle(_t('index.tos.title') . ' · ');
}
```

and its view, `app/views/index/tos.phtml`, with a `@var` comment giving the type of `$this` to PHPStan:

```php
<?php
	declare(strict_types=1);
	/** @var FreshRSS_View $this */
	if (FreshRSS_Auth::hasAccess()) {
		$this->partial('aside_configure');
	}
?>
<main class="post content<?= !FreshRSS_Auth::hasAccess() ? ' centered' : ''?>">
	<h1><?= _t('index.tos.title')?></h1>
	<?= $this->terms_of_service ?>
</main>
```

The scripts and style sheets of a page are added with `FreshRSS_View::appendScript()` and `FreshRSS_View::appendStyle()`, usually by its controller.

An extension that calls `$this->registerViews()` has its `views/` and `layout/` directories searched before those of FreshRSS: a file with the same path replaces the one of FreshRSS (view, helper or partial), and the views of the controllers of the extension go there too.
See [Writing extensions](../03_Backend/05_Extensions.md#basic-files-and-folders).

## Writing a URL

URLs to FreshRSS pages are built with `_url()` in views, and with `Minz_Url::display()` in controllers (see also [Working with URLs](../Minz/index.md#working-with-urls)).

`_url($controller, $action, ...$parameters)` takes the parameters as pairs of a key and a value:

```php
<a href="<?= _url('index', 'index', 'get', 'c_' . $this->category->id()) ?>"><?= _i('link') ?> <?= _t('gen.action.filter') ?></a>
```

* The URL is relative to the main page (`p/i/`), e.g. `./?get=c_2`: `c` and `a` are left out when they are `index`.
* The keys and values are URL-encoded, and joined with `&amp;` for HTML attributes. Don’t encode them yourself.
* A `#` key adds a fragment: `_url('configure', 'query', 'id', 3, '#', 'slider')` gives `./?c=configure&amp;a=query&amp;id=3#slider`.
* With an odd number of parameters, `_url()` returns an empty string.

`Minz_Url::display($url, $encoding, $absolute)` takes the URL as an array, or as a string for a static file:

* `['c' => 'auth', 'a' => 'login', 'params' => ['key' => 'value']]` for a page of FreshRSS.
	`Minz_Request::modifiedCurrentRequest(['search' => …])` gives the array of the current page with some parameters changed.
* A path relative to `p/`, e.g. `Minz_Url::display('/themes/icons/favicon.svg')` gives `../themes/icons/favicon.svg`.
* `$encoding` is `'html'` by default (`&amp;` and HTML escaping); use `'php'` for a URL that does not go into HTML, e.g. in JSON for JavaScript (`app/views/helpers/javascript_vars.phtml`):
	`Minz_Url::display(['c' => 'auth', 'a' => 'login'], 'php')`.
* `$absolute` is `false` by default (relative URL); `true` gives a full URL built from the `base_url` of the configuration (e.g. for the bookmarklet, or the API address shown to the user), and `'root'` only its path (e.g. `/i/?c=auth&amp;a=login`).

## Displaying an icon

`_i($name, $type)` displays an icon, e.g. `<?= _i('configure') ?>`.

* The icon is `p/themes/<theme>/icons/<name>.svg` when the theme of the user has it (see [Overriding icons](02_Design.md#overriding-icons)), otherwise `p/themes/icons/<name>.svg`.
* `$type` is one of the `FreshRSS_Themes::ICON_*` constants:
	* `ICON_DEFAULT` (default): `ICON_IMG`, or `ICON_EMOJI` when the `icons_as_emojis` option of the user is enabled;
	* `ICON_IMG`: an `<img class="icon">` element, with the emoji as `alt` text;
	* `ICON_EMOJI`: the emoji, in a `<span class="icon">`;
	* `ICON_URL`: only the URL of the image, e.g. in `app/layout/header.phtml`:

```php
<img class="logo" src="<?= _i('FreshRSS-logo', FreshRSS_Themes::ICON_URL) ?>" alt="FreshRSS" width="160" height="32" loading="lazy" />
```

`_i()` only knows the icons listed with their emoji in `FreshRSS_Themes::alt()`, and returns an empty string for any other name.
A new icon needs its SVG file in `p/themes/icons/` (optimised with `make svgo`) and an entry in that list.

## Internationalisation

Texts shown to the user come from `_t($key, ...$arguments)` (a shortcut for `Minz_Translate::t()`), in the language of the user.
The first part of the key is a file of `app/i18n/<language>/`, and the next parts are the keys of its nested arrays: `_t('index.tos.title')` is `'tos' => ['title' => …]` in `app/i18n/<language>/index.php`.

* Arguments replace the `%s`, `%d`, … of the text, like `sprintf()`, e.g. in `app/views/user/profile.phtml`:
	`_t('conf.profile.api.check_link', Minz_Url::display('/api/', 'html', true))`.
* The text is not escaped: translations may contain HTML, and the arguments are inserted as they are.
* Texts needed by JavaScript are passed in the `i18n` entries of `app/views/helpers/javascript_vars.phtml`, and read as `context.i18n` in `p/scripts/main.js`.

For a text depending on a number, `Minz_Translate::plural($key, $number)` picks the form for that number in the language of the user, or returns `null` when the key has no plural forms.
The forms are the keys `0`, `1`, … of the key: two in English, as many as the `plurals.php` file of each language defines.
For example, `app/i18n/en/gen.php` has:

```php
'body_new_articles' => array(
	0 => 'There is %d new article to read on FreshRSS.',
	1 => 'There are %d new articles to read on FreshRSS.',
),
```

and `app/views/javascript/nbUnreadsPerFeed.phtml` uses it with:

```php
Minz_Translate::plural('gen.js.feedback.body_new_articles', $nbNew) ?? _t('gen.js.feedback.body_new_articles', $nbNew)
```

Keys are added, changed and translated with the `make i18n-*` commands (adding `<key>.0` and `<key>.1` with `make i18n-add-key` gives the languages with more plural forms their extra ones): see [Contributing to internationalization](../../internationalization.md).
For the translations of an extension, see [Translations](../03_Backend/05_Extensions.md#translations).
