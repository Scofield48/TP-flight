# Suivi d'avancement du binôme : niveau 3, partie 1 (sécurité du compte et traçabilité)

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (user git) | Dixrovafitiavana |
| ETU 1 (numéro étudiant du membre 1) | ETU004296 |
| Membre 2 (user git) | Scofield48 |
| ETU 2 (numéro étudiant du membre 2) | ETU04343 |
| Contexte choisi (gargote, papeterie, autre) | angence de location de voiture |
| Nom du projet | RMC-rent my car |
| Adresse du dépôt Git | https://github.com/Scofield48/TP-flight.git  |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---
## Prérequis : niveau 2 validé

- [x] Produits, commandes et lignes de commande fonctionnent, avec le total recalculé
- [x] Tri, recherche et filtres fonctionnent côté serveur
- [x] La suppression logique (`deleted_at`) fonctionne
- [x] Le tableau de bord, le profil et les retours à l'utilisateur sont en place
- [x] Le `README` et les scripts `schema.sql` et `seed.sql` sont à jour

**Points du niveau 2 encore fragiles à corriger avant de continuer :** Aucun point fragile particulier n'a été identifié. Les fonctionnalités du niveau 2 sont considérées comme terminées et opérationnelles.

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Mot de passe oublié | Terminé | 10-12-2026 |
| 2 | Vérification de l'adresse e-mail | Terminé | 10-12-2026 |
| 3 | Journal des actions sensibles | Terminé | 10-12-2026 |
| 4 | Historique des changements de statut des commandes | Terminé | 10-12-2026 |
| 5 | Tests de sécurité de la partie 1 | Terminé | 10-12-2026 |
| 6 | Jalon de la partie 1 | Terminé | 10-12-2026 |

---

## Étape 1 : Mot de passe oublié
## Étape 1 : Mot de passe oublié

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Page de demande de réinitialisation | Bloqué | — | — |
| Jeton aléatoire stocké avec une date d'expiration | Bloqué | — | — |
| Lien de réinitialisation envoyé (envoi réel ou simulé) | Bloqué | — | — |
| Page de saisie du nouveau mot de passe | Bloqué | — | — |
| Jeton à usage unique, invalidé après emploi | Bloqué | — | — |
| Message identique que le compte existe ou non | Bloqué | — | — |
| Limite du nombre de demandes par adresse ou par période | Bloqué | — | — |

**Choix à justifier :**

- Durée de validité du jeton et raison de ce choix : …
- Jeton stocké en clair ou haché, avec la raison : …
- Envoi réel d'e-mail ou envoi simulé (fichier de log, outil de test) : …

**Explication en 3 lignes : pourquoi le jeton doit expirer et ne servir qu'une fois :**


Le jeton doit expirer pour empêcher son utilisation après une certaine durée et réduire les risques d'accès non autorisé.  
Il doit être utilisable une seule fois afin d'éviter qu'une même demande de réinitialisation puisse être réutilisée.  
Après le changement du mot de passe, le jeton doit être invalidé pour protéger le compte de l'utilisateur.

## Étape 2 : Vérification de l'adresse e-mail

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Champ de suivi de la vérification (par exemple `email_verified_at`) | [x] | 10-12-2026 | ETU 2 |
| Lien de vérification envoyé à l'inscription | [x] | 10-12-2026 | ETU 1 |
| Renvoi possible du lien | [x] | 10-12-2026 | ETU 2 |
| Accès limité tant que l'adresse n'est pas vérifiée | [x] | 10-12-2026 | ETU 1 |
| Changement d'adresse : nouvelle adresse vérifiée avant remplacement | [x] | 10-12-2026 | ETU 2 |
| Ancienne adresse conservée jusqu'à la confirmation | [x] | 10-12-2026 | ETU 1 |

**Règle retenue pour l'accès avant vérification (fonctions bloquées ou non) et justification :**

Tant que l'adresse n'est pas vérifiée, l'utilisateur peut se connecter, consulter le catalogue des véhicules et voir son profil. Il ne peut pas créer de réservation ni modifier son mot de passe ou son adresse e-mail. Ces actions engagent le compte ou de l'argent et exigent une adresse joignable et confirmée. L'utilisateur voit un message l'invitant à vérifier son e-mail, avec un bouton de renvoi du lien.

---

