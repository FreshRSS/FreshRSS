# OpenID Connect (OIDC)

See: [What is OpenID Connect?](https://openid.net/developers/how-connect-works/).

This is one of the [access control methods](09_AccessControl.md) supported by FreshRSS.

FreshRSS provides OIDC support natively, working with any Web server.
The callback URL is `https://<your-domain>/i/oidc/`.

## Migration from the Apache module

Installations previously using the Apache module `mod_auth_openidc` keep working with the native OpenID Connect support:
the `OIDC_*` environment variables documented below are still supported, including the Docker secrets [`_FILE` variables](https://github.com/FreshRSS/FreshRSS/blob/edge/Docker/README.md#docker-secrets),
and the callback URL is unchanged, so the client configuration on the identity provider side remains valid as well.

1. Switch `auth_type` from `http_auth` to `oidc`, e.g. `./cli/reconfigure.php --auth-type oidc`.
2. Optionally, move the OpenID Connect values from the environment variables to the `oidc` array of `./FreshRSS/data/config.php`, as described below.
3. Delete the variables that were specific to the Apache module: `OIDC_ENABLED`, `OIDC_CLIENT_CRYPTO_KEY`, `OIDC_SESSION_INACTIVITY_TIMEOUT`, `OIDC_SESSION_TYPE`, `OIDC_DEFAULT_URL` and `OIDC_X_FORWARDED_HEADERS`.

## Native configuration

Since FreshRSS 1.31.1, set `auth_type` to `oidc` and configure the `oidc` array in `./FreshRSS/data/config.php`:

```php
'oidc' => [
	'provider_metadata_url' => 'https://id.example.net/.well-known/openid-configuration',
	'client_id' => 'freshrss',
	'client_secret' => '…',
],
```

* `provider_metadata_url`: The config URL. Usually looks like: `<issuer>/.well-known/openid-configuration`
* `client_id`: The OIDC client id from your issuer.
* `client_secret`: The OIDC client secret from your issuer.
* `redirect_uri`: Optional. Defaults to your `base_url` plus `/i/oidc/`.
* `scopes`: Optional. The OIDC scopes to request, separated by spaces (colons are also accepted). Defaults to `openid`. Make sure the scopes you pick contain whatever `remote_user_claim` you chose. For example, Authelia would require setting this value to `openid profile` to make `preferred_username` accessible.
* `remote_user_claim`: Optional. The claim to use as the username within FreshRSS. Defaults to `preferred_username`.
	⚠️ This claim decides which FreshRSS account is accessed, so it must be unique, and not editable by end-users at the identity provider.
	This is [not guaranteed for `preferred_username`](https://openid.net/specs/openid-connect-core-1_0.html#ClaimStability) by the OpenID Connect specification,
	so check the policy of your identity provider, or choose a claim controlled by your administrators.
* `mail_claim`: Optional. The claim to use as the email address of the user. Defaults to `email`. Ignored when the provider sets `email_verified` to anything other than `true`.
* `provider_end_session_endpoint`: Optional. URL of the identity provider’s logout endpoint, mainly for identity providers not publishing an `end_session_endpoint` in their metadata, such as Authelia. Logging out of FreshRSS then also ends the session at the identity provider, for instance `https://auth.example.net/logout?rd=https%3A%2F%2Ffreshrss.example.net%2F`.
* `session_max_duration`: Optional. Duration in seconds after which users are sent to the identity provider again, which is transparent while their session there is still valid. Defaults to `28800` (8 hours). `0` disables the limit, i.e. the login lasts as long as the FreshRSS session.

Each value can be overridden by an environment variable of the same name in upper case, prefixed by `OIDC_`, e.g. `OIDC_PROVIDER_METADATA_URL`, `OIDC_CLIENT_ID` and `OIDC_CLIENT_SECRET`.
In Docker, `client_id` and `client_secret` can also be provided as [Docker secrets](https://github.com/FreshRSS/FreshRSS/blob/edge/Docker/README.md#docker-secrets), via `OIDC_CLIENT_ID_FILE` and `OIDC_CLIENT_SECRET_FILE`.

When [re-authentication](09_AccessControl.md) is required (`reauth_required`, enabled by default) before sensitive actions such as changing the configuration,
users are asked to log in again at the identity provider, which must then confirm it by returning the `auth_time` claim.

> ℹ️ Unknown users are automatically registered on their first login, unless [`http_auth_auto_register`](09_AccessControl.md#http-authentication) is set to `false`.
>
> ⚠️ When the identity provider is only available on a local network, remember to add its hostname and port to the `internal_host_allowlist` configuration, like [for other internal URLs](09_AccessControl.md).

During installation, set as default user the exact value provided by the identity provider (e.g. `alice` when your identity is `alice`) to get administrator access on first login.
The password can then be any value, as it is not used by OpenID Connect.

## Identity Provider

See specific instructions for:

* Authentik: [here (freshrss.org)](16_OpenID-Connect-Authentik.md) or [here (goauthentik.io)](https://integrations.goauthentik.io/services/freshrss/)
* Authelia: [here (authelia.com)](https://www.authelia.com/integration/openid-connect/freshrss/)
* Pocket ID: [here (freshrss.org)](18_Pocket-ID.md)
