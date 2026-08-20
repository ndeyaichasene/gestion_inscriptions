# DEVLOG - Gestion des Inscriptions

**Développeuse :** Ndeye Aissatou Sene  
**Projet :** Gestion des Inscriptions & Scolarité (POO - MVC - PostgreSQL)

---

## 1. Modélisation de la Base de Données (PostgreSQL)

- **`etablissements`** : Référentiel des structures scolaires (nom, adresse).
- **`anneeScolaires`** : Années scolaires avec indicateur d'activation (`actif`).
- **`tuteurs`** : Informations sur les parents ou responsables légaux (nom, prénom, téléphone, email).
- **`eleves`** : Informations des élèves (nom, prénom, matricule unique, date de naissance, liaison `tuteur_id`).
- **`classes`** : Classes rattachées à un établissement (`nomClasse`, `etablissement_id`).
- **`roles`** : Référentiel des rôles système (Administrateur, Secrétaire, Enseignant, Directeur, Surveillant).
- **`utilisateurs`** : Comptes d'accès pour la connexion, avec clé étrangère vers `roles` et `etablissements`.
- **`inscriptions`** : Table pivot reliant l'élève, la classe, l'année scolaire et l'utilisateur avec un statut (`Inscrit`, `En_attente`, `Non_affecte`).
- **`typeTransferts`** : Types de mobilités (Transfert entrant, Transfert sortant).
- **`transferts`** : Historique des transferts d'un élève entre établissements sortant et entrant.

---

## 2. Les Entités (Domain Model POO)

Chaque entité encapsule ses propriétés en visibilité `private` avec ses constructeurs, accesseurs (`getters`), mutateurs (`setters`) et une méthode statique de fabrique `toEntity(stdClass $obj)` pour l'hydratation depuis les résultats PDO :

- **`Eleve`** : Modélise l'élève avec son matricule, son identité, sa date de naissance (`DateTime`) et son objet `Tuteur`.
- **`Tuteur`** : Modélise le tuteur légal (nom, prénom, téléphone, email).
- **`Classe`** : Modélise une classe et sa liaison avec l'objet `Etablissement`.
- **`Etablissement`** : Modélise l'école ou le groupe scolaire.
- **`AnneScolaire`** : Modélise l'année académique et son état d'activité.
- **`Inscription`** : Agrège un `Eleve`, une `Classe`, une `AnneScolaire`, un `Utilisateur` et un `StatutInscription`.
- **`StatutInscription`** *(Enum)* : Énumération typée (`Inscrit`, `En_attente`, `Non_affecte`) avec méthode utilitaire pour les classes CSS associées.
- **`Role`** : Modélise les autorisations / profils utilisateurs.
- **`Utilisateur`** : Modélise le compte utilisateur avec son `Role` et son `Etablissement`.
- **`Transfert`** & **`StatutTransfert`** : Modélisation des flux de transfert.

---

## 3. Le Core & Utilitaires

- **`Database`** *(Singleton PDO)* :
  - Connexion unique à la base de données PostgreSQL (`amal_inscription`).
  - Méthodes génériques de requêtage : `executeQuery()` (avec support `single` / `all` en objets) et `executeUpdate()` (gestion `INSERT` avec `lastInsertId` et `UPDATE`/`DELETE`).
- **`Router`** :
  - Analyse de l'URI demandée (`$_SERVER['REQUEST_URI']`).
  - Dispatch vers le contrôleur et la méthode correspondante.
- **`Debug`** :
  - Fonctions d'assistance au développement (`dump`, `dd`).
- **`controller.php`** :
  - Fonction `renderView(string $file, array $datas)` qui extrait les données et injecte la vue demandée.

---

## 4. Les Repositories

- **`ClasseRepository`** :
  - `getAllClasse()` : Récupère l'ensemble des classes avec leur établissement respectif.
- **`InscriptionRepository`** :
  - `getAllInscriptionsAndEleves(int $idAnnee, ?int $limit, int $offset)` : Requête complète avec jointures multiples (`eleves`, `tuteurs`, `classes`, `etablissements`, `anneeScolaires`, `utilisateurs`, `roles`) et pagination SQL (`LIMIT` / `OFFSET`).
  - `countInscriptions(int $idAnnee)` : Compte le total des dossiers d'inscriptions pour une année donnée afin de calculer la pagination.
  - `getAllInscription(int $idAnnee)` : Liste brute des inscriptions.
- `UtilisateurRepository` j'ai eu du mal a recuperer     l'utilisateur connecte vue qu'on a pas encore de page de connexion j'ai aussi pense a le mettre dans la session mais pour l'instant j'ai une fonction getUserById pour savoir qui est connecter 

---

## 5. La Couche Service

- **`src/Service/InscriptionService.php`** :
  - `getPageInscriptions(int $idAnnee, int $page, int $limit)` : Centralise la logique métier de pagination (comptage, calcul des pages, offset) et orchestre les appels aux repositories `InscriptionRepository` et `ClasseRepository`. Allège considérablement le contrôleur et la vue.

---

## 6. Contrôleur & Vues

- **`EleveController`** :
  - Méthode `index()` : Récupère le numéro de page depuis `$_GET['page']`, délègue la préparation des données à `InscriptionService::getPageInscriptions()`, et appelle `renderView()`.
- **`src/View/Inscription/index.php`** :
  - **Vue allégée (Clean View)** : Utilise directement les méthodes d'aide des entités (`$eleve->getNomComplet()`, `$eleve->getInitiales()`, `$eleve->getDateNaissanceFormattee()`, `$classe->getNiveau()`, `$tuteur->getNomComplet()`).
  - **En-tête & Profil** : Affichage de l'établissement, de l'année scolaire et du profil connecté.
  - **Cartes d'actions** : Accès rapide (Inscription, Réinscription, Transferts entrant / sortant).
  - **Filtres dynamiques** : Recherche textuelle instantanée, sélection de classe et filtre par statut.
  - **Tableau des élèves** : Rendu clair et concis des lignes du tableau.
  - **Pagination** : Navigation complète numérotée avec boutons précédent / suivant.


## 7. DIFFICULE**
- **la pagination** meme si j'avais pas de pagination il s'afficher et le coach dit que que une seule paage n'est pas une pagination donc j'ai ajouter une condition pour verifier le total page s'il est strictement superieur a 1 avant de faire une pagination