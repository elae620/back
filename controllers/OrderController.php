<?php
require_once __DIR__ . '/../models/orders.php';

class OrderController {

    public function index() {
        $orders = Orders::getAll();
        $response = [];
        foreach ($orders as $order) {
            $data = $order->jsonSerialize();
            $data['articles'] = $order->getArticles();
            $response[] = $data;
        }
        echo json_encode($response);
    }

    public function show($id) {
        $order = Orders::getById($id);
        if ($order) {
            $data = $order->jsonSerialize();
            $data['articles'] = $order->getArticles();
            echo json_encode($data);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Order not found']);
        }
    }

    public function create() {
        $data = json_decode(file_get_contents("php://input"), true);

        if (!isset($data['id_offer']) || !isset($data['id_contact']) || !isset($data['id_user'])) {
            http_response_code(400);
            echo json_encode(['error' => 'id_offer, id_contact, and id_user are required']);
            return;
        }

        $order = new Orders(
            (int)$data['id_offer'],
            (int)$data['id_contact'],
            (int)$data['id_user'],
            $data['statusOR'] ?? "",
            $data['date_delivery'] ?? "",
            $data['payment_type'] ?? "",
            (float)($data['price'] ?? 0.0)
        );

        if ($order->create()) {
            // Save articles if provided
            if (isset($data['articles']) && is_array($data['articles'])) {
                require_once __DIR__ . '/../models/order_article.php';
                foreach ($data['articles'] as $art) {
                    $orderArticle = new OrderArticle(
                        $order->getIdOrder(),
                        $art['article_name'] ?? $art['nom_article'] ?? "",
                        (float)$art['unit_price'],
                        (int)($art['quantity'] ?? $art['quantite'] ?? 0)
                    );
                    $orderArticle->create();
                }
            }
            http_response_code(201);
            $responseData = $order->jsonSerialize();
            $responseData['articles'] = $order->getArticles();
            echo json_encode($responseData);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to create order']);
        }
    }

    public function update($id) {
        $order = Orders::getById($id);
        if (!$order) {
            http_response_code(404);
            echo json_encode(['error' => 'Order not found']);
            return;
        }

        $data = json_decode(file_get_contents("php://input"), true); //récupérer les données JSON envoyées par le client et les transformer en tableau PHP

        if (isset($data['id_offer'])) $order->setIdOffer((int)$data['id_offer']);
        if (isset($data['id_contact'])) $order->setIdContact((int)$data['id_contact']);
        if (isset($data['id_user'])) $order->setIdUser((int)$data['id_user']);
        if (isset($data['statusOR'])) $order->setStatusOR($data['statusOR']);
        if (isset($data['date_delivery'])) $order->setDateDelivery($data['date_delivery']);
        if (isset($data['payment_type'])) $order->setPaymentType($data['payment_type']);
        if (isset($data['price'])) $order->setPrice((float)$data['price']);

        if ($order->update()) {
            // Update articles if provided
            if (isset($data['articles']) && is_array($data['articles'])) {
                require_once __DIR__ . '/../models/order_article.php';
                // Delete existing ones
                $db = $order->getPdo();
                $sql = "DELETE FROM order_article WHERE id_order = :id";
                $stmt = $db->prepare($sql);
                $stmt->execute([':id' => $order->getIdOrder()]);

                foreach ($data['articles'] as $art) {
                    $orderArticle = new OrderArticle(
                        $order->getIdOrder(),
                        $art['article_name'] ?? $art['nom_article'] ?? "",
                        (float)$art['unit_price'],
                        (int)($art['quantity'] ?? $art['quantite'] ?? 0)
                    );
                    $orderArticle->create();
                }
            }
            $responseData = $order->jsonSerialize();
            $responseData['articles'] = $order->getArticles();
            echo json_encode($responseData);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to update order']);
        }
    }

    public function delete($id) {
        $order = Orders::getById($id);
        if (!$order) {
            http_response_code(404);
            echo json_encode(['error' => 'Order not found']);
            return;
        }

        if ($order->delete()) {
            echo json_encode(['message' => 'Order deleted successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to delete order']);
        }
    }

    public function getByContact($contactId) {
        $orders = Orders::getByContactId((int)$contactId);
        $response = [];
        
        foreach ($orders as $order) {

            require_once __DIR__ . '/../models/order_article.php';
            $order['articles'] = OrderArticle::getByOrder($order['id_order']);
            $response[] = $order;
        }
        
        echo json_encode($response);
    }

    public function createOrderFromOffer() {
    $data = json_decode(file_get_contents("php://input"), true); //récupérer les données JSON envoyées par le client et les transformer en tableau PHP

    if (!isset($data['id_offer']) || !isset($data['id_user'])) {
        http_response_code(400);
        echo json_encode(['error' => 'id_offer and id_user required']);
        return;
    }

    require_once __DIR__ . '/../models/offre.php';
    require_once __DIR__ . '/../models/offer_article.php';
    require_once __DIR__ . '/../models/order_article.php';

    $offreInstance = new Offre();
    $pdo = $offreInstance->getPdo(); //récupères la connexion à la base de données (PDO)
    $stmt = $pdo->prepare("SELECT * FROM offre WHERE id_offer = :id");
    $stmt->execute([':id' => (int)$data['id_offer']]); //exécute la requête préparée en remplaçant :id par la valeur de id_offer fournie dans les données d'entrée
    $offer = $stmt->fetch(PDO::FETCH_ASSOC); //récupère une seule ligne de resultat sous forme de tableau associatif
    
    if (!$offer) {
        http_response_code(404);
        echo json_encode(['error' => 'Offer not found']);
        return;
    }

    // Calculate delivery date (7days)
    $deliveryDate = date('Y-m-d', strtotime('+7 days'));

    $order = new Orders(
        (int)$offer['id_offer'],
        (int)$offer['id_contact'],
        (int)$data['id_user'],
        'created',
        $deliveryDate,
        'pending',
        (float)$offer['price']
    );
    
    if (!$order->create()) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to create order']);
        return;
    }

 
    $articles = OfferArticle::getByOffer((int)$offer['id_offer']);

    foreach ($articles as $a) {
        $orderArticle = new OrderArticle(
            $order->getIdOrder(),
            $a['article_name'] ?? "",
            (float)($a['unit_price'] ?? 0),
            (int)($a['quantite'] ?? 1)  
        );
        $orderArticle->create();
    }

    echo json_encode([
        'message' => 'Order created from offer',
        'order_id' => $order->getIdOrder()
    ]);
}

}
