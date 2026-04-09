<?php
require_once __DIR__ . '/../database/config.php';

class Orders extends Connexion implements JsonSerializable {

    private ?int $id_order = null;
    private int $id_offer;
    private int $id_contact;
    private int $id_user;
    private string $statusOR;
    private string $date_delivery;
    private string $payment_type;
    private float $price;
    private ?string $date_creationOR = null;
    private ?string $date_modificationOR = null;

    public function __construct(
        int $id_offer = 0,
        int $id_contact = 0,
        int $id_user = 0,
        string $statusOR = "",
        string $date_delivery = "",
        string $payment_type = "",
        float $price = 0.0
    ) {
        parent::__construct();
        $this->id_offer = $id_offer;
        $this->id_contact = $id_contact;
        $this->id_user = $id_user;
        $this->statusOR = $statusOR;
        $this->date_delivery = $date_delivery;
        $this->payment_type = $payment_type;
        $this->price = $price;
    }

    // ================= CRUD OPERATIONS =================

    public function create(): bool {
        $sql = "INSERT INTO orders (id_offer, id_contact, id_user, statusOR, date_delivery, payment_type, price, date_creationOR) VALUES (:id_offer, :id_contact, :id_user, :statusOR, :date_delivery, :payment_type, :price, NOW())";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id_offer', $this->id_offer, PDO::PARAM_INT);
        $stmt->bindParam(':id_contact', $this->id_contact, PDO::PARAM_INT);
        $stmt->bindParam(':id_user', $this->id_user, PDO::PARAM_INT);
        $stmt->bindParam(':statusOR', $this->statusOR);
        $stmt->bindParam(':date_delivery', $this->date_delivery);
        $stmt->bindParam(':payment_type', $this->payment_type);
        $stmt->bindParam(':price', $this->price);

        try {
            if ($stmt->execute()) {
                $this->id_order = (int)$this->pdo->lastInsertId();
                return true;
            }
            return false;
        } catch (PDOException $e) {
            // debugging
            error_log("Order creation failed: " . $e->getMessage());
            error_log("Values: id_offer={$this->id_offer}, id_contact={$this->id_contact}, id_user={$this->id_user}");
            throw $e;
        }
    }

    public static function getAll(): array {
        $instance = new self();
        $sql = "SELECT * FROM orders";
        $stmt = $instance->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_CLASS, 'Orders');
    }

    public static function getByContactId(int $contactId): array {
        $instance = new self();
        $sql = "SELECT * FROM orders WHERE id_contact = :contactId";
        $stmt = $instance->pdo->prepare($sql);
        $stmt->bindParam(':contactId', $contactId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getById(int $id): ?Orders {
        $instance = new self();
        $sql = "SELECT * FROM orders WHERE id_order = :id";
        $stmt = $instance->pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $stmt->setFetchMode(PDO::FETCH_CLASS, 'Orders');
        $order = $stmt->fetch();
        return $order ?: null;
    }

    public function update(): bool {
        $sql = "UPDATE orders SET id_offer = :id_offer, id_contact = :id_contact, id_user = :id_user, statusOR = :statusOR, date_delivery = :date_delivery, payment_type = :payment_type, price = :price, date_modificationOR = NOW() WHERE id_order = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id_offer', $this->id_offer, PDO::PARAM_INT);
        $stmt->bindParam(':id_contact', $this->id_contact, PDO::PARAM_INT);
        $stmt->bindParam(':id_user', $this->id_user, PDO::PARAM_INT);
        $stmt->bindParam(':statusOR', $this->statusOR);
        $stmt->bindParam(':date_delivery', $this->date_delivery);
        $stmt->bindParam(':payment_type', $this->payment_type);
        $stmt->bindParam(':price', $this->price);
        $stmt->bindParam(':id', $this->id_order, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function delete(): bool {
        $sql = "DELETE FROM orders WHERE id_order = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id', $this->id_order, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function getArticles(): array {
    require_once __DIR__ . '/order_article.php';
    return OrderArticle::getByOrder($this->id_order);
}


    // ================= JSON SERIALIZATION =================

    public function jsonSerialize(): mixed {
        return [
            'id_order' => $this->id_order,
            'id_offer' => $this->id_offer,
            'id_contact' => $this->id_contact,
            'id_user' => $this->id_user,
            'statusOR' => $this->statusOR,
            'date_delivery' => $this->date_delivery,
            'payment_type' => $this->payment_type,
            'price' => $this->price,
            'date_creationOR' => $this->date_creationOR,
            'date_modificationOR' => $this->date_modificationOR
        ];
    }

    // ================= GETTERS =================

    public function getIdOrder(): ?int {
        return $this->id_order;
    }

    public function getIdOffer(): int {
        return $this->id_offer;
    }

    public function getIdContact(): int {
        return $this->id_contact;
    }

    public function getIdUser(): int {
        return $this->id_user;
    }

    public function getStatusOR(): string {
        return $this->statusOR;
    }

    public function getDateDelivery(): string {
        return $this->date_delivery;
    }

    public function getPaymentType(): string {
        return $this->payment_type;
    }

    public function getPrice(): float {
        return $this->price;
    }

    public function getDateCreationOR(): ?string {
        return $this->date_creationOR;
    }

    // ================= SETTERS =================

    public function setIdOffer(int $id_offer): void {
        $this->id_offer = $id_offer;
    }

    public function setIdContact(int $id_contact): void {
        $this->id_contact = $id_contact;
    }

    public function setIdUser(int $id_user): void {
        $this->id_user = $id_user;
    }

    public function setStatusOR(string $statusOR): void {
        $this->statusOR = $statusOR;
    }

    public function setDateDelivery(string $date_delivery): void {
        $this->date_delivery = $date_delivery;
    }

    public function setPaymentType(string $payment_type): void {
        $this->payment_type = $payment_type;
    }

    public function setPrice(float $price): void {
        $this->price = $price;
    }
}
