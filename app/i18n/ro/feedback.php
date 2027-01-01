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
	'access' => array(
		'denied' => 'Nu ai permisiunea să accesezi această pagină',
		'not_found' => 'Cauți o pagină care nu există',
	),
	'admin' => array(
		'optimization_complete' => 'Optimizare finalizată',
	),
	'api' => array(
		'password' => array(
			'failed' => 'Parola ta nu poate fi modificată',
			'updated' => 'Parola ta a fost modificată',
		),
	),
	'auth' => array(
		'login' => array(
			'invalid' => 'Datele de autentificare nu sunt valide',
			'success' => 'Ești conectat',
		),
		'logout' => array(
			'success' => 'Ești deconectat',
		),
		'password_not_set' => 'Set a password for “%s” before using the Web form, e.g. with ./cli/update-user.php',	// TODO
		'reauth' => array(
			'exited' => 'Reauthentication exited: your password will be asked again for sensitive actions.',	// TODO
			'not_saved' => 'Your changes were not saved because reauthentication is required. Please submit them again after signing in.',	// TODO
		),
	),
	'conf' => array(
		'error' => 'A apărut o eroare la salvarea configurației',
		'query_created' => 'Interogarea „%s” a fost creată.',
		'shortcuts_updated' => 'Comenzile rapide au fost actualizate',
		'updated' => 'Configurația a fost actualizată',
	),
	'extensions' => array(
		'already_enabled' => '%s este deja activată',
		'cannot_remove' => '%s nu poate fi eliminată',
		'disable' => array(
			'ko' => '%s nu poate fi dezactivată. <a href="%s">Verifică jurnalele FreshRSS</a> pentru detalii.',
			'ok' => '%s este acum dezactivată',
		),
		'enable' => array(
			'ko' => '%s nu poate fi activată. <a href="%s">Verifică jurnalele FreshRSS</a> pentru detalii.',
			'ok' => '%s este acum activată',
		),
		'invalid_view_mode' => 'Mod de vizualizare nevalid „%s”! Se revine la „Vizualizare normală”.',
		'no_access' => 'Nu ai acces la %s',
		'not_enabled' => '%s nu este activată',
		'not_found' => '%s nu există',
		'removed' => '%s a fost eliminată',
	),
	'import_export' => array(
		'export_no_zip_extension' => 'Extensia ZIP nu este prezentă pe serverul tău. Te rugăm să încerci să exporți fișierele unul câte unul.',
		'feeds_imported' => 'Fluxurile tale au fost importate. Dacă ai terminat importul, poți apăsa acum butonul <i>Actualizează fluxurile</i>.',
		'feeds_imported_with_errors' => 'Fluxurile tale au fost importate, dar au apărut unele erori. Dacă ai terminat importul, poți apăsa acum butonul <i>Actualizează fluxurile</i>.',
		'file_cannot_be_uploaded' => 'Fișierul nu poate fi încărcat!',
		'no_zip_extension' => 'Extensia ZIP nu este prezentă pe serverul tău.',
		'zip_error' => 'A apărut o eroare în timpul procesării arhivei ZIP.',
	),
	'profile' => array(
		'error' => 'Profilul tău nu poate fi modificat',
		'passwords_dont_match' => 'Parolele nu coincid',
		'updated' => 'Profilul tău a fost modificat',
	),
	'sub' => array(
		'actualize' => 'Se actualizează',
		'articles' => array(
			'marked_read' => 'Articolele selectate au fost marcate ca citite.',
			'marked_unread' => 'Articolele au fost marcate ca necitite.',
		),
		'category' => array(
			'created' => 'Categoria %s a fost creată.',
			'deleted' => 'Categoria a fost ștearsă.',
			'emptied' => 'Categoria a fost golită',
			'error' => 'Categoria nu poate fi actualizată',
			'muted' => 'Feeds of the category have been muted',	// TODO
			'name_exists' => 'Numele categoriei există deja.',
			'no_id' => 'Trebuie să specifici ID-ul categoriei.',
			'no_name' => 'Numele categoriei nu poate fi gol.',
			'not_delete_default' => 'Nu poți șterge categoria implicită!',
			'not_exist' => 'Categoria nu există!',
			'over_max' => 'Ai atins limita de categorii (%d)',
			'unmuted' => 'Feeds of the category have been unmuted',	// TODO
			'updated' => 'Categoria a fost actualizată.',
		),
		'feed' => array(
			'actualized' => '<em>%s</em> a fost actualizat',
			'actualizeds' => 'Fluxurile RSS au fost actualizate',
			'added' => 'Fluxul RSS <em>%s</em> a fost adăugat',
			'already_subscribed' => 'Ești deja abonat la <em>%s</em>',
			'cache_cleared' => 'Cache-ul pentru <em>%s</em> a fost golit',
			'deleted' => 'Fluxul a fost șters',
			'error' => 'Fluxul nu poate fi actualizat',
			'favicon' => array(
				'too_large' => 'Pictograma încărcată este prea mare. Dimensiunea maximă a fișierului este <em>%s</em>.',
				'unsupported_format' => 'Format de imagine neacceptat!',
			),
			'internal_problem' => 'Fluxul de știri nu a putut fi adăugat. <a href="%s">Verifică jurnalele FreshRSS</a> pentru detalii. Poți încerca adăugarea forțată adăugând <code>#force_feed</code> la finalul URL-ului.',
			'invalid_url' => 'URL-ul <em>%s</em> nu este valid',
			'n_actualized' => '%d fluxuri au fost actualizate',
			'n_entries_deleted' => '%d articole au fost șterse',
			'no_refresh' => 'Nu există fluxuri de reîmprospătat',
			'not_added' => '<em>%s</em> nu a putut fi adăugat',
			'not_found' => 'Fluxul nu poate fi găsit',
			'over_max' => 'Ai atins limita de fluxuri (%d)',
			'reloaded' => '<em>%s</em> a fost reîncărcat',
			'selector_preview' => array(
				'http_error' => 'Încărcarea conținutului site-ului a eșuat.',
				'no_entries' => 'Nu există articole în acest flux. Ai nevoie de cel puțin un articol pentru a crea o previzualizare.',
				'no_feed' => 'Eroare internă (fluxul nu poate fi găsit).',
				'no_result' => 'Selectorul nu a găsit nicio potrivire. Ca rezervă, va fi afișat textul original al fluxului.',
				'selector_empty' => 'Selectorul este gol. Trebuie să definești unul pentru a crea o previzualizare.',
			),
			'updated' => 'Fluxul a fost actualizat',
		),
		'purge_completed' => 'Curățare finalizată (%d articole șterse)',
	),
	'tag' => array(
		'created' => 'Eticheta „%s” a fost creată.',
		'error' => 'Eticheta nu a putut fi actualizată!',
		'name_exists' => 'Numele etichetei există deja.',
		'renamed' => 'Eticheta „%s” a fost redenumită în „%s”.',
		'updated' => 'Eticheta a fost actualizată.',
	),
	'update' => array(
		'can_apply' => 'FreshRSS va fi actualizat acum la <strong>versiunea %s</strong>.',
		'error' => 'Procesul de actualizare a întâmpinat o eroare: %s',
		'file_is_nok' => 'Este disponibilă o nouă <strong>versiune %s</strong>, dar verifică permisiunile directorului <em>%s</em>. Serverul HTTP trebuie să aibă permisiune de scriere',
		'finished' => 'Actualizare finalizată!',
		'none' => 'Nicio actualizare de aplicat',
		'server_not_found' => 'Serverul de actualizări nu poate fi găsit. [%s]',
	),
	'user' => array(
		'created' => array(
			'_' => 'Utilizatorul %s a fost creat',
			'error' => 'Utilizatorul %s nu poate fi creat',
		),
		'deleted' => array(
			'_' => 'Utilizatorul %s a fost șters',
			'error' => 'Utilizatorul %s nu poate fi șters',
		),
		'updated' => array(
			'_' => 'Utilizatorul %s a fost actualizat',
			'error' => 'Utilizatorul %s nu a fost actualizat',
		),
	),
);
