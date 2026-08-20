<?php
// id SERIAL PRIMARY KEY,
// nomRole VARCHAR (50) NOT NULL
class Role{
    private int $id;
    private string $nomRole;

    public function __construct(string $nomRole="")
    {
        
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
    public static function toEntity(stdClass $obj): self
    {
        $role = new self(nomRole: $obj->nom_role ?? $obj->nomrole ?? $obj->nomRole ?? '');
        if (isset($obj->role_id)) {
            $role->setId((int)$obj->role_id);
        } elseif (isset($obj->id)) {
            $role->setId((int)$obj->id);
        }
        return $role;
    }
    
}