# Sauvegarde

## Que sauvegarder

- `./data/` - **requis**. Vous pouvez ignorer `cache/` ; FreshRSS le reconstruit.
- `./extensions/` - **recommandé** si vous utilisez des extensions tierces.
- `./i/themes/` - **facultatif**, uniquement si vous avez ajouté des thèmes personnalisés.
- **Base de données externe** (MySQL, MariaDB, PostgreSQL) - à sauvegarder séparément avec [`./cli/db-backup.php`](#sauvegarder-la-base-de-données) (format SQLite portable, par utilisateur) ou `mysqldump`/`pg_dump`. SQLite est inclus dans `./data/` ci-dessus.

Tous les autres dossiers font partie du code source et sont rétablis par une nouvelle installation ou une mise à jour.

## Sauvegarde complète de l’installation

À faire avant une mise à jour.

Les commandes suivantes supposent que votre répertoire FreshRSS est `/usr/share/FreshRSS` ; remplacez ce chemin par le vôtre si FreshRSS est installé ailleurs.

> ℹ️ Il est plus sûr d’arrêter votre serveur web et cron pendant les opérations de maintenance.

### Sauvegarder la base de données

Sauvegardez la base de données de chaque utilisateur dans `./data/users/*/backup.sqlite` :

```sh
cd /usr/share/FreshRSS/
./cli/db-backup.php
```

### Sauvegarder tous les fichiers

Placez la sauvegarde dans votre répertoire personnel :

```sh
cd ~
```

Créez une archive tar compressée avec gzip du répertoire FreshRSS :

```sh
tar -czf FreshRSS-backup.tgz -C /usr/share/FreshRSS/ .
```

### Restaurer les fichiers à partir d’une sauvegarde

Extrayez la sauvegarde dans votre répertoire FreshRSS :

```sh
tar -xzf ~/FreshRSS-backup.tgz -C /usr/share/FreshRSS/
```

### Restaurer une sauvegarde de la base de données

Restaurez la base de données de chaque utilisateur à partir de `./data/users/*/backup.sqlite` :

```sh
cd /usr/share/FreshRSS/
./cli/db-restore.php --delete-backup --force-overwrite
```

## Export SQLite automatique et périodique

Pour des sauvegardes régulières sur le serveur, indépendantes de la procédure ponctuelle de migration `db-backup.php` / `db-restore.php`, activez l’export SQLite automatique dans `./data/config.php` :

```php
'auto_sqlite_export' => [
    'enabled' => true,
    'retention' => 7,
],
```

Planifiez-le ensuite (par exemple avec cron) :

```sh
./cli/export-sqlite-auto.php
```

Chaque exécution écrit `./data/users/<username>/sqlite-backups/<YYYYMMDDTHHMMSSZ>.sqlite` (UTC) pour chaque utilisateur et supprime les fichiers les plus anciens pour n’en garder que le nombre défini par `retention`.

## Migrer la base de données

Commencez par sauvegarder les bases de données de tous les utilisateurs dans des fichiers SQLite :

```sh
cd /usr/share/FreshRSS/
./cli/db-backup.php
```

Modifiez la configuration de votre base de données :

- pour changer de type de base de données (p. ex. de MySQL à PostgreSQL), modifiez `./data/config.php` en conséquence.
- pour passer à une nouvelle version majeure de PostgreSQL, après une sauvegarde de PostgreSQL, supprimez l’ancienne instance et démarrez-en une nouvelle (supprimez le volume PostgreSQL si vous utilisez Docker).

Restaurez les bases de données de tous les utilisateurs à partir des fichiers SQLite :

```sh
cd /usr/share/FreshRSS/
./cli/db-restore.php --delete-backup --force-overwrite
```

Voir aussi notre [documentation Docker sur la migration de la base de données](https://github.com/FreshRSS/FreshRSS/blob/edge/Docker/README.md#migrate-database) (en anglais).

## Sauvegarder certains contenus

### Paramètres uniquement

Pour ne sauvegarder que les paramètres, enregistrez les fichiers suivants en conservant leurs chemins d’origine.

- `./data/config.php` pour les paramètres de l’installation.
- `./data/users/<username>/config.php` pour les paramètres de chaque utilisateur.

Gardez ces copies privées, car les fichiers de configuration peuvent contenir des identifiants.
Pour conserver aussi les abonnements, [exportez la liste des flux](#export-de-la-liste-des-flux) de chaque utilisateur.
Utilisez la [sauvegarde complète](#sauvegarde-complète-de-linstallation) pour préserver l’ensemble de l’installation, y compris ses bases de données.

### Export de la liste des flux

Vous pouvez exporter votre liste de flux au format OPML depuis l’interface web ou depuis l’[interface en ligne de commande](https://github.com/FreshRSS/FreshRSS/blob/edge/cli/README.md).

Outre les paramètres OPML standard, l’export comprend certains paramètres de flux propres à FreshRSS grâce à des [extensions OPML](../../en/developers/OPML.md) (en anglais),
comme un intervalle d’actualisation explicite ou la désactivation du flux (`frss:ttl`), les règles de moissonnage du Web et (pour les exports privés) des options cURL comme l’agent utilisateur.
Les flux qui utilisent l’intervalle d’actualisation par défaut n’ont pas d’attribut `frss:ttl`, et utiliseront l’intervalle par défaut de l’utilisateur qui les importe.
Tous les paramètres des flux ne sont pas inclus.

Pour un export complet comprenant tous les paramètres, utilisez l’export SQLite décrit ci-dessous.

### Exporter vos données

#### MySQL ou MariaDB

Vous pouvez utiliser [phpMyAdmin](https://www.phpmyadmin.net/) ou `mysqldump`. Remplacez `<db_user>` par le nom d’utilisateur de votre base de données, `<db_host>` par le nom d’hôte du serveur de base de données et `<freshrss_db>` par le nom de la base de données FreshRSS :

```sh
mysqldump --skip-comments --disable-keys --user=<db_user> --password --host <db_host> --result-file=freshrss.dump.sql --databases <freshrss_db>
```

#### Toute base de données

Exportez votre base de données dans un fichier SQLite avec l’[interface en ligne de commande](https://github.com/FreshRSS/FreshRSS/blob/edge/cli/README.md) :

```sh
./cli/export-sqlite-for-user.php --user <username> --filename </path/to/db.sqlite>
```

Réimportez le fichier SQLite dans votre base de données :

```sh
./cli/import-sqlite-for-user.php --user <username> --filename </path/to/db.sqlite>
```

> ℹ️ Le nom du fichier de base de données doit avoir l’extension `.sqlite` pour que les deux commandes fonctionnent.

Cette procédure d’export et d’import est utile lorsque vous devez :

- exporter entièrement un utilisateur,
- sauvegarder votre service,
- migrer le service vers un autre serveur,
- changer de type de base de données,
- réparer une base de données corrompue.
