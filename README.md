# Mini-CMS

Mini-CMS est le projet fil rouge de l'Atelier Framework Côté Serveur (Laravel 13, PHP 8.3+) de l'ISET Sidi Bouzid, 3e année MDW.

- Auteur : Slimi Maycem
- Groupe : MDW33
- Enseignant : Prof. Wael Bouaziz
- Tags du projet : `lab-01`, `lab-01b`

## État actuel (tag lab-01b)

Routes disponibles (toutes en `GET`) : `/`, `/bonjour`, `/bonjour-court`, `/bienvenue`, `/version`, `/heure`, `/a-propos`.

Vues : `bienvenue`, `heure`, `a-propos`.

## Routes disponibles

| Méthode | URI | Réponse |
|---|---|---|
| GET | `/` | Page d'accueil Laravel |
| GET | `/bonjour` | Message de bienvenue avec le groupe |
| GET | `/bonjour-court` | Message de bienvenue avec une fonction fléchée |
| GET | `/bienvenue` | Vue `bienvenue` avec l'étudiant, le groupe et le cours |
| GET | `/version` | Versions de Laravel et de PHP |
| GET | `/heure` | Vue `heure` avec l'heure et la date de Tunis |
| GET | `/a-propos` | Vue `a-propos` avec l'auteur et le groupe |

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

![Accueil](screenshots/s01-accueil.png)

![Page bienvenue](screenshots/s01-bienvenue.png)

![Liste des routes](screenshots/s01-route-list.png)

![Page a-propos](screenshots/s02-a-propos.png)
