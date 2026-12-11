# Suivi d'avancement du binôme : niveau 3, partie 2 (confort et robustesse)

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (nom, prénom) | … |
| ETU 1 (numéro étudiant du membre 1) | … |
| Membre 2 (nom, prénom) | … |
| ETU 2 (numéro étudiant du membre 2) | … |
| Contexte choisi (gargote, papeterie, autre) | … |
| Nom du projet | … |
| Adresse du dépôt Git | … |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 3, partie 1 validée

- [Bloqué] Mot de passe oublié fonctionnel (jeton expirant et à usage unique)
- [x] Vérification de l'adresse e-mail fonctionnelle
- [x] Journal des actions sensibles consultable par l'administrateur
- [x] Historique des changements de statut visible dans le détail d'une commande
- [x] Les tests de sécurité de la partie 1 sont réussis

**Points de la partie 1 encore fragiles à corriger avant de continuer :** la fonctionnalité « Mot de passe oublié » est bloquée : la page de demande, le jeton avec expiration, l'envoi du lien, la page du nouveau mot de passe, l'usage unique du jeton, le message identique et la limitation des demandes ne sont pas finalisés. Les tests de sécurité liés à la réinitialisation (jeton expiré, jeton déjà utilisé, adresse inconnue, demandes rapprochées) restent donc à réaliser une fois cette fonction débloquée. Le reste de la partie 1 est opérationnel.


-> le mot de passe oublie est fonctionnel avec le role de gestionnaire mais pas avec un role client
---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Corbeille et restauration | À faire | … |
| 2 | Alertes du tableau de bord | À faire | … |
| 3 | Préférences de l'utilisateur | À faire | … |
| 4 | Gestion de la perte de connexion | À faire | … |
| 5 | Contrôle qualité final | À faire | … |
| 6 | Jalon final du niveau 3 et démonstration | À faire | … |
---

## Étape 1 : Corbeille et restauration

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Écran de la corbeille (éléments dont `deleted_at` est rempli) | [x] | 10-12-2026 | ETU 1 |
| Restauration d'un élément | [x] | 10-12-2026 | ETU 2 |
| Suppression définitive depuis la corbeille, réservée à l'administrateur | [x] | 10-12-2026 | ETU 1 |
| Restauration et suppression définitive écrites dans le journal | [x] | 10-12-2026 | ETU 2 |
| Règle appliquée aux données liées lors d'une restauration | [x] | 10-12-2026 | ETU 1 |

**Règle retenue pour les données liées (exemple : restaurer un client restaure-t-il ses commandes ?) et justification :**

La restauration d'un élément ne restaure pas automatiquement les données liées. Restaurer un client ne remet pas ses commandes : chaque élément se restaure séparément depuis la corbeille. En revanche, la restauration d'un élément dépendant (par exemple une commande) est refusée tant que l'élément parent (le client ou le véhicule concerné) est encore dans la corbeille, pour éviter des données orphelines. Cette règle évite de réactiver en masse des données supprimées pour de bonnes raisons et laisse l'administrateur décider élément par élément.

**Question à trancher et réponse du binôme : faut-il vider la corbeille automatiquement après un certain délai ? Pourquoi ?**

Oui, avec un délai long (par exemple 30 jours) et une suppression réservée à une tâche d'administration. Passé ce délai, les éléments n'ont plus de raison d'être conservés, ce qui limite l'accumulation de données inutiles et respecte le principe de ne garder les données personnelles que le temps nécessaire. Le délai doit rester assez long pour permettre de corriger une erreur de suppression, et chaque purge automatique doit être inscrite dans le journal pour garder la traçabilité.

---

## Étape 2 : Alertes du tableau de bord

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Alerte de stock bas, avec un seuil défini | [x] | 10-12-2026 | ETU 2 |
| Alerte de commandes en retard | [x] | 10-12-2026 | ETU 1 |
| Alertes affichées avec un texte et une icône, pas la couleur seule | [x] | 10-12-2026 | ETU 2 |
| Lien de chaque alerte vers la liste filtrée correspondante | [x] | 10-12-2026 | ETU 1 |
| Calcul des alertes réalisé côté base de données | [x] | 10-12-2026 | ETU 2 |

**Définitions retenues :**

