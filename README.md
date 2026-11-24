# Mini-CMS

Mini-CMS est le projet fil rouge de l'Atelier Framework Côté Serveur (Laravel 13, PHP 8.3+) de l'ISET Sidi Bouzid, 3e année MDW.

- Auteur : Slimi Maycem
- Groupe : MDW33
- Enseignant : Prof. Wael Bouaziz
- Tags du projet : `lab-01`, `lab-01b`, `lab-02`, `lab-02b`, `lab-03`, `lab-03b`

## État actuel (tag lab-03b)

Les articles sont enregistrés dans une base SQLite et lus avec Eloquent. Le modèle `Post` possède une migration, des casts, un `$fillable` et le scope `published`. Le cycle complet CRUD est implémenté avec validation, extraits et bascule de publication. La suite de tests Pest couvre les pages et les écritures.

| Méthode | URI | Nom | Action |
|---|---|---|---|
| GET | `/` | `home` | `PageController@home` |
| GET | `/a-propos` | `about` | `PageController@about` |
| GET | `/heure` | `time` | `PageController@time` |
| GET | `/posts` | `posts.index` | `PostController@index` |
| POST | `/posts` | `posts.store` | `PostController@store` |
| GET | `/posts/archive/{year}` | `posts.archive` | `PostController@archive` |
| GET | `/posts/create` | `posts.create` | `PostController@create` |
| GET | `/posts/{post}` | `posts.show` | `PostController@show` |
| GET | `/posts/{post}/edit` | `posts.edit` | `PostController@edit` |
| PUT/PATCH | `/posts/{post}` | `posts.update` | `PostController@update` |
| DELETE | `/posts/{post}` | `posts.destroy` | `PostController@destroy` |
| PATCH | `/posts/{post}/publication` | `posts.publication` | `PostController@togglePublication` |

## Prérequis

- PHP 8.3 ou supérieur avec les extensions `curl`, `fileinfo`, `intl`, `mbstring`, `openssl`, `pdo_sqlite`, `sqlite3`, `zip`
- Composer 2.x
- Node.js LTS et npm (pour Vite et Tailwind)
- Git

## Installation (Bash)

```bash
git clone https://github.com/slimimaycem/mini-cms.git
cd mini-cms
composer install
npm install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
composer run dev
```

## Installation (PowerShell)

```powershell
git clone https://github.com/slimimaycem/mini-cms.git
cd mini-cms
composer install
npm install
copy .env.example .env
php artisan key:generate
New-Item database\database.sqlite -ItemType File
php artisan migrate
composer run dev
```

L'application est disponible sur http://localhost:8000.

## Captures d'écran

### Session 01

![Accueil](screenshots/s01-accueil.png)

![Liste des routes](screenshots/s01-route-list.png)

### Session 02

![Page a-propos](screenshots/s02-a-propos.png)

### Session 03

![Accueil avec Tailwind](screenshots/s03-accueil.png)

![Liste des articles](screenshots/s03-articles.png)

![Détail d'un article](screenshots/s03-article.png)

### Session 04

![Liste des articles avec composants](screenshots/s04-articles.png)

### Session 05

![Articles avec pagination](screenshots/s05-articles.png)

![Formulaire avec erreurs](screenshots/s05-formulaire.png)

### Session 06

![Modification d'un article](screenshots/s06-modification.png)

![Confirmation de suppression](screenshots/s06-suppression.png)
