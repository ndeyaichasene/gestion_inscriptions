CREATE TABLE etablissements(
    id SERIAL PRIMARY KEY,
    nom VARCHAR (50) NOT NULL,
    adresse VARCHAR (50) 
);
INSERT INTO etablissements (nom, adresse) VALUES
('Primaire Al Amal', 'Dakar'),
('École Les Pionniers', 'Thiès'),
('Groupe Scolaire Excellence', 'Saint-Louis'),
('École La Réussite', 'Dakar'),
('École Horizon', 'Mbour');
CREATE TABLE anneeScolaires(
    id SERIAL PRIMARY KEY,
    nom VARCHAR (30) UNIQUE ,
    actif INTEGER NOT NULL 
);
INSERT INTO anneeScolaires (nom, actif) VALUES
('2026-2027', 1),
('2025-2026', 0),
('2024-2025', 0);
CREATE TABLE tuteurs(
    id SERIAL PRIMARY KEY,
    nom VARCHAR (50) NOT NULL,
    prenom VARCHAR (50) NOT NULL,
    telephone VARCHAR (30) UNIQUE NOT NULL,
    email VARCHAR (30) UNIQUE NOT NULL
 );
 INSERT INTO tuteurs (nom, prenom, telephone, email) VALUES
('Fall', 'Marième', '+221774201804', 'marieme@gmail.com'),
('Sy', 'Khadiatou', '+221704567890', 'khadiatou@gmail.com'),
('Tidiane', 'Ibrahima', '+221779998877', 'ibrahima@gmail.com'),
('Diop', 'Babacar', '+221773332211', 'babacar@gmail.com'),
('Ndiaye', 'Saliou', '+221784443322', 'saliou@gmail.com');

 CREATE TABLE eleves(
    id SERIAL PRIMARY KEY,
    nom VARCHAR (50) NOT NULL,
    prenom VARCHAR (50) NOT NULL,
    matricule VARCHAR (30) UNIQUE NOT NULL,
    dateNaissance DATE ,
    tuteur_id int REFERENCES tuteurs(id),
);
INSERT INTO eleves 
(nom, prenom, matricule, dateNaissance, tuteur_id) VALUES
('Fall', 'Awa', 'JE-26001', '2014-05-18', 1),
('Ba', 'Mariama', 'JE-26007', '2014-05-30', 2),
('Tidiane', 'Cheikh', 'JE-26008', '2018-02-15', 3),
('Diop', 'Mouhamed', 'JE-26011', '2019-03-10', 4),
('Ndiaye', 'Aïssatou', 'JE-26012', '2019-07-22', 5);
CREATE TABLE classes(
    id SERIAL PRIMARY KEY,
    nomClasse VARCHAR (30) UNIQUE NOT NULL,
    etablissement_id int REFERENCES etablissements(id)

);
INSERT INTO classes (nomClasse, etablissement_id) VALUES
('CM2 A', 1),
('CM2 B', 1),
('CP A', 1),
('CI A', 1),
('CE1 A', 1);

CREATE TABLE roles(
    id SERIAL PRIMARY KEY,
    nomRole VARCHAR (50) NOT NULL
);
INSERT INTO roles (nomRole) VALUES
('Administrateur'),
('Secrétaire'),
('Enseignant'),
('Directeur'),
('Surveillant');

CREATE TABLE utilisateurs(
    id SERIAL PRIMARY KEY,
    nomComplet VARCHAR (50) NOT NULL,
    telephone VARCHAR (30) UNIQUE NOT NULL,
    email VARCHAR (30) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role_id INT REFERENCES roles(id),
    etablissement_id INT REFERENCES etablissements(id) ON DELETE CASCADE
);
INSERT INTO utilisateurs 
(nomComplet, telephone, email, password, role_id, etablissement_id) VALUES
('Mariama Faye', '+221770000001', 'mariama@gmail.com', 'password123', 1, 1),
('Fatou Diop', '+221770000002', 'fatou@gmail.com', 'password123', 2, 1),
('Ibrahima Fall', '+221770000003', 'ibrahima@gmail.com', 'password123', 3, 1),
('Aminata Ndiaye', '+221770000004', 'aminata@gmail.com', 'password123', 4, 1),
('Moussa Ba', '+221770000005', 'moussa@gmail.com', 'password123', 5, 1);



 CREATE TABLE inscriptions(
    id SERIAL PRIMARY KEY,
    annee_id INT REFERENCES anneeScolaires(id) ON DELETE CASCADE,
    eleve_id INT REFERENCES eleves(id) ON DELETE CASCADE,
    classe_id INT REFERENCES classes(id) ON DELETE CASCADE,
    statut VARCHAR(50) check(statut IN('Inscrit','En_attente','Non_affecte')) DEFAULT 'En_attente',
    utilisateur_id INT REFERENCES utilisateurs(id) ON DELETE CASCADE
);
INSERT INTO inscriptions 
(annee_id, eleve_id, classe_id, statut, utilisateur_id) VALUES
(1, 1, 1, 'Inscrit', 1),
(1, 2, 1, 'Inscrit', 1),
(1, 3, 3, 'Inscrit', 1),
(1, 4, 4, 'Non_affecte', 1),
(1, 5, 4, 'En_attente', 1);

CREATE TABLE typeTransferts(
    id SERIAL PRIMARY KEY,
    nom VARCHAR (50) NOT NULL
);
INSERT INTO typeTransferts (nom) VALUES
('Transfert entrant'),
('Transfert sortant');

CREATE TABLE transferts(
    id SERIAL PRIMARY KEY,
    type_id INT REFERENCES typeTransferts(id) ON DELETE CASCADE,
    id_etablissement_sortant int REFERENCES etablissements(id),
    id_etablissement_entrant int REFERENCES etablissements(id),
    inscription_id INT REFERENCES inscriptions(id) ON DELETE CASCADE
);
INSERT INTO transferts 
(type_id, id_etablissement_sortant, id_etablissement_entrant, inscription_id) VALUES
(1, 2, 1, 1),
(1, 3, 1, 2),
(2, 1, 4, 3),
(1, 5, 1, 4),
(2, 1, 2, 5);

SELECT * FROM etablissements;
SELECT * FROM anneeScolaires;
SELECT * FROM tuteurs;
SELECT * FROM eleves;
SELECT * FROM classes;
SELECT * FROM roles;
SELECT * FROM utilisateurs;
SELECT * FROM inscriptions;
SELECT * FROM typeTransferts;
SELECT * FROM transferts;
 

SELECT i.id, 
        e.prenom,e.nom, e.dateNaissance AS date_naissance,
        e.matricule, c.nomClasse as nom_classe,t.prenom ,t.nom , 
        t.telephone ,et.nom as nom_etablissement, e.id as eleve_id, 
        c.id as classe_id, t.id as tuteur_id, 
        et.id as etablissement_id, t.telephone, 
        an.nom AS annee_scolaire, i.statut,
        u.nomComplet as nomComplet,
        u.email, u.password, t.email ,
        ro.nomRole as nom_role

FROM inscriptions i
INNER JOIN eleves e ON e.id = i.eleve_id
INNER JOIN tuteurs t ON t.id = e.tuteur_id
INNER JOIN classes c ON c.id = i.classe_id
INNER JOIN etablissements et ON et.id = c.etablissement_id
INNER JOIN anneeScolaires an ON an.id = i.annee_id
INNER JOIN utilisateurs u ON u.id = i.id
INNER JOIN roles ro ON ro.id = u.role_id
WHERE i.annee_id = 1;







TRUNCATE TABLE statuts
 RESTART IDENTITY CASCADE;
DROP TABLE statuts
;