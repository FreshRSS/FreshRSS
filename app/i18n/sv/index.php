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
	'about' => array(
		'_' => 'Om',
		'agpl3' => '<a href="https://www.gnu.org/licenses/agpl-3.0.html">AGPL 3</a>',	// IGNORE
		'bug_reports' => array(
			'environment_information' => array(
				'_' => 'Systeminformation',
				'browser' => 'Webbläsare',
				'database' => 'Databas',
				'server_software' => 'Serverprogramvara',
				'version_curl' => 'cURL-version',
				'version_frss' => 'FreshRSS-version',
				'version_php' => 'PHP-version',
			),
		),
		'bugs_reports' => 'Felrapporter',
		'documentation' => 'Dokumentation',
		'freshrss_description' => 'FreshRSS är en egenhostad RSS-aggregator och nyhetsläsare. Den låter dig läsa och följa flera nyhetswebbplatser på ett ställe utan att behöva besöka varje webbplats var för sig. FreshRSS är lättviktig, anpassningsbar och enkel att använda.',
		'github' => '<a href="https://github.com/FreshRSS/FreshRSS/issues">på GitHub</a>',
		'license' => 'Licens',
		'project_website' => 'Projektets webbplats',
		'title' => 'Om',
		'version' => 'Version',	// IGNORE
	),
	'feed' => array(
		'empty' => 'Det finns inga artiklar att visa.',
		'published' => array(
			'_' => 'Publicerad',
			'future' => 'Publicerad i framtiden',
			'today' => 'Publicerad idag',
			'yesterday' => 'Publicerad igår',
		),
		'received' => array(
			'_' => 'Mottagen',
			'today' => 'Mottagen idag',
			'yesterday' => 'Mottagen igår',
		),
		'rss_of' => 'RSS-flöde för %s',
		'title' => 'Huvudflöde',
		'title_fav' => 'Favoriter',
		'title_global' => 'Global vy',
		'userModified' => array(
			'_' => 'Ändrad av användaren',
			'today' => 'Ändrad av användaren idag',
			'yesterday' => 'Ändrad av användaren igår',
		),
	),
	'log' => array(
		'_' => 'Loggar',
		'clear' => 'Rensa loggarna',
		'empty' => 'Loggfilen är tom',
		'title' => 'Loggar',
	),
	'menu' => array(
		'about' => 'Om FreshRSS',
		'before_one_day' => 'Äldre än en dag',
		'before_one_week' => 'Äldre än en vecka',
		'bookmark_query' => 'Spara aktuell sökning',
		'favorites' => 'Favoriter (%s)',
		'global_view' => 'Global vy',
		'important' => 'Viktiga flöden',
		'main_stream' => 'Huvudflöde',
		'mark_all_read' => 'Markera alla som lästa',
		'mark_cat_read' => 'Markera kategori som läst',
		'mark_feed_read' => 'Markera flöde som läst',
		'mark_selection_unread' => 'Markera urval som olästa',
		'mylabels' => 'Mina etiketter',
		'non-starred' => 'Visa icke-favoriter',
		'normal_view' => 'Normalvy',
		'queries' => 'Användarsökningar',
		'read' => 'Visa lästa',
		'reader_view' => 'Läsvy',
		'rss_view' => 'RSS-flöde',
		'search_short' => 'Sök',
		'sort' => array(
			'asc' => 'Stigande',
			'c' => array(
				'name_asc' => 'Kategori, flödestitlar A→Ö',
				'name_desc' => 'Kategori, flödestitlar Ö→A',
			),
			'date_asc' => 'Publiceringsdatum 1→9',
			'date_desc' => 'Publiceringsdatum 9→1',
			'desc' => 'Fallande',
			'f' => array(
				'name_asc' => 'Flödestitel A→Ö',
				'name_desc' => 'Flödestitel Ö→A',
			),
			'id_asc' => 'Senast mottagna sist',
			'id_desc' => 'Senast mottagna först',
			'length_asc' => 'Innehållslängd 1→9',
			'length_desc' => 'Innehållslängd 9→1',
			'link_asc' => 'Länk A→Ö',
			'link_desc' => 'Länk Ö→A',
			'primary' => array(
				'_' => 'Sorteringskriterium',
				'help' => 'Sortering efter <em>mottagningsdatum</em> rekommenderas i de flesta fall för bättre konsekvens och prestanda',
			),
			'rand' => 'Slumpmässig ordning',
			'secondary' => array(
				'_' => 'Sekundärt sorteringskriterium',
				'help' => 'Endast relevant när det primära sorteringskriteriet är kategorier eller flödestitlar',
			),
			'title_asc' => 'Titel A→Ö',
			'title_desc' => 'Titel Ö→A',
			'user_modified_asc' => 'Ändrad av användaren 1→9',
			'user_modified_desc' => 'Ändrad av användaren 9→1',
		),
		'starred' => 'Visa favoriter',
		'stats' => 'Statistik',
		'subscription' => 'Prenumerationshantering',
		'unread' => 'Visa olästa',
	),
	'share' => 'Dela',
	'tag' => array(
		'related' => 'Artikeltaggar',
	),
	'tos' => array(
		'title' => 'Användarvillkor',
	),
);
