<?php
require_once 'config/Db.php';

class ArticleDisponibleModel {
    private $pdo;

    public function __construct() {
        $this->pdo = Db::getPdo();
    }

    /**
     * Ajoute une disponibilité basée sur le schéma ARTICLE_DISPONIBLE
     */
    public function ajouter($idArticle, $dateDebut, $dateFin, $quantiteMax) {
        $sql = "INSERT INTO articledisponible (idArticle, dateHeureDebut, dateHeureFin, quantiteMax) VALUES (:idArticle, :dateDebut, :dateFin, :quantiteMax)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(array(
            'idArticle' => $idArticle,
            'dateDebut' => $dateDebut,
            'dateFin' => $dateFin,
            'quantiteMax' => $quantiteMax
        ));
        return $stmt->rowCount() > 0;
    }

    /**
     * Supprime une disponibilité par idDispo
     */
    public function supprimer($idDispo) {
        $sql = "DELETE FROM articledisponible WHERE idDispo = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(array(
            'id' => $idDispo
        ));
        return $stmt->rowCount() > 0;
    }

    /**
     * Modifie une disponibilité (idDispo)
     */
    public function modifier($idDispo, $dateDebut, $dateFin, $quantiteMax) {
        $sql = "UPDATE articledisponible SET dateheureDebut = :dateDebut, dateheureFin = :dateFin, quantiteMax = :quantiteMax WHERE idDispo = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(array(
            'dateDebut' => $dateDebut,
            'dateFin' => $dateFin,
            'quantiteMax' => $quantiteMax,
            'id' => $idDispo
        ));
        return $stmt->rowCount() > 0;
    }

    /**
     * Retourne toutes les disponibilités, jointure optionnelle pour récupérer le nom de l'article.
     * Renvoie des éléments avec les clés : id, statut, nomArticle
     */
    public function getAll() {
        // Simple select from articledisponible; controller will enrich with article names.
        $sql = "SELECT idDispo AS id, idArticle, dateheureDebut, dateheureFin, quantiteMax FROM articledisponible";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Retourne une disponibilité par id (id de l'article dans articles_disponibles)
     */
    public function getById($idDispo) {
    // Simple select; controller or caller can join article name if needed.
    $sql = "SELECT idDispo AS id, idArticle, dateheureDebut, dateheureFin, quantiteMax FROM articledisponible WHERE idDispo = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(array('id' => $idDispo));
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Vérifie si un article est disponible à un moment donné
     * @param int $articleId ID de l'article
     * @param int $quantite Quantité demandée
     * @param string $at Moment de vérification (défaut: maintenant)
     * @return bool True si disponible
     */
    public function isAvailable($articleId, $quantite = 1, $at = null) {
        if (!$at) {
            date_default_timezone_set('Europe/Paris');
            $at = date('Y-m-d H:i:s');
        }
        
        $sql = "SELECT COUNT(*) as count FROM articledisponible 
                WHERE idArticle = :articleId 
                AND dateheureDebut <= :at 
                AND dateheureFin >= :at 
                AND quantiteMax >= :quantite";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(array(
            'articleId' => (int)$articleId,
            'at' => $at,
            'quantite' => (int)$quantite
        ));
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return isset($result['count']) && $result['count'] > 0;
    }

    
}

?>
