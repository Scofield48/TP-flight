# Maquettes basse fidélité — RMC

Ces wireframes expriment la hiérarchie et le parcours fonctionnel, pas le rendu final. La charte de l'application est décrite dans [la note de recherche](./recherche.md) ; le persona et les règles visuelles doivent être validés par le binôme.

## Tableau de bord gestionnaire — grand écran

```text
+--------------------------------------------------------------------------------+
| RMC · Rent My Car       Clients  Véhicules  Réservations  Tableau de bord  Profil|
+--------------------------------------------------------------------------------+
| TABLEAU DE BORD                                             [Période ▼]         |
|                                                                                |
| [ Locations actives ] [ Réservations à confirmer ] [ Recettes du mois ]         |
|                                                                                |
| +------------------------------ Activité mensuelle --------------------------+ |
| |                               graphique                                    | |
| |                    barres : paiements enregistrés / mois                   | |
| +----------------------------------------------------------------------------+ |
|                                                                                |
| Réservations récentes                                                          |
| Client          Véhicule       Départ       Retour        État       [Détail]   |
+--------------------------------------------------------------------------------+
```

## Liste de véhicules — grand écran

```text
+--------------------------------------------------------------------------------+
| RMC · Menu adapté au rôle                                                     |
+--------------------------------------------------------------------------------+
| VÉHICULES                                              [+ Ajouter un véhicule] |
| [Immatriculation, marque, modèle________] [Catégorie ▼] [État ▼] [Rechercher] |
| [Trier par ▼] [Ordre ▼]                                                       |
| Immatriculation | Véhicule       | Catégorie | Disponibilité | Tarif/jour       |
| ...             | ...            | ...       | ...           | ...              |
|                        [Précédent] 1  2 [Suivant]                             |
+--------------------------------------------------------------------------------+
```

## Création de réservation — grand écran

```text
+--------------------------------------------------------------------------------+
| NOUVELLE RÉSERVATION                                                          |
| Client*                [Sélectionner un client___________________________]    |
| Véhicule*              [Sélectionner un véhicule_________________________]    |
| Date de départ*        [____-__-__]     Date de retour* [____-__-__]          |
| Tarif calculé          [prix/jour × nombre de jours]                          |
|                                                                                |
| [Créer en attente]      [Annuler]                                              |
| Les erreurs de validation apparaissent au-dessus du formulaire.               |
+--------------------------------------------------------------------------------+
```

## Adaptation mobile

```text
+----------------------------------+
| RMC                    [Menu ☰]  |
| TABLEAU DE BORD                  |
| [Locations actives]              |
| [À confirmer]                    |
| [Recettes]                       |
| Activité mensuelle               |
| [Graphique défilant/redimensionné]|
| Réservations récentes            |
| [Carte client + état + détail]   |
+----------------------------------+
```

## États à dessiner et vérifier

- Liste initiale, résultat de recherche vide, chargement, erreur serveur et confirmation après action.
- Formulaire invalide avec messages associés aux champs ; bouton destructif suivi d'une confirmation.
- Accès interdit par rôle, ressource introuvable, corbeille vide et journal sans entrée.
- Binôme : insérer ici les captures ou exports graphiques finalisés après validation visuelle.
