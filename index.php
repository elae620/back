<?php
// Handle CORS
ini_set('display_errors', 0);
error_reporting(E_ALL);

set_error_handler(function($errno, $errstr, $errfile, $errline) {
    if (!(error_reporting() & $errno)) return;
    throw new ErrorException($errstr, 0, $errno, $errfile, $errline);
});

register_shutdown_function(function() {
    $error = error_get_last();
    if ($error !== NULL && ($error['type'] === E_ERROR || $error['type'] === E_PARSE || $error['type'] === E_CORE_ERROR || $error['type'] === E_COMPILE_ERROR)) {
        header("Content-Type: application/json; charset=UTF-8");
        http_response_code(500);
        echo json_encode([
            'error' => 'Fatal Error',
            'message' => $error['message'],
            'file' => $error['file'],
            'line' => $error['line']
        ]);
    }
});

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

// Handle Preflight
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

header("Content-Type: application/json; charset=UTF-8");

// Simple Router
$resource = $_GET['resource'] ?? null;
$action = $_GET['action'] ?? null;
$id = $_GET['id'] ?? null;

// Default action based on Request Method if not specified
if (empty($action)) {
    switch ($_SERVER['REQUEST_METHOD']) {
        case 'GET':
            $action = $id ? 'show' : 'index';
            break;
        case 'POST':
            $action = 'create';
            break;
        case 'PUT':
            $action = 'update';
            break;
        case 'DELETE':
            $action = 'delete';
            break;
    }
}

try {
    // Dispatcher
    switch ($resource) {
        case 'auth':
            require_once 'controllers/AuthController.php';
            $controller = new AuthController();
            if ($action == 'login') {
                $controller->login();
            } elseif ($action == 'register') {
                $controller->register();
            } else {
                http_response_code(400);
                echo json_encode(['error' => 'Invalid action for auth']);
            }
            break;

        case 'user':
            require_once 'controllers/UserController.php';
            $controller = new UserController();
            handleCrud($controller, $action, $id);
            break;

        case 'order-from-offer':
            require_once 'controllers/OrderController.php';
            (new OrderController())->createOrderFromOffer();
            break;

        case 'contact':
            require_once 'controllers/ContactController.php';
            $controller = new ContactController();
            handleCrud($controller, $action, $id);
            break;

        case 'person':
            require_once 'controllers/PersonController.php';
            $controller = new PersonController();
            handleCrud($controller, $action, $id);
            break;

        case 'company':
            require_once 'controllers/CompanyController.php';
            $controller = new CompanyController();
            handleCrud($controller, $action, $id);
            break;

        case 'order':
            require_once 'controllers/OrderController.php';
            $controller = new OrderController();
            handleCrud($controller, $action, $id);
            break;

        case 'offer':
            require_once 'controllers/OfferController.php';
            $controller = new OfferController();
            handleCrud($controller, $action, $id);
            break;
        
        case 'task':
            require_once 'controllers/TaskController.php';
            $controller = new TaskController();
            handleCrud($controller, $action, $id);
            break;

        case 'article':
            require_once 'controllers/ArticleController.php';
            $controller = new ArticleController();
            handleCrud($controller, $action, $id);
            break;

        case 'admin':
            require_once 'controllers/AdminController.php';
            $controller = new AdminController();
            if ($action == 'stats') {
                $controller->getDashboardStats();
            } else {
                http_response_code(400);
                echo json_encode(['error' => 'Invalid action for admin']);
            }
            break;

        default:
            http_response_code(404);
            echo json_encode(['error' => 'Resource not found', 'help' => 'Try ?resource=user or ?resource=auth&action=login']);
            break;
    }
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Internal Server Error',
        'message' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine()
    ]);
}

function handleCrud($controller, $action, $id) {
    if ($action == 'index') {
        $controller->index();
    } elseif ($action == 'show' && $id) {
        $controller->show($id);
    } elseif ($action == 'create') {
        $controller->create();
    } elseif ($action == 'update' && $id) {
        $controller->update($id);
    } elseif ($action == 'delete' && $id) {
        $controller->delete($id);
    } elseif ($action == 'getByUser' && $id) {
        $controller->getByUser($id);
    } elseif ($action == 'getByContact' && $id) {
        $controller->getByContact($id);
    } elseif ($action == 'search' && $id) {
        $controller->search($id);
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid action or missing ID']);
    }
}
