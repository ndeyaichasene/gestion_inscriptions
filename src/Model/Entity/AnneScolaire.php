<?php

class Annescolaire
{
    private int $id;
    private string $nom;
    private int $estActif;

    public function __construct(string $nom="", int $estActif = 0)
    {
        $this->nom = $nom;
        $this->estActif = $estActif;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getEstActif(): int
    {
        return $this->estActif;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setNom(string $nom): void
    {
        $this->nom = $nom;
    }

    public function setEstActif(int $estActif): void
    {
        $this->estActif = $estActif;
    }

    
}
