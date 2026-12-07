# Analyse du cahier des charges — RMC

## Sources et priorité

- **Exigence officielle** : *Cahier des charges : application de gestion*, ITUniversity, décembre 2026, 3 pages. En cas de conflit, ce document prévaut.
- **Adaptation demandée** : `RMC_Prompt_Claude.txt`, qui décrit le domaine de location automobile, les entités métier et une proposition d'architecture.
- **Décision utilisateur** : SQLite uniquement. Le PDF ne prescrit pas de moteur de base de données ; cette décision confirme le squelette initial (`PDO_SQLITE`).

## Synthèse des exigences officielles

| Domaine | Exigence du PDF | Adaptation retenue pour RMC |
|---|---|---|
| Binôme et recherche | Participation des deux membres, réponses de 3 à 5 lignes avec sources fiables, justification des choix, valeurs chiffrées sourcées et sujets ouverts signalés. | Conserver ces éléments dans la note de recherche et le suivi du binôme ; les identités et contributions restent à renseigner par les membres. |
| Rôles | Visiteur, utilisateur, gestionnaire, administrateur ; droits précis sous forme de tableau. | Visiteur = session absente ; utilisateur = opérations courantes ; gestionnaire = opérations métier ; administrateur = comptes et droits. |
| Authentification et autorisation | Inscription, connexion, déconnexion, réinitialisation du mot de passe ; pages et actions contrôlées selon quatre rôles. | Comptes d'employés et contrôle d'accès serveur. Le mot de passe oublié avec e-mail appartient au niveau 3. |
| Navigation | Menu, une route par écran, page introuvable. | Routes explicites, menu selon la session et pages privées protégées. |
| Listes et détails | Listes clients, produits et commandes avec pagination, tri, recherche et filtres ; fiches détaillées et données liées. | Clients, véhicules, réservations/location et catégories. La disponibilité des véhicules doit être calculée selon les périodes, pas seulement un champ. |
| Formulaires et suppression | Création, modification, validation ; suppression avec confirmation. | Validation côté serveur, protection contre double envoi/CSRF, conservation des données historiques selon les relations. |
| Tableau de bord | Indicateurs clés **et un graphique**. | Indicateurs calculés à partir des données réelles ; recettes et activité de location sont adaptées au métier. |
| Profil et retours | Modification du profil et du mot de passe ; succès, erreurs, chargement et état vide. | Profil employé et messages d'état sans détails techniques exposés. |
| Données | Entités obligatoires `User`, `Customer`, `Category`, `Product`, `Order`, `OrderLine`; cardinalités client→commandes, commande→lignes, ligne→produit. | Utilisateurs, clients, catégories, véhicules, réservations/locations et lignes de location. Les tables de paiement, contrat, retour et journal sont complémentaires. |
| Design | Persona, parcours, navigation, charte, grille, espacement, typographie, contraste, zones tactiles, composants, états, maquettes et tests. | Interface responsive pour l'agence ; les tailles et critères chiffrés devront être justifiés par des sources dans la note dédiée. |
| Niveaux | Niveau 1 : inscription, connexion, rôles, CRUD clients. Niveau 2 : produits, commandes, filtres, tableau de bord, profil. Niveau 3 : réinitialisation e-mail, historique, corbeille, journal. | Les niveaux seront développés strictement dans cet ordre ; les fonctionnalités métier complémentaires seront identifiées comme telles. |
| Livrables et démonstration | Dépôt/README, SQL et données de démonstration, maquettes, application fonctionnelle, note de recherche. Démo : inscription, client, commande, filtre, action interdite, suppression confirmée, tableau de bord. | Préparer une démonstration réelle de bout en bout ; les sept actions officielles ne peuvent pas être remplacées par un scénario enrichi. |

## Permissions proposées

