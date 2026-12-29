# FreshRSS core extensions

This directory contains some core extensions shipped with FreshRSS:

* `UserCSS`: [User CSS](https://freshrss.github.io/FreshRSS/en/users/05_Configuration.html#user-css)
* `UserJS`: [User JS](https://freshrss.github.io/FreshRSS/en/users/05_Configuration.html#user-js)
* `SyntheticData`: generation of reproducible fake datasets (dynamic OPML, Atom feeds, HTML articles) for tests, e.g. regression or performance tests, served through [`/api/misc.php`](https://github.com/FreshRSS/FreshRSS/blob/edge/lib/core-extensions/SyntheticData/extension.php).
	When FreshRSS self-consumes the generated data (e.g. as a dynamic OPML like in `tests/app/Controllers/syntheticDataE2eTest.php`), pass a `base` parameter containing the address by which the FreshRSS instance can reach itself (e.g. an internal Docker address), and authorise that `host:port` in `internal_host_allowlist`, as the browser-facing address is typically unreachable from inside.

For custom third-party extensions, use the `./FreshRSS/extensions/` directory instead.
