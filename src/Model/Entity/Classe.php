<?php

require_once (__DIR__)."/Etablissement.php";
class Classe{
    private int $id;
    private string $nomClasse;
    private ?Etablissement $etablissement;

    public function __construct(string $nomClasse = "", ?Etablissement $etablissement = null)
    {
        $this->nomClasse = $nomClasse;
        $this->etablissement = $etablissement;
    }
    //getters
    public function getId(): int
    {
        return $this->id;
    }
    public function getNomClasse(): string
    {
        return $this->nomClasse;
    }
    public function getNiveau(): string
    {
        return explode(' ', trim($this->nomClasse))[0] ?? $this->nomClasse;
    }
    public function getEtablissement(): ?Etablissement
    {
        return $this->etablissement;
    }
    //setters

    public function setId(int $id): void
    {
        $this->id = $id;
    }
    public function setNomClasse(string $nomClasse): void
    {
        $this->nomClasse = $nomClasse;
    }
    public function setEtablissement(?Etablissement $etablissement): void
    {
        $this->etablissement = $etablissement;
    }
    public static function toEntity(stdClass $obj): self
    {
        $etablissement = (isset($obj->nom_etablissement) || isset($obj->etablissement_adresse) || isset($obj->adresse) || isset($obj->etablissement_id))
            ? Etablissement::toEntity($obj)
            : null;

        $classe = new self(
            nomClasse: $obj->nom_classe ?? $obj->nomclasse ?? '',
            etablissement: $etablissement
        );
        if (isset($obj->classe_id)) {
            $classe->setId((int)$obj->classe_id);
        } elseif (isset($obj->id)) {
            $classe->setId((int)$obj->id);
        }
        return $classe;
    }
}