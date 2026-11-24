# Session 03 - Routes, contrôleurs et layout

## Défi

URL produite par route('about') : http://localhost:8000/a-propos

URL produite par route('posts.show', 'routes-et-controleurs') : http://localhost:8000/posts/routes-et-controleurs

URL produite par route('posts.archive', 2025) : http://localhost:8000/posts/archive/2025

Pourquoi /posts/archive/abc et /posts/article-inconnu répondent toutes deux 404, et quelle ligne de code en est responsable dans chaque cas ?

`/posts/archive/abc` est rejeté avant l'appel au contrôleur par la contrainte `->whereNumber('year')` sur la route `posts.archive` : le segment `abc` n'est pas numérique, donc la route ne correspond pas. `/posts/article-inconnu`, lui, correspond bien à `posts.show` (le slug respecte `[a-z0-9-]+`) mais le contrôleur ne trouve pas la clé dans le tableau et exécute `abort(404)`. Dans le premier cas la 404 vient du filtrage de la route, dans le second de la logique du contrôleur.

Que se passe-t-il si une vue appelle route('posts.show') sans paramètre ?

Laravel lève une `RouteNotFoundException` (paramètre obligatoire `slug` manquant) : la génération d'URL échoue et la page renvoie une erreur 500, car une route nommée avec un paramètre ne peut pas être résolue sans valeur.
