---
description: FreshRSS introduction and conventions for AI agents and human contributors
---

# FreshRSS introduction and conventions

FreshRSS is an open-source news aggregator supporting RSS/ATOM/WebSub and also Web scraping.

The market segment is mostly self-hosting, although multiple user accounts are supported.
It is supposed to be installed on a modest server (mostly, but not limited to, Linux) and can be accessed through a Web UI and an API.

It is written in PHP to make it easy to deploy and easy to contribute to.

More information can be found in [README](README.md) and in the [documentation](docs/en/) published at <https://freshrss.github.io/FreshRSS/en/>

## Instruction structure for AI agents and humans

* [`.github/instructions/`](.github/instructions/) contain the instructions that primarily match filename patterns.
* [`.github/skills/`](.github/skills/) contain the skills to achieve higher-level goals, potentially combining multiple instructions.
* **`AGENTS.md`** is the entry point description for AI coding agents and contributors, referencing other documents such as instructions and skills.
* Favour standard conventions over vendor-specific ones.
* To reduce duplication, refer to enforceable configuration files instead of excessive free-text repetitions.
* **Note:** Please limit AI-assisted pull requests to **10 open at a time** per contributor, and send them directly without filing an issue first, to reduce noise.
* When reporting or fixing a bug, state in the issue or pull request (optional for security reports), to help prioritize the bugs that people encounter:
	* How it was found: “By a user of FreshRSS (no AI assistance)”, “By a user of FreshRSS (with AI assistance)” or “Not by a user of FreshRSS (e.g. by looking for bugs with an AI agent or in the code)”.
		Never claim “By a user” for a bug that an agent found without human involvement, even if the agent was using FreshRSS or reproduced it afterwards.
	* Whether it was reproduced on a real FreshRSS instance: “Yes, on a running FreshRSS instance” or “No, only from reading the code”.
		Reproduce it on an instance if at all possible, and never claim it without having done it. A unit test alone does not count.

## Pull requests

Maintainers review every changed line, so the best pull request is the smallest diff that solves the problem.

* Change only the lines needed for the task at hand: one topic per pull request.
* Do not refactor, rename, reformat, reorder, or fix unrelated issues in passing: mention them in the pull request description instead.
* Prefer adapting an existing line over adding new code, and do not add abstractions, options, or defensive checks that the task does not require.
* Do not add comments, unless the code would otherwise be misleading to a maintainer.
	In particular, no comments that restate the code or describe the change, the bug, or its history: that belongs in the pull request description.
* Do not edit or remove existing comments unless the change makes them wrong.
* Keep tests minimal: cover the changed behaviour once, preferably by extending an existing test, and do not test each function individually.
	Excessive tests bury reviewers and make the code harder to change.
* Before submitting, review the full diff (`git diff edge...HEAD`) once more, to simplify it: a first working version can usually be made considerably smaller.
	Revert every hunk that is not strictly needed.
* When maintaining a pull request, merge `edge` when there are conflicts to resolve, and avoid force-push or rewrite.
	See [Working with pull requests](docs/en/developers/04_Pull_requests.md#how-to-sync-your-pr-with-the-edge-branch).
* Read [`_general.instructions.md`](.github/instructions/_general.instructions.md), and the instructions in the same folder matching the types of the files changed.

## Code structure

* `app/Controllers/` – Controllers extend `FreshRSS_ActionController`, named as `{name}Controller.php` with class `FreshRSS_{name}_Controller`
* `app/Models/` – Domain models extend `Minz_Model`.
	* DAOs may have some database-specific inheritance, e.g.: `*DAO.php` (base or MySQL), `*DAOSQLite.php` (SQLite), `*DAOPGSQL.php` (PostgreSQL)
* `app/views/{controller}/` – View templates are `.phtml` files mixing PHP and HTML
* `app/views/helpers/` – Reusable view elements with `$this->partial('name')`
* `lib/core-extensions/` or `extensions/` – FreshRSS extensions
* `lib/Minz/` – Core framework: routing, sessions, translations, extensions, PDO abstraction
* `lib/lib_rss.php` – Contain `spl_autoload_register` and other global functions
* `p/` – Public Web root. Only the content of this folder should be exposed if possible (`p/` should not be visible in the public URL)
	* Only the `p/i/` path should be access controlled. The main entry point is `p/i/index.php`
	* `p/api/greader.php` – Primary API for mobile clients
	* `p/api/pshb.php` – Receive realtime pushes via WebSub
	* `p/themes/` – UI themes

### Configuration data

* Constants: [`constants.php`](constants.php) overridden in `constants.local.php`
* System config: [`config.default.php`](config.default.php) overridden in `data/config.php`
* User config: [`config-user.default.php`](config-user.default.php) overridden in `data/users/{username}/config.php`

> ℹ Access via `FreshRSS_Context::systemConf()` and `FreshRSS_Context::userConf()`

## Database patterns

Three database backends supported: SQLite, PostgreSQL, MySQL/MariaDB.
The SQL differences are implemented through inheritance:

```php
// Base DAO with common queries
class FreshRSS_EntryDAO extends Minz_ModelPdo { }
// Database-specific overrides
class FreshRSS_EntryDAOSQLite extends FreshRSS_EntryDAO { }
class FreshRSS_EntryDAOPGSQL extends FreshRSS_EntryDAO { }
```

A factory pattern selects the correct DAO, e.g.:

```php
FreshRSS_Factory::createEntryDao();
```

**Important**: in database, VARCHAR/TEXT fields are HTML-encoded, except `attributes` fields, which contain JSON, and which sub-strings are not HTML-encoded.

## Main development commands

> ℹ Recommended before committing

```sh
# Runs all tests: PHPUnit, PHPCS, PHPStan, typos
make test-all

# Auto-fix all trivial issues: whitespace, RTL CSS, translations, SVG image optimization
make fix-all

# See a list of commands:
make help
```

CI/CD is defined in [`.github/workflows/tests.yml`](.github/workflows/tests.yml)

A Dev Container is available under [`.devcontainer/`](.devcontainer/).

## Docker

> ℹ Check [Docker documentation](Docker/README.md).

## CLI Tools

There are scripts in `cli/` for admin tasks, such as:

```sh
./cli/list-users.php
```

> ℹ Check [CLI documentation](cli/README.md).

When possible, it is best to run as Web server user:

```sh
sudo -u www-data cli/actualize-user.php --user alice
```

or at least re-apply the file permissions after CLI operations:

```sh
cli/access-permissions.sh
```

## Security scanning

Review [`SECURITY.md`](SECURITY.md) and [`docs/threat_model.md`](docs/threat_model.md) for more information.
