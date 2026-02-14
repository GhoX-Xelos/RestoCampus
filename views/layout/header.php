<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>RestoCampus</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            padding-bottom: 60px; /* Espace pour éviter que le contenu soit masqué par le footer fixe */
        }
        .fixed-bottom {
            height: 50px; /* Hauteur réduite du footer */
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php?controleur=user&action=home">RestoCampus</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav" aria-controls="navbarNav"
                aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                <?php if (isset($_SESSION['login'])): ?>

                    <?php if ($_SESSION['role'] === 'admin'): ?>
                        <!-- Menu admin -->
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?controleur=article&action=lister">Articles</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?controleur=ArticleDisponible&action=lister">Disponibilités</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?controleur=Commande&action=lister">Commandes</a>
                        </li>

                    <?php elseif ($_SESSION['role'] === 'etudiant'): ?>
                        <!-- Menu étudiant -->
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?controleur=Article&action=lister">Réserver</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?controleur=Commande&action=lister">Mes commandes</a>
                        </li>
                    <?php endif; ?>

                <?php endif; ?>
            </ul>

            <ul class="navbar-nav">
                <?php if (isset($_SESSION['login'])): ?>
                    <li class="nav-item">
                        <span class="navbar-text me-3">
                            Connecté en tant que <strong><?php echo htmlspecialchars($_SESSION['login']); ?></strong>
                            (<?php echo htmlspecialchars($_SESSION['role']); ?>)
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-light btn-sm" href="index.php?controleur=user&action=logout">Déconnexion</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="btn btn-outline-light btn-sm" href="index.php?controleur=user&action=login">Connexion</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-4">
