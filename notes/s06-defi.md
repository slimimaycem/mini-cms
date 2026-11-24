# Session 06 - Défi : publier et dépublier

La route posts.publication apparaît dans route:list avec le verbe PATCH : oui
Le bouton affiche « Publier » sur un brouillon et « Dépublier » sur un article publié : oui
published_at est rempli à la publication et vidé à la dépublication : oui
Le nouveau test passe et php artisan test est vert : oui

Pourquoi PATCH et pas PUT ni GET pour ce bouton ?

PATCH décrit une modification partielle de la ressource : ici, on ne change que l'état de publication et la date associée, sans renvoyer tout l'article. GET ne doit jamais modifier de données (il n'est pas idempotent du point de vue des effets de bord et peut être préchargé par le navigateur). PUT serait utilisé pour remplacer la ressource entière, ce qui n'est pas le cas ici.
