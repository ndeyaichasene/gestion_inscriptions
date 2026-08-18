<?php
require_once (__DIR__)."/anneScolaire.php";
require_once (__DIR__)."/Classe.php";
require_once (__DIR__)."/Utilisateur.php";
require_once (__DIR__)."/StatutInscription.php";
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
        private ?anneScolaire $anne_scolaire;
        private ?Classe $classe;
        private  StatutInscription $statut;
        private ?Utilisateur $utilisateur;

        public function __construct(Eleve $eleve, Classe $classe, anneScolaire $anne_scolaire, Utilisateur $utilisateur, StatutInscription $statut = StatutInscription::En_attente)
    {
        $this->eleve = $eleve;
        $this->classe = $classe;
        $this->anne_scolaire = $anne_scolaire;
        $this->utilisateur = $utilisateur;
        $this->statut = $statut;
    }
    public function getId(): int
    {
        return $this->id;
    }

    public function getEleve(): Eleve
    {
        return $this->eleve;
    }

    public function getClasse(): Classe
    {
        return $this->classe;
    }

    public function getAnnescoalire(): anneScolaire
    {
        return $this->anne_scolaire;
    }

    public function getUtilisateur(): Utilisateur
    {
        return $this->utilisateur;
    }

    public function getStatut(): StatutInscription
    {
        return $this->statut;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setEleve(Eleve $eleve): void
    {
        $this->eleve = $eleve;
    }

    public function setClasse(Classe $classe): void
    {
        $this->classe = $classe;
    }

    public function setanne_scolaire(anneScolaire $anne_scolaire): void
    {
        $this->anne_scolaire = $anne_scolaire;
    }

    public function setUtilisateur(Utilisateur $utilisateur): void
    {
        $this->utilisateur = $utilisateur;
    }

    public function setStatut(StatutInscription $statut): void
    {
        $this->statut = $statut;
    }
    }