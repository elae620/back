<?php
require_once __DIR__ . '/../models/company.php';

class CompanyController {

    public function getByUser($userId) {
        $companies = Company::getByUserId($userId);
        echo json_encode($companies);
    }

    public function search($userId) {
        $searchTerm = $_GET['searchTerm'] ?? '';
        $companies = Company::searchByUserAndName($userId, $searchTerm);
        echo json_encode($companies);
    }

    public function index() {
        $companies = Company::getAll();
        echo json_encode($companies);
    }

    public function show($id) {
        $company = Company::getById($id);
        if ($company) {
            echo json_encode($company);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Company not found']);
        }
    }

    public function create() {
        $data = json_decode(file_get_contents("php://input"), true);

        if (!isset($data['email']) || !isset($data['id_user']) || !isset($data['company_name'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Email, id_user, and company_name are required']);
            return;
        }

        $company = new Company(
            $data['email'],
            $data['phone'] ?? "",
            $data['adresse'] ?? "",
            "company",
            (int)$data['id_user'],
            $data['company_name'],
            $data['web_site'] ?? "",
            $data['matricule_fiscal'] ?? "",
            $data['activity_field'] ?? "",
            (int)($data['nb_employees'] ?? 0)
        );

        if ($company->create()) {
            http_response_code(201);
            echo json_encode($company);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to create company']);
        }
    }

    public function update($id) {
        $companyData = Company::getById($id);
        if (!$companyData) {
            http_response_code(404);
            echo json_encode(['error' => 'Company not found']);
            return;
        }

        $data = json_decode(file_get_contents("php://input"), true);

        $company = new Company();
        $company->setIdContact((int)$id);
        $company->setEmail($data['email'] ?? $companyData['email']);
        $company->setPhone($data['phone'] ?? $companyData['phone']);
        $company->setAdresse($data['adresse'] ?? $companyData['adresse']);
        $company->setTypeContact($companyData['type_contact']);
        $company->setIdUser((int)($data['id_user'] ?? $companyData['id_user']));
        $company->setCompanyName($data['company_name'] ?? $companyData['company_name']);
        $company->setWebSite($data['web_site'] ?? $companyData['web_site']);
        $company->setMatriculeFiscal($data['matricule_fiscal'] ?? $companyData['matricule_fiscal']);
        $company->setActivityField($data['activity_field'] ?? $companyData['activity_field']);
        $company->setNbEmployees((int)($data['nb_employees'] ?? $companyData['nb_employees']));

        if ($company->update()) {
            echo json_encode($company);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to update company']);
        }
    }

    public function delete($id) {
        $companyData = Company::getById($id);
        if (!$companyData) {
            http_response_code(404);
            echo json_encode(['error' => 'Company not found']);
            return;
        }

        $company = new Company();
        $company->setIdContact((int)$id);

        if ($company->delete()) {
            echo json_encode(['message' => 'Company deleted successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to delete company']);
        }
    }
}