| Action | Visiteur | Utilisateur | Gestionnaire | Administrateur |
|---|---:|---:|---:|---:|
| Inscription / connexion | Oui | Oui | Oui | Oui |
| Consulter les véhicules | Oui | Oui | Oui | Oui |
| Consulter les autres données autorisées | Non | Oui | Oui | Oui |
| Consulter et créer des clients | Non | Oui | Oui | Oui |
| Modifier des clients | Non | Oui | Oui | Oui |
| Archiver un client | Non | Non | Oui | Oui |
| Gérer véhicules, catégories, réservations, contrats et paiements | Non | Selon permission | Oui | Oui |
| Tableau de bord et statistiques | Non | Non | Oui | Oui |
| Gérer comptes, rôles et permissions | Non | Non | Non | Oui |

Ces permissions sont une décision d'adaptation à valider par le binôme ; l'obligation du PDF est de définir les droits et de les vérifier côté serveur.

## Modèle de données conceptuel retenu

- Un utilisateur enregistre plusieurs commandes ; une commande est créée par un seul utilisateur.
- Un client peut passer plusieurs commandes ; une commande appartient à un seul client.
- Une catégorie regroupe plusieurs véhicules ; chaque véhicule appartient à une catégorie.
- Une commande comprend une ou plusieurs lignes ; chaque ligne concerne un véhicule et une période.
- Une commande peut recevoir plusieurs paiements et posséder au plus un retour et un contrat.
- Un utilisateur peut produire plusieurs entrées de journal.
- Les données liées à une commande ne sont pas supprimées en cascade ; les clés étrangères préservent l'historique.
- Les réservations en attente ne bloquent pas un véhicule ; la confirmation réserve la période. La confirmation revalide les chevauchements en base, avec la règle `début existant < fin demandée ET fin existante > début demandé`.

## Points de conflit ou de décision

1. **Moteur de base** : la remarque finale du prompt dit à la fois « uniquement SQLite » et « uniquement MySQL ». L'utilisateur a confirmé **SQLite uniquement**. MySQL ne sera pas utilisé.
2. **Graphique** : la mention « pas forcément un graphique » du prompt contredit le PDF ; le graphique reste obligatoire.
3. **Rôles persistés** : le visiteur est un état non authentifié, pas un compte à enregistrer en base.
4. **Inscription initiale** : décision d'initialisation, non exigée par le PDF : le premier compte reçoit administrateur, les inscriptions suivantes utilisateur. Aucun rôle n'est choisi dans le formulaire.
5. **Suppression** : les clients sont archivés afin de préserver les références historiques ; la corbeille avec restauration reste une fonctionnalité du niveau 3.
6. **Réinitialisation par e-mail** : transport retenu par l'utilisateur : SMTP via PHPMailer et variables locales `.env`. Les identifiants réels sont à configurer localement, pas à communiquer ni à versionner.
7. **Décision utilisateur** : durée facturée par différence des dates (la date de retour est exclue ; 10→13 = 3 jours). Une réservation en attente ne bloque pas le véhicule ; le contrôle a lieu lors de sa confirmation. Un statut actif bloque également la période.
8. **Règles métier à confirmer par le binôme** : fuseau horaire, conditions de modification/annulation et retards/frais.
9. **Niveau 3** : réinitialisation SMTP, corbeille avec restauration des clients/véhicules et journal des actions réservé à l'administrateur ; voir les contrôleurs et modèles correspondants.
10. **Livrables de conception** : note de recherche sourcée, maquettes basse fidélité et déroulé des sept actions de démonstration dans `docs/recherche.md`, `docs/maquettes.md` et `docs/demo.md`.
11. **Éléments d'équipe** : noms/numéros étudiants, répartition et participation aux tests/présentation à compléter par le binôme.

## État du dépôt au démarrage

Le dépôt contenait un point d'entrée Flight et un squelette MVC minimal (contrôleurs, modèles, vues), une connexion PDO SQLite configurée et aucune table ni fonctionnalité métier. Le code est donc à construire ; la présence des fichiers de base MVC ne signifie pas que les exigences applicatives étaient déjà réalisées.
