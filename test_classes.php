<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'controllers/personController.php';
require_once 'controllers/companyController.php';

try {
    echo "Testing PersonController::getByUser(3)...\n";
    $pc = new PersonController();
    $pc->getByUser(3);
    echo "\n\n";

    echo "Testing CompanyController::getByUser(3)...\n";
    $cc = new CompanyController();
    $cc->getByUser(3);
    echo "\n\n";

    echo "Success!\n";
} catch (Exception $e) {
    echo "Caught Exception: " . $e->getMessage() . "\n";
} catch (Error $e) {
    echo "Caught Error: " . $e->getMessage() . "\n";
}
