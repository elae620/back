<?php
require_once __DIR__ . '/../database/config.php';

class Article extends Connexion implements JsonSerializable {

    private ?int $id_article = null;
    private string $article_name;
    private string $descriptionA;
    private float $unit_price;
    private string $start_warranty;
    private string $article_type;
    private ?string $date_creationA = null;
    private ?string $date_modificationA = null;

    public function __construct(
        string $article_name = "",
        string $descriptionA = "",
        float $unit_price = 0.0,
        string $start_warranty = "",
        string $article_type = ""
    ) {
        parent::__construct();
        $this->article_name = $article_name;
        $this->descriptionA = $descriptionA;
        $this->unit_price = $unit_price;
        $this->start_warranty = $start_warranty;
        $this->article_type = $article_type;
    }

    public function create(): bool {
        $sql = "INSERT INTO article (article_name, descriptionA, unit_price, start_warranty, article_type, date_creationA) VALUES (:article_name, :descriptionA, :unit_price, :start_warranty, :article_type, NOW())";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':article_name', $this->article_name);
        $stmt->bindParam(':descriptionA', $this->descriptionA);
        $stmt->bindParam(':unit_price', $this->unit_price);
        $stmt->bindParam(':start_warranty', $this->start_warranty);
        $stmt->bindParam(':article_type', $this->article_type);

        if ($stmt->execute()) {
            $this->id_article = (int)$this->pdo->lastInsertId();
            return true;
        }
        return false;
    }

    public static function getAll(): array {
        $instance = new self();
        $sql = "SELECT * FROM article";
        $stmt = $instance->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getById(int $id): ?array {
        $instance = new self();
        $sql = "SELECT * FROM article WHERE id_article = :id";
        $stmt = $instance->pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $article = $stmt->fetch(PDO::FETCH_ASSOC);
        return $article ?: null;
    }

    public function update(): bool {
        $sql = "UPDATE article SET article_name = :article_name, descriptionA = :descriptionA, unit_price = :unit_price, start_warranty = :start_warranty, article_type = :article_type, date_modificationA = NOW() WHERE id_article = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':article_name', $this->article_name);
        $stmt->bindParam(':descriptionA', $this->descriptionA);
        $stmt->bindParam(':unit_price', $this->unit_price);
        $stmt->bindParam(':start_warranty', $this->start_warranty);
        $stmt->bindParam(':article_type', $this->article_type);
        $stmt->bindParam(':id', $this->id_article, PDO::PARAM_INT);
        return $stmt->execute();
    }

public function delete($id): bool
{
    $stmt = $this->pdo->prepare(
        "DELETE FROM article WHERE id_article = :id"
    );
    return $stmt->execute(['id' => $id]);
}


    public function jsonSerialize(): mixed {
        return [
            'id_article' => $this->id_article,
            'article_name' => $this->article_name,
            'descriptionA' => $this->descriptionA,
            'unit_price' => $this->unit_price,
            'start_warranty' => $this->start_warranty,
            'article_type' => $this->article_type,
            'date_creationA' => $this->date_creationA,
            'date_modificationA' => $this->date_modificationA
        ];
    }

    // ================= GETTERS =================

    public function getIdArticle(): ?int {
        return $this->id_article;
    }

    public function getArticleName(): string {
        return $this->article_name;
    }

    public function getDescriptionA(): string {
        return $this->descriptionA;
    }

    public function getUnitPrice(): float {
        return $this->unit_price;
    }

    public function getStartWarranty(): string {
        return $this->start_warranty;
    }

    public function getArticleType(): string {
        return $this->article_type;
    }

    public function getDateCreationA(): ?string {
        return $this->date_creationA;
    }

    public function getDateModificationA(): ?string {
        return $this->date_modificationA;
    }

    // ================= SETTERS =================
    
    public function setIdArticle(int $id_article): void {
        $this->id_article = $id_article;
    }

    public function setArticleName(string $article_name): void {
        $this->article_name = $article_name;
    }

    public function setDescriptionA(string $descriptionA): void {
        $this->descriptionA = $descriptionA;
    }

    public function setUnitPrice(float $unit_price): void {
        $this->unit_price = $unit_price;
    }

    public function setStartWarranty(string $start_warranty): void {
        $this->start_warranty = $start_warranty;
    }

    public function setArticleType(string $article_type): void {
        $this->article_type = $article_type;
    }
}
?>
