<?php
require_once (__DIR__)."/Tuteur.php";

    // id SERIAL PRIMARY KEY,
    // nom VARCHAR (50) NOT NULL,
    // prenom VARCHAR (50) NOT NULL,
    // matricule VARCHAR (30) UNIQUE NOT NULL,
    // dateNaissance DATE ,
    // etablissement_id INT REFERENCES etablissements(id) ON DELETE CASCADE

    class Eleve{
    private int $id;
    private string $nom;
    private string $prenom;
    private string $matricule;
    private DateTime $dateNaissance;
    private ?Tuteur $tuteur;

    public function __construct(string $nom,string $prenom,string $matricule,DateTime $dateNaissance,?Tuteur $tuteur)
    {
        
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->matricule = $matricule;
        $this->dateNaissance = $dateNaissance;
        $this->tuteur = $tuteur;

    }
    //getters
      public  function getId(): int
    {
        return $this->id;
    }
      public  function getNom(): string
    {
        return $this->nom;
    }
      public  function getPrenom(): string
    {
        return $this->prenom;
    }
      public  function getMatricule(): string
    {
        return $this->matricule;
    }
      public  function getDate(): DateTime
    {
        return $this->dateNaissance;
    }
    public function getNomComplet(): string
    {
        return trim($this->prenom . ' ' . $this->nom);
    }

    public function getInitiales(): string
    {
        $p = mb_substr($this->prenom, 0, 1) ?: '';
        $n = mb_substr($this->nom, 0, 1) ?: '';
        return strtoupper($p . $n);
    }

    public function getDateNaissanceFormattee(string $format = 'Y-m-d'): string
    {
        return $this->dateNaissance->format($format);
    }

    public function getTuteur(): ?Tuteur
    {
        return $this->tuteur;
    }
    //setters
    public  function setId(int $id): void
    {
        $this->id = $id;
    }
    public  function setNom(string $nom): void
    {
        $this->nom = $nom;
    }
    public  function setPrenom(string $prenom): void
    {
        $this->prenom = $prenom;
    }
     public  function setMatricule(string $matricule): void
    {
        $this->matricule = $matricule;
    }
    public  function setDate(DateTime $dateNaissance): void
    {
        $this->dateNaissance = $dateNaissance;
    } 

    public  function setTuteur(?Tuteur $tuteur): void
    {
        $this->tuteur = $tuteur;
    }

    public static function toEntity(stdClass $obj): self
    {
        $dateStr = $obj->date_naissance ?? $obj->datenaissance ?? null;
        try {
            $dateNaissance = !empty($dateStr) ? new DateTime((string)$dateStr) : new DateTime();
        } catch (Exception) {
            $dateNaissance = new DateTime();
        }

        $eleve = new self(
            nom: $obj->eleve_nom ?? $obj->nom ?? '',
            prenom: $obj->eleve_prenom ?? $obj->prenom ?? '',
            matricule: $obj->matricule ?? '',
            dateNaissance: $dateNaissance,
            tuteur: Tuteur::toEntity($obj)
        );
        if (isset($obj->eleve_id)) {
            $eleve->setId((int)$obj->eleve_id);
        } elseif (isset($obj->id)) {
            $eleve->setId((int)$obj->id);
        }
        return $eleve;
    }
}