<?php

class Role {

    private ?int $id_role = null;
    private string $nom_role;
    private string $description_role;
    private ?string $date_creationRole = null;
    private ?string $date_modificationRole = null;

    public function __construct(
        string $nom_role = "",
        string $description_role = ""
    ) {
        $this->nom_role = $nom_role;
        $this->description_role = $description_role;
    }

    // ================= GETTERS =================

    public function getIdRole(): ?int {
        return $this->id_role;
    }

    public function getNomRole(): string {
        return $this->nom_role;
    }

    public function getDescriptionRole(): string {
        return $this->description_role;
    }

    public function getDateCreationRole(): ?string {
        return $this->date_creationRole;
    }

    public function getDateModificationRole(): ?string {
        return $this->date_modificationRole;
    }

    // ================= SETTERS =================


    public function setNomRole(string $nom_role): void {
        $this->nom_role = $nom_role;
    }

    public function setDescriptionRole(string $description_role): void {
        $this->description_role = $description_role;
    }


}
