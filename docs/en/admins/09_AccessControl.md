# Access control

FreshRSS offers the following methods of access control: Form Authentication using a standard HTML form, HTTP based Authentication, OpenID Connect, or an uncontrolled state with no authentication required.

## Server-side feed fetching & security considerations

FreshRSS fetches RSS feeds using server-side HTTP requests (via the cURL library).
This design allows users to subscribe to feeds hosted not just on the public internet, but also on internal or private networks.
For example, many users connect FreshRSS to tools like RSS-Bridge, cron jobs, or local automation services such as Node-RED, all of which may run on `localhost` or internal IPs.

In self-hosted, single-user setups, this behaviour is expected and usually safe.
However, in **multi-user or public-facing instances**, this same functionality can introduce a potential security risk known as **Server-Side Request Forgery (SSRF)**.

In an SSRF scenario, a malicious user could submit a feed URL that points to internal network services, such as:

* `http://127.0.0.1` (loopback)
* `http://169.254.169.254` (cloud metadata services)
* Other services not meant to be exposed externally

FreshRSS blocks these unsafe requests by default, due to the security risks written above, though certain hosts can be excluded from the block by going to `Settings > System configuration` and making changes to the internal host allowlist.
Entries are separated by newlines, and must be a `host:port` combination, for example `127.0.0.1:8080`, `rss-bridge:80` or a CIDR notation (`0.0.0.0/0` to allow any IPv4, `::/0` to allow any IPv6).
Another option is to set an `INTERNAL_HOST_ALLOWLIST` environment variable (e.g. in your docker-compose file). The entries there are separated by whitespace instead.
Adding `*` disables the SSRF check completely (unsafe).

The same allowlist is needed for HTTP and SOCKS proxies:
for instance, a proxy `socks5h://127.0.0.1:1080` is blocked unless its location is allowed.

With PHP 8.4+ (and cURL 7.80+), FreshRSS also checks the address that cURL is really connected to, just before sending each request (also for feeds).
So if the `curl_options` of the system configuration send the connections elsewhere with `CURLOPT_CONNECT_TO`, the address they go to must be allowed too when it is on a local network,
e.g. `192.168.1.10:8080` for `CURLOPT_CONNECT_TO => ['example.net:443:192.168.1.10:8080']`.
A Unix socket (`CURLOPT_UNIX_SOCKET_PATH`) needs no entry.

### Recommended additional mitigations for shared/public setups

Although there are already existing mitigations for SSRF, some extra steps can be taken for more safety:

* Run FreshRSS behind a firewall or reverse proxy that blocks access to internal IP ranges
* Use container isolation or a virtual network to prevent access to sensitive endpoints
* Avoid exposing your FreshRSS instance directly to the internet unless you fully trust all users

These steps are not necessary for trusted, single-user deployments, but are strongly advised in shared environments.

> _Note: For Docker-based deployments, `localhost` refers to the container’s internal network._


## Form Authentication

Form Authentication is using a standard HTML form, it does not require any JavaScript since FreshRSS v1.31.0. It will work on any supported version of PHP.

This option requires nothing more than selecting Form Authentication during installation, and properly configured PHP sessions.

## HTTP Authentication

You may also choose to use HTTP Authentication provided by your web server.[^1]

If you choose to use this option, create a `./p/i/.htaccess` file with a matching `.htpasswd` file.

You can also use any authentication backend as long as your web server exposes the authenticated user through the `REMOTE_USER` variable.

By default, new users allowed by HTTP Basic Auth will automatically be created in FreshRSS the first time they log in.
You can disable auto-registration of new users by setting `http_auth_auto_register` to `false` in the configuration file.
When using auto-registration, you can optionally use the `http_auth_auto_register_email_field` to specify the name of a web server
variable containing the email address of the authenticated user (e.g. `REMOTE_USER_EMAIL`).

## External Authentication

You may also use the `Remote-User` or `X-WebAuth-User` HTTP headers to integrate with a reverse-proxy’s authentication.

To enable this feature, you need to add the IPs (or ranges in CIDR notation) of your trusted proxy in the `trusted_sources` configuration option.

