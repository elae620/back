<?php
require_once __DIR__ . '/../models/article.php';

class ArticleController {

    public function index() {
        $articles = Article::getAll();
        echo json_encode($articles);
    }

    public function show($id) {
        $article = Article::getById($id);
        if ($article) {
            echo json_encode($article);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Article not found']);
        }
    }

    public function create() {
        $data = json_decode(file_get_contents("php://input"), true);

        if (!isset($data['article_name']) || !isset($data['unit_price'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Article name and unit price are required']);
            return;
        }

        $article = new Article(
            $data['article_name'],
            $data['descriptionA'] ?? "",
            (float)($data['unit_price'] ?? 0),
            $data['start_warranty'] ?? "",
            $data['article_type'] ?? ""
        );

        if ($article->create()) {
            http_response_code(201);
            echo json_encode($article);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to create article']);
        }
    }

    public function update($id) {
        $articleData = Article::getById($id);
        if (!$articleData) {
            http_response_code(404);
            echo json_encode(['error' => 'Article not found']);
            return;
        }

        $data = json_decode(file_get_contents("php://input"), true);

        $article = new Article();
        $article->setArticleName($data['article_name'] ?? $articleData['article_name']);
        $article->setDescriptionA($data['descriptionA'] ?? $articleData['descriptionA']);
        $article->setUnitPrice((float)($data['unit_price'] ?? $articleData['unit_price']));
        $article->setStartWarranty($data['start_warranty'] ?? $articleData['start_warranty']);
        $article->setArticleType($data['article_type'] ?? $articleData['article_type']);
        $article->setIdArticle((int)$id);

        if ($article->update()) {
            echo json_encode($article);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to update article']);
        }
    }

public function delete()
{
    if (!isset($_GET['id'])) {
        http_response_code(400);
        echo json_encode(["error" => "ID requis"]);
        return;
    }

    $id = (int) $_GET['id'];

    $article = new Article();
    $result = $article->delete($id);

    if ($result) {
        echo json_encode(["message" => "Article supprimé avec succès"]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => "Erreur suppression"]);
    }
}


}
