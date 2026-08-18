<?php

    // id SERIAL PRIMARY KEY,
    // nom VARCHAR (50) NOT NULL
class TypeTransfert{
          private int $id;
    private string $nom;

    public function __construct(int $id=0,string $nom="")
    {
        $this->id = $id;
        $this->nom = $nom;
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
    //setters

    public  function setId(int $id): void
    {
        $this->id = $id;
    }
    public  function setNom(string $nom): void
    {
        $this->nom = $nom;
    }
}