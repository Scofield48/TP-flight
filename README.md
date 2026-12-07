# RMC (Rent My Car)

Application web de gestion d'une agence de location de voitures.
Technologies : PHP, FlightPHP, SQLite (PDO), Composer, Git.

## Installation

```bash
composer install
php -S localhost:8000 -t public
```

Puis ouvrir http://localhost:8000

Prérequis : PHP 8.1 ou plus, Composer, extension `pdo_sqlite` (vérifier avec `php -m`).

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
| `database/` | `schema.sql` et `seed.sql` (à écrire) |
| `storage/` | Base SQLite générée (non versionnée) |
| `docs/` | Schéma du modèle de données, maquettes, note de recherche |

## Parcours d'une requête

Navigateur → `public/index.php` → `app/bootstrap.php` → route dans `app/routes.php`
→ méthode du contrôleur → modèle (base de données) → vue dans le gabarit → réponse HTML.

## Ajouter une page

1. Ajouter la route dans `app/routes.php`.
2. Créer la méthode dans un contrôleur de `app/Controllers/`.
3. Créer la vue dans `app/Views/`.
4. Si besoin de données : créer un modèle dans `app/Models/` qui hérite de `App\Core\Model`.
