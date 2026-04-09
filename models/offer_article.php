<?php
require_once __DIR__ . '/../database/config.php';

class OfferArticle extends Connexion implements JsonSerializable {

    private ?int $id_offer_article = null;
    private int $id_offre;
    private int $id_article;
    private int $quantite;
    private float $unit_price;
    private float $total;
    private ?string $add_date = null;

    public function __construct(
        int $id_offre = 0,
        int $id_article = 0,
        int $quantite = 0,
        float $unit_price = 0.0
    ) {
        parent::__construct();
        $this->id_offre = $id_offre;
        $this->id_article = $id_article;
        $this->quantite = $quantite;
        $this->unit_price = $unit_price;
        $this->total = $unit_price * $quantite;
    }

    /* ================= CRUD ================= */

    public function create(): bool {
        $sql = "INSERT INTO offre_article
                (id_offre, id_article, quantite, unit_price, total, add_date)
                VALUES (:id_offre, :id_article, :quantite, :unit_price, :total, NOW())";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':id_offre' => $this->id_offre,
            ':id_article' => $this->id_article,
            ':quantite' => $this->quantite,
            ':unit_price' => $this->unit_price,
            ':total' => $this->total
        ]);
    }

    public static function getByOffer(int $id_offre): array {
        $instance = new self();
        $stmt = $instance->pdo->prepare(
            "SELECT oa.*, a.article_name, a.descriptionA, a.article_type 
             FROM offre_article oa
             LEFT JOIN article a ON oa.id_article = a.id_article
             WHERE oa.id_offre = :id"
        );
        $stmt->execute([':id' => $id_offre]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /* ================= JSON ================= */

    public function jsonSerialize(): mixed {
        return [
            'id_offer_article' => $this->id_offer_article,
            'id_offre' => $this->id_offre,
            'id_article' => $this->id_article,
            'quantite' => $this->quantite,
            'unit_price' => $this->unit_price,
            'total' => $this->total,
            'add_date' => $this->add_date
        ];
    }

    /* ================= GETTERS ================= */

    public function getIdOffer(): int {
        return $this->id_offre;
    }

    public function getIdArticle(): int {
        return $this->id_article;
    }

    public function getQuantite(): int {
        return $this->quantite;
    }

    public function getUnitPrice(): float {
        return $this->unit_price;
    }

    public function getTotal(): float {
        return $this->total;
    }
}
