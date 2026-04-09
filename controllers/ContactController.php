<?php
require_once __DIR__ . '/../models/contact.php';

class ContactController {

    public function index() {
        $contact = Contact::getAll();
        echo json_encode($contact);
    }

    public function show($id) {
        $contact = Contact::getById($id);
        if ($contact) {
            echo json_encode($contact);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Contact not found']);
        }
    }

    public function create() {
        $data = json_decode(file_get_contents("php://input"), true);

        if (!isset($data['email']) || !isset($data['id_user'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Email and id_user are required']);
            return;
        }

        $contact = new Contact(
            $data['email'],
            $data['phone'] ?? "",
            $data['adresse'] ?? "",
            $data['type_contact'] ?? "",
            (int)$data['id_user']
        );

        if ($contact->create()) {
            http_response_code(201);
            echo json_encode($contact);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to create contact']);
        }
    }

    public function update($id) {
        $contactData = Contact::getById($id);
        if (!$contactData) {
            http_response_code(404);
            echo json_encode(['error' => 'Contact not found']);
            return;
        }

        $data = json_decode(file_get_contents("php://input"), true);

        $contact = new Contact();
        $contact->setIdContact((int)$id);
        $contact->setEmail($data['email'] ?? $contactData['email']);
        $contact->setPhone($data['phone'] ?? $contactData['phone']);
        $contact->setAdresse($data['adresse'] ?? $contactData['adresse']);
        $contact->setTypeContact($data['type_contact'] ?? $contactData['type_contact']);
        $contact->setIdUser((int)($data['id_user'] ?? $contactData['id_user']));

        if ($contact->update()) {
            echo json_encode($contact);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to update contact']);
        }
    }

    public function delete($id) {
        $contact = Contact::getById($id);
        if (!$contact) {
            http_response_code(404);
            echo json_encode(['error' => 'Contact not found']);
            return;
        }

        if ($contact->delete()) {
            echo json_encode(['message' => 'Contact deleted successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to delete contact']);
        }
    }
}