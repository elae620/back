<?php
require_once __DIR__ . '/../database/config.php';

class User extends Connexion {

    public ?int $id_user = null;
    public string $username;
    public string $email;
    public string $password;
    public string $responsability;
    public bool $is_active;
    public ?string $date_creationUser = null;
    public ?string $date_modificationUser = null;

    public function __construct(string $username = "", string $email = "", string $password = "", string $responsability = "", bool $is_active = true) {
        parent::__construct();
        $this->username = $username;
        $this->email = $email;
        $this->password = $password;
        $this->responsability = $responsability;
        $this->is_active = $is_active;
    }

    public function jsonSerialize(): mixed {
        return [
            'id_user' => $this->id_user,
            'username' => $this->username,
            'email' => $this->email,
            'responsability' => $this->responsability,
            'is_active' => $this->is_active,
            'date_creationUser' => $this->date_creationUser,
            'date_modificationUser' => $this->date_modificationUser,
        ];
    }

    // ================= CREATE =================
    public function create(): bool {

        $sql = "INSERT INTO user (username, email, password, responsability, is_active, date_creationUser)
                VALUES (:username, :email, :password, :responsability, :is_active, NOW())";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':username', $this->username);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':password', $this->password);
        $stmt->bindParam(':responsability', $this->responsability);
        $stmt->bindParam(':is_active', $this->is_active, PDO::PARAM_BOOL);

        if ($stmt->execute()) {
            $this->id_user = (int)$this->pdo->lastInsertId();
            return true;
        }
        return false;
    }

    // ================= GET BY EMAIL (AUTH) =================
    public static function getByEmail(string $email): ?array {
        $instance = new self();
        $sql = "SELECT * FROM user WHERE email = :email LIMIT 1";
        $stmt = $instance->pdo->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        return $user ?: null;
    }

    public function getPassword()
    {
        return $this->password;
    }

    // ================= GET BY ID =================
    public static function getById(int $id): ?array {
        $instance = new self();
        $sql = "SELECT id_user, username,responsability, email, is_active, date_creationUser
                FROM user WHERE id_user = :id";

        $stmt = $instance->pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        return $user ?: null;
    }

    // ================= UPDATE =================
    public function update(): bool {

        $sql = "UPDATE user
                SET username = :username,
                    email = :email,
                    password = :password,
                    is_active = :is_active,
                    date_modificationUser = NOW()
                WHERE id_user = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':username', $this->username);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':password', $this->password);
        $stmt->bindParam(':is_active', $this->is_active, PDO::PARAM_BOOL);
        $stmt->bindParam(':id', $this->id_user, PDO::PARAM_INT);

        return $stmt->execute();
    }

    // ================= DELETE =================
    public function delete(): bool {

        $sql = "DELETE FROM user WHERE id_user = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id', $this->id_user, PDO::PARAM_INT);

        return $stmt->execute();
    }
}
