<?php
require_once __DIR__ . '/../models/order_article.php';

class OrderArticleController {

    public function byOrder($id_order) {
        $articles = OrderArticle::getByOrder((int)$id_order);
        echo json_encode($articles);
    }
}
