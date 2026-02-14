<?php
require_once 'models/ArticleDisponibleModel.php';
require_once 'models/ArticleModel.php';

$action = isset($_GET['action']) ? $_GET['action'] : 'lister';

switch ($action) {
    case 'lister':
        $dispoModel = new ArticleDisponibleModel();
        $dispos = $dispoModel->getAll();
        // Enrich dispos with article names using ArticleModel (keep SQL simple)
        $articleModel = new ArticleModel();
        $articles = $articleModel->GetAllArticles();
        $articleMap = [];
        foreach ($articles as $a) {
            $aid = isset($a['id']) ? $a['id'] : (isset($a['idArticle']) ? $a['idArticle'] : null);
            $name = isset($a['nom']) ? $a['nom'] : (isset($a['name']) ? $a['name'] : '');
            if ($aid !== null) {
                $articleMap[$aid] = $name;
            }
        }
        foreach ($dispos as &$d) {
            $aid = isset($d['idArticle']) ? $d['idArticle'] : (isset($d['article_id']) ? $d['article_id'] : null);
            $d['nom'] = ($aid !== null && isset($articleMap[$aid])) ? $articleMap[$aid] : '';
        }
        unset($d);
        include 'views/dispo/list.php';
        break;

    case 'planifier':
        $articleModel = new ArticleModel();
        $articles = $articleModel->GetAllArticles();

        $message = null;


    // Si le formulaire est soumis (méthode POST)
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['articles'])) {
        $model = new ArticleDisponibleModel();

        $heure_debut = $_POST['heure_debut'];
        $heure_fin = $_POST['heure_fin'];
        $quantite = (int)$_POST['quantite'];
        $articles_selectionnes = $_POST['articles'];
        
        $succes = 0;
        $total = count($articles_selectionnes);

        foreach ($articles_selectionnes as $article_id) {
            if ($model->ajouter((int)$article_id, $heure_debut, $heure_fin, $quantite)) {
                $succes++;
            }
        }
        
        if ($succes == $total) {
            $message = "✅ Toutes les disponibilités ont été enregistrées avec succès ($succes/$total).";
        } elseif ($succes > 0) {
            $message = "⚠️ Certaines disponibilités ont été enregistrées ($succes/$total).";
        } else {
            $message = "❌ Aucune disponibilité n'a pu être enregistrée.";
        }
    }

    require 'views/dispo/planifier.php';
    break;

    case 'supprimer':
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $dispoModel = new ArticleDisponibleModel();
            $dispoModel->supprimer($id);
        }
        header('Location: index.php?controleur=ArticleDisponible&action=lister');
        exit;

    default:
        echo "<div class='alert alert-danger'>Action inconnue pour DispoController: " . htmlspecialchars($action) . "</div>";
        break;
}

?>
