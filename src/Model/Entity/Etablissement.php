<?php

    // id SERIAL PRIMARY KEY,
    // nom VARCHAR (50) NOT NULL,
    // adresse VARCHAR (50) 

class Etablissement{
     private int $id;
    private string $nom;
    private string $adresse;

    public function __construct(string $nom="",string $adresse="")
    {
        
        $this->nom = $nom;
        $this->adresse = $adresse;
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
      public  function getAdresse(): string
    {
        return $this->adresse;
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
    public  function setAdresse(string $adresse): void
    {
        $this->adresse = $adresse;
    }
    public static function toEntity(stdClass $obj): self
    {
        $etab = new self(
            nom: $obj->nom_etablissement ?? $obj->nom ?? '',
            adresse: $obj->etablissement_adresse ?? $obj->adresse ?? ''
        );
        if (isset($obj->etablissement_id)) {
            $etab->setId((int)$obj->etablissement_id);
        } elseif (isset($obj->id)) {
            $etab->setId((int)$obj->id);
        }
        return $etab;
    }
}