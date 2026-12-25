# Prérequis du serveur

FreshRSS est une application web. Il vous faut donc un serveur web pour la faire fonctionner. FreshRSS est très peu exigeant : il devrait tourner sur la plupart des hébergements mutualisés, ou sur n’importe quel vieil ordinateur que vous auriez sous la main.

Avant d’installer FreshRSS, vous devez vérifier que votre serveur peut le faire fonctionner. Si votre serveur remplit les conditions et que FreshRSS ne fonctionne pas, contactez-nous pour trouver une solution.

| Logiciel        | Recommandé              | Fonctionne aussi avec   |
| --------------- | ----------------------- | ----------------------- |
| Serveur web     | **Apache 2.4**          | nginx, lighttpd |
| PHP             | **PHP 8.4+**            | PHP 8.2+ ; FreshRSS 1.30.4 : PHP 8.1+ |
| Modules PHP     | Requis : libxml, cURL, JSON, PDO avec le pilote de votre base de données (PDO_SQLite, PDO_PgSQL ou PDO_MySQL), PCRE et ctype.<br />Requis (32 bits seulement) : GMP <br />Recommandés : Zlib, mbstring, iconv, ZipArchive, PDO_SQLite (pour l’export de la base de données)<br />*Pour la liste complète des modules, voir le [Dockerfile](https://github.com/FreshRSS/FreshRSS/blob/edge/Docker/Dockerfile-Alpine#L11-L13)* | |
| Base de données | **PostgreSQL 10+**      | SQLite, MariaDB 10.6+, MySQL 8.0+ |
| Navigateur      | **Firefox**             | Chrome, Opera, Safari ou Edge       |

## Choisir la bonne version de FreshRSS

FreshRSS possède deux canaux de publication :

## Publication continue

Si vous voulez une publication continue (*rolling release*) avec les dernières nouveautés et les derniers correctifs de sécurité,
ou si vous souhaitez aider à tester ou à développer la prochaine version,
vous pouvez utiliser [la branche `edge`](https://github.com/FreshRSS/FreshRSS/tree/edge/).

Les bugs éventuels de cette branche sont rapidement corrigés, car elle est activement utilisée.

L’activité de la branche peut être suivie, par exemple, grâce à [son flux RSS](https://github.com/FreshRSS/FreshRSS/commits/edge.atom).

Des images Docker sont disponibles pour cette branche ; la mise à jour via git ou ZIP est également possible, aussi bien manuellement que depuis l’interface web.

## Publication versionnée

Si vous préférez moins de mises à jour, vous pouvez utiliser [la branche `latest`](https://github.com/FreshRSS/FreshRSS/tree/latest/).
Celle-ci est plus stable, mais au prix de moins de sécurité et de plus de bugs connus,
car les corrections ne sont pas rétroportées sur les anciennes versions.
De nouvelles versions sont publiées quelques fois par an.
Voir la [dernière version](https://github.com/FreshRSS/FreshRSS/releases/latest)
et la [liste des versions](https://github.com/FreshRSS/FreshRSS/releases).

Les versions ne sont pas publiées selon un calendrier fixe : elles le sont lorsque nous considérons que notre objectif de nouvelles fonctionnalités est atteint.
