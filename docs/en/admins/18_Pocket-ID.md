# Setting up Pocket ID

**[Pocket ID](https://github.com/pocket-id/pocket-id)** is a simple OIDC provider that allows users to authenticate with their passkeys to your services.
(See [FreshRSS’ OpenID Connect documentation](16_OpenID-Connect.md)).

You can find more information in the [Pocket ID documentation](https://pocket-id.org/docs/introduction).

## 1. Create OAuth2/OpenID Provider

Click on **Add OIDC Client** in the Pocket ID Web UI:

![pocket-id-1](../img/admins/pocket-id-1.png)

Give the client a name. Under callback URLs, put the URL for your FreshRSS instance as such:
`https://freshrss.example.net/i/oidc/`.
(Optional) Upload a logo for the client. Click Save.

OIDC credentials for the client will be generated. Click *Show more details* to view all generated fields.
Keep this window open as these values will now need to be copied into your FreshRSS configuration.

![pocket-id-1](../img/admins/pocket-id-2.png)

## Step 2. Configure FreshRSS

Follow the [native OpenID Connect configuration](16_OpenID-Connect.md#native-configuration), with the credentials from the previous step:

```php
'oidc' => [
	'provider_metadata_url' => 'https://pocketid.example.net/.well-known/openid-configuration',
	'client_id' => '<POCKET_ID_CLIENT_ID>',
	'client_secret' => '<POCKET_ID_SECRET>',
	'scopes' => 'openid email profile',
],
```

> ℹ️ The Username used in Pocket ID must match the Username used in FreshRSS **exactly**. This also applies to case sensitivity.
As of version `0.24` of Pocket ID all Usernames are required to be entirely lowercase. FreshRSS allows for uppercase.
If a Pocket ID Username is `amanda` and your FreshRSS Username is `Amanda`, you will get a 403 error in FreshRSS and be unable to login.
As of version `1.25` of FreshRSS, it is not possible to change your username in the GUI.

## Step 3. Complete OIDC Setup

Back in your Pocket ID window, once your Pocket ID credentials are copied over, click *Save*.

If you are setting up a new instance of FreshRSS,
add the configuration above to `./data/config.custom.php` before running the installation wizard
(see [the configuration documentation](17_configs_not_ui.md)), then select OpenID Connect during setup.

If you are adding OIDC to an existing FreshRSS instance,
update `./FreshRSS/data/config.php` and switch the authentication method in the settings
(or with `./cli/reconfigure.php --auth-type oidc`).

If after adding to existing it still redirects to a login form after successful PocketID login, you will need to login as an admin and change the Authentication Method.
Go to Settings->Administration->Authentication and if not already set change the Authentication Method to “OpenID Connect”.

See [FreshRSS’ OpenID Connect documentation](16_OpenID-Connect.md) for more information.
