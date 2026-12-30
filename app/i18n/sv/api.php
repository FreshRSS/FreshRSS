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
	'information' => array(
		'address' => 'Din API-adress:',
		'output' => array(
			'encoding-support' => '⚠️ VARNING: inget stöd för <code>%2F</code> – vissa klienter kanske inte fungerar!',
			'invalid-configuration' => '⚠️ VARNING: Troligen ogiltig bas-URL i ./data/config.php',
			'pass' => '✔️ GODKÄND',
			'unknown-error' => '❌ ',	// IGNORE
		),
		'test' => array(
			'fever' => 'Konfigurationstest för Fever API:',
			'greader' => 'Konfigurationstest för Google Reader API:',
		),
		'title' => array(
			'_' => 'API-slutpunkter för FreshRSS',
			'extension' => 'API för tillägg',
			'fever' => 'Fever-kompatibelt API',
			'greader' => 'Google Reader-kompatibelt API',
		),
	),
);
