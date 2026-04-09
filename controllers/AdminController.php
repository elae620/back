<?php
require_once __DIR__ . '/../database/config.php';

class AdminController extends Connexion {

    public function getDashboardStats() {
        try {
            $stats = [];

            // 1. Global Stats
            // Total Revenue
            $stmt = $this->pdo->query("SELECT SUM(price) as total_revenue FROM orders");
            $stats['total_revenue'] = $stmt->fetch(PDO::FETCH_ASSOC)['total_revenue'] ?? 0;

            // Total Articles
            $stmt = $this->pdo->query("SELECT COUNT(*) as total_articles FROM article");
            $stats['total_articles'] = $stmt->fetch(PDO::FETCH_ASSOC)['total_articles'] ?? 0;

            // Offers Stats (Total vs Confirmed)
            $stmt = $this->pdo->query("SELECT COUNT(*) as total_offers, SUM(CASE WHEN status = 'Confirmed' THEN 1 ELSE 0 END) as confirmed_offers FROM offre");
            $offerStats = $stmt->fetch(PDO::FETCH_ASSOC);
            $stats['offers_stats'] = [
                'total' => $offerStats['total_offers'] ?? 0,
                'confirmed' => $offerStats['confirmed_offers'] ?? 0
            ];

            // Most Expensive Offer
            $stmt = $this->pdo->query("SELECT o.title, o.price, u.username FROM offre o JOIN user u ON o.id_user = u.id_user ORDER BY o.price DESC LIMIT 1");
            $stats['most_expensive_offer'] = $stmt->fetch(PDO::FETCH_ASSOC);

            // 2. Sales Reps Stats
            // Get all users and their stats
            $sql = "SELECT 
                        u.id_user, 
                        u.username,
                        u.email,
                        u.is_active,
                        u.date_creationUser,
                        (SELECT COUNT(*) FROM contact c WHERE c.id_user = u.id_user) as clients_count,
                        (SELECT COUNT(*) FROM offre o WHERE o.id_user = u.id_user AND o.status = 'Confirmed') as confirmed_offers_count,
                        (SELECT COUNT(*) FROM orders ord WHERE ord.id_user = u.id_user) as confirmed_orders_count,
                        (SELECT COUNT(*) FROM task t WHERE t.id_user = u.id_user AND (t.statut_task = 'Done' OR t.statut_task = 'Completed')) as tasks_done_count
                    FROM user u";
            
            $stmt = $this->pdo->query($sql);
            $stats['sales_reps'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

            echo json_encode($stats);

        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }
}
