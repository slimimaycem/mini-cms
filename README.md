# Mini-CMS

Mini-CMS est le projet fil rouge de l'Atelier Framework Côté Serveur (Laravel 13, PHP 8.3+) de l'ISET Sidi Bouzid, 3e année MDW.

- Auteur : Slimi Maycem
- Groupe : MDW33
- Enseignant : Prof. Wael Bouaziz
- Tags du projet : `lab-01`, `lab-01b`, `lab-02`, `lab-02b`, `lab-03`, `lab-03b`, `lab-04`, `lab-04b`, `lab-05`, `lab-05b`, `lab-06`, `lab-06b`, `lab-07`, `lab-07b`, `lab-08`, `lab-08b`
- État final : API complète en lecture et en écriture, 87 tests Pest verts.

## Description

Mini-CMS est un petit site de publication d'articles construit avec Laravel, Blade, Tailwind CSS et une base SQLite. Le même modèle de données sert deux interfaces : les pages web pour lire et gérer les articles, et une API JSON pour les lire, les filtrer et les modifier avec un jeton Sanctum.

Le projet est livré avec des données de démonstration : après `php artisan migrate:fresh --seed`, la base contient 3 utilisateurs, 4 catégories, 6 tags, 12 articles (9 publiés et 3 brouillons) et 24 relations article-tag.

## Fonctionnalités

- Pages publiques : accueil, à propos, heure du serveur (fuseau `Africa/Tunis`), liste et détail des articles, pagination, archivage par année, filtres par catégorie et par tag.
- Gestion des articles : création, modification, suppression et bascule de publication, avec validation en français et messages flash.
- Back-office : gestion des catégories et des tags, réservée aux administrateurs.
- Authentification web : inscription, connexion, déconnexion, rôles `admin` et `author`.
- Autorisation : chaque auteur ne peut modifier ou supprimer que ses articles ; les brouillons ne sont visibles que dans le back-office.
- API en lecture : articles publiés, catégories et tags, avec resources JSON, pagination et filtres exacts par slug.
- API en écriture : connexion, jetons Sanctum, création, modification et suppression d'articles protégées par le token et la `PostPolicy`.
- Qualité : tests Pest, vues 404/403/503 dans le layout, `preventLazyLoading` en développement, routes et données vérifiables en ligne de commande.

## Installation

### Bash

```bash
git clone https://github.com/slimimaycem/mini-cms.git
cd mini-cms
composer install
npm install
npm run build
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate:fresh --seed
php artisan test
composer run dev
```

### PowerShell

```powershell
git clone https://github.com/slimimaycem/mini-cms.git
cd mini-cms
composer install
npm install
npm run build
copy .env.example .env
php artisan key:generate
New-Item database\database.sqlite -ItemType File
php artisan migrate:fresh --seed
php artisan test
composer run dev
```

L'application est disponible sur http://localhost:8000 et l'API de lecture sur http://localhost:8000/api/posts. Si Artisan propose de créer `database/database.sqlite`, répondez `yes`. La commande `npm run build` est nécessaire avant d'afficher les pages, car le layout charge ses fichiers avec `@vite`.

## Comptes de test

Tous les mots de passe des comptes générés par le seeder sont `password`.

| Rôle | E-mail | Mot de passe | Usage |
|---|---|---|---|
| Admin | `test@example.com` | `password` | Back-office, jetons API, tous les articles |
| Auteur | compte aléatoire généré par `User::factory(2)` | `password` | Vérifier qu'un auteur ne peut pas modifier l'article d'un autre auteur |

Les deux adresses des auteurs sont générées par Faker à chaque `migrate:fresh --seed` ; pour les afficher :

```bash
php artisan tinker --execute="echo App\Models\User::where('role', 'author')->pluck('email')->implode(PHP_EOL);"
```

Le compte admin est fixe et possède le nom `Test User`.

## API

