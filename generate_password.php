<?php
$passwords = [
    'ahmed.benali@crm.tn'    => 'Admin123',
    'sonia.trabelsi@crm.tn'  => 'Sonia123',
    'karim.mansour@crm.tn'   => 'Karim123',
    'lina.chahed@crm.tn'     => 'Lina123',
    'mohamed.jlassi@crm.tn'  => 'Mohamed123',
];

foreach ($passwords as $email => $password) {
    $hash = password_hash($password, PASSWORD_BCRYPT);
    echo "UPDATE user SET password = '$hash' WHERE email = '$email';<br>";
}
?>