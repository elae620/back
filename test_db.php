<?php
require_once 'database/config.php';

try {
    // Create a concrete class to test the abstract Connexion class
    class TestConnexion extends Connexion {
        public function test() {
            if ($this->pdo) {
                echo "Database connection successful!\n";
                
                // Try a simple query
                $stmt = $this->pdo->query("SHOW TABLES");
                $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
                echo "Tables found: " . implode(", ", $tables) . "\n";
            } else {
                echo "Database connection failed (pdo is null).\n";
            }
        }
    }

    $test = new TestConnexion();
    $test->test();

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
