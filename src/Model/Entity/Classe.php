<?php

require_once (__DIR__)."/Etablissement.php";
class Classe{
    private int $id;
    private string $nomClasse;
    private ?Etablissement $etablissement;

    public function __construct(string $nomClasse="",?Etablissement $etablissement)
    {
        
        $this->nomClasse = $nomClasse;
        $this->etablissement = $etablissement;
    }
    //getters
       public  function getId(): int
    {
        return $this->id;
    }
      public  function getNomClasse(): string
    {
        return $this->nomClasse;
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
    public  function setNomClasse(string $nomClasse): void
    {
        $this->nomClasse = $nomClasse;
    }
     public  function setEtablissement(?Etablissement $etablissement): void
    {
        $this->etablissement = $etablissement;
    }
}