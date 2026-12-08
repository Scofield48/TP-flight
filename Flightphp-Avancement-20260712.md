# Suivi d'avancement du binôme

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (nom, prénom) | Dixrovafitiavana|
| ETU 1 (numéro étudiant du membre 1) |004296 |
| Membre 2 (nom, prénom) | Scofield48 |
| ETU 2 (numéro étudiant du membre 2) | 004343 |
| Contexte choisi (gargote, papeterie, autre) | location de voiture |
| Nom du projet | RENT MY CAR (RMC) |
| Adresse du dépôt Git | https://github.com/Scofield48/TP-flight.git |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Organisation du binôme | Terminé | 7/12/26 |
| 2 | Environnement installé | Terminé | 7/12/26  |
| 3 | Premier « Hello » avec Flight | Terminé | 7/12/26  |
| 4 | Cahier des charges lu et note de recherche commencée | Terminé | 7/12/26  |
| 5 | Modèle de données et base SQLite | À faire | … |
| 6 | Première entité de bout en bout (clients) | À faire | … |
| 7 | Authentification et rôles | À faire | … |
| 8 | Maquettes et retours visuels | À faire | … |
| 9 | Jalon de fin de séance | À faire | … |

---

## Étape 1 : Organisation du binôme

- [x] Contexte et nom du projet choisis
- [x] Dépôt Git partagé créé, les deux membres y ont accès
- [x] `.gitignore` en place (au minimum `vendor/`)
- [x] Règles de travail écrites (branches, messages de commit)

**Répartition du travail pour cette étape :** …

**Difficultés rencontrées :** …

---

## Étape 2 : Environnement

- [x] PHP installé (version : PHP 8.1 ou plus)
- [x] Composer installé (version : …)
- [x] Extension `pdo_sqlite` présente (vérifiée avec `php -m`)
- [x] Environnement identique ou comparable chez les deux membres

**Difficultés rencontrées et solutions trouvées :** …

---

## Étape 3 : Premier « Hello » avec Flight

- [x] FlightPHP installé
- [x] Une première route répond dans le navigateur
- [x] Choix de départ : minimal / squelette (barrer la mention inutile)
- [x] Le rôle de chaque dossier ou fichier principal est compris

**Explication, en 3 lignes, du chemin parcouru par une requête (navigateur, route, réponse) :**

…

---

## Étape 4 : Cahier des charges et note de recherche

- [x] Cahier des charges lu par les deux membres
- [x] Rôles et droits de chaque rôle définis (tableau ci-dessous)
- [x] Réponses aux pistes de recherche commencées

**Droits par rôle :**

| Action | Visiteur | Utilisateur | Gestionnaire | Administrateur |
|---|---|---|---|---|
| Voir les voitures | ✓ | ✓ | ✓ | ✓ |
| Créer un compte | ✓ | — | — | — |
| Se connecter | ✓ | ✓ | ✓ | ✓ |
| Voir les clients | — | ✓ | ✓ | ✓ |
| Ajouter un client | — | ✓ | ✓ | ✓ |
| Modifier un client | — | ✓ | ✓ | ✓ |
| Supprimer un client | — | — | ✓ | ✓ |
| Ajouter une voiture | — | — | ✓ | ✓ |
| Modifier une voiture | — | — | ✓ | ✓ |
| Supprimer une voiture | — | — | ✓ | ✓ |
| Gérer les catégories | — | — | ✓ | ✓ |
| Faire une réservation | — | ✓ | ✓ | ✓ |
| Modifier une réservation | — | ✓ | ✓ | ✓ |
| Annuler une réservation | — | ✓ | ✓ | ✓ |
| Enregistrer un paiement | — | ✓ | ✓ | ✓ |
| Enregistrer le retour d'une voiture | — | ✓ | ✓ | ✓ |
| Voir les statistiques | — | — | ✓ | ✓ |
| Gérer les comptes | — | — | — | ✓ |

**Pistes de recherche traitées :**

