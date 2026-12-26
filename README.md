# MA-ORIENTATION

Plateforme d’orientation scolaire et professionnelle pour la Côte d’Ivoire. Prototype multi-rôles (Élève, Parent, Conseiller, Admin) construit avec Laravel 11, Livewire 3, Tailwind CSS, Alpine.js, Spatie Laravel Permission et une coquille PWA.

## Prérequis

- PHP 8.2 ou 8.3+ avec les extensions `mbstring`, `xml`, `curl`, `mysql`, `zip`, `bcmath`, `intl`, `gd`
- Composer 2
- Node.js 18+ et npm
- MySQL 8 (base `ma_orientation`)

## Installation locale

```bash
# 1. Dépendances PHP
composer install

# 2. Dépendances frontend et build (Tailwind CSS, Alpine.js, Vite)
npm install
npm run build

# 3. Environnement
cp .env.example .env
php artisan key:generate
```

Dans `.env`, vérifier la connexion MySQL :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ma_orientation
DB_USERNAME=root
DB_PASSWORD=
```

Créer la base si besoin :

```sql
CREATE DATABASE ma_orientation CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Puis migrer, peupler les données de démonstration et lancer le serveur :

```bash
php artisan migrate --seed
php artisan serve
```

L’application est alors disponible sur [http://localhost:8000](http://localhost:8000).

La page d’accueil publique (`/`) présente la plateforme avant connexion. Les espaces authentifiés restent accessibles via `/login`.

Les seeders peuvent aussi être lancés un par un :

```bash
php artisan db:seed --class=AcademicStructureSeeder
php artisan db:seed --class=DemoDataSeeder
php artisan db:seed --class=GamificationAndLocalDataSeeder
php artisan db:seed --class=CoteIvoireCatalogSeeder
php artisan db:seed --class=RoleSpacesSeeder
```

## Comptes de démonstration

Mot de passe commun : `password`

| Rôle        | Email                        | Matricule        |
|-------------|------------------------------|------------------|
| Admin       | admin@ma-orientation.ci      | —                |
| Conseiller  | conseiller@ma-orientation.ci | —                |
| Élève       | eleve@ma-orientation.ci      | 2024-ABJ-12345   |
| Parent      | parent@ma-orientation.ci     | —                |
| Élève (2)   | awa.kone@ma-orientation.ci   | 2024-ABJ-67890   |

La connexion accepte l’email ou le matricule.

Après `git pull` et `npm run build`, ouvre `/` pour la landing page, puis `/login` pour tester les 4 rôles de démonstration.

Pour mettre à jour le catalogue local après une fusion dans `main` :

```bash
git pull origin main
php artisan migrate --seed
npm run build
```

Les seeders sont idempotents : `php artisan db:seed` peut être relancé sans dupliquer les universités, formations, métiers ou opportunités.

## Modules

- **Élève** : tableau de bord, saisie des résultats avec coefficients MENA (3ème → Terminale, séries A1/A2/C/D), CAP PARCOURS, progression, recommandations, quiz, établissements, ressources
- **Catalogue Côte d’Ivoire** : universités publiques, grandes écoles, établissements privés reconnus, formations, métiers et opportunités d’orientation (concours, bourses, salons)
- **Parent** : tableau de bord de suivi familial (choix de l’enfant, progression, projet d’avenir, conseils du conseiller) et alertes filtrables
- **Conseiller** : tableau de bord, dossiers élèves, séances d’orientation, vérification des expériences CAP PARCOURS
- **Admin** : tableau de bord, utilisateurs, établissements, formations, métiers, ressources, liaisons parents-élèves, affectations conseillers, journal d’audit

## Stack

- Laravel 11
- Livewire 3
- Tailwind CSS
- Alpine.js (fourni à l’exécution par Livewire)
- Spatie Laravel Permission
- PWA (`public/manifest.json`, `public/sw.js`, `public/offline.html`)
- MySQL

## Tests

```bash
php artisan test
```

Une checklist de tests manuels multi-comptes est disponible dans `CHECKLIST_TESTS.md`.
