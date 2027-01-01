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
		'denied' => 'Sie haben nicht die Berechtigung, diese Seite aufzurufen',
		'not_found' => 'Sie suchen nach einer Seite, die nicht existiert',
	),
	'admin' => array(
		'optimization_complete' => 'Optimierung abgeschlossen',
	),
	'api' => array(
		'password' => array(
			'failed' => 'Ihr Passwort konnte nicht geändert werden',
			'updated' => 'Ihr Passwort wurde geändert',
		),
	),
	'auth' => array(
		'login' => array(
			'invalid' => 'Anmeldung ist ungültig',
			'success' => 'Sie sind angemeldet',
		),
		'logout' => array(
			'success' => 'Sie sind abgemeldet',
		),
		'password_not_set' => 'Set a password for “%s” before using the Web form, e.g. with ./cli/update-user.php',	// TODO
		'reauth' => array(
			'exited' => 'Reauthentication exited: your password will be asked again for sensitive actions.',	// TODO
			'not_saved' => 'Your changes were not saved because reauthentication is required. Please submit them again after signing in.',	// TODO
		),
	),
	'conf' => array(
		'error' => 'Während der Speicherung der Konfiguration trat ein Fehler auf',
		'query_created' => 'Abfrage „%s“ wurde erstellt.',
		'shortcuts_updated' => 'Die Tastenkombinationen sind aktualisiert worden',
		'updated' => 'Die Konfiguration ist aktualisiert worden',
	),
	'extensions' => array(
		'already_enabled' => '%s ist bereits aktiviert',
		'cannot_remove' => '%s kann nicht gelöscht werden',
		'disable' => array(
			'ko' => '%s kann nicht deaktiviert werden. Für Details <a href="%s">prüfen Sie die FreshRSS-Protokolle</a>.',
			'ok' => '%s ist jetzt deaktiviert',
		),
		'enable' => array(
			'ko' => '%s kann nicht aktiviert werden. Für Details <a href="%s">prüfen Sie die FreshRSS-Protokolle</a>.',
			'ok' => '%s ist jetzt aktiviert',
		),
		'invalid_view_mode' => 'Ungültige Standard-Ansicht %s gefunden. Setze Standard-Ansicht auf Normale Ansicht zurück.',
		'no_access' => 'Sie haben keinen Zugang zu %s',
		'not_enabled' => '%s ist noch nicht aktiviert',
		'not_found' => '%s existiert nicht',
		'removed' => '%s wurde gelöscht',
	),
	'import_export' => array(
		'export_no_zip_extension' => 'Die ZIP-Erweiterung fehlt auf Ihrem Server. Bitte versuchen Sie die Dateien eine nach der anderen zu exportieren.',
		'feeds_imported' => 'Ihre Feeds sind importiert worden. Wenn Sie alle Dateien importiert haben, können Sie <i>Feeds aktualisieren</i> klicken.',
		'feeds_imported_with_errors' => 'Ihre Feeds sind importiert worden, aber es traten einige Fehler auf. Wenn Sie alle Dateien importiert haben, können Sie <i>Feeds aktualisieren</i> klicken.',
		'file_cannot_be_uploaded' => 'Die Datei kann nicht hochgeladen werden!',
		'no_zip_extension' => 'Die ZIP-Erweiterung ist auf Ihrem Server nicht vorhanden.',
		'zip_error' => 'Ein Fehler trat während des ZIP-Imports auf.',
	),
	'profile' => array(
		'error' => 'Ihr Profil kann nicht geändert werden',
		'passwords_dont_match' => 'Passwörter stimmen nicht überein',
		'updated' => 'Ihr Profil wurde geändert',
	),
	'sub' => array(
		'actualize' => 'Aktualisieren',
		'articles' => array(
			'marked_read' => 'Die ausgewählten Artikel wurden als gelesen markiert.',
			'marked_unread' => 'Die ausgewählten Artikel wurden als ungelesen markiert.',
		),
		'category' => array(
			'created' => 'Kategorie %s wurde erstellt',
			'deleted' => 'Kategorie wurde gelöscht.',
			'emptied' => 'Kategorie wurde geleert.',
			'error' => 'Kategorie kann nicht aktualisiert werden',
			'muted' => 'Feeds of the category have been muted',	// TODO
			'name_exists' => 'Der Kategoriename existiert bereits.',
			'no_id' => 'Sie müssen die ID der Kategorie angeben.',
			'no_name' => 'Der Kategoriename darf nicht leer sein.',
			'not_delete_default' => 'Sie können die Standardkategorie nicht löschen!',
			'not_exist' => 'Kategorie existiert nicht!',
			'over_max' => 'Sie haben Ihr Kategorienlimit erreicht (%d)',
			'unmuted' => 'Feeds of the category have been unmuted',	// TODO
			'updated' => 'Kategorie wurde aktualisiert.',
		),
		'feed' => array(
			'actualized' => '<em>%s</em> wurde aktualisiert',
			'actualizeds' => 'RSS-Feeds wurden aktualisiert',
			'added' => 'RSS-Feed <em>%s</em> wurde hinzugefügt',
			'already_subscribed' => 'Sie haben <em>%s</em> bereits abonniert',
			'cache_cleared' => '<em>%s</em> Zwischenspeicher wurde geleert',
			'deleted' => 'Feed wurde gelöscht',
			'error' => 'Feed kann nicht aktualisiert werden',
			'favicon' => array(
				'too_large' => 'Das hochgeladene Icon ist zu groß. Die maximale Dateigröße beträgt <em>%s</em>.',
				'unsupported_format' => 'Das Bilddateiformat wird nicht unterstützt!',
			),
			'internal_problem' => 'RSS-Feed konnte nicht hinzugefügt werden. Für Details <a href="%s">prüfen Sie die FreshRSS-Protokolle</a>. Mit <code>#force_feed</code> am Ende der Feed-URL kann das Hinzufügen erzwungen werden.',
			'invalid_url' => 'URL <em>%s</em> ist ungültig',
			'n_actualized' => '%d Feeds wurden aktualisiert',
			'n_entries_deleted' => '%d Artikel wurden gelöscht',
			'no_refresh' => 'Keine Feeds zum Aktualisieren…',
			'not_added' => '<em>%s</em> konnte nicht hinzugefügt werden',
			'not_found' => 'Feed konnte nicht gefunden werden',
			'over_max' => 'Sie haben Ihr Feedlimit erreicht (%d)',
			'reloaded' => '<em>%s</em> wurde neu geladen',
			'selector_preview' => array(
				'http_error' => 'Website-Inhalt konnte nicht geladen werden.',
				'no_entries' => 'In diesem Feed gibt es keine Artikel. Um eine Vorschau zu erstellen, muss mindestens ein Artikel vorhanden sein.',
				'no_feed' => 'Interner Fehler (Feed konnte nicht gefunden werden).',
				'no_result' => 'Die Auswahl ergab keine Ergebnisse. Der Originaltext des Feeds wird daher angezeigt.',
				'selector_empty' => 'Die Auswahl ist leer. Definieren Sie einen Selektor, um eine Vorschau zu erstellen.',
			),
			'updated' => 'Feed wurde aktualisiert',
		),
		'purge_completed' => 'Bereinigung abgeschlossen (%d Artikel gelöscht)',
	),
	'tag' => array(
		'created' => 'Label „%s“ wurde erstellt.',
		'error' => 'Label konnte nicht aktualisiert werden!',
		'name_exists' => 'Der Labelname existiert bereits.',
		'renamed' => 'Label „%s“ wurde umbenannt in „%s“.',
		'updated' => 'Label wurde aktualisiert.',
	),
	'update' => array(
		'can_apply' => 'Eine Aktualisierung für FreshRSS ist verfügbar: <strong>Version %s</strong>.',
		'error' => 'Beim Aktualisierungsvorgang ist ein Fehler aufgetreten: %s',
		'file_is_nok' => '<strong>Version %s</strong>. Überprüfen Sie die Berechtigungen des Verzeichnisses <em>%s</em>. Der HTTP-Server muss Schreibrechte besitzen',
		'finished' => 'Aktualisierung abgeschlossen!',
		'none' => 'Keine Aktualisierung verfügbar',
		'server_not_found' => 'Der Aktualisierungs-Server kann nicht gefunden werden. [%s]',
	),
	'user' => array(
		'created' => array(
			'_' => 'Benutzer %s wurde erstellt',
			'error' => 'Benutzer %s konnte nicht erstellt werden',
		),
		'deleted' => array(
			'_' => 'Benutzer %s wurde gelöscht',
			'error' => 'Benutzer %s konnte nicht gelöscht werden',
		),
		'updated' => array(
			'_' => 'Benutzer %s wurde aktualisiert',
			'error' => 'Benutzer %s konnte nicht aktualisiert werden',
		),
	),
);
