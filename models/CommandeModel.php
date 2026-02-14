<?php
require_once 'config/Db.php';
require_once 'models/ArticleDisponibleModel.php';

class CommandeModel {
    public $pdo; // Changé de private à public pour debug
    private $dispoModel;

    public function __construct() {
        $this->pdo = Db::getPdo();
        $this->dispoModel = new ArticleDisponibleModel();
    }

    /**
     * Ajoute une commande si la quantité est disponible au moment courant (ou $at).
     * Retourne id inséré (int) ou false.
     */
    public function ajouter($userId, $idDispo, $quantite = 1, $at = null) {
        // Définir le fuseau horaire
        date_default_timezone_set('Europe/Paris');
        
        $userId = (int)$userId;
        $idDispo = (int)$idDispo;
        $quantite = max(1, (int)$quantite);
        $at = $at ? $at : date('Y-m-d H:i:s');

        // Vérifier que la disponibilité existe
        $dispo = $this->dispoModel->getById($idDispo);
        if (!$dispo || $dispo['quantiteMax'] < $quantite) {
            return false;
        }

        $sql = "INSERT INTO commande (idUtilisateur, idDispo, quantite, dateCommande, statut)
                VALUES (:userId, :idDispo, :quantite, :dateCommande, :statut)";
        $stmt = $this->pdo->prepare($sql);
        $ok = $stmt->execute(array(
            'userId' => $userId,
            'idDispo' => $idDispo,
            'quantite' => $quantite,
            'dateCommande' => $at,
            'statut' => 'réservée'
        ));

        if ($ok) {
            return (int)$this->pdo->lastInsertId();
        }
        return false;
    }

    /**
     * Récupère toutes les commandes pour un utilisateur
     */
    public function getByUser($userId) {
        $sql = "SELECT c.idCommande AS id, c.idUtilisateur, c.idDispo, c.quantite, c.dateCommande, c.statut,
                       ad.idArticle, a.nom AS nomArticle
                FROM commande c
                LEFT JOIN articledisponible ad ON c.idDispo = ad.idDispo
                LEFT JOIN article a ON ad.idArticle = a.idArticle
                WHERE c.idUtilisateur = :uid
                ORDER BY c.dateCommande DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(array('uid' => (int)$userId));
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupère toutes les commandes (pour les administrateurs)
     */
    public function getAllCommandes() {
        $sql = "SELECT c.idCommande AS id, c.idUtilisateur, c.idDispo, c.quantite, c.dateCommande, c.statut,
                       ad.idArticle, a.nom AS nomArticle,
                       u.login AS loginUtilisateur, u.nom AS nomUtilisateur, u.prenom AS prenomUtilisateur
                FROM commande c
                LEFT JOIN articledisponible ad ON c.idDispo = ad.idDispo
                LEFT JOIN article a ON ad.idArticle = a.idArticle
                LEFT JOIN utilisateur u ON c.idUtilisateur = u.idUtilisateur
                ORDER BY c.dateCommande DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupère une commande par id
     */
    public function getById($id) {
        $sql = "SELECT c.idCommande AS id, c.idUtilisateur, c.idDispo, c.quantite, c.dateCommande, c.statut,
                       ad.idArticle, a.nom AS nomArticle
                FROM commande c
                LEFT JOIN articledisponible ad ON c.idDispo = ad.idDispo
                LEFT JOIN article a ON ad.idArticle = a.idArticle
                WHERE c.idCommande = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(array('id' => (int)$id));
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Marque une commande comme annulée (logique)
     */
    public function annuler($idCommande) {
        $sql = "UPDATE commande SET statut = :statut WHERE idCommande = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(array('statut' => 'annulée', 'id' => (int)$idCommande));
        return $stmt->rowCount() > 0;
    }

    /**
     * Supprime physiquement une commande
     */
    public function supprimer($idCommande) {
        $sql = "DELETE FROM commande WHERE idCommande = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(array('id' => (int)$idCommande));
        return $stmt->rowCount() > 0;
    }

    /**
     * Ajoute une commande sans vérification de disponibilité (pour debug)
     */
    public function ajouterSimple($userId, $idDispo, $quantite = 1) {
        date_default_timezone_set('Europe/Paris');
        
        $sql = "INSERT INTO commande (idUtilisateur, idDispo, quantite, dateCommande, statut)
                VALUES (:userId, :idDispo, :quantite, :dateCommande, :statut)";
        $stmt = $this->pdo->prepare($sql);
        $ok = $stmt->execute(array(
            'userId' => (int)$userId,
            'idDispo' => (int)$idDispo,
            'quantite' => (int)$quantite,
            'dateCommande' => date('Y-m-d H:i:s'),
            'statut' => 'réservée'
        ));

        if ($ok) {
            return (int)$this->pdo->lastInsertId();
        }
        return false;
    }
}
?>