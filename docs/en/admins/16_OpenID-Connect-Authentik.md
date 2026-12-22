# Setting up Authentik

**[authentik](https://goauthentik.io/)** is an open-source Identity Provider compatible with OpenID Connect (OIDC) (see [FreshRSS’ OpenID Connect documentation](16_OpenID-Connect.md)).

These steps were checked with authentik 2026.11.
The [authentik integrations documentation](https://integrations.goauthentik.io/media/freshrss/) also has a page, but for older versions of FreshRSS, using an Apache module.

## Step 1. Create the application in Authentik

In the admin interface of Authentik, open *Applications > Applications* and click *New Application*:

1. *Application*: give it a name and a slug, such as `freshrss`. The slug is part of the URL needed in step 2.
2. *Choose a Provider*: select *OAuth2/OpenID Provider*.
3. *Configure Provider*:
	* *Authorization Flow*: `default-provider-authorization-implicit-consent`, or the *explicit* one to ask users for their consent.
	* *Client Type*: *Confidential*. Copy the *Client ID* and the *Client Secret* for step 2.
	* *Redirect URIs/Origins*: click *Add entry* and enter your `base_url` followed by `/i/oidc/`, e.g. `https://freshrss.example.net/i/oidc/`.
		The trailing slash is required, and the port number only if it is in your `base_url`.
	* *Signing Key*: select one (RSA or ECDSA), such as `authentik Self-signed Certificate`.
		Without it, or with an *Encryption Key*, FreshRSS refuses the login with “invalid ID token”.

	![authentik-configure-provider](../img/admins/authentik-01.png)

4. *Configure Bindings*: bind the groups or users allowed to access FreshRSS. Without any binding, all the users of Authentik have access.

	![authentik-configure-bindings](../img/admins/authentik-02.png)

5. *Review and Submit Application*: click *Create Application*, then *View Provider*, and copy the *OpenID Configuration URL* for step 2.

> ⚠️ When migrating from the Apache module, which needed the port number (`https://freshrss.example.net:443/i/oidc/`),
> add the redirect URI without it, otherwise Authentik shows a “Redirect URI Error”.

### Logout

By default, logging out of FreshRSS does not log out of Authentik. To log out of both, edit the provider:

* *Advanced flow settings > Invalidation Flow*: select `default-invalidation-flow`.
* *Redirect URIs/Origins*: optionally, to come back to FreshRSS afterwards, add an entry of type *Post Logout*, e.g. `https://freshrss.example.net/i/`.
	With the default invalidation flow, it would log users in again immediately.

## Step 2. Configure FreshRSS

Follow the [native OpenID Connect configuration](16_OpenID-Connect.md#native-configuration), with the values from the previous step:

```php
'oidc' => [
	'provider_metadata_url' => 'https://authentik.example.net/application/o/freshrss/.well-known/openid-configuration',
	'client_id' => 't48O5c6z2Ia1XXXXXXX',
	'client_secret' => 'tDUhtfgxY5mCIZ1M1ItauXXXXX',
	'scopes' => 'openid profile',
],
```

* The `profile` scope provides `preferred_username`, i.e. the Authentik username, which users cannot change by default.
* If Authentik is on a local network (including a Docker network), add it to `internal_host_allowlist`, e.g. `authentik.example.net:443`.
* If the HTTPS certificate of Authentik is issued by your own certificate authority, FreshRSS must trust it (see `ca-certificates.crt` below).

### Docker Compose

This is a full example with the Traefik reverse proxy, using environment variables instead of the `oidc` array, with the client ID and secret in an `.env` file.

```yaml
volumes:
  freshrss-data:
  freshrss-extensions:

networks:
  traefik_proxy:
    name: traefik_proxy
    external: true

services:
  freshrss:
    image: freshrss/freshrss:edge
    container_name: freshrss
    hostname: freshrss
    networks:
      - traefik_proxy
    restart: unless-stopped
    logging:
      options:
        max-size: 10m
    volumes:
      - freshrss-data:/var/www/FreshRSS/data
      - freshrss-extensions:/var/www/FreshRSS/extensions
      # Only if the HTTPS certificate of Authentik is issued by your own certificate authority, trusted by the host:
      # - /etc/ssl/certs/ca-certificates.crt:/etc/ssl/certs/ca-certificates.crt:ro
    environment:
      TZ: America/Chicago
      CRON_MIN: '1,31'
      TRUSTED_PROXY: 172.18.0.30 # internal Docker traefik IP address, could use 172.18.0.1/24 instead to allow the entire internal Docker network to proxy
      OIDC_PROVIDER_METADATA_URL: https://authentik.example.net/application/o/freshrss/.well-known/openid-configuration
      OIDC_CLIENT_ID: ${OIDC_CLIENT_ID}
      OIDC_CLIENT_SECRET: ${OIDC_CLIENT_SECRET}
      OIDC_SCOPES: openid profile
      # Only if Authentik is on a local network:
      # INTERNAL_HOST_ALLOWLIST: authentik.example.net:443
    labels:
      - "traefik.enable=true"
      - "traefik.docker.network=traefik_proxy"
      - "traefik.http.routers.freshrss.rule=Host(`freshrss.example.net`)"
      - "traefik.http.routers.freshrss.entrypoints=https"
      - "traefik.http.routers.freshrss.tls.certresolver=myresolver"
      - "traefik.http.routers.freshrss.service=freshrss"
      - "traefik.http.services.freshrss.loadbalancer.server.port=80"
```

## Step 3. Enable OIDC

* New installation: provide the configuration above beforehand, by environment variables or in `./data/config.custom.php` (see [the configuration documentation](17_configs_not_ui.md)),
	then select *OpenID Connect* during the setup, with your Authentik username as default user.
* Existing installation: select *OpenID Connect* in the authentication settings, or run `./cli/reconfigure.php --auth-type oidc`.
	Your FreshRSS username must be the same as in Authentik.

See [FreshRSS’ OpenID Connect documentation](16_OpenID-Connect.md) for more information.
