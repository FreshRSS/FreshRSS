# Filtres utilisateurs

Les *filtres utilisateurs* permettent d’enregistrer n’importe quelle recherche FreshRSS.

Consultez la section sur [les filtres](./03_Main_view.md#filtrer-les-articles) pour découvrir les différentes façons de rechercher et de filtrer
les articles dans FreshRSS.

## Créer un filtre utilisateur

### Enregistrer un filtre à partir du formulaire

Il est possible de créer n’importe quelle recherche en remplissant le formulaire.

![Formulaire des filtres utilisateurs](../../en/img/users/user.queries.form.empty.png)

Validez ensuite le formulaire pour enregistrer le filtre.

### Enregistrer la recherche courante

Une fois que vous avez affiné une recherche à l’aide d’un filtre, vous pouvez l’enregistrer.

Pour cela, affichez le menu déroulant des filtres utilisateurs en cliquant sur le bouton situé à côté des boutons d’état :

![Menu déroulant des filtres utilisateurs](../../en/img/users/user.queries.drop-down.empty.png)

Cliquez ensuite sur l’action « Enregistrer la recherche courante ».

## Utiliser un filtre enregistré

Affichez le menu déroulant des filtres utilisateurs en cliquant sur le bouton situé à côté des boutons d’état :

![Menu déroulant des filtres utilisateurs](../../en/img/users/user.queries.drop-down.not.empty.png)

Cliquez ensuite sur le filtre voulu : la recherche enregistrée sera appliquée.

> ℹ️ Notez que seule la recherche est enregistrée, et non les articles.
> Les résultats affichés peuvent donc varier d’un jour à l’autre.

## Partager vos filtres utilisateurs

Au préalable, l’accès par API doit être autorisé dans les paramètres d’authentification de FreshRSS.

Depuis la page de configuration des filtres utilisateurs,
il est possible de partager le résultat de ces filtres avec des personnes extérieures,
aux formats HTML, RSS et OPML :

![Partager un filtre utilisateur](../../en/img/users/user-query-share.png)

> ℹ️ Notez que le partage au format OPML n’est disponible que pour les filtres utilisateurs portant sur tous les flux, une catégorie ou un flux.
> Le partage par OPML n’est **pas** disponible pour les filtres portant sur des étiquettes, sur les favoris ou sur les flux importants,
> ni pour ceux restreints par une expression de recherche ou par l’état favori,
> afin d’éviter de divulguer involontairement certains détails des flux.

### Paramètres supplémentaires pour les filtres utilisateurs partagés

Certains paramètres peuvent être ajoutés manuellement à l’URL :

* `f` : format de sortie. Peut être `html`, `rss` (`atom` est un alias) ou `opml`.
* `hours` : n’afficher que les articles datant de moins de ce nombre d’heures.
* `nb` : nombre d’articles à renvoyer. Limité par `max_posts_per_rss` dans la configuration de l’utilisateur. Peut être combiné avec `offset` pour la pagination.
* `offset` : ignorer un certain nombre d’articles. Utilisé notamment par la vue HTML pour la pagination.
* `order` : afficher les articles les plus récents en premier avec `DESC`, ou les plus anciens en premier avec `ASC`. Par défaut, l’ordre de tri défini par le filtre utilisateur est utilisé.
* `search` : filtrer les résultats du filtre utilisateur à l’aide d’une recherche. Voir [Filtrer les articles](./03_Main_view.md#filtrer-les-articles) pour plus de détails.

> ℹ️ Ces paramètres peuvent seulement restreindre les résultats du filtre utilisateur : ses flux, sa catégorie ou son étiquette, ainsi que son état, ne peuvent pas être modifiés.
> Par exemple, pour n’obtenir que les articles d’un seul flux d’un filtre utilisateur, ajoutez `&search=f:123`, où `123` est l’ID du flux
> (visible dans l’adresse de la page de ce flux, p. ex. `get=f_123`).

## Partager avec un jeton maître (obsolète)

Avant FreshRSS 1.24, la seule façon de repartager une sortie RSS était d’utiliser un jeton d’identification maître,
comme `https://freshrss.example.net/?a=rss&user=alice&token=abc123`

Cette méthode était surtout destinée au partage entre des systèmes contrôlés par le même utilisateur, et non au partage public.

Elle **n’est plus conseillée**, car il n’est pas sûr d’utiliser le même jeton maître pour plusieurs sorties,
en particulier lorsqu’elles sont partagées avec d’autres personnes.

Le partage de sorties RSS au moyen des filtres utilisateurs est désormais l’approche recommandée dans tous les cas.

La sortie RSS avec un jeton maître accepte les paramètres `hours`, `nb`, `offset`, `order` et `search` décrits ci-dessus
(en utilisant `a=rss` ou `a=opml` au lieu de `f`), et permet aussi de choisir les articles à afficher avec :

* `get` : les articles à afficher :
	* `a` : le flux principal (par défaut),
	* `A` : tous les flux, sauf ceux qui sont masqués,
	* `Z` : tous les flux, y compris ceux qui sont masqués,
	* `i` : les flux importants,
	* `c_123`, `f_123`, `t_123` : la catégorie, le flux ou l’étiquette ayant l’ID `123` (visible dans l’adresse de sa page, p. ex. `get=f_123`),
	* `T` : les articles ayant une étiquette, quelle qu’elle soit,
	* `s` : les favoris (obsolète : utiliser `state` à la place).
* `state` : l’état des articles, en additionnant les valeurs suivantes : `1` lu, `2` non lu, `4` favori, `8` non favori.
	Par exemple, `3` pour tous les articles, `6` pour les favoris non lus. Par défaut, l’état de la vue par défaut de l’utilisateur.

Lorsque vous êtes connecté, la même sortie est disponible sans jeton, p. ex. `https://freshrss.example.net/i/?a=rss&get=f_123&state=3`.
