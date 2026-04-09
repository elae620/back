<?php

require_once __DIR__ . '/../database/config.php';
require_once __DIR__ . '/../models/user.php';

class AuthController {

    public function __construct() {
    }

    public function login() {

        $data = json_decode(file_get_contents("php://input"), true);

        if (empty($data['email']) || empty($data['password'])) {
            http_response_code(400);
            echo json_encode(['message' => 'Email et mot de passe requis']);
            return;
        }

        $userModel = new User();
        $user = $userModel->getByEmail($data['email']);

        if (!$user) {
            http_response_code(401);
            echo json_encode(['message' => 'Invalid Email']);
            return;
        }

        if (!$user['is_active']) {
            http_response_code(403);
            echo json_encode(['message' => 'Compte désactivé']);
            return;
        }

        if (!password_verify($data['password'], $user['password'])) {
            http_response_code(401);
            echo json_encode(['message' => 'Invalid password']);
            return;
        }

        unset($user['password']);

        echo json_encode([
            'message' => 'Connexion réussie',
            'user' => $user
        ]);
    }


    public function register() {

        $data = json_decode(file_get_contents("php://input"), true);

        if (
            empty($data['username']) ||
            empty($data['email']) ||
            empty($data['password'])
        ) {
            http_response_code(400);
            echo json_encode(['message' => 'Champs obligatoires manquants']);
            return;
        }

        $userModel = new User();

        if ($userModel->getByEmail($data['email'])) {
            http_response_code(409);
            echo json_encode(['message' => 'Email déjà utilisé']);
            return;
        }

        $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);

        $userModel->username = $data['username'];
        $userModel->email = $data['email'];
        $userModel->responsability = $data['responsability'];
        $userModel->password = $hashedPassword;
        $userModel->is_active = 1;

        if ($userModel->create()) {
            http_response_code(201);
            echo json_encode(['message' => 'Utilisateur créé avec succès']);
        } else {
            http_response_code(500);
            echo json_encode(['message' => 'Erreur lors de la création']);
        }
    }
}
