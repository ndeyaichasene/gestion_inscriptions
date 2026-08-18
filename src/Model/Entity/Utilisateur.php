<?php
    // id SERIAL PRIMARY KEY,
    // nom VARCHAR (50) NOT NULL,
    // prenom VARCHAR (50) NOT NULL,
    // telephone VARCHAR (30) UNIQUE NOT NULL,
    // email VARCHAR (30) UNIQUE NOT NULL,
    // role_id INT REFERENCES roles(id),
    // etablissement_id INT REFERENCES etablissements(id) ON DELETE CASCADE

require_once (__DIR__)."/Role.php";
require_once (__DIR__)."/Etablissement.php";
class Utilisateur{
        private int $id;
        private string $nom;
        private string $prenom;
        private string $telephone;
        private string $email;
        private ?Role $role;
        private ?Etablissement $etablissement;

    public function __construct(int $id=0,string $nom="",string $prenom ="",string $telephone ="",string $email="",?Role $role=null,?Etablissement $etablissement=null)
    {
        $this->id = $id;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->telephone = $telephone;
        $this->email = $email;
        $this->role = $role;
        $this->etablissement = $etablissement;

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
      public  function getRole(): ?Role
    {
        return $this->role;
    }
      public  function getEtablissement(): ?Etablissement
    {
        return $this->etablissement;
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
    public function setRole(?Role $role):void{
         $this->role = $role;
    }
    public function setEtablissement(?Etablissement $etablissement):void{
         $this->etablissement = $etablissement;
    }

}