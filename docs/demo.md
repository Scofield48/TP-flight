# Démonstration RMC

## Préparation

1. Installer les dépendances, exécuter `php scripts/init_db.php`, puis démarrer le serveur PHP.
2. Utiliser le compte administrateur de démonstration documenté dans le README et créer un compte utilisateur distinct pour illustrer l'accès refusé. Une inscription publique ne confère jamais de rôle administrateur.
3. Vérifier les données fictives de véhicules et de catégories ; configurer SMTP localement uniquement si la démonstration inclut la réception réelle d'un lien de réinitialisation.
4. Les identifiants de démonstration doivent être saisis le jour de la présentation et ne doivent pas être enregistrés dans le dépôt.

## Sept actions imposées par le cahier des charges

1. **Inscription** : créer un compte utilisateur puis s'y connecter ; toute inscription publique reste au rôle utilisateur.
2. **Créer un client** : ajouter un client fictif, ouvrir sa fiche et montrer ses données liées.
3. **Créer une commande** : créer une réservation pour un véhicule et une période libres ; montrer le tarif calculé et l'état en attente.
4. **Filtrer les données** : rechercher le client et filtrer/ordonner les véhicules ou réservations.
5. **Action interdite** : se connecter avec le compte utilisateur et tenter d'ouvrir `/users` ou de modifier une catégorie ; montrer le refus côté serveur.
6. **Suppression confirmée** : revenir au compte autorisé, archiver le client après confirmation, puis le restaurer depuis la corbeille.
7. **Tableau de bord** : ouvrir les indicateurs et le graphique après avoir créé des données métier.

## Éléments complémentaires

- Montrer le journal d'actions avec le compte administrateur, le profil et l'invalidation de session après modification du mot de passe.
- Présenter les contrats, paiements simulés et retours seulement après les sept actions obligatoires.
- Le binôme doit renseigner les noms, rôles de présentation et contributions réelles avant de remettre ce document.
