# User queries

*User queries* are a way to store any FreshRSS search query.

Read about [the filters](./10_filter.md) to learn the different ways to search and filter
articles in FreshRSS.

## Create an user query

### Bookmark the user query

It is possible to create any search query by filling out the form.

![User queries form](../img/users/user.queries.form.empty.png)

Then click submit to save the query

### Bookmark the current query

Once you have a search query with a filter, it can be saved.

To do so, display the user queries drop-down menu by clicking the button next to the state buttons:

![User queries drop-down](../img/users/user.queries.drop-down.empty.png)

Then click on the bookmark action.

## Using a bookmarked query

Display the user queries drop-down menu by clicking the button next to the state buttons:

![User queries drop-down](../img/users/user.queries.drop-down.not.empty.png)

Then click on the bookmarked query, the previously stored query will be applied.

> ℹ️ Note that only the search query is stored, not the articles.
> So the results you are seeing one day might be different another day.

## Share your user queries

A prerequisite is that the FreshRSS API(s) must be enabled in FreshRSS authentication settings.

From the configuration page of the user queries,
it is possible to share the output of the user queries with external users,
in the formats HTML, RSS, and OPML:

![Share user query](../img/users/user-query-share.png)

> ℹ️ Note that the sharing as OPML is only available for user queries based on all feeds, a category, or a feed.
> Sharing by OPML is **not** available for queries based on user labels or favourites or important feeds,
> nor for queries narrowed by a search filter or by the favourite state,
> to avoid leaking some feed details in an unintended manner.

### Additional parameters for shared user queries

Some parameters can be manually added to the URL:

* `f`: Format of output. Can be `html`, `rss` (`atom` is an alias), or `opml`.
* `hours`: Show only the articles newer than this number of hours.
* `nb`: Number of articles to return. Limited by `max_posts_per_rss` in the user configuration. Can be used in combination with `offset` for pagination.
* `offset`: Skip a number of articles. Used in particular by the HTML view for pagination.
* `order`: Show the newest articles at the top with `DESC`, or the oldest articles at the top with `ASC`. By default, will use the sort order defined by the user query.
* `search`: Filter the user query results based on search filter. See [Filtering articles](./10_filter.md) for more details.
	* Not available there: regular expressions, and the operators on the private data of the user (`L:`, `label:`, `labels:`, `userdate:`, `S:`, `search:`).
	* The number of terms is limited (e.g. `a intitle:b date:P1W` has 3 terms): 10 by default, see `max_shared_search_terms` in the `limits` of `data/config.php`.

> ℹ️ These parameters can only narrow the results of the user query: its feeds, category or label, and its state, cannot be changed.
> For instance, to get only the articles of one feed of a user query, add `&search=f:123`, where `123` is the ID of the feed
> (seen in the address of the page of that feed, e.g. `get=f_123`).

## Sharing with a master token (deprecated)

Before FreshRSS 1.24, the only option to reshare an RSS output was by using a master token,
like `https://freshrss.example.net/?a=rss&user=alice&token=abc123`

This was mostly intended for sharing between systems controlled by the same user, and not for sharing publicly.

This method **is not advised anymore** as it is not safe to use the same master token for multiple outputs,
especially not when shared with other persons.

Now, sharing RSS outputs via user queries is the recommended approach for all scenarios.

The RSS output with a master token accepts the parameters `hours`, `nb`, `offset`, `order`, and `search` described above
(it is `a=rss` or `a=opml` instead of `f`), and also selects the articles to show with:

* `get`: Which articles to show:
	* `a`: the main stream (default),
	* `A`: all feeds except the hidden ones,
	* `Z`: all feeds, including the hidden ones,
	* `i`: the important feeds,
	* `c_123`, `f_123`, `t_123`: the category, feed, or label of ID `123` (seen in the address of its page, e.g. `get=f_123`),
	* `T`: the articles with any label,
	* `s`: the favourites (deprecated: use `state` instead).
* `state`: The state of the articles, by adding the values of: `1` read, `2` unread, `4` favourite, `8` not favourite.
	For instance, `3` for all articles, `6` for the unread favourites. By default, the state of the default view of the user.

When logged in, the same output is available without token, e.g. `https://freshrss.example.net/i/?a=rss&get=f_123&state=3`.
