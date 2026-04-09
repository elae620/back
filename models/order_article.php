<?php
require_once __DIR__ . '/../database/config.php';

class OrderArticle extends Connexion implements JsonSerializable {

    private ?int $id_order_article = null;
    private int $id_order;
    private string $article_name;
    private float $unit_price;
    private int $quantity;
    private float $total;

    public function __construct(
        int $id_order = 0,
        string $article_name = "",
        float $unit_price = 0.0,
        int $quantity = 0
    ) {
        parent::__construct();
        $this->id_order = $id_order;
        $this->article_name = $article_name;
        $this->unit_price = $unit_price;
        $this->quantity = $quantity;
        $this->total = $unit_price * $quantity;
    }

    /* ================= CRUD ================= */

    public function create(): bool {
        $sql = "INSERT INTO order_article 
                (id_order, article_name, unit_price, quantity, total)
                VALUES (:id_order, :article_name, :unit_price, :quantity, :total)";
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':id_order' => $this->id_order,
            ':article_name' => $this->article_name,
            ':unit_price' => $this->unit_price,
            ':quantity' => $this->quantity,
            ':total' => $this->total
        ]);
    }

    public static function getByOrder(int $id_order): array {
        $instance = new self();
        $stmt = $instance->pdo->prepare(
            "SELECT * FROM order_article WHERE id_order = :id"
        );
        $stmt->execute([':id' => $id_order]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function jsonSerialize(): mixed {
        return [
            'id_order_article' => $this->id_order_article,
            'id_order' => $this->id_order,
            'article_name' => $this->article_name,
            'unit_price' => $this->unit_price,
            'quantity' => $this->quantity,
            'total' => $this->total
        ];
    }
}