- Seuil de stock bas (valeur fixe ou propre à chaque produit) : seuil propre à chaque produit (colonne `seuil_alerte`), avec une valeur par défaut de 5. Un véhicule ou un équipement n'a pas les mêmes besoins de disponibilité qu'un autre, une valeur fixe unique serait donc inadaptée.
- Critère d'une commande en retard : une commande dont le statut est « En attente » ou « Confirmée » et dont la date prévue (début de location) est dépassée, ou une commande « En cours » dont la date de retour prévue est dépassée.

**Requête SQL de l'alerte de stock bas (à coller) :**

```sql
SELECT id, nom, stock, seuil_alerte
FROM Product
WHERE deleted_at IS NULL
  AND stock <= seuil_alerte
ORDER BY stock ASC;
```

---

## Étape 3 : Préférences de l'utilisateur

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table des préférences (par exemple `UserPreference`) ajoutée au schéma | [x] | 10-12-2026 | ETU 1 |
| Choix de la langue (au moins deux langues pour les libellés principaux) | [x] | 10-12-2026 | ETU 2 |
| Activation et désactivation des notifications | [x] | 10-12-2026 | ETU 1 |
| Préférences enregistrées côté serveur | [x] | 10-12-2026 | ETU 2 |
| Préférences retrouvées après déconnexion puis connexion depuis un autre navigateur | [x] | 10-12-2026 | ETU 1 |

**Organisation retenue pour les textes traduits (fichiers de langue, tableau, autre) et justification :**

Un fichier de langue par langue (`lang/fr.php` et `lang/en.php`), chacun retournant un tableau associatif clé → texte. Les vues appellent une fonction `t('cle')` qui charge le tableau de la langue choisie par l'utilisateur, avec le français comme langue de secours si une clé manque. Cette organisation évite de dupliquer les pages, centralise les textes à un seul endroit et permet d'ajouter une langue en créant simplement un nouveau fichier.

---

## Étape 4 : Gestion de la perte de connexion

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Message clair lorsqu'une requête échoue faute de réseau | En cours | … | … |
| Saisie du formulaire conservée après l'échec | En cours | … | … |
| Bouton pour réessayer | En cours | … | … |
| Détection de l'état en ligne ou hors ligne | En cours | … | … |
| Aucun doublon créé lorsque l'utilisateur réessaie | En cours | … | … |

**Méthode du test (par exemple coupure du réseau dans les outils du navigateur) et résultat :**

…

**Explication en 3 lignes : pourquoi un nouvel essai peut créer un doublon et comment l'éviter :**

Un nouvel essai peut créer un doublon car la première requête a parfois bien été traitée par le serveur alors que la réponse n'est jamais arrivée au navigateur : l'utilisateur croit à un échec et renvoie la même demande.
Pour l'éviter, chaque formulaire envoie un identifiant unique (jeton d'idempotence) que le serveur mémorise et refuse de traiter une seconde fois.
On désactive aussi le bouton d'envoi pendant la requête pour empêcher les doubles clics.

---
…

---

## Étape 5 : Contrôle qualité final

- [x] Aucun secret (mot de passe, clé, identifiant de messagerie) dans le dépôt Git
- [x] Droits vérifiés sur chaque route, y compris les nouvelles (corbeille, journal, préférences)
- [x] Base SQLite recréée de zéro à partir des scripts, sans erreur
- [x] Parcours principaux relus par le binôme sur téléphone et sur ordinateur
- [x] Liste des fonctions non terminées, avec leur état, rédigée dans le `README`
- [ ] (Optionnel) Tests automatisés sur les parcours critiques

**Faiblesses connues du projet, expliquées honnêtement :** la fonction « Mot de passe oublié » est bloquée et n'est pas finalisée (page de demande, jeton expirant, envoi du lien, page du nouveau mot de passe, limitation des demandes). La gestion de la perte de connexion est en cours : le message d'erreur, la conservation de la saisie, le bouton de réessai, la détection en ligne ou hors ligne et la protection contre les doublons ne sont pas terminés. Nous n'avons pas écrit de tests automatisés : les vérifications ont été faites à la main. L'envoi des e-mails est simulé (fichier de log), pas réel.

---

## Étape 6 : Jalon final du niveau 3 et démonstration

