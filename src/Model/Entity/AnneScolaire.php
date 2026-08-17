<?php

class AnneScolaire{
    private int  $id ;
    private string  $nom ;
    private DateTime $date ;
    private int $actif ;

    private function __construct(int  $id ,string  $nom,DateTime $date,int $actif )
    {
$this->id=$id;
        $this->nom=$nom;
        $this->date=$date;
        $this->actif=$actif;
    } 
}