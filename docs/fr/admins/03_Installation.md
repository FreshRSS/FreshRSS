# Instructions générales d’installation

Ces instructions donnent les grandes lignes de l’installation de FreshRSS. Si vous n’avez pas encore de serveur web et n’avez jamais eu l’occasion d’en configurer un, vous pouvez consulter le [tutoriel pas à pas pour installer FreshRSS sur Debian 9/Ubuntu 16.04](../../en/admins/06_LinuxInstall.md) (en anglais).

Avant de commencer, assurez-vous d’avoir lu les [prérequis](02_Prerequisites.md) de FreshRSS. Par commodité, `.` désigne le répertoire dans lequel se trouve votre installation de FreshRSS.

1. Si aucun serveur web ne tourne encore sur l’ordinateur utilisé, vous devez d’abord installer et configurer un serveur web, une version de PHP et une base de données adaptée, comme indiqué dans les prérequis. Si vous utilisez NGINX en particulier, n’oubliez pas que FreshRSS a besoin de certaines variables pour fonctionner correctement : pensez à consulter notre fichier de configuration. [Des exemples de fichiers de configuration Apache et Nginx sont disponibles ici](../../en/admins/10_ServerConfig.md) (en anglais).

2. Téléchargez la version de FreshRSS de votre choix, ou récupérez-la avec git. Placez FreshRSS à un endroit où le processus PHP peut écrire dans le dossier `./data/`, par exemple `/var/www/FreshRSS`, puis créez un lien symbolique du dossier `./p/` vers la racine de votre serveur web.[^1] Évitez de placer le dossier `./data/`, qui doit être accessible en écriture, sous un chemin système en lecture seule comme `/usr/share/`, à moins que votre service PHP-FPM ne soit explicitement configuré pour y autoriser l’écriture.

3. Attribuez le dossier FreshRSS à l’utilisateur de votre serveur web (souvent `www-data`). Donnez au groupe les droits de lecture sur tous les fichiers de `.`[^2], et les droits d’écriture sur `./data/`.

4. Installez les modules PHP nécessaires. Une liste précise et à jour se trouve dans [le Dockerfile](https://github.com/FreshRSS/FreshRSS/blob/edge/Docker/Dockerfile#L15-L16).

5. Créez une base de données pour FreshRSS. Notez le nom d’utilisateur et le mot de passe de cette base : ils vous seront demandés pendant l’installation !

6. Avec un navigateur web pris en charge, ouvrez l’adresse à laquelle vous avez installé le serveur pour terminer l’installation depuis l’interface graphique.[^3]

7. Des paramètres avancés peuvent être personnalisés dans les fichiers de configuration :
	* [la configuration de votre instance](https://github.com/FreshRSS/FreshRSS/blob/edge/config.default.php#L3-L5), dans `./data/config.custom.php` avant l’installation, ou dans `./data/config.php` après l’installation ;
	* [la configuration par défaut des nouveaux utilisateurs](https://github.com/FreshRSS/FreshRSS/blob/edge/config-user.default.php#L3-L5), dans `./data/config-user.custom.php`, ou dans `./data/users/*/config.php` pour les utilisateurs existants ;
	* [l’ensemble de flux par défaut des nouveaux utilisateurs](https://github.com/FreshRSS/FreshRSS/blob/edge/opml.default.xml#L2-L5), dans `./data/opml.xml`.

---

[^1]: Veillez à n’exposer que le dossier `./p/` sur le Web, car les autres répertoires contiennent des données personnelles et sensibles.

[^2]: Si vous souhaitez autoriser les mises à jour depuis l’interface web, donnez aussi au groupe les droits d’écriture sur ce dossier.

[^3]: Si votre serveur est `http://example.net`, cette adresse peut être `http://example.net/p/` si vous n’avez pas suivi notre conseil précédent de n’exposer que le dossier `./p/`.