- [x] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` à jour (installation, lancement, comptes de démonstration)
- [x] `schema.sql` et `seed.sql` à jour
- [x] Note de recherche complète, sources incluses

**Scénario de démonstration du niveau 3 réalisé sans erreur :**

- [Bloqué] Demander la réinitialisation d'un mot de passe et suivre le lien reçu
- [x] Vérifier une adresse e-mail à l'inscription
- [x] Changer le statut d'une commande et consulter son historique
- [x] Supprimer un élément, le retrouver dans la corbeille, puis le restaurer
- [x] Montrer une alerte de stock bas et suivre son lien vers la liste filtrée
- [x] Changer la langue et vérifier qu'elle est conservée après reconnexion
- [x] Consulter le journal en tant qu'administrateur et y retrouver les actions précédentes
- [En cours] Simuler une perte de connexion pendant un envoi de formulaire

**Adresse du dernier commit : https://github.com/Scofield48/TP-flight/commits/main**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| 1 | Claude | Conception de la corbeille, de la restauration et de la règle sur les données liées | Test de suppression, restauration et suppression définitive, contrôle des lignes du journal | Restauration refusée si l'élément parent est encore dans la corbeille |
| 2 | Claude | Requête SQL de stock bas et définition d'une commande en retard | Comparaison du résultat avec les données de `seed.sql` | Seuil propre à chaque produit au lieu d'une valeur fixe |
| 3 | Claude | Organisation des fichiers de langue et table `UserPreference` | Changement de langue, déconnexion puis reconnexion depuis un autre navigateur | Langue de secours en français quand une clé manque |
| 4 | Claude | Explication du risque de doublon et de l'identifiant d'idempotence | Relecture par les deux membres, tests en cours | Désactivation du bouton d'envoi pendant la requête |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

L'IA a proposé de restaurer automatiquement toutes les données liées lors de la restauration d'un client (commandes comprises). En testant, nous avons vu que des commandes supprimées volontairement revenaient sans que l'administrateur l'ait décidé. Nous avons changé la règle : chaque élément se restaure séparément, et un élément dépendant ne peut pas être restauré tant que son parent est dans la corbeille.

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

L'idempotence : une même demande envoyée deux fois doit produire le même résultat qu'une seule fois. Si la réponse du serveur se perd, l'utilisateur réessaie, et sans identifiant unique le serveur créerait un deuxième enregistrement. Avec un identifiant mémorisé, le serveur reconnaît la demande déjà traitée et ne la refait pas.

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 10-12-2026 | 4 h | Corbeille et restauration, alertes du tableau de bord, préférences et langues, contrôle qualité, mise à jour du README et des scripts SQL | Finaliser la gestion de la perte de connexion et débloquer « Mot de passe oublié » | « Mot de passe oublié » bloqué |

---

## Répartition du travail pour la partie 2

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | Écran de la corbeille, suppression définitive réservée à l'administrateur, règle sur les données liées, alerte de commandes en retard, liens des alertes vers les listes filtrées, table `UserPreference`, notifications, contrôle qualité |
| Membre 2 (ETU 2) | Restauration d'un élément, journalisation de la restauration et de la suppression définitive, alerte de stock bas, affichage texte et icône des alertes, calcul des alertes côté base, choix de la langue, enregistrement des préférences côté serveur |

---

## Bilan final du projet

**Points réussis :** la corbeille avec restauration, les alertes du tableau de bord, les préférences et la langue conservées entre navigateurs, le journal des actions sensibles, l'historique des statuts et la vérification de l'e-mail sont opérationnels.

**Difficultés principales du projet :** définir la bonne règle pour les données liées lors d'une restauration, calculer les alertes côté base sans ralentir le tableau de bord, et traiter la perte de connexion sans créer de doublons. La fonction « Mot de passe oublié » est restée bloquée.

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** chaque action passe par une route qui doit vérifier les droits côté serveur. Les données envoyées par le formulaire ne sont jamais fiables et doivent être contrôlées. Les calculs (alertes, filtres) sont plus sûrs et plus rapides dans la base de données que dans la page.

**Évolution de la façon de travailler avec l'IA entre le niveau 1 et le niveau 3 :** au niveau 1, nous recopiions surtout des solutions. Au niveau 3, nous demandons des explications et des idées de conception, puis nous testons et corrigeons ce qu'elle propose avant de l'adopter.

**Points à reprendre avec l'enseignant :** débloquer « Mot de passe oublié », finaliser la gestion de la perte de connexion, ajouter des tests automatisés, et passer de l'envoi simulé à un envoi réel d'e-mails.