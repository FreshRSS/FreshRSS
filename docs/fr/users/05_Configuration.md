
# Configuration

## Personnaliser la vue

### Langue

À l’heure actuelle, FreshRSS est disponible en 13 langues. Après validation
de ce choix, l’interface sera affichée dans la langue choisie, même si
certaines parties de l’interface peuvent ne pas encore avoir été
traduites. Si vous voulez aider à la traduction, regardez comment vous
pouvez [contribuer au
projet](../contributing.md#contribute-to-internationalization-i18n).

Il y a des parties de FreshRSS qui ne sont pas traduites et qui n’ont pas
vocation à l’être. Pour le moment, les logs visibles dans l’application
ainsi que celle générées par le script de mise à jour automatique en font
partie.

Les langues disponibles sont:

| Langue (nom français)   | Langue (endonyme)      | Classé par code de langue (ISO-639-1) |
|:------------------------|:-----------------------|:-------------------------------------|
| Biélorusse              | Беларуская             | be                                   |
| Tchèque                 | Čeština                | cs                                   |
| Allemand                | Deutsch                | de                                   |
| Grec                    | Ελληνικά               | el                                   |
| Anglais                 | English                | en                                   |
| Anglais (États-Unis)    | English (United States) | en-US                               |
| Espagnol                | Español                | es                                   |
| Farsi                   | فارسی                  | fa                                   |
| Finnois                 | Suomi                  | fi                                   |
| Français                | Français               | fr                                   |
| Hébreu                  | עברית                  | he                                   |
| Hongrois                | Magyar                 | hu                                   |
| Indonésien              | Bahasa Indonesia       | id                                   |
| Italien                 | Italiano               | it                                   |
| Japonais                | 日本語                  | ja                                   |
| Coréen                  | 한국어                  | ko                                   |
| Letton                  | Latviešu               | lv                                   |
| Néerlandais             | Nederlands             | nl                                   |
| Occitan                 | Occitan                | oc                                   |
| Polonais                | Polski                 | pl                                   |
| Portugais brésilien     | Português (Brasil)     | pt-BR                                |
| Portugais               | Português (Portugal)   | pt-PT                                |
| Russe                   | Русский                | ru                                   |
| Slovaque                | Slovenčina             | sk                                   |
| Turc                    | Türkçe                 | tr                                   |
| Ukrainien               | Українська             | uk                                   |
| Chinois (simplifié, République populaire de Chine) | 简体中文      | zh-CN               |
| Chinois (traditionnel, Taïwan) | 正體中文          | zh-TW                               |

**Note** pour les langues régionales, nous suivons les recommandations de _ISO-639-1_ et _ISO-3166-1 alpha-2_.

### Thème

Les goûts et les couleurs, ça ne se discute pas. C’est pourquoi FreshRSS
propose plusieurs thèmes officiels :

| Thème       | Auteur                                    | Notes                                                          |
|:--------------|:-------------------------------------------------------|:--------------------------------------------------------------|
| Alternative Dark | Ghost | |
| Atelier | mbieh | Basé sur Mapco |
| Ansum | Thomas Guesnon  | |
| Dark | AD | |
| Dark pink | Miicat_47 | |
| Flat design | Marien Fressinaud | N’est plus pris en charge. Sera supprimé avec FreshRSS V1.22.0 |
| Mapco | Thomas Guesnon  | |
| Nord | joelchrono12 | |
| Origine | Marien Fressinaud | (default theme) |
| Origine-compact | Kevin Papst | |
| Pafat | Plopoyop | |
| Reed | SiggeMcKvack | |
| Reed Compact | SiggeMcKvack | |
| Space | notarobot63 | |
| Swage | Patrick Crandol | |

Si aucun de ceux proposés ne convient, il est toujours possible de [créer
son propre thème](../developers/04_Frontend/02_Design.md).

Pour sélectionner un thème, il suffit de faire défiler les thèmes jusqu’à
l’apparition du thème choisi. Après validation, le thème sera appliqué à
l’interface.

### Largeur du contenu

Il y en a qui préfère des lignes de texte courtes, d’autres qui préfèrent
maximiser l’espace disponible sur l’écran. Pour satisfaire le maximum de
personne, il est possible de choisir la largeur du contenu affiché. Il y a
quatre réglages disponibles :

* **Fine** qui affiche le contenu jusqu’à 550 pixels
* **Moyenne** qui affiche le contenu jusqu’à 800 pixels
* **Large** qui affiche le contenu jusqu’à 1000 pixels
* **Pas de limite** qui affiche le contenu sur 100% de la place disponible

### Icônes d’article

Veuillez noter que cette section n’affecte que la vue normale.

![Configuration des icônes
d’article](../../en/img/users/configuration.article.icons.png)

Chaque article est rendu avec un en-tête (ligne supérieure) et un pied de
page (ligne inférieure). Dans cette section, vous pouvez choisir ce qui sera
affiché dans ceux-ci.

Si vous désactivez tous les éléments de la ligne supérieure, vous pourrez
toujours les voir, puisqu’il contient le nom du flux et le titre de
l’article. Mais si vous faites le même chose pour la ligne inférieure, elle
sera vide.

### Temps d’affichage de la notification HTML5

Après la mise à jour automatique des flux, FreshRSS utilise l’API de
notification de HTML5 pour avertir de l’arrivée de nouveaux articles.

Il est possible de régler la durée d’affichage de cette notification. Par
défaut, la valeur est 0.

### Afficher les boutons de navigation

Par défaut, FreshRSS affiche des boutons qui facilitent la navigation entre les
articles sur mobile. L’inconvénient est qu’ils occupent un espace précieux.

![Configuration des boutons de
navigation](../../en/img/users/configuration.navigation.button.png)

Si vous n’utilisez pas ces boutons, parce que vous ne naviguez jamais sur mobile ou
parce que vous utilisez les gestes, vous pouvez les désactiver depuis l’interface.

## Lecture

> **À FAIRE**

## Archivage

> **À FAIRE**

## Partage

Pour vous faciliter la vie, vous pouvez partager des articles directement
via FreshRSS.

FreshRSS prend actuellement en charge [plus de 20 services de
partage](../../en/users/08_sharing_services.md) (page en anglais), des services
auto-hébergés (Shaarli, etc.) aux services propriétaires (Facebook, etc.).

Par défaut, la liste de partage est vide.
![Configuration du partage](../../en/img/users/configuration.sharing.png)

Pour ajouter un nouvel élément à la liste, veuillez suivre les étapes
simples ci-dessous :

1. Sélectionnez la méthode de partage voulue dans la liste déroulante.
2. Appuyez sur le bouton ```✚``` pour l’ajouter à la liste.
3. Configurez la méthode dans la liste. Tous les noms affichés peuvent être
	modifiés. Certaines méthodes ont besoin de l’URL de partage pour fonctionner
	correctement (p. ex. Shaarli).
4. Validez vos modifications.

Pour supprimer un élément de la liste, suivez ces étapes simples :

1. Appuyez sur le bouton ```❌``` situé à côté de la méthode de partage à supprimer.
2. Validez vos modifications.

## Raccourcis

Pour faciliter l’utilisation de l’application, FreshRSS est fourni avec de nombreux
raccourcis clavier prédéfinis. Ils donnent accès à des actions qui améliorent
l’expérience d’utilisation au clavier.

Bien entendu, si les touches attribuées ne vous conviennent pas, vous pouvez modifier
la configuration selon vos besoins.

Il existe 4 types de raccourcis :

1. Vues : ils permettent de changer de vue facilement.
2. Navigation : ils permettent de naviguer entre les articles, les flux et les
	catégories.
3. Actions associées à l’article courant : ils permettent d’interagir avec un article,
	par exemple pour le partager ou l’ouvrir sur le site d’origine.
4. Autres actions : ils permettent d’autres interactions avec l’application, comme
	ouvrir le menu des filtres utilisateurs ou accéder à la documentation.

À noter que l’action de partage d’un article se fait en deux temps. Le raccourci ouvre
d’abord un menu contenant toutes les options de partage. Il faut ensuite choisir une
option par son numéro. S’il n’y a qu’une seule option, elle est toutefois
sélectionnée automatiquement.

Le même principe s’applique aux filtres utilisateurs.

Attention, les raccourcis choisis ne sont pas vérifiés. Si vous attribuez le même
raccourci à plusieurs actions, vous obtiendrez donc un comportement inattendu.

## Filtres utilisateurs

Vous pouvez configurer vos [filtres utilisateurs](./user_queries.md) dans cette
section.

## Utilisateurs

> **À FAIRE**

### Méthodes d’authentification

#### Authentification HTTP (Apache)

1. Le contrôle des utilisateurs repose sur le fichier `.htaccess`.
2. Il est recommandé de placer le fichier `.htaccess` dans le sous-répertoire
	`./i/`, afin que l’API et les autres services tiers puissent fonctionner.
3. Si vous voulez réserver tous les accès aux utilisateurs enregistrés, placez le
	fichier dans le répertoire de FreshRSS ou dans un répertoire parent. Notez que
	[WebSub](./08_PubSubHubbub.md) et l’API ne fonctionneront alors pas !
4. Exemple de fichier `.htaccess` pour une utilisatrice « marie » :

```apache
AuthUserFile /home/marie/repertoire/.htpasswd
AuthGroupFile /dev/null
AuthName "Chez Marie"
AuthType Basic
Require user marie
```

Plus d’informations dans [la documentation
d’Apache.](https://httpd.apache.org/docs/trunk/howto/auth.html#gettingitworking)

## Gestion des flux

### Informations

> **À FAIRE**

### Archivage des flux

> **À FAIRE**

### Identification

> **À FAIRE**

## Avancé

### Récupérer un flux tronqué à partir de FreshRSS

La question revient régulièrement, je vais essayer de clarifier ici comment
on peut récupérer un flux RSS tronqué avec FreshRSS. Sachez avant tout que
la manière de s’y prendre n’est absolument pas "user friendly", mais elle
fonctionne. :)

Sachez aussi que par cette manière vous générez beaucoup plus de trafic vers
les sites d’origines et qu’ils peuvent vous bloquer par conséquent. Les
performances de FreshRSS sont aussi moins bonnes car vous devez alors aller
chercher le contenu des articles un par un. C’est donc une fonctionnalité à
utiliser avec parcimonie !

Ce que j’entends par "Chemin CSS des articles sur le site d’origine"
correspond en fait au "chemin" constitué par les IDs et les classes (en
html, correspond aux attributs id et class) pour récupérer uniquement la
partie intéressante qui correspond à l’article. L’idéal est que ce chemin
commence par un id (qui est unique pour la page).

#### Exemple : Rue89

Pour trouver ce chemin, il faut se rendre à l’adresse d’un des articles tronqués.
Il faut alors chercher le "bloc" HTML correspondant au contenu de l’article
(dans le code source !)

On trouve ici que le bloc qui englobe uniquement le contenu de l’article est ```<div class="content clearfix">```. On ne va garder que la classe `.content` ici. Néanmoins, comme je le disais plus haut, il est préférable de commencer le chemin avec un id. Si on remonte au bloc parent, il s’agit du bloc ```<div id="article">``` et c’est parfait ! Le chemin sera donc ```#article .content```.

#### Liste de correspondances site → chemin css

* Rue89 : ```#article .content```
* PCINpact : ```#actu_content```
* Lesnumériques : ```article#body div.text.clearfix```
* Phoronix : ```#main .content```

### Récupérer un flux tronqué à l’aide d’outils externes

Des outils complémentaires peuvent être utilisés pour récupérer le contenu
complet d’un article, comme :

* [RSS-Bridge](https://github.com/RSS-Bridge/rss-bridge)
* [Full-Text RSS](https://bitbucket.org/fivefilters/full-text-rss)
