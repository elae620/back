<?php
require_once 'database/config.php';

class DBCheck extends Connexion {
    public function getUsers() {
        $stmt = $this->pdo->query("SELECT id_user, email, username FROM user");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

$checker = new DBCheck();
echo "Users:\n";
print_r($checker->getUsers());
