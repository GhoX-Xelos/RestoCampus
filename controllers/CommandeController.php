<?php
require_once 'models/UserModel.php';
require_once 'models/CommandeModel.php';
require_once 'models/ArticleModel.php';
require_once 'models/ArticleDisponibleModel.php';

$action = isset($_GET['action']) ? $_GET['action'] : 'mesCommandes';
$commandeModel = new CommandeModel();
$articleModel = new ArticleModel();

// Assurer session
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

switch ($action) {
    case 'lister':
    case 'mesCommandes':
        // Utiliser la structure de session correcte
        if (empty($_SESSION['user'])) {
            header('Location: index.php?controleur=user&action=login');
            exit;
        }
        
        // Vérifier le rôle de l'utilisateur
        $isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
        
        if ($isAdmin) {
            // Admin : récupérer toutes les commandes
            $commandes = $commandeModel->getAllCommandes();
            include 'views/commande/admin_list.php';
        } else {
            // Étudiant : récupérer seulement ses commandes
            // Récupérer l'ID utilisateur depuis la session
            $userId = isset($_SESSION['user']['idUtilisateur']) ? $_SESSION['user']['idUtilisateur'] : 
                     (isset($_SESSION['user']['idUser']) ? $_SESSION['user']['idUser'] : 
                     (isset($_SESSION['user']['id']) ? $_SESSION['user']['id'] : null));
            
            if (!$userId) {
                header('Location: index.php?controleur=user&action=login');
                exit;
            }
            
            $commandes = $commandeModel->getByUser($userId);

            // Les commandes incluent déjà le nom de l'article via la jointure dans CommandeModel
            // Pas besoin de mapper séparément
            
            // Vérifier disponibilité actuelle pour chaque commande
            $dispoModel = new ArticleDisponibleModel();
            foreach ($commandes as &$c) {
                $idDispo = isset($c['idDispo']) ? (int)$c['idDispo'] : 0;
                if ($idDispo > 0) {
                    $dispo = $dispoModel->getById($idDispo);
                    $c['disponible'] = ($dispo && $dispo['quantiteMax'] > 0);
                } else {
                    $c['disponible'] = false;
                }
            }
            unset($c);

            include 'views/commande/myorders.php';
        }
        break;

    case 'reserver':
        // GET : afficher formulaire simple (view reserver.php si existante)
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $article_id = isset($_GET['article_id']) ? (int)$_GET['article_id'] : 0;
            include 'views/commande/reserver.php';
            break;
        }

        // POST : traitement réservation
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (empty($_SESSION['user'])) {
                header('Location: index.php?controleur=user&action=login');
                exit;
            }
            // Récupérer l'ID utilisateur
            $user_id = isset($_SESSION['user']['idUtilisateur']) ? $_SESSION['user']['idUtilisateur'] : 
                      (isset($_SESSION['user']['idUser']) ? $_SESSION['user']['idUser'] : 
                      (isset($_SESSION['user']['id']) ? $_SESSION['user']['id'] : null));
            
            if (!$user_id) {
                header('Location: index.php?controleur=user&action=login');
                exit;
            }
            $idDispo = isset($_POST['idDispo']) ? (int)$_POST['idDispo'] : 0;
            $quantite = isset($_POST['quantite']) ? max(1, (int)$_POST['quantite']) : 1;

            if ($idDispo <= 0) {
                $_SESSION['flash_error'] = 'Disponibilité invalide.';
                header('Location: index.php?controleur=commande&action=mesCommandes');
                exit;
            }

            $res = $commandeModel->ajouter($user_id, $idDispo, $quantite);
            if ($res) {
                $_SESSION['flash_success'] = 'Réservation enregistrée.';
            } else {
                $_SESSION['flash_error'] = 'Impossible de réserver (quantité/créneau non disponible).';
            }
            header('Location: index.php?controleur=commande&action=mesCommandes');
            exit;
        }
        break;

    case 'annuler':
        if (empty($_SESSION['user'])) {
            header('Location: index.php?controleur=user&action=login');
            exit;
        }
        
        // Récupérer l'ID utilisateur
        $currentUserId = isset($_SESSION['user']['idUtilisateur']) ? $_SESSION['user']['idUtilisateur'] : 
                        (isset($_SESSION['user']['idUser']) ? $_SESSION['user']['idUser'] : 
                        (isset($_SESSION['user']['id']) ? $_SESSION['user']['id'] : null));
        $id = isset($_REQUEST['id']) ? (int)$_REQUEST['id'] : 0;
        if ($id <= 0) {
            $_SESSION['flash_error'] = 'Identifiant manquant.';
            header('Location: index.php?controleur=commande&action=mesCommandes');
            exit;
        }

        $commande = $commandeModel->getById($id);
        if (!$commande) {
            $_SESSION['flash_error'] = 'Commande introuvable.';
            header('Location: index.php?controleur=commande&action=mesCommandes');
            exit;
        }

        $ownerId = isset($commande['idUtilisateur']) ? (int)$commande['idUtilisateur'] : 
                  (isset($commande['idUser']) ? (int)$commande['idUser'] : null);
        $isAdmin = isset($_SESSION['role']) && in_array($_SESSION['role'], ['admin','administrator','root'], true);
        if (!$isAdmin && $ownerId !== (int)$currentUserId) {
            $_SESSION['flash_error'] = "Non autorisé.";
            header('Location: index.php?controleur=commande&action=mesCommandes');
            exit;
        }

        // Suppression physique si possible, sinon statut 'annule'
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Avant d'annuler, récupérer les informations de la commande pour restaurer la quantité
            $idDispo = isset($commande['idDispo']) ? (int)$commande['idDispo'] : 0;
            $quantiteCommande = isset($commande['quantite']) ? (int)$commande['quantite'] : 1;
            
            $ok = false;
            if (method_exists($commandeModel, 'supprimer')) {
                $ok = $commandeModel->supprimer($id);
            }
            if (!$ok && method_exists($commandeModel, 'annuler')) {
                $ok = $commandeModel->annuler($id);
            }

            // Si l'annulation a réussi, restaurer la quantité dans les disponibilités
            if ($ok && $idDispo > 0) {
                $dispoModel = new ArticleDisponibleModel();
                $dispo = $dispoModel->getById($idDispo);
                
                if ($dispo) {
                    // Remettre la quantité annulée dans la disponibilité
                    $nouvelleQuantite = $dispo['quantiteMax'] + $quantiteCommande;
                    $dispoModel->modifier(
                        $idDispo,
                        $dispo['dateheureDebut'],
                        $dispo['dateheureFin'],
                        $nouvelleQuantite
                    );
                }
            }

            if ($ok) {
                $_SESSION['flash_success'] = 'Commande annulée. Le stock a été remis disponible.';
            } else {
                $_SESSION['flash_error'] = "Impossible de retirer la commande.";
            }
            header('Location: index.php?controleur=commande&action=mesCommandes');
            exit;
        }

        // Si GET : afficher confirmation simple
        include 'views/commande/annuler.php';
        break;

    case 'marquer_recuperee':
        // Action pour marquer une commande comme récupérée (admin seulement)
        if (empty($_SESSION['user']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            $_SESSION['flash_error'] = 'Accès non autorisé.';
            header('Location: index.php?controleur=commande&action=lister');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
            
            if ($id <= 0) {
                $_SESSION['flash_error'] = 'Identifiant de commande manquant.';
                header('Location: index.php?controleur=commande&action=lister');
                exit;
            }

            // Vérifier que la commande existe
            $commande = $commandeModel->getById($id);
            if (!$commande) {
                $_SESSION['flash_error'] = 'Commande introuvable.';
                header('Location: index.php?controleur=commande&action=lister');
                exit;
            }

            // Marquer comme récupérée
            $sql = "UPDATE commande SET statut = 'récupérée' WHERE idCommande = :id";
            $stmt = $commandeModel->pdo->prepare($sql);
            $success = $stmt->execute(array('id' => $id));

            if ($success && $stmt->rowCount() > 0) {
                $_SESSION['flash_success'] = 'Commande marquée comme récupérée.';
            } else {
                $_SESSION['flash_error'] = 'Impossible de mettre à jour le statut de la commande.';
            }
        }
        
        header('Location: index.php?controleur=commande&action=lister');
        exit;

    default:
        echo "<div class='alert alert-danger'>Action inconnue : " . htmlspecialchars($action) . "</div>";
        break;
}
?>