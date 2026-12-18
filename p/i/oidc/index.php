<?php
declare(strict_types=1);

// OpenID Connect `redirect_uri`, forwarded to the main entry point to share its session cookie path
$params = [];
foreach (['code', 'state', 'error', 'error_description'] as $key) {
	if (is_string($_GET[$key] ?? null)) {
		$params['oidc_' . $key] = $_GET[$key];
	}
}
header('Location: ../' . ($params === [] ? '' : 'index.php?' . http_build_query($params)), response_code: 302);
