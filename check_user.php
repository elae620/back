<?php
require_once 'database/config.php';
$stmt = (new Connexion())->pdo->prepare("SELECT id_user, email, username FROM user WHERE id_user = 3");
$stmt->execute();
print_r($stmt->fetch(PDO::FETCH_ASSOC));
