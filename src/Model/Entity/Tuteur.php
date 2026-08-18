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
        private ?Eleve $eleve;

    public function __construct(int $id=0,string $nom="",string $prenom ="",string $telephone ="",string $email="",?Eleve $eleve=null)
    {
        $this->id = $id;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->telephone = $telephone;
        $this->email = $email;
        $this->eleve = $eleve;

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
      public  function getEmail(): string
    {
        return $this->email;
    }
      public  function getEleve(): ?Eleve
    {
        return $this->eleve;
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
    public function setEleve(?Eleve $eleve):void{
         $this->eleve = $eleve;
    }
    }