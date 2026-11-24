# Session 08 - Défi

La route posts.tag utilise {tag:slug} : oui

La page d'un tag n'affiche ni brouillon ni article d'un autre tag : oui

Les tags des cartes sont des liens : oui

L'accueil n'affiche que les tags qui ont au moins un article publié : oui

Les trois nouveaux tests passent et php artisan test est vert : oui

## Pourquoi filtrer les tags vides après get() plutôt que d'afficher (0) ?

Un tag sans article publié n'apporte aucune information utile à la navigation : afficher «Nom (0)» inviterait à cliquer sur une page vide. Le filtrage après `get()` reste simple et portable : `withCount()` fournit le compteur, puis la collection ne garde que les tags avec au moins un article publié. On évite ainsi un `having` sur un alias de compteur, dont le comportement varie selon le moteur de base de données.

## Combien de requêtes ajoute la liste des tags populaires, et pourquoi pas une par tag ?

Une seule requête. `withCount()` ajoute une sous-requête `COUNT` à la requête des tags, et le tri ainsi que le filtrage se font ensuite en PHP. Le nombre de requêtes ne dépend donc pas du nombre de tags affichés.
