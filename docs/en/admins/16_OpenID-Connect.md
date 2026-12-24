# OpenID Connect (OIDC)

See: [What is OpenID Connect?](https://openid.net/developers/how-connect-works/).

This is one of the [access control methods](09_AccessControl.md) supported by FreshRSS.

FreshRSS provides OIDC support natively, working with any Web server.
The callback URL is `https://<your-domain>/i/oidc/`.

## Migration from the Apache module

Installations previously using the Apache module `mod_auth_openidc` can switch to the native OpenID Connect support:
the `OIDC_*` environment variables documented below are still supported, including the Docker secrets [`_FILE` variables](https://github.com/FreshRSS/FreshRSS/blob/edge/Docker/README.md#docker-secrets),
and for an instance reachable under a single address, the client configuration at the identity provider remains valid,
except if only a callback URL with the default port is registered (`https://<your-domain>:443/i/oidc/`): add it without the port, or set it as [`redirect_uri`](#native-configuration).

> ⚠️ Our Docker images no longer contain `mod_auth_openidc`.
> Without it, an instance whose `auth_type` is still `http_auth` trusts the `Remote-User` header of any `TRUSTED_PROXY`, and one with `none` is open to everyone,
> so they switch `auth_type` to `oidc` at start-up while `OIDC_ENABLED` is set.
> With `none`, everybody shared the account of the `default_user`, which now needs an identity of the same name.
>
> The module also required a login for everything under `/i/`: anonymous reading (`allow_anonymous`) and the URLs with a user token now work without it, so disable them if not wanted.

1. Switch `auth_type` from `http_auth` (or `none`) to `oidc`, e.g. `./cli/reconfigure.php --auth-type oidc`.
2. When the identity provider is on a local network (including a Docker network), add its host and port to [`INTERNAL_HOST_ALLOWLIST`](09_AccessControl.md), e.g. `id.example.net:443`: unlike the module, FreshRSS otherwise refuses to connect to it, and nobody can log in.
3. Optionally, move the OpenID Connect values from the environment variables to the `oidc` array of `./FreshRSS/data/config.php`, as described below.
4. Delete the variables that were specific to the Apache module: `OIDC_ENABLED`, `OIDC_CLIENT_CRYPTO_KEY`, `OIDC_SESSION_TYPE`, `OIDC_DEFAULT_URL` and `OIDC_X_FORWARDED_HEADERS`, except `OIDC_SESSION_INACTIVITY_TIMEOUT`, which still overrides [`session_inactivity_timeout`](#native-configuration), like the other `OIDC_*` variables.
5. Remove the corresponding directives from a custom `./p/i/.htaccess` file (such as `OIDCProviderTokenEndpointAuth`, `AuthType openid-connect` and `Require valid-user`), which the native implementation does not use. If `OIDCProviderTokenEndpointAuth` was needed, set [`token_endpoint_auth_method`](#native-configuration) instead.

Unlike the Apache module, which dynamically followed the address in the request (relying on identity providers accepting loosely-matching callback URLs), the callback URL is now taken from the configured [`base_url`](17_configs_not_ui.md) or [`redirect_uri`](#native-configuration) and registered in advance at the identity provider, as required by the [OAuth 2.0 exact-match validation of `redirect_uri`](https://datatracker.ietf.org/doc/html/rfc6749#section-3.1.2.3).
When the instance is reachable under several addresses, e.g. a public domain and a local network IP, provide them as an array of [`redirect_uri`](#native-configuration) values: each authorization request then uses the one matching the address used to reach FreshRSS, falling back to the first one; all of them must be registered at the identity provider.
Behind a proxy rewriting the `Host` header (where the Apache module needed `OIDC_X_FORWARDED_HEADERS`), make sure `base_url` is the address seen by users.

The module’s 300-second `OIDCSessionInactivityTimeout` is kept as the default (`session_inactivity_timeout`); set it to `0` to disable the limit, or to another value to change it.
`OIDC_SESSION_MAX_DURATION=0` used to mean “same duration as the ID token” and now means “no limit”, so set an explicit duration if you relied on it.

## Native configuration

Since FreshRSS 1.32.0, set `auth_type` to `oidc` and configure the `oidc` array in `./FreshRSS/data/config.php`:

```php
'oidc' => [
	'provider_metadata_url' => 'https://id.example.net/.well-known/openid-configuration',
	'client_id' => 'freshrss',
	'client_secret' => '…',
],
```

* `provider_metadata_url`: The config URL. Usually looks like: `<issuer>/.well-known/openid-configuration`. Must use HTTPS, like the endpoints it advertises, and none of them may be a redirection.
* `client_id`: The OIDC client id from your issuer.
* `client_secret`: The OIDC client secret from your issuer. Optional for a public client using PKCE.
* `token_endpoint_auth_method`: Optional. How the client secret is sent to the provider: `client_secret_basic` or `client_secret_post`. Defaults to `client_secret_basic` when the provider supports it, so set it to `client_secret_post` if your client is registered with that method.
* `redirect_uri`: Optional. Callback URL of FreshRSS at the identity provider, with the trailing slash. Defaults to your `base_url` plus `/i/oidc/`, or to the address used to reach FreshRSS when `base_url` is empty.
	When FreshRSS is reachable under several addresses, e.g. a public domain and a local network IP, instead provide the array of the corresponding callback URLs, which must all be registered at the identity provider.
	Each authorization request then uses the configured callback matching the address used to reach FreshRSS, and falls back to the first one.
	The array can also be provided via the `OIDC_REDIRECT_URI` environment variable, with the URLs separated by whitespace.
* `scopes`: Optional. The OIDC scopes to request, separated by spaces (colons are also accepted). Defaults to `openid`. Make sure the scopes you pick contain whatever `remote_user_claim` you chose. For example, Authelia would require setting this value to `openid profile` to make `preferred_username` accessible.
* `remote_user_claim`: Optional. The claim to use as the username within FreshRSS. Defaults to `preferred_username`.
	⚠️ This claim decides which FreshRSS account is accessed, so it must be unique, and not editable by end-users at the identity provider.
	This is [not guaranteed for `preferred_username`](https://openid.net/specs/openid-connect-core-1_0.html#ClaimStability) by the OpenID Connect specification,
	so check the policy of your identity provider, or choose a claim controlled by your administrators.
	On its first login, a FreshRSS account is bound to the provider’s `sub` claim, so a different provider user renamed to the same claim cannot take over an existing account.
	Until then, whoever the identity provider presents with the name of an account gets it, including existing administrators, so log in once with those before letting other users in.
	To bind an account again, e.g. after changing identity provider, empty `oidc_sub` in `./FreshRSS/data/users/<name>/config.php`.
* `mail_claim`: Optional. The claim to use as the email address of the user. Defaults to `email`. Only used when the provider sets `email_verified` to `true`.
* `provider_end_session_endpoint`: Optional. URL of the identity provider’s logout endpoint, mainly for identity providers not publishing an `end_session_endpoint` in their metadata, such as Authelia. Logging out of FreshRSS then also ends the session at the identity provider, for instance `https://auth.example.net/logout?rd=https%3A%2F%2Ffreshrss.example.net%2F`. If the provider restricts the allowed `post_logout_redirect_uri` values, add `https://<your-domain>/i/` to its allow-list. Without such an endpoint, users are only logged out of FreshRSS, and the next login can be automatic.
* `session_max_duration`: Optional. Duration in seconds after which users are sent to the identity provider again, which is transparent while their session there is still valid. Defaults to `28800` (8 hours). `0` disables the limit, i.e. the login lasts as long as the FreshRSS session.
* `session_inactivity_timeout`: Optional. Duration in seconds of inactivity after which users are sent to the identity provider again, which is transparent while their session there is still valid. Defaults to `300` (5 minutes), like the previous Apache module; `0` disables the limit. A form submitted after that duration is refused.
* `auto_register`: Optional. Whether unknown identity-provider users are registered automatically on their first login. Defaults to the value of [`http_auth_auto_register`](09_AccessControl.md#http-authentication).
* `allow_insecure_http`: Optional. Set to `true` only for a trusted test setup, to accept provider URLs that are not HTTPS. Loopback addresses are always accepted.

Each value can be overridden by an environment variable of the same name in upper case, prefixed by `OIDC_`, e.g. `OIDC_PROVIDER_METADATA_URL`, `OIDC_CLIENT_ID` and `OIDC_CLIENT_SECRET`.
In Docker, `client_id` and `client_secret` can also be provided as [Docker secrets](https://github.com/FreshRSS/FreshRSS/blob/edge/Docker/README.md#docker-secrets), via `OIDC_CLIENT_ID_FILE` and `OIDC_CLIENT_SECRET_FILE`.

When [re-authentication](09_AccessControl.md) is required (`reauth_required`, enabled by default) before sensitive actions such as changing the configuration,
users are asked to log in again at the identity provider, which must then confirm it by returning the `auth_time` claim.
A normal login only counts as a recent authentication when it returns a recent `auth_time`.

> ℹ️ Unknown users are automatically registered on their first login unless [`auto_register`](#native-configuration) (or `http_auth_auto_register`) is disabled.
> With auto-registration enabled, any identity the provider will certify gets a FreshRSS account,
> and deleting a user does not prevent them from coming back: disable the user instead.
> If auto-registration is disabled, create the accounts beforehand; each account is bound to the first provider subject that logs in with its name.
>
> ⚠️ When the identity provider is only available on a local network, remember to add its hostname and port to the `internal_host_allowlist` configuration, like [for other internal URLs](09_AccessControl.md).

During installation, set as default user the exact value provided by the identity provider (e.g. `alice` when your identity is `alice`) to get administrator access on first login.
The value must match FreshRSS’s username format (`[0-9a-zA-Z_][0-9a-zA-Z_.@-]{1,38}`, ASCII, at most 39 characters).
The password can then be any value, as it is not used by OpenID Connect.
The OpenID Connect method is only selectable once the `oidc` configuration above is available, e.g. via the `OIDC_*` environment variables or in `./data/config.custom.php` before installing (see [the configuration documentation](17_configs_not_ui.md)). Otherwise, install with the form method, add the `oidc` configuration to `./data/config.php`, then switch the method in the authentication settings.

## Adding to existing installation

Follow the instructions above and make sure your admin username matches the original admin username used to install FreshRSS. Upon logging in after starting with OIDC enabled go to Settings->Administration->Authentication and if not already set change the Authentication Method to “OpenID Connect”.

## Identity Provider

See specific instructions for:

* Authentik: [here (freshrss.org)](16_OpenID-Connect-Authentik.md) or [here (goauthentik.io)](https://integrations.goauthentik.io/services/freshrss/)
* Authelia: [here (authelia.com)](https://www.authelia.com/integration/openid-connect/freshrss/)
* Pocket ID: [here (freshrss.org)](18_Pocket-ID.md)
