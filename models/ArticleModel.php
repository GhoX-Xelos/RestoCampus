<?php
require_once 'config/Db.php';

class ArticleModel {
    private $pdo;

    public function __construct() {
        $this->pdo = Db::getPdo();
    }

    public function GetAllArticles() {
        $sql = "SELECT * FROM article";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function ajouterArticle($nom, $description) {
        $sql = "INSERT INTO article (nom, description) VALUES (:nom, :description)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(array(
            'nom' => $nom,
            'description' => $description
        ));
        return $stmt->rowCount() > 0;
    }

    public function supprimerArticle($id) {
        $sql = "DELETE FROM article WHERE idArticle = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(array(
            'id' => $id
        ));
        return $stmt->rowCount() > 0;
    }

    public function modifierArticle($id, $nom, $description) {
        $sql = "UPDATE article SET nom = :nom, description = :description WHERE idArticle = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(array(
            'nom' => $nom,
            'description' => $description,
            'id' => $id
        ));
        return $stmt->rowCount() > 0;
    }

    public function getArticleById($id) {
        $sql = "SELECT * FROM article WHERE idArticle = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(array(
            'id' => $id
        ));   
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
} ?>
