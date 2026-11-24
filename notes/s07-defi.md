# Session 07 - Défi : articles de la même catégorie

La section « Dans la même catégorie » apparaît sous un article publié qui a une catégorie : oui

L'article affiché n'apparaît pas dans sa propre section : oui

Un brouillon de la même catégorie n'apparaît pas : oui

La page s'ouvre sans LazyLoadingViolationException : oui

Le nouveau test passe et php artisan test est vert : oui

## Combien de requêtes SQL charge la section, et pourquoi pas une par carte ?

La section elle-même exécute une seule requête pour récupérer les trois articles, avec `take(3)`. Le chargement anticipé `with('user', 'category', 'tags')` ajoute trois requêtes, une par relation, quel que soit le nombre de cartes. La section coûte donc quatre requêtes au total, au lieu d'une requête par carte et par relation.