Toutes les réponses API sont en JSON. Pour les requêtes avec `Accept: application/json`, Laravel renvoie du JSON même pour les erreurs. Les dates sont au format ISO 8601 en UTC (`+00:00`).

### Endpoints

| Méthode | URI | Nom | Action | Protection |
|---|---|---|---|---|
| GET | `/api/posts` | `api.posts.index` | `Api\PostController@index` | publique |
| GET | `/api/posts/{post}` | `api.posts.show` | `Api\PostController@show` | publique |
| GET | `/api/categories` | `api.categories.index` | `Api\CategoryController@index` | publique |
| GET | `/api/categories/{category}` | `api.categories.show` | `Api\CategoryController@show` | publique |
| GET | `/api/tags` | `api.tags.index` | `Api\TagController@index` | publique |
| GET | `/api/tags/{tag}` | `api.tags.show` | `Api\TagController@show` | publique |
| POST | `/api/login` | `api.login` | `Api\AuthController@login` | publique |
| GET | `/api/user` | — | closure dans `routes/api.php` | `auth:sanctum` |
| POST | `/api/logout` | `api.logout` | `Api\AuthController@logout` | `auth:sanctum` |
| POST | `/api/posts` | `api.posts.store` | `Api\PostController@store` | `auth:sanctum` |
| PUT/PATCH | `/api/posts/{post}` | `api.posts.update` | `Api\PostController@update` | `auth:sanctum` |
| DELETE | `/api/posts/{post}` | `api.posts.destroy` | `Api\PostController@destroy` | `auth:sanctum` |

