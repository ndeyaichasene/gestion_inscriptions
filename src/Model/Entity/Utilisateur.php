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
    public function getInitiales(): string
{
    $mots = explode(' ', trim($this->nomComplet));

    $initiales = '';

    foreach ($mots as $mot) {
        if ($mot !== '') {
            $initiales .= strtoupper($mot[0]);
        }
    }

    return substr($initiales, 0, 2);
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
    public static function toEntity(stdClass $obj): self
    {
        $role = (isset($obj->nom_role) || isset($obj->nomrole) || isset($obj->role_id)) ? Role::toEntity($obj) : null;
        $etablissement = (isset($obj->nom_etablissement) || isset($obj->etablissement_adresse) || isset($obj->adresse)) ? Etablissement::toEntity($obj) : null;

        $user = new self(
            nomComplet: $obj->nom_complet_utilisateur ?? $obj->nomcomplet ?? $obj->nomComplet ?? '',
            password: $obj->password ?? '',
            telephone: $obj->utilisateur_telephone ?? '',
            email: $obj->utilisateur_email ?? $obj->email ?? '',
            role: $role,
            etablissement: $etablissement
        );
      
        return $user;
    }
}