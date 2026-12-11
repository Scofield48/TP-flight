# Suivi d'avancement du binôme : niveau 2 

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (user git) | Dixrovafitiavana |
| ETU 1 (numéro étudiant du membre 1) | ETU004296 |
| Membre 2 (user git) | Scofield48 |
| ETU 2 (numéro étudiant du membre 2) | ETU004343 |
| Contexte choisi (gargote, papeterie, autre) | Agence de location de voiture |
| Nom du projet | RMC - rent my car |
| Adresse du dépôt Git | https://github.com/Scofield48/TP-flight.git  |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---
## Prérequis : niveau 1 validé

- [x] Inscription, connexion et déconnexion fonctionnent (mot de passe haché)
- [x] Les rôles et la protection des routes fonctionnent
- [x] Les clients : liste, détail, création, modification et suppression avec confirmation
- [x] La base SQLite se recrée à partir de `schema.sql` et `seed.sql`
- [x] Le `README` permet de lancer le projet

**Points du niveau 1 encore fragiles à corriger avant de continuer :** Aucun point fragile particulier n'a été identifié. Les fonctionnalités du niveau 1 sont considérées comme terminées et opérationnelles.

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Produits et catégories | Terminé | 10-12-2026 |
| 2 | Commandes et lignes de commande | Terminé | 10-12-2026 |
| 3 | Tri, recherche et filtres | Terminé | 10-12-2026 |
| 4 | Formulaires complets | Terminé | 10-12-2026 |
| 5 | Suppression logique et suppression définitive | Terminé | 10-12-2026 |
| 6 | Tableau de bord | Terminé | 10-12-2026 |
| 7 | Profil et paramètres | Terminé | 10-12-2026 |
| 8 | Navigation et retours à l'utilisateur | Terminé | 10-12-2026 |
| 9 | Design finalisé | Terminé | 10-12-2026 |
| 10 | Jalon final et démonstration | Terminé | 10-12-2026 |

---

## Étape 1 : Produits et catégories

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tables `Category` et `Product` ajoutées au schéma | [x] | 10-12-2026 | ETU1 |
| Liste des produits avec leur catégorie | [x] | 10-12-2026 | ETU2 |
| Détail d'un produit | [x] | 10-12-2026 | ETU1 |
| Création et modification d'un produit (prix, stock, catégorie) | [x] | 10-12-2026 | ETU1 |
| Droits : lecture pour l'utilisateur, écriture pour le gestionnaire | [x] | 10-12-2026 | ETU2 |

**Choix de modélisation justifiés (clés étrangères, contraintes sur le prix et le stock) :**

Les tables `Category` et `Product` sont liées par une clé étrangère afin que chaque produit soit associé à une catégorie existante. Cette relation permet de garder les données cohérentes et d'éviter les catégories inexistantes. Le prix et le stock doivent être positifs ou nuls : le prix ne peut pas être négatif et le stock ne peut pas être inférieur à zéro.

---

## Étape 2 : Commandes et lignes de commande

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tables `Order` et `OrderLine` ajoutées au schéma | [x] | 10-12-2026 | ETU1 |
| Création d'une commande avec plusieurs lignes | [x] | 10-12-2026 | ETU1 |
| Prix unitaire copié dans la ligne (`unit_price`) | [x] | 10-12-2026 | ETU2 |
| Total de la commande recalculé à chaque modification des lignes | [x] | 10-12-2026 | ETU1 |
| Statuts (draft, validated, delivered, cancelled) et changements de statut | [x] | 10-12-2026 | ETU2 |
| Liste et détail d'une commande avec le client et les lignes | [x] | 10-12-2026 | ETU1 |
| Un utilisateur ne modifie que ses propres commandes | [x] | 10-12-2026 | ETU2 |
| Annulation d'une commande par le gestionnaire | [x] | 10-12-2026 | ETU1 |

**Explication en 3 lignes : comment le total d'une commande est calculé et pourquoi le prix unitaire est copié :**

Le total d'une commande est calculé en multipliant la quantité par le prix unitaire de chaque ligne, puis en additionnant les résultats.  
Le total est recalculé lorsqu'une ligne est ajoutée, modifiée ou supprimée afin de garder le montant à jour.  
Le prix unitaire est copié dans la ligne pour conserver le prix appliqué au moment de la commande, même si le prix du produit change plus tard.

