# External libraries

The libraries needed to run FreshRSS are included in its repository, so that an installation needs neither Composer nor npm.
The tools used for development are not included: they are installed on demand.

## PHP libraries

The PHP libraries are in `lib/`, and their versions (a release, or a commit of their Git repository) in [`lib/composer.json`](https://github.com/FreshRSS/FreshRSS/blob/edge/lib/composer.json):

* [SimplePie](https://github.com/FreshRSS/simplepie), in `lib/simplepie/simplepie/`: fetching and parsing feeds, and sanitising the HTML of articles.
	FreshRSS uses its own fork (see [below](#simplepie)).
* [PHPMailer](https://github.com/PHPMailer/PHPMailer), in `lib/phpmailer/phpmailer/`: sending emails (`Minz_Mailer`), e.g. to validate the email address of a user.
* [lib_opml](https://framagit.org/marienfressinaud/lib_opml), in `lib/marienfressinaud/lib_opml/`: reading and writing OPML files, for the import and export of subscriptions.
* [CssXPath](https://github.com/PhpGt/CssXPath), in `lib/phpgt/cssxpath/`: CSS selectors (`querySelector()`) with PHP < 8.4, for the DOM polyfill of SimplePie (`lib/simplepie/simplepie/compat/dom-polyfill.php`).

They are loaded by the autoloader of FreshRSS (`classAutoloader()` in `lib/lib_rss.php`), not by the one of Composer.

`lib/http-conditional.php` is [php-http-304](https://alexandre.alapetite.fr/doc-alex/php-http-304/), for HTTP conditional requests (`304 Not Modified`) on favicons (`p/f.php`) and on the static files of extensions (`p/ext.php`).
It is a single file, changed directly in FreshRSS.

### Updating

To update the libraries to the versions of `lib/composer.json`:

```sh
cd lib/
composer update --no-autoloader
```

* The scripts of `lib/composer.json` then delete the files matched by [`lib/.gitignore`](https://github.com/FreshRSS/FreshRSS/blob/edge/lib/.gitignore) (tests, documentation, unused classes, …) and the `.git` directories, to keep the installation small.
	A new file of a library is committed, unless it is added to `lib/.gitignore`.
* `lib/composer.lock`, `lib/autoload.php` and `lib/composer/` are not committed.
* Commit `lib/composer.json` together with the changed files of the library.
	Read the changelog of the library and the diff, and test, before committing.
* [Dependabot](https://github.com/FreshRSS/FreshRSS/blob/edge/.github/dependabot.yml) opens a monthly pull request to update `lib/composer.json` only: the command above must be run in it.

See also [`lib/README.md`](https://github.com/FreshRSS/FreshRSS/blob/edge/lib/README.md).

### SimplePie

FreshRSS uses [a fork of SimplePie](https://github.com/FreshRSS/simplepie), whose `freshrss` branch contains fixes that are not (yet) merged in [the main repository](https://github.com/simplepie/simplepie).
See [its read-me](https://github.com/FreshRSS/simplepie/blob/freshrss/.github/README.md) and [the differences](https://github.com/simplepie/simplepie/compare/master...FreshRSS:simplepie:freshrss).

Don’t change `lib/simplepie/` directly: the next update would undo it. To change SimplePie:

1. Open a pull request on the `freshrss` branch of [FreshRSS/simplepie](https://github.com/FreshRSS/simplepie), and if possible one on [simplepie/simplepie](https://github.com/simplepie/simplepie) too.
1. Once it is merged, open a pull request in FreshRSS that changes the commit of `simplepie/simplepie` in `lib/composer.json` (`dev-freshrss#<commit>`) and runs the update, with a link to the SimplePie pull request.

## JavaScript libraries

The JavaScript libraries are in `p/scripts/vendor/`:

* [Chart.js](https://www.chartjs.org/), in `p/scripts/vendor/chart.umd.min.js`: the charts of the statistics pages (`FreshRSS_stats_Controller`).
	It is not the file of the npm package: it is built from the Chart.js sources with the build target lowered from `es2022` to `es2021`, so that the charts still work in SeaMonkey,
	and the version is at the top of the file. To update it, build the new release tag the same way:

	```sh
	git clone https://github.com/chartjs/Chart.js && cd Chart.js
	git checkout tags/v4.5.1  # The new version
	sed -i 's/es2022/es2021/g' rollup.config.js
	pnpm install && pnpm run build
	# Then copy dist/chart.umd.min.js to p/scripts/vendor/
	```

	Give the SHA-256 of the built file in the pull request, so that the build can be reproduced (see [#7816](https://github.com/FreshRSS/FreshRSS/pull/7816) and [#8298](https://github.com/FreshRSS/FreshRSS/pull/8298)),
	and test the statistics pages, including the enlarge button: `p/scripts/statsWithChartjs.js` works around resizing issues of Chart.js v4.

## Development tools

The tools for tests and fixes (see [Running tests](../03_Running_tests.md)) are installed on demand by the commands of the `Makefile`, e.g. `make test-all`:

* The `require-dev` packages of [`composer.json`](https://github.com/FreshRSS/FreshRSS/blob/edge/composer.json), installed in `vendor/` (with Composer itself installed in `bin/`), with their versions in `composer.lock`:
	[PHPUnit](https://phpunit.de/), [PHPStan](https://phpstan.org/) with some of its extensions, and [PHP_CodeSniffer](https://github.com/PHPCSStandards/PHP_CodeSniffer).
* The `devDependencies` of [`package.json`](https://github.com/FreshRSS/FreshRSS/blob/edge/package.json), installed in `node_modules/`, with their versions in `package-lock.json`:
	[ESLint](https://eslint.org/), [stylelint](https://stylelint.io/), [markdownlint-cli2](https://github.com/DavidAnson/markdownlint-cli2), [RTLCSS](https://rtlcss.com/) (`make rtl`) and [SVGO](https://svgo.dev/) (`make svgo`).
* [typos](https://github.com/crate-ci/typos), downloaded in `bin/`, with its version and checksum in the `Makefile` and in `.github/workflows/tests.yml`.
	The CI also uses [shfmt](https://github.com/mvdan/sh) and [hadolint](https://github.com/hadolint/hadolint), with their versions in that workflow.
* [Jekyll](https://jekyllrb.com/), for this documentation, with its gems in `docs/Gemfile` and `docs/Gemfile.lock`:
	see [`docs/README.md`](https://github.com/FreshRSS/FreshRSS/blob/edge/docs/README.md) for building and serving it locally (`make build-docs`, `make serve-docs`).

Dependabot proposes monthly updates of the Composer, npm and Jekyll packages (and of the GitHub Actions); the other tools are updated by hand.
