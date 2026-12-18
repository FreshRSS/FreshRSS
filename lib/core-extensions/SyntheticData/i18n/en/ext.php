<?php

/******************************************************************************
 * Each entry of that file can be associated with a comment to indicate its   *
 * state. When there is no comment, it means the entry is fully translated.   *
 * The recognized comments are (comment matching is case-insensitive):        *
 *   + TODO: the entry has never been translated.                             *
 *   + DIRTY: the entry has been translated but needs to be updated.          *
 *   + IGNORE: the entry does not need to be translated.                      *
 * When a comment is not recognized, it is discarded.                         *
 ******************************************************************************/

return array(
	'synthetic_data' => array(
		'api_urls' => 'API URLs',
		'article_page' => 'Article page',
		'atom_feed' => 'Atom feed',
		'base_help' => 'The <code>base</code> parameter defaults to the configured public <code>base_url</code>. In the case when the synthetic data needs to be consumed from the same FreshRSS instance, <code>base</code> needs to be the internal address, e.g. <code>http://127.0.0.1:80</code>, and should be allowed in <code>internal_host_allowlist</code>.',
		'dist_exp' => 'Exponential',
		'dist_fixed' => 'Fixed',
		'help_base' => 'Address hosting the generated data',
		'help_delay' => 'Simulated latency in milliseconds',
		'help_dist' => 'Statistical distribution of averages',
		'help_feed' => 'Feed number',
		'help_feeds' => 'Number of feeds (OPML mode)',
		'help_hlen' => 'Average number of words per page',
		'help_i' => 'Article number (HTML mode)',
		'help_len' => 'Average number of words per article',
		'help_n' => 'Average number of articles per feed',
		'help_seed' => 'Seed of the random number generator',
		'parameters' => 'Parameters',
	),
);
