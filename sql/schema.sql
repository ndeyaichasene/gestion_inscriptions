CREATE TABLE etablissements(
    id SERIAL PRIMARY KEY,
    nom VARCHAR (50) NOT NULL,
    adresse VARCHAR (50) 
);
CREATE TABLE anneeScolaires(
    id SERIAL PRIMARY KEY,
    nom VARCHAR (30) UNIQUE ,
    actif INTEGER NOT NULL 
);
Alter TABLE anneeScolaires
drop COLUMN DATE;
CREATE TABLE tuteurs(
    id SERIAL PRIMARY KEY,
    nom VARCHAR (50) NOT NULL,
    prenom VARCHAR (50) NOT NULL,
    telephone VARCHAR (30) UNIQUE NOT NULL,
    email VARCHAR (30) UNIQUE NOT NULL
 );

 CREATE TABLE eleves(
    id SERIAL PRIMARY KEY,
    nom VARCHAR (50) NOT NULL,
    prenom VARCHAR (50) NOT NULL,
    matricule VARCHAR (30) UNIQUE NOT NULL,
    dateNaissance DATE ,
    tuteur_id int REFERENCES tuteurs(id),
);
CREATE TABLE classes(
    id SERIAL PRIMARY KEY,
    nomClasse VARCHAR (30) UNIQUE NOT NULL,
    etablissement_id int REFERENCES etablissements(id)

);

CREATE TABLE roles(
    id SERIAL PRIMARY KEY,
    nomRole VARCHAR (50) NOT NULL
);

  CREATE TABLE utilisateurs(
    id SERIAL PRIMARY KEY,
    nomComplet VARCHAR (50) NOT NULL,
    telephone VARCHAR (30) UNIQUE NOT NULL,
    email VARCHAR (30) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role_id INT REFERENCES roles(id),
    etablissement_id INT REFERENCES etablissements(id) ON DELETE CASCADE
);



 CREATE TABLE inscriptions(
    id SERIAL PRIMARY KEY,
    annee_id INT REFERENCES anneeScolaires(id) ON DELETE CASCADE,
    eleve_id INT REFERENCES eleves(id) ON DELETE CASCADE,
    classe_id INT REFERENCES classes(id) ON DELETE CASCADE,
    statut VARCHAR(50) check(statut IN('Inscrit','En_attente','Non_affecte')) DEFAULT 'En_attente',
    utilisateur_id INT REFERENCES utilisateurs(id) ON DELETE CASCADE
);

CREATE TABLE typeTransferts(
    id SERIAL PRIMARY KEY,
    nom VARCHAR (50) NOT NULL
);

CREATE TABLE transferts(
    id SERIAL PRIMARY KEY,
    type_id INT REFERENCES typeTransferts(id) ON DELETE CASCADE,
    id_etablissement_sortant int REFERENCES etablissements(id),
    id_etablissement_entrant int REFERENCES etablissements(id),
    inscription_id INT REFERENCES inscriptions(id) ON DELETE CASCADE

);
 









TRUNCATE TABLE statuts
 RESTART IDENTITY CASCADE;
DROP TABLE statuts
;