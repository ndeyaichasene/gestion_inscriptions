<?php
require_once dirname(__DIR__)."/Entity/AnneScolaire.php";
require_once dirname(__DIR__)."/Entity/Classe.php";
require_once dirname(__DIR__)."/Entity/Utilisateur.php";
require_once dirname(__DIR__)."/Entity/StatutInscription.php";
require_once dirname(__DIR__)."/Entity/Eleve.php";


    // id SERIAL PRIMARY KEY,
    // annee_id INT REFERENCES anneeScolaires(id) ON DELETE CASCADE,
    // eleve_id INT REFERENCES eleves(id) ON DELETE CASCADE,
    // classe_id INT REFERENCES classes(id) ON DELETE CASCADE,
    // statut_id INT REFERENCES statuts(id) ON DELETE CASCADE,
    // utilisateur_id INT REFERENCES utilisateurs(id) ON DELETE CASCADE


    class Inscription{

        private int $id;
        private ?Eleve $eleve;
        private ?AnneScolaire $anneScolaire;
        private ?Classe $classe;
        private  StatutInscription $statut;
        private ?Utilisateur $utilisateur;

        public function __construct(?Eleve $eleve=null, ?Classe $classe=null, ?AnneScolaire $anneScolaire=null, ?Utilisateur $utilisateur=null, StatutInscription $statut = StatutInscription::En_attente)
    {
        $this->eleve = $eleve;
        $this->classe = $classe;
        $this->anneScolaire = $anneScolaire;
        $this->utilisateur = $utilisateur;
        $this->statut = $statut;
    }
    public function getId(): int
    {
        return $this->id;
    }

    public function getEleve(): ?Eleve
    {
        return $this->eleve;
    }

    public function getClasse(): ?Classe
    {
        return $this->classe;
    }

    public function getAnneScoalire(): ?AnneScolaire
    {
        return $this->anneScolaire;
    }

    public function getUtilisateur(): ?Utilisateur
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

    public function setEleve(?Eleve $eleve): void
    {
        $this->eleve = $eleve;
    }

    public function setClasse(?Classe $classe): void
    {
        $this->classe = $classe;
    }

    public function setAnneScolaire(?AnneScolaire $anneScolaire): void
    {
        $this->anneScolaire = $anneScolaire;
    }

    public function setUtilisateur(?Utilisateur $utilisateur): void
    {
        $this->utilisateur = $utilisateur;
    }

    public function setStatut(StatutInscription $statut): void
    {
        $this->statut = $statut;
    }
    public static function toEntity(stdClass $obj): self
    {
        $statut = isset($obj->statut)
            ? (StatutInscription::tryFrom($obj->statut) ?? StatutInscription::fromDatabase($obj->statut))
            : StatutInscription::En_attente;

        $inscription = new Inscription(
            Eleve::toEntity($obj),
            Classe::toEntity($obj),
            AnneScolaire::toEntity($obj),
            Utilisateur::toEntity($obj),
            $statut
        );
        if (isset($obj->id)) {
            $inscription->setId((int)$obj->id);
        }
        return $inscription;
    }
}