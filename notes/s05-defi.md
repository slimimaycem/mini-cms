# Session 05 - Défi : articles récents sur l'accueil

latestPosts contient au plus 3 articles : oui
Seuls les articles publiés sont transmis à la vue : oui
home.blade.php utilise x-post-card et @forelse : oui
Le nouveau test passe et php artisan test est vert : oui

Pourquoi get() et pas paginate(3) sur la page d'accueil ?

La page d'accueil affiche un aperçu fixe de trois articles ; elle n'a pas besoin de page suivante, de compteur ni de liens de pagination. `get()` récupère simplement la collection voulue alors que `paginate(3)` créerait un objet Paginator avec des métadonnées et des URL inutiles sur cette page.
