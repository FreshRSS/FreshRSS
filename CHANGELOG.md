# FreshRSS changelog

See also [the FreshRSS releases](https://github.com/FreshRSS/FreshRSS/releases).

## 2027-0X-XX FreshRSS 1.31.3-dev


## 2027-01-02 FreshRSS 1.31.2

* Features
	* Read the authors in JSON Feeds [#10080](https://github.com/FreshRSS/FreshRSS/pull/10080), [#10100](https://github.com/FreshRSS/FreshRSS/pull/10100)
	* Add a date language to XPath scraping [#9946](https://github.com/FreshRSS/FreshRSS/pull/9946)
	* Accept a bracket index at the start of a JSON path [#10048](https://github.com/FreshRSS/FreshRSS/pull/10048)
	* Allow disabling article tags in shared user queries [#9955](https://github.com/FreshRSS/FreshRSS/pull/9955)
	* Log when a fetch may be retried after HTTP 429 or 503 [#10017](https://github.com/FreshRSS/FreshRSS/pull/10017)
* Security
	* SimplePie security fixes [#10069](https://github.com/FreshRSS/FreshRSS/pull/10069), [#10102](https://github.com/FreshRSS/FreshRSS/pull/10102),
		[FreshRSS/simplepie#123](https://github.com/FreshRSS/simplepie/pull/123),
		[GHSA-qr6c-f686-2wjx](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-qr6c-f686-2wjx),
		[GHSA-hcj8-j69h-mgh6](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-hcj8-j69h-mgh6),
		[GHSA-vjgf-rcg5-2j99](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-vjgf-rcg5-2j99),
		[GHSA-w2qj-p83h-2f86](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-w2qj-p83h-2f86),
		[GHSA-fp37-7j8j-4f74](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-fp37-7j8j-4f74),
		[GHSA-w874-4v5g-x7gf](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-w874-4v5g-x7gf),
		[GHSA-4773-vmc5-c96f](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-4773-vmc5-c96f)
	* Fix the SimplePie `Dom\` polyfill sanitizer [#10062](https://github.com/FreshRSS/FreshRSS/pull/10062), [FreshRSS/simplepie#123](https://github.com/FreshRSS/simplepie/pull/121),
		[GHSA-66xx-32qw-39xf](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-66xx-32qw-39xf)
	* Revert unsafe code [#10064](https://github.com/FreshRSS/FreshRSS/pull/10064), [GHSA-x87q-rc39-6jjg](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-x87q-rc39-6jjg)
		* Replaced by: Keep configuration saves whole after a crash or in parallel [#10070](https://github.com/FreshRSS/FreshRSS/pull/10070)
	* Better security of the legacy FULLCONTENT [#10072](https://github.com/FreshRSS/FreshRSS/pull/10072), [GHSA-h54r-j8mf-chgr](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-h54r-j8mf-chgr)
	* Safer `<img loading="lazy">` [#10075](https://github.com/FreshRSS/FreshRSS/pull/10075), [GHSA-crrf-wxqx-ggmg](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-crrf-wxqx-ggmg)
	* Keep the owner’s article states out of shared GReader JSON [#10067](https://github.com/FreshRSS/FreshRSS/pull/10067),
		[GHSA-crrf-wxqx-ggmg](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-98r8-9qgv-cj2g)
	* Reject non-HTTP(S) schemes in `checkUrl()` instead of prepending `https://` [#10016](https://github.com/FreshRSS/FreshRSS/pull/10016)
	* Refuse switching to form login when the admin has no password [#9988](https://github.com/FreshRSS/FreshRSS/pull/9988)
	* Delete the legacy session cookie also after remember-me login [#9981](https://github.com/FreshRSS/FreshRSS/pull/9981)
* Bug fixes
	* GReader API: Remove the user queries of a deleted label or category [#10008](https://github.com/FreshRSS/FreshRSS/pull/10008)
	* GReader API: Accept `user/<username>/label/` in subscription/edit [#9999](https://github.com/FreshRSS/FreshRSS/pull/9999)
	* GReader API: Fix labels with a slash in stream/contents query form [#9998](https://github.com/FreshRSS/FreshRSS/pull/9998)
	* GReader API: Fix labels with a slash when using the username [#9968](https://github.com/FreshRSS/FreshRSS/pull/9968)
	* GReader API: Fix adaptive view and unread count for `get=A` and `get=Z` [#9994](https://github.com/FreshRSS/FreshRSS/pull/9994)
	* Fever API: Return no items for a group without visible feeds [#9964](https://github.com/FreshRSS/FreshRSS/pull/9964)
	* Keep OR working after a single-quoted phrase [#10014](https://github.com/FreshRSS/FreshRSS/pull/10014)
	* Split search terms on full-width spaces (e.g. Japanese, Chinese) [#10101](https://github.com/FreshRSS/FreshRSS/pull/10101)
	* Search for `%`, `_` and `\` literally [#10006](https://github.com/FreshRSS/FreshRSS/pull/10006)
	* Fix advanced search with an apostrophe or `&` [#9963](https://github.com/FreshRSS/FreshRSS/pull/9963)
	* Keep the time zone in date duration searches [#9958](https://github.com/FreshRSS/FreshRSS/pull/9958)
	* Preserve quotes around text that looks like a saved search [#10000](https://github.com/FreshRSS/FreshRSS/pull/10000)
	* Fix negated quoted searches containing other quotes [#9996](https://github.com/FreshRSS/FreshRSS/pull/9996)
	* Match saved searches by their displayed names [#10082](https://github.com/FreshRSS/FreshRSS/pull/10082)
	* Keep the selected feed or category when reusing a saved search [#10085](https://github.com/FreshRSS/FreshRSS/pull/10085)
	* Keep the `#` inside article tags such as C# [#10074](https://github.com/FreshRSS/FreshRSS/pull/10074)
	* Match author regexes after the first author [#10025](https://github.com/FreshRSS/FreshRSS/pull/10025)
	* Fix unread dates links to use the same feed scope as the counts [#9666](https://github.com/FreshRSS/FreshRSS/pull/9666)
	* Keep the line breaks of plain-text articles in JSON Feeds [#10081](https://github.com/FreshRSS/FreshRSS/pull/10081)
	* Keep read state of existing articles when importing JSON [#10050](https://github.com/FreshRSS/FreshRSS/pull/10050)
	* Preserve shared article labels across JSON files in ZIP imports [#10035](https://github.com/FreshRSS/FreshRSS/pull/10035)
	* Fix JSON import of feeds with credentials in their URL [#9979](https://github.com/FreshRSS/FreshRSS/pull/9979)
	* Import: Avoid warnings for Feedbin-style JSON items [#9962](https://github.com/FreshRSS/FreshRSS/pull/9962)
	* Keep the items without a link in JSON feeds [#9957](https://github.com/FreshRSS/FreshRSS/pull/9957)
	* Split tags when importing TT-RSS articles [#10049](https://github.com/FreshRSS/FreshRSS/pull/10049)
	* Keep the article unicity criterion when importing OPML [#9954](https://github.com/FreshRSS/FreshRSS/pull/9954)
	* Do not mix the old and new filters of a feed when re-importing an OPML [#10077](https://github.com/FreshRSS/FreshRSS/pull/10077)
	* Keep muted feeds muted when re-importing OPML [#10037](https://github.com/FreshRSS/FreshRSS/pull/10037)
	* Keep dynamic OPML categories without feeds when importing an OPML [#10039](https://github.com/FreshRSS/FreshRSS/pull/10039)
	* Keep the full content action in OPML export and import [#10005](https://github.com/FreshRSS/FreshRSS/pull/10005)
	* Do not use the cache when manually refreshing a dynamic OPML [#9967](https://github.com/FreshRSS/FreshRSS/pull/9967)
	* Fix articles lost when refreshes run in parallel [#10071](https://github.com/FreshRSS/FreshRSS/pull/10071)
	* Fix unread counts after committing the articles of an interrupted refresh [#10023](https://github.com/FreshRSS/FreshRSS/pull/10023)
	* Contain errors during the refresh to the user concerned [#9757](https://github.com/FreshRSS/FreshRSS/pull/9757)
	* Never save configuration values meant for one request [#9997](https://github.com/FreshRSS/FreshRSS/pull/9997)
	* Keep articles visible while marking them unread [#10015](https://github.com/FreshRSS/FreshRSS/pull/10015)
	* Fix the first “mark as read” menu entry after loading more articles [#10044](https://github.com/FreshRSS/FreshRSS/pull/10044)
	* Send the first automatic read batch promptly after idle, and the following ones batched together [#10083](https://github.com/FreshRSS/FreshRSS/pull/10083)
	* Allow retrying to mark articles as read after a network error [#10003](https://github.com/FreshRSS/FreshRSS/pull/10003)
	* Fix unread count when a filter marks an updated article as read [#10004](https://github.com/FreshRSS/FreshRSS/pull/10004)
	* Fix full content duplicated when an article is updated [#10001](https://github.com/FreshRSS/FreshRSS/pull/10001)
	* Use local midnights for article date dividers across clock changes [#10041](https://github.com/FreshRSS/FreshRSS/pull/10041)
	* Fix same-title detection with numeric titles [#10086](https://github.com/FreshRSS/FreshRSS/pull/10086)
	* Resolve relative base URLs in XPath feeds [#10026](https://github.com/FreshRSS/FreshRSS/pull/10026)
	* No byte order mark in plain text fetched with `httpGet()` [#10019](https://github.com/FreshRSS/FreshRSS/pull/10019)
	* Follow HTML redirections whose URL is quoted [#10076](https://github.com/FreshRSS/FreshRSS/pull/10076)
	* Keep the position 0 of a category when saving its settings [#10079](https://github.com/FreshRSS/FreshRSS/pull/10079)
	* Keep the stored name of the default category when saving its settings [#10078](https://github.com/FreshRSS/FreshRSS/pull/10078)
	* Delete custom favicons when emptying a category [#9969](https://github.com/FreshRSS/FreshRSS/pull/9969)
	* Refuse an empty name when renaming a label, also via the GReader API [#10097](https://github.com/FreshRSS/FreshRSS/pull/10097)
	* Always use the default user when there is no authentication [#10010](https://github.com/FreshRSS/FreshRSS/pull/10010)
	* Fix error 404 when opening a feed with `allow_robots` [#9956](https://github.com/FreshRSS/FreshRSS/pull/9956)
	* Statistics: Count important feeds in the main stream [#9953](https://github.com/FreshRSS/FreshRSS/pull/9953)
	* Fix 32-bit failure in StatsDAO entry ids [#9992](https://github.com/FreshRSS/FreshRSS/pull/9992)
	* Fix CLI values starting with a dash being reported as unknown options [#9959](https://github.com/FreshRSS/FreshRSS/pull/9959)
	* Fix CLI create-user when the username contains a dot [#9965](https://github.com/FreshRSS/FreshRSS/pull/9965)
	* Fix CLI db-restore reporting failures for the wrong users [#9966](https://github.com/FreshRSS/FreshRSS/pull/9966)
	* Fix custom confirmation messages never shown [#10002](https://github.com/FreshRSS/FreshRSS/pull/10002)
	* Restore the user configuration from its backup also when it is empty [#9973](https://github.com/FreshRSS/FreshRSS/pull/9973)
	* Fix adaptive view and unread count of important feeds [#9972](https://github.com/FreshRSS/FreshRSS/pull/9972)
	* Skip hidden feeds when jumping to the next unread feed [#10052](https://github.com/FreshRSS/FreshRSS/pull/10052)
	* Fix cases of not invalidating Opcache [#10031](https://github.com/FreshRSS/FreshRSS/pull/10031)
	* Explicit HTTP content-type and encoding [#10022](https://github.com/FreshRSS/FreshRSS/pull/10022)
* UI
	* New theme: Atelier [#9252](https://github.com/FreshRSS/FreshRSS/pull/9252), [#10059](https://github.com/FreshRSS/FreshRSS/pull/10059)
	* New themes: Reed, and Reed Compact [#9514](https://github.com/FreshRSS/FreshRSS/pull/9514)
	* Add aria-labels to the icon buttons of the header [#10073](https://github.com/FreshRSS/FreshRSS/pull/10073)
	* Use localized names for article navigation buttons [#10084](https://github.com/FreshRSS/FreshRSS/pull/10084), and for the navigation menu icon controls [#10096](https://github.com/FreshRSS/FreshRSS/pull/10096)
	* Fix the layout of the Atelier theme where it broke [#10043](https://github.com/FreshRSS/FreshRSS/pull/10043)
	* Fix the space beside the feed name opening the feed in Atelier and Reed [#10055](https://github.com/FreshRSS/FreshRSS/pull/10055)
* I18n
	* Translatable theme descriptions [#10054](https://github.com/FreshRSS/FreshRSS/pull/10054)
	* Improve Arabic [#9983](https://github.com/FreshRSS/FreshRSS/pull/9983), [#10030](https://github.com/FreshRSS/FreshRSS/pull/10030)
	* Improve Chinese (zh-CN) [#10034](https://github.com/FreshRSS/FreshRSS/pull/10034), [#10060](https://github.com/FreshRSS/FreshRSS/pull/10060)
	* Improve French [#9990](https://github.com/FreshRSS/FreshRSS/pull/9990)
	* Improve Hindi [#10088](https://github.com/FreshRSS/FreshRSS/pull/10088)
	* Improve Korean [#9980](https://github.com/FreshRSS/FreshRSS/pull/9980)
* Misc.
	* Mirror the repository to [Framagit](https://framagit.org/FreshRSS/FreshRSS) [#9993](https://github.com/FreshRSS/FreshRSS/pull/9993)
	* Take advantage of `rtlcss` 4.6.0 `-x` function [#9995](https://github.com/FreshRSS/FreshRSS/pull/9995)


## 2026-12-24 FreshRSS 1.31.1

* Features
	* New feed kind to track plain-text file changes, diffing against previous content [#8107](https://github.com/FreshRSS/FreshRSS/pull/8107), [Extensions#609](https://github.com/FreshRSS/Extensions/pull/609)
	* Ease keyboard navigation within article contents [#9643](https://github.com/FreshRSS/FreshRSS/pull/9643)
	* New core extension to generate synthetic data [#9808](https://github.com/FreshRSS/FreshRSS/pull/9808)
	* Implement some CLI passwords from file (e.g. `--api-password-file`) [#9745](https://github.com/FreshRSS/FreshRSS/pull/9745)
	* Add buttons to mute or unmute all feeds of a category [#9596](https://github.com/FreshRSS/FreshRSS/pull/9596)
	* Add sharing to PieFed [#9746](https://github.com/FreshRSS/FreshRSS/pull/9746)
* Bug fixes
	* Proper PHP 8.4+ use of `Pdo\Sqlite::createFunction` for SQLite [#9773](https://github.com/FreshRSS/FreshRSS/pull/9773)
	* Fix custom `DATA_PATH` [#9734](https://github.com/FreshRSS/FreshRSS/pull/9734)
	* Preserve publication date changes during feed refresh [#9725](https://github.com/FreshRSS/FreshRSS/pull/9725), [#9929](https://github.com/FreshRSS/FreshRSS/pull/9929)
	* Apply the max number of articles to keep unread when using the refresh button [#9936](https://github.com/FreshRSS/FreshRSS/pull/9936)
	* Fix the refresh button of a category refreshing all feeds [#9937](https://github.com/FreshRSS/FreshRSS/pull/9937)
	* GReader API: Do not skip an article when paging past one that left the stream [#9727](https://github.com/FreshRSS/FreshRSS/pull/9727)
	* GReader API: Return no labels for an empty entry list [#9693](https://github.com/FreshRSS/FreshRSS/pull/9693)
	* GReader API: Decode the feed name and URL in `quickadd` [#9870](https://github.com/FreshRSS/FreshRSS/pull/9870)
	* GReader API: Delete every tag of a disable-tag request [#9881](https://github.com/FreshRSS/FreshRSS/pull/9881)
	* GReader API: Fix combinations of `it` and `xt` with starred [#9905](https://github.com/FreshRSS/FreshRSS/pull/9905)
	* GReader API: Decode the URL of enclosures [#9911](https://github.com/FreshRSS/FreshRSS/pull/9911)
	* Fever API: List unread and saved items of feeds shown in their category [#9825](https://github.com/FreshRSS/FreshRSS/pull/9825)
	* Fever API: Report the most recent refresh in `last_refreshed_on_time` [#9913](https://github.com/FreshRSS/FreshRSS/pull/9913)
	* Fever API: Fix mark all as read [#9926](https://github.com/FreshRSS/FreshRSS/pull/9926)
	* Fever API: leave out articles of hidden feeds [#9940](https://github.com/FreshRSS/FreshRSS/pull/9940)
	* Fix some missing reauthentications [#9704](https://github.com/FreshRSS/FreshRSS/pull/9704)
	* Fix time zone handling for abbreviated date interval ends [#9724](https://github.com/FreshRSS/FreshRSS/pull/9724)
	* Fix language fallback when the stored language is unavailable [#9767](https://github.com/FreshRSS/FreshRSS/pull/9767)
	* Fix legacy charsets declared only in HTML [#9683](https://github.com/FreshRSS/FreshRSS/pull/9683), [#9682](https://github.com/FreshRSS/FreshRSS/pull/9682), [#9649](https://github.com/FreshRSS/FreshRSS/pull/9649),
		[FreshRSS/simplepie#103](https://github.com/FreshRSS/simplepie/pull/103), [FreshRSS/simplepie#104](https://github.com/FreshRSS/simplepie/pull/104)
	* Keep the per-type `Accept` header beside custom feed headers [#9697](https://github.com/FreshRSS/FreshRSS/pull/9697)
	* Reset the endless-mode state after a failed load-more request [#9816](https://github.com/FreshRSS/FreshRSS/pull/9816)
	* Report a refused label rename as a failure [#9707](https://github.com/FreshRSS/FreshRSS/pull/9707)
	* Fix adding a category named like a label [#9828](https://github.com/FreshRSS/FreshRSS/pull/9828)
	* Fix the unread counter when marking a feed as unread [#9775](https://github.com/FreshRSS/FreshRSS/pull/9775)
	* Fix sidebar not closing on mobile during repartition statistics [#9700](https://github.com/FreshRSS/FreshRSS/pull/9700)
	* Fix searching by modification date marking all articles as read on SQLite [#9774](https://github.com/FreshRSS/FreshRSS/pull/9774)
	* Fix searches with a double quote changing when they are reused [#9778](https://github.com/FreshRSS/FreshRSS/pull/9778)
	* Fix quoted searches starting with `-` or `!` being saved as negations [#9915](https://github.com/FreshRSS/FreshRSS/pull/9915)
	* Fix `#` inside quoted searches being parsed as a tag [#9921](https://github.com/FreshRSS/FreshRSS/pull/9921)
	* Fix parsing of searches containing the string *or* mistaken as an operator [#9922](https://github.com/FreshRSS/FreshRSS/pull/9922)
	* Fix filter actions matching articles that are no longer part of the same search [#9776](https://github.com/FreshRSS/FreshRSS/pull/9776)
	* Search only on full tag names [#9777](https://github.com/FreshRSS/FreshRSS/pull/9777)
	* Fix filter actions referencing a removed or renamed user query [#9826](https://github.com/FreshRSS/FreshRSS/pull/9826), [#9927](https://github.com/FreshRSS/FreshRSS/pull/9927)
	* Fix drag & drop of user queries losing their description, image and label options [#9933](https://github.com/FreshRSS/FreshRSS/pull/9933)
	* Fix “Bookmark current query” losing the read, unread and favourite filters [#9943](https://github.com/FreshRSS/FreshRSS/pull/9943)
	* Fix search parsed inside quoted searches [#9834](https://github.com/FreshRSS/FreshRSS/pull/9834), [#9920](https://github.com/FreshRSS/FreshRSS/pull/9920)
	* Fix label searches in filter actions [#9866](https://github.com/FreshRSS/FreshRSS/pull/9866)
	* Fix searches for a duration before a year or a month [#9880](https://github.com/FreshRSS/FreshRSS/pull/9880)
	* Fix advanced search “in the past N months” searching N minutes [#9934](https://github.com/FreshRSS/FreshRSS/pull/9934)
	* Fix searches combining open-start date intervals with `OR` [#9925](https://github.com/FreshRSS/FreshRSS/pull/9925)
	* Fix search of tags containing a plus sign [#9908](https://github.com/FreshRSS/FreshRSS/pull/9908)
	* Fix nullable date search SQL [#9863](https://github.com/FreshRSS/FreshRSS/pull/9863)
	* Fix loading more articles when sorting by title [#9779](https://github.com/FreshRSS/FreshRSS/pull/9779)
	* Keep the errors filter after removing a feed [#9656](https://github.com/FreshRSS/FreshRSS/pull/9656)
	* Keep feeds when saving their metadata fails during a refresh [#9751](https://github.com/FreshRSS/FreshRSS/pull/9751)
	* Handle failures of the final feed refresh commit [#9794](https://github.com/FreshRSS/FreshRSS/pull/9794)
	* Fix the error 500 when previewing a feed with an invalid URL [#9785](https://github.com/FreshRSS/FreshRSS/pull/9785)
	* Fix the error when emptying a category without matching feeds [#9787](https://github.com/FreshRSS/FreshRSS/pull/9787)
	* PostgreSQL: Fix statistics [#9659](https://github.com/FreshRSS/FreshRSS/pull/9659)
	* Statistics: Include hidden feeds when following an unread date [#9875](https://github.com/FreshRSS/FreshRSS/pull/9875), [#9923](https://github.com/FreshRSS/FreshRSS/pull/9923)
	* Statistics: Fix hours and days when the database time zone is not UTC [#9912](https://github.com/FreshRSS/FreshRSS/pull/9912)
	* Keep enclosures when importing articles from JSON, encoding their URLs [#9686](https://github.com/FreshRSS/FreshRSS/pull/9686), [#9694](https://github.com/FreshRSS/FreshRSS/pull/9694)
	* Fix author names ending with an entity in API and JSON export [#9871](https://github.com/FreshRSS/FreshRSS/pull/9871)
	* Fix double-encoded feed names when importing JSON [#9873](https://github.com/FreshRSS/FreshRSS/pull/9873)
	* Fix JSON Feed items with only `content_text` [#9874](https://github.com/FreshRSS/FreshRSS/pull/9874)
	* Fix quoted JSON dot-notation literals with `&` [#9864](https://github.com/FreshRSS/FreshRSS/pull/9864)
	* Fix JSON scraping with `]]>` in item content [#9883](https://github.com/FreshRSS/FreshRSS/pull/9883)
	* Fix JSON import of articles sharing a GUID across feeds [#9904](https://github.com/FreshRSS/FreshRSS/pull/9904)
	* Fix fatal error when returning 304 for cached extension files [#9758](https://github.com/FreshRSS/FreshRSS/pull/9758)
	* Fix the tooltip of the switch of enabled extensions [#9856](https://github.com/FreshRSS/FreshRSS/pull/9856)
	* Prevent removing core extensions from the Web interface [#9857](https://github.com/FreshRSS/FreshRSS/pull/9857)
	* Delete the stale legacy session cookie when duplicated [#9685](https://github.com/FreshRSS/FreshRSS/pull/9685)
	* Fix `escapeToUnicodeAlternative()` extended mode dropping `' " ^` [#9679](https://github.com/FreshRSS/FreshRSS/pull/9679)
	* Make configuration saves crash-safe [#9651](https://github.com/FreshRSS/FreshRSS/pull/9651)
	* Fix cURL proxy options during requests (default port 1080) [#9604](https://github.com/FreshRSS/FreshRSS/pull/9604)
	* Allow retrying a failed toolbar feed refresh [#9713](https://github.com/FreshRSS/FreshRSS/pull/9713)
	* Fix `loading=lazy` breaking HTML [#9841](https://github.com/FreshRSS/FreshRSS/pull/9841)
	* Fix `show_favicons` for the current feed in the sidebar [#9903](https://github.com/FreshRSS/FreshRSS/pull/9903)
	* Fix OPML export of Accept cookies [#9884](https://github.com/FreshRSS/FreshRSS/pull/9884)
	* Fix dynamic OPML overwriting feeds of other categories [#9944](https://github.com/FreshRSS/FreshRSS/pull/9944)
	* Keep modification dates in database backups [#9932](https://github.com/FreshRSS/FreshRSS/pull/9932)
	* Fix error message and import more feeds from ZIP archives [#9935](https://github.com/FreshRSS/FreshRSS/pull/9935)
	* Keep the HTTP authentication of feeds in database backups [#9938](https://github.com/FreshRSS/FreshRSS/pull/9938)
	* Fix re-imported articles being purged as if last seen in 1970 [#9939](https://github.com/FreshRSS/FreshRSS/pull/9939)
	* Fix missing categories and labels with MariaDB / MySQL `ONLY_FULL_GROUP_BY` [#9941](https://github.com/FreshRSS/FreshRSS/pull/9941)
	* Do not give scraped articles without a date a new date at each refresh [#9942](https://github.com/FreshRSS/FreshRSS/pull/9942)
* Security
	* Harden SSRF guard: reject remaining reserved/special-use IP ranges [#9621](https://github.com/FreshRSS/FreshRSS/pull/9621),
		[GHSA-2983-h3r5-qv6j](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-2983-h3r5-qv6j), [GHSA-8f2g-vq96-ffxw](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-8f2g-vq96-ffxw)
	* Minz: Launch actions case-sensitively [#9620](https://github.com/FreshRSS/FreshRSS/pull/9620) [GHSA-gqgh-h7rm-f87f](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-gqgh-h7rm-f87f)
	* Avoid duplicated enclosure titles [#9615](https://github.com/FreshRSS/FreshRSS/pull/9615) [GHSA-pwpq-78jm-px4m](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-pwpq-78jm-px4m)
	* Fix credential leak in feed name, e.g. OPML [#9733](https://github.com/FreshRSS/FreshRSS/pull/9733), [GHSA-4hj8-wfgp-fh6j](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-4hj8-wfgp-fh6j)
	* Fix some OPML leaks [#9687](https://github.com/FreshRSS/FreshRSS/pull/9687),
		[GHSA-2hjr-xvq2-f8c6](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-2hjr-xvq2-f8c6), [GHSA-ggqg-w92v-xfm5](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-ggqg-w92v-xfm5)
	* Send the credentials of a feed only to its own origin when fetching articles: [#9752](https://github.com/FreshRSS/FreshRSS/pull/9752),
		[GHSA-58cx-cq4j-qvjv](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-58cx-cq4j-qvjv), [GHSA-r477-q488-vp56](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-r477-q488-vp56)
	* Fix HTML injection via GUID in JSON import [#9708](https://github.com/FreshRSS/FreshRSS/pull/9708), [GHSA-rqgm-763c-736h](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-rqgm-763c-736h)
	* Disallow `<select>` in articles [#9931](https://github.com/FreshRSS/FreshRSS/pull/9931), [GHSA-qwvh-8mjp-6vx6](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-qwvh-8mjp-6vx6)
	* Restrict the search options for visitors in shared user queries [#9749](https://github.com/FreshRSS/FreshRSS/pull/9749),
		[GHSA-h856-47gp-xv5c](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-h856-47gp-xv5c), [GHSA-7g87-qxf9-xf8g](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-7g87-qxf9-xf8g),
		[GHSA-m8w7-fjrm-2wjq](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-m8w7-fjrm-2wjq), [GHSA-6f74-fh63-h92g](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-6f74-fh63-h92g)
	* Apply the environment error display everywhere [#9783](https://github.com/FreshRSS/FreshRSS/pull/9783), [#9765](https://github.com/FreshRSS/FreshRSS/pull/9765),
		[GHSA-f4rh-9776-5p8r](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-f4rh-9776-5p8r)
	* Enforce the lengths of the URLs, web site, and description of a feed [#9755](https://github.com/FreshRSS/FreshRSS/pull/9755)
	* Require internal host allowlist for local update hosts [#9797](https://github.com/FreshRSS/FreshRSS/pull/9797)
	* Refuse WebSub notifications when WebSub is disabled [#9788](https://github.com/FreshRSS/FreshRSS/pull/9788)
	* Treat link-local and unspecified IPv4 addresses as non-public [#9770](https://github.com/FreshRSS/FreshRSS/pull/9770)
	* Halt further regex searching after a limit is hit once [#8922](https://github.com/FreshRSS/FreshRSS/pull/8922)
	* Autocomplete attributes for login forms [#9786](https://github.com/FreshRSS/FreshRSS/pull/9786)
	* Log login attempts with invalid user names [#9793](https://github.com/FreshRSS/FreshRSS/pull/9793), [#9815](https://github.com/FreshRSS/FreshRSS/pull/9815)
	* Reply with the error status code instead of a 302 to the error page [#9742](https://github.com/FreshRSS/FreshRSS/pull/9742)
	* Fix edge cases of the destination checks in `httpGet()` [#9817](https://github.com/FreshRSS/FreshRSS/pull/9817), [FreshRSS/simplepie#111](https://github.com/FreshRSS/simplepie/pull/111)
	* Safer website fallback [#9853](https://github.com/FreshRSS/FreshRSS/pull/9853)
	* Fix HTML escaping of enclosures in RSS output [#9869](https://github.com/FreshRSS/FreshRSS/pull/9869)
	* Refuse form-auth sessions when the password hash is empty [#9901](https://github.com/FreshRSS/FreshRSS/pull/9901)
	* SimplePie: Fix sanitization bypass of disallowed URI schemes, and resolve relative `<base href>` [#9878](https://github.com/FreshRSS/FreshRSS/pull/9878), [FreshRSS/simplepie#116](https://github.com/FreshRSS/simplepie/pull/116)
	* SimplePie: Fix regex in clean hash (security + bug for PHP < 8.4) [#9616](https://github.com/FreshRSS/FreshRSS/pull/9616), [FreshRSS/simplepie#99](https://github.com/FreshRSS/simplepie/pull/99),
		[GHSA-8pj8-6xgr-8r8f](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-8pj8-6xgr-8r8f)
	* SimplePie: Cancel feed requests when cURL refuses an option [#9747](https://github.com/FreshRSS/FreshRSS/pull/9747), [FreshRSS/simplepie#105](https://github.com/FreshRSS/simplepie/pull/105),
		[FreshRSS/simplepie#106](https://github.com/FreshRSS/simplepie/pull/106), [GHSA-mp24-7f7p-f7rr](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-mp24-7f7p-f7rr)
	* SimplePie: More security fixes [#9639](https://github.com/FreshRSS/FreshRSS/pull/9639), [GHSA-7m4j-xpgq-7m3h](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-7m4j-xpgq-7m3h),
		* Fix sanitizer bypass via `<xmp>`, `<textarea>`, `<iframe>` [simplepie#1026](https://github.com/simplepie/simplepie/pull/1026), [FreshRSS/simplepie#101](https://github.com/FreshRSS/simplepie/pull/101),
			[GHSA-4xgp-wh7q-984f](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-4xgp-wh7q-984f)
		* Fix credential leaks in URLs [simplepie#1025](https://github.com/simplepie/simplepie/pull/1025), [FreshRSS/simplepie#100](https://github.com/FreshRSS/simplepie/pull/100), [GHSA-g7fv-8j56-6v5f](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-g7fv-8j56-6v5f)
		* Fix credentials leak to other origins via auto-discovery and redirects [simplepie#1027](https://github.com/simplepie/simplepie/pull/1027), [FreshRSS/simplepie#102](https://github.com/FreshRSS/simplepie/pull/102), [GHSA-fc32-79hf-pcmw](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-fc32-79hf-pcmw)
* SimplePie
	* Fix `img srcset` [#8843](https://github.com/FreshRSS/FreshRSS/pull/8843), [FreshRSS/simplepie#87](https://github.com/FreshRSS/simplepie/pull/87)
		* Polyfill (PHP < 8.4) parse `<image>` as `<img>` like the native parser [FreshRSS/simplepie#109](https://github.com/FreshRSS/simplepie/pull/109)
	* Improve `Dom` polyfill (PHP < 8.4) with document charset detection [#9721](https://github.com/FreshRSS/FreshRSS/pull/9721),
		[FreshRSS/simplepie#103](https://github.com/FreshRSS/simplepie/pull/103), [FreshRSS/simplepie#104](https://github.com/FreshRSS/simplepie/pull/104)
	* Fix `fix_protocol()` for URLs without a scheme and `feed:` prefixes [#9879](https://github.com/FreshRSS/FreshRSS/pull/9879),
		[FreshRSS/simplepie#113](https://github.com/FreshRSS/simplepie/pull/113), [simplepie#1008](https://github.com/simplepie/simplepie/pull/1008)
	* Fall back to `dc:created` and `dc:modified` for item dates [#9879](https://github.com/FreshRSS/FreshRSS/pull/9879),
		[FreshRSS/simplepie#115](https://github.com/FreshRSS/simplepie/pull/115), [simplepie#1014](https://github.com/simplepie/simplepie/pull/1014)
	* Only look up enclosures in `get_permalink()` when there is no link [#9879](https://github.com/FreshRSS/FreshRSS/pull/9879),
		[FreshRSS/simplepie#114](https://github.com/FreshRSS/simplepie/pull/114), [simplepie#1016](https://github.com/simplepie/simplepie/pull/1016)
	* Drop the `<mglyph>`, `<malignmark>`, and `<annotation-xml>` elements with their content [#9907](https://github.com/FreshRSS/FreshRSS/pull/9907),
		[FreshRSS/simplepie#118](https://github.com/FreshRSS/simplepie/pull/118)
	* Bump upstream [FreshRSS/simplepie#119](https://github.com/FreshRSS/simplepie/pull/119)
* Performance
	* Reduce memory consumption during JSON import [#9754](https://github.com/FreshRSS/FreshRSS/pull/9754)
	* Reduce memory consumption during API `stream/items/ids` [#9669](https://github.com/FreshRSS/FreshRSS/pull/9669)
	* Reduce memory consumption during feed refresh [#9846](https://github.com/FreshRSS/FreshRSS/pull/9846)
	* Fever API: Load categories once when filtering by group IDs [#9851](https://github.com/FreshRSS/FreshRSS/pull/9851)
* Deployment
	* Docker default image (Debian Trixie) updated with PHP 8.4.29, Apache 2.4.72 [#9688](https://github.com/FreshRSS/FreshRSS/pull/9688)
	* Docker alternative image updated to Alpine 3.25 with PHP 8.5.14, Apache 2.4.72 [#9688](https://github.com/FreshRSS/FreshRSS/pull/9688), [#9738](https://github.com/FreshRSS/FreshRSS/pull/9738)
	* Docker: Refuse to start with an invalid `OIDC_ENABLED` value [#9748](https://github.com/FreshRSS/FreshRSS/pull/9748)
	* Docker: Support secrets via `_FILE` suffixed environment variables [#9030](https://github.com/FreshRSS/FreshRSS/pull/9030)
	* New environment variable `DISABLE_UPDATE` to disable the update process [#9737](https://github.com/FreshRSS/FreshRSS/pull/9737)
	* New environment variable `THIRDPARTY_EXTENSIONS_PATH` to ease packaging [#9741](https://github.com/FreshRSS/FreshRSS/pull/9741)
	* Check for updates through `httpGet()`, with the cURL options of the system: [#9792](https://github.com/FreshRSS/FreshRSS/pull/9792)
	* Docker: Reuse the packages of the last edge images for faster builds [#9855](https://github.com/FreshRSS/FreshRSS/pull/9855)
	* Docker: Ensure PHP `gc_probability` when there is no cron [#9895](https://github.com/FreshRSS/FreshRSS/pull/9895)
* API
	* GReader API: Accept `user/<username>/label/` when removing a label [#9928](https://github.com/FreshRSS/FreshRSS/pull/9928)
* CLI
	* Add `--i18n-path` to manipulate the translations of an extension [#9718](https://github.com/FreshRSS/FreshRSS/pull/9718)
	* Help Alpine Linux package of PHP [#9735](https://github.com/FreshRSS/FreshRSS/pull/9735)
	* Use the time zone of the user in CLI commands [#9831](https://github.com/FreshRSS/FreshRSS/pull/9831)
* Extensions
	* New hook: `Minz_HookType::BeforeLoginFields` for the login and registration forms [#9790](https://github.com/FreshRSS/FreshRSS/pull/9790)
	* AutofillField: Let extensions fill in the other fields of the registration form [#9791](https://github.com/FreshRSS/FreshRSS/pull/9791)
* I18n
	* Add Hindi [#9645](https://github.com/FreshRSS/FreshRSS/pull/9645)
	* Add Romanian [#9714](https://github.com/FreshRSS/FreshRSS/pull/9714)
	* Add Swedish [#9860](https://github.com/FreshRSS/FreshRSS/pull/9860)
	* Improve Arabic [#9865](https://github.com/FreshRSS/FreshRSS/pull/9865)
	* Improve Brazilian Portuguese [#9655](https://github.com/FreshRSS/FreshRSS/pull/9655), [#9657](https://github.com/FreshRSS/FreshRSS/pull/9657), [#9670](https://github.com/FreshRSS/FreshRSS/pull/9670)
	* Improve Dutch [#9821](https://github.com/FreshRSS/FreshRSS/pull/9821)
	* Improve German [#9709](https://github.com/FreshRSS/FreshRSS/pull/9709)
	* Improve Italian [#9820](https://github.com/FreshRSS/FreshRSS/pull/9820)
	* Improve Japanese [#9698](https://github.com/FreshRSS/FreshRSS/pull/9698)
	* Improve Korean [#9640](https://github.com/FreshRSS/FreshRSS/pull/9640)
	* Improve Polish [#9801](https://github.com/FreshRSS/FreshRSS/pull/9801)
	* Improve Portuguese [#9807](https://github.com/FreshRSS/FreshRSS/pull/9807), [#9950](https://github.com/FreshRSS/FreshRSS/pull/9950)
	* Improve Simplified Chinese [#9633](https://github.com/FreshRSS/FreshRSS/pull/9633)
	* Improve Spanish [#9795](https://github.com/FreshRSS/FreshRSS/pull/9795)
	* Improve Traditional Chinese [#9634](https://github.com/FreshRSS/FreshRSS/pull/9634), [#9723](https://github.com/FreshRSS/FreshRSS/pull/9723), [#9919](https://github.com/FreshRSS/FreshRSS/pull/9919)
	* Improve Turkish [#9876](https://github.com/FreshRSS/FreshRSS/pull/9876)
	* Fix broken placeholders in some languages (el, he, ja, nl, uk, zh-CN) [#9811](https://github.com/FreshRSS/FreshRSS/pull/9811)
	* Statistics: translate the average label of the entries per day chart [#9916](https://github.com/FreshRSS/FreshRSS/pull/9916)
* CI/CD
	* Label pull requests with their size [#9760](https://github.com/FreshRSS/FreshRSS/pull/9760), [#9763](https://github.com/FreshRSS/FreshRSS/pull/9763), [#9877](https://github.com/FreshRSS/FreshRSS/pull/9877)
	* Improve Lychee CI [#9798](https://github.com/FreshRSS/FreshRSS/pull/9798), [#9744](https://github.com/FreshRSS/FreshRSS/pull/9744),
		[#9836](https://github.com/FreshRSS/FreshRSS/pull/9836), [#9842](https://github.com/FreshRSS/FreshRSS/pull/9842)
	* Test Jekyll documentation build in pull requests [#9653](https://github.com/FreshRSS/FreshRSS/pull/9653)
	* Avoid some warnings in CI/CD [#9661](https://github.com/FreshRSS/FreshRSS/pull/9661)
	* Fix RTLCSS flakiness [#9771](https://github.com/FreshRSS/FreshRSS/pull/9771)
	* Fix Docker volumes for `test-all-php-versions` [#9810](https://github.com/FreshRSS/FreshRSS/pull/9810)
* Misc.
	* Improve PHP code [#9784](https://github.com/FreshRSS/FreshRSS/pull/9784), [#9681](https://github.com/FreshRSS/FreshRSS/pull/9681), [#9840](https://github.com/FreshRSS/FreshRSS/pull/9840),
		[#9843](https://github.com/FreshRSS/FreshRSS/pull/9843), [#9844](https://github.com/FreshRSS/FreshRSS/pull/9844), [#9845](https://github.com/FreshRSS/FreshRSS/pull/9845),
		[#9858](https://github.com/FreshRSS/FreshRSS/pull/9858), [#9897](https://github.com/FreshRSS/FreshRSS/pull/9897), [#9898](https://github.com/FreshRSS/FreshRSS/pull/9898),
		[#9914](https://github.com/FreshRSS/FreshRSS/pull/9914)
	* Explain which HTTP headers are sent to another origin on redirect [#9906](https://github.com/FreshRSS/FreshRSS/pull/9906)
	* Remove the unused Minz migration system [#9789](https://github.com/FreshRSS/FreshRSS/pull/9789)
	* Improve PHPDoc [#9894](https://github.com/FreshRSS/FreshRSS/pull/9894), [#9896](https://github.com/FreshRSS/FreshRSS/pull/9896)
	* Use `createMock()` in tests [#9891](https://github.com/FreshRSS/FreshRSS/pull/9891)
	* Bump PHPMailer to 7.4.1 [#9720](https://github.com/FreshRSS/FreshRSS/pull/9720)
	* Add Makefile commands for building documentation [#9652](https://github.com/FreshRSS/FreshRSS/pull/9652)
	* Dev Container: bump to Alpine 3.25 [#9739](https://github.com/FreshRSS/FreshRSS/pull/9739)
	* Update dev dependencies [#9671](https://github.com/FreshRSS/FreshRSS/pull/9671), [#9672](https://github.com/FreshRSS/FreshRSS/pull/9672), [#9673](https://github.com/FreshRSS/FreshRSS/pull/9673),
		[#9675](https://github.com/FreshRSS/FreshRSS/pull/9675), [#9676](https://github.com/FreshRSS/FreshRSS/pull/9676), [#9703](https://github.com/FreshRSS/FreshRSS/pull/9703), [#9949](https://github.com/FreshRSS/FreshRSS/pull/9949)


## 2026-11-23 FreshRSS 1.31.0

* Compatibility
	* 💥 Require PHP 8.2+ (drop PHP 8.1) [#9470](https://github.com/FreshRSS/FreshRSS/pull/9470), [GHSA-66ff-8p23-wx95](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-66ff-8p23-wx95)
		* And recommend PHP 8.4+ for native HTML5 parsing (compliance, security, performance)
* Features
	* Use PHP 8.4+ `\Dom` classes and functions when available (polyfill for PHP < 8.4) [#9567](https://github.com/FreshRSS/FreshRSS/pull/9567)
		* Polyfill `GT\CssXPath`: Add support for case insensitivity [phpgt/CssXPath#256](https://github.com/phpgt/CssXPath/pull/256)
	* Use native HTML5 `<img loading="lazy"` instead of custom JavaScript [#5816](https://github.com/FreshRSS/FreshRSS/pull/5816), [#9601](https://github.com/FreshRSS/FreshRSS/pull/9601), [GHSA-fc53-pf4q-9phm](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-fc53-pf4q-9phm)
	* User queries can define their own sorting criterion (field and direction) [#8954](https://github.com/FreshRSS/FreshRSS/pull/8954)
	* Better catch and log user regex errors [#9559](https://github.com/FreshRSS/FreshRSS/pull/9559)
	* Sharing by RSS emit `<enclosure>` for BitTorrent attachments [#9553](https://github.com/FreshRSS/FreshRSS/pull/9553)
	* Add filter preview button to label configuration [#9538](https://github.com/FreshRSS/FreshRSS/pull/9538)
* Bug fixes
	* Fix HTTP Retry-After cache when proxy is used [#9508](https://github.com/FreshRSS/FreshRSS/pull/9508)
	* Fix 32-bit systems provide a string for SQL BIGINT [#9486](https://github.com/FreshRSS/FreshRSS/pull/9486)
	* Fix tests for 32-bit systems [#9578](https://github.com/FreshRSS/FreshRSS/pull/9578)
	* Fix API lookup of the localised default category [#9543](https://github.com/FreshRSS/FreshRSS/pull/9543)
	* Keep JSON feed attachments as enclosures [#9510](https://github.com/FreshRSS/FreshRSS/pull/9510)
	* Fix: do not double-encode titles and authors when importing JSON [#9556](https://github.com/FreshRSS/FreshRSS/pull/9556)
	* Fix OPML import of numeric-string category names [#9552](https://github.com/FreshRSS/FreshRSS/pull/9552)
	* Fix saved search references with overlapping IDs or names [#9484](https://github.com/FreshRSS/FreshRSS/pull/9484), [#9524](https://github.com/FreshRSS/FreshRSS/pull/9524)
	* Fix shared queries: keep user search in HTML pagination [#9545](https://github.com/FreshRSS/FreshRSS/pull/9545)
	* Fix non-ASCII characters in scripts of fetched HTML pages [#9384](https://github.com/FreshRSS/FreshRSS/pull/9384)
	* PostgreSQL: detect FreshRSS tables by visibility rather than owner [#9535](https://github.com/FreshRSS/FreshRSS/pull/9535)
	* Fix UI: Load theme icons in views rendered without layout [#9564](https://github.com/FreshRSS/FreshRSS/pull/9564)
	* GReader API: compare `Authorization:GoogleLogin` and other headers case insensitive [#9534](https://github.com/FreshRSS/FreshRSS/pull/9534)
	* Return false when the configuration file cannot be replaced [#9580](https://github.com/FreshRSS/FreshRSS/pull/9580)
	* Fix technical details in documentation system [#9520](https://github.com/FreshRSS/FreshRSS/pull/9520), [#9521](https://github.com/FreshRSS/FreshRSS/pull/9521)
* Security
	* 💥 Replace bcrypt challenge auth with direct password comparison [#9358](https://github.com/FreshRSS/FreshRSS/pull/9358), [#9550](https://github.com/FreshRSS/FreshRSS/pull/9550), [#9566](https://github.com/FreshRSS/FreshRSS/pull/9566), [GHSA-8pvw-w7w8-vjj7](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-8pvw-w7w8-vjj7), [GHSA-5vxm-62pg-frff](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-5vxm-62pg-frff)
	* Search: quote parentheses and `OR` when serialising terms [#9541](https://github.com/FreshRSS/FreshRSS/pull/9541)
	* Use HTTP header `Cross-Origin-Opener-Policy: same-origin` [#9588](https://github.com/FreshRSS/FreshRSS/pull/9588), [GHSA-75f7-8cvm-v87v](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-75f7-8cvm-v87v), [GHSA-gpvq-chwv-g674](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-gpvq-chwv-g674)
	* WebSub security: Implement support for `hub.secret` [#9430](https://github.com/FreshRSS/FreshRSS/pull/9430), [GHSA-498g-vgpq-mr66](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-498g-vgpq-mr66)
	* Reduce risk of data cache leak [#9591](https://github.com/FreshRSS/FreshRSS/pull/9591), [GHSA-4r8m-g5px-6pg7](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-4r8m-g5px-6pg7), [GHSA-fhcq-gjx8-fg9g](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-fhcq-gjx8-fg9g)
	* Fix leak of feed credentials to anonymous readers [#9591](https://github.com/FreshRSS/FreshRSS/pull/9591), [GHSA-fr4r-3w2g-rqf5](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-fr4r-3w2g-rqf5)
	* Sanitize Punycode [#9591](https://github.com/FreshRSS/FreshRSS/pull/9591), [GHSA-qv45-78vh-92w4](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-qv45-78vh-92w4)
	* Validate domain in SSRF check [#9611](https://github.com/FreshRSS/FreshRSS/pull/9611), [GHSA-3ch8-46c3-xr9h](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-3ch8-46c3-xr9h)
	* Fix search references [#9591](https://github.com/FreshRSS/FreshRSS/pull/9591), [GHSA-qwpx-vccf-m8xf](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-qwpx-vccf-m8xf)
	* Prevent use of irrelevant parameter in shared user queries [#9589](https://github.com/FreshRSS/FreshRSS/pull/9589), [GHSA-9v4j-jqr6-4cvv](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-9v4j-jqr6-4cvv)
	* Fix user enumeration by probing inconsistent error responses on failed logins [#9568](https://github.com/FreshRSS/FreshRSS/pull/9568)
	* Safer login [#9592](https://github.com/FreshRSS/FreshRSS/pull/9592), [#9598](https://github.com/FreshRSS/FreshRSS/pull/9598), [GHSA-rqqp-9h9w-h9m5](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-rqqp-9h9w-h9m5)
	* More secure remove access [#9610](https://github.com/FreshRSS/FreshRSS/pull/9610), [GHSA-r27w-hr3c-hjr3](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-r27w-hr3c-hjr3)
	* Better sanitize bookmark [#9594](https://github.com/FreshRSS/FreshRSS/pull/9594), [GHSA-jc2v-8853-5jqf](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-jc2v-8853-5jqf)
	* Fix escape labels during JSON import and render tag dropdown as text [#9504](https://github.com/FreshRSS/FreshRSS/pull/9504), [GHSA-4vcq-4q92-v45q](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-4vcq-4q92-v45q)
	* More security for extension files: `X-Content-Type-Options: nosniff` [#9593](https://github.com/FreshRSS/FreshRSS/pull/9593), [GHSA-w38f-92pp-95hg](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-w38f-92pp-95hg)
	* Fix HTML injection in view mode error notification [#9605](https://github.com/FreshRSS/FreshRSS/pull/9605), [GHSA-wpf6-5v7v-6cvj](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-wpf6-5v7v-6cvj)
	* Fix HTML injection in extension names [#9608](https://github.com/FreshRSS/FreshRSS/pull/9608), [GHSA-crc7-3qcq-m9h3](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-crc7-3qcq-m9h3)
	* Fix full-content logic [#9602](https://github.com/FreshRSS/FreshRSS/pull/9602), [GHSA-5hcv-wqwr-j8r8](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-5hcv-wqwr-j8r8)
	* Sanitize DB install params [#9595](https://github.com/FreshRSS/FreshRSS/pull/9595), [GHSA-xm97-f66c-q5fx](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-xm97-f66c-q5fx)
	* Document threat model for security scanners [#9509](https://github.com/FreshRSS/FreshRSS/pull/9509)
		* Enrolled in Anthropic OSS Scanner service that scans critical open-source repositories for security vulnerabilities [anthropics/oss-scanner#1434](https://github.com/anthropics/oss-scanner/pull/1434)
	* Use a keyed hash for favicon cache keys [#9518](https://github.com/FreshRSS/FreshRSS/pull/9518), [GHSA-jqm2-jqjv-m87h](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-jqm2-jqjv-m87h)
* Performance
	* SQL speed improvement for batch mark as read under SQLite and PostgreSQL [#9575](https://github.com/FreshRSS/FreshRSS/pull/9575)
* SimplePie
	* Use PHP 8.4+ `\Dom` classes and functions when available (polyfill for PHP < 8.4) [FreshRSS/simplepie#98](https://github.com/FreshRSS/simplepie/pull/98)
		* Upgrade to PHPStan 2 [FreshRSS/simplepie#97](https://github.com/FreshRSS/simplepie/pull/97), [simplepie#939](https://github.com/simplepie/simplepie/pull/939)
		* Add unit test for HTML5 sanitizing compliance [simplepie#1022](https://github.com/simplepie/simplepie/pull/1022)
		* Remove obsolete `xml_is_sane` and `XMLReader` fallback [simplepie#1023](https://github.com/simplepie/simplepie/pull/1023)
	* Bump [#9562](https://github.com/FreshRSS/FreshRSS/pull/9562), [FreshRSS/simplepie#96](https://github.com/FreshRSS/simplepie/pull/96)
		* Remove support for local files
		* Ignore whitespace before the XML declaration
		* Treat https Atom 1.0 namespace as Atom
* Deployment
	* Docker: dev image `freshrss/freshrss:oldest` updated to Alpine 3.18 with PHP 8.2.16 and Apache 2.4.62 [#9470](https://github.com/FreshRSS/FreshRSS/pull/9470)
	* Docker: dev image `freshrss/freshrss:newest` updated with PHP 8.6.0 and Apache 2.4.71
	* Docker: dev image `freshrss/freshrss:newest` updated to use HTTPs for downloading packages [#9584](https://github.com/FreshRSS/FreshRSS/pull/9584)
* UI
	* Add option to open articles on their original website by default [#9554](https://github.com/FreshRSS/FreshRSS/pull/9554)
	* <kbd>Esc</kbd> leaves the search box [#9462](https://github.com/FreshRSS/FreshRSS/pull/9462)
* Extensions
	* Add `feeds_after_actualize` hook [#9438](https://github.com/FreshRSS/FreshRSS/pull/9438)
* I18n
	* Add current English text to `DIRTY` translation comments [#9525](https://github.com/FreshRSS/FreshRSS/pull/9525)
	* Add Arabic [#9502](https://github.com/FreshRSS/FreshRSS/pull/9502)
	* Improve Portuguese [#9573](https://github.com/FreshRSS/FreshRSS/pull/9573), [#9583](https://github.com/FreshRSS/FreshRSS/pull/9583)
	* Improve traditional Chinese [#9540](https://github.com/FreshRSS/FreshRSS/pull/9540), [#9590](https://github.com/FreshRSS/FreshRSS/pull/9590)
* CI/CD
	* Add a link checker workflow using lychee [#9209](https://github.com/FreshRSS/FreshRSS/pull/9209), [#9495](https://github.com/FreshRSS/FreshRSS/pull/9495),
		[#9507](https://github.com/FreshRSS/FreshRSS/pull/9507), [#9511](https://github.com/FreshRSS/FreshRSS/pull/9511), [#9614](https://github.com/FreshRSS/FreshRSS/pull/9614)
	* Update to PHPUnit 11.x (PHP 8.2+) [#9470](https://github.com/FreshRSS/FreshRSS/pull/9470)
	* Group auto dependency updates into one PR per ecosystem [#9496](https://github.com/FreshRSS/FreshRSS/pull/9496)
* Misc.
	* New `make test-all-php-versions` to run tests with all supported PHP versions in Docker [#9576](https://github.com/FreshRSS/FreshRSS/pull/9576), [#9606](https://github.com/FreshRSS/FreshRSS/pull/9606)
	* Fix `make start` stopping on terminal resize [#9603](https://github.com/FreshRSS/FreshRSS/pull/9603)
	* Update dev dependencies [#9494](https://github.com/FreshRSS/FreshRSS/pull/9494), [#9497](https://github.com/FreshRSS/FreshRSS/pull/9497), [#9498](https://github.com/FreshRSS/FreshRSS/pull/9498),
		[#9499](https://github.com/FreshRSS/FreshRSS/pull/9499),[#9500](https://github.com/FreshRSS/FreshRSS/pull/9500),[#9501](https://github.com/FreshRSS/FreshRSS/pull/9501),
		[#9522](https://github.com/FreshRSS/FreshRSS/pull/9522), [#9523](https://github.com/FreshRSS/FreshRSS/pull/9523), [#9561](https://github.com/FreshRSS/FreshRSS/pull/9561)


## 2026-10-21 FreshRSS 1.30.4

* Security
	* Docker alternative image (Alpine 3.24) updated with PHP 8.5.12 and Apache 2.4.69 [#9475](https://github.com/FreshRSS/FreshRSS/issues/9475)
	* Docker: disable PHP `session.upload_progress.enabled` for additional security [#9476](https://github.com/FreshRSS/FreshRSS/pull/9476)
* I18n
	* Improve Dutch [#9479](https://github.com/FreshRSS/FreshRSS/pull/9479)


## 2026-10-21 FreshRSS 1.30.3

* Deployment
	* Docker default image (Debian 13 Trixie) updated with PHP [8.4.27-1~deb13u1](https://tracker.debian.org/news/1813677/accepted-php84-8427-1deb13u1-source-into-stable-security/) and Apache 2.4.69 [#9475](https://github.com/FreshRSS/FreshRSS/issues/9475)
* Extensions
	* New hook: `Minz_HookType::AutofillField` for auth views [#9362](https://github.com/FreshRSS/FreshRSS/pull/9362)
* I18n
	* Improve Brazilian Portuguese [#9473](https://github.com/FreshRSS/FreshRSS/pull/9473)
* Misc.
	* Translate non-English code comments and identifiers [#9383](https://github.com/FreshRSS/FreshRSS/pull/9383)


## 2026-10-19 FreshRSS 1.30.2

* Security
	* SimplePie sanitizer: block `data:` URI scheme while keeping `data:image` for images [#9417](https://github.com/FreshRSS/FreshRSS/pull/9417), [GHSA-5pmx-x7q6-hv7m](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-5pmx-x7q6-hv7m)
	* Mitigate some 404 situations [#9435](https://github.com/FreshRSS/FreshRSS/pull/9435)
	* Do not log the Fever API key on authentication failure [#9468](https://github.com/FreshRSS/FreshRSS/pull/9468)
	* Fix local DNS leak when fetching feeds through a proxy [#9451](https://github.com/FreshRSS/FreshRSS/pull/9451)
* Bug fixes
	* WebSub fix POST, fix warning, better message [#9420](https://github.com/FreshRSS/FreshRSS/pull/9420)
	* Fix PHP 8.5+ deprecation of `sqliteCreateFunction` for SQLite [#9421](https://github.com/FreshRSS/FreshRSS/pull/9421)
	* Preserve explicit sort overrides when searching [#9467](https://github.com/FreshRSS/FreshRSS/pull/9467)
	* Fix wrong order of args in extension compatibility check [#9445](https://github.com/FreshRSS/FreshRSS/pull/9445)
* Performance
	* Reduce memory consumption of export [#9350](https://github.com/FreshRSS/FreshRSS/pull/9350)
* Features
	* Better doc and log proxy cases [#9436](https://github.com/FreshRSS/FreshRSS/pull/9436)
* Extensions
	* Update registerHook docs with newer PHP 8.1+ syntax for callables [#9443](https://github.com/FreshRSS/FreshRSS/pull/9443), [Extensions#548](https://github.com/FreshRSS/Extensions/pull/548)
* UI
	* Disallow user page navigation while refreshing feeds [#9446](https://github.com/FreshRSS/FreshRSS/pull/9446)
	* Various UI and style improvements [#9426](https://github.com/FreshRSS/FreshRSS/pull/9426), [#9441](https://github.com/FreshRSS/FreshRSS/pull/9441)
* I18n
	* Improve German [#9439](https://github.com/FreshRSS/FreshRSS/pull/9439)
	* Improve Polish [#9458](https://github.com/FreshRSS/FreshRSS/pull/9458)
	* Improve Turkish [#9440](https://github.com/FreshRSS/FreshRSS/pull/9440)
* Misc.
	* Update to `GT\CssXPath` 1.6.0 [#9411](https://github.com/FreshRSS/FreshRSS/pull/9411)
	* CI/CD: Fix login to Docker Hub [#9433](https://github.com/FreshRSS/FreshRSS/pull/9433)
	* Fix SVGO zero percent filtering in CI [#9422](https://github.com/FreshRSS/FreshRSS/pull/9422)
	* Update dev dependencies [#9425](https://github.com/FreshRSS/FreshRSS/pull/9425)


## 2026-10-05 FreshRSS 1.30.1

* Deployment
	* Reword recommendations and explanations for *edge* (rolling release) vs. *latest* (versioned release) channels [#9270](https://github.com/FreshRSS/FreshRSS/pull/9270)
* Security
	* Config + increase default values for search max length and depth [#9280](https://github.com/FreshRSS/FreshRSS/pull/9280)
	* Accept a trusted proxy address given without a subnet [#9301](https://github.com/FreshRSS/FreshRSS/pull/9301)
	* Warn during session regenerate fail [#9311](https://github.com/FreshRSS/FreshRSS/pull/9311), [#9376](https://github.com/FreshRSS/FreshRSS/pull/9376)
	* CI/CD add zizmor workflow for action security checks [#9228](https://github.com/FreshRSS/FreshRSS/pull/9228), [#9331](https://github.com/FreshRSS/FreshRSS/pull/9331)
	* Use PHP 8.2+ `#[\SensitiveParameter]` [#9322](https://github.com/FreshRSS/FreshRSS/pull/9322)
	* Reject token access (RSS/OPML export, feed refresh) for disabled accounts [#9336](https://github.com/FreshRSS/FreshRSS/pull/9336)
	* Require POST+CSRF for self-update mutations [#9335](https://github.com/FreshRSS/FreshRSS/pull/9335)
	* Make the login challenge nonce one-time [#9334](https://github.com/FreshRSS/FreshRSS/pull/9334)
	* Bound ZIP import against decompression bombs [#9332](https://github.com/FreshRSS/FreshRSS/pull/9332)
	* Rotate session ID on all authenticated transitions [#9333](https://github.com/FreshRSS/FreshRSS/pull/9333)
	* Minz: Remove vulnerable and unused code path for displaying errors [#9395](https://github.com/FreshRSS/FreshRSS/pull/9395)
	* Fix NAT64 feed fetching on IPv6-only hosts [#9372](https://github.com/FreshRSS/FreshRSS/pull/9372)
* Bug fixes
	* Fix domain-wide `Retry-After` [#9390](https://github.com/FreshRSS/FreshRSS/pull/9390)
	* Fix muting of feeds gone with HTTP 410 [#9391](https://github.com/FreshRSS/FreshRSS/pull/9391)
	* Fix infinite redirect loop due to `SCRIPT_NAME` in `PATH_INFO` [#9282](https://github.com/FreshRSS/FreshRSS/pull/9282), [#9287](https://github.com/FreshRSS/FreshRSS/pull/9287)
	* Restore the automatic reading view after marking articles as read, while preserving explicit filters [#9288](https://github.com/FreshRSS/FreshRSS/issues/9288)
	* Fix adaptive reading state after marking articles read [#9290](https://github.com/FreshRSS/FreshRSS/pull/9290)
	* Fix regression sharing links [#9303](https://github.com/FreshRSS/FreshRSS/pull/9303)
	* Don’t disable anonymous refresh when anonymous feed access is disabled [#9354](https://github.com/FreshRSS/FreshRSS/pull/9354)
	* Fix regression with HTTPS proxies due to wrong TLS SNI resolution [#9341](https://github.com/FreshRSS/FreshRSS/pull/9341)
	* Better enforce limits for feeds and categories [#9357](https://github.com/FreshRSS/FreshRSS/pull/9357)
	* Fix JavaScript error when opening a label menu in sidebar [#9377](https://github.com/FreshRSS/FreshRSS/pull/9377)
	* Fix custom favicon with GReader API [#9409](https://github.com/FreshRSS/FreshRSS/pull/9409)
* CLI
	* Add optional feed argument to `actualize-user.php` [#9319](https://github.com/FreshRSS/FreshRSS/pull/9319)
* UI
	* Various UI and style improvements [#9298](https://github.com/FreshRSS/FreshRSS/pull/9298), [#9369](https://github.com/FreshRSS/FreshRSS/pull/9369),
		[#9388](https://github.com/FreshRSS/FreshRSS/pull/9388)
* Extensions
	* Call `check_url_before_add` hook when previewing a feed [#9343](https://github.com/FreshRSS/FreshRSS/pull/9343)
* I18n
	* Add Belarusian [#9351](https://github.com/FreshRSS/FreshRSS/pull/9351)
	* Improve German [#9370](https://github.com/FreshRSS/FreshRSS/pull/9370), [#9385](https://github.com/FreshRSS/FreshRSS/pull/9385)
	* Improve Italian [#9370](https://github.com/FreshRSS/FreshRSS/pull/9370)
	* Improve Japanese [#9398](https://github.com/FreshRSS/FreshRSS/pull/9398)
	* Improve Turkish [#9349](https://github.com/FreshRSS/FreshRSS/pull/9349)
* Misc.
	* Check SVG optimization in the tests CI workflow with SVGO [#9361](https://github.com/FreshRSS/FreshRSS/pull/9361)
	* Move PHPUnit flags to a config file and use strictest failure mode [#9374](https://github.com/FreshRSS/FreshRSS/pull/9374)
	* Avoid writing to log files during unit tests [#9373](https://github.com/FreshRSS/FreshRSS/pull/9373)
	* Bump Ruby gems automatically with Dependabot for docs [#9401](https://github.com/FreshRSS/FreshRSS/pull/9401)
	* Update dev dependencies [#9323](https://github.com/FreshRSS/FreshRSS/pull/9323), [#9324](https://github.com/FreshRSS/FreshRSS/pull/9324),
		[#9325](https://github.com/FreshRSS/FreshRSS/pull/9325), [#9326](https://github.com/FreshRSS/FreshRSS/pull/9326), [#9327](https://github.com/FreshRSS/FreshRSS/pull/9327),
		[#9328](https://github.com/FreshRSS/FreshRSS/pull/9328), [#9368](https://github.com/FreshRSS/FreshRSS/pull/9368), [#9378](https://github.com/FreshRSS/FreshRSS/pull/9378),
		[#9379](https://github.com/FreshRSS/FreshRSS/pull/9379), [#9380](https://github.com/FreshRSS/FreshRSS/pull/9380), [#9381](https://github.com/FreshRSS/FreshRSS/pull/9381),
		[#9402](https://github.com/FreshRSS/FreshRSS/pull/9402), [#9403](https://github.com/FreshRSS/FreshRSS/pull/9403), [#9404](https://github.com/FreshRSS/FreshRSS/pull/9404),
		[#9405](https://github.com/FreshRSS/FreshRSS/pull/9405), [#9406](https://github.com/FreshRSS/FreshRSS/pull/9406), [#9407](https://github.com/FreshRSS/FreshRSS/pull/9407)


## 2026-09-09 FreshRSS 1.30.0

* Security
	* 💥 SSRF mitigation: disallow access to local networks such as `127.0.0.1` by default, for security reasons (breaking change) [#8400](https://github.com/FreshRSS/FreshRSS/pull/8400),
		[#8950](https://github.com/FreshRSS/FreshRSS/pull/8950), [#9195](https://github.com/FreshRSS/FreshRSS/pull/9195), [GHSA-hcv2-vrhw-mjq8](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-hcv2-vrhw-mjq8)
		* Selected local networks can be allowed under *System configuration* or using the `INTERNAL_HOST_ALLOWLIST` environment variable
		* Passing `*` allows all networks like before (unsafe)
	* Fix auth CSRFs (login and register actions) [#9171](https://github.com/FreshRSS/FreshRSS/pull/9171)
	* Log invalid challenge and ignore JSON error during login [#9278](https://github.com/FreshRSS/FreshRSS/pull/9278), [GHSA-8pvw-w7w8-vjj7](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-8pvw-w7w8-vjj7)
	* Disallow fetching of non remote URI [#9215](https://github.com/FreshRSS/FreshRSS/pull/9215)
	* Only allow HTTP/HTTPS schemes for enclosure and thumbnail URLs [#9272](https://github.com/FreshRSS/FreshRSS/pull/9272)
	* Fix access control in `rss` and `opml` actions [#8912](https://github.com/FreshRSS/FreshRSS/pull/8912)
	* Refactor to use CSRF field directly instead of borrowing it from a form [#9169](https://github.com/FreshRSS/FreshRSS/pull/9169), [#9205](https://github.com/FreshRSS/FreshRSS/pull/9205)
	* Cleaner limit anonymous mode to default user [#9235](https://github.com/FreshRSS/FreshRSS/pull/9235)
	* Fix HTML ingestions in templates [#9146](https://github.com/FreshRSS/FreshRSS/pull/9146), [#9170](https://github.com/FreshRSS/FreshRSS/pull/9170)
	* Fix bad header filtering bypass [#8964](https://github.com/FreshRSS/FreshRSS/pull/8964)
	* Sanitize all fields during JSON import [#9168](https://github.com/FreshRSS/FreshRSS/pull/9168)
	* Gate `greader` (JSON) user query share format behind *Share by OPML* [#9248](https://github.com/FreshRSS/FreshRSS/pull/9248)
	* Public OPML should not contain cURL parameters [#9070](https://github.com/FreshRSS/FreshRSS/pull/9070)
	* Ignore security-relevant OPML attributes for dynamic OPML sources [#9276](https://github.com/FreshRSS/FreshRSS/pull/9276)
	* Strip feed URL credentials from anonymous user query output [#9246](https://github.com/FreshRSS/FreshRSS/pull/9246)
	* Set limits for regex during search [#8913](https://github.com/FreshRSS/FreshRSS/pull/8913)
	* Fix path disclosure in cache error message [#9206](https://github.com/FreshRSS/FreshRSS/pull/9206)
	* Limit the length and parentheses nesting depth of a search query [#9277](https://github.com/FreshRSS/FreshRSS/pull/9277)
	* Use timing-safe comparison for tokens [#8945](https://github.com/FreshRSS/FreshRSS/pull/8945)
	* Use `hash_equals()` for GReader API token comparison [#9183](https://github.com/FreshRSS/FreshRSS/pull/9183)
	* Mailer: allow disabling SMTPAutoTLS via config [#9026](https://github.com/FreshRSS/FreshRSS/pull/9026)
	* Warn during install if document root does not point to `./p/` [#9010](https://github.com/FreshRSS/FreshRSS/pull/9010)
	* Stop the unread-count poller after the session ends [#9065](https://github.com/FreshRSS/FreshRSS/pull/9065)
	* Add remote IP address to warning on form login [#8942](https://github.com/FreshRSS/FreshRSS/pull/8942)
	* Pin the GitHub actions using SHA [#9200](https://github.com/FreshRSS/FreshRSS/pull/9200)
	* Harden cache and SimplePie cache deserialization [#9273](https://github.com/FreshRSS/FreshRSS/pull/9273)
* SimplePie
	* Security: Disallow `javascript:` URI scheme (protocol) [#8263](https://github.com/FreshRSS/FreshRSS/pull/8263)
	* Fix wrong player parent logic leading to invalid type [#8893](https://github.com/FreshRSS/FreshRSS/pull/8893), [simplepie#978](https://github.com/simplepie/simplepie/pull/978)
	* Consistently enable `XML_OPTION_PARSE_HUGE` [#8894](https://github.com/FreshRSS/FreshRSS/pull/8894), [simplepie#977](https://github.com/simplepie/simplepie/pull/977)
	* Fix null warning in IRI for PHP 8.5+ [#8918](https://github.com/FreshRSS/FreshRSS/pull/8918), [simplepie#979](https://github.com/simplepie/simplepie/pull/979)
	* Fix sanitizer whitelist stripping order [#9066](https://github.com/FreshRSS/FreshRSS/pull/9066)
	* Show only one representation per `media:group` [#9009](https://github.com/FreshRSS/FreshRSS/pull/9009)
	* Bump upstream SimplePie [#8947](https://github.com/FreshRSS/FreshRSS/pull/8947)
* Features
	* Filter global view feed list by state and search [#9132](https://github.com/FreshRSS/FreshRSS/pull/9132)
		* Use global view when searching from subscription page [#9144](https://github.com/FreshRSS/FreshRSS/pull/9144)
	* New option to hide badges showing number of unread articles (*Phantom Obligation*) [#8844](https://github.com/FreshRSS/FreshRSS/pull/8844)
	* Refresh only feeds in the current view [#9060](https://github.com/FreshRSS/FreshRSS/pull/9060)
	* Offer to add a prefix when resharing user labels [#9236](https://github.com/FreshRSS/FreshRSS/pull/9236)
	* Add log search to the logs page [#9059](https://github.com/FreshRSS/FreshRSS/pull/9059)
	* Add configurable `log_level` system setting [#9185](https://github.com/FreshRSS/FreshRSS/pull/9185)
	* New option to keep or not the custom sort order when navigating between categories and feeds [#8969](https://github.com/FreshRSS/FreshRSS/pull/8969)
	* New per-feed option to show or hide enclosures (attachments) [#9015](https://github.com/FreshRSS/FreshRSS/pull/9015)
	* Detect JSON feeds from URLs containing `json` [#9058](https://github.com/FreshRSS/FreshRSS/pull/9058)
		* Also when subscribing via the API [#9167](https://github.com/FreshRSS/FreshRSS/pull/9167)
	* Order categories during OPML import/export according to position [#9203](https://github.com/FreshRSS/FreshRSS/pull/9203)
	* OPML: include each feed’s refresh interval (TTL) in export/import [#8982](https://github.com/FreshRSS/FreshRSS/pull/8982)
	* Log failed CSS content retrieval (Web scraping) [#9077](https://github.com/FreshRSS/FreshRSS/pull/9077)
	* Allow providing a category when adding a feed by bookmarklet [#9047](https://github.com/FreshRSS/FreshRSS/pull/9047)
	* Add LinkAce sharing service [#9024](https://github.com/FreshRSS/FreshRSS/pull/9024)
	* Add Nextcloud Bookmarks sharing service [#9032](https://github.com/FreshRSS/FreshRSS/pull/9032)
* Bug fixing
	* Fix lost elements while parsing search query [#8884](https://github.com/FreshRSS/FreshRSS/pull/8884)
	* Fix “mark as read older than…” widening the active search [#9173](https://github.com/FreshRSS/FreshRSS/pull/9173)
	* Fix saving user queries [#9190](https://github.com/FreshRSS/FreshRSS/pull/9190)
	* Fix SQL errors breaking some regex searches with MySQL / MariaDB [#9036](https://github.com/FreshRSS/FreshRSS/pull/9036)
	* Fix marking filtered label articles as read in SQLite and PostgreSQL [#9264](https://github.com/FreshRSS/FreshRSS/pull/9264)
	* Fix tagging an already-tagged entry on PostgreSQL raising a SQL error instead of being a no-op [#9136](https://github.com/FreshRSS/FreshRSS/pull/9136)
	* PostgreSQL: make committing new entries resilient to duplicate keys [#9231](https://github.com/FreshRSS/FreshRSS/pull/9231)
	* Preserve negative timezone offsets in date intervals [#9071](https://github.com/FreshRSS/FreshRSS/pull/9071)
	* Fix feed dropdown bugs due to hash desync [#8949](https://github.com/FreshRSS/FreshRSS/pull/8949)
	* Fix slider not reinitializing after form submit [#8973](https://github.com/FreshRSS/FreshRSS/pull/8973)
	* Minz: Skip loading duplicated JS/CSS assets [#9000](https://github.com/FreshRSS/FreshRSS/pull/9000)
	* Respect `simplepie_syslog_enabled` for the *uses cache* logs [#8986](https://github.com/FreshRSS/FreshRSS/pull/8986)
	* Fix statistics repartition averages [#8996](https://github.com/FreshRSS/FreshRSS/pull/8996)
	* Fix article hover date visibility [#8997](https://github.com/FreshRSS/FreshRSS/pull/8997)
	* Keep search and state filters when marking articles as read [#9007](https://github.com/FreshRSS/FreshRSS/pull/9007)
	* Fix `--db-prefix` silently drops following CLI flags [#9042](https://github.com/FreshRSS/FreshRSS/pull/9042)
	* Remove stale dynamic favicon links [#9127](https://github.com/FreshRSS/FreshRSS/pull/9127)
	* Fix desync between favicon and title unread counters [#9262](https://github.com/FreshRSS/FreshRSS/pull/9262)
	* Fix outdated username length hint on registration and install forms [#9013](https://github.com/FreshRSS/FreshRSS/pull/9013)
	* Redirect away from wrong URL paths [#9075](https://github.com/FreshRSS/FreshRSS/pull/9075)
	* Fix auto-share shortcut on first use [#9072](https://github.com/FreshRSS/FreshRSS/pull/9072)
	* Exclude hidden feeds from global view counts [#9152](https://github.com/FreshRSS/FreshRSS/pull/9152)
	* Fix only the last `<media:credit>` being written to the RSS output [#9174](https://github.com/FreshRSS/FreshRSS/pull/9174)
* CLI
	* New `cli/reconfigure-user.php` to read/write per-user config attributes [#8873](https://github.com/FreshRSS/FreshRSS/pull/8873)
	* Report new articles count per feed in `app/actualize_script.php` output [#8948](https://github.com/FreshRSS/FreshRSS/pull/8948)
	* Output a diagnostic when the `cli/health.php` check fails [#8980](https://github.com/FreshRSS/FreshRSS/pull/8980)
* API
	* Add a warning message to the API password section and a log warning when a client uses GET instead of recommended POST [#8845](https://github.com/FreshRSS/FreshRSS/pull/8845)
	* Fever API: log the client IP address on authentication failure [#8981](https://github.com/FreshRSS/FreshRSS/pull/8981)
	* WebSub: ignore HTTP/HTTPS scheme difference in Self URL comparison [#9005](https://github.com/FreshRSS/FreshRSS/pull/9005)
* Deployment
	* Docker alternative image updated to Alpine 3.24 with PHP 8.5.7 and Apache 2.4.67 [#8916](https://github.com/FreshRSS/FreshRSS/pull/8916)
	* Start supporting PHP 8.6+
		* Docker dev `:newest` with PHP 8.6 [#9155](https://github.com/FreshRSS/FreshRSS/pull/9155)
	* Docker: attach provenance and SBOM attestations to the published image [#9150](https://github.com/FreshRSS/FreshRSS/pull/9150)
	* Apache use only `CONN_REMOTE_ADDR` in logs when `mod_remoteip` is available, for compatibility with LiteSpeed Web Server [#8890](https://github.com/FreshRSS/FreshRSS/pull/8890)
	* Fix `.dockerignore` being ignored during build in CI [#9001](https://github.com/FreshRSS/FreshRSS/pull/9001)
	* New `ENABLE_ACCESS_LOG` environment variable to disable access logs [#9191](https://github.com/FreshRSS/FreshRSS/pull/9191)
	* Check GMP during 32-bit installation [#9046](https://github.com/FreshRSS/FreshRSS/pull/9046)
	* Improve actualize mutex to allow multiple instances [#9045](https://github.com/FreshRSS/FreshRSS/pull/9045)
	* OIDC: redirect to a default URL on expired auth state instead of 400 [#9143](https://github.com/FreshRSS/FreshRSS/pull/9143)
* UI
	* Always jump article to top when header is offscreen, also when *Stick the article to the top when opened* is disabled [#8870](https://github.com/FreshRSS/FreshRSS/pull/8870)
	* Move article header/footer options (feed title, authors and date, icons position, tags) from *Reading* to *Display* configuration [#9139](https://github.com/FreshRSS/FreshRSS/pull/9139)
	* Move disable button before remove button in user management [#8944](https://github.com/FreshRSS/FreshRSS/pull/8944)
	* Keep scroll position of slider after form submit [#8974](https://github.com/FreshRSS/FreshRSS/pull/8974)
	* Group export feeds by category [#9079](https://github.com/FreshRSS/FreshRSS/pull/9079), [#9154](https://github.com/FreshRSS/FreshRSS/pull/9154)
	* Sort feed names with locale-aware collation [#8985](https://github.com/FreshRSS/FreshRSS/pull/8985)
	* Sort labels with locale-aware collation [#9023](https://github.com/FreshRSS/FreshRSS/pull/9023)
	* Format unread counter in title on page load [#9263](https://github.com/FreshRSS/FreshRSS/pull/9263)
	* Display slider after submit for all buttons in feed update UI [#8999](https://github.com/FreshRSS/FreshRSS/pull/8999)
	* Improve aside keyboard navigation [#9202](https://github.com/FreshRSS/FreshRSS/pull/9202)
	* Allows usage of <kbd>Ctrl/Shift</kbd> keys with the open website shortcut [#9186](https://github.com/FreshRSS/FreshRSS/pull/9186)
	* Fix padding for `.nav_menu` in Alternative-Dark, Flat, and Nord themes [#8901](https://github.com/FreshRSS/FreshRSS/pull/8901)
	* Fix typo in alert error border `color` variable [#9266](https://github.com/FreshRSS/FreshRSS/pull/9266)
	* Use JavaScript `Event()` constructor instead of deprecated `initEvent()` [#9035](https://github.com/FreshRSS/FreshRSS/pull/9035)
	* Use `:user-invalid` instead of `:invalid` for CSS form field styling [#9025](https://github.com/FreshRSS/FreshRSS/pull/9025)
	* Remove unused simple layout [#8998](https://github.com/FreshRSS/FreshRSS/pull/8998)
	* Various UI and style improvements: [#8823](https://github.com/FreshRSS/FreshRSS/pull/8823), [#8824](https://github.com/FreshRSS/FreshRSS/pull/8824),
		[#9140](https://github.com/FreshRSS/FreshRSS/pull/9140), [#9145](https://github.com/FreshRSS/FreshRSS/pull/9145)
* Extensions
	* Minor `Minz_Extension` typing [#8952](https://github.com/FreshRSS/FreshRSS/pull/8952)
	* Improve extension list fetch diagnostics [#9055](https://github.com/FreshRSS/FreshRSS/pull/9055)
	* Fix a PHP warning in *Serve* action [#9267](https://github.com/FreshRSS/FreshRSS/pull/9267)
	* Fix extension settings cancel action [#9053](https://github.com/FreshRSS/FreshRSS/pull/9053)
	* Fix sharing menu conflicts with extensions [#9074](https://github.com/FreshRSS/FreshRSS/pull/9074)
	* Add read status hook for entries [#8995](https://github.com/FreshRSS/FreshRSS/pull/8995)
	* Dispatch a new JavaScript event `freshrss:entryStateChange` when an entry finishes being marked read/unread [#9031](https://github.com/FreshRSS/FreshRSS/pull/9031)
	* Redirect after saving user CSS/JS so changes apply immediately [#9006](https://github.com/FreshRSS/FreshRSS/pull/9006)
* I18n
	* New plural system [#8988](https://github.com/FreshRSS/FreshRSS/pull/8988)
		* Pluralize the *new articles* count message
	* Prefer OS-bundled Japanese fonts when UI language is Japanese [#9002](https://github.com/FreshRSS/FreshRSS/pull/9002)
	* Add Azerbaijani [#9269](https://github.com/FreshRSS/FreshRSS/pull/9269)
	* Add Lithuanian [#9201](https://github.com/FreshRSS/FreshRSS/pull/9201), [#9213](https://github.com/FreshRSS/FreshRSS/pull/9213)
	* Improve Brazilian Portuguese [#9240](https://github.com/FreshRSS/FreshRSS/pull/9240), [#9242](https://github.com/FreshRSS/FreshRSS/pull/9242)
	* Improve German [#9149](https://github.com/FreshRSS/FreshRSS/pull/9149)
	* Improve Greek [#8977](https://github.com/FreshRSS/FreshRSS/pull/8977), [#9038](https://github.com/FreshRSS/FreshRSS/pull/9038)
	* Improve Hungarian [#8879](https://github.com/FreshRSS/FreshRSS/pull/8879)
	* Improve Indonesian (Bahasa Indonesia) [#9220](https://github.com/FreshRSS/FreshRSS/pull/9220)
	* Improve Italian [#8880](https://github.com/FreshRSS/FreshRSS/pull/8880)
	* Improve Japanese [#9064](https://github.com/FreshRSS/FreshRSS/pull/9064)
	* Improve Persian [#8923](https://github.com/FreshRSS/FreshRSS/pull/8923)
	* Improve Spanish [#8878](https://github.com/FreshRSS/FreshRSS/pull/8878), [#9245](https://github.com/FreshRSS/FreshRSS/pull/9245)
	* Improve Traditional Chinese [#9037](https://github.com/FreshRSS/FreshRSS/pull/9037), [#9069](https://github.com/FreshRSS/FreshRSS/pull/9069), [#9223](https://github.com/FreshRSS/FreshRSS/pull/9223)
	* Improve Turkish [#8966](https://github.com/FreshRSS/FreshRSS/pull/8966), [#8971](https://github.com/FreshRSS/FreshRSS/pull/8971), [#8970](https://github.com/FreshRSS/FreshRSS/pull/8970),
		[#8989](https://github.com/FreshRSS/FreshRSS/pull/8989)
	* Improve Ukrainian [#8871](https://github.com/FreshRSS/FreshRSS/pull/8871)
	* Refactor user query translation keys [#9049](https://github.com/FreshRSS/FreshRSS/pull/9049)
* Misc.
	* Update to PHPMailer 7.1.1 [#8907](https://github.com/FreshRSS/FreshRSS/pull/8907)
	* Improve PHP code [#8906](https://github.com/FreshRSS/FreshRSS/pull/8906), [#9156](https://github.com/FreshRSS/FreshRSS/pull/9156)
	* Fix PHPStan 2.2.2 in CLI [#8911](https://github.com/FreshRSS/FreshRSS/pull/8911)
	* Migrate `markdownlint-cli` to `markdownlint-cli2` [#8987](https://github.com/FreshRSS/FreshRSS/pull/8987)
	* Update dev dependencies [#8904](https://github.com/FreshRSS/FreshRSS/pull/8904), [#8905](https://github.com/FreshRSS/FreshRSS/pull/8905), [#8926](https://github.com/FreshRSS/FreshRSS/pull/8926),
		[#8939](https://github.com/FreshRSS/FreshRSS/pull/8939), [#8940](https://github.com/FreshRSS/FreshRSS/pull/8940), [#8963](https://github.com/FreshRSS/FreshRSS/pull/8963),
		[#8961](https://github.com/FreshRSS/FreshRSS/pull/8961), [#8959](https://github.com/FreshRSS/FreshRSS/pull/8959), [#8958](https://github.com/FreshRSS/FreshRSS/pull/8958),
		[#8962](https://github.com/FreshRSS/FreshRSS/pull/8962), [#8960](https://github.com/FreshRSS/FreshRSS/pull/8960), [#9148](https://github.com/FreshRSS/FreshRSS/pull/9148),
		[#9162](https://github.com/FreshRSS/FreshRSS/pull/9162), [#9165](https://github.com/FreshRSS/FreshRSS/pull/9165), [#9158](https://github.com/FreshRSS/FreshRSS/pull/9158),
		[#9159](https://github.com/FreshRSS/FreshRSS/pull/9159), [#9176](https://github.com/FreshRSS/FreshRSS/pull/9176), [#9178](https://github.com/FreshRSS/FreshRSS/pull/9178),
		[#9179](https://github.com/FreshRSS/FreshRSS/pull/9179), [#9219](https://github.com/FreshRSS/FreshRSS/pull/9219), [#9253](https://github.com/FreshRSS/FreshRSS/pull/9253),
		[#9254](https://github.com/FreshRSS/FreshRSS/pull/9254), [#9255](https://github.com/FreshRSS/FreshRSS/pull/9255), [#9257](https://github.com/FreshRSS/FreshRSS/pull/9257)


## 2026-05-20 FreshRSS 1.29.1

* Features
	* Accept `.txt` import of feed URLs in additional to e.g. OPML [#8818](https://github.com/FreshRSS/FreshRSS/pull/8818), [#8837](https://github.com/FreshRSS/FreshRSS/pull/8837)
	* New CLI for automatic periodic SQLite export with retention [#8819](https://github.com/FreshRSS/FreshRSS/pull/8819)
	* More feed info: last received date, publication date [#8799](https://github.com/FreshRSS/FreshRSS/pull/8799)
* Bug fixing
	* Fix cookies with some browsers [#8867](https://github.com/FreshRSS/FreshRSS/pull/8867)
	* Fix search in shared user queries with empty results [#8863](https://github.com/FreshRSS/FreshRSS/pull/8863)
	* Fix XML errors with loading invalid OPML in `lib_opml` library [#8652](https://github.com/FreshRSS/FreshRSS/pull/8652), [#8853](https://github.com/FreshRSS/FreshRSS/pull/8853),
		[lib_opml#48](https://framagit.org/marienfressinaud/lib_opml/-/merge_requests/48), [lib_opml#51](https://framagit.org/marienfressinaud/lib_opml/-/merge_requests/51)
	* Fix ensure maximum number of feeds also with Dynamic OPML [#8832](https://github.com/FreshRSS/FreshRSS/pull/8832)
	* Fix click mark as read [#8817](https://github.com/FreshRSS/FreshRSS/pull/8817)
* UI
	* Improve browser compatibility to keep mobile navigation at the bottom [#8833](https://github.com/FreshRSS/FreshRSS/pull/8833)
	* Improve support of older/simpler Web browsers/engines such as SeaMonkey [#8810](https://github.com/FreshRSS/FreshRSS/pull/8810),
		[#8811](https://github.com/FreshRSS/FreshRSS/pull/8811), [#8813](https://github.com/FreshRSS/FreshRSS/pull/8813),
	* Improve *Swage* theme [#8842](https://github.com/FreshRSS/FreshRSS/pull/8842)
	* Rename *Nord theme* to *Nord* [#8805](https://github.com/FreshRSS/FreshRSS/pull/8805)
	* Replace GIF spinner by CSS spinner [#8804](https://github.com/FreshRSS/FreshRSS/pull/8804), [#8812](https://github.com/FreshRSS/FreshRSS/pull/8812)
	* Various UI and style improvements: [#8800](https://github.com/FreshRSS/FreshRSS/pull/8800), [#8816](https://github.com/FreshRSS/FreshRSS/pull/8816),
* I18n
	* Improve Brazilian Portuguese [#8846](https://github.com/FreshRSS/FreshRSS/pull/8846)
	* Improve Dutch [#8868](https://github.com/FreshRSS/FreshRSS/pull/8868)
	* Improve German [#8840](https://github.com/FreshRSS/FreshRSS/pull/8840)
	* Improve Polish [#8854](https://github.com/FreshRSS/FreshRSS/pull/8854)
	* Improve Russian [#8861](https://github.com/FreshRSS/FreshRSS/pull/8861)
	* Improve Traditional Chinese [#8849](https://github.com/FreshRSS/FreshRSS/pull/8849)
* Misc.
	* Update dev dependencies [#8858](https://github.com/FreshRSS/FreshRSS/pull/8858), [#8864](https://github.com/FreshRSS/FreshRSS/pull/8864)


## 2026-05-10 FreshRSS 1.29.0

* Features
	* New sort order preferences at global, category, and feed levels [#8234](https://github.com/FreshRSS/FreshRSS/pull/8234)
	* New filtering by date of *Server modification date* [#8131](https://github.com/FreshRSS/FreshRSS/pull/8131), [#8576](https://github.com/FreshRSS/FreshRSS/pull/8576)
		* Corresponding search operator, e.g. `mdate:P1D` for finding articles modified by the author / server during the past day.
		* Especially useful for optimising the API synchronisation.
	* Use feed-provided icon [#8633](https://github.com/FreshRSS/FreshRSS/pull/8633)
	* New option to automatically mark new articles as read if an identical GUID already exists in the same category [#8673](https://github.com/FreshRSS/FreshRSS/pull/8673)
	* Automatic feed visibility/priority during search [#8609](https://github.com/FreshRSS/FreshRSS/pull/8609)
	* Add feed visibility filter to statistics view *unread dates* [#8489](https://github.com/FreshRSS/FreshRSS/pull/8489)
	* Add option to enable/disable notifications, also for PWA [#8458](https://github.com/FreshRSS/FreshRSS/pull/8458)
	* Add a form to create new user queries on the *User Queries* page [#8623](https://github.com/FreshRSS/FreshRSS/pull/8623)
	* Allow WebSub hub push from same private network [#8450](https://github.com/FreshRSS/FreshRSS/pull/8450)
	* Support category field in JSON feed import [#8786](https://github.com/FreshRSS/FreshRSS/pull/8786)
* Bug fixing
	* Fix wrong search `toString` in case of regex-looking string [#8479](https://github.com/FreshRSS/FreshRSS/pull/8479)
	* Fix article *last seen date* in case of feed errors [#8646](https://github.com/FreshRSS/FreshRSS/pull/8646)
	* Fix search expansion with backslash [#8497](https://github.com/FreshRSS/FreshRSS/pull/8497)
	* Fix user query parsing [#8543](https://github.com/FreshRSS/FreshRSS/pull/8543)
	* Fix search in shared user queries [#8789](https://github.com/FreshRSS/FreshRSS/pull/8789)
	* Fix redirect to wrong view after mark as read in *reader* and *global* views [#8552](https://github.com/FreshRSS/FreshRSS/pull/8552)
	* Fix SQLite paging when sorting by article length [#8594](https://github.com/FreshRSS/FreshRSS/pull/8594)
	* Fix change sorting during paging [#8688](https://github.com/FreshRSS/FreshRSS/pull/8688)
	* Fix SQL keyset pagination when sorting by category name [#8597](https://github.com/FreshRSS/FreshRSS/pull/8597)
	* Fix SQL duplicates in the user labels when sorting randomly [#8626](https://github.com/FreshRSS/FreshRSS/pull/8626)
	* Fix wrong error redirect in subscription management [#8625](https://github.com/FreshRSS/FreshRSS/pull/8625)
	* Fix do not include hidden feeds when counting total number of unread articles [#8715](https://github.com/FreshRSS/FreshRSS/pull/8715)
	* Update user modify date when changing extensions UserJS / UserCSS [#8607](https://github.com/FreshRSS/FreshRSS/pull/8607)
	* Non-strict OPML export [#eedefb](https://github.com/FreshRSS/FreshRSS/commit/eedefbd9fedbb14d3387b6b036afa64f75de4610)
* Security
	* Limit cURL to protocols HTTP, HTTPS [#8713](https://github.com/FreshRSS/FreshRSS/pull/8713)
	* Better sanitise favicon URLs [#8714](https://github.com/FreshRSS/FreshRSS/pull/8714)
	* New setting for `<iframe>` referrer allow list [#8672](https://github.com/FreshRSS/FreshRSS/pull/8672)
	* Fix email validation and allow error page for unverified email users [#8582](https://github.com/FreshRSS/FreshRSS/pull/8582)
	* Add `allowfullscreen` to `<iframe>` [#8467](https://github.com/FreshRSS/FreshRSS/pull/8467)
	* Rewrite `Set-Cookie` using native PHP support of `SameSite` [#8447](https://github.com/FreshRSS/FreshRSS/pull/8447), [#8778](https://github.com/FreshRSS/FreshRSS/pull/8778)
		* Sanitize lifetime of session cookies from `session.cookie-lifetime` in `php.ini`
	* Update to `<meta name="referrer" content="no-referrer" />` from deprecated `never` [#8725](https://github.com/FreshRSS/FreshRSS/pull/8725)
	* Preventive measure against search ingestion [#8777](https://github.com/FreshRSS/FreshRSS/pull/8777)
* UI
	* New option to hide sidebar by default [#8528](https://github.com/FreshRSS/FreshRSS/pull/8528)
	* Improve mobile view with multiple lines when thumbnails and summaries are shown [#8631](https://github.com/FreshRSS/FreshRSS/pull/8631)
	* New option to disable unread counter in tab title and favicon [#8728](https://github.com/FreshRSS/FreshRSS/pull/8728)
	* Show time since when a feed has problems [#8670](https://github.com/FreshRSS/FreshRSS/pull/8670)
	* Improve add feed UI [#8683](https://github.com/FreshRSS/FreshRSS/pull/8683)
	* Improve slider behaviour when using navigate back button [#8496](https://github.com/FreshRSS/FreshRSS/pull/8496), [#8524](https://github.com/FreshRSS/FreshRSS/pull/8524)
	* Improve consistency of slider behaviour after submitting form [#8612](https://github.com/FreshRSS/FreshRSS/pull/8612)
	* Create dynamic favicons from SVG instead of PNG canvas [#8577](https://github.com/FreshRSS/FreshRSS/pull/8577), [#8588](https://github.com/FreshRSS/FreshRSS/pull/8588)
	* Only display scrollbar everywhere if there’s an overflow (especially for Chromium) [#8542](https://github.com/FreshRSS/FreshRSS/pull/8542)
	* Fix CSS padding of `.content pre code` [#8620](https://github.com/FreshRSS/FreshRSS/pull/8620)
	* Fix wrong navigation buttons layout on Chromium [#8606](https://github.com/FreshRSS/FreshRSS/pull/8606)
	* Fix don’t mark as read if middle click is outside of article link [#8553](https://github.com/FreshRSS/FreshRSS/pull/8553)
	* More robust JS [#8595](https://github.com/FreshRSS/FreshRSS/pull/8595)
	* Fix sidebar slide animation at narrow viewports [#8747](https://github.com/FreshRSS/FreshRSS/pull/8747)
	* Visually dim disabled users in user management table [#8768](https://github.com/FreshRSS/FreshRSS/pull/8768)
	* Improve multiple UI themes [#8711](https://github.com/FreshRSS/FreshRSS/pull/8711), [#8732](https://github.com/FreshRSS/FreshRSS/pull/8732),
		[#8733](https://github.com/FreshRSS/FreshRSS/pull/8733), [#8734](https://github.com/FreshRSS/FreshRSS/pull/8734), [#8735](https://github.com/FreshRSS/FreshRSS/pull/8735),
		[#8736](https://github.com/FreshRSS/FreshRSS/pull/8736), [#8737](https://github.com/FreshRSS/FreshRSS/pull/8737), [#8738](https://github.com/FreshRSS/FreshRSS/pull/8738),
		[#8739](https://github.com/FreshRSS/FreshRSS/pull/8739), [#8743](https://github.com/FreshRSS/FreshRSS/pull/8743), [#8746](https://github.com/FreshRSS/FreshRSS/pull/8746),
		[#8749](https://github.com/FreshRSS/FreshRSS/pull/8749), [#8761](https://github.com/FreshRSS/FreshRSS/pull/8761), [#8781](https://github.com/FreshRSS/FreshRSS/pull/8781),
		[#8784](https://github.com/FreshRSS/FreshRSS/pull/8784), [#8785](https://github.com/FreshRSS/FreshRSS/pull/8785)
	* Various UI and style improvements: [#8537](https://github.com/FreshRSS/FreshRSS/pull/8537), [#8538](https://github.com/FreshRSS/FreshRSS/pull/8538),
		[#8541](https://github.com/FreshRSS/FreshRSS/pull/8541), [#8624](https://github.com/FreshRSS/FreshRSS/pull/8624), [#8731](https://github.com/FreshRSS/FreshRSS/pull/8731),
		[#8774](https://github.com/FreshRSS/FreshRSS/pull/8774)
* Deployment
	* Also push Docker images to [GitHub registry](https://github.com/FreshRSS/FreshRSS/pkgs/container/freshrss) [#8669](https://github.com/FreshRSS/FreshRSS/pull/8669)
	* Improve support of PHP 8.5+ using `Pdo\Mysql` [#8526](https://github.com/FreshRSS/FreshRSS/pull/8526)
	* Add support for Podman in Makefile [#8456](https://github.com/FreshRSS/FreshRSS/pull/8456)
	* Re-add database status in installation check [#8510](https://github.com/FreshRSS/FreshRSS/pull/8510)
	* Docker / CLI: Allow chown/chmod to fail with warning [#8635](https://github.com/FreshRSS/FreshRSS/pull/8635)
* Extensions
	* New Webhook extension for automated RSS notifications [Extensions#456](https://github.com/FreshRSS/Extensions/pull/456)
	* New LLM Classification extension to automatically tag incoming articles based on a prompt sent to an LLM [Extensions#458](https://github.com/FreshRSS/Extensions/pull/458)
	* New extension methods to get typed configuration values [#8696](https://github.com/FreshRSS/FreshRSS/pull/8696)
	* New hook: `Minz_HookType::ActionExecute` [#8599](https://github.com/FreshRSS/FreshRSS/pull/8599), [#8603](https://github.com/FreshRSS/FreshRSS/pull/8603)
	* New hook to modify the list of feeds to actualize [#8655](https://github.com/FreshRSS/FreshRSS/pull/8655), [#8675](https://github.com/FreshRSS/FreshRSS/pull/8675)
	* Allow passing `Minz_HookType` as hook name in `registerHook()` [#8600](https://github.com/FreshRSS/FreshRSS/pull/8600)
	* Return more info and status from `httpGet()` [#8700](https://github.com/FreshRSS/FreshRSS/pull/8700)
	* Make `httpGet()` cache nullable [#8705](https://github.com/FreshRSS/FreshRSS/pull/8705)
	* Allow extensions’ configuration UI to use `select-input-changer` JavaScript helper [#8721](https://github.com/FreshRSS/FreshRSS/pull/8721)
* SimplePie
	* Bump upstream [#8628](https://github.com/FreshRSS/FreshRSS/pull/8628), [simplepie#71](https://github.com/FreshRSS/simplepie/pull/71)
	* New function `get_icon_url()` for feed favicon [simplepie#974](https://github.com/simplepie/simplepie/pull/974)
	* Fix Undefined array key in `get_thumbnail()` [#8634](https://github.com/FreshRSS/FreshRSS/pull/8634), [simplepie#970](https://github.com/simplepie/simplepie/pull/970)
	* Fix int types for enclosures [#8702](https://github.com/FreshRSS/FreshRSS/pull/8702), [simplepie#975](https://github.com/simplepie/simplepie/pull/975)
	* Fix HTTPS headers given to SimplePie, e.g. for some HTTP/2 cases [#8742](https://github.com/FreshRSS/FreshRSS/pull/8742)
* CLI
	* New `cli/purge.php` to apply purge policy [#8740](https://github.com/FreshRSS/FreshRSS/pull/8740)
* I18n
	* CLI validate language directory names [#8767](https://github.com/FreshRSS/FreshRSS/pull/8767)
	* New functions to handle plural, and new `timeago()` [#8670](https://github.com/FreshRSS/FreshRSS/pull/8670)
	* Improve German [#8491](https://github.com/FreshRSS/FreshRSS/pull/8491), [#8557](https://github.com/FreshRSS/FreshRSS/pull/8557), [#8689](https://github.com/FreshRSS/FreshRSS/pull/8689),
		[#8704](https://github.com/FreshRSS/FreshRSS/pull/8704)
	* Improve Italian [#8517](https://github.com/FreshRSS/FreshRSS/pull/8517), [#8519](https://github.com/FreshRSS/FreshRSS/pull/8519), [#8554](https://github.com/FreshRSS/FreshRSS/pull/8554),
		[#8555](https://github.com/FreshRSS/FreshRSS/pull/8555), [#8556](https://github.com/FreshRSS/FreshRSS/pull/8556), [#8566](https://github.com/FreshRSS/FreshRSS/pull/8566)
	* Improve Latvian [#6553](https://github.com/FreshRSS/FreshRSS/pull/6553)
	* Improve Polish [#8536](https://github.com/FreshRSS/FreshRSS/pull/8536)
	* Improve Portuguese [#8649](https://github.com/FreshRSS/FreshRSS/pull/8649)
	* Improve Simplified Chinese [#8474](https://github.com/FreshRSS/FreshRSS/pull/8474), [#8475](https://github.com/FreshRSS/FreshRSS/pull/8475), [#8476](https://github.com/FreshRSS/FreshRSS/pull/8476)
	* Improve Traditional Chinese [#8709](https://github.com/FreshRSS/FreshRSS/pull/8709), [#8716](https://github.com/FreshRSS/FreshRSS/pull/8716), [#8723](https://github.com/FreshRSS/FreshRSS/pull/8723),
		[#8730](https://github.com/FreshRSS/FreshRSS/pull/8730), [#8748](https://github.com/FreshRSS/FreshRSS/pull/8748)
	* Improve Spanish [#8572](https://github.com/FreshRSS/FreshRSS/pull/8572)
* Misc.
	* Initial conventions for AI agents and humans: `AGENTS.md`, `SKILLS.md`, `instructions.md` [#8478](https://github.com/FreshRSS/FreshRSS/pull/8478)
	* Update to CSSXPath 1.5.0 [#8642](https://github.com/FreshRSS/FreshRSS/pull/8642)
	* Update to PHPMailer 7.0.2 [#8483](https://github.com/FreshRSS/FreshRSS/pull/8483)
	* SQL improve PHP syntax uniformity [#8604](https://github.com/FreshRSS/FreshRSS/pull/8604)
	* Trim SQL whitespace before parenthesis [#8522](https://github.com/FreshRSS/FreshRSS/pull/8522)
	* Improve PHP code [#8627](https://github.com/FreshRSS/FreshRSS/pull/8627), [#8644](https://github.com/FreshRSS/FreshRSS/pull/8644), [#8753](https://github.com/FreshRSS/FreshRSS/pull/8753),
		[#8697](https://github.com/FreshRSS/FreshRSS/pull/8697)
	* Add dev legacy rules PHPCS 3 [#8645](https://github.com/FreshRSS/FreshRSS/pull/8645)
	* Update dev dependencies [#8469](https://github.com/FreshRSS/FreshRSS/pull/8469), [#8480](https://github.com/FreshRSS/FreshRSS/pull/8480), [#8499](https://github.com/FreshRSS/FreshRSS/pull/8499),
		[#8545](https://github.com/FreshRSS/FreshRSS/pull/8545), [#8546](https://github.com/FreshRSS/FreshRSS/pull/8546), [#8547](https://github.com/FreshRSS/FreshRSS/pull/8547),
		[#8617](https://github.com/FreshRSS/FreshRSS/pull/8617), [#8638](https://github.com/FreshRSS/FreshRSS/pull/8638), [#8660](https://github.com/FreshRSS/FreshRSS/pull/8660),
		[#8661](https://github.com/FreshRSS/FreshRSS/pull/8661), [#8662](https://github.com/FreshRSS/FreshRSS/pull/8662), [#8663](https://github.com/FreshRSS/FreshRSS/pull/8663),
		[#8664](https://github.com/FreshRSS/FreshRSS/pull/8664), [#8665](https://github.com/FreshRSS/FreshRSS/pull/8665), [#8666](https://github.com/FreshRSS/FreshRSS/pull/8666),
		[#8667](https://github.com/FreshRSS/FreshRSS/pull/8667), [#8668](https://github.com/FreshRSS/FreshRSS/pull/8668), [#8685](https://github.com/FreshRSS/FreshRSS/pull/8685),
		[#8752](https://github.com/FreshRSS/FreshRSS/pull/8752), [#8754](https://github.com/FreshRSS/FreshRSS/pull/8754), [#8755](https://github.com/FreshRSS/FreshRSS/pull/8755),
		[#8756](https://github.com/FreshRSS/FreshRSS/pull/8756), [#8757](https://github.com/FreshRSS/FreshRSS/pull/8757), [#8758](https://github.com/FreshRSS/FreshRSS/pull/8758),
		[#8772](https://github.com/FreshRSS/FreshRSS/pull/8772), [#8798](https://github.com/FreshRSS/FreshRSS/pull/8798)


## 2026-01-25 FreshRSS 1.28.1

* Features
	* Handle Web scraping of `text/plain` as `<pre class="text-plain">` [#8340](https://github.com/FreshRSS/FreshRSS/pull/8340)
	* New customisable message for closed registrations [#8462](https://github.com/FreshRSS/FreshRSS/pull/8462)
* Bug fixing
	* Fix unwanted expansion of user queries (saved searches) applied to filters [#8395](https://github.com/FreshRSS/FreshRSS/pull/8395)
	* Fix encoding of filter actions for labels [#8368](https://github.com/FreshRSS/FreshRSS/pull/8368)
	* Fix searching of tags [#8425](https://github.com/FreshRSS/FreshRSS/pull/8425)
	* Fix refreshing feeds with token while anonymous refresh is disabled [#8371](https://github.com/FreshRSS/FreshRSS/pull/8371)
	* Fix RSS and OPML access by token [#8434](https://github.com/FreshRSS/FreshRSS/pull/8434)
	* Fix MySQL/MariaDB `transliterator_transliterate` fallback (when the `php-intl` extension is unavailable) [#8427](https://github.com/FreshRSS/FreshRSS/pull/8427)
	* Fix regression with MySQL/MariaDB index hint [#8460](https://github.com/FreshRSS/FreshRSS/pull/8460)
	* Auto-add `lastUserModified` database column also during mark-as-read action [#8346](https://github.com/FreshRSS/FreshRSS/pull/8346)
	* Do not include hidden feeds when counting unread articles in categories [#8357](https://github.com/FreshRSS/FreshRSS/pull/8357)
	* Remove wrong PHP deprecation of OPML export action [#8399](https://github.com/FreshRSS/FreshRSS/pull/8399)
	* Fix shortcut for next unread article [#8466](https://github.com/FreshRSS/FreshRSS/pull/8466)
	* Fix custom `session.cookie-lifetime` [#8446](https://github.com/FreshRSS/FreshRSS/pull/8446)
	* Fix feed validator button when changing the feed URL [#8436](https://github.com/FreshRSS/FreshRSS/pull/8436)
* Performance
	* Disable counting articles in user labels for Ajax requests (unused) [#8352](https://github.com/FreshRSS/FreshRSS/pull/8352)
* Security
	* Change `Content-Disposition: inline` to `attachment` in `f.php` [#8344](https://github.com/FreshRSS/FreshRSS/pull/8344)
	* Hardened user methods `exists`, `mtime`, `ctime` [#26c1102](https://github.com/FreshRSS/FreshRSS/commit/26c1102567c095b051b5e1a0aedb45b78713c283)
* Deployment
	* Add username in Apache access logs (also in Docker logs): for GReader API, and for HTTP Basic Auth from reverse proxy [#8392](https://github.com/FreshRSS/FreshRSS/pull/8392)
* SimplePie
	* Update of `CURLOPT_ACCEPT_ENCODING` [#8376](https://github.com/FreshRSS/FreshRSS/pull/8376), [simplepie#960](https://github.com/simplepie/simplepie/pull/960), [simplepie#962](https://github.com/simplepie/simplepie/pull/962)
	* Fix don’t preserve children inside disallowed `<template>` element [#8443](https://github.com/FreshRSS/FreshRSS/pull/8443)
	* Fixes before PHPStan 2 [#8445](https://github.com/FreshRSS/FreshRSS/pull/8445), [simplepie#957](https://github.com/simplepie/simplepie/pull/957)
* Extensions
	* Update `.gitignore` to ignore installed extensions [#8372](https://github.com/FreshRSS/FreshRSS/pull/8372)
* UI
	* Add `data-category="3"` to ease custom CSS styling of articles [#8397](https://github.com/FreshRSS/FreshRSS/pull/8397)
	* Fix space between *By:* and the author’s name [#8422](https://github.com/FreshRSS/FreshRSS/pull/8422)
* I18n
	* Improve Brazilian Portuguese [#8411](https://github.com/FreshRSS/FreshRSS/pull/8411)
	* Improve Dutch [#8403](https://github.com/FreshRSS/FreshRSS/pull/8403)
	* Improve German [#8402](https://github.com/FreshRSS/FreshRSS/pull/8402)
	* Improve Polish [#8408](https://github.com/FreshRSS/FreshRSS/pull/8408)
	* Improve Spanish [#8464](https://github.com/FreshRSS/FreshRSS/pull/8464)
* Misc.
	* Update dev dependencies [#8387](https://github.com/FreshRSS/FreshRSS/pull/8387), [#8388](https://github.com/FreshRSS/FreshRSS/pull/8388), [#8389](https://github.com/FreshRSS/FreshRSS/pull/8389),
		[#8390](https://github.com/FreshRSS/FreshRSS/pull/8390), [#8391](https://github.com/FreshRSS/FreshRSS/pull/8391), [#8393](https://github.com/FreshRSS/FreshRSS/pull/8393),
		[#8453](https://github.com/FreshRSS/FreshRSS/pull/8453)


## 2025-12-24 FreshRSS 1.28.0

* Features
	* New sorting and filtering by *User modification date* [#7886](https://github.com/FreshRSS/FreshRSS/pull/7886), [#8090](https://github.com/FreshRSS/FreshRSS/pull/8090),
		[#8105](https://github.com/FreshRSS/FreshRSS/pull/8105), [#8118](https://github.com/FreshRSS/FreshRSS/pull/8118), [#8130](https://github.com/FreshRSS/FreshRSS/pull/8130)
		* Corresponding search operator, e.g. `userdate:PT1H` for the past hour [#8093](https://github.com/FreshRSS/FreshRSS/pull/8093)
		* Allows finding articles marked by the local user as read/unread or starred/unstarred at specific dates for e.g. undo action.
	* New sorting by article length [#8119](https://github.com/FreshRSS/FreshRSS/pull/8119)
	* New advanced search form [#8103](https://github.com/FreshRSS/FreshRSS/pull/8103), [#8122](https://github.com/FreshRSS/FreshRSS/pull/8122), [#8226](https://github.com/FreshRSS/FreshRSS/pull/8226)
	* Add compatibility with PCRE word boundary `\b` and `\B` for regex search using PostgreSQL [#8141](https://github.com/FreshRSS/FreshRSS/pull/8141)
	* More uniform SQL search and PHP search for accents and case-sensitivity (e.g. for automatically marking as read) [#8329](https://github.com/FreshRSS/FreshRSS/pull/8329)
	* New overview of dates with most unread articles [#8089](https://github.com/FreshRSS/FreshRSS/pull/8089)
	* Allow marking as read articles older than 1 or 7 days also when sorting by publication date [#8163](https://github.com/FreshRSS/FreshRSS/pull/8163)
	* New option to show user labels instead of tags in RSS share [#8112](https://github.com/FreshRSS/FreshRSS/pull/8112)
	* Add new feed visibility (priority) *Show in its feed* [#7972](https://github.com/FreshRSS/FreshRSS/pull/7972)
	* New ability to share feed visibility through API (implemented by e.g. Capy Reader) [#7583](https://github.com/FreshRSS/FreshRSS/pull/7583), [#8158](https://github.com/FreshRSS/FreshRSS/pull/8158)
	* Configurable notification timeout [#7942](https://github.com/FreshRSS/FreshRSS/pull/7942)
	* OPML export/import of unicity criteria [#8243](https://github.com/FreshRSS/FreshRSS/pull/8243)
	* Ensure stable IDs (categories, feeds, labels) during export/import [#7988](https://github.com/FreshRSS/FreshRSS/pull/7988)
	* Add username and timestamp to SQLite export from Web UI [#8169](https://github.com/FreshRSS/FreshRSS/pull/8169)
	* Add option to apply filter actions to existing articles [#7959](https://github.com/FreshRSS/FreshRSS/pull/7959), [#8259](https://github.com/FreshRSS/FreshRSS/pull/8259)
	* Support CSS selector `~` *subsequent-sibling* [#8154](https://github.com/FreshRSS/FreshRSS/pull/8154)
		* Upstream PR [phpgt/CssXPath#231](https://github.com/phpgt/CssXPath/pull/231)
	* Rework saving of configuration files for more reliability in case of e.g. full disk [#8220](https://github.com/FreshRSS/FreshRSS/pull/8220)
	* Web scraping support date format as milliseconds for Unix epoch [#8266](https://github.com/FreshRSS/FreshRSS/pull/8266)
	* Allow negative category sort numbers [#8330](https://github.com/FreshRSS/FreshRSS/pull/8330)
* Performance
	* Improve SQL speed for updating cached information [#6957](https://github.com/FreshRSS/FreshRSS/pull/6957), [#8207](https://github.com/FreshRSS/FreshRSS/pull/8207),
		[#8255](https://github.com/FreshRSS/FreshRSS/pull/8255), [#8254](https://github.com/FreshRSS/FreshRSS/pull/8254), [#8255](https://github.com/FreshRSS/FreshRSS/pull/8255)
	* Fix SQL performance issue with MySQL, using an index hint [#8211](https://github.com/FreshRSS/FreshRSS/pull/8211)
	* Scaling of user statistics in Web UI and CLI, to help instances with 1k+ users [#8277](https://github.com/FreshRSS/FreshRSS/pull/8277)
	* API streaming of large responses for reducing memory consumption and increasing speed [#8041](https://github.com/FreshRSS/FreshRSS/pull/8041)
* Security
	* 💥 Move unsafe autologin to an extension [#7958](https://github.com/FreshRSS/FreshRSS/pull/7958)
	* Fix some CSRFs [#8035](https://github.com/FreshRSS/FreshRSS/pull/8035)
	* Strengthen some crypto (login, tokens, nonces) [#8061](https://github.com/FreshRSS/FreshRSS/pull/8061), [#8320](https://github.com/FreshRSS/FreshRSS/pull/8320)
	* Create separate HTTP `Retry-After` rules for proxies [#8029](https://github.com/FreshRSS/FreshRSS/pull/8029), [#8218](https://github.com/FreshRSS/FreshRSS/pull/8218)
	* Add `data:` to CSP in subscription controller [#8253](https://github.com/FreshRSS/FreshRSS/pull/8253)
	* Improve anonymous authentication logic [#8165](https://github.com/FreshRSS/FreshRSS/pull/8165)
	* Enable GitHub [release immutability](https://github.blog/changelog/2025-10-28-immutable-releases-are-now-generally-available/) [#8205](https://github.com/FreshRSS/FreshRSS/issues/8205)
* Bug fixing
	* Exclude local networks for domain-wide HTTP `Retry-After` [#8195](https://github.com/FreshRSS/FreshRSS/pull/8195)
	* Fix OpenID Connect with Debian 13 [#8032](https://github.com/FreshRSS/FreshRSS/pull/8032)
	* Fix MySQL / MariaDB bug wrongly sorting new articles [#8223](https://github.com/FreshRSS/FreshRSS/pull/8223)
	* Fix MySQL / MariaDB database size calculation [#8282](https://github.com/FreshRSS/FreshRSS/pull/8282)
	* Fix SQLite bind bug when adding user label [#8101](https://github.com/FreshRSS/FreshRSS/pull/8101)
	* Fix SQL auto-update of field `f.kind` to ease migrations from FreshRSS versions older than 1.20.0 [#8148](https://github.com/FreshRSS/FreshRSS/pull/8148)
	* Fix search encoding and quoting [#8311](https://github.com/FreshRSS/FreshRSS/pull/8311), [#8324](https://github.com/FreshRSS/FreshRSS/pull/8324), [#8338](https://github.com/FreshRSS/FreshRSS/pull/8338)
	* Fix handling of database unexpected null content (during migrations) [#8319](https://github.com/FreshRSS/FreshRSS/pull/8319), [#8321](https://github.com/FreshRSS/FreshRSS/pull/8321)
	* Fix drag & drop of user query losing information [#8113](https://github.com/FreshRSS/FreshRSS/pull/8113)
	* Fix DOM error while filtering retrieved full content [#8132](https://github.com/FreshRSS/FreshRSS/pull/8132), [#8161](https://github.com/FreshRSS/FreshRSS/pull/8161)
	* Fix `config.custom.php` during install [#8033](https://github.com/FreshRSS/FreshRSS/pull/8033)
	* Fix do not mark important feeds as read from category [#8067](https://github.com/FreshRSS/FreshRSS/pull/8067)
	* Fix regression of warnings in Web browser console due to lack of `window.bcrypt` object [#8166](https://github.com/FreshRSS/FreshRSS/pull/8166)
	* Fix chart resize regression due to `chart.js` v4 update [#8298](https://github.com/FreshRSS/FreshRSS/pull/8298)
	* Fix CLI user creation warning when language is not given [#8283](https://github.com/FreshRSS/FreshRSS/pull/8283)
	* Fix merging of custom HTTP headers [#8251](https://github.com/FreshRSS/FreshRSS/pull/8251)
	* Fix bug in the case of duplicated mark-as-read filters [#8322](https://github.com/FreshRSS/FreshRSS/pull/8322)
* SimplePie
	* Fix support of HTTP trailer headers [#7983](https://github.com/FreshRSS/FreshRSS/pull/7983), [simplepie#943](https://github.com/simplepie/simplepie/pull/943)
	* Apply HTTPS policy also on GUIDs and permalinks [#8037](https://github.com/FreshRSS/FreshRSS/pull/8037), [simplepie#951](https://github.com/simplepie/simplepie/pull/951)
		* Fix `WordPress.com` HTTP duplicates with WebSub [Automattic/pushpress#16](https://github.com/Automattic/pushpress/pull/16)
	* Implement HTML whitelist for SimplePie sanitizer [#7924](https://github.com/FreshRSS/FreshRSS/pull/7924), [simplepie#947](https://github.com/simplepie/simplepie/pull/947)
	* Various upstream contributions [simplepie#940](https://github.com/simplepie/simplepie/pull/940), [simplepie#944](https://github.com/simplepie/simplepie/pull/944)
* Deployment
	* Docker default image updated to Debian 13 Trixie with PHP 8.4.11 and Apache 2.4.65 [#8032](https://github.com/FreshRSS/FreshRSS/pull/8032)
	* Docker alternative image updated to Alpine 3.23 with PHP 8.4.15 and Apache 2.4.65 [#8285](https://github.com/FreshRSS/FreshRSS/pull/8285)
	* Fix Docker healthcheck `cli/health.php` compatibility with OpenID Connect [#8040](https://github.com/FreshRSS/FreshRSS/pull/8040)
	* Improve Docker for compatibility with other base images such as Arch Linux [#8299](https://github.com/FreshRSS/FreshRSS/pull/8299)
		* Improve `cli/access-permissions.sh` to detect the correct permission Web group such as `www-data`, `apache`, or `http`
	* Update PostgreSQL volume for Docker [#8216](https://github.com/FreshRSS/FreshRSS/pull/8216), [#8224](https://github.com/FreshRSS/FreshRSS/pull/8224)
	* Catch lack of `exec()` function for git update [#8228](https://github.com/FreshRSS/FreshRSS/pull/8228)
	* Work around `DOMDocument::saveHTML()` scrambling charset encoding in some versions of libxml2 [#8296](https://github.com/FreshRSS/FreshRSS/pull/8296)
	* Improve configuration checks for PHP extensions (in Web UI and CLI), including recommending e.g. `php-intl` [#8334](https://github.com/FreshRSS/FreshRSS/pull/8334)
* UI
	* New button for toggling sidebar on desktop view [#8201](https://github.com/FreshRSS/FreshRSS/pull/8201), [#8286](https://github.com/FreshRSS/FreshRSS/pull/8286)
	* Better transitions between groups of articles [#8174](https://github.com/FreshRSS/FreshRSS/pull/8174)
	* New links in transitions and jump ⏭ to next transition [#8294](https://github.com/FreshRSS/FreshRSS/pull/8294)
	* More visible selected article [#8230](https://github.com/FreshRSS/FreshRSS/pull/8230)
	* Show the parsed search query instead of the original user input [#8293](https://github.com/FreshRSS/FreshRSS/pull/8293),
		[#8306](https://github.com/FreshRSS/FreshRSS/pull/8306), [#8341](https://github.com/FreshRSS/FreshRSS/pull/8341)
	* Show search query in the page title [#8217](https://github.com/FreshRSS/FreshRSS/pull/8217)
	* Scroll into filtered feed/category on page load in the sidebar [#8281](https://github.com/FreshRSS/FreshRSS/pull/8281), [#8307](https://github.com/FreshRSS/FreshRSS/pull/8307)
	* Fix autocomplete issues in change password form [#7812](https://github.com/FreshRSS/FreshRSS/pull/7812)
	* Fix navigating between read feeds using shortcut <kbd>shift</kbd>+<kbd>j</kbd>/<kbd>k</kbd> [#8057](https://github.com/FreshRSS/FreshRSS/pull/8057)
	* Dark background in Web app manifest to avoid white flash when opening [#8140](https://github.com/FreshRSS/FreshRSS/pull/8140)
	* Increase button visibility in UI to change theme [#8149](https://github.com/FreshRSS/FreshRSS/pull/8149)
	* Replace arrow navigation in theme switcher with `<select>` [#8190](https://github.com/FreshRSS/FreshRSS/pull/8190)
	* Improve scroll of article after load of user labels [#7962](https://github.com/FreshRSS/FreshRSS/pull/7962)
	* Keep scroll state of page when closing the slider [#8295](https://github.com/FreshRSS/FreshRSS/pull/8295), [#8301](https://github.com/FreshRSS/FreshRSS/pull/8301)
	* Scroll into filtered feed/category on page load [#8281](https://github.com/FreshRSS/FreshRSS/pull/8281)
	* Display sidebar dropdowns above if no space below [#8335](https://github.com/FreshRSS/FreshRSS/pull/8335), [#8336](https://github.com/FreshRSS/FreshRSS/pull/8336)
	* Use native CSS instead of SCSS [#8200](https://github.com/FreshRSS/FreshRSS/pull/8200), [#8241](https://github.com/FreshRSS/FreshRSS/pull/8241)
		* Using [CSS nesting](https://developer.mozilla.org/docs/Web/CSS/Guides/Nesting) and [relative colours](https://developer.mozilla.org/docs/Web/CSS/Guides/Colors/Using_relative_colors).
	* Various UI and style improvements: [#8171](https://github.com/FreshRSS/FreshRSS/pull/8171), [#8185](https://github.com/FreshRSS/FreshRSS/pull/8185), [#8196](https://github.com/FreshRSS/FreshRSS/pull/8196)
	* JavaScript finalise migration from `Promise` to `async`/`await`: [#8182](https://github.com/FreshRSS/FreshRSS/pull/8182)
* API
	* API performance optimisation: streaming of large responses [#8041](https://github.com/FreshRSS/FreshRSS/pull/8041)
	* Fever API: Add `with_ids` parameter to mass-change read/unread/saved/unsaved on lists of articles [#8312](https://github.com/FreshRSS/FreshRSS/pull/8312)
	* Misc API: better REST error semantics [#8232](https://github.com/FreshRSS/FreshRSS/pull/8232)
* Extensions
	* Add support for extension priority [#8038](https://github.com/FreshRSS/FreshRSS/pull/8038)
	* Add support for extension compatibility [#8081](https://github.com/FreshRSS/FreshRSS/pull/8081)
	* Improve PHP code with hook enums [#8036](https://github.com/FreshRSS/FreshRSS/pull/8036)
	* New hook `nav_entries` [#8054](https://github.com/FreshRSS/FreshRSS/pull/8054)
	* Rename [Extensions](https://github.com/FreshRSS/Extensions) default branch from *master* to *main* [#8194](https://github.com/FreshRSS/FreshRSS/pull/8194)
* I18n
	* Translation status as text in README [#7842](https://github.com/FreshRSS/FreshRSS/pull/7842)
	* Add new translate CLI commands `move` [#8214](https://github.com/FreshRSS/FreshRSS/pull/8214)
	* Change some regional language codes to comply with RFC 5646 / IETF BCP 47 / ISO 3166 / ISO 639-1 [#8065](https://github.com/FreshRSS/FreshRSS/pull/8065)
	* Improve German [#8028](https://github.com/FreshRSS/FreshRSS/pull/8028)
	* Improve Greek [#8146](https://github.com/FreshRSS/FreshRSS/pull/8146)
	* Improve Finnish [#8073](https://github.com/FreshRSS/FreshRSS/pull/8073), [#8092](https://github.com/FreshRSS/FreshRSS/pull/8092)
	* Improve Hungarian [#8244](https://github.com/FreshRSS/FreshRSS/pull/8244)
	* Improve Italian [#8115](https://github.com/FreshRSS/FreshRSS/pull/8115), [#8186](https://github.com/FreshRSS/FreshRSS/pull/8186)
	* Improve Polish [#8134](https://github.com/FreshRSS/FreshRSS/pull/8134), [#8135](https://github.com/FreshRSS/FreshRSS/pull/8135)
	* Improve Russian [#8155](https://github.com/FreshRSS/FreshRSS/pull/8155), [#8197](https://github.com/FreshRSS/FreshRSS/pull/8197)
	* Improve Simplified Chinese [#8308](https://github.com/FreshRSS/FreshRSS/pull/8308), [#8313](https://github.com/FreshRSS/FreshRSS/pull/8313)
* Misc.
	* Add code to modify a search expression [#8293](https://github.com/FreshRSS/FreshRSS/pull/8293)
	* Remove *Pocket* sharing service [#8127](https://github.com/FreshRSS/FreshRSS/pull/8127), [#8128](https://github.com/FreshRSS/FreshRSS/pull/8128)
	* Update to PHPMailer 7.0.1 [#8048](https://github.com/FreshRSS/FreshRSS/pull/8048), [#8180](https://github.com/FreshRSS/FreshRSS/pull/8180), [#8272](https://github.com/FreshRSS/FreshRSS/pull/8272)
	* 💥 Housekeeping of `lib_rss.php` with potential breaking changes for some extensions [#8193](https://github.com/FreshRSS/FreshRSS/pull/8193),
	* Use native PHP `#[Deprecated]` [#8325](https://github.com/FreshRSS/FreshRSS/pull/8325)
	* Improve PHP code [#8156](https://github.com/FreshRSS/FreshRSS/pull/8156), [#8203](https://github.com/FreshRSS/FreshRSS/pull/8203), [#8284](https://github.com/FreshRSS/FreshRSS/pull/8284),
		[#8292](https://github.com/FreshRSS/FreshRSS/pull/8292), [#8297](https://github.com/FreshRSS/FreshRSS/pull/8297)
	* GitHub Actions: `--no-progress` [#8315](https://github.com/FreshRSS/FreshRSS/pull/8315)
	* Update dev dependencies [#8043](https://github.com/FreshRSS/FreshRSS/pull/8043), [#8044](https://github.com/FreshRSS/FreshRSS/pull/8044),
		[#8045](https://github.com/FreshRSS/FreshRSS/pull/8045), [#8046](https://github.com/FreshRSS/FreshRSS/pull/8046), [#8047](https://github.com/FreshRSS/FreshRSS/pull/8047),
		[#8052](https://github.com/FreshRSS/FreshRSS/pull/8052), [#8176](https://github.com/FreshRSS/FreshRSS/pull/8176), [#8177](https://github.com/FreshRSS/FreshRSS/pull/8177),
		[#8178](https://github.com/FreshRSS/FreshRSS/pull/8178), [#8179](https://github.com/FreshRSS/FreshRSS/pull/8179), [#8210](https://github.com/FreshRSS/FreshRSS/pull/8210),
		[#8270](https://github.com/FreshRSS/FreshRSS/pull/8270), [#8271](https://github.com/FreshRSS/FreshRSS/pull/8271), [#8273](https://github.com/FreshRSS/FreshRSS/pull/8273),
		[#8274](https://github.com/FreshRSS/FreshRSS/pull/8274), [#8275](https://github.com/FreshRSS/FreshRSS/pull/8275), [#8276](https://github.com/FreshRSS/FreshRSS/pull/8276)


## 2025-09-27 FreshRSS 1.27.1

* Features
	* Automatic database recovery: skip broken entries during CLI export/import [#7949](https://github.com/FreshRSS/FreshRSS/pull/7949)
	* Add security option for CSP `frame-ancestors` [#7857](https://github.com/FreshRSS/FreshRSS/pull/7857), [#8021](https://github.com/FreshRSS/FreshRSS/pull/8021)
	* Lazy-load `<track src>` [#7997](https://github.com/FreshRSS/FreshRSS/pull/7997)
* Security
	* Regenerate session ID on login [#7829](https://github.com/FreshRSS/FreshRSS/pull/7829)
	* Disallow setting non-existent language [#7878](https://github.com/FreshRSS/FreshRSS/pull/7878), [#7934](https://github.com/FreshRSS/FreshRSS/pull/7934)
	* Safer calling of `install.php` [#7971](https://github.com/FreshRSS/FreshRSS/pull/7971)
	* Prevent log CR/LF injection [#7883](https://github.com/FreshRSS/FreshRSS/pull/7883)
	* Restrict allowed cURL parameters [#7979](https://github.com/FreshRSS/FreshRSS/pull/7979), [#8009](https://github.com/FreshRSS/FreshRSS/pull/8009)
	* Fix reauthentication while updating [#7989](https://github.com/FreshRSS/FreshRSS/pull/7989)
	* Fix some CSRFs [#8000](https://github.com/FreshRSS/FreshRSS/pull/8000)
* Bug fixing
	* Include port number for HTTP `Retry-After` [#7875](https://github.com/FreshRSS/FreshRSS/pull/7875)
	* Fix logic for searching labels [#7863](https://github.com/FreshRSS/FreshRSS/pull/7863)
	* Fix cURL response parsing for HTTP redirections [#7866](https://github.com/FreshRSS/FreshRSS/pull/7866)
	* Fix fetching OPML URL with special characters [#7843](https://github.com/FreshRSS/FreshRSS/pull/7843)
	* Fix validation when creating a new user label [#7890](https://github.com/FreshRSS/FreshRSS/pull/7890)
	* Fix bug in user self-deletion [#7877](https://github.com/FreshRSS/FreshRSS/pull/7877)
	* Fix displaying of current date in main statistics [#7892](https://github.com/FreshRSS/FreshRSS/pull/7892)
	* Fix default values on stat processing [#7891](https://github.com/FreshRSS/FreshRSS/pull/7891)
	* Fix UI JavaScript error when navigating to last article with keyboard [#7957](https://github.com/FreshRSS/FreshRSS/pull/7957)
	* Fix some links in anonymous mode [#8011](https://github.com/FreshRSS/FreshRSS/pull/8011), [#8012](https://github.com/FreshRSS/FreshRSS/pull/8012)
	* Fixes for `no-cache.txt` [#7907](https://github.com/FreshRSS/FreshRSS/pull/7907)
	* Fix Docker Traefik `.yml` and `SERVER_DNS` example [#7858](https://github.com/FreshRSS/FreshRSS/pull/7858)
* SimplePie
	* Upstream contribution: Normalize encoding uppercase [simplepie#936](https://github.com/simplepie/simplepie/pull/936), [#7967](https://github.com/FreshRSS/FreshRSS/pull/7967)
	* Sync upstream, including bump to 1.9.0 with better PHP 8.5+ support [#7955](https://github.com/FreshRSS/FreshRSS/pull/7955)
* Deployment
	* Docker improve `CMD` compatibility [#7861](https://github.com/FreshRSS/FreshRSS/pull/7861)
	* Add possibility of Docker healthcheck [#7945](https://github.com/FreshRSS/FreshRSS/pull/7945)
* UI
	* Keep sort and order after marking as read [#7974](https://github.com/FreshRSS/FreshRSS/pull/7974)
	* Improve leave validation [#7830](https://github.com/FreshRSS/FreshRSS/pull/7830)
	* Improve *Origine* theme visibility of toggle buttons [#7956](https://github.com/FreshRSS/FreshRSS/pull/7956)
	* Improve *Dark pink* theme [#8020](https://github.com/FreshRSS/FreshRSS/pull/8020)
	* Improve *Mapco* and *Ansum* themes: read all button in mobile view [#7873](https://github.com/FreshRSS/FreshRSS/pull/7873)
	* Improve *Swage* theme [#7608](https://github.com/FreshRSS/FreshRSS/pull/7608)
	* Use standard CSS `overflow-wrap` instead of `word-wrap` [#7898](https://github.com/FreshRSS/FreshRSS/pull/7898)
	* Various UI and style improvements: [#7868](https://github.com/FreshRSS/FreshRSS/pull/7868), [#7872](https://github.com/FreshRSS/FreshRSS/pull/7872),
		[#7882](https://github.com/FreshRSS/FreshRSS/pull/7882), [#7893](https://github.com/FreshRSS/FreshRSS/pull/7893), [#7904](https://github.com/FreshRSS/FreshRSS/pull/7904),
		[#7952](https://github.com/FreshRSS/FreshRSS/pull/7952)
* I18n
	* Clarify the concepts of *visibility hidden* vs. *archived* in feeds settings [#7970](https://github.com/FreshRSS/FreshRSS/pull/7970)
	* Translate the API information page [#7922](https://github.com/FreshRSS/FreshRSS/pull/7922)
	* Add a default language constant [#7933](https://github.com/FreshRSS/FreshRSS/pull/7933)
	* Label config delete label [#7871](https://github.com/FreshRSS/FreshRSS/pull/7871)
	* Add Ukrainian [#7961](https://github.com/FreshRSS/FreshRSS/pull/7961)
	* Improve Dutch [#7940](https://github.com/FreshRSS/FreshRSS/pull/7940)
	* Improve German [#7833](https://github.com/FreshRSS/FreshRSS/pull/7833)
	* Improve Hungarian [#7986](https://github.com/FreshRSS/FreshRSS/pull/7986)
	* Improve Japanese [#7903](https://github.com/FreshRSS/FreshRSS/pull/7903), [#7918](https://github.com/FreshRSS/FreshRSS/pull/7918)
	* Improve Polish [#7963](https://github.com/FreshRSS/FreshRSS/pull/7963)
	* Improve Simplified Chinese [#7943](https://github.com/FreshRSS/FreshRSS/pull/7943), [#7944](https://github.com/FreshRSS/FreshRSS/pull/7944)
	* Minor improvements [#7881](https://github.com/FreshRSS/FreshRSS/pull/7881)
	* Add CLI command to add i18n file [#7917](https://github.com/FreshRSS/FreshRSS/pull/7917)
	* Add `make` target to generate the translation progress [#7905](https://github.com/FreshRSS/FreshRSS/pull/7905)
* Extensions
	* Add `entry_before_update` and `entry_before_add` hooks for extensions [#7977](https://github.com/FreshRSS/FreshRSS/pull/7977)
* Misc.
	* Improve `make` [#7901](https://github.com/FreshRSS/FreshRSS/pull/7901)
	* Improve PHP code [#7906](https://github.com/FreshRSS/FreshRSS/pull/7906), [#7916](https://github.com/FreshRSS/FreshRSS/pull/7916), [#7939](https://github.com/FreshRSS/FreshRSS/pull/7939),
		[#7941](https://github.com/FreshRSS/FreshRSS/pull/7941), [#7960](https://github.com/FreshRSS/FreshRSS/pull/7960), [#7991](https://github.com/FreshRSS/FreshRSS/pull/7991)
	* Upgrade to PHP_CodeSniffer 4 [#7993](https://github.com/FreshRSS/FreshRSS/pull/7993)
	* Update dev dependencies [#7902](https://github.com/FreshRSS/FreshRSS/pull/7902), [#7895](https://github.com/FreshRSS/FreshRSS/pull/7895), [#7896](https://github.com/FreshRSS/FreshRSS/pull/7896),
		[#7899](https://github.com/FreshRSS/FreshRSS/pull/7899), [#7966](https://github.com/FreshRSS/FreshRSS/pull/7966), [#7969](https://github.com/FreshRSS/FreshRSS/pull/7969)


## 2025-08-18 FreshRSS 1.27.0

* Features
	* Implement support for HTTP `429 Too Many Requests` and `503 Service Unavailable`, obey `Retry-After` [#7760](https://github.com/FreshRSS/FreshRSS/pull/7760)
	* Add sort by category title, or by feed title [#7702](https://github.com/FreshRSS/FreshRSS/pull/7702)
	* Add search operator `c:` for categories like `c:23,34` or `!c:45,56` [#7696](https://github.com/FreshRSS/FreshRSS/pull/7696)
	* Custom feed favicons [#7646](https://github.com/FreshRSS/FreshRSS/pull/7646), [#7704](https://github.com/FreshRSS/FreshRSS/pull/7704), [#7717](https://github.com/FreshRSS/FreshRSS/pull/7717),
		[#7792](https://github.com/FreshRSS/FreshRSS/pull/7792)
	* Rework fetch favicons for fewer HTTP requests [#7767](https://github.com/FreshRSS/FreshRSS/pull/7767)
	* Add more unicity criteria based on title and/or content [#7789](https://github.com/FreshRSS/FreshRSS/pull/7789)
	* Automatically restore user configuration from backup [#7682](https://github.com/FreshRSS/FreshRSS/pull/7682)
	* API add support for states in `s` parameter of `streamId` [#7695](https://github.com/FreshRSS/FreshRSS/pull/7695)
	* Improve sharing via Print [#7728](https://github.com/FreshRSS/FreshRSS/pull/7728)
	* Redirect to the login page from bookmarklet instead of 403 [#7782](https://github.com/FreshRSS/FreshRSS/pull/7782)
	* Clean local cache more often, when refreshing feeds [#7827](https://github.com/FreshRSS/FreshRSS/pull/7827)
* Security
	* Implement reauthentication (*sudo* mode) [#7753](https://github.com/FreshRSS/FreshRSS/pull/7753)
	* Add `Content-Security-Policy: frame-ancestors` [#7677](https://github.com/FreshRSS/FreshRSS/pull/7677)
	* Ensure CSP everywhere [#7810](https://github.com/FreshRSS/FreshRSS/pull/7810)
	* Show warning when unsafe CSP policy is in use [#7804](https://github.com/FreshRSS/FreshRSS/pull/7804)
	* Fix access rights when creating a new user [#7783](https://github.com/FreshRSS/FreshRSS/pull/7783)
	* Improve security of form for user details [#7771](https://github.com/FreshRSS/FreshRSS/pull/7771), [#7786](https://github.com/FreshRSS/FreshRSS/pull/7786)
	* Disallow setting non-existent theme [#7722](https://github.com/FreshRSS/FreshRSS/pull/7722)
	* Regenerate cookie ID after logging out [#7762](https://github.com/FreshRSS/FreshRSS/pull/7762)
	* Require current password when setting new password [#7763](https://github.com/FreshRSS/FreshRSS/pull/7763)
	* Add missing access checks for feed-related actions [#7768](https://github.com/FreshRSS/FreshRSS/pull/7768)
	* Strip more unsafe attributes such as `referrerpolicy`, `ping` [#7770](https://github.com/FreshRSS/FreshRSS/pull/7770)
	* Remove unneeded execution permissions [#7802](https://github.com/FreshRSS/FreshRSS/pull/7802)
* Bug fixing
	* Fix redirections when scraping from HTML [#7654](https://github.com/FreshRSS/FreshRSS/pull/7654), [#7741](https://github.com/FreshRSS/FreshRSS/pull/7741)
	* Fix multiple authentication HTTP headers [#7703](https://github.com/FreshRSS/FreshRSS/pull/7703)
	* Fix HTML queries with a single feed [#7730](https://github.com/FreshRSS/FreshRSS/pull/7730)
	* WebSub: only perform a redirection when coming from WebSub [#7738](https://github.com/FreshRSS/FreshRSS/pull/7738)
	* Include enclosures in entries’ hash [#7719](https://github.com/FreshRSS/FreshRSS/pull/7719)
		* Negative side-effect: users of the option to *automatically mark updated articles as unread* will once have some articles with enclosures re-appear as unread
	* Fix cancellation of slider exit UI [#7705](https://github.com/FreshRSS/FreshRSS/pull/7705)
	* Honor *disable update* on update page [#7733](https://github.com/FreshRSS/FreshRSS/pull/7733)
	* Fix no registration limit setting [#7751](https://github.com/FreshRSS/FreshRSS/pull/7751)
	* Fix XML encoding of sharing functions [#7822](https://github.com/FreshRSS/FreshRSS/pull/7822)
* SimplePie
	* Fix propagation of HTTP error codes [#7670](https://github.com/FreshRSS/FreshRSS/pull/7670)
	* Fix support for XML feeds with HTML entities [#7689](https://github.com/FreshRSS/FreshRSS/pull/7689), [simplepie#915](https://github.com/simplepie/simplepie/pull/915)
	* Fix feeds encoded in UTF-16LE [#7691](https://github.com/FreshRSS/FreshRSS/pull/7691), [simplepie#916](https://github.com/simplepie/simplepie/pull/916)
	* Various upstream contributions [simplepie#917](https://github.com/simplepie/simplepie/pull/917), [simplepie#924](https://github.com/simplepie/simplepie/pull/924),
		[simplepie#926](https://github.com/simplepie/simplepie/pull/926), [simplepie#932](https://github.com/simplepie/simplepie/pull/932), [simplepie#933](https://github.com/simplepie/simplepie/pull/933)
	* Sync upstream [#7706](https://github.com/FreshRSS/FreshRSS/pull/7706), [FreshRSS/simplepie#45](https://github.com/FreshRSS/simplepie/pull/45), [#7775](https://github.com/FreshRSS/FreshRSS/pull/7775),
		[FreshRSS/simplepie#50](https://github.com/FreshRSS/simplepie/pull/50), [#7824](https://github.com/FreshRSS/FreshRSS/pull/7824), [#7825](https://github.com/FreshRSS/FreshRSS/pull/7825),
	* Fix regex *Backtrack limit was exhausted* in `clean_hash()` [#7813](https://github.com/FreshRSS/FreshRSS/pull/7813), [FreshRSS/simplepie#48](https://github.com/FreshRSS/simplepie/pull/48)
* Deployment
	* Docker default image (Debian 12 Bookworm) updated to PHP 8.2.29 [#7805](https://github.com/FreshRSS/FreshRSS/pull/7805)
	* Docker alternative image updated to Alpine 3.22 with PHP 8.4.11 and Apache 2.4.65 [#7740](https://github.com/FreshRSS/FreshRSS/pull/7740), [#7740](https://github.com/FreshRSS/FreshRSS/pull/7740),
		[#7803](https://github.com/FreshRSS/FreshRSS/pull/7803)
	* Start supporting PHP 8.5+ [#7787](https://github.com/FreshRSS/FreshRSS/pull/7787), [#7826](https://github.com/FreshRSS/FreshRSS/pull/7826)
		* Docker Alpine dev image `:newest` updated to PHP 8.5-alpha and Apache 2.4.65 [#7773](https://github.com/FreshRSS/FreshRSS/pull/7773)
	* Docker: interpolate `FRESHRSS_INSTALL` and `FRESHRSS_USER` variables [#7725](https://github.com/FreshRSS/FreshRSS/pull/7725)
	* Docker: Reduce how much data needs to be chown/chmod’ed on container startup [#7793](https://github.com/FreshRSS/FreshRSS/pull/7793)
	* Test for database PDO typing support during install (relevant for MySQL / MariaDB with obsolete driver) [#7651](https://github.com/FreshRSS/FreshRSS/pull/7651)
* Extensions
	* Add API endpoint for extensions [#7576](https://github.com/FreshRSS/FreshRSS/pull/7576)
	* Expose the reading modes for extensions [#7668](https://github.com/FreshRSS/FreshRSS/pull/7668), [#7688](https://github.com/FreshRSS/FreshRSS/pull/7688)
	* New extension hook `before_login_btn` [#7761](https://github.com/FreshRSS/FreshRSS/pull/7761)
* UI
	* Improve *mark as read* request showing popup due to `onbeforeunload` [#7554](https://github.com/FreshRSS/FreshRSS/pull/7554)
	* Fix lazy-loading for `<video poster="...">` and `<image>` [#7636](https://github.com/FreshRSS/FreshRSS/pull/7636)
	* Avoid styling `<code>` inside of `<pre>` [#7797](https://github.com/FreshRSS/FreshRSS/pull/7797)
	* Improve confirmation logic with `data-auto-leave-validation` [#7785](https://github.com/FreshRSS/FreshRSS/pull/7785)
	* Update `chart.js` to 4.5.0 [#7752](https://github.com/FreshRSS/FreshRSS/pull/7752), [#7816](https://github.com/FreshRSS/FreshRSS/pull/7816)
	* Various UI and style improvements: [#7616](https://github.com/FreshRSS/FreshRSS/pull/7616), [#7811](https://github.com/FreshRSS/FreshRSS/pull/7811)
* I18n
	* Show translation status in README [#7715](https://github.com/FreshRSS/FreshRSS/pull/7715)
	* Improve Indonesian [#7654](https://github.com/FreshRSS/FreshRSS/pull/7654), [#7721](https://github.com/FreshRSS/FreshRSS/pull/7721)
	* Improve Persian [#7795](https://github.com/FreshRSS/FreshRSS/pull/7795)
* Misc.
	* Improve PHP code [#7642](https://github.com/FreshRSS/FreshRSS/pull/7642), [#7665](https://github.com/FreshRSS/FreshRSS/pull/7665), [#7761](https://github.com/FreshRSS/FreshRSS/pull/7761),
		[#7781](https://github.com/FreshRSS/FreshRSS/pull/7781), [#7794](https://github.com/FreshRSS/FreshRSS/pull/7794)
	* Update dev dependencies [#7708](https://github.com/FreshRSS/FreshRSS/pull/7708), [#7709](https://github.com/FreshRSS/FreshRSS/pull/7709), [#7710](https://github.com/FreshRSS/FreshRSS/pull/7710),
		[#7711](https://github.com/FreshRSS/FreshRSS/pull/7711), [#7776](https://github.com/FreshRSS/FreshRSS/pull/7776), [#7777](https://github.com/FreshRSS/FreshRSS/pull/7777)


## 2025-06-02 FreshRSS 1.26.3

* Features
	* Keep sort and order criteria during navigation [#7585](https://github.com/FreshRSS/FreshRSS/pull/7585)
	* Add info about `PDO::ATTR_CLIENT_VERSION` (relevant for MySQL / MariaDB with obsolete driver) [#7591](https://github.com/FreshRSS/FreshRSS/pull/7591)
* Bug fixing
	* Fix SQL request for user labels with custom sort (affecting PostgreSQL) [#7588](https://github.com/FreshRSS/FreshRSS/pull/7588)
	* Fix regression for favicon in GReader and Fever APIs [#7573](https://github.com/FreshRSS/FreshRSS/pull/7573)
	* Fix newest articles (within last second) not shown [#7577](https://github.com/FreshRSS/FreshRSS/pull/7577)
	* Fix duplicate HTTP header for POST [#7556](https://github.com/FreshRSS/FreshRSS/pull/7556)
	* Fix important articles on reader view [#7602](https://github.com/FreshRSS/FreshRSS/pull/7602)
	* Fix remove last share method [#7613](https://github.com/FreshRSS/FreshRSS/pull/7613)
	* Fix API handling of default category [#7610](https://github.com/FreshRSS/FreshRSS/pull/7610)
	* Fix user self-deletion [#7626](https://github.com/FreshRSS/FreshRSS/pull/7626)
	* Move PHP minimum version check [#7560](https://github.com/FreshRSS/FreshRSS/pull/7560)
* Security
	* Fix encoding of themes [#7565](https://github.com/FreshRSS/FreshRSS/pull/7565)
	* Fix `.htaccess.dist` for access to `/scripts/vendor/` [#7598](https://github.com/FreshRSS/FreshRSS/pull/7598)
* SimplePie
	* Strip more HTML deprecated styles attributes: `bgcolor, text, background, link, alink, vlink` [#7606](https://github.com/FreshRSS/FreshRSS/pull/7606)
* UI
	* Implement loading spinner for marking as favourite/read [#7564](https://github.com/FreshRSS/FreshRSS/pull/7564)
	* Provide theme class for CSS [#7559](https://github.com/FreshRSS/FreshRSS/pull/7559)
* Deployment
	* Use HTTP `Cache-Control: immutable` for some files [#7552](https://github.com/FreshRSS/FreshRSS/pull/7552)
	* Drop Apache 2.2 (only support Apache 2.4+) [#7561](https://github.com/FreshRSS/FreshRSS/pull/7561)
* I18n
	* Improve Indonesian [#7622](https://github.com/FreshRSS/FreshRSS/pull/7622)
	* Improve Polish [#7587](https://github.com/FreshRSS/FreshRSS/pull/7587)
* Misc.
	* Update to PHPMailer 6.10.0 [#7542](https://github.com/FreshRSS/FreshRSS/pull/7542)
	* Update dev dependencies [#7630](https://github.com/FreshRSS/FreshRSS/pull/7630), [#7631](https://github.com/FreshRSS/FreshRSS/pull/7631), [#7632](https://github.com/FreshRSS/FreshRSS/pull/7632)
		[#7633](https://github.com/FreshRSS/FreshRSS/pull/7633), [#7634](https://github.com/FreshRSS/FreshRSS/pull/7634), [#7635](https://github.com/FreshRSS/FreshRSS/pull/7635)


## 2025-05-03 FreshRSS 1.26.2

* Features
	* Implement JSON string concatenation with & operator [#7414](https://github.com/FreshRSS/FreshRSS/pull/7414)
	* Support multiple JSON fragments in HTML+XPath+JSON mode [#7369](https://github.com/FreshRSS/FreshRSS/pull/7369)
* Bug fixing
	* Fix escaping of tag search [#7468](https://github.com/FreshRSS/FreshRSS/pull/7468)
	* Fix CLI parsing of Boolean flags [#7430](https://github.com/FreshRSS/FreshRSS/pull/7430)
	* Fix API for labels with slash [#7437](https://github.com/FreshRSS/FreshRSS/pull/7437)
* SimplePie
	* Fix support for feeds with XML preamble + DTD [#7515](https://github.com/FreshRSS/FreshRSS/pull/7515), [simplepie#914](https://github.com/simplepie/simplepie/pull/914)
	* Merged upstream [#7434](https://github.com/FreshRSS/FreshRSS/pull/7434)
		* Upstream fix [simplepie#912](https://github.com/simplepie/simplepie/pull/912)
* Security
	* Disallow `<iframe srcdoc="">` [#7494](https://github.com/FreshRSS/FreshRSS/pull/7494), [CVE-2025-32015](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-wgrq-mcwc-8f8v)
	* Disallow `<button formaction="">` [#7506](https://github.com/FreshRSS/FreshRSS/pull/7506)
	* Improve favicons hash to avoid favicon pollution [#7505](https://github.com/FreshRSS/FreshRSS/pull/7505), [CVE-2025-46339](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-8f79-3q3w-43c4)
	* Add `Content-Security-Policy` HTTP headers to favicons [#7471](https://github.com/FreshRSS/FreshRSS/pull/7471), [CVE-2025-31136](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-f6r4-jrvc-cfmr)
	* Web scraping forbid security HTTP headers in cURL [#7496](https://github.com/FreshRSS/FreshRSS/pull/7496), [CVE-2025-46341](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-w3m8-wcf4-h8vm)
	* Add some HTTP headers `Referrer-Policy: same-origin` [#6303](https://github.com/FreshRSS/FreshRSS/pull/6303), [#7478](https://github.com/FreshRSS/FreshRSS/pull/7478)
	* Use HTTP POST for logout [#7489](https://github.com/FreshRSS/FreshRSS/pull/7489), [CVE-2025-31482](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-vpmc-3fv2-jmgp)
	* Make update URL read-only [#7477](https://github.com/FreshRSS/FreshRSS/pull/7477)
	* Fix for extensions: Restrict valid paths in `ext.php` [#7479](https://github.com/FreshRSS/FreshRSS/pull/7479), [CVE-2025-31134](https://github.com/FreshRSS/FreshRSS/security/advisories/GHSA-jjm2-4hf7-9x65)
	* Fix for extensions: Secure serving of user files [#7495](https://github.com/FreshRSS/FreshRSS/pull/7495)
* Extensions
	* Fix file serving for symlinked extensions [#7545](https://github.com/FreshRSS/FreshRSS/pull/7545)
	* Catch extension exceptions in override [#7475](https://github.com/FreshRSS/FreshRSS/pull/7475)
	* JavaScript: new event to detect context loaded [#7452](https://github.com/FreshRSS/FreshRSS/pull/7452)
* Deployment
	* Apache: add check for `mod_filter` to ensure that `AddOutputFilterByType` works [#7419](https://github.com/FreshRSS/FreshRSS/pull/7419)
* UI
	* Accessibility: Add `:focus` style to some dropdown menus [#7491](https://github.com/FreshRSS/FreshRSS/pull/7491)
	* New size option for the *Mark as read* button [#7314](https://github.com/FreshRSS/FreshRSS/pull/7314)
	* Update `bcrypt.js` from 2.4.4 to 3.0.2 [#7449](https://github.com/FreshRSS/FreshRSS/pull/7449)
	* Various UI and style improvements: [#7168](https://github.com/FreshRSS/FreshRSS/pull/7168), [#7526](https://github.com/FreshRSS/FreshRSS/pull/7526)
* I18n
	* Rework credits [#7426](https://github.com/FreshRSS/FreshRSS/pull/7426)
	* Improve French [#7432](https://github.com/FreshRSS/FreshRSS/pull/7432)
	* Improve Italian [#7540](https://github.com/FreshRSS/FreshRSS/pull/7540)
	* Improve Polish [#7508](https://github.com/FreshRSS/FreshRSS/pull/7508)
	* Improve Turkish [#7442](https://github.com/FreshRSS/FreshRSS/pull/7442)
* Misc.
	* Improve PHP code [#7431](https://github.com/FreshRSS/FreshRSS/pull/7431), [#7488](https://github.com/FreshRSS/FreshRSS/pull/7488), [#7534](https://github.com/FreshRSS/FreshRSS/pull/7534)
	* Update dev dependencies [#7480](https://github.com/FreshRSS/FreshRSS/pull/7480), [#7482](https://github.com/FreshRSS/FreshRSS/pull/7482), [#7483](https://github.com/FreshRSS/FreshRSS/pull/7483),
		[#7484](https://github.com/FreshRSS/FreshRSS/pull/7484), [#7485](https://github.com/FreshRSS/FreshRSS/pull/7485), [#7486](https://github.com/FreshRSS/FreshRSS/pull/7486),
		[#7487](https://github.com/FreshRSS/FreshRSS/pull/7487), [#7533](https://github.com/FreshRSS/FreshRSS/pull/7533), [#7535](https://github.com/FreshRSS/FreshRSS/pull/7535),
		[#7536](https://github.com/FreshRSS/FreshRSS/pull/7536), [#7537](https://github.com/FreshRSS/FreshRSS/pull/7537), [#7538](https://github.com/FreshRSS/FreshRSS/pull/7538)


## 2025-03-13 FreshRSS 1.26.1

* Features
	* Add cURL version to page about system information [#7409](https://github.com/FreshRSS/FreshRSS/pull/7409)
* Bug fixing
	* Fix regression with cURL HTTP headers breaking conditional HTTP requests [#7403](https://github.com/FreshRSS/FreshRSS/pull/7403), [FreshRSS/simplepie#33](https://github.com/FreshRSS/simplepie/pull/33)
	* Fix regression with saving states of user queries [#7400](https://github.com/FreshRSS/FreshRSS/pull/7400)
	* Fix regression with dynamic OPML [#7394](https://github.com/FreshRSS/FreshRSS/pull/7394)
	* Fix update of the user’s last activity on login action [#7406](https://github.com/FreshRSS/FreshRSS/pull/7406)
	* Fix setting category option *Maximum number of articles to keep per feed* [#7416](https://github.com/FreshRSS/FreshRSS/pull/7416)
	* Fix priority field when processing a new feed from an extension [#7354](https://github.com/FreshRSS/FreshRSS/pull/7354)
* Deployment
	* Fix regression with 64-bit timestamps on 32-bit platforms [#7375](https://github.com/FreshRSS/FreshRSS/pull/7375)
	* Fix back-compatibility with cURL 7.51 (we require cURL 7.52+ for `CURLPROXY_HTTPS`) [#7409](https://github.com/FreshRSS/FreshRSS/pull/7409)
* UI
	* Use case-insensitive sort for categories [#7402](https://github.com/FreshRSS/FreshRSS/pull/7402)
	* Improve dark mode of *Origine* theme [#7413](https://github.com/FreshRSS/FreshRSS/pull/7413)
	* Added API password indicator [#7340](https://github.com/FreshRSS/FreshRSS/pull/7340)
* I18n
	* Fix (es, fa, sk): do not translate XPath code [#7404](https://github.com/FreshRSS/FreshRSS/pull/7404)
	* Fix date bug in Finish [#7423](https://github.com/FreshRSS/FreshRSS/pull/7423)
	* Add Portuguese from Portugal [#7329](https://github.com/FreshRSS/FreshRSS/pull/7329)
	* Improve Hungarian [#7391](https://github.com/FreshRSS/FreshRSS/pull/7391)
* Misc.
	* Improve PHP code [#7339](https://github.com/FreshRSS/FreshRSS/pull/7339)
	* Update dev dependencies [#7386](https://github.com/FreshRSS/FreshRSS/pull/7386), [#7387](https://github.com/FreshRSS/FreshRSS/pull/7387), [#7388](https://github.com/FreshRSS/FreshRSS/pull/7388)


## 2025-02-23 FreshRSS 1.26.0

* Features
	* Add order-by options to sort articles by received date (existing, default), publication date, title, link, random [#7149](https://github.com/FreshRSS/FreshRSS/pull/7149)
	* Allow searching in all feeds, also feeds only visible at category level with `&get=A`, and also those archived with `&get=Z` [#7144](https://github.com/FreshRSS/FreshRSS/pull/7144)
		* UI accessible from user-query view
	* Add search operator `intext:` [#7228](https://github.com/FreshRSS/FreshRSS/pull/7228)
	* New shortcuts for adding user labels to articles [#7274](https://github.com/FreshRSS/FreshRSS/pull/7274)
	* New *About* page with system information [#7161](https://github.com/FreshRSS/FreshRSS/pull/7161)
* Bug fixing
	* Fix regression denying access to app manifest [#7158](https://github.com/FreshRSS/FreshRSS/pull/7158)
	* Fix unwanted feed description updates [#7269](https://github.com/FreshRSS/FreshRSS/pull/7269)
	* Ensure no PHP buffer for SQLite download (some setups would first put the file in memory) [#7230](https://github.com/FreshRSS/FreshRSS/pull/7230)
	* Fix XML encoding regression in HTML+XPath mode [#7345](https://github.com/FreshRSS/FreshRSS/pull/7345)
	* Improve cURL proxy options and fix some constants [#7231](https://github.com/FreshRSS/FreshRSS/pull/7231)
	* Fix UI of global view unread articles counter [#7247](https://github.com/FreshRSS/FreshRSS/pull/7247)
	* Hide base theme in carrousel [#7234](https://github.com/FreshRSS/FreshRSS/pull/7234)
* Deployment
	* Require cURL 7.52.0+ [#7231](https://github.com/FreshRSS/FreshRSS/pull/7231)
	* Reduce superfluous Docker builds [#7137](https://github.com/FreshRSS/FreshRSS/pull/7137)
	* Docker default image (Debian 12 Bookworm) updated to PHP 8.2.26 and Apache 2.4.62
	* Docker alternative image (Alpine 3.21) updated to PHP 8.3.16
* UI
	* Add footer icons to reader view [#7133](https://github.com/FreshRSS/FreshRSS/pull/7133)
	* Remove local reference to font *Open Sans* to avoid bugs with some local versions [#7215](https://github.com/FreshRSS/FreshRSS/pull/7215)
	* Improve stats page layout [#7243](https://github.com/FreshRSS/FreshRSS/pull/7243)
	* Smaller *mark as read* button in mobile view [#5220](https://github.com/FreshRSS/FreshRSS/pull/5220)
	* Add CSS class to various types of notifications to allow custom styling [#7287](https://github.com/FreshRSS/FreshRSS/pull/7287)
	* Various UI and style improvements: [#7162](https://github.com/FreshRSS/FreshRSS/pull/7162), [#7268](https://github.com/FreshRSS/FreshRSS/pull/7268)
Security
	* Better authorization label for OIDC in the UI [#7264](https://github.com/FreshRSS/FreshRSS/pull/7264)
	* Allow comments in `force-https.txt` [#7259](https://github.com/FreshRSS/FreshRSS/pull/7259)
* I18n:
	* Improve German [#7177](https://github.com/FreshRSS/FreshRSS/pull/7177), [#7275](https://github.com/FreshRSS/FreshRSS/pull/7275), [#7278](https://github.com/FreshRSS/FreshRSS/pull/7278)
	* Improve Japanese [#7187](https://github.com/FreshRSS/FreshRSS/pull/7187), [#7195](https://github.com/FreshRSS/FreshRSS/pull/7195), [#7332](https://github.com/FreshRSS/FreshRSS/pull/7332)
* Misc.
	* Improve PHP code [#7191](https://github.com/FreshRSS/FreshRSS/pull/7191), [#7204](https://github.com/FreshRSS/FreshRSS/pull/7204)
		* Upgrade to PHPStan 2 [#7131](https://github.com/FreshRSS/FreshRSS/pull/7131), [#7164](https://github.com/FreshRSS/FreshRSS/pull/7164), [#7224](https://github.com/FreshRSS/FreshRSS/pull/7224),
		[#7270](https://github.com/FreshRSS/FreshRSS/pull/7270), [#7281](https://github.com/FreshRSS/FreshRSS/pull/7281), [#7282](https://github.com/FreshRSS/FreshRSS/pull/7282)
	* Update to CssXPath 1.3.0 (no change) [#7211](https://github.com/FreshRSS/FreshRSS/pull/7211)
	* Update dev dependencies [#7165](https://github.com/FreshRSS/FreshRSS/pull/7165), [#7166](https://github.com/FreshRSS/FreshRSS/pull/7166), [#7167](https://github.com/FreshRSS/FreshRSS/pull/7167),
		[#7279](https://github.com/FreshRSS/FreshRSS/pull/7279), [#7280](https://github.com/FreshRSS/FreshRSS/pull/7280), [#7283](https://github.com/FreshRSS/FreshRSS/pull/7283),
		[#7284](https://github.com/FreshRSS/FreshRSS/pull/7284), [#7285](https://github.com/FreshRSS/FreshRSS/pull/7285), [#7347](https://github.com/FreshRSS/FreshRSS/pull/7347)
	* Update GitHub Actions to Ubuntu 24.04 [#7207](https://github.com/FreshRSS/FreshRSS/pull/7207)


## 2024-12-23 FreshRSS 1.25.0

* Features
	* Add support for [regex search (regular expressions)](https://freshrss.github.io/FreshRSS/en/users/10_filter.html#regex) [#6706](https://github.com/FreshRSS/FreshRSS/pull/6706), [#6926](https://github.com/FreshRSS/FreshRSS/pull/6926)
		* ⚠️ Advanced regex syntax for searches depends on the database used (SQLite, PostgreSQL, MariaDB, MySQL),
		but FreshRSS filter actions such as auto-mark-as-read and auto-favourite always use [PHP PCRE2 syntax](https://www.php.net/regexp.introduction).
	* Allow dynamic search operator in user queries, like `search:UserQueryA date:P1d` [#6851](https://github.com/FreshRSS/FreshRSS/pull/6851)
	* New feed mode *HTML+XPath+JSON dot notation* (JSON in HTML) [#6888](https://github.com/FreshRSS/FreshRSS/pull/6888)
	* Better HTTP compliance with support for HTTP response headers `Cache-Control: max-age` and `Expires` [#6812](https://github.com/FreshRSS/FreshRSS/pull/6812), [FreshRSS/simplepie#26](https://github.com/FreshRSS/simplepie/pull/26)
	* Support custom HTTP request headers per feed (e.g. for `Authorization`) [#6820](https://github.com/FreshRSS/FreshRSS/pull/6820)
	* New unicity policies and heuristic for feeds with bad article IDs [#4487](https://github.com/FreshRSS/FreshRSS/pull/4487), [#6900](https://github.com/FreshRSS/FreshRSS/pull/6900)
	* Fallback to GUID if article link is empty [#7051](https://github.com/FreshRSS/FreshRSS/pull/7051)
	* New option to automatically mark new articles as read if an identical title already exists in the same category [#6922](https://github.com/FreshRSS/FreshRSS/pull/6922)
	* New reading view option to display unread articles + favourites [#7088](https://github.com/FreshRSS/FreshRSS/pull/7088)
		* And corresponding new filter state `&state=96` (no UI button yet)
	* Add ability to remove content from articles with CSS selectors, also when not using full content [#6786](https://github.com/FreshRSS/FreshRSS/pull/6786), [#6807](https://github.com/FreshRSS/FreshRSS/pull/6807)
	* Update `phpgt/cssxpath` library with improved CSS selectors [#6618](https://github.com/FreshRSS/FreshRSS/pull/6618)
		* Support for `:last-child`, `:first-of-type`, `:last-of-type`, `^=`, `|=`
	* New condition option to selectively retrieve full content of articles
		[#33fd07f6f26310d4806077cc87bcdf9b8b940e35](https://github.com/FreshRSS/FreshRSS/commit/33fd07f6f26310d4806077cc87bcdf9b8b940e35), [#7082](https://github.com/FreshRSS/FreshRSS/pull/7082)
	* Allow parentheses in quoted search [#7055](https://github.com/FreshRSS/FreshRSS/pull/7055)
	* New UI feature to download a user’ SQLite database or a database SQLite export (to be produced by CLI) [#6931](https://github.com/FreshRSS/FreshRSS/pull/6931)
	* New button to delete errored feeds from a category [#7030](https://github.com/FreshRSS/FreshRSS/pull/7030)
	* Better import of Inoreader user labels [#6791](https://github.com/FreshRSS/FreshRSS/pull/6791)
	* Rebuild feed favicon on cache clear [#6961](https://github.com/FreshRSS/FreshRSS/pull/6961)
	* New sharing with Bluesky [#7116](https://github.com/FreshRSS/FreshRSS/pull/7116)
	* New sharing with Telegram [#6838](https://github.com/FreshRSS/FreshRSS/pull/6838)
* Bug fixing
	* Fix searches with a parenthesis before an operator like `("a b")` or `(!c)` [#6818](https://github.com/FreshRSS/FreshRSS/pull/6818)
	* Fix auto-read tags [#6790](https://github.com/FreshRSS/FreshRSS/pull/6790)
	* Fix CSS selector for removing elements [#7037](https://github.com/FreshRSS/FreshRSS/pull/7037), [#7073](https://github.com/FreshRSS/FreshRSS/pull/7073),
		[#7081](https://github.com/FreshRSS/FreshRSS/pull/7081), [#7091](https://github.com/FreshRSS/FreshRSS/pull/7091), [#7083](https://github.com/FreshRSS/FreshRSS/pull/7083)
	* Fix redirection error after creating a new user [#6995](https://github.com/FreshRSS/FreshRSS/pull/6995)
	* Fix favicon error in case of wrong URL [#6899](https://github.com/FreshRSS/FreshRSS/pull/6899)
	* Use cURL to fetch extensions list (allows e.g. IPv6) [#6767](https://github.com/FreshRSS/FreshRSS/pull/6767)
	* Fix XML encoding in cURL options [#6821](https://github.com/FreshRSS/FreshRSS/pull/6821)
	* Fix initial UI scroll for some browsers [#7059](https://github.com/FreshRSS/FreshRSS/pull/7059)
	* Fix menu for article tags in some cases [#6990](https://github.com/FreshRSS/FreshRSS/pull/6990)
	* Fix share menu shortcut [#6825](https://github.com/FreshRSS/FreshRSS/pull/6825)
	* Fix HTML regex pattern during install for compatibility with `v` mode [#7009](https://github.com/FreshRSS/FreshRSS/pull/7009)
	* More robust creation of user data folder [#7000](https://github.com/FreshRSS/FreshRSS/pull/7000)
* API
	* Fix API for categories and labels containing a `+` [#7033](https://github.com/FreshRSS/FreshRSS/pull/7033)
		* Compatibility with FocusReader
	* Supported by [Capy Reader](https://github.com/jocmp/capyreader) (Android, open source) [capyreader#492](https://github.com/jocmp/capyreader/discussions/492)
	* Improved UI for API [#7048](https://github.com/FreshRSS/FreshRSS/pull/7048)
	* Allow adding multiple feeds to a category via API [#7017](https://github.com/FreshRSS/FreshRSS/pull/7017)
	* API support edit multiple tags [#7060](https://github.com/FreshRSS/FreshRSS/pull/7060)
	* API return all categories also those without any feed [#7020](https://github.com/FreshRSS/FreshRSS/pull/7020)
* Compatibility
	* 💥 Require PHP 8.1+ (drop PHP 7.4) [#6711](https://github.com/FreshRSS/FreshRSS/pull/6711)
	* Improved support of PHP 8.4+ [#6618](https://github.com/FreshRSS/FreshRSS/pull/6618), [PhpGt/CssXPath#227](https://github.com/PhpGt/CssXPath/pull/227),
		[#6781](https://github.com/FreshRSS/FreshRSS/pull/6781), [#4374](https://github.com/FreshRSS/FreshRSS/pull/4374)
	* 💥 Require PostgreSQL 10+ (drop PostgreSQL 9.5) [#6705](https://github.com/FreshRSS/FreshRSS/pull/6705)
	* 💥 Require MariaDB 10.0.5+ (drop MariaDB 5.5) [#6706](https://github.com/FreshRSS/FreshRSS/pull/6706)
	* 💥 Require MySQL 8+ (drop MySQL 5.5.3) [#6706](https://github.com/FreshRSS/FreshRSS/pull/6706)
* Deployment
	* Docker: dev image `freshrss/freshrss:oldest` updated to Alpine 3.16 with PHP 8.1.22 and Apache 2.4.59 [#6711](https://github.com/FreshRSS/FreshRSS/pull/6711)
	* Docker alternative image updated to Alpine 3.21 with PHP 8.3.14 and Apache 2.4.62 [#5383](https://github.com/FreshRSS/FreshRSS/pull/5383)
	* Update Dockerfiles to newer key-value format [#6819](https://github.com/FreshRSS/FreshRSS/pull/6819)
	* Docker minor improvement of entrypoint [#6827](https://github.com/FreshRSS/FreshRSS/pull/6827)
* SimplePie
	* Refactor [our embedding](lib/README.md) of SimplePie [#4374](https://github.com/FreshRSS/FreshRSS/pull/4374)
		* Our fork is maintained in its [own repository](https://github.com/FreshRSS/simplepie/tree/freshrss).
	* Remove HTTP `Referer` [#6822](https://github.com/FreshRSS/FreshRSS/pull/6822), [FreshRSS/simplepie#27](https://github.com/FreshRSS/simplepie/pull/27)
		* If some sites require it, add `Referer: https://example.net/` to the custom HTTP headers of the feed [#6820](https://github.com/FreshRSS/FreshRSS/pull/6820)
	* Upstream fixes [simplepie#878](https://github.com/simplepie/simplepie/pull/878), [simplepie#883](https://github.com/simplepie/simplepie/pull/883)
	* Sync upstream [#6840](https://github.com/FreshRSS/FreshRSS/pull/6840), [#7067](https://github.com/FreshRSS/FreshRSS/pull/7067)
* Security
	* Apache protect more non-public folders and files [#6881](https://github.com/FreshRSS/FreshRSS/pull/6881), [#6893](https://github.com/FreshRSS/FreshRSS/pull/6893), [#7008](https://github.com/FreshRSS/FreshRSS/pull/7008)
	* Add privacy settings on extension list retrieval [#4603](https://github.com/FreshRSS/FreshRSS/pull/4603), [#7132](https://github.com/FreshRSS/FreshRSS/pull/7132)
	* Fix login in unsafe mode when using a password with special XML characters [#6797](https://github.com/FreshRSS/FreshRSS/pull/6797)
	* Fix login in e.g. Brave browser by avoiding synchronous XHR [#7023](https://github.com/FreshRSS/FreshRSS/pull/7023)
	* Fix invalid login message [#7066](https://github.com/FreshRSS/FreshRSS/pull/7066)
	* Modernise `windows.open noopener` (to avoid flash of white page in dark mode) [#7077](https://github.com/FreshRSS/FreshRSS/pull/7077), [#7089](https://github.com/FreshRSS/FreshRSS/pull/7089)
* UI
	* Searchable *My Labels* field [#6753](https://github.com/FreshRSS/FreshRSS/pull/6753)
	* Add subscription management button to reading view [#6946](https://github.com/FreshRSS/FreshRSS/pull/6946)
	* New option for showing label menu in article row [#6984](https://github.com/FreshRSS/FreshRSS/pull/6984)
	* Move to next unread label on mark as read [#6886](https://github.com/FreshRSS/FreshRSS/pull/6886)
	* Improved article footer for small / mobile screens [#7031](https://github.com/FreshRSS/FreshRSS/pull/7031)
	* Improve Web accessibility: fix `aria-hidden` bug, and use HTML5 `hidden` [#6910](https://github.com/FreshRSS/FreshRSS/pull/6910)
	* Default styles for `<pre>` and `<code>` [#6770](https://github.com/FreshRSS/FreshRSS/pull/6770)
	* Refactor the sharing menu to use a `<template>` instead of duplicated HTML code [#6751](https://github.com/FreshRSS/FreshRSS/pull/6751), [#7113](https://github.com/FreshRSS/FreshRSS/pull/7113)
	* Refactor the label menu to use a `<template>` [#6864](https://github.com/FreshRSS/FreshRSS/pull/6864)
	* Rework UI for authors [#7054](https://github.com/FreshRSS/FreshRSS/pull/7054)
		* Avoid Unicode escape of authors in HTML UI [#7056](https://github.com/FreshRSS/FreshRSS/pull/7056)
	* Improved subscription management page [#6816](https://github.com/FreshRSS/FreshRSS/pull/6816)
	* Improve user query management page [#7062](https://github.com/FreshRSS/FreshRSS/pull/7062)
	* Restore JavaScript form validation compatibility with Web browsers using older engines (SeaMonkey) [#6777](https://github.com/FreshRSS/FreshRSS/pull/6777)
	* Reorganise some options [#6920](https://github.com/FreshRSS/FreshRSS/pull/6920)
	* New shortcut `?` to show shortcut page and help [#6981](https://github.com/FreshRSS/FreshRSS/pull/6981)
	* Use of consistent colours in statistics [#7090](https://github.com/FreshRSS/FreshRSS/pull/7090)
	* Various UI and style improvements [#6959](https://github.com/FreshRSS/FreshRSS/pull/6959)
* Extensions
	* New extension hook `simplepie_after_init` [#7007](https://github.com/FreshRSS/FreshRSS/pull/7007)
* I18n
	* Add Finnish [#6954](https://github.com/FreshRSS/FreshRSS/pull/6954)
	* Improve English [#7049](https://github.com/FreshRSS/FreshRSS/pull/7049), [#7053](https://github.com/FreshRSS/FreshRSS/pull/7053)
	* Improve German [#6847](https://github.com/FreshRSS/FreshRSS/pull/6847), [#7068](https://github.com/FreshRSS/FreshRSS/pull/7068), [#7128](https://github.com/FreshRSS/FreshRSS/pull/7128)
	* Improve Italian [#6872](https://github.com/FreshRSS/FreshRSS/pull/6872), [#7069](https://github.com/FreshRSS/FreshRSS/pull/7069), [#7086](https://github.com/FreshRSS/FreshRSS/pull/7086)
	* Improve Spanish [#6894](https://github.com/FreshRSS/FreshRSS/pull/6894), [#6908](https://github.com/FreshRSS/FreshRSS/pull/6908)
	* Improve Turkish [#6960](https://github.com/FreshRSS/FreshRSS/pull/6960)
* Misc.
	* Better cache name for JSON feeds [#6768](https://github.com/FreshRSS/FreshRSS/pull/6768)
	* Fix inversed encoding logic in `Minz_Request::paramArray()` [#6800](https://github.com/FreshRSS/FreshRSS/pull/6800)
	* Pass PHPStan `booleansInConditions` [#6793](https://github.com/FreshRSS/FreshRSS/pull/6793)
	* Rename PHPStan configuration file to `phpstan.dist.neon` to allow custom configuration in `phpstan.neon` [#6892](https://github.com/FreshRSS/FreshRSS/pull/6892)
	* Code improvements [#6800](https://github.com/FreshRSS/FreshRSS/pull/6800), [#6809](https://github.com/FreshRSS/FreshRSS/pull/6809), [#6983](https://github.com/FreshRSS/FreshRSS/pull/6983)
	* Makefile improvements [#6913](https://github.com/FreshRSS/FreshRSS/pull/6913)
	* Fix PHPCS `ControlSignature` [#6896](https://github.com/FreshRSS/FreshRSS/pull/6896)
	* Update *PHPMailer* [#6968](https://github.com/FreshRSS/FreshRSS/pull/6968), [#7046](https://github.com/FreshRSS/FreshRSS/pull/7046)
	* Code updates to PHP 8.1 syntax [#6748](https://github.com/FreshRSS/FreshRSS/pull/6748)
	* Update dev dependencies [#6780](https://github.com/FreshRSS/FreshRSS/pull/6780), [#6964](https://github.com/FreshRSS/FreshRSS/pull/6964), , [#6965](https://github.com/FreshRSS/FreshRSS/pull/6965),
		[#6966](https://github.com/FreshRSS/FreshRSS/pull/6966), [#6967](https://github.com/FreshRSS/FreshRSS/pull/6967), [#6970](https://github.com/FreshRSS/FreshRSS/pull/6970),
		[#7042](https://github.com/FreshRSS/FreshRSS/pull/7042), [#7043](https://github.com/FreshRSS/FreshRSS/pull/7043), [#7044](https://github.com/FreshRSS/FreshRSS/pull/7044),
		[#7045](https://github.com/FreshRSS/FreshRSS/pull/7045), [#7047](https://github.com/FreshRSS/FreshRSS/pull/7047), [#7052](https://github.com/FreshRSS/FreshRSS/pull/7052)


## 2024-09-06 FreshRSS 1.24.3

* Bug fixing
	* Fix mark-as-read from user query [#6738](https://github.com/FreshRSS/FreshRSS/pull/6738)
	* Fix regression for shortcut to move between categories [#6741](https://github.com/FreshRSS/FreshRSS/pull/6741)
	* Fix feed title option [#6771](https://github.com/FreshRSS/FreshRSS/pull/6771)
	* Fix XPath for HTML documents with broken root (used by CSS selectors to fetch full content) [#6774](https://github.com/FreshRSS/FreshRSS/pull/6774)
	* Fix UI regression in Mapco/Ansum themes [#6740](https://github.com/FreshRSS/FreshRSS/pull/6740)
	* Fix minor style bug with some themes [#6746](https://github.com/FreshRSS/FreshRSS/pull/6746)
	* Fix export of OPML information for date format of JSON and HTML+XPath feeds [#6779](https://github.com/FreshRSS/FreshRSS/pull/6779)
* Security
	* OpenID Connect better definition of session parameters [#6730](https://github.com/FreshRSS/FreshRSS/pull/6730)
* Compatibility
	* Last version supporting PHP 7.4
* Misc.
	* Use charset for JSON requests from the UI [#6710](https://github.com/FreshRSS/FreshRSS/pull/6710)
	* Use `.html` extension for the local cache of full content pages instead of `.spc` [#6724](https://github.com/FreshRSS/FreshRSS/pull/6724)
	* Update dev dependencies [#6739](https://github.com/FreshRSS/FreshRSS/pull/6739), [#6758](https://github.com/FreshRSS/FreshRSS/pull/6758),
		[#6759](https://github.com/FreshRSS/FreshRSS/pull/6759), [#6760](https://github.com/FreshRSS/FreshRSS/pull/6760)


## 2024-08-23 FreshRSS 1.24.2

* Features
	* New global option to automatically add articles to favourites [#6648](https://github.com/FreshRSS/FreshRSS/pull/6648)
	* New possibility to share a user query in JSON GReader format [#6655](https://github.com/FreshRSS/FreshRSS/pull/6655)
	* New fields image and description for user query share [#6541](https://github.com/FreshRSS/FreshRSS/pull/6541)
	* Show article first words when an article title is empty [#6240](https://github.com/FreshRSS/FreshRSS/pull/6240)
	* New option to share articles from the article title line [#6395](https://github.com/FreshRSS/FreshRSS/pull/6395)
	* Improve JSON Dot Notation module to access more string-friendly types [#6631](https://github.com/FreshRSS/FreshRSS/pull/6631)
	* Improve detection of image types for enclosures not providing a type [#6653](https://github.com/FreshRSS/FreshRSS/pull/6653)
	* Add sharing to [archive.is](https://archive.is/) [#6650](https://github.com/FreshRSS/FreshRSS/pull/6650)
* Security
	* Force log out of users when they are disabled [#6612](https://github.com/FreshRSS/FreshRSS/pull/6612)
	* Increase default values for OpenID Connect `OIDCSessionMaxDuration` and `OIDCSessionInactivityTimeout` [#6642](https://github.com/FreshRSS/FreshRSS/pull/6642)
	* Add default API CORS HTTP headers to shareable user queries [#6659](https://github.com/FreshRSS/FreshRSS/pull/6659)
* Bug fixing
	* Fix parentheses for complex `OR` Boolean search expressions [#6672](https://github.com/FreshRSS/FreshRSS/pull/6672)
	* Fix *keep max unread* [#6632](https://github.com/FreshRSS/FreshRSS/pull/6632)
	* Fix regression in *mark as read upon gone* [#6663](https://github.com/FreshRSS/FreshRSS/pull/6663)
	* Fix regression on *mark duplicate titles as read* for modified articles [#6664](https://github.com/FreshRSS/FreshRSS/pull/6664)
	* Fix regression for Fever API, remove dependency to Exif extension [#6624](https://github.com/FreshRSS/FreshRSS/pull/6624)
	* Fix muted feeds for WebSub [#6671](https://github.com/FreshRSS/FreshRSS/pull/6671)
	* Fix performance / deadlock of PostgreSQL and MySQL / MariaDB during schema updates [#6692](https://github.com/FreshRSS/FreshRSS/pull/6692)
	* Fix HTTP cache of main page (regression since 1.18.0) [#6719](https://github.com/FreshRSS/FreshRSS/pull/6719)
	* Fix HTTP cache of shareable user queries [#6718](https://github.com/FreshRSS/FreshRSS/pull/6718)
	* Fix HTTP cache for feeds with modified `Last-Modified` when content is not modified [#6723](https://github.com/FreshRSS/FreshRSS/pull/6723)
* Extensions
	* Add core extensions, shipped by default: UserCSS and UserJS [#6267](https://github.com/FreshRSS/FreshRSS/pull/6267)
		* Replaces CustomCSS and CustomCS extensions
	* Strong type array parameter helper [#6661](https://github.com/FreshRSS/FreshRSS/pull/6661)
* CLI
	* Add quiet option to `cli/db-backup.php` [#6593](https://github.com/FreshRSS/FreshRSS/pull/6593)
* Compatibility
	* Initial support for PHP 8.4+ [#6615](https://github.com/FreshRSS/FreshRSS/pull/6615)
		* With upstream contributions [php/php-src#14873](https://github.com/php/php-src/issues/14873), [PhpGt/CssXPath#227](https://github.com/PhpGt/CssXPath/pull/227)
	* Fix SQLite on FreeBSD due to DQS [#6701](https://github.com/FreshRSS/FreshRSS/pull/6701), [#6702](https://github.com/FreshRSS/FreshRSS/pull/6702)
* Deployment
	* Docker default image (Debian 12 Bookworm) updated to PHP 8.2.20 and Apache 2.4.61
	* Docker alternative image updated to Alpine 3.20 with PHP 8.3.10 and Apache 2.4.62 [#5383](https://github.com/FreshRSS/FreshRSS/pull/5383)
	* Docker: Alpine dev image `freshrss/freshrss:newest` updated to PHP 8.4.0beta3 and Apache 2.4.62 [#5764](https://github.com/FreshRSS/FreshRSS/pull/5764)
* UI
	* Default dark mode to auto [#5582](https://github.com/FreshRSS/FreshRSS/pull/5582)
	* New option to control action icons position in reading view [#6297](https://github.com/FreshRSS/FreshRSS/pull/6297)
	* Sticky buttons at the bottom of settings [#6304](https://github.com/FreshRSS/FreshRSS/pull/6304)
	* Various UI and style improvements [#6446](https://github.com/FreshRSS/FreshRSS/pull/6446), [#6485](https://github.com/FreshRSS/FreshRSS/pull/6485),
		[#6651](https://github.com/FreshRSS/FreshRSS/pull/6651)
* I18n
	* Czech: use correct ISO 639-1 code `cs` (and not `cz`, which is the country) [#6514](https://github.com/FreshRSS/FreshRSS/pull/6514)
	* Improve Japanese [#6564](https://github.com/FreshRSS/FreshRSS/pull/6564)
	* Improve Spanish [#6634](https://github.com/FreshRSS/FreshRSS/pull/6634)
	* Improve Traditional Chinese [#6691](https://github.com/FreshRSS/FreshRSS/pull/6691)
* Misc.
	* Pass PHPStan [Level 9](https://phpstan.org/user-guide/rule-levels) [#6544](https://github.com/FreshRSS/FreshRSS/pull/6544)
	* Migrate to ESLint 9 [#6685](https://github.com/FreshRSS/FreshRSS/pull/6685)
	* Minor update of PHPCS whitespace / formatting rules [#6666](https://github.com/FreshRSS/FreshRSS/pull/6666)
	* Markdownlint no-trailing-spaces [#6668](https://github.com/FreshRSS/FreshRSS/pull/6668)
	* Removed sharing with Blogotext [#6225](https://github.com/FreshRSS/FreshRSS/pull/6225)
	* Code improvements [#6043](https://github.com/FreshRSS/FreshRSS/pull/6043)
	* Update dev dependencies [#6606](https://github.com/FreshRSS/FreshRSS/pull/6606), [#6614](https://github.com/FreshRSS/FreshRSS/pull/6614),
		[#6679](https://github.com/FreshRSS/FreshRSS/pull/6679), [#6681](https://github.com/FreshRSS/FreshRSS/pull/6681), [#6682](https://github.com/FreshRSS/FreshRSS/pull/6682),
		[#6683](https://github.com/FreshRSS/FreshRSS/pull/6683), [#6684](https://github.com/FreshRSS/FreshRSS/pull/6684)


## 2024-06-05 FreshRSS 1.24.1

* Features
	* New button to export OMPL of a category [#6519](https://github.com/FreshRSS/FreshRSS/pull/6519)
	* Better git error messages in built-in Web update [#6496](https://github.com/FreshRSS/FreshRSS/pull/6496)
* Bug fixing
	* Fix regression HTTP GET curl options [#6492](https://github.com/FreshRSS/FreshRSS/pull/6492)
	* Fix regression of *mark as read if an identical title already exists* [#6536](https://github.com/FreshRSS/FreshRSS/pull/6536), [#6543](https://github.com/FreshRSS/FreshRSS/pull/6543)
	* Fix connection to PostgreSQL databases with uppercase letters [#6482](https://github.com/FreshRSS/FreshRSS/pull/6482)
	* Fix UI regression hover over title while having the navigation buttons in mobile view [#6486](https://github.com/FreshRSS/FreshRSS/pull/6486)
	* Fix UI for some drag & drops [#6505](https://github.com/FreshRSS/FreshRSS/pull/6505), [#6508](https://github.com/FreshRSS/FreshRSS/pull/6508)
* i18n
	* Improve Czech [#6504](https://github.com/FreshRSS/FreshRSS/pull/6504)
	* Improve Turkish [#6506](https://github.com/FreshRSS/FreshRSS/pull/6506)
* Misc.
	* Update dev dependencies [#6525](https://github.com/FreshRSS/FreshRSS/pull/6525), [#6526](https://github.com/FreshRSS/FreshRSS/pull/6526), [#6528](https://github.com/FreshRSS/FreshRSS/pull/6528),
		[#6529](https://github.com/FreshRSS/FreshRSS/pull/6529), [#6530](https://github.com/FreshRSS/FreshRSS/pull/6530)


## 2024-05-23 FreshRSS 1.24.0

* Features
	* New [*shareable user query*](https://freshrss.github.io/FreshRSS/en/users/user_queries.html#share-your-user-queries) mechanism to share list of articles by HTML, RSS, OPML [#6052](https://github.com/FreshRSS/FreshRSS/pull/6052)
		* Deprecates RSS sharing with master token
	* New JSON scraping mode to consume JSON data [#5662](https://github.com/FreshRSS/FreshRSS/pull/5662), [#6317](https://github.com/FreshRSS/FreshRSS/pull/6317),
		[#6369](https://github.com/FreshRSS/FreshRSS/pull/6369), [#6476](https://github.com/FreshRSS/FreshRSS/pull/6476)
	* New support for JSON Feeds [#5662](https://github.com/FreshRSS/FreshRSS/pull/5662)
	* New support for HTTP POST [#5662](https://github.com/FreshRSS/FreshRSS/pull/5662)
	* New option to automatically add labels to incoming articles [#5954](https://github.com/FreshRSS/FreshRSS/pull/5954)
	* New button to download a feed configuration as OPML [#6312](https://github.com/FreshRSS/FreshRSS/pull/6312)
	* Web scraping support more encodings such as EUC-JP [#6112](https://github.com/FreshRSS/FreshRSS/pull/6112)
	* Web scraping support password-protected queries (refactor some cURL options and use `CURLOPT_USERPWD`) [#6177](https://github.com/FreshRSS/FreshRSS/pull/6177)
	* Web scraping HTTP GET allow UTF-8 even when charset is far from top [#6271](https://github.com/FreshRSS/FreshRSS/pull/6271)
	* Allow manual refresh of disabled feeds [#6408](https://github.com/FreshRSS/FreshRSS/pull/6408)
	* Allow multiple authors on enclosures [#6272](https://github.com/FreshRSS/FreshRSS/pull/6272)
	* New system option in `data/config.php` for number of feeds to refresh in parallel from UI [#6124](https://github.com/FreshRSS/FreshRSS/pull/6124)
* CLI
	* New CLI for [database backup & restore](https://freshrss.github.io/FreshRSS/en/admins/05_Backup.html#creating-a-database-backup) [#6387](https://github.com/FreshRSS/FreshRSS/pull/6387)
		* Can also be used to [migrate from one database to another](https://freshrss.github.io/FreshRSS/en/admins/05_Backup.html#migrate-database), or to upgrade SQLite schema
		* `./cli/db-backup.php ; ./cli/db-restore.php`
	* Improve CLI parameters [#6028](https://github.com/FreshRSS/FreshRSS/pull/6028), [#6036](https://github.com/FreshRSS/FreshRSS/pull/6036),
		[#6099](https://github.com/FreshRSS/FreshRSS/pull/6099), [#6214](https://github.com/FreshRSS/FreshRSS/pull/6214)
	* Fix i18n `cli/manipulate.translation.php` ignore behaviour [#6041](https://github.com/FreshRSS/FreshRSS/pull/6041)
* API
	* New compatible app [Read You](https://github.com/ReadYouApp/ReadYou) [#4633](https://github.com/FreshRSS/FreshRSS/pull/4633), [#6050](https://github.com/FreshRSS/FreshRSS/pull/6050)
	* Reduce API memory consumption [#6137](https://github.com/FreshRSS/FreshRSS/pull/6137)
	* Allow negative feed IDs for future special cases [#6010](https://github.com/FreshRSS/FreshRSS/pull/6010)
	* Only return `OK` for requests without query parameters [#6238](https://github.com/FreshRSS/FreshRSS/pull/6238)
* Bug fixing
	* Better account for some edge cases for cron and automatic labels during feed refresh [#6117](https://github.com/FreshRSS/FreshRSS/pull/6117)
	* Better support for thumbnails in RSS feeds [#5972](https://github.com/FreshRSS/FreshRSS/pull/5972)
	* Auto-update PostgreSQL or MariaDB / MySQL databases for column details changes since FreshRSS 1.21.0 [#6279](https://github.com/FreshRSS/FreshRSS/pull/6279)
		* For SQLite, DB update require running `./cli/db-backup.php ; ./cli/db-restore.php --force-overwrite`
	* Fix SQLite import of exports produced before FreshRSS 1.20.0 [#6450](https://github.com/FreshRSS/FreshRSS/pull/6450)
	* Fix SQLite release handle to fix deleting users on Microsoft Windows [#6285](https://github.com/FreshRSS/FreshRSS/pull/6285)
	* Fix to allow admins to create user even when there are Terms Of Service [#6269](https://github.com/FreshRSS/FreshRSS/pull/6269)
	* Fix updating the *uncategorized* category deletes the title [#6073](https://github.com/FreshRSS/FreshRSS/pull/6073)
	* Fix disable master authentication token [#6185](https://github.com/FreshRSS/FreshRSS/pull/6185)
	* Fix CSS selector preview [#6423](https://github.com/FreshRSS/FreshRSS/pull/6423)
	* Fix CSS selector encoding [#6426](https://github.com/FreshRSS/FreshRSS/pull/6426)
	* Fix export of CSS selector in OPML of individual feeds [#6435](https://github.com/FreshRSS/FreshRSS/pull/6435)
	* Fix OPML import of `CURLOPT_PROXYTYPE` [#6439](https://github.com/FreshRSS/FreshRSS/pull/6439)
	* Fix favicon with protocol-relative URLs have duplicate slashes [#6068](https://github.com/FreshRSS/FreshRSS/pull/6068)
	* Fix feed TTL+muted logic [#6115](https://github.com/FreshRSS/FreshRSS/pull/6115)
	* Fix apply *mark as read* to updated articles too [#6334](https://github.com/FreshRSS/FreshRSS/pull/6334)
	* Fix ZIP export on systems with custom temp folder [#6392](https://github.com/FreshRSS/FreshRSS/pull/6392)
	* Fix number of posts per page during paging [#6268](https://github.com/FreshRSS/FreshRSS/pull/6268)
	* Fix clipboard sharing UI [#6301](https://github.com/FreshRSS/FreshRSS/pull/6301)
	* Fix shortcut for clipboard sharing [#6277](https://github.com/FreshRSS/FreshRSS/pull/6277)
	* Fix user-query filter display [#6421](https://github.com/FreshRSS/FreshRSS/pull/6421)
* SimplePie
	* Fix absolutize URL for several cases [#6270](https://github.com/FreshRSS/FreshRSS/pull/6270), [simplepie#861](https://github.com/simplepie/simplepie/pull/861)
* Security
	* Replace `iframe` `allow` attribute [#6274](https://github.com/FreshRSS/FreshRSS/pull/6274)
* Deployment
	* Disable unused PHP modules in our Debian-based Docker image [#5994](https://github.com/FreshRSS/FreshRSS/pull/5994)
* UI
	* No warning for muted feeds [#6114](https://github.com/FreshRSS/FreshRSS/pull/6114)
	* Various UI and style improvements [#6055](https://github.com/FreshRSS/FreshRSS/pull/6055), [#6074](https://github.com/FreshRSS/FreshRSS/pull/6074),
		[#6241](https://github.com/FreshRSS/FreshRSS/pull/6241), [#6242](https://github.com/FreshRSS/FreshRSS/pull/6242), [#6289](https://github.com/FreshRSS/FreshRSS/pull/6289),
		[#6299](https://github.com/FreshRSS/FreshRSS/pull/6299), [#6314](https://github.com/FreshRSS/FreshRSS/pull/6314), [#6357](https://github.com/FreshRSS/FreshRSS/pull/6357),
		[#6373](https://github.com/FreshRSS/FreshRSS/pull/6373), [#6376](https://github.com/FreshRSS/FreshRSS/pull/6376), [#6385](https://github.com/FreshRSS/FreshRSS/pull/6385),
		[#6390](https://github.com/FreshRSS/FreshRSS/pull/6390), [#6444](https://github.com/FreshRSS/FreshRSS/pull/6444), [#6445](https://github.com/FreshRSS/FreshRSS/pull/6445)
	* Improve theme *Origine compact* [#6197](https://github.com/FreshRSS/FreshRSS/pull/6197)
* i18n
	* Improve Brazilian Portuguese [#6067](https://github.com/FreshRSS/FreshRSS/pull/6067)
	* Improve Czech [#6344](https://github.com/FreshRSS/FreshRSS/pull/6344)
	* Improve Dutch [#6343](https://github.com/FreshRSS/FreshRSS/pull/6343)
	* Improve German [#6313](https://github.com/FreshRSS/FreshRSS/pull/6313)
	* Improve Hungarian [#6005](https://github.com/FreshRSS/FreshRSS/pull/6005), [#6377](https://github.com/FreshRSS/FreshRSS/pull/6377), [#6464](https://github.com/FreshRSS/FreshRSS/pull/6464)
	* Improve Indonesian [#6473](https://github.com/FreshRSS/FreshRSS/pull/6473)
	* Improve Italian [#6018](https://github.com/FreshRSS/FreshRSS/pull/6018), [#6060](https://github.com/FreshRSS/FreshRSS/pull/6060), [#6329](https://github.com/FreshRSS/FreshRSS/pull/6329)
	* Improve Japanese [#6108](https://github.com/FreshRSS/FreshRSS/pull/6108), [#6294](https://github.com/FreshRSS/FreshRSS/pull/6294)
	* Improve Korean [#6342](https://github.com/FreshRSS/FreshRSS/pull/6342)
	* Improve Polish [#6358](https://github.com/FreshRSS/FreshRSS/pull/6358)
	* Improve Portuguese [#6345](https://github.com/FreshRSS/FreshRSS/pull/6345)
	* Improve Russian [#6467](https://github.com/FreshRSS/FreshRSS/pull/6467)
	* Improve Simplified Chinese [#6336](https://github.com/FreshRSS/FreshRSS/pull/6336)
	* Improve Slovakian [#6356](https://github.com/FreshRSS/FreshRSS/issues/6356)
	* Improve Spanish [#6471](https://github.com/FreshRSS/FreshRSS/pull/6471)
	* Improve Traditional Chinese [#6350](https://github.com/FreshRSS/FreshRSS/pull/6350)
	* Improve Turkish [#6328](https://github.com/FreshRSS/FreshRSS/pull/6328)
	* Misc. [#6460](https://github.com/FreshRSS/FreshRSS/pull/6460)
* Extensions
	* Sanitize parsing list of extensions names and version number [#6016](https://github.com/FreshRSS/FreshRSS/pull/6016),
		[#6155](https://github.com/FreshRSS/FreshRSS/pull/6155), [Extensions#214](https://github.com/FreshRSS/Extensions/pull/214), [#6186](https://github.com/FreshRSS/FreshRSS/pull/6186)
	* Apply filter actions such as *mark as read* after the *entry_before_insert* hook for extensions [#6091](https://github.com/FreshRSS/FreshRSS/pull/6091)
	* New developer command to test all third-party extensions [Extensions#228](https://github.com/FreshRSS/Extensions/pull/228), [#6273](https://github.com/FreshRSS/FreshRSS/pull/6273)
		* `composer run-script phpstan-third-party`
	* New function `Minz_Extension::amendCsp()` for extensions to modify HTTP headers for Content Security Policy [#6246](https://github.com/FreshRSS/FreshRSS/pull/6246)
	* New property `FreshRSS_Entry::isUpdated()` for extensions to know whether an entry is new or updated [#6334](https://github.com/FreshRSS/FreshRSS/pull/6334)
* Compatibility
	* Fix PHP 7.4 compatibility for automated tests [#6038](https://github.com/FreshRSS/FreshRSS/pull/6038), [#6039](https://github.com/FreshRSS/FreshRSS/pull/6039)
	* Fix PHP 8.2+ compatibility for e-mails [#6130](https://github.com/FreshRSS/FreshRSS/pull/6130)
	* Use PHP 8.3+ `#[\Override]` [#6273](https://github.com/FreshRSS/FreshRSS/pull/6273)
* Misc.
	* Improve PHPStan [#6037](https://github.com/FreshRSS/FreshRSS/pull/6037), [#6459](https://github.com/FreshRSS/FreshRSS/pull/6459)
	* Update *PHPMailer* [#6022](https://github.com/FreshRSS/FreshRSS/pull/6022)
	* Remove noisy `name` parameters in user-query URL [#6371](https://github.com/FreshRSS/FreshRSS/pull/6371)
	* Code improvements [#6046](https://github.com/FreshRSS/FreshRSS/pull/6046), [#6075](https://github.com/FreshRSS/FreshRSS/pull/6075),
		[#6132](https://github.com/FreshRSS/FreshRSS/pull/6132)
	* Add Dependabot for GitHub Actions [#6164](https://github.com/FreshRSS/FreshRSS/pull/6164)
	* Allow <kbd>Ctrl</kbd>+<kbd>C</kbd> for `make start` [#6239](https://github.com/FreshRSS/FreshRSS/pull/6239)
	* Update dev dependencies [#6023](https://github.com/FreshRSS/FreshRSS/pull/6023), [#6265](https://github.com/FreshRSS/FreshRSS/pull/6265)


## Older

[See older changes](./docs/CHANGELOG-old2.md)
