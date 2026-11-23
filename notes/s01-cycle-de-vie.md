# S01 — Cycle de vie d'une requête vers `/heure`

1. Le navigateur envoie une requête `GET http://localhost:8000/heure`.
2. `public/index.php` est le point d'entrée unique : il charge `vendor/autoload.php`, puis `bootstrap/app.php` et capture la requête avec `Request::capture()`.
3. `bootstrap/app.php` crée l'application et déclare les fichiers de routes (`routes/web.php`, `routes/console.php`), le middleware, la gestion des exceptions et la route de santé `/up`.
4. Le routeur cherche dans `routes/web.php` une route `GET /heure` correspondante ; s'il n'en trouve pas, il renvoie une erreur 404.
5. La closure associée à `Route::get('/heure', ...)` est exécutée : elle calcule l'heure au format `H:i` et la date au format `d/m/Y` avec le fuseau `Africa/Tunis` (configuré dans `config/app.php`).
6. La route renvoie `view('heure', [...])` : Laravel rend `resources/views/heure.blade.php`, dont les balises `{{ }}` sont compilées en HTML échappé (version compilée dans `storage/framework/views`).
7. Laravel renvoie la réponse HTTP au navigateur, qui affiche la page.
