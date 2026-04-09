<?php
require_once __DIR__ . '/../database/config.php';

class Contact extends Connexion implements JsonSerializable {

    protected ?int $id_contact = null;
    protected string $email;
    protected string $phone;
    protected string $adresse;
    protected string $type_contact;
    protected int $id_user;
    protected ?string $date_creationCon = null;
    protected ?string $date_modificationCon = null;


    public function __construct(
        string $email = "",
        string $phone = "",
        string $adresse = "",
        string $type_contact = "",
        int $id_user = 0
    ) {
        parent::__construct();
        $this->email = $email;
        $this->phone = $phone;
        $this->adresse = $adresse;
        $this->type_contact = $type_contact;
        $this->id_user = $id_user;
    }

    // ================= CRUD OPERATIONS =================

    public function create(): bool {
        $sql = "INSERT INTO contact (email, phone, adresse, type_contact, id_user, date_creationCon) VALUES (:email, :phone, :adresse, :type_contact, :id_user, NOW())";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':phone', $this->phone);
        $stmt->bindParam(':adresse', $this->adresse);
        $stmt->bindParam(':type_contact', $this->type_contact);
        $stmt->bindParam(':id_user', $this->id_user, PDO::PARAM_INT);

        if ($stmt->execute()) {
            $this->id_contact = (int)$this->pdo->lastInsertId();
            return true;
        }
        return false;
    }

    public static function getAll(): array {
        $instance = new self();
        $sql = "SELECT * FROM contact";
        $stmt = $instance->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getById(int $id): ?array {
        $instance = new self();
        $sql = "SELECT * FROM contact WHERE id_contact = :id";
        $stmt = $instance->pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $contact = $stmt->fetch(PDO::FETCH_ASSOC);
        return $contact ?: null;
    }

    public static function getByUserId(int $userId): array {
        $instance = new self();
        $sql = "SELECT * FROM contact WHERE id_user = :userId";
        $stmt = $instance->pdo->prepare($sql);
        $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function update(): bool {
        $sql = "UPDATE contact SET email = :email, phone = :phone, adresse = :adresse, type_contact = :type_contact, id_user = :id_user, date_modificationCon = NOW() WHERE id_contact = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':phone', $this->phone);
        $stmt->bindParam(':adresse', $this->adresse);
        $stmt->bindParam(':type_contact', $this->type_contact);
        $stmt->bindParam(':id_user', $this->id_user, PDO::PARAM_INT);
        $stmt->bindParam(':id', $this->id_contact, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function delete(): bool {
        $sql = "DELETE FROM contact WHERE id_contact = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id', $this->id_contact, PDO::PARAM_INT);
        return $stmt->execute();
    }

    // ================= JSON SERIALIZATION =================

    public function jsonSerialize(): mixed {
        return [
            'id_contact' => $this->id_contact,
            'email' => $this->email,
            'phone' => $this->phone,
            'adresse' => $this->adresse,
            'type_contact' => $this->type_contact,
            'id_user' => $this->id_user,
            'date_creationCon' => $this->date_creationCon,
            'date_modificationCon' => $this->date_modificationCon
        ];
    }

    // ================= GETTERS =================

    public function getIdContact(): ?int {
        return $this->id_contact;
    }

    public function getEmail(): string {
        return $this->email;
    }

    public function getPhone(): string {
        return $this->phone;
    }

    public function getAdresse(): string {
        return $this->adresse;
    }

    public function getTypeContact(): string {
        return $this->type_contact;
    }

    public function getIdUser(): int {
        return $this->id_user;
    }

    public function getDateCreationCon(): ?string {
        return $this->date_creationCon;
    }

    public function getDateModificationCon(): ?string {
        return $this->date_modificationCon;
    }

    // ================= SETTERS =================
    
    public function setIdContact(int $id_contact): void {
        $this->id_contact = $id_contact;
    }

    public function setEmail(string $email): void {
        $this->email = $email;
    }

    public function setPhone(string $phone): void {
        $this->phone = $phone;
    }

    public function setAdresse(string $adresse): void {
        $this->adresse = $adresse;
    }

    public function setTypeContact(string $type_contact): void {
        $this->type_contact = $type_contact;
    }

    public function setIdUser(int $id_user): void {
        $this->id_user = $id_user;
    }
}
