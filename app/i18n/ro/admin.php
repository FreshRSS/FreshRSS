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
	'auth' => array(
		'allow_anonymous' => 'Permite citirea anonimă a articolelor utilizatorului implicit (%s)',
		'allow_anonymous_refresh' => 'Permite reîmprospătarea anonimă a articolelor',
		'api_enabled' => 'Permite accesul <abbr>API</abbr> <small>(necesar pentru aplicațiile mobile și distribuirea interogărilor utilizatorului)</small>',
		'form' => 'Formular web (tradițional)',
		'http' => 'HTTP (avansat: gestionat de serverul web, OIDC, SSO…)',
		'none' => 'Niciuna (periculos)',
		'title' => 'Autentificare',
		'token' => 'Jeton principal de autentificare',
		'token_help' => 'Permite accesul la toate ieșirile RSS ale utilizatorului, precum și reîmprospătarea fluxurilor fără autentificare:',
		'token_not_set' => 'No token set',	// TODO
		'token_remove' => 'Remove the token',	// TODO
		'token_set' => 'Token set: leave blank to keep it',	// TODO
		'type' => 'Metodă de autentificare',
	),
	'extensions' => array(
		'author' => 'Autor',
		'community' => 'Extensii disponibile din comunitate',
		'description' => 'Descriere',
		'disabled' => 'Dezactivată',
		'empty_list' => 'Nu există extensii instalate',
		'empty_list_help' => 'Verifică jurnalele pentru a afla motivul listei goale de extensii.',
		'enabled' => 'Activată',
		'is_compatible' => 'Este compatibilă',
		'latest' => 'Instalată',
		'name' => 'Nume',
		'no_configure_view' => 'Această extensie nu poate fi configurată.',
		'system' => array(
			'_' => 'Extensii de sistem',
			'no_rights' => 'Extensie de sistem (nu ai permisiunile necesare)',
		),
		'title' => 'Extensii',
		'update' => 'Actualizare disponibilă',
		'user' => 'Extensii utilizator',
		'version' => 'Versiune',
	),
	'stats' => array(
		'_' => 'Statistici',
		'all_feeds' => 'Toate fluxurile',
		'average' => 'Average (%.2f)',	// TODO
		'category' => 'Categorie',
		'date_published' => 'Data publicării',
		'date_received' => 'Data primirii',
		'entry_count' => 'Număr de articole',
		'entry_per_category' => 'Articole pe categorie',
		'entry_per_day' => 'Articole pe zi (ultimele 30 de zile)',
		'entry_per_day_of_week' => 'Pe zi a săptămânii (medie: %.2f mesaje)',
		'entry_per_hour' => 'Pe oră (medie: %.2f mesaje)',
		'entry_per_month' => 'Pe lună (medie: %.2f mesaje)',
		'entry_repartition' => 'Distribuția articolelor',
		'feed' => 'Flux',
		'feed_per_category' => 'Fluxuri pe categorie',
		'idle' => 'Fluxuri inactive',
		'main' => 'Statistici principale',
		'main_stream' => 'Flux principal',
		'nb_unreads' => 'Număr de articole necitite',
		'no_idle' => 'Nu există fluxuri inactive!',
		'number_entries' => '%d articole',
		'overview' => 'Prezentare generală',
		'percent_of_total' => '% din total',
		'repartition' => 'Distribuția articolelor: %s',
		'status_favorites' => 'Favorite',
		'status_read' => 'Citite',
		'status_total' => 'Total',	// IGNORE
		'status_unread' => 'Necitite',
		'title' => 'Statistici',
		'top_feed' => 'Top zece fluxuri',
		'unread_dates' => 'Datele cu cele mai multe articole necitite',
	),
	'system' => array(
		'_' => 'Configurare sistem',
		'auto-update-url' => 'URL server de actualizare automată',
		'base-url' => array(
			'_' => 'URL de bază',
			'recommendation' => 'Recomandare automată: <kbd>%s</kbd>',
		),
		'closed_registration_message' => 'Mesaj dacă înregistrările sunt închise',
		'cookie-duration' => array(
			'help' => 'în secunde',
			'number' => 'Durata de menținere a autentificării',
		),
		'default_closed_registration_message' => 'Acest server nu acceptă înregistrări noi în acest moment.',
		'force_email_validation' => 'Forțează validarea adresei de e-mail',
		'instance-name' => 'Numele instanței',
		'internal-host-allowlist' => array(
			'_' => 'Listă permisă de gazde interne',
			'help' => 'Câte o intrare pe linie:<ul><li>Un <code>host:port</code>. De exemplu <code>127.0.0.1:8080</code> sau <code>rss-bridge:80</code></li><li>O notație CIDR. De exemplu <code>0.0.0.0/0</code> pentru a permite orice IPv4, <code>::/0</code> pentru a permite orice IPv6</li><li>Un <code>*</code> pentru a permite orice gazdă (nesigur)</li></ul>',
		),
		'max-categories' => 'Număr maxim de categorii per utilizator',
		'max-feeds' => 'Număr maxim de fluxuri per utilizator',
		'override-by-env-var' => 'Această setare este definită de variabila de mediu <kbd>%s</kbd>.',
		'registration' => array(
			'number' => 'Număr maxim de conturi',
			'select' => array(
				'label' => 'Formular de înregistrare',
				'option' => array(
					'noform' => 'Dezactivat: Fără formular de înregistrare',
					'nolimit' => 'Activat: Fără limită de conturi',
					'setaccountsnumber' => 'Setează nr. maxim de conturi',
				),
			),
			'status' => array(
				'disabled' => 'Formular dezactivat',
				'enabled' => 'Formular activat',
			),
			'title' => 'Formular de înregistrare utilizatori',
		),
		'sensitive-parameter' => 'Parametru sensibil. Editează manual în <kbd>./data/config.php</kbd>',
		'tos' => array(
			'disabled' => 'nu este furnizat',
			'enabled' => '<a href="./?a=tos">este activat</a>',
			'help' => 'Cum să <a href="https://freshrss.github.io/FreshRSS/en/admins/12_User_management.html#enable-terms-of-service-tos" target="_blank">activezi Termenii și condițiile</a>',
		),
		'websub' => array(
			'help' => 'Despre <a href="https://freshrss.github.io/FreshRSS/en/users/WebSub.html" target="_blank">WebSub</a>',
		),
	),
	'update' => array(
		'_' => 'Actualizare sistem',
		'apply' => 'Aplică',
		'changelog' => 'Jurnal de modificări',
		'check' => 'Verifică actualizări noi',
		'copiedFromURL' => 'update.php copiat de la %s în ./data',
		'current_version' => 'Versiunea instalată curent',
		'last' => 'Ultima verificare',
		'loading' => 'Se actualizează…',
		'none' => 'Nicio actualizare de aplicat',
		'releaseChannel' => array(
			'_' => 'Canal de lansare',
			'edge' => 'Lansare continuă („edge”)',
			'latest' => 'Lansare versionată („latest”)',
		),
		'title' => 'Actualizare sistem',
		'viaGit' => 'Actualizarea prin git și GitHub.com a început',
	),
	'user' => array(
		'admin' => 'Administrator',	// IGNORE
		'article_count' => 'Articole',
		'back_to_manage' => '← Înapoi la lista de utilizatori',
		'create' => 'Creează utilizator nou',
		'database_size' => 'Dimensiune bază de date',
		'email' => 'Adresă de e-mail',
		'enabled' => 'Activat',
		'feed_count' => 'Fluxuri',
		'is_admin' => 'Este administrator',
		'language' => 'Limbă',
		'last_user_activity' => 'Ultima activitate a utilizatorului',
		'list' => 'Listă utilizatori',
		'number' => 'Există %d cont creat',
		'numbers' => 'Există %d conturi create',
		'password_form' => 'Parolă<br /><small>(pentru metoda de autentificare prin formular web)</small>',
		'password_format' => 'Cel puțin 7 caractere',
		'title' => 'Gestionare utilizatori',
		'username' => 'Nume de utilizator',
	),
);
