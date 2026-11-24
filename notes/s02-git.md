# Session 02 - Git et GitHub

Réponses rédigées avec mes propres mots, puis comparées au corrigé de la page.

## 1. Index et commit

`git add` copie les modifications sélectionnées dans l'index (zone de préparation). `git commit` crée ensuite un instantané immuable de cet index dans le dépôt local, avec un identifiant, un message et une date. L'index permet donc de choisir précisément ce qui entre dans chaque commit.

## 2. Branche et tag

Une branche est un pointeur mobile : il avance automatiquement à chaque nouveau commit. Un tag est un pointeur fixe : il reste attaché au même commit, même quand la branche continue d'avancer. C'est pourquoi `lab-01` désigne toujours l'état initial du projet alors que `main` progresse.

## 3. Le fichier .env

`.env` contient les paramètres locaux et les secrets de l'application, notamment `APP_KEY` et les identifiants de base de données. Il ne doit jamais être commité. Sur une nouvelle machine, on le reconstruit avec `copy .env.example .env`, puis on génère une clé avec `php artisan key:generate`.

## 4. Le dossier vendor/

`vendor/` contient les dépendances PHP installées par Composer. Il est volumineux et reconstruit de manière identique à partir de `composer.lock` avec `composer install` ; il est donc exclu du dépôt.

## 5. Git Credential Manager

Git Credential Manager (GCM) stocke le jeton d'authentification GitHub dans le Gestionnaire d'identification Windows et le fournit à Git lors des opérations HTTPS. Sur un poste partagé, il faut supprimer cette entrée avec `cmdkey /delete:git:https://github.com` avant de quitter la machine.

## 6. Historique depuis lab-01

Nombre de commits depuis lab-01 : 7 (`git log --oneline lab-01..HEAD`, y compris ce commit de notes).

Fichiers modifiés depuis lab-01 : 7 (`git diff --stat lab-01 HEAD`) — `README.md`, `composer.json`, `composer.lock`, `notes/s02-git.md`, `resources/views/a-propos.blade.php`, `routes/web.php` et `screenshots/s02-a-propos.png`.

Ce que `git tag -n` affiche pour lab-01 : `lab-01          lab-01`. Le tag et son commit d'origine sont conservés tels quels ; la nouvelle identité (`Slimi Maycem <slimimaycem123@gmail.com>`) s'applique uniquement aux commits créés à partir de la session 02, conformément au choix de préserver `lab-01`.
