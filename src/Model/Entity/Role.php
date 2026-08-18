<?php
// id SERIAL PRIMARY KEY,
// nomRole VARCHAR (50) NOT NULL
class Role{
    private int $id;
    private string $nomRole;

    public function __construct(int $id=0,string $nomRole="")
    {
        $this->id = $id;
        $this->nomRole = $nomRole;
    }
    //getters
       public  function getId(): int
    {
        return $this->id;
    }
      public  function getNomRole(): string
    {
        return $this->nomRole;
    }
    //setters

    public  function setId(int $id): void
    {
        $this->id = $id;
    }
    public  function setNomRole(string $nomRole): void
    {
        $this->nomRole = $nomRole;
    }
    
}