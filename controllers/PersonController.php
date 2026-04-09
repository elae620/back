<?php
require_once __DIR__ . '/../models/person.php';

class PersonController {

    public function getByUser($userId) {
        $person = Person::getByUserId($userId);
        echo json_encode($person);
    }

    public function search($userId) {
        $searchTerm = $_GET['searchTerm'] ?? '';
        $persons = Person::searchByUserAndName($userId, $searchTerm);
        echo json_encode($persons);
    }

    public function index() {
        $person = Person::getAll();
        echo json_encode($person);
    }

    public function show($id) {
        $person = Person::getById($id);
        if ($person) {
            echo json_encode($person);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Person not found']);
        }
    }

    public function create() {
        $data = json_decode(file_get_contents("php://input"), true);

        if (!isset($data['email']) || !isset($data['id_user']) || !isset($data['nom'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Email, id_user, and nom are required']);
            return;
        }

        $person = new Person(
            $data['email'],
            $data['phone'] ?? "",
            $data['adresse'] ?? "",
            "person",
            (int)$data['id_user'],
            $data['nom'],
            $data['responsability'] ?? "",
            $data['date_naissance'] ?? ""
        );

        if ($person->create()) {
            http_response_code(201);
            echo json_encode($person);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to create person']);
        }
    }

    public function update($id) {

    $contactData = Contact::getById($id);
    $personData  = Person::getById($id);

    if (!$contactData || !$personData) {
        http_response_code(404);
        echo json_encode(['error' => 'Person not found']);
        return;
    }

    $data = json_decode(file_get_contents("php://input"), true);

    $person = new Person();
    $person->setIdContact((int)$id);
    
    $person->setEmail($data['email'] ?? $contactData['email']);
    $person->setPhone($data['phone'] ?? $contactData['phone']);
    $person->setAdresse($data['adresse'] ?? $contactData['adresse']);
    $person->setTypeContact($contactData['type_contact']);
    $person->setIdUser((int)($data['id_user'] ?? $contactData['id_user']));

    $person->setNom($data['nom'] ?? $personData['nom']);
    $person->setResponsability($data['responsability'] ?? $personData['responsability']);
    $person->setDateNaissance($data['date_naissance'] ?? $personData['date_naissance']);

    if ($person->update()) {
        echo json_encode(['success' => true]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to update person']);
    }
}

    public function delete($id) {
        $personData = Person::getById($id);
        if (!$personData) {
            http_response_code(404);
            echo json_encode(['error' => 'Person not found']);
            return;
        }

        $person = new Person();
        $person->setIdContact((int)$id);

        if ($person->delete()) {
            echo json_encode(['message' => 'Person deleted successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to delete person']);
        }
    }
}
