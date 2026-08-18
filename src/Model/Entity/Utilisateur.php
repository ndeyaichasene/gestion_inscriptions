<?php
    // id SERIAL PRIMARY KEY,
    // nomComplet VARCHAR (50) NOT NULL,
    // password VARCHAR (50) NOT NULL,
    // telephone VARCHAR (30) UNIQUE NOT NULL,
    // email VARCHAR (30) UNIQUE NOT NULL,
    // role_id INT REFERENCES roles(id),
    // etablissement_id INT REFERENCES etablissements(id) ON DELETE CASCADE

require_once (__DIR__)."/Role.php";
require_once (__DIR__)."/Etablissement.php";
class Utilisateur{
        private int $id;
        private string $nomComplet;
        private string $password;
        private string $telephone;
        private string $email;
        private ?Role $role;
        private ?Etablissement $etablissement;

    public function __construct(string $nomComplet="",string $password ="",string $telephone ="",string $email="",?Role $role=null,?Etablissement $etablissement=null)
    {
        
        $this->nomComplet = $nomComplet;
        $this->password = $password;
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
      public  function getNomComplet(): string
    {
        return $this->nomComplet;
    }
      public  function getpassword(): string
    {
        return $this->password;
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
    public  function setNomComplet(string $nomComplet): void
    {
        $this->nomComplet = $nomComplet;
    }
    public  function setpassword(string $password): void
    {
        $this->password = $password;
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