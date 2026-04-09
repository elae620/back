<?php
require_once __DIR__ . '/../models/offre.php';

class OfferController {

    public function index() {
        $offers = Offre::getAll();
        $response = [];
        foreach ($offers as $offer) {
            $data = $offer->jsonSerialize();
            $data['articles'] = $offer->getArticles();
            $response[] = $data;
        }
        echo json_encode($response);
    }

    public function show($id) {
        $offer = Offre::getById($id);
        if ($offer) {
            $data = $offer->jsonSerialize();
            $data['articles'] = $offer->getArticles();
            echo json_encode($data);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Offer not found']);
        }
    }

    public function create() {
        $data = json_decode(file_get_contents("php://input"), true);

        if (!isset($data['title']) || !isset($data['id_contact']) || !isset($data['id_user'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Title, id_contact, and id_user are required']);
            return;
        }

        $offer = new Offre(
            $data['title'],
            (int)$data['id_contact'],
            (int)$data['id_user'],
            $data['status'] ?? "",
            $data['offer_type'] ?? "",
            $data['description'] ?? "",
            (float)($data['price'] ?? 0.0)
        );

        if ($offer->create()) {
            // Save articles if provided
            if (isset($data['articles']) && is_array($data['articles'])) {
                require_once __DIR__ . '/../models/offer_article.php';
                foreach ($data['articles'] as $art) {
                    $offerArticle = new OfferArticle(
                        $offer->getIdOffer(),
                        (int)$art['id_article'],
                        (int)$art['quantite'],
                        (float)$art['unit_price']
                    );
                    $offerArticle->create();
                }
            }
            http_response_code(201);
            $responseData = $offer->jsonSerialize();
            $responseData['articles'] = $offer->getArticles();
            echo json_encode($responseData);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to create offer']);
        }
    }

    public function update($id) {
        $offer = Offre::getById($id);
        if (!$offer) {
            http_response_code(404);
            echo json_encode(['error' => 'Offer not found']);
            return;
        }

        $data = json_decode(file_get_contents("php://input"), true);

        if (isset($data['title'])) $offer->setTitle($data['title']);
        if (isset($data['id_contact'])) $offer->setIdContact((int)$data['id_contact']);
        if (isset($data['id_user'])) $offer->setIdUser((int)$data['id_user']);
        if (isset($data['status'])) $offer->setStatus($data['status']);
        if (isset($data['offer_type'])) $offer->setOfferType($data['offer_type']);
        if (isset($data['description'])) $offer->setDescription($data['description']);
        if (isset($data['price'])) $offer->setPrice((float)$data['price']);

        if ($offer->update()) {
            // Update articles if provided 
            if (isset($data['articles']) && is_array($data['articles'])) {
                require_once __DIR__ . '/../models/offer_article.php';
                // Delete existing ones
                $db = $offer->getPdo();
                $sql = "DELETE FROM offre_article WHERE id_offre = :id";
                $stmt = $db->prepare($sql);
                $stmt->execute([':id' => $offer->getIdOffer()]);

                foreach ($data['articles'] as $art) {
                    $offerArticle = new OfferArticle(
                        $offer->getIdOffer(),
                        (int)$art['id_article'],
                        (int)$art['quantite'],
                        (float)$art['unit_price']
                    );
                    $offerArticle->create();
                }
            }
            $responseData = $offer->jsonSerialize();
            $responseData['articles'] = $offer->getArticles();
            echo json_encode($responseData);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to update offer']);
        }
    }

    public function delete($id) {
        $offer = Offre::getById($id);
        if (!$offer) {
            http_response_code(404);
            echo json_encode(['error' => 'Offer not found']);
            return;
        }

        if ($offer->delete()) {
            echo json_encode(['message' => 'Offer deleted successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to delete offer']);
        }
    }

    public function getByContact($contactId) {
        $offers = Offre::getByContactId((int)$contactId);
        $response = [];
        
        foreach ($offers as $offer) {
            require_once __DIR__ . '/../models/offer_article.php';
            $offer['articles'] = OfferArticle::getByOffer($offer['id_offer']);
            $response[] = $offer;
        }
        
        echo json_encode($response);
    }
}
