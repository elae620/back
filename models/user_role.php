<?php

class User_role {

    private int $id_user;
    private int $id_role;


    public function __construct(
        int $id_user,
        int $id_role,
    ) {
        $this->id_user = $id_user;
        $this->id_role = $id_role;
    }

    // ================= GETTERS =================

    public function getIdUser(): int {
        return $this->id_user;
    }

    public function getIdRole(): int {
        return $this->id_role;
    }

    // ================= SETTERS =================

    public function setIdUser(int $id_user): void {
        $this->id_user = $id_user;
    }

    public function setIdRole(int $id_role): void {
        $this->id_role = $id_role;
    }

}