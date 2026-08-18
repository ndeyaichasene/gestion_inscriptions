<?php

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

    public function __construct(int $id=0,string $nom="",string $prenom="",string $matricule="",DateTime $dateNaissance)
    {
        $this->id = $id;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->matricule = $matricule;
        $this->dateNaissance = $dateNaissance;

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

}