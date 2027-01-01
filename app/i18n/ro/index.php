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
		'_' => 'Despre',
		'agpl3' => '<a href="https://www.gnu.org/licenses/agpl-3.0.html">AGPL 3</a>',	// IGNORE
		'bug_reports' => array(
			'environment_information' => array(
				'_' => 'Informații de sistem',
				'browser' => 'Browser',	// IGNORE
				'database' => 'Bază de date',
				'server_software' => 'Software server',
				'version_curl' => 'Versiune cURL',
				'version_frss' => 'Versiune FreshRSS',
				'version_php' => 'Versiune PHP',
			),
		),
		'bugs_reports' => 'Raportare erori',
		'documentation' => 'Documentație',
		'freshrss_description' => 'FreshRSS este un agregator și cititor RSS care poate fi găzduit pe propriul server. Îți permite să citești și să urmărești mai multe site-uri de știri dintr-o privire, fără să fie nevoie să navighezi de pe un site pe altul. FreshRSS este rapid, configurabil și ușor de utilizat.',
		'github' => '<a href="https://github.com/FreshRSS/FreshRSS/issues">pe GitHub</a>',
		'license' => 'Licență',
		'project_website' => 'Site-ul proiectului',
		'title' => 'Despre',
		'version' => 'Versiune',
	),
	'feed' => array(
		'empty' => 'Nu există articole de afișat.',
		'published' => array(
			'_' => 'Publicat',
			'future' => 'Publicat în viitor',
			'today' => 'Publicat astăzi',
			'yesterday' => 'Publicat ieri',
		),
		'received' => array(
			'_' => 'Primit',
			'today' => 'Primit astăzi',
			'yesterday' => 'Primit ieri',
		),
		'rss_of' => 'Flux RSS pentru %s',
		'title' => 'Flux principal',
		'title_fav' => 'Favorite',
		'title_global' => 'Vizualizare globală',
		'userModified' => array(
			'_' => 'Modificat de utilizator',
			'today' => 'Modificat de utilizator astăzi',
			'yesterday' => 'Modificat de utilizator ieri',
		),
	),
	'log' => array(
		'_' => 'Jurnale',
		'clear' => 'Golește jurnalele',
		'empty' => 'Fișierul jurnal este gol',
		'title' => 'Jurnale',
	),
	'menu' => array(
		'about' => 'Despre FreshRSS',
		'before_one_day' => 'Mai vechi de o zi',
		'before_one_week' => 'Mai vechi de o săptămână',
		'bookmark_query' => 'Salvează interogarea curentă',
		'favorites' => 'Favorite (%s)',
		'global_view' => 'Vizualizare globală',
		'important' => 'Fluxuri importante',
		'main_stream' => 'Flux principal',
		'mark_all_read' => 'Marchează totul ca citit',
		'mark_cat_read' => 'Marchează categoria ca citită',
		'mark_feed_read' => 'Marchează fluxul ca citit',
		'mark_selection_unread' => 'Marchează selecția ca necitită',
		'mylabels' => 'Etichetele mele',
		'non-starred' => 'Afișează nefavorite',
		'normal_view' => 'Vizualizare normală',
		'queries' => 'Interogări utilizator',
		'read' => 'Afișează citite',
		'reader_view' => 'Vizualizare de citire',
		'rss_view' => 'Flux RSS',
		'search_short' => 'Căutare',
		'sort' => array(
			'asc' => 'Crescător',
			'c' => array(
				'name_asc' => 'Categorie, titluri fluxuri A→Z',
				'name_desc' => 'Categorie, titluri fluxuri Z→A',
			),
			'date_asc' => 'Data publicării 1→9',
			'date_desc' => 'Data publicării 9→1',
			'desc' => 'Descrescător',
			'f' => array(
				'name_asc' => 'Titlu flux A→Z',
				'name_desc' => 'Titlu flux Z→A',
			),
			'id_asc' => 'Cele mai recent primite la final',
			'id_desc' => 'Cele mai recent primite primele',
			'length_asc' => 'Lungime conținut 1→9',
			'length_desc' => 'Lungime conținut 9→1',
			'link_asc' => 'Link A→Z',	// IGNORE
			'link_desc' => 'Link Z→A',	// IGNORE
			'primary' => array(
				'_' => 'Criteriu de sortare',
				'help' => 'Sortarea după data <em>primirii</em> este recomandată în majoritatea cazurilor, pentru consistență și performanță',
			),
			'rand' => 'Ordine aleatorie',
			'secondary' => array(
				'_' => 'Criteriu secundar de sortare',
				'help' => 'Relevant doar atunci când criteriul principal de sortare este reprezentat de categorii sau titlurile fluxurilor',
			),
			'title_asc' => 'Titlu A→Z',
			'title_desc' => 'Titlu Z→A',
			'user_modified_asc' => 'Modificat de utilizator 1→9',
			'user_modified_desc' => 'Modificat de utilizator 9→1',
		),
		'starred' => 'Afișează favorite',
		'stats' => 'Statistici',
		'subscription' => 'Gestionare abonamente',
		'unread' => 'Afișează necitite',
	),
	'share' => 'Distribuie',
	'tag' => array(
		'related' => 'Tag-uri articol',
	),
	'tos' => array(
		'title' => 'Termeni și condiții',
	),
);
