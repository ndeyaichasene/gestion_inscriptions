<?php

    // id SERIAL PRIMARY KEY,
    // nom VARCHAR (30) UNIQUE NOT NULL,
    // date VARCHAR(50),
    // actif INTEGER NOT NULL     
class AnneScolaire{
    private static int $id ;
    private static string  $nom ;
    private static DateTime $date ;
    private static int $actif ;

    public function __construct(int $id ,string  $nom,DateTime $date,int $actif )
    {
        self::$id=$id;
        self::$nom=$nom;
        self::$date=$date;
        self::$actif=$actif;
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
      public  function getDate(): DateTime
    {
        return $this->date;
    }
      public  function getActif(): int
    {
        return $this->actif;
    }

    //Setters
    public  function setId(int $id): void
    {
        $this->id = $id;
    }
    public  function setNom(string $nom): void
    {
        $this->nom = $nom;
    }
    public  function setDate(DateTime $date): void
    {
        $this->date = $date;
    } 
    public  function setActif(int $actif): void
    {
        $this->actif = $actif;
    }
}