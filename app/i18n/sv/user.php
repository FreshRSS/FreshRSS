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
	'email' => array(
		'feedback' => array(
			'invalid' => 'Den här e-postadressen är ogiltig.',
			'required' => 'En e-postadress krävs.',
		),
		'validation' => array(
			'change_email' => 'Du kan ändra din e-postadress <a href="%s">på profilsidan</a>.',
			'email_sent_to' => 'Vi har skickat ett e-postmeddelande till <strong>%s</strong>. Följ instruktionerna i meddelandet för att verifiera din adress.',
			'feedback' => array(
				'email_failed' => 'Vi kunde inte skicka e-postmeddelandet på grund av en felkonfiguration på servern.',
				'email_sent' => 'Ett e-postmeddelande har skickats till din adress.',
				'error' => 'Verifieringen av e-postadressen misslyckades.',
				'ok' => 'Den här e-postadressen har verifierats.',
				'unnecessary' => 'Den här e-postadressen var redan verifierad.',
				'wrong_token' => 'Den här e-postadressen kunde inte verifieras på grund av en felaktig token.',
			),
			'need_to' => 'Du måste verifiera din e-postadress innan du kan använda %s.',
			'resend_email' => 'Skicka e-postmeddelandet igen',
			'title' => 'Verifiering av e-postadress',
		),
	),
	'mailer' => array(
		'email_need_validation' => array(
			'body' => 'Du har just registrerat dig på %s, men du behöver fortfarande verifiera din e-postadress. Följ länken nedan för att göra det:',
			'title' => 'Du måste verifiera ditt konto',
			'welcome' => 'Välkommen %s,',
		),
	),
	'password' => array(
		'invalid' => 'Lösenordet är ogiltigt.',
		'provided_password_too_long' => 'Det angivna lösenordet är för långt.',
	),
	'tos' => array(
		'feedback' => array(
			'invalid' => 'Du måste godkänna användarvillkoren för att kunna registrera dig.',
		),
	),
	'username' => array(
		'invalid' => 'Det här användarnamnet är ogiltigt.',
		'taken' => 'Användarnamnet %s är redan upptaget.',
	),
);
