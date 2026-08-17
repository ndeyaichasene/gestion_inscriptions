<?php

class Eleve{
    private int $id;
    private string $nom;
    private string $prenom;
    private string $matricule;

    private function __construct()
    {
        throw new \Exception('Not implemented');
    }

}