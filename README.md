# Mini-CMS

Mini-CMS est le projet fil rouge de l'Atelier Framework Côté Serveur (Laravel 13, PHP 8.3+) de l'ISET Sidi Bouzid, 3e année MDW.

- Auteur : Slimi Maycem
- Groupe : MDW33
- Enseignant : Prof. Wael Bouaziz
- Tags du projet : `lab-01`, `lab-01b`, `lab-02`, `lab-02b`

## État actuel (tag lab-02b)

Les pages sont servies par `PageController` et `PostController` via six routes nommées. La mise en page commune utilise le composant `x-layout` et Tailwind CSS. Les composants `x-navbar`, `x-nav-link`, `x-post-card`, `x-alert` et `x-page-header` structurent les pages ; le lien actif est détecté avec `request()->routeIs()`. Les articles proviennent encore d'un tableau PHP provisoire.

| Méthode | URI | Nom | Action |
|---|---|---|---|
| GET | `/` | `home` | `PageController@home` |
| GET | `/a-propos` | `about` | `PageController@about` |
| GET | `/heure` | `time` | `PageController@time` |
| GET | `/posts` | `posts.index` | `PostController@index` |
| GET | `/posts/archive/{year}` | `posts.archive` | `PostController@archive` |
| GET | `/posts/{slug}` | `posts.show` | `PostController@show` |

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
