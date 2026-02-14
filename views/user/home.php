<div class="container">
    <div class="row">
        <!-- Hero Section -->
        <div class="col-12 text-center mb-5">
            <div class="hero-section rounded p-5 mb-4" style="border: 3px solid #0d6efd; background-color: #e9ecef;">
                <h1 class="display-3 fw-bold mb-3 text-dark">
                    <i class="fas fa-utensils me-3"></i>
                    RestoCampus
                </h1>
                <p class="lead fs-4 text-dark">Votre plateforme de commande de repas étudiante</p>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <?php if (isset($_SESSION['login'])): ?>
            <!-- Section utilisateur connecté -->
            <div class="col-12">
                <div class="alert alert-success d-flex align-items-center" role="alert">
                    <i class="fas fa-user-check me-3 fs-4"></i>
                    <div>
                        <strong>Bonjour <?php echo htmlspecialchars($_SESSION['login']); ?> !</strong>
                        <span class="badge bg-secondary ms-2"><?php echo htmlspecialchars($_SESSION['role']); ?></span>
                    </div>
                </div>
            </div>

            <?php if ($_SESSION['role'] === 'admin'): ?>
                <!-- Dashboard Admin -->
                <div class="col-md-4">
                    <div class="card h-100 border-primary">
                        <div class="card-body text-center">
                            <i class="fas fa-utensils text-primary mb-3" style="font-size: 3rem;"></i>
                            <h5 class="card-title">Gestion des Articles</h5>
                            <p class="card-text">Ajouter, modifier ou supprimer les articles du menu</p>
                            <a href="index.php?controleur=article&action=lister" class="btn btn-primary">
                                <i class="fas fa-cog me-2"></i>Gérer les Articles
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card h-100 border-info">
                        <div class="card-body text-center">
                            <i class="fas fa-calendar-check text-info mb-3" style="font-size: 3rem;"></i>
                            <h5 class="card-title">Gestion des Disponibilités</h5>
                            <p class="card-text">Gérer les créneaux et disponibilités des repas</p>
                            <a href="index.php?controleur=ArticleDisponible&action=lister" class="btn btn-info">
                                <i class="fas fa-calendar-alt me-2"></i>Gérer les Disponibilités
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card h-100 border-warning">
                        <div class="card-body text-center">
                            <i class="fas fa-shopping-cart text-warning mb-3" style="font-size: 3rem;"></i>
                            <h5 class="card-title">Gestion des Commandes</h5>
                            <p class="card-text">Consulter et gérer toutes les réservations des étudiants</p>
                            <a href="index.php?controleur=Commande&action=lister" class="btn btn-warning">
                                <i class="fas fa-users-cog me-2"></i>Gérer les Commandes
                            </a>
                        </div>
                    </div>
                </div>
                
            <?php else: ?>
                <!-- Dashboard Étudiant -->
                <div class="col-md-6">
                    <div class="card h-100 border-success">
                        <div class="card-body text-center">
                            <i class="fas fa-shopping-cart text-success mb-3" style="font-size: 3rem;"></i>
                            <h5 class="card-title">Réserver un Repas</h5>
                            <p class="card-text">Cochez les menus souhaités dans les créneaux de réservation (7h30-10h)</p>
                            <a href="index.php?controleur=Article&action=lister" class="btn btn-success">
                                <i class="fas fa-plus-circle me-2"></i>Nouvelle Réservation
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="card h-100 border-warning">
                        <div class="card-body text-center">
                            <i class="fas fa-list text-warning mb-3" style="font-size: 3rem;"></i>
                            <h5 class="card-title">Mes Commandes</h5>
                            <p class="card-text">Consulter l'historique de vos réservations</p>
                            <a href="index.php?controleur=Commande&action=lister" class="btn btn-warning">
                                <i class="fas fa-history me-2"></i>Voir mes Commandes
                            </a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
            
            <!-- Informations supplémentaires -->
            <div class="col-12 mt-4">
                <div class="card border-light">
                    <div class="card-body">
                        <h6 class="card-subtitle mb-3 text-muted">
                            <i class="fas fa-info-circle me-2"></i>Informations
                        </h6>
                        <p class="card-text text-muted mb-1">
                            <i class="fas fa-clock me-2"></i>Restaurant ouvert de 8h00 à 14h00
                        </p>
                        <p class="card-text text-muted mb-0">
                            <i class="fas fa-map-marker-alt me-2"></i>Restaurant universitaire - Campus
                        </p>
                    </div>
                </div>
            </div>

        <?php else: ?>
            <!-- Section utilisateur non connecté -->
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-users text-primary mb-3" style="font-size: 3rem;"></i>
                        <h5 class="card-title">Pour les Étudiants</h5>
                        <p class="card-text">Réservez facilement vos repas et consultez vos commandes</p>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-success me-2"></i>Réservation rapide</li>
                            <li><i class="fas fa-check text-success me-2"></i>Suivi des commandes</li>
                            <li><i class="fas fa-check text-success me-2"></i>Menu du jour</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-user-tie text-info mb-3" style="font-size: 3rem;"></i>
                        <h5 class="card-title">Pour la Gestionnaire</h5>
                        <p class="card-text">Gérez le menu et les disponibilités du restaurant</p>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-success me-2"></i>Gestion du menu</li>
                            <li><i class="fas fa-check text-success me-2"></i>Planning des repas</li>
                            <li><i class="fas fa-check text-success me-2"></i>Suivi des réservations</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="col-12 text-center mt-4">
                <div class="card border-primary">
                    <div class="card-body">
                        <h5 class="card-title text-primary">Prêt à commencer ?</h5>
                        <p class="card-text">Connectez-vous pour accéder à toutes les fonctionnalités</p>
                        <a href="index.php?controleur=user&action=login" class="btn btn-primary btn-lg">
                            <i class="fas fa-sign-in-alt me-2"></i>Se Connecter
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>