# Note de recherche — RMC

Chaque réponse ci-dessous résume une piste demandée par le cahier des charges. Les paramètres propres à RMC sont des décisions de projet, pas des seuils imposés par le professeur ou les sources.

## Authentification et sécurité

### Stockage du mot de passe
Un mot de passe ne doit être ni stocké en clair ni chiffré de façon réversible ; il doit être haché avec un algorithme adaptatif et un sel. RMC utilise `password_hash` et `password_verify` de PHP, qui gèrent le sel et le format du hachage. Le formulaire exige **15 caractères minimum**, choix aligné sur la recommandation NIST applicable à une authentification par mot de passe seul ([OWASP Password Storage](https://cheatsheetseries.owasp.org/cheatsheets/Password_Storage_Cheat_Sheet.html), [NIST SP 800-63B, § 3.1.1.2](https://pages.nist.gov/800-63-4/sp800-63b.html)).

### Session ou jeton
Une session conserve l'état côté serveur et le navigateur ne transporte qu'un identifiant de session ; un jeton porteur contient l'autorité d'accès et doit être protégé contre le vol. Pour l'interface web RMC, une session PHP est retenue afin de simplifier la révocation lors de la déconnexion ou d'un changement de mot de passe. Les liens de récupération sont des jetons aléatoires à usage unique, hachés en base et transmis uniquement par e-mail ([OWASP Session Management](https://cheatsheetseries.owasp.org/cheatsheets/Session_Management_Cheat_Sheet.html), [OWASP Forgot Password](https://cheatsheetseries.owasp.org/cheatsheets/Forgot_Password_Cheat_Sheet.html)).

### Réinitialisation du mot de passe
OWASP recommande des jetons aléatoires, suffisamment longs, stockés de façon sûre, à usage unique et à expiration appropriée ; la réponse doit éviter de révéler si le compte existe. RMC génère **32 octets** avec `random_bytes`, encode le jeton pour l'URL, et ne conserve que son empreinte ; son expiration après **1 heure** et sa limitation à une demande par compte chaque **minute** sont des paramètres de projet, non des durées prescrites par OWASP. Un échec SMTP est consigné côté serveur et l'écran garde une réponse générique pour limiter l'énumération des comptes ([OWASP Forgot Password](https://cheatsheetseries.owasp.org/cheatsheets/Forgot_Password_Cheat_Sheet.html), [PHP `random_bytes`](https://www.php.net/manual/en/function.random-bytes.php)).

## Autorisation, routes et données

### Authentification et autorisation
L'authentification établit l'identité d'un compte, tandis que l'autorisation décide si cette identité peut réaliser une action donnée. Être connecté ne confère donc pas automatiquement le droit de modifier une catégorie, confirmer une réservation ou changer un rôle. Cette distinction est appliquée par les gardes de rôles dans les contrôleurs ([OWASP Authorization Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Authorization_Cheat_Sheet.html)).

### Où vérifier les droits
Les droits doivent être vérifiés côté serveur sur chaque requête protégée, indépendamment des boutons visibles dans la page. RMC applique les contrôles d'accès dans les méthodes des contrôleurs et vérifie aussi la propriété des réservations lorsqu'un employé agit sur une réservation. Les formulaires POST ajoutent un jeton CSRF vérifié côté serveur, conformément au modèle de défense recommandé pour les applications à sessions ([OWASP Authorization](https://cheatsheetseries.owasp.org/cheatsheets/Authorization_Cheat_Sheet.html), [OWASP CSRF Prevention](https://cheatsheetseries.owasp.org/cheatsheets/Cross-Site_Request_Forgery_Prevention_Cheat_Sheet.html)).

### Route et page introuvable
Une route associe une méthode HTTP et un chemin à une action du contrôleur ; séparer les routes rend les écrans et opérations prévisibles. FlightPHP fournit cette correspondance et RMC déclare une route par écran ou opération, avec des contraintes sur les identifiants. Une ressource absente produit une réponse 404 et une vue française dédiée, plutôt qu'une erreur technique exposée ([Documentation FlightPHP v3](https://docs.flightphp.com/en/v3/), [RFC 9110, § 15.5.5](https://www.rfc-editor.org/rfc/rfc9110.html#name-404-not-found)).

### Pagination côté client ou serveur
La pagination côté client doit déjà charger toutes les lignes ; côté serveur, la base ne renvoie que la page demandée. RMC utilise le serveur avec `LIMIT` et `OFFSET`, afin que recherche, filtres, tri et pagination s'appliquent aux données sans charger toute la table dans le navigateur. La taille de **10 lignes** est un réglage de l'application pour garder les listes compactes, pas une valeur normative ([SQLite SELECT — LIMIT](https://www.sqlite.org/lang_select.html#the_limit_clause)).

### Recherche, filtres et tri
Les filtres sont construits avec des paramètres préparés, et les colonnes de tri sont sélectionnées dans une liste autorisée plutôt qu'insérées librement depuis l'URL. SQLite exécute la sélection, le tri et la limite dans la requête ; les contrôles métiers, comme une période de location valide, restent également vérifiés côté serveur. Cette combinaison suit les recommandations OWASP sur la validation et les requêtes paramétrées ([SQLite SELECT](https://www.sqlite.org/lang_select.html), [OWASP Input Validation](https://cheatsheetseries.owasp.org/cheatsheets/Input_Validation_Cheat_Sheet.html), [OWASP SQL Injection Prevention](https://cheatsheetseries.owasp.org/cheatsheets/SQL_Injection_Prevention_Cheat_Sheet.html)).

### Relations entre entités
Le modèle relie les utilisateurs aux commandes, les clients aux commandes, les catégories aux véhicules et les commandes à leurs lignes ; une ligne identifie un véhicule et une période. Les clés étrangères et contraintes SQLite rendent ces associations vérifiables par la base, au lieu de dépendre seulement des formulaires. Contrats, paiements, retours et journal sont des entités complémentaires adaptées à la location automobile ([SQLite Foreign Key Support](https://www.sqlite.org/foreignkeys.html), [schéma conceptuel RMC](./mcd.mmd)).

### Éviter les requêtes N+1
Le problème N+1 apparaît lorsqu'une liste est chargée par une requête puis que chaque ligne déclenche une requête supplémentaire pour ses données liées. RMC privilégie des jointures pour afficher, par exemple, les véhicules avec leur catégorie ou les réservations avec les clients et véhicules. Cette approche réduit les allers-retours à la base sans charger des relations inutiles ([SQLAlchemy — Relationship Loading](https://docs.sqlalchemy.org/en/20/orm/queryguide/relationships.html)).

### Validation des entrées
La validation syntaxique vérifie le format et le type ; la validation sémantique vérifie que la valeur a un sens métier, comme une date de retour postérieure au départ. RMC valide les données côté serveur même si les champs HTML ont aussi des contraintes, et utilise des requêtes préparées pour les valeurs SQL. L'autorisation est vérifiée séparément : un identifiant valide ne prouve pas qu'un compte peut agir sur la ressource ([OWASP Input Validation](https://cheatsheetseries.owasp.org/cheatsheets/Input_Validation_Cheat_Sheet.html)).

### Suppression et intégrité référentielle
Une suppression physique peut rendre incohérentes les réservations et pièces historiques ; les clés étrangères SQLite restreignent donc la suppression de données référencées. Les clients et véhicules sont archivés avec une date de suppression, puis peuvent être restaurés depuis la corbeille sans perdre l'état antérieur du véhicule. Les catégories non vides ne sont pas supprimables ; ce comportement est un choix de conservation propre à RMC ([SQLite Foreign Key Support](https://www.sqlite.org/foreignkeys.html)).

## Conception de l'interface

### Persona et parcours
Les personas servent à rendre explicites les besoins, objectifs et irritants de groupes d'utilisateurs, mais doivent s'appuyer sur une recherche réelle. Le persona « gestionnaire d'agence » et son parcours de création-confirmation-retour sont ici des hypothèses de conception dérivées du domaine, pas des résultats d'entretiens. Le binôme doit les valider ou les corriger après échange avec des utilisateurs potentiels ([Nielsen Norman Group — Personas](https://www.nngroup.com/articles/persona/)).

### Navigation et structure
Le menu organise les tâches par rôle, tandis que chaque page garde un titre, un état vide et une action principale identifiable. Les liens de gestion du journal et des comptes sont réservés au rôle administrateur, et les gardes serveur restent la véritable protection. Les maquettes décrivent le parcours principal avant validation visuelle par le binôme ([FlightPHP v3](https://docs.flightphp.com/en/v3/), [OWASP Authorization](https://cheatsheetseries.owasp.org/cheatsheets/Authorization_Cheat_Sheet.html)).

### Grille responsive et unités
Les listes privilégient une largeur de contenu maximale de **1 120 px** et passent à une colonne sous **680 px** ; ces valeurs sont des paramètres d'interface RMC. Les espacements en `rem` suivent la taille de police racine, tandis que les media queries adaptent la grille à la largeur disponible. Bootstrap 5 apporte des composants et une base responsive, complétés par la feuille CSS du projet ([Bootstrap 5.3](https://getbootstrap.com/docs/5.3/getting-started/introduction/), [MDN — CSS values and units](https://developer.mozilla.org/en-US/docs/Learn_web_development/Core/Styling_basics/Values_and_units)).

### Typographie et contraste
La pile système évite de dépendre d'une police distante et conserve une hiérarchie lisible entre titres, libellés, tableaux et aides. La charte choisie est **bleu nuit avec accents or/cuivre** ; les accents ne remplacent pas la couleur du texte et doivent rester lisibles sur chaque fond. WCAG 2.2 niveau AA demande un contraste d'au moins **4,5:1** pour le texte courant et **3:1** pour le grand texte ; les couleurs CSS de RMC doivent être contrôlées avec un outil de contraste avant la remise finale ([WCAG 2.2, critère 1.4.3](https://www.w3.org/TR/WCAG22/#contrast-minimum)).

### Zones tactiles et états
WCAG 2.2 AA fixe une cible minimale de **24 × 24 pixels CSS** avec exceptions ; RMC choisit une hauteur de **44 px** pour les champs et boutons afin de faciliter leur activation. Les états de succès, erreur et liste vide sont visibles, et les actions destructives demandent confirmation avant archivage. Les essais clavier et mobile restent à effectuer manuellement ([WCAG 2.2, critère 2.5.8](https://www.w3.org/TR/WCAG22/#target-size-minimum)).

### Bibliothèques et choix techniques
FlightPHP est conservé parce qu'il est déjà le socle MVC du dépôt et expose un routage minimal cohérent avec le projet. SQLite via PDO répond à la décision confirmée par l'utilisateur et permet un schéma reproductible sans serveur de base séparé ; Bootstrap fournit les composants responsives et Chart.js le graphique demandé par le PDF. Les choix ne remplacent pas les protections applicatives : validation, autorisation et contraintes restent explicites dans RMC ([FlightPHP v3](https://docs.flightphp.com/en/v3/), [SQLite](https://www.sqlite.org/), [Bootstrap 5.3](https://getbootstrap.com/docs/5.3/getting-started/introduction/), [Chart.js](https://www.chartjs.org/docs/latest/charts/bar.html)).

### Photos automobiles de démonstration
Les véhicules disposant déjà d'une photo enregistrée conservent toujours cette source ; seuls les enregistrements sans photo reçoivent une URL d'illustration choisie d'après leur catégorie. Les images Unsplash sont servies avec des largeurs responsives et une compression de format/qualité, et une illustration locale apparaît si le chargement échoue. Ces visuels enrichissent uniquement le rendu : ils ne modifient ni les véhicules ni les autres données de la base ([Licence Unsplash](https://unsplash.com/license)).

## Points restant à valider

- **Binôme** : ajouter les noms, numéros étudiants, répartition effective du travail, participation aux recherches et date des essais utilisateurs ; ces informations ne sont pas disponibles dans le dépôt.
- **Recherche utilisateur** : confirmer le persona, le parcours et les libellés avec des personnes représentatives de l'agence.
- **Conformité visuelle** : mesurer les contrastes réels et tester le clavier, les messages d'erreur et l'affichage mobile avant la démonstration.
- **Règles métier** : préciser avec le binôme le fuseau horaire, les conditions d'annulation/modification et le traitement des retards ; ce sont des décisions métier encore ouvertes.
