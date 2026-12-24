<?php

# Do not modify this file, which defines default values,
# but instead edit `./data/config.php` after the install process is completed,
# or edit `./data/config.custom.php` before the install process.
return [

	# Set to `development` to get additional error messages,
	#	or to `production` to get only the most important messages.
	'environment' => 'production',

	# Minimum severity of the messages written to `./data/users/*/log.txt`, overriding the
	#	verbosity implied by `environment` above. One of `error`, `warning`, `notice`, `info`, `debug`,
	#	from the least to the most verbose. Leave empty (`''`) to keep the default behaviour:
	#	`warning` (i.e. only errors and warnings) when `environment` is `production`, `debug` otherwise.
	'log_level' => '',

	# Used to make crypto more unique. Generated during install.
	'salt' => '',

	# Specify address of the FreshRSS instance,
	# used when building absolute URLs, e.g. for WebSub.
	# Examples:
	# https://example.net/FreshRSS/p/
	# https://freshrss.example.net/
	'base_url' => '',

	# Specify address of the FreshRSS auto-update server.
	# On an internal network, its host must also be in `internal_host_allowlist`.
	'auto_update_url' => 'https://update.freshrss.org',

	# Natural language of the user interface, e.g. `en`, `fr`.
	'language' => 'en',

	# Title of this FreshRSS instance in the Web user interface.
	'title' => 'FreshRSS',

	# Meta description used when `allow_robots` is true.
	'meta_description' => '',

	# Override logo of this FreshRSS instance in the Web user interface.
	# It is rendered inside an <a>...</a> element and must be valid HTML or text.
	# Example: '<img class="logo" src="https://example.net/Hello.png" alt="Logo Example" /> Hello'
	'logo_html' => '',

	# Name of the default user. Also used as the public user for anonymous reading.
	'default_user' => '_',

	# Force users to validate their email address. If `true`, an email with a
	# validation URL is sent during registration, and users cannot access their
	# feed if they didn’t access this URL.
	'force_email_validation' => false,

	# Allow or not visitors without login to see the articles
	#	of the default user.
	'allow_anonymous' => false,

	# Allow or not anonymous users to start the refresh process.
	'allow_anonymous_refresh' => false,

	# Login method:
	#	`none` is without password and shows only the default user;
	#	`form` is a conventional Web login form;
	#	`http_auth` is an access controlled by the HTTP Web server (e.g. `/FreshRSS/p/i/.htaccess` for Apache)
	#		if you use `http_auth`, remember to protect only `/FreshRSS/p/i/`,
	#		and in particular not protect `/FreshRSS/p/api/` if you would like to use the API (different login system).
	'auth_type' => 'form',

	# Whether reauthentication is required for performing sensitive actions e.g. promoting a user or applying an update
	'reauth_required' => true,

	# Time before asking for reauth
	#    Default: 1200s (20 min)
	'reauth_time' => 1200,

	# When using http_auth, or oidc unless overridden by `oidc.auto_register` below, automatically register any unknown user
	'http_auth_auto_register' => true,

	# Optionally, you can specify the $_SERVER key containing the email address used when registering
	# the user (e.g. REMOTE_USER_EMAIL).
	'http_auth_auto_register_email_field' => '',

	# OpenID Connect (for `auth_type` `oidc`).
	# Each value can be overridden by an environment variable, e.g. `OIDC_CLIENT_SECRET` for `client_secret`,
	# also from a secret file in Docker via `_FILE`-suffixed variables for `client_id` and `client_secret`.
	# The provider URLs must use HTTPS, unless `allow_insecure_http` is enabled.
	# See https://freshrss.github.io/FreshRSS/en/admins/16_OpenID-Connect.html
	'oidc' => [
		'provider_metadata_url' => '',	# URL of the provider discovery document, ending with /.well-known/openid-configuration
		'client_id' => '',
		'client_secret' => '',	# optional for public clients, which rely on PKCE
		'token_endpoint_auth_method' => '',	# `client_secret_basic` or `client_secret_post`. Default: chosen from the provider metadata
		'redirect_uri' => '',	# optional, if not `base_url` + `/i/oidc/`
		'scopes' => '',	# default: openid
		'remote_user_claim' => '',	# default: preferred_username. Must be stable and not editable by end-users at the provider
		'mail_claim' => '',	# default: email, only used when `email_verified` is true
		'provider_end_session_endpoint' => '',	# optional, if absent from the provider metadata
		'session_max_duration' => '',	# seconds after which to authenticate again at the provider. Default: 28800 (8 hours). 0 for no limit
		'session_inactivity_timeout' => 300,	# seconds of inactivity after which to authenticate again at the provider. Default: 300 (5 minutes). 0 for no limit
		'auto_register' => '',	# default: same as `http_auth_auto_register` above
		'allow_insecure_http' => false,	# only for trusted test setups, to accept non-HTTPS provider URLs
	],

	# Allow or not the use of the API, used for mobile apps.
	#	End-point is https://freshrss.example.net/api/greader.php
	#	You need to set the user’s API password.
	'api_enabled' => false,

	# By default, FreshRSS will display a warning to logged-in admin users if the CSP policy is insecure.
	#	This setting can disable the warning.
	#	For more information see: https://freshrss.github.io/FreshRSS/en/admins/10_ServerConfig.html#security
	'suppress_csp_warning' => false,

	# Content-Security-Policy frame-ancestors
	'csp.frame-ancestors' => "'none'",

	# Enable or not the use of syslog to log the activity of
	#	SimplePie, which is retrieving RSS feeds via HTTP requests.
	'simplepie_syslog_enabled' => true,

	# Enable or not support of PubSubHubbub.
	# /!\ It should NOT be enabled if base_url is not reachable by an external server.
	'pubsubhubbub_enabled' => false,

	# Allow or not Web robots (e.g. search engines) in HTML headers.
	'allow_robots' => false,

	# If true does nothing, if false restricts HTTP Referer via: meta referrer origin
	'allow_referrer' => false,

	# Number of feeds to refresh in parallel from the Web user interface.
	# Faster with higher values. Reduce for server with little memory or database issues.
	'nb_parallel_refresh' => 10,

	'limits' => [

		# Duration in seconds of the login cookie.
		'cookie_duration' => FreshRSS_Auth::DEFAULT_COOKIE_DURATION,

		# Duration in seconds of the SimplePie cache, during which a query to the RSS feed will return the local cached version.
		# Especially important for multi-user setups.
		# Might be overridden by HTTP response headers.
		'cache_duration' => 800,
		# Minimal cache duration (in seconds), overriding HTTP response headers `Cache-Control` and `Expires`.
		'cache_duration_min' => 60,
		# Maximal cache duration (in seconds), overriding HTTP response headers `Cache-Control` and `Expires`.
		'cache_duration_max' => 86400,
		# Default rate limit duration (in seconds), when HTTP response header `Retry-After` is absent.
		'retry_after_default' => 1500,
		# Maximal rate limit duration (in seconds), overriding HTTP response header `Retry-After`.
		'retry_after_max' => 172800,

		# SimplePie HTTP request timeout in seconds.
		'timeout' => 20,

		# If a user has not used FreshRSS for more than x seconds,
		#	then its feeds are not refreshed anymore.
		'max_inactivity' => PHP_INT_MAX,

		# Max number of feeds for a user.
		'max_feeds' => 131072,

		# Max number of categories for a user.
		'max_categories' => 16384,

		# Max number of accounts that anonymous users can create (only for Web form login type)
		#   0 for an unlimited number of accounts
		#   1 is to not allow user registrations (1 is corresponding to the admin account)
		'max_registrations' => 1,

		# Max amount of bytes that are allowed for upload of custom favicon
		'max_favicon_upload_size' => 1048576,	# 1 MiB

		# Limits for regex, useful to limit regex during user searches
		'regex_backtrack_limit' => 10000,
		'regex_recursion_limit' => 100,

		# Max length of a Boolean search query, in bytes
		'max_search_length' => 16384,
		# Max depth of parentheses nesting in a Boolean search query
		'max_search_parentheses_depth' => 32,
		# Max number of terms in the search that a visitor of a shared user query may add, e.g. 3 for `a intitle:b date:P1W`
		'max_shared_search_terms' => 10,
	],

	# Options used by cURL when making HTTP requests, e.g. when the SimplePie library retrieves feeds.
	# https://www.php.net/function.curl-setopt
	'curl_options' => [
		# Options to disable SSL/TLS certificate check (e.g. for self-signed HTTPS)
		//CURLOPT_SSL_VERIFYHOST => 0,
		//CURLOPT_SSL_VERIFYPEER => false,

		# Options to use a proxy for retrieving feeds.
		//CURLOPT_PROXYTYPE => CURLPROXY_HTTP,
		//CURLOPT_PROXY => '127.0.0.1',
		//CURLOPT_PROXYPORT => 8080,
		// Alternatively, the type and port can be given in the address: //CURLOPT_PROXY => 'http://127.0.0.1:8080',
		// CURLOPT_PROXYAUTH and CURLOPT_PROXYUSERPWD are not supported, credentials can be put in the URL instead.
	],

	'db' => [

		# Type of database: `sqlite` or `mysql` or 'pgsql'
		'type' => 'sqlite',

		# Database server
		'host' => 'localhost',

		# Database user
		'user' => '',

		# Database password
		'password' => '',

		# Database name
		'base' => '',

		# Tables prefix (useful if you use the same database for multiple things)
		'prefix' => 'freshrss_',

		# Additional connection string parameters, such as PostgreSQL 'sslmode=??;sslrootcert=??'
		# https://www.postgresql.org/docs/current/libpq-connect.html#LIBPQ-PARAMKEYWORDS
		'connection_uri_params' => '',

		# Additional PDO parameters, such as offered by MySQL https://www.php.net/ref.pdo-mysql
		'pdo_options' => [
			//Pdo\Mysql::ATTR_SSL_KEY	=> '/path/to/client-key.pem',
			//Pdo\Mysql::ATTR_SSL_CERT	=> '/path/to/client-cert.pem',
			//Pdo\Mysql::ATTR_SSL_CA	=> '/path/to/ca-cert.pem',
		],

	],

	# Configuration to send emails.
	# These options are basically a mapping of the PHPMailer class attributes
	# from the PHPMailer library.
	#
	# See https://phpmailer.github.io/PHPMailer/classes/PHPMailer-PHPMailer-PHPMailer.html#properties
	'mailer' => 'mail', // 'mail' or 'smtp'
	'smtp' => [
		'hostname' => '', // the domain used in the Message-ID header
		'host' => 'localhost', // the SMTP server address
		'port' => 25,
		'auth' => false,
		'auth_type' => '', // 'CRAM-MD5', 'LOGIN', 'PLAIN', 'XOAUTH2' or ''
		'username' => '',
		'password' => '',
		'secure' => '', // '', 'ssl' or 'tls'
		'auto_tls' => true, // maps to PHPMailer’s `SMTPAutoTLS`; set to false to disable opportunistic STARTTLS, e.g. when using a self-signed certificate
		'from' => 'root@localhost',
	],

	# Automatic SQLite export of each user’s database, triggered by `./cli/export-sqlite-auto.php`.
	# Intended to be scheduled by an admin (e.g. via cron) for periodic on-server backups
	# distinct from the manual `./cli/db-backup.php` / `./cli/db-restore.php` migration workflow.
	'auto_sqlite_export' => [
		# Enable the automatic export. When false, `./cli/export-sqlite-auto.php` exits without writing.
		'enabled' => false,
		# Number of past exports to retain per user. Older files are pruned after a successful export.
		'retention' => 7,
	],

	# List of enabled FreshRSS extensions.
	'extensions_enabled' => [
	],
	# Extensions configurations
	'extensions' => [],

	# Disable self-update.
	# The environment variable DISABLE_UPDATE can also be used (true in Docker), but a `true` value here takes precedence.
	'disable_update' => false,

	# Trusted IPs (e.g. of last proxy) that are allowed to send unsafe HTTP headers.
	# The connection IP used during FreshRSS setup is automatically added to this list.
	# Will be checked against CONN_REMOTE_ADDR (if available, to be robust even when using Apache mod_remoteip)
	# or REMOTE_ADDR environment variable.
	# This array can be overridden by the TRUSTED_PROXY environment variable.
	# Read the documentation before configuring this https://freshrss.github.io/FreshRSS/en/admins/09_AccessControl.html
	'trusted_sources' => [
		'127.0.0.0/8',
		'::1/128',
	],

	# Requests to internal hosts such as 127.0.0.1 are blocked by default
	# Blocked ranges include:
	# - 10.0.0.0/8
	# - 172.16.0.0/12
	# - 192.168.0.0/16
	#
	# Here you can add overrides for particular IP/domain:port combinations
	# Examples: 127.0.0.1:8080, rss-bridge:80, etc.
	#
	# CIDR is permitted too
	# Examples: 0.0.0.0/0, ::/0 (to allow any IPv4 or any IPv6)
	#
	# Setting * disables this check completely, allowing any host to be accessed (unsafe)
	#
	# With PHP 8.4+, the address that cURL is connected to is checked too,
	# e.g. the address of a `CURLOPT_CONNECT_TO` in `curl_options` (but not a Unix socket)
	'internal_host_allowlist' => [],
];
