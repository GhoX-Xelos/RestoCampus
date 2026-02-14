<?php
session_start();

$controleur = isset($_GET['controleur']) ? $_GET['controleur'] : 'user';
$action     = isset($_GET['action']) ? $_GET['action'] : 'home';

// Vérif login (sauf si on est sur home, login, verifier, forgot_password ou reset_password)
$allowedActions = array('home', 'login', 'verifier', 'forgot_password', 'reset_password');
if (!isset($_SESSION['user']) && !($controleur === 'user' && in_array($action, $allowedActions))) {
    header('Location: index.php?controleur=user&action=home');
    exit;
}

include 'views/layout/header.php';

$ctlFile = 'controllers/' . ucfirst(strtolower($controleur)) . 'Controller.php';
if (file_exists($ctlFile)) {
    include $ctlFile;
} else {
    echo '<div class="alert alert-danger">Contrôleur introuvable : ' . htmlspecialchars($controleur) . '</div>';
}

include 'views/layout/footer.php';
?>