- `GET /api/posts` renvoie seulement les articles publiés, du plus récent au plus ancien, avec `data`, `links` et `meta`. Le paramètre `per_page` accepte de 1 à 50 éléments, 5 par défaut, et conserve les autres paramètres dans les liens de pagination.
- `GET /api/posts?category=<slug>&tag=<slug>` filtre par catégorie et par tag ; la comparaison est exacte et un slug inconnu est refusé.
- `GET /api/categories` et `GET /api/tags` renvoient les catégories et les tags triés par nom, avec `posts_count` (nombre d'articles publiés).
- `PostResource`, `CategoryResource` et `TagResource` n'exposent ni e-mail ni rôle des auteurs, seulement les champs utiles au client.

### Authentification par jeton

L'API utilise Laravel Sanctum. Envoyer `POST /api/login` avec un corps JSON `{"email":"...","password":"..."}` renvoie `201` et une réponse `{"token":"...","token_type":"Bearer"}`. Le jeton en clair n'apparaît que dans cette réponse : la base ne stocke que son empreinte SHA-256 dans `personal_access_tokens`.

Pour toutes les routes protégées, ajouter les en-têtes :

```text
Accept: application/json
Authorization: Bearer VOTRE_JETON
```

`POST /api/logout` supprime le jeton utilisé pour la requête et renvoie `204` sans corps. Le même jeton devient ensuite invalide. Les écritures utilisent les mêmes Form Requests et la même `PostPolicy` que le site web : le token identifie l'utilisateur, la validation vérifie les données et la policy vérifie les droits.

### Codes d'erreur

| Code | Situation | Réponse JSON |
|---|---|---|
| `401` | Token absent, invalide ou révoqué sur une route protégée | `{"message":"Unauthenticated."}` |
| `403` | Article d'un autre auteur, brouillon demandé via l'API ou accès admin refusé | `{"message":"This action is unauthorized."}` |
| `404` | Article, catégorie ou tag introuvable | `{"message":"No query results for model..."}` |
| `422` | Paramètres ou champs invalides (`per_page`, slug, titre, corps, etc.) | `message` global et `errors` par champ, avec les messages en français |

Les succès correspondent à `200` pour les lectures, `201` pour la connexion et la création d'article, et `204` pour la suppression et la déconnexion.

### Exemple curl.exe

Remplacer `VOTRE_JETON` par le jeton obtenu avec la connexion ; la réponse `204` n'affiche rien.

```bash
curl.exe -X POST -H "Accept: application/json" -H "Authorization: Bearer VOTRE_JETON" http://localhost:8000/api/logout
```

## Captures d'écran

**Session 01 : écran de bienvenue, accueil et liste des routes**

![Bienvenue Laravel](screenshots/s01-bienvenue.png)

![Accueil](screenshots/s01-accueil.png)

![Liste des routes](screenshots/s01-route-list.png)

**Session 02 : page à propos**

![Page a-propos](screenshots/s02-a-propos.png)

**Session 03 : Tailwind et articles**

![Accueil avec Tailwind](screenshots/s03-accueil.png)

![Liste des articles](screenshots/s03-articles.png)

![Détail d'un article](screenshots/s03-article.png)

**Session 04 : composants Blade**

![Liste des articles avec composants](screenshots/s04-articles.png)

**Session 05 : pagination et validation**

![Articles avec pagination](screenshots/s05-articles.png)

![Formulaire avec erreurs](screenshots/s05-formulaire.png)

**Session 06 : modification et suppression**

![Modification d'un article](screenshots/s06-modification.png)

![Confirmation de suppression](screenshots/s06-suppression.png)

**Session 07 : relations**

![Liste des articles avec leur catégorie, leur auteur et leurs tags](screenshots/s07-liste-relations.png)

![Page d'un article avec ses tags et les articles de la même catégorie](screenshots/s07-detail-tags.png)

**Session 08 : relations dans les formulaires et les filtres**

![Formulaire de modification avec la catégorie et les tags](screenshots/s08-formulaire-relations.png)

![Page des articles d'une catégorie](screenshots/s08-page-categorie.png)

**Session 09 : messages et erreurs**

![Page d'un article avec le message flash « Article créé. »](screenshots/s09-message-flash.png)

![Page Article introuvable pour un identifiant inexistant](screenshots/s09-article-introuvable.png)

**Session 10 : back-office et pages d'erreur**

![Formulaire de catégorie envoyé vide, avec les messages de validation en français](screenshots/s10-validation.png)

![Page 404 du site pour une adresse inconnue](screenshots/s10-404.png)

**Session 11 : authentification et autorisation**

![Barre de navigation d'un utilisateur connecté, avec le message « Vous êtes connecté. »](screenshots/s11-connexion.png)

![Page 403 quand un auteur ouvre la modification de l'article d'un autre auteur](screenshots/s11-interdit.png)

**Session 12 : accès administrateur**

![Page 403 « Réservé aux administrateurs. » pour un compte auteur sur /admin/tags](screenshots/s12-admin-interdit.png)

![Barre de navigation d'un compte auteur, sans les liens Catégories et Tags](screenshots/s12-menu-auteur.png)

**Session 13 : API en lecture dans Postman**

![Postman : réponse JSON de GET /api/posts?per_page=2, avec data, links et meta](screenshots/s13-postman-liste.png)

![Postman : réponse 422 de GET /api/posts?per_page=500, avec le message en français](screenshots/s13-postman-422.png)

**Session 14 : API en écriture dans Postman**

![Postman : POST /api/posts avec un jeton Bearer, onglet Body, réponse 201 Created](screenshots/s14-postman-201.png)

![Postman : PUT sur l'article d'un autre auteur, réponse 403](screenshots/s14-postman-403.png)

## Choix d'architecture

Le site web garde une authentification par session, adaptée à Blade et aux formulaires, tandis que l'API reste sans état et s'authentifie par jeton. Les deux interfaces partagent les modèles, les Form Requests, les resources JSON et la `PostPolicy`, pour éviter deux règles métier divergentes.

Comparaison avec le starter kit Livewire :

| Critère | Mini-CMS (authentification manuelle) | Starter kit Livewire |
|---|---|---|
| Routes d'authentification | `routes/web.php` (`/inscription`, `/connexion`, `/deconnexion`) | enregistrées par Fortify depuis son paquet ; absentes de `routes/web.php` |
| Inscription | `app/Http/Controllers/Auth/RegisterController.php` (`Hash::make`) et `resources/views/auth/register.blade.php` | `app/Actions/Fortify/CreateNewUser.php` (`Validator::make` puis `User::create`) et `resources/views/pages/auth/register.blade.php` |
| Connexion | `app/Http/Controllers/Auth/LoginController.php` (`Auth::attempt`, `regenerate`) | contrôleur de Fortify et `resources/views/pages/auth/login.blade.php` |
| Déconnexion | `app/Http/Controllers/Auth/LoginController.php` (`Auth::logout`, `invalidate`, `regenerateToken`) | route `logout` de Fortify ; les mêmes trois opérations dans `app/Livewire/Actions/Logout.php` |
| Limitation des tentatives | aucune | 5 tentatives par minute par e-mail et adresse IP (`app/Providers/FortifyServiceProvider.php`) |
| Mot de passe oublié | absent | `Features::resetPasswords()` dans `config/fortify.php` |
| Vérification de l'e-mail | absente | `Features::emailVerification()`, `MustVerifyEmail` sur `User`, middleware `verified` sur `/dashboard` |
| Double authentification | absente | `Features::twoFactorAuthentication()` et `Features::passkeys()` |
| Rôles et autorisations | colonne `role`, Gates dans `app/Providers/AppServiceProvider.php`, `app/Policies/PostPolicy.php`, `app/Http/Middleware/EnsureUserIsAdmin.php` | aucun : à écrire soi-même |
| Tests | `tests/Feature/AuthTest.php`, `AuthorizationTest.php`, `AdminAccessTest.php`, `PostVisibilityTest.php`, `ApiReadTest.php`, `ApiWriteTest.php`, `TagApiTest.php` | 10 fichiers dans `tests/Feature` (Auth, Settings, Dashboard), écrits avec PHPUnit dans le dépôt |

Ce que je garderais du kit dans un vrai projet : la limitation des tentatives, la réinitialisation du mot de passe et la vérification de l'e-mail, qui évitent de réécrire des flux sensibles et déjà testés. Je garderais également les composants Livewire et Flux pour les écrans, mais je conserverais mes propres Gates et ma `PostPolicy`, car les règles métier restent à écrire soi-même.

### Pourquoi les écritures de l'API passent par PostPolicy

Un token prouve seulement qui appelle l'API ; il ne dit pas ce que cette personne a le droit de faire. En appelant `Gate::authorize()` et les Form Requests depuis `Api\PostController`, la création, la modification et la suppression suivent exactement les mêmes règles que les formulaires web : un auteur ne touche qu'à ses articles, un admin peut passer par l'API, et un brouillon reste invisible au public. Si la policy change, les deux interfaces profitent immédiatement de la correction ; il n'y a pas de contrôle de sécurité dupliqué qui pourrait se désynchroniser.

### Pourquoi preventLazyLoading est activé

`Model::preventLazyLoading(! app()->isProduction())` dans `AppServiceProvider::boot()` transforme les erreurs N+1 en exceptions pendant le développement et les tests. Les listes chargent donc explicitement leurs relations avec `with('user', 'category', 'tags')` et leurs comptages avec `withCount()`. Cela rend les requêtes visibles dans les tests et évite de découvrir une page lente seulement en production, quand la correction est plus coûteuse.

### Pourquoi l'API utilise des jetons et non la session

Une API est consommée par Postman, par une application mobile ou par un autre service qui n'a pas de cookie de session Laravel et ne doit pas subir la protection CSRF des formulaires. Le jeton Bearer est envoyé explicitement à chaque requête, il fonctionne sans état côté serveur et peut être révoqué seul avec `/api/logout` sans déconnecter l'utilisateur du site web. La session reste le meilleur choix pour les pages Blade, où le navigateur gère déjà le cookie et le jeton CSRF.
