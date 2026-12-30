# Mise à jour

Cette page décrit la procédure générale ; pour les commandes propres à Linux, voir [Mise à jour sous Linux](../../en/admins/07_LinuxUpdate.md) (en anglais).

> ℹ️ Mettez à jour version par version (p. ex. depuis 1.26.0, passez à 1.27.1 avant 1.28.1) et vérifiez que FreshRSS fonctionne après chaque étape. L’interface web suit ce chemin automatiquement ; avec git ou une archive ZIP, choisissez vous-même les versions intermédiaires.

## Sauvegarder

Avant la mise à jour, sauvegardez :

- `./data/`
- `./extensions/` si vous utilisez des extensions tierces
- `./i/themes/` si vous avez des thèmes personnalisés
- Votre base de données, si vous utilisez MySQL, MariaDB ou PostgreSQL

Voir la [page sur les sauvegardes](05_Backup.md) pour la liste complète et les procédures.

## Avec l’interface web

Les mises à jour depuis l’interface web nécessitent que le groupe ait les droits d’écriture sur le dossier source de FreshRSS.

Connectez-vous en tant qu’administrateur, ouvrez le menu des paramètres (en haut à droite), puis, dans la section « Administration », choisissez « Mise à jour » et appuyez sur « Vérifier les mises à jour ».
La page est aussi accessible à l’adresse `http://<votre_serveur>/i/?c=update`. Elle permet de rechercher une nouvelle version et de l’appliquer, si elle est disponible.

## Avec git

Utilisez git pour mettre à jour, changer de branche ou passer à une version précise. Depuis le répertoire d’installation de FreshRSS :

> ⚠️ Assurez-vous que votre sauvegarde se trouve hors du répertoire de FreshRSS avant de commencer.

```sh
git fetch --all
git reset --hard          # annule les modifications locales des fichiers suivis
git clean -f -d           # supprime les fichiers non suivis (thèmes personnalisés, extensions, modifications locales)
git checkout edge         # ou `latest` pour les publications versionnées, ou un tag comme `1.27.1` pour une version précise
git pull --ff-only        # à ignorer pour un tag
```

Réappliquez ensuite le propriétaire et les droits des fichiers.

Voir [Mise à jour sous Linux](../../en/admins/07_LinuxUpdate.md#using-git) (en anglais) pour la même procédure avec `sudo` et le script d’aide aux droits de FreshRSS.

## Avec une archive ZIP

La mise à jour à partir d’une archive ZIP convient à toute installation depuis les sources.

1. Téléchargez la dernière [publication continue](https://github.com/FreshRSS/FreshRSS/archive/refs/heads/edge.zip) ou [publication versionnée (lent)](https://github.com/FreshRSS/FreshRSS/archive/refs/heads/latest.zip) et extrayez-la (pour une version précise, utilisez la [page des versions](https://github.com/FreshRSS/FreshRSS/releases)). L’archive contient un dossier racine `FreshRSS-X.Y.Z/`.
2. Copiez le contenu extrait dans votre répertoire FreshRSS en écrasant les fichiers existants. Vos données utilisateur, vos extensions et vos thèmes personnalisés sont conservés.
3. Réappliquez le propriétaire et les droits des fichiers.

Notez que cette copie ne supprime pas les fichiers retirés des versions plus récentes ; en pratique, cela pose rarement problème.

## Avec Docker

Si vous utilisez FreshRSS avec Docker, voir [comment mettre à jour](https://github.com/FreshRSS/FreshRSS/blob/edge/Docker/README.md#how-to-update) dans le README de Docker (en anglais).
