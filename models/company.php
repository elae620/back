<?php
require_once __DIR__ . '/contact.php';

class Company extends Contact {

    private string $company_name;
    private string $web_site;
    private string $matricule_fiscal;
    private string $activity_field;
    private int $nb_employees;

    public function __construct(
        string $email = "",
        string $phone = "",
        string $adresse = "",
        string $type_contact = "company",
        int $id_user = 0,
        string $company_name = "",
        string $web_site = "",
        string $matricule_fiscal = "",
        string $activity_field = "",
        int $nb_employees = 0
    ) {
        parent::__construct($email, $phone, $adresse, $type_contact, $id_user);
        $this->company_name = $company_name;
        $this->web_site = $web_site;
        $this->matricule_fiscal = $matricule_fiscal;
        $this->activity_field = $activity_field;
        $this->nb_employees = $nb_employees;
    }

    // ================= CRUD OPERATIONS =================

    public function create(): bool {
        try {
            $this->pdo->beginTransaction();

            if (!parent::create()) {
                $this->pdo->rollBack();
                return false;
            }

            $id_contact = $this->getIdContact();
            $sql = "INSERT INTO company (id_contact, company_name, web_site, matricule_fiscal, activity_field, nb_employees) VALUES (:id_contact, :company_name, :web_site, :matricule_fiscal, :activity_field, :nb_employees)";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':id_contact', $id_contact, PDO::PARAM_INT);
            $stmt->bindParam(':company_name', $this->company_name);
            $stmt->bindParam(':web_site', $this->web_site);
            $stmt->bindParam(':matricule_fiscal', $this->matricule_fiscal);
            $stmt->bindParam(':activity_field', $this->activity_field);
            $stmt->bindParam(':nb_employees', $this->nb_employees, PDO::PARAM_INT);

            if ($stmt->execute()) {
                $this->pdo->commit();
                return true;
            }

            $this->pdo->rollBack();
            return false;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            return false;
        }
    }

    public static function getByUserId(int $userId): array {
        $instance = new self();
        $sql = "SELECT c.*, co.company_name, co.web_site, co.matricule_fiscal, co.activity_field, co.nb_employees 
                FROM contact c 
                JOIN company co ON c.id_contact = co.id_contact 
                WHERE c.id_user = :userId";
        $stmt = $instance->pdo->prepare($sql);
        $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function searchByUserAndName(int $userId, string $searchTerm): array {
        $instance = new self();
        $sql = "SELECT c.*, co.company_name, co.web_site, co.matricule_fiscal, co.activity_field, co.nb_employees 
                FROM contact c 
                JOIN company co ON c.id_contact = co.id_contact 
                WHERE c.id_user = :userId AND co.company_name LIKE :searchTerm";
        $stmt = $instance->pdo->prepare($sql);
        $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
        $searchPattern = "%{$searchTerm}%";
        $stmt->bindParam(':searchTerm', $searchPattern);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getAll(): array {
        $instance = new self();
        $sql = "SELECT c.*, co.company_name, co.web_site, co.matricule_fiscal, co.activity_field, co.nb_employees 
                FROM contact c 
                JOIN company co ON c.id_contact = co.id_contact";
        $stmt = $instance->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getById(int $id): ?array {
        $instance = new self();
        $sql = "SELECT c.*, co.company_name, co.web_site, co.matricule_fiscal, co.activity_field, co.nb_employees FROM contact c JOIN company co ON c.id_contact = co.id_contact WHERE c.id_contact = :id";
        $stmt = $instance->pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $company = $stmt->fetch(PDO::FETCH_ASSOC);
        return $company ?: null;
    }

    public function update(): bool {
        try {
            $this->pdo->beginTransaction();

            if (!parent::update()) {
                $this->pdo->rollBack();
                return false;
            }

            $sql = "UPDATE company SET company_name = :company_name, web_site = :web_site, matricule_fiscal = :matricule_fiscal, activity_field = :activity_field, nb_employees = :nb_employees WHERE id_contact = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':company_name', $this->company_name);
            $stmt->bindParam(':web_site', $this->web_site);
            $stmt->bindParam(':matricule_fiscal', $this->matricule_fiscal);
            $stmt->bindParam(':activity_field', $this->activity_field);
            $stmt->bindParam(':nb_employees', $this->nb_employees, PDO::PARAM_INT);
            
            $id = $this->getIdContact();
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);

            if ($stmt->execute()) {
                $this->pdo->commit();
                return true;
            }

            $this->pdo->rollBack();
            return false;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            return false;
        }
        if ($this->type_contact === null) {
          throw new Exception("type_contact cannot be null");
        }

    }

public function delete(): bool {
    try {
        $this->pdo->beginTransaction();

        $id = $this->getIdContact();

        $sqlCompany = "DELETE FROM company WHERE id_contact = :id";
        $stmtCompany = $this->pdo->prepare($sqlCompany);
        $stmtCompany->bindParam(':id', $id, PDO::PARAM_INT);
        $stmtCompany->execute();

        if (!parent::delete()) {
            $this->pdo->rollBack();
            return false;
        }

        $this->pdo->commit();
        return true;

    } catch (PDOException $e) {
        $this->pdo->rollBack();
        return false;
    }
}


    // ================= JSON SERIALIZATION =================

    public function jsonSerialize(): mixed {
        $data = parent::jsonSerialize();
        $data['company_name'] = $this->company_name;
        $data['web_site'] = $this->web_site;
        $data['matricule_fiscal'] = $this->matricule_fiscal;
        $data['activity_field'] = $this->activity_field;
        $data['nb_employees'] = $this->nb_employees;
        return $data;
    }

    // ================= GETTERS =================

    public function getCompanyName(): string {
        return $this->company_name;
    }

    public function getWebSite(): string {
        return $this->web_site;
    }

    public function getMatriculeFiscal(): string {
        return $this->matricule_fiscal;
    }

    public function getActivityField(): string {
        return $this->activity_field;
    }

    public function getNbEmployees(): int {
        return $this->nb_employees;
    }

    // ================= SETTERS =================

    public function setCompanyName(string $company_name): void {
        $this->company_name = $company_name;
    }

    public function setWebSite(string $web_site): void {
        $this->web_site = $web_site;
    }

    public function setMatriculeFiscal(string $matricule_fiscal): void {
        $this->matricule_fiscal = $matricule_fiscal;
    }

    public function setActivityField(string $activity_field): void {
        $this->activity_field = $activity_field;
    }

    public function setNbEmployees(int $nb_employees): void {
        $this->nb_employees = $nb_employees;
    }
}
