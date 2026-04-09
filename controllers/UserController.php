<?php
require_once __DIR__ . '/../models/user.php';

class UserController {

    public function index() {
        $user = User::getAll();
        echo json_encode($user);
    }

    public function show($id) {
        $user = User::getById($id);
        if ($user) {
            echo json_encode($user);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'User not found']);
        }
    }

    public function create() {
        $data = json_decode(file_get_contents("php://input"), true);

        if (!isset($data['username']) || !isset($data['email']) || !isset($data['password'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required fields']);
            return;
        }

        if (User::getByEmail($data['email'])) {
            http_response_code(409);
            echo json_encode(['error' => 'Email already exists']);
            return;
        }

        $responsability = $data['responsability'] ?? 'commercial';
        $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
        $user = new User($data['username'], $data['email'], $hashedPassword, $responsability);
        if ($user->create()) {
            http_response_code(201);
            echo json_encode($user);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to create user']);
        }
    }

    public function update($id) {
        $userData = User::getById($id);
        if (!$userData) {
            http_response_code(404);
            echo json_encode(['error' => 'User not found']);
            return;
        }

        $data = json_decode(file_get_contents("php://input"), true);

        $fullUser = (new User())->getByEmail($userData['email']);

        $user = new User();
        $user->id_user = (int)$id;
        $user->username = $data['username'] ?? $userData['username'];
        $user->email = $data['email'] ?? $userData['email'];
        $user->is_active = isset($data['is_active']) ? (bool)$data['is_active'] : (bool)$userData['is_active'];
        
        if (isset($data['password']) && !empty($data['password'])) {
            $user->password = password_hash($data['password'], PASSWORD_DEFAULT);
        } else {
            $user->password = $fullUser['password'];
        }

        if ($user->update()) {
            echo json_encode($user);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to update user']);
        }
    }

    public function delete($id) {
        $userData = User::getById($id);
        if (!$userData) {
            http_response_code(404);
            echo json_encode(['error' => 'User not found']);
            return;
        }

        $user = new User();
        $user->id_user = (int)$id;

        if ($user->delete()) {
            echo json_encode(['message' => 'User deleted successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to delete user']);
        }
    }
}
