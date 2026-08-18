<?php
require_once (__DIR__)."/AnneScolaire.php";
require_once (__DIR__)."/Classe.php";
require_once (__DIR__)."/Utilisateur.php";
require_once (__DIR__)."/Statut.php";
require_once (__DIR__)."/Eleve.php";


    // id SERIAL PRIMARY KEY,
    // annee_id INT REFERENCES anneeScolaires(id) ON DELETE CASCADE,
    // eleve_id INT REFERENCES eleves(id) ON DELETE CASCADE,
    // classe_id INT REFERENCES classes(id) ON DELETE CASCADE,
    // statut_id INT REFERENCES statuts(id) ON DELETE CASCADE,
    // utilisateur_id INT REFERENCES utilisateurs(id) ON DELETE CASCADE


    class Inscription{

        private int $id;
        private ?Eleve $eleve;
        private ?AnneScolaire $anne_scolaire;
        private ?Classe $classe;
        private ?Statut $tatut;
        private ?Utilisateur $utilisateur;

        public function __construct(int $id,?Eleve $eleve=null,?AnneScolaire $anne_scolaire=null,?Classe $classe=null,  ?Statut $tatut=null,?Utilisateur $utilisateur=null)
        {
            throw new \Exception('Not implemented');
        }
    }