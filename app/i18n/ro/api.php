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
		'address' => 'Adresa ta API:',
		'output' => array(
			'encoding-support' => '⚠️ AVERTISMENT: lipsește suportul pentru <code>%2F</code>, este posibil ca unii clienți să nu funcționeze!',
			'invalid-configuration' => '⚠️ AVERTISMENT: URL de bază probabil nevalid în ./data/config.php',
			'pass' => '✔️ SUCCES',
			'unknown-error' => '❌ ',	// IGNORE
		),
		'test' => array(
			'fever' => 'Test de configurare Fever API:',
			'greader' => 'Test de configurare Google Reader API:',
		),
		'title' => array(
			'_' => 'Puncte finale API FreshRSS',
			'extension' => 'API pentru extensii',
			'fever' => 'API compatibil Fever',
			'greader' => 'API compatibil Google Reader',
		),
	),
);
