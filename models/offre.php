<?php
require_once __DIR__ . '/../database/config.php';

class Offre extends Connexion implements JsonSerializable {

    private ?int $id_offer = null;
    private string $title;
    private int $id_contact;
    private int $id_user;
    private string $status;
    private string $offer_type;
    private string $description;
    private float $price;
    private ?string $date_creationO = null;
    private ?string $date_modificationO = null;

    public function __construct(
        string $title = "",
        int $id_contact = 0,
        int $id_user = 0,
        string $status = "",
        string $offer_type = "",
        string $description = "",
        float $price = 0.0
    ) {
        parent::__construct();
        $this->title = $title;
        $this->id_contact = $id_contact;
        $this->id_user = $id_user;
        $this->status = $status;
        $this->offer_type = $offer_type;
        $this->description = $description;
        $this->price = $price;
    }

    // ================= CRUD OPERATIONS =================

    public function create(): bool {
        if (!in_array($this->offer_type, ['service', 'product'])) {
    throw new Exception("Type d'offre invalide");
}

        $sql = "INSERT INTO offre (title, id_contact, id_user, status, offer_type, description, price, date_creationO) VALUES (:title, :id_contact, :id_user, :status, :offer_type, :description, :price, NOW())";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':title', $this->title);
        $stmt->bindParam(':id_contact', $this->id_contact, PDO::PARAM_INT);
        $stmt->bindParam(':id_user', $this->id_user, PDO::PARAM_INT);
        $stmt->bindParam(':status', $this->status);
        $stmt->bindParam(':offer_type', $this->offer_type);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':price', $this->price);

        if ($stmt->execute()) {
            $this->id_offer = (int)$this->pdo->lastInsertId();
            return true;
        }
        return false;
    }

    public static function getAll(): array {
        $instance = new self();
        $sql = "SELECT * FROM offre";
        $stmt = $instance->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_CLASS, 'Offre');
    }

    public static function getByContactId(int $contactId): array {
        $instance = new self();
        $sql = "SELECT * FROM offre WHERE id_contact = :contactId";
        $stmt = $instance->pdo->prepare($sql);
        $stmt->bindParam(':contactId', $contactId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getById(int $id): ?Offre {
        $instance = new self();
        $sql = "SELECT * FROM offre WHERE id_offer = :id";
        $stmt = $instance->pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $stmt->setFetchMode(PDO::FETCH_CLASS, 'Offre');
        $offer = $stmt->fetch();
        return $offer ?: null;
    }

    public function update(): bool {
        $sql = "UPDATE offre SET title = :title, id_contact = :id_contact, id_user = :id_user, status = :status, offer_type = :offer_type, description = :description, price = :price, date_modificationO = NOW() WHERE id_offer = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':title', $this->title);
        $stmt->bindParam(':id_contact', $this->id_contact, PDO::PARAM_INT);
        $stmt->bindParam(':id_user', $this->id_user, PDO::PARAM_INT);
        $stmt->bindParam(':status', $this->status);
        $stmt->bindParam(':offer_type', $this->offer_type);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':price', $this->price);
        $stmt->bindParam(':id', $this->id_offer, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function delete(): bool {
        $sql = "DELETE FROM offre WHERE id_offer = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id', $this->id_offer, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function getArticles(): array {
    require_once __DIR__ . '/offer_article.php';
    return OfferArticle::getByOffer($this->id_offer);
}


    // ================= JSON SERIALIZATION =================

    public function jsonSerialize(): mixed {
        return [
            'id_offer' => $this->id_offer,
            'title' => $this->title,
            'id_contact' => $this->id_contact,
            'id_user' => $this->id_user,
            'status' => $this->status,
            'offer_type' => $this->offer_type,
            'description' => $this->description,
            'price' => $this->price,
            'date_creationO' => $this->date_creationO,
            'date_modificationO' => $this->date_modificationO
        ];
    }

    // ================= GETTERS =================

    public function getIdOffer(): ?int {
        return $this->id_offer;
    }

    public function getTitle(): string {
        return $this->title;
    }

    public function getIdContact(): int {
        return $this->id_contact;
    }

    public function getIdUser(): int {
        return $this->id_user;
    }

    public function getStatus(): string {
        return $this->status;
    }

    public function getOfferType(): string {
        return $this->offer_type;
    }

    public function getDescription(): string {
        return $this->description;
    }

    public function getPrice(): float {
        return $this->price;
    }

    public function getDateCreationO(): ?string {
        return $this->date_creationO;
    }

    // ================= SETTERS =================

    public function setTitle(string $title): void {
        $this->title = $title;
    }

    public function setIdContact(int $id_contact): void {
        $this->id_contact = $id_contact;
    }

    public function setIdUser(int $id_user): void {
        $this->id_user = $id_user;
    }

    public function setStatus(string $status): void {
        $this->status = $status;
    }

    public function setOfferType(string $offer_type): void {
        $this->offer_type = $offer_type;
    }

    public function setDescription(string $description): void {
        $this->description = $description;
    }

    public function setPrice(float $price): void {
        $this->price = $price;
    }
}
