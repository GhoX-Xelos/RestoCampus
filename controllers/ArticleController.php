<?php
require_once 'models/UserModel.php';
require_once 'models/ArticleModel.php';
require_once 'models/ArticleDisponibleModel.php';
require_once 'models/CommandeModel.php';

$action = isset($_GET['action']) ? $_GET['action'] : 'lister';
$userModel = new UserModel();

switch ($action) {

    case 'lister':
        // Pour les étudiants, on affiche la page de réservation
        // Pour les admins, on affiche la liste de gestion
        if (isset($_SESSION['role']) && $_SESSION['role'] === 'etudiant') {
            // Vérifier s'il y a déjà une commande en cours
            $commandeModel = new CommandeModel();
            $userId = null;
            if (isset($_SESSION['user']['idUtilisateur'])) {
                $userId = $_SESSION['user']['idUtilisateur'];
            } elseif (isset($_SESSION['user']['idUser'])) {
                $userId = $_SESSION['user']['idUser'];
            } elseif (isset($_SESSION['user']['id'])) {
                $userId = $_SESSION['user']['id'];
            }
            
            $aDejaCommande = false;
            $commandeEnCours = null;
            
            if ($userId) {
                $commandes = $commandeModel->getByUser($userId);
                foreach ($commandes as $c) {
                    if (isset($c['statut']) && $c['statut'] === 'réservée') {
                        $aDejaCommande = true;
                        $commandeEnCours = $c;
                        break;
                    }
                }
            }
            
            // Récupérer les articles disponibles avec leurs créneaux
            $articleDispoModel = new ArticleDisponibleModel();
            $articleModel = new ArticleModel();
            
            $disponibilites = $articleDispoModel->getAll();
            $articlesDisponibles = [];
            
            foreach ($disponibilites as $dispo) {
                $article = $articleModel->getArticleById($dispo['idArticle']);
                if ($article) {
                    $articlesDisponibles[] = array_merge($article, $dispo);
                }
            }
            
            include 'views/article/reservation.php';
        } else {
            // Vue admin classique
            $articleModel = new ArticleModel();
            $articles = $articleModel->GetAllArticles();
            include 'views/article/list.php';
        }
        break;

    case 'reserver':
        // Traiter la réservation pour les étudiants
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user'])) {
            // Récupérer l'ID utilisateur
            $userId = null;
            if (isset($_SESSION['user']['idUtilisateur'])) {
                $userId = $_SESSION['user']['idUtilisateur'];
            } elseif (isset($_SESSION['user']['idUser'])) {
                $userId = $_SESSION['user']['idUser'];
            } elseif (isset($_SESSION['user']['id'])) {
                $userId = $_SESSION['user']['id'];
            }
            
            if (!$userId) {
                header('Location: index.php?controleur=user&action=login');
                exit;
            }
            
            // Vérifier s'il y a déjà une commande en cours
            $commandeModel = new CommandeModel();
            $commandes = $commandeModel->getByUser($userId);
            $aDejaCommande = false;
            
            foreach ($commandes as $c) {
                if (isset($c['statut']) && $c['statut'] === 'réservée') {
                    $aDejaCommande = true;
                    break;
                }
            }
            
            if ($aDejaCommande) {
                // Redirection avec message d'erreur
                header('Location: index.php?controleur=Article&action=lister&error=commande_existante');
                exit;
            }
            
            $articleSelectionne = isset($_POST['article_selectionne']) ? $_POST['article_selectionne'] : '';
            
            if (!empty($articleSelectionne)) {
                // Créer une commande pour l'article sélectionné
                // $articleSelectionne contient l'ID de disponibilité (idDispo)
                $articleDispoModel = new ArticleDisponibleModel();
                $dispo = $articleDispoModel->getById($articleSelectionne);
                
                if ($dispo && isset($dispo['idArticle'])) {
                    // Utiliser idDispo directement
                    $result = $commandeModel->ajouterSimple($userId, $articleSelectionne, 1);
                    
                    if ($result) {
                        // Décrémenter la quantité disponible
                        $nouvelleQuantite = max(0, $dispo['quantiteMax'] - 1);
                        $articleDispoModel->modifier(
                            $articleSelectionne, 
                            $dispo['dateheureDebut'], 
                            $dispo['dateheureFin'], 
                            $nouvelleQuantite
                        );
                    }
                } else {
                    $result = false;
                }
                
                if ($result) {
                    // Redirection avec message de succès vers la même page
                    header('Location: index.php?controleur=Article&action=lister&success=1');
                    exit;
                } else {
                    // Erreur lors de la création de la commande
                    header('Location: index.php?controleur=Article&action=lister&error=creation');
                    exit;
                }
            } else {
                // Redirection si aucun article sélectionné
                header('Location: index.php?controleur=Article&action=lister&error=selection');
                exit;
            }
        } else {
            header('Location: index.php?controleur=Article&action=lister');
            exit;
        }
        break;

    case 'ajouter':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = isset($_POST['nom']) ? trim($_POST['nom']) : '';
            $description = isset($_POST['description']) ? trim($_POST['description']) : '';

            $articleModel = new ArticleModel();
            $articleModel->ajouterArticle($nom, $description);

            header('Location: index.php?controleur=article&action=lister');
            exit;
        } else {
            include 'views/article/add.php';
        }
        break;

    case 'supprimer':
        if (isset($_GET['id'])) {
            $id = (int)$_GET['id'];
            $articleModel = new ArticleModel();
            $articleModel->supprimerArticle($id);
        }
        header('Location: index.php?controleur=article&action=lister');
        exit;

    case 'modifier': 
        if (isset($_GET['id'])) {
            $id = (int)$_GET['id'];
            $articleModel = new ArticleModel();

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $nom = isset($_POST['nom']) ? trim($_POST['nom']) : '';
                $description = isset($_POST['description']) ? trim($_POST['description']) : '';

                $articleModel->modifierArticle($id, $nom, $description);
                header('Location: index.php?controleur=article&action=lister');
                exit;
            } else {
                $article = $articleModel->getArticleById($id);
                include 'views/article/edit.php';
            }
        }
        break;

    default:
        echo "<div class='alert alert-danger'>Action inconnue pour ArticleController : " . htmlspecialchars($action) . "</div>";
        break;
}
?>
