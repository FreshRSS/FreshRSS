# Database schema

FreshRSS stores the subscriptions and articles of each user in a database: SQLite, PostgreSQL, or MySQL / MariaDB.
The tables are created by the SQL in [`app/SQL/install.sql.*.php`](https://github.com/FreshRSS/FreshRSS/tree/edge/app/SQL), one file per database type.
They are accessed through the DAO classes `app/Models/*DAO.php` (written for MySQL / MariaDB),
with `*DAOSQLite.php` and `*DAOPGSQL.php` variants overriding what differs for SQLite and PostgreSQL.

## One set of tables per user

* SQLite: each user has their own database file, `./data/users/<username>/db.sqlite`, and the tables have no prefix (`entry`, `feed`…).
* PostgreSQL and MySQL / MariaDB: all users share the database configured in `./data/config.php`,
	and each user has their own tables, named `<prefix><username>_<table>`, e.g. `freshrss_alice_entry` with the default prefix `freshrss_`.
* In SQL queries, write the table names as `` `_entry` ``:
	`Minz_PdoTrait` replaces `` `_ `` with `` `<prefix><username>_ `` (or with `` ` `` for SQLite) before running the query.
	* For PostgreSQL, `Minz_PdoPgsql` then turns the backticks into double quotes, and ` LIKE ` into ` ILIKE `.
		This is why camelCase column names such as `` `lastSeen` `` must be written in backticks: PostgreSQL would otherwise fold them to lowercase.
* The tables are created by `FreshRSS_UserDAO::createUser()` when the user is created, and dropped by `deleteUser()`.
* There is no table shared by all users: users, settings, and sessions are not stored in the database (see [Data outside the database](#data-outside-the-database)).

## Tables and relations

| Table | Content | References |
| ----- | ------- | ---------- |
| `category` | Categories of feeds | |
| `feed` | Subscriptions | `category` → `category.id`, `ON DELETE SET NULL` |
| `entry` | Articles | `id_feed` → `feed.id`, `ON DELETE CASCADE` |
| `entrytmp` | New articles, during a refresh | `id_feed` → `feed.id`, `ON DELETE CASCADE` |
| `tag` | Labels (user labels, not the tags of the articles in the feeds) | |
| `entrytag` | Labels of the articles | `id_tag` → `tag.id` and `id_entry` → `entry.id`, both `ON DELETE CASCADE` |

All the foreign keys also use `ON UPDATE CASCADE`.
SQLite enforces foreign keys only when enabled for the connection, which `Minz_PdoSqlite` does with `PRAGMA foreign_keys = ON`.

## Differences between databases

### Types

| Use | SQLite | PostgreSQL | MySQL / MariaDB |
| --- | ------ | ---------- | --------------- |
| Auto-increment IDs (`category`, `feed`, `tag`) | `INTEGER PRIMARY KEY AUTOINCREMENT` | `SERIAL` (sequence `<table>_id_seq`) | `INT AUTO_INCREMENT` |
| Booleans (`is_read`, `is_favorite`) | `BOOLEAN` (stored as 0 or 1) | `SMALLINT` | `BOOLEAN` (`TINYINT(1)`) |
| `hash` | `BINARY(16)` (stored as a `BLOB`) | `BYTEA` | `BINARY(16)` |
| Article content | `content TEXT` | `content TEXT` | `content_bin MEDIUMBLOB`, compressed with `COMPRESS()` |
| `feed.priority` | `TINYINT(2)` | `SMALLINT` | `TINYINT(2)` |
| `feed.website` | `VARCHAR(32768)` | `VARCHAR(32768)` | `TEXT` |
| Tables | | | `ENGINE = INNODB`, `utf8mb4` |

* Dates are Unix timestamps in seconds, stored as `BIGINT`. Article IDs are in microseconds (see [below](#ids-guid-and-hash-of-articles)).
* SQLite does not enforce the length of `VARCHAR`: the DAOs truncate the values before writing them (e.g. `entry.title` to 8192 bytes), so that all databases accept the same data.
* MySQL / MariaDB:
	* The indexed names (`category.name`, `feed.name`, `tag.name`) are `VARCHAR(191)`, the longest that fits in an InnoDB index of 767 bytes in `utf8mb4` (`FreshRSS_DatabaseDAO::LENGTH_INDEX_UNICODE`).
	* A `TEXT` column, such as `attributes`, holds at most 65535 bytes (`FreshRSS_DatabaseDAO::LENGTH_TEXT`).
	* `content_bin` is read with `UNCOMPRESS()`, and `FreshRSS_EntryDAO::isCompressed()` tells which of the two content columns to use.

### Character sets, collations, and case sensitivity

* MySQL / MariaDB: the tables use `utf8mb4` with the collation `utf8mb4_unicode_ci` (also used when FreshRSS creates the database), and the connection uses `SET NAMES utf8mb4`.
	* Comparisons, `LIKE`, and `UNIQUE` keys ignore the case and the accents: e.g. the categories `Café` and `cafe` have the same name.
	* The columns that only hold ASCII (`entry.guid`, `entry.link`, `feed.url`, `feed.website`, `feed.httpAuth`) use `latin1` with the binary collation `latin1_bin`: they are case-sensitive.
* PostgreSQL: the connection uses UTF-8 (and so does the database when FreshRSS creates it). Comparisons and `UNIQUE` keys are case-sensitive, but `LIKE` is replaced by the case-insensitive `ILIKE` (accents still matter).
* SQLite: comparisons and `UNIQUE` keys are case-sensitive, and `LIKE` ignores the case of ASCII letters only.
* `FreshRSS_DatabaseDAO::strilike()` and its variants emulate these rules in PHP, e.g. for filters applied to new articles before they reach the database.

## Tables

### `category`

| Column | Type | Description |
| ------ | ---- | ----------- |
| `id` | `INT`, auto-increment | The category with the ID 1 is the default category, inserted when the tables are created (`FreshRSS_CategoryDAO::DEFAULTCATEGORYID`) |
| `name` | `VARCHAR(191)` | Unique |
| `kind` | `SMALLINT` | `0`: normal; `2`: [dynamic OPML](../OPML.md) (`FreshRSS_Category::KIND_*`) |
| `lastUpdate` | `BIGINT` | Date of the last refresh of a dynamic OPML |
| `error` | `BIGINT` | `0`, or the date of the last error of a dynamic OPML |
| `attributes` | `TEXT` | [JSON attributes](#json-attributes), e.g. `position`, `opml_url` |

When a category is deleted from the interface, its feeds are first moved to the default category, which cannot be deleted.

### `feed`

| Column | Type | Description |
| ------ | ---- | ----------- |
| `id` | `INT`, auto-increment | |
| `url` | `VARCHAR(32768)` | Address of the feed (not unique) |
| `kind` | `SMALLINT` | `0`: RSS / Atom; `10`: HTML + XPath; `25`: JSON Feed; etc. (`FreshRSS_Feed::KIND_*`) |
| `category` | `INT` | Category of the feed |
| `name` | `VARCHAR(191)` | |
| `website` | `VARCHAR(32768)` | Address of the website |
| `description` | `TEXT` | |
| `lastUpdate` | `BIGINT` | Date of the last successful refresh |
| `priority` | `TINYINT(2)` | Visibility: `20`: important; `10`: main stream; `0`: category only; `-5`: feed only; `-10`: hidden (`FreshRSS_Feed::PRIORITY_*`) |
| `pathEntries` | `VARCHAR(4096)` | CSS selector to retrieve the full content of the articles |
| `httpAuth` | `VARCHAR(1024)` | HTTP credentials, `user:password` encoded in Base64 |
| `error` | `BIGINT` | `0`, or the date of the last error |
| `ttl` | `INT` | Refresh interval in seconds; `0`: the default of the user; negative: the feed is muted |
| `attributes` | `TEXT` | [JSON attributes](#json-attributes), e.g. `archiving`, `curl_params`, `xpath`, `unicityCriteria` |
| `cache_nbEntries` | `INT` | Number of articles (cache, updated by `FreshRSS_FeedDAO::updateCachedValues()`) |
| `cache_nbUnreads` | `INT` | Number of unread articles (cache, likewise) |

Indexes: `name`, `priority`.

### `entry`

| Column | Type | Description |
| ------ | ---- | ----------- |
| `id` | `BIGINT` | See [below](#ids-guid-and-hash-of-articles) |
| `guid` | `VARCHAR(767)` | Identifier of the article in its feed (ASCII) |
| `title` | `VARCHAR(8192)` | |
| `author` | `VARCHAR(1024)` | Authors, each preceded by `;`, e.g. `;Alice; Bob` |
| `content` | `TEXT` | HTML content (`content_bin` with MySQL / MariaDB) |
| `link` | `VARCHAR(16383)` | Address of the article (ASCII) |
| `date` | `BIGINT` | Publication date |
| `lastSeen` | `BIGINT` | Last time the article was seen in its feed during a refresh (used by archiving and by “mark as read when gone”) |
| `lastModified` | `BIGINT` | Last time the article was updated by its feed, or `NULL` |
| `lastUserModified` | `BIGINT` | Last time the user changed its read or favourite state, or `NULL` |
| `hash` | `BINARY(16)` | See [below](#ids-guid-and-hash-of-articles) |
| `is_read` | `BOOLEAN` | |
| `is_favorite` | `BOOLEAN` | |
| `id_feed` | `INT` | Feed of the article |
| `tags` | `VARCHAR(2048)` | Tags (categories) given by the feed, each preceded by `#`, e.g. `#tag1 #tag2`; unrelated to the `tag` table |
| `attributes` | `TEXT` | [JSON attributes](#json-attributes), e.g. `enclosures` |

Keys and indexes: `UNIQUE (id_feed, guid)`; indexes `is_favorite`, `is_read`, `lastSeen`, `lastModified`, `lastUserModified`, and `(id_feed, is_read)`.

Deleting a feed deletes its articles, and the labels of those articles in `entrytag`, through the foreign keys.

### `entrytmp`

The same columns as `entry`, except `lastModified` and `lastUserModified`, with the same `UNIQUE (id_feed, guid)` and an index on `date`.

During a refresh, the new articles (those whose `guid` is not yet in `entry` for that feed) are inserted into `entrytmp`, ignoring duplicates.
`FreshRSS_EntryDAO::commitNewEntries()` then moves them all to `entry` in one transaction, sorted by publication date, and deletes them from `entrytmp`.
This happens at the end of the refresh, or in a separate request (`c=feed&a=actualize&id=-1`) when the Web interface refreshes the feeds one by one.
Changes to known articles are written directly to `entry`.

### `tag`

| Column | Type | Description |
| ------ | ---- | ----------- |
| `id` | `INT`, auto-increment | |
| `name` | `VARCHAR(191)` | Unique |
| `attributes` | `TEXT` | [JSON attributes](#json-attributes), e.g. `filters` for applying the label automatically |

### `entrytag`

| Column | Type | Description |
| ------ | ---- | ----------- |
| `id_tag` | `INT` | Label |
| `id_entry` | `BIGINT` | Article |

Keys and indexes: `PRIMARY KEY (id_tag, id_entry)`; index `id_entry`.

## IDs, GUID, and hash of articles

* `id`: not auto-increment, but the time of reception in microseconds, from `uTimeString()` (the Unix time in seconds followed by 6 digits of microseconds, e.g. `1765958400123456`).
	* It gives the date when the article was added (`FreshRSS_Entry::dateAdded()`), the default sort order,
		and the limit up to which articles are marked as read (`idMax`), so that articles received meanwhile are not affected.
	* When the articles are moved from `entrytmp` to `entry`, they are renumbered in order of publication date,
		within the range of IDs that ends at the highest ID of the batch (`MAX(id) - COUNT(*) + rank`).
		The IDs therefore keep increasing with each refresh, but are not the exact time of reception of each article.
	* PHP handles them as strings, to support 32-bit platforms.
* `guid`: identifies the article within its feed (`UNIQUE (id_feed, guid)`), by default from the `<guid>` or `<id>` of the item.
	The feed attribute `unicityCriteria` can use the link or a SHA-1 of other fields instead, and a SHA-1 is also used when the item has no ID (`FreshRSS_Feed::decideEntryGuid()`).
* `hash`: MD5 of the link, title, authors, original content, and tags of the article (and of its attributes when it has enclosures), stored as 16 bytes.
	During a refresh, a known article whose hash or explicit publication date changed is updated in place, and its `lastModified` is set.
	The DAOs read and write it as hexadecimal: `hex()` / `unhex()` in MySQL / MariaDB, `encode()` / `decode()` in PostgreSQL, and for SQLite, `hex()` when reading and PHP’s `hex2bin()` when writing.

## JSON attributes

The tables `category`, `feed`, `entry`, and `tag` have an `attributes` column holding a JSON object, for settings that need no column of their own.
Use `FreshRSS_AttributesTrait` to read and write them, e.g. `$feed->attributeBoolean('read_upon_reception')` and `$feed->_attribute('read_upon_reception', true)`,
then save them with the DAO (e.g. `FreshRSS_FeedDAO::updateFeedAttribute()`).
A new attribute needs no change of the database schema.

## Updates of the schema

There is no migration system. Existing databases are updated as follows:

* The `install.sql.*.php` files only use `CREATE … IF NOT EXISTS`.
* When a query fails because of a missing column, `autoUpdateDb()` in the DAO adds it with `addColumn()` (`ALTER TABLE … ADD COLUMN`) and the query is retried.
	MySQL / MariaDB and PostgreSQL detect this by the error code (`42S22` / `42703`), SQLite by comparing with `PRAGMA table_info`.
	Columns added this way: `category.kind`, `category.lastUpdate`, `category.error`, `category.attributes`, `feed.kind`,
	`entry.attributes` and `entrytmp.attributes`, `entry.lastUserModified`, and `entry.lastModified`.
* With MySQL / MariaDB, `content_bin` is changed to `MEDIUMBLOB` when an article is too long for it.
* `FreshRSS_DatabaseDAO::minorDbMaintenance()` runs `SQL_UPDATE_MINOR` from the `install.sql.*.php` file (MySQL / MariaDB and PostgreSQL only),
	which changes older columns to their current types (e.g. `BIGINT` dates, longer URLs) and removes the former unique key on `feed.url`.
	It runs before refreshing the feeds, purging, and optimising the database.

When adding a column, add it to the three `install.sql.*.php` files and to `addColumn()` / `autoUpdateDb()` for the existing databases,
and to the expected columns in `FreshRSS_DatabaseDAO` (`entryIsCorrect()` etc., used by the installation check).
Also check that the SQLite export and import (`FreshRSS_DatabaseDAO::dbCopy()`, used by `./cli/export-sqlite-for-user.php` and `./cli/import-sqlite-for-user.php`) copy it.

## Data outside the database

* `./data/config.php`: the settings of the instance, including the database connection (`db`: type, host, database, user, prefix);
	see [Configuration not available in the UI](../../admins/17_configs_not_ui.md).
* `./data/users/<username>/config.php`: the settings of each user, including their password hash, user queries, and sharing services.
* `./data/users/<username>/log.txt`: the logs of each user; see [Logs and errors](../../admins/logs_and_errors.md).
* `./data/favicons/`: the favicons of the feeds, named by a hash of the feed (`FreshRSS_Feed::hashFavicon()`).
* `./data/cache/`: copies of the fetched feeds and Web pages, removed after `CLEANCACHE_HOURS`.

See [Backup](../../admins/05_Backup.md) for what to back up.

## See also

* [Database configuration](../../admins/DatabaseConfig.md)