You may alternatively pass a `TRUSTED_PROXY` environment variable, which is a space-separated list of IPs or CIDR notations like this: `192.168.1.10 ::1/128`.
The format is largely compatible with [Apache’s `mod_remoteip` `RemoteIPInternalProxy`](https://httpd.apache.org/docs/current/mod/mod_remoteip.html#remoteipinternalproxy), except that domain names are not supported and will be silently ignored.

> ☠️ WARNING: FreshRSS will trust any IP configured in the `trusted_sources` option and/or the `TRUSTED_PROXY` environment variable. If your proxy isn’t properly secured, an attacker could simply attach this header and get admin access.

### Authentik Proxy Provider

If you wish to use external authentication with [Authentik](https://goauthentik.io/),
you will need to configure a [Proxy Provider](https://docs.goauthentik.io/add-secure-apps/providers/proxy/) with a _Property Mapping_ that tells Authentik to inject the `X-WebAuth-User` HTTP header.
You can do so with the following expression:

```python
return {
    "ak_proxy": {
        "user_attributes": {
            "additionalHeaders": {
                "X-WebAuth-User": request.user.username,
            }
        }
    }
}
```

See also another option for Authentik, [using the OAuth2 Provider with OpenID](16_OpenID-Connect-Authentik.md).

## No Authentication

Not using authentication on your server is dangerous, as anyone with access to your server would be able to make changes as an admin.
It is never advisable to not use any form of authentication, but **never** choose this option on a server that is able to be accessed outside of your home network.

## OpenID Connect

OpenID Connect is supported natively by FreshRSS, and configured in the `./data/config.php` file:

* See [dedicated section](16_OpenID-Connect.md).

## Protection against brute-force attacks with fail2ban

FreshRSS replies to failed logins with HTTP status `403` (Web interface, also for the reauthentication and refused forms such as an expired CSRF token)
and `401` (Google Reader API), which [fail2ban](https://github.com/fail2ban/fail2ban) can find in the access log of the Web server or of the reverse proxy
(common or combined log format, e.g. Apache, nginx, Traefik).

Count any `POST` request answered with `401` or `403`, rather than the URL of the login form:
the same login is also reachable through other URLs (parameters in another order, in the body of the request, percent-encoded…), which a pattern on the URL would miss.
Use a log with only the requests of FreshRSS (e.g. its own virtual host).

`/etc/fail2ban/filter.d/freshrss.conf`:

```ini
[Definition]
# The optional prefix is for logs read from the systemd journal
failregex = ^(?:\S+ \S+\[\d+\]: )?<HOST> \S+ \S+ \[[^\]]*\] "POST [^"]*" 40[13](?:\s|$)
ignoreregex =
```

`/etc/fail2ban/jail.d/freshrss.local`:

```ini
[freshrss]
enabled = true
filter = freshrss
port = http,https
logpath = /var/log/apache2/freshrss_access.log
maxretry = 10
findtime = 10m
bantime = 1h
```

Test the filter with `fail2ban-regex /var/log/apache2/freshrss_access.log freshrss`.

With the official Docker image:

* The access log goes to the standard output of the container: use the log of your reverse proxy, or the [journald logging driver](https://docs.docker.com/engine/logging/drivers/journald/) of Docker
	(`logging: driver: journald` in Docker Compose) with `backend = systemd` and `journalmatch = CONTAINER_NAME=freshrss` in the jail instead of `logpath`.
* The log shows the client address given in `X-Forwarded-For` by the proxies of `TRUSTED_PROXY` (private networks by default):
	if clients can also reach the container directly from such a network, restrict `TRUSTED_PROXY` to the address of your reverse proxy,
	otherwise they can make fail2ban ban another address.
* Bans in the default `input` chain do not apply to the ports published by Docker: add `banaction = nftables[chain_hook=forward]` to the jail
	(default firewall of fail2ban in Debian and Ubuntu), or `chain = DOCKER-USER` with `banaction = iptables-multiport`.
	There, `port` is the port inside the container (80).

The Fever API replies to failed logins with `200` and `"auth":0` (as its clients expect), so they are not in the access log as such,
but FreshRSS logs them in `./data/users/_/log_api.txt` (and in the output of the Docker container), with the address of the client as determined by the Web server last.
`/etc/fail2ban/filter.d/freshrss-fever.conf`:

```ini
[Definition]
failregex = \[warning\] --- Fever API: wrong credentials! Remote IP address=\S*, client IP address=<HOST>$
ignoreregex =
```

And a second jail, `[freshrss-fever]` with `filter = freshrss-fever` and `logpath = /path/to/FreshRSS/data/users/_/log_api.txt` (or the same `journalmatch` with Docker).

Failed logins of the Web form are also logged in `./data/users/_/log.txt` (and in the output of the Docker container), with the address of the client as determined by the Web server last
(`ip_address=` is the address of the connection, so the one of the reverse proxy behind a proxy).
Instead of the access log, `/etc/fail2ban/filter.d/freshrss-log.conf`:

```ini
[Definition]
failregex = \[warning\] --- (?:Invalid session during login|Invalid user name|Password mismatch) for user=\S+, ip_address=\S*, client_ip_address=<HOST>$
ignoreregex =
```

## Hints

You can switch your authentication method at any time by editing the `./data/config.php` file, on the line that begins `'auth_type'`.

[^1]: See [the Apache documentation](https://httpd.apache.org/docs/trunk/howto/auth.html)