| Piste | Réponse en 3 à 5 lignes | Source consultée |
|---|---|---|
| Comment stocker un mot de passe en sécurité ? | Il ne faut jamais enregistrer un mot de passe en clair il faut le protéger avec un système de hachage pour qu'il ne soit pas facile à lire | Documentation PHP |
| Session ou jeton | Une session permet de garder un utilisateur connecté. Un jeton permet aussi de vérifier son identité. Dans notre projet RMC, nous allons utiliser les sessions PHP | Documentation PHP |
| Authentification et autorisation| L'authentification sert à vérifier l'identité d'une personne. L'autorisation sert à vérifier ce qu'elle peut faire dans l'application | OWASP |
| Où vérifier les droits ? | Il faut vérifier les droits avant chaque action cela permet d'empêcher les utilisateurs d'ouvrir des pages ou de faire des actions qui ne sont pas autorisées | OWASP |

---

## Étape 5 : Modèle de données et base SQLite

- [x] Attributs, types, clés et contraintes définis pour chaque entité
- [x] Schéma du modèle dessiné (image ou fichier ajouté au dépôt)
- [x] Fichier `schema.sql` écrit
- [x] Fichier `seed.sql` avec des données de démonstration
- [x] Base SQLite créée à partir des scripts
- [x] Connexion PDO fonctionnelle

**Entités retenues et choix importants (clés, contraintes, suppression logique ou non) :**

Nous avons choisi les entités Utilisateur, Client, Catégorie, Véhicule, Réservation et Détail de réservation. Chaque entité aura son propre identifiant pour faciliter la gestion des données. Nous allons aussi vérifier les liens entre les tables et éviter de supprimer les données importantes par erreur

**Difficultés rencontrées :**

La principale difficulté est de bien organiser les tables et de savoir comment les relier entre elles et il faut aussi éviter les doubles réservations d'une même voiture

---

## Étape 6 : Première entité de bout en bout (clients)

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [X] | 7/12/26 | ETU 2 |
| Pagination | [x] | 7/12/26 | ETU 2 |
| Détail | [X] | 7/12/26 | Les deux |
| Page 404 pour un identifiant inexistant | [ ] | … | … |
| Formulaire de création avec validation côté serveur | [x] | 7/12/26 | ETU 1 |
| Modification | [x] | 7/12/26 | ETU 1 |
| Suppression avec confirmation | [x] | 7/12/26 | ETU 1 |

**Choix techniques justifiés (organisation du code, gestion des erreurs, validation) :**


Organisation MVC: les routes sont dans `app/routes.php`, `CustomerController` traite la requête, le modèle `Customer` contient le sql et les vues `customers/` gèrent l'affichage, chaque partie a ainsi un seul role
Base de données: toutes les valeurs saisies passent par des requêtes préparées PDO, contre les injections sql
Validation: côté serveur (nom, prénom et téléphone obligatoires, longueurs limitées, format de l'e-mail). Le CIN est unique grâce à une contrainte en base
Erreurs: le formulaire est réaffiché avec la saisie et les messages



---

## Étape 7 : Authentification et rôles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Inscription | [x] | 7/12/26 | ETU 1 |
| Connexion avec mot de passe haché | [x] | 7/12/26 | ETU 1 |
| Déconnexion | [X] | 7/12/26 | ETU 1 |
| Protection des pages selon le rôle | [X] | 7/12/26 | ETU 1 |
| Contrôle des droits sur chaque route | [X] | 7/12/26 | ETU 1 |

**Test de sécurité réalisé (exemple : changer l'identifiant dans l'adresse) et résultat :**

Les droits sont vérifiés côté serveur dans les contrôleurs : masquer un lien dans le menu ne suffit pas
 Le catalogue des véhicules reste volontairement public 
 Les fiches clients sont accessibles à tout employé connecté, conformément au tableau des droits

---

## Étape 8 : Maquettes et retours visuels

- [ ] Croquis ou maquettes des écrans principaux ajoutés au dépôt
- [ ] Messages de succès et d'erreur présents
- [ ] État « liste vide » présent
- [ ] Indicateur de chargement ou retour après une action

**Décisions de design prises (couleurs, polices, composants) :** …

---

## Étape 9 : Jalon de fin de séance

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` expliquant comment installer et lancer le projet
- [ ] Base SQLite créée par script
- [ ] Liste des clients affichée depuis la base

**Adresse du dernier commit : …**

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| … | … | … | … | … |

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 | … |
| Membre 2 | … |

---

## Bilan du binôme

**Points réussis :** …

**Difficultés principales du projet :** …

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** …

**Points à reprendre avec l'enseignant :** …
