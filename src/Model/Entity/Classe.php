<?php

// id SERIAL PRIMARY KEY,
// nomClasse VARCHAR (30) UNIQUE NOT NULL
class Classe{
    private int $id;
    private string $nomClasse;

    public function __construct(int $id=0,string $nomClasse="")
    {
        $this->id = $id;
        $this->nomClasse = $nomClasse;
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
    //setters

    public  function setId(int $id): void
    {
        $this->id = $id;
    }
    public  function setNomClasse(string $nomClasse): void
    {
        $this->nomClasse = $nomClasse;
    }
}