<div class="container">
    <div class="row justify-content-center">
        <div class="col-12 col-md-10 col-lg-8 text-center mt-5">
            <div class="card shadow-lg">
                <div class="card-body py-5">
                    <?php if (isset($_SESSION['login'])): ?>
                        <!-- Message pour utilisateurs connectés -->
                        <h1 class="display-4 text-success mb-4">
                            <i class="fas fa-check-circle me-3"></i>
                            Bienvenue <?php echo htmlspecialchars($_SESSION['login']); ?> !
                        </h1>
                        
                        <p class="lead text-muted mb-4">
                            Connexion réussie ! Que souhaitez-vous faire aujourd'hui ?
                        </p>
                        
                        <div class="row g-3">
                            <?php if ($_SESSION['role'] === 'admin'): ?>
                                <!-- Options pour admin -->
                                <div class="col-md-6">
                                    <a href="index.php?controleur=article&action=lister" class="btn btn-primary btn-lg w-100 py-3">
                                        <i class="fas fa-utensils me-2"></i>
                                        Gérer les Articles
                                    </a>
                                </div>
                                <div class="col-md-6">
                                    <a href="index.php?controleur=ArticleDisponible&action=lister" class="btn btn-info btn-lg w-100 py-3">
                                        <i class="fas fa-calendar-check me-2"></i>
                                        Gérer les Disponibilités
                                    </a>
                                </div>
                            <?php else: ?>
                                <!-- Options pour étudiant -->
                                <div class="col-md-6">
                                    <a href="index.php?controleur=Article&action=lister" class="btn btn-success btn-lg w-100 py-3">
                                        <i class="fas fa-shopping-cart me-2"></i>
                                        Réserver un Repas
                                    </a>
                                </div>
                                <div class="col-md-6">
                                    <a href="index.php?controleur=Commande&action=lister" class="btn btn-warning btn-lg w-100 py-3">
                                        <i class="fas fa-list me-2"></i>
                                        Mes Commandes
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <!-- Message pour utilisateurs non connectés -->
                        <h1 class="display-4 text-primary mb-4">
                            <i class="fas fa-utensils me-3"></i>
                            Bienvenue au RestoCampus !
                        </h1>
                        
                        <p class="lead text-muted mb-4">
                            Votre plateforme de commande de repas étudiante
                        </p>
                        
                        <div class="d-grid gap-2 d-md-block">
                            <a href="index.php?controleur=user&action=login" class="btn btn-primary btn-lg px-5 py-3">
                                <i class="fas fa-sign-in-alt me-2"></i>
                                Entrer
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <?php if (!isset($_SESSION['login'])): ?>
                <div class="mt-4 text-muted small">
                    <p>Connectez-vous pour découvrir nos délicieux repas !</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>