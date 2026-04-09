<?php
require_once __DIR__ . '/contact.php';

class Person extends Contact {

    private string $nom;
    private string $responsability;
    private string $date_naissance; 

    public function __construct(
        string $email = "",
        string $phone = "",
        string $adresse = "",
        string $type_contact = "person",
        int $id_user = 0,
        string $nom = "",
        string $responsability = "",
        string $date_naissance = ""
    ) {
        parent::__construct($email, $phone, $adresse, $type_contact, $id_user);
        $this->nom = $nom;
        $this->responsability = $responsability;
        $this->date_naissance = $date_naissance;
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
            $sql = "INSERT INTO person (id_contact, nom, responsability, date_naissance) VALUES (:id_contact, :nom, :responsability, :date_naissance)";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':id_contact', $id_contact, PDO::PARAM_INT);
            $stmt->bindParam(':nom', $this->nom);
            $stmt->bindParam(':responsability', $this->responsability);
            $stmt->bindParam(':date_naissance', $this->date_naissance);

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
        $sql = "SELECT c.*, p.nom, p.responsability, p.date_naissance 
                FROM contact c 
                JOIN person p ON c.id_contact = p.id_contact 
                WHERE c.id_user = :userId";
        $stmt = $instance->pdo->prepare($sql);
        $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function searchByUserAndName(int $userId, string $searchTerm): array {
        $instance = new self();
        $sql = "SELECT c.*, p.nom, p.responsability, p.date_naissance 
                FROM contact c 
                JOIN person p ON c.id_contact = p.id_contact 
                WHERE c.id_user = :userId AND p.nom LIKE :searchTerm";
        $stmt = $instance->pdo->prepare($sql);
        $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
        $searchPattern = "%{$searchTerm}%";
        $stmt->bindParam(':searchTerm', $searchPattern);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getAll(): array {
        $instance = new self();
        $sql = "SELECT c.*, p.nom, p.responsability, p.date_naissance 
                FROM contact c 
                JOIN person p ON c.id_contact = p.id_contact";
        $stmt = $instance->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getById(int $id): ?array {
        $instance = new self();
        $sql = "SELECT c.*, p.nom, p.responsability, p.date_naissance FROM contact c JOIN person p ON c.id_contact = p.id_contact WHERE c.id_contact = :id";
        $stmt = $instance->pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $person = $stmt->fetch(PDO::FETCH_ASSOC);
        return $person ?: null;
    }

    public function update(): bool {
        try {
            $this->pdo->beginTransaction();

            if (!parent::update()) {
                $this->pdo->rollBack();
                return false;
            }

            $sql = "UPDATE person SET nom = :nom, responsability = :responsability, date_naissance = :date_naissance WHERE id_contact = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':nom', $this->nom);
            $stmt->bindParam(':responsability', $this->responsability);
            $stmt->bindParam(':date_naissance', $this->date_naissance);
         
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
    }

public function delete(): bool {
    try {
        $this->pdo->beginTransaction();

        $id = $this->getIdContact();

        $sqlPerson = "DELETE FROM person WHERE id_contact = :id";
        $stmtPerson = $this->pdo->prepare($sqlPerson);
        $stmtPerson->bindParam(':id', $id, PDO::PARAM_INT);
        $stmtPerson->execute();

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
        $data['nom'] = $this->nom;
        $data['responsability'] = $this->responsability;
        $data['date_naissance'] = $this->date_naissance;
        return $data;
    }

    // ================= GETTERS =================

    public function getNom(): string {
        return $this->nom;
    }

    public function getResponsability(): string {
        return $this->responsability;
    }

    public function getDateNaissance(): string {
        return $this->date_naissance;
    }

    // ================= SETTERS =================

    public function setNom(string $nom): void {
        $this->nom = $nom;
    }

    public function setResponsability(string $responsability): void {
        $this->responsability = $responsability;
    }

    public function setDateNaissance(string $date_naissance): void {
        $this->date_naissance = $date_naissance;
    }
}
