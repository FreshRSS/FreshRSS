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
		'api_urls' => 'URLs de l’API',
		'article_page' => 'Page de l’article',
		'atom_feed' => 'Flux Atom',
		'base_help' => 'Le paramètre <code>base</code> a pour valeur par défaut la valeur de <code>base_url</code> (voir réglages FreshRSS). Lorsque ces données synthétiques doivent être consommées par la même instance FreshRSS, <code>base</code> doit être l’adresse interne, par exemple <code>http://127.0.0.1:80</code>, et celle-ci doit être autorisée dans <code>internal_host_allowlist</code>.',
		'dist_exp' => 'Exponentielle',
		'dist_fixed' => 'Fixe',
		'help_base' => 'Adresse hébergeant les données générées',
		'help_delay' => 'Latence simulée en millisecondes',
		'help_dist' => 'Répartition statistique des moyennes',
		'help_feed' => 'Numéro de flux',
		'help_feeds' => 'Nombre de flux (mode OPML)',
		'help_hlen' => 'Nombre moyen de mots par page',
		'help_i' => 'Numéro d’article (mode HTML)',
		'help_len' => 'Nombre moyen de mots par article',
		'help_n' => 'Nombre moyen d’articles par flux',
		'help_seed' => 'Graine du générateur de nombres aléatoires',
		'parameters' => 'Paramètres',
	),
);
