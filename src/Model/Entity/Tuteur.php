<?php

require_once (__DIR__)."/Eleve.php";

    // id SERIAL PRIMARY KEY,
    // nom VARCHAR (50) NOT NULL,
    // prenom VARCHAR (50) NOT NULL,
    // telephone VARCHAR (30) UNIQUE NOT NULL,
    // email VARCHAR (30) UNIQUE NOT NULL,
    // eleve_id INT REFERENCES eleves(id) ON DELETE CASCADE

    class Tuteur{
        private int $id;
        private string $nom;
        private string $prenom;
        private string $telephone;
        private string $email;

    public function __construct(string $nom="",string $prenom ="",string $telephone ="",string $email="")
    {
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->telephone = $telephone;
        $this->email = $email;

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
      public  function gettelephone(): string
    {
        return $this->telephone;
    }
    public function getNomComplet(): string
    {
        return trim($this->prenom . ' ' . $this->nom);
    }
    
    public function getEmail(): string
    {
        return $this->email;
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
     public  function settelephone(string $telephone): void
    {
        $this->telephone = $telephone;
    }
    public  function setEmail(string $email): void
    {
        $this->email = $email;
    } 
   
    public static function toEntity(stdClass $obj): self
    {
        $tuteur = new self(
            nom: $obj->tuteur_nom ?? $obj->nom_tuteur ?? $obj->nom ?? '',
            prenom: $obj->tuteur_prenom ?? $obj->prenom_tuteur ?? $obj->prenom ?? '',
            telephone: $obj->tuteur_telephone ?? $obj->telephone ?? '',
            email: $obj->tuteur_email ?? $obj->email ?? ''
        );
        if (isset($obj->tuteur_id)) {
            $tuteur->setId((int)$obj->tuteur_id);
        } elseif (isset($obj->id)) {
            $tuteur->setId((int)$obj->id);
        }
        return $tuteur;
    }
}