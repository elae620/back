<?php
abstract class Connexion {
    protected $pdo;

    function __construct()
    {
        try {
            $this->pdo = new PDO('mysql:host=localhost;dbname=crm_bd', 'root', '');
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            throw $e;
        }
    }

    function __destruct()
    {
        $this->pdo = null;
    }

    // Helper to get the connection if needed outside
    public function getPdo() {
        return $this->pdo;
    }
}
?>