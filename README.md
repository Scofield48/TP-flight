# RMC (Rent My Car)

Application web de gestion d'une agence de location de voitures.
Technologies : PHP 8.1+, FlightPHP 3, SQLite via PDO, Bootstrap 5, Composer.

## Installation

```bash
composer install
php scripts/init_db.php
php tests/smoke.php
php -S localhost:8000 -t public
```

Puis ouvrir http://localhost:8000

Prérequis : PHP 8.1 ou plus, Composer et l'extension `pdo_sqlite` (vérifier avec `php -m`).
Pour activer la réinitialisation par e-mail, copier `.env.example` vers `.env`, puis configurer localement `APP_URL` et les paramètres `MAIL_*`. Ne jamais versionner `.env` ni y copier de secrets dans le dépôt.
La base est créée dans `storage/rmc.sqlite` à partir de `database/schema.sql` et `database/seed.sql`.
Le jeu de données inclut des comptes fictifs de démonstration, documentés ci-dessous ; ne jamais charger ce seed sur un serveur exposé.

Toute inscription publique crée un compte utilisateur ; le formulaire ne permet jamais de choisir son rôle.
Pour promouvoir explicitement un compte en administrateur, crée-le sur l'application puis lance en local :

```bash
php scripts/promote_admin.php adresse@example.com
```

Cette commande est réservée à la ligne de commande et invalide les sessions actives du compte promu. Ne l'exécute que depuis un environnement de confiance.

## Architecture MVC

| Dossier | Rôle |
|---|---|
| `public/` | Point d'entrée (`index.php`), CSS, JS, images. Seul dossier exposé au navigateur |
| `app/Config/` | Configuration (nom de l'application, chemin de la base) |
| `app/bootstrap.php` | Démarrage : configuration, vues, base de données, page 404, routes |
| `app/routes.php` | Une adresse = une route = une méthode de contrôleur |
| `app/Core/` | Classes de base : `Controller`, `Model`, `Database` |
| `app/Controllers/` | **C** : reçoivent la requête, appellent les modèles, choisissent la vue |
| `app/Models/` | **M** : accès aux données (requêtes PDO préparées) |
| `app/Views/` | **V** : affichage HTML (`layouts/` pour le gabarit commun) |
| `database/` | Schéma SQLite, contraintes et données de démonstration |
| `storage/` | Base SQLite générée (non versionnée) |
| `docs/` | Analyse des exigences et livrables de conception |
| `scripts/` | Initialisation reproductible de la base et promotion locale d'un administrateur |
| `tests/` | Tests de fumée SQLite sur les parcours métier |

## Parcours d'une requête

Navigateur → `public/index.php` → `app/bootstrap.php` → route dans `app/routes.php`
→ méthode du contrôleur → modèle (base de données) → vue dans le gabarit → réponse HTML.

## Ajouter une page

1. Ajouter la route dans `app/routes.php`.
2. Créer la méthode dans un contrôleur de `app/Controllers/`.
3. Créer la vue dans `app/Views/`.
4. Si besoin de données : créer un modèle dans `app/Models/` qui hérite de `App\Core\Model`.

## Avancement

- **Niveau 1** : inscription, connexion, déconnexion, contrôle d'accès et gestion des clients (liste paginée, recherche, détail, création, modification et archivage).
- **Niveau 2** : catégories, véhicules (CRUD, recherche, filtres, tri et pagination), réservations (création/modification en attente, confirmation, annulation et location), contrats, paiements simulés, retours, tableau de bord avec graphique et profil.
- **Niveau 3** : réinitialisation e-mail par jeton à usage unique et expiration, corbeille avec restauration, journal des actions réservé à l'administrateur.

Les livrables de conception sont dans [`docs/recherche.md`](docs/recherche.md), [`docs/maquettes.md`](docs/maquettes.md), [`docs/demo.md`](docs/demo.md), [`docs/analyse-exigences.md`](docs/analyse-exigences.md) et [`docs/mcd.mmd`](docs/mcd.mmd). Les noms, contributions et validations utilisateurs du binôme restent à compléter.

Les rôles persistés sont `utilisateur`, `gestionnaire` et `administrateur`. Le visiteur est non connecté et n'est donc pas stocké comme rôle en base ; il peut consulter le catalogue public des véhicules, mais pas les écrans de gestion.
Les actions sensibles sont vérifiées côté serveur ; les formulaires POST utilisent un jeton CSRF.
Le thème visuel utilise le bleu nuit et des accents or/cuivre. Les photos enregistrées sur un véhicule restent prioritaires ; sinon, des images Unsplash optimisées sont affichées selon la catégorie, avec un visuel local de remplacement en cas d'échec. Les images de démonstration ne modifient pas la base SQLite.

## Comptes de démonstration (créés par `database/seed.sql`)

| E-mail | Rôle | Mot de passe |
|---|---|---|
| admin@rmc.example.invalid | administrateur | DemoAdmin-RMC-2026 |
| gestion1@ / gestion2@rmc.example.invalid | gestionnaire | DemoGestion-RMC-2026 |
| agent1@ / agent2@ / agent3@rmc.example.invalid | utilisateur | DemoAgent-RMC-2026 |

Ces mots de passe sont publics : ne jamais charger ce seed sur un serveur exposé.
Avec ces comptes, une nouvelle inscription reçoit toujours le rôle utilisateur. La base de démonstration inclut déjà un compte administrateur public ; ne jamais charger ce seed sur un serveur exposé.