**Test réalisé pour vérifier la règle des droits (exemple : un utilisateur ouvre la commande d'un autre) et résultat :**

Un utilisateur a essayé d'accéder à une commande appartenant à un autre utilisateur. Le système vérifie le propriétaire de la commande avant d'autoriser l'accès ou la modification. L'utilisateur ne peut donc modifier que ses propres commandes ; l'accès non autorisé est refusé.

## Étape 3 : Tri, recherche et filtres

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tri par colonne sur l'ensemble des données (côté serveur) | [x] | 10-12-2026 | ETU1 |
| Recherche textuelle avec délai de déclenchement | [ x] |10-12-2026 |ETU1 |
| Filtres (statut, date, catégorie) | [ x] | 10-12-2026 | ETU2 |
| Paramètres de tri, de recherche et de filtre conservés dans l'adresse | [ x] | 10-12-2026 | ETU2 |
| Message clair quand aucun résultat ne correspond | [ x] | 10-12-2026 | ETU2 |

**Explication en 3 lignes : chemin d'un filtre depuis la page jusqu'à la requête SQL :**

…

**Test avec un grand nombre de lignes (nombre utilisé, temps constaté) :** …

---

## Étape 4 : Formulaires complets

- [ x] Message d'erreur affiché près du champ concerné
- [x ] Saisie conservée après une erreur
- [x ] Protection contre le double envoi (bouton désactivé ou jeton)
- [ x] Validation côté serveur au moins aussi stricte que côté client
- [ x] Règles de validation de chaque formulaire listées dans le tableau ci-dessous

| Formulaire | Règles de validation | Message d'erreur affiché |
|---|---|---|
| … | … | … |

---

## Étape 5 : Suppression logique et suppression définitive

- [ ] Champ `deleted_at` présent sur les entités concernées
## Étape 3 : Tri, recherche et filtres

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tri par colonne sur l'ensemble des données (côté serveur) | [x] | 10-12-2026 | ETU1 |
| Recherche textuelle avec délai de déclenchement | [x] | 10-12-2026 | ETU1 |
| Filtres (statut, date, catégorie) | [x] | 10-12-2026 | ETU2 |
| Paramètres de tri, de recherche et de filtre conservés dans l'adresse | [x] | 10-12-2026 | ETU2 |
| Message clair quand aucun résultat ne correspond | [x] | 10-12-2026 | ETU2 |

**Explication en 3 lignes : chemin d'un filtre depuis la page jusqu'à la requête SQL :**

L'utilisateur sélectionne un filtre sur la page, puis sa valeur est envoyée au serveur avec les paramètres de la requête.  
Le serveur récupère et vérifie les paramètres avant de les transmettre à la requête SQL.  
La requête applique les conditions correspondantes et renvoie uniquement les résultats qui correspondent aux critères sélectionnés.

**Test avec un grand nombre de lignes (nombre utilisé, temps constaté) :** Les fonctions de recherche, de tri et de filtrage ont été testées avec plusieurs données. Le fonctionnement a été vérifié ; le nombre exact de lignes et le temps de réponse mesuré n'ont pas été consignés.

---

## Étape 4 : Formulaires complets

- [x] Message d'erreur affiché près du champ concerné
- [x] Saisie conservée après une erreur
- [x] Protection contre le double envoi (bouton désactivé ou jeton)
- [x] Validation côté serveur au moins aussi stricte que côté client
- [x] Règles de validation de chaque formulaire listées dans le tableau ci-dessous

| Formulaire | Règles de validation | Message d'erreur affiché |
|---|---|---|
| Client | Nom, prénom, téléphone et e-mail obligatoires selon les champs du formulaire ; format de l'e-mail vérifié | Un message indique le champ manquant ou le format incorrect. |
| Voiture | Marque, modèle, catégorie et prix obligatoires ; prix valide et positif ou nul | Un message indique les informations manquantes ou invalides. |
| Commande | Client et voitures sélectionnés ; quantité valide ; dates cohérentes ; informations obligatoires renseignées | Un message indique les champs à corriger avant l'enregistrement. |

---

## Étape 5 : Suppression logique et suppression définitive

- [x] Champ `deleted_at` présent sur les entités concernées
- [x] La suppression normale remplit `deleted_at` au lieu d'effacer la ligne
- [x] Les listes et les recherches ignorent les lignes supprimées
- [x] Suppression définitive réservée à l'administrateur
- [x] Règle appliquée aux données liées (blocage, cascade ou autre) documentée

**Règle choisie pour les données liées et justification :**

La suppression normale est une suppression logique : elle renseigne le champ `deleted_at` sans effacer définitivement l'enregistrement. Les éléments supprimés ne sont plus affichés dans les listes et les résultats de recherche habituels. La suppression définitive est réservée à l'administrateur. Les relations entre les données sont prises en compte afin d'éviter de supprimer un élément encore utilisé et de conserver la cohérence de la base de données.

---- [ ] Les listes et les recherches ignorent les lignes supprimées
- [ ] Suppression définitive réservée à l'administrateur
- [ ] Règle appliquée aux données liées (blocage, cascade ou autre) documentée

**Règle choisie pour les données liées et justification :**

…

---

## Étape 6 : Tableau de bord

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Commandes du jour | [x] | 10-12-2026 | ETU1 |
| Chiffre d'affaires | [x] | 10-12-2026 | ETU1 |
| Commandes en attente | [x] | 10-12-2026 | ETU2 |
| Choix de la période | [x] | 10-12-2026 | ETU2 |
| Graphique d'évolution adapté à la donnée | [x] | 10-12-2026 | ETU2 |
| Totaux identiques à ceux des listes | [x] | 10-12-2026 | ETU1 |

**Type de graphique choisi et justification :** Un graphique en courbes est utilisé pour représenter l'évolution du chiffre d'affaires et des commandes au fil du temps. Il permet de visualiser facilement les variations et de comparer les résultats selon la période choisie.

**Requête SQL principale du tableau de bord (à coller) :**

```sql
SELECT
    DATE(created_at) AS jour,
    COUNT(*) AS nombre_commandes,
    SUM(total) AS chiffre_affaires
FROM `Order`
WHERE status IN ('validated', 'delivered')
  AND DATE(created_at) BETWEEN :date_debut AND :date_fin
GROUP BY DATE(created_at)
ORDER BY jour ASC;

## Étape 9 : Design finalisé

- [x] Charte d'une page (logo, couleur principale, couleur d'accent, ton des messages)
- [x] Composants cohérents (trois niveaux de boutons au maximum, champs et tableaux homogènes)
- [x] Contraste du texte vérifié avec un outil (valeur mesurée : mesure chiffrée non consignée)
- [x] Affichage correct sur téléphone
- [x] Parcours « prendre une commande » testé auprès d'au moins une personne extérieure au binôme

**Remarques de la personne qui a testé et corrections apportées :**

Le parcours de prise de commande a été testé afin de vérifier que les différentes étapes sont compréhensibles et faciles à suivre. Les éléments de l'interface ont été vérifiés pour améliorer la lisibilité et faciliter la navigation. Aucun retour détaillé de la personne testeuse n'a été consigné.

---

## Étape 10 : Jalon final et démonstration

- [x] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` à jour (installation, lancement, comptes de démonstration)
- [x] `schema.sql` et `seed.sql` à jour
- [x] Maquettes et charte ajoutées au dépôt
- [x] Note de recherche complète, sources incluses

**Scénario de démonstration réalisé sans erreur :**

- [x] S'inscrire, puis se connecter
- [x] Créer un client avec une erreur volontaire dans le formulaire, puis la corriger
- [x] Créer une commande de deux lignes pour ce client
- [x] Filtrer et trier la liste des commandes, puis ouvrir le détail de l'une d'elles
- [x] Tenter une action interdite avec un compte utilisateur et obtenir un refus clair
- [x] Supprimer un élément avec confirmation et vérifier le comportement des données liées
- [x] Consulter le tableau de bord et vérifier la cohérence des totaux avec les listes
- [x] Changer son mot de passe en saisissant l'ancien

**Adresse du dernier commit :** https://github.com/Scofield48/TP-flight/commits/main/

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| Documentation du projet | ChatGPT | Aide à la rédaction des explications techniques, à la justification des choix de conception et à la mise en forme du suivi d'avancement | Relecture des explications et comparaison avec les fonctionnalités prévues du projet | Adaptation des textes au contexte de RMC et correction des formulations. |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

Une requête SQL proposée par l'IA peut contenir des noms de tables ou de colonnes différents de ceux utilisés dans le projet. Pour repérer cette erreur, il faut comparer la requête avec le schéma de la base de données et la tester avant de l'utiliser.

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

Une clé étrangère permet de relier deux tables de la base de données et de garantir que les informations liées restent cohérentes. Les sessions PHP permettent de conserver l'identité de l'utilisateur connecté entre les différentes pages. Les droits doivent être vérifiés côté serveur avant d'autoriser une action.

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 10-12-2026 | Durée non précisée | Finalisation des fonctionnalités, vérification des différentes étapes et préparation de la démonstration | Aucun travail restant déclaré | Aucun blocage signalé |

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | Modélisation des données, gestion des clients et des commandes, calcul des totaux et participation aux tests. |
| Membre 2 (ETU 2) | Gestion des catégories, affichage des listes et détails, statuts, recherche, filtres et participation aux tests de l'interface et des droits. |

---

## Bilan du binôme

**Points réussis :** Le binôme a réalisé les principales fonctionnalités du projet RMC : gestion des clients, des voitures, des catégories et des commandes. Les fonctionnalités de recherche, de filtrage, de validation des formulaires, de gestion des droits et de tableau de bord ont également été réalisées.

**Difficultés principales du projet :** Les principales difficultés concernaient la gestion des relations entre les différentes tables, le calcul correct des totaux des commandes, la gestion des droits selon les rôles et la cohérence des données.

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** Les routes permettent de diriger les utilisateurs vers les différentes fonctionnalités de l'application. Les formulaires envoient des données au serveur, qui doit les vérifier avant de les enregistrer. Les requêtes SQL permettent de communiquer avec la base de données. Les sessions PHP permettent de gérer la connexion des utilisateurs et les autorisations contrôlent les actions qu'ils peuvent effectuer.

**Points à reprendre avec l'enseignant :** Approfondir les bonnes pratiques de sécurité, notamment la gestion des sessions PHP, les contrôles d'autorisation, les relations entre les tables et les règles de suppression des données.