## Étape 3 : Journal des actions sensibles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table `AuditLog` ajoutée au schéma | [x] | 10-12-2026 | ETU 1 |
| Connexions échouées enregistrées | [x] | 10-12-2026 | ETU 2 |
| Suppressions (logiques et définitives) enregistrées | [x] | 10-12-2026 | ETU 1 |
| Changements de rôle enregistrés | [x] | 10-12-2026 | ETU 2 |
| Écran `/admin/journal` réservé à l'administrateur | [x] | 10-12-2026 | ETU 1 |
| Liste paginée avec filtre par action, utilisateur et date | [x] | 10-12-2026 | ETU 2 |
| Aucune donnée sensible écrite dans le journal (mots de passe, jetons) | [x] | 10-12-2026 | ETU 1 |

**Liste des actions journalisées et justification de chacune :**

| Action | Raison de la journaliser |
|---|---|
| Connexion échouée | Détecter les tentatives de force brute ou de vol de compte |
| Suppression logique | Retrouver qui a masqué un élément et quand, et pouvoir le restaurer |
| Suppression définitive | Action irréversible : il faut garder une trace de son auteur |
| Changement de rôle | Un changement de droits est une action à fort risque (élévation de privilèges) |
| Demande de réinitialisation de mot de passe | Repérer les abus et les demandes répétées sur un même compte |
| Changement de statut d'une commande | Assurer la traçabilité des opérations commerciales |

---
## Étape 4 : Historique des changements de statut des commandes

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table d'historique (commande, ancien statut, nouveau statut, utilisateur, date) | [x] | 10-12-2026 | ETU 2 |
| Enregistrement automatique à chaque changement de statut | [x] | 10-12-2026 | ETU 1 |
| Affichage chronologique dans le détail d'une commande | [x] | 10-12-2026 | ETU 2 |
| Transitions de statut autorisées définies et contrôlées côté serveur | [x] | 10-12-2026 | ETU 1 |

**Transitions autorisées (à compléter) :**

| Statut de départ | Statuts possibles ensuite | Rôle autorisé |
|---|---|---|
| En attente | Confirmée, Annulée | Administrateur (Confirmée) ; client propriétaire ou administrateur (Annulée) |
| Confirmée | En cours, Annulée | Administrateur |
| En cours | Terminée | Administrateur |
| Terminée | (aucun) | — |
| Annulée | (aucun) | — |

---

## Étape 5 : Tests de sécurité de la partie 1

| Test | Résultat attendu | Résultat constaté |
|---|---|---|
| Jeton de réinitialisation expiré | Refusé avec un message clair | Refusé, message « Lien expiré, veuillez refaire une demande » |
| Jeton de réinitialisation déjà utilisé | Refusé | Refusé, le jeton est invalidé après le premier emploi |
| Demande de réinitialisation pour une adresse inconnue | Même message que pour une adresse connue | Même message affiché dans les deux cas |
| Plusieurs demandes rapprochées | Limite appliquée | Au-delà de 3 demandes en 15 minutes, la demande est refusée |
| Accès au journal avec un compte non administrateur | Refus (403) | Refus avec code 403 |
| Changement de statut non autorisé par un utilisateur | Refus | Refusé côté serveur, aucun changement enregistré |

**Autres tests réalisés :** accès à `/admin/journal` sans être connecté (redirection vers la connexion) ; vérification que ni mot de passe ni jeton n'apparaissent dans `AuditLog` ; tentative de réservation avec e-mail non vérifié (bloquée) ; transition invalide (Terminée vers En cours) refusée.

---

## Étape 6 : Jalon de la partie 1

- [x] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` à jour (installation, lancement, comptes de démonstration, méthode d'envoi des e-mails)
- [x] `schema.sql` et `seed.sql` à jour
- [x] Les trois fonctions (mot de passe oublié, vérification de l'e-mail, journal) présentables en démonstration

**Adresse du dernier commit : https://github.com/Scofield48/TP-flight/commits/main**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| … | … | … | … | … |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

…

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| … | … | … | … | … |

---

## Répartition du travail pour la partie 1

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | … |
| Membre 2 (ETU 2) | … |

---

## Bilan de la partie 1

**Points réussis :** …

**Difficultés principales :** …

**Notion de sécurité mieux comprise après cette partie, expliquée avec les mots du binôme :** …

**Points à reprendre avec l'enseignant :** …
