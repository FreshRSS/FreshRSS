# Frequently asked questions

We may not have answered all of your questions in the previous sections. The FAQ contains some questions that have not been answered elsewhere.

## Promoting a user to admin

At the moment, there can be only one *admin* user for the system.
Thus promoting one user to *admin* demotes the current *admin* user.

The recommended way of promoting a user is with the help of the CLI tool.
You only have to do is to run the following command:
```sh
./cli/reconfigure.php --default_user <username>
```

Alternatively, you can edit configuration files manually.
To do so, you need to change the *default_user* value in the file *./data/config.php*.
As the file is a PHP file, you have to make sure that it’s still valid after the update by running the following command:
```sh
php -l ./data/config.php
```

## Disabling self-registration

Users can register directly on the login screen only if the configuration allows them.
Under *Administration* > *System configuration*, you have access to *Max number of accounts*.
As stated on that page, there is no limitation if you input **0**, thus allowing any number of user to self-register.
If you input any other number, you will create a limitation on self-registering users.
That means that as soon as the limit is reached, users cannot self-register but they can still be registered by the *admin* user.
Using the value **1**, disables the self-registration since the spot is used by the *admin* user.

## Several instances on the same host

Browsers share cookies between the ports of a host (e.g. `https://example.net:8080/` and `https://example.net:8081/`).
So that several FreshRSS instances on the same host do not log each other out, the names of the login cookies are specific to each instance:
`FreshRSS_<id>` for the session, and `FreshRSS_login_<id>` for *Keep me logged in*, where `<id>` is derived from the `salt` in `./data/config.php`
(the names were `FreshRSS` and `FreshRSS_login` before FreshRSS 1.31.1).
Copies of an instance with the same `./data/config.php` keep the same names.

Rules that match these cookies (e.g. in a reverse proxy, or in a fail2ban filter) need to match the new names, e.g. with a pattern like `FreshRSS_[0-9a-f]+=`.
