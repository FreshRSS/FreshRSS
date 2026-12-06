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
			'invalid' => 'Această adresă de e-mail nu este validă.',
			'required' => 'Este necesară o adresă de e-mail.',
		),
		'validation' => array(
			'change_email' => 'Îți poți schimba adresa de e-mail <a href="%s">pe pagina de profil</a>.',
			'email_sent_to' => 'Ți-am trimis un e-mail la <strong>%s</strong>. Te rugăm să urmezi instrucțiunile din acesta pentru a-ți valida adresa.',
			'feedback' => array(
				'email_failed' => 'Nu ți-am putut trimite un e-mail din cauza unei erori de configurare a serverului.',
				'email_sent' => 'Un e-mail a fost trimis la adresa ta.',
				'error' => 'Validarea adresei de e-mail a eșuat.',
				'ok' => 'Această adresă de e-mail a fost validată.',
				'unnecessary' => 'Această adresă de e-mail era deja validată.',
				'wrong_token' => 'Validarea acestei adrese de e-mail a eșuat din cauza unui jeton greșit.',
			),
			'need_to' => 'Trebuie să îți validezi adresa de e-mail înainte de a putea folosi %s.',
			'resend_email' => 'Retrimite e-mailul',
			'title' => 'Validare adresă de e-mail',
		),
	),
	'mailer' => array(
		'email_need_validation' => array(
			'body' => 'Tocmai te-ai înregistrat pe %s, dar încă trebuie să îți validezi adresa de e-mail. Pentru aceasta, accesează linkul de mai jos:',
			'title' => 'Trebuie să îți validezi contul',
			'welcome' => 'Bun venit, %s,',
		),
	),
	'password' => array(
		'invalid' => 'Parola nu este validă.',
		'provided_password_too_long' => 'Parola introdusă este prea lungă.',
	),
	'tos' => array(
		'feedback' => array(
			'invalid' => 'Trebuie să accepți Termenii și condițiile pentru a te putea înregistra.',
		),
	),
	'username' => array(
		'invalid' => 'Acest nume de utilizator nu este valid.',
		'taken' => 'Acest nume de utilizator, %s, este deja folosit.',
	),
);
