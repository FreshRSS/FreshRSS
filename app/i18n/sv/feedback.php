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
		'denied' => 'Du har inte behörighet att komma åt den här sidan',
		'not_found' => 'Sidan du letar efter finns inte',
	),
	'admin' => array(
		'optimization_complete' => 'Optimeringen är slutförd',
	),
	'api' => array(
		'password' => array(
			'failed' => 'Ditt lösenord kunde inte ändras',
			'updated' => 'Ditt lösenord har ändrats',
		),
	),
	'auth' => array(
		'login' => array(
			'invalid' => 'Inloggningen är ogiltig',
			'success' => 'Du är nu inloggad',
		),
		'logout' => array(
			'success' => 'Du har loggat ut',
		),
		'password_not_set' => 'Set a password for “%s” before using the Web form, e.g. with ./cli/update-user.php',	// TODO
		'reauth' => array(
			'exited' => 'Reauthentication exited: your password will be asked again for sensitive actions.',	// TODO
			'not_saved' => 'Your changes were not saved because reauthentication is required. Please submit them again after signing in.',	// TODO
		),
	),
	'conf' => array(
		'error' => 'Ett fel inträffade när konfigurationen skulle sparas',
		'query_created' => 'Användarsökningen ”%s” har skapats.',
		'shortcuts_updated' => 'Kortkommandona har uppdaterats',
		'updated' => 'Konfigurationen har uppdaterats',
	),
	'extensions' => array(
		'already_enabled' => '%s är redan aktiverat',
		'cannot_remove' => '%s kan inte tas bort',
		'disable' => array(
			'ko' => '%s kan inte inaktiveras. <a href="%s">Kontrollera loggarna i FreshRSS</a> för mer information.',
			'ok' => '%s är nu inaktiverat',
		),
		'enable' => array(
			'ko' => '%s kan inte aktiveras. <a href="%s">Kontrollera loggarna i FreshRSS</a> för mer information.',
			'ok' => '%s är nu aktiverat',
		),
		'invalid_view_mode' => 'Ogiltigt visningsläge ”%s”! Återgår till ”Normalvy”.',
		'no_access' => 'Du har inte åtkomst till %s',
		'not_enabled' => '%s är inte aktiverat',
		'not_found' => '%s finns inte',
		'removed' => '%s har tagits bort',
	),
	'import_export' => array(
		'export_no_zip_extension' => 'ZIP-tillägget finns inte på din server. Prova att exportera filerna en i taget.',
		'feeds_imported' => 'Dina flöden har importerats. När du är klar med importen kan du klicka på knappen <i>Uppdatera flöden</i>.',
		'feeds_imported_with_errors' => 'Dina flöden har importerats, men vissa fel inträffade. När du är klar med importen kan du klicka på knappen <i>Uppdatera flöden</i>.',
		'file_cannot_be_uploaded' => 'Filen kan inte laddas upp!',
		'no_zip_extension' => 'ZIP-tillägget finns inte på din server.',
		'zip_error' => 'Ett fel inträffade vid bearbetning av ZIP-filen.',
	),
	'profile' => array(
		'error' => 'Din profil kunde inte ändras',
		'passwords_dont_match' => 'Lösenorden stämmer inte överens',
		'updated' => 'Din profil har uppdaterats',
	),
	'sub' => array(
		'actualize' => 'Uppdaterar',
		'articles' => array(
			'marked_read' => 'De markerade artiklarna har markerats som lästa.',
			'marked_unread' => 'Artiklarna har markerats som olästa.',
		),
		'category' => array(
			'created' => 'Kategorin %s har skapats.',
			'deleted' => 'Kategorin har tagits bort.',
			'emptied' => 'Kategorin har tömts',
			'error' => 'Kategorin kunde inte uppdateras',
			'muted' => 'Feeds of the category have been muted',	// TODO
			'name_exists' => 'Kategorinamnet finns redan.',
			'no_id' => 'Du måste ange kategorins ID.',
			'no_name' => 'Kategorinamnet får inte vara tomt.',
			'not_delete_default' => 'Du kan inte ta bort standardkategorin!',
			'not_exist' => 'Kategorin finns inte!',
			'over_max' => 'Du har nått gränsen för antal kategorier (%d)',
			'unmuted' => 'Feeds of the category have been unmuted',	// TODO
			'updated' => 'Kategorin har uppdaterats.',
		),
		'feed' => array(
			'actualized' => '<em>%s</em> har uppdaterats',
			'actualizeds' => 'RSS-flöden har uppdaterats',
			'added' => 'RSS-flödet <em>%s</em> har lagts till',
			'already_subscribed' => 'Du prenumererar redan på <em>%s</em>',
			'cache_cleared' => 'Cachen för <em>%s</em> har rensats',
			'deleted' => 'Flödet har tagits bort',
			'error' => 'Flödet kunde inte uppdateras',
			'favicon' => array(
				'too_large' => 'Den uppladdade ikonen är för stor. Maximal filstorlek är <em>%s</em>.',
				'unsupported_format' => 'Bildfilsformatet stöds inte!',
			),
			'internal_problem' => 'Flödet kunde inte läggas till. <a href="%s">Kontrollera loggarna i FreshRSS</a> för mer information. Du kan prova att tvinga fram tillägget genom att lägga till <code>#force_feed</code> i slutet av URL:en.',
			'invalid_url' => 'URL:en <em>%s</em> är ogiltig',
			'n_actualized' => 'Uppdaterade flöden: %d',
			'n_entries_deleted' => 'Borttagna artiklar: %d',
			'no_refresh' => 'Det finns inga flöden att uppdatera',
			'not_added' => '<em>%s</em> kunde inte läggas till',
			'not_found' => 'Flödet hittades inte',
			'over_max' => 'Du har nått gränsen för antal flöden (%d)',
			'reloaded' => '<em>%s</em> har laddats om',
			'selector_preview' => array(
				'http_error' => 'Det gick inte att läsa in webbplatsens innehåll.',
				'no_entries' => 'Det finns inga artiklar i det här flödet. Du behöver minst en artikel för att skapa en förhandsgranskning.',
				'no_feed' => 'Internt fel (flödet hittades inte).',
				'no_result' => 'Selektorn matchade ingenting. Som reserv visas i stället flödets ursprungliga text.',
				'selector_empty' => 'Selektorn är tom. Du måste ange en selektor för att skapa en förhandsgranskning.',
			),
			'updated' => 'Flödet har uppdaterats',
		),
		'purge_completed' => 'Rensning slutförd (borttagna artiklar: %d)',
	),
	'tag' => array(
		'created' => 'Etiketten ”%s” har skapats.',
		'error' => 'Etiketten kunde inte uppdateras!',
		'name_exists' => 'Etikettnamnet finns redan.',
		'renamed' => 'Etiketten ”%s” har bytt namn till ”%s”.',
		'updated' => 'Etiketten har uppdaterats.',
	),
	'update' => array(
		'can_apply' => 'En uppdatering av FreshRSS är tillgänglig: <strong>Version %s</strong>.',
		'error' => 'Ett fel inträffade under uppdateringen: %s',
		'file_is_nok' => 'En uppdatering av FreshRSS är tillgänglig (<strong>Version %s</strong>), men kontrollera behörigheterna för katalogen <em>%s</em>. HTTP-servern måste ha skrivbehörighet.',
		'finished' => 'Uppdateringen är klar!',
		'none' => 'Ingen uppdatering tillgänglig',
		'server_not_found' => 'Uppdateringsservern hittades inte. [%s]',
	),
	'user' => array(
		'created' => array(
			'_' => 'Användaren %s har skapats',
			'error' => 'Användaren %s kunde inte skapas',
		),
		'deleted' => array(
			'_' => 'Användaren %s har tagits bort',
			'error' => 'Användaren %s kunde inte tas bort',
		),
		'updated' => array(
			'_' => 'Användaren %s har uppdaterats',
			'error' => 'Användaren %s uppdaterades inte',
		),
	),
);
