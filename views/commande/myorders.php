<?php
// Définir le fuseau horaire
date_default_timezone_set('Europe/Paris');

// Variables attendues : $commandes (array)
// Séparer les commandes en cours et l'historique
$commandesEnCours = [];
$historique = [];

foreach ($commandes as $c) {
    $statut = isset($c['statut']) ? $c['statut'] : '';
    // En cours = réservée, Historique = récupérée ou annulée
    if ($statut === 'réservée') {
        $commandesEnCours[] = $c;
    } else {
        $historique[] = $c;
    }
}
?>

<div class="container mt-4">
    <h2 class="mb-4">
        <i class="fas fa-shopping-cart me-2"></i>Mes Commandes
    </h2>

    <?php if (isset($_SESSION['flash_success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            <?php echo htmlspecialchars($_SESSION['flash_success']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['flash_success']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['flash_error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            <?php echo htmlspecialchars($_SESSION['flash_error']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['flash_error']); ?>
    <?php endif; ?>

    <!-- Commandes en cours -->
    <div class="card border-primary mb-4">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">
                <i class="fas fa-clock me-2"></i>Commandes en cours
                <span class="badge bg-light text-primary ms-2"><?php echo count($commandesEnCours); ?></span>
            </h4>
        </div>
        <div class="card-body">
            <?php if (empty($commandesEnCours)): ?>
                <div class="text-center text-muted py-4">
                    <i class="fas fa-inbox fa-3x mb-3"></i>
                    <p class="mb-0">Aucune commande en cours</p>
                    <a href="index.php?controleur=Article&action=lister" class="btn btn-primary mt-3">
                        <i class="fas fa-plus-circle me-2"></i>Faire une réservation
                    </a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th><i class="fas fa-utensils me-1"></i>Article</th>
                                <th><i class="fas fa-sort-numeric-up me-1"></i>Quantité</th>
                                <th><i class="fas fa-calendar me-1"></i>Date de réservation</th>
                                <th><i class="fas fa-info-circle me-1"></i>Statut</th>
                                <th class="text-center"><i class="fas fa-cog me-1"></i>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($commandesEnCours as $c):
                                $articleName = isset($c['nomArticle']) ? $c['nomArticle'] : '—';
                                $cmdId = isset($c['id']) ? (int)$c['id'] : (isset($c['idCommande']) ? (int)$c['idCommande'] : 0);
                                $dateCommande = isset($c['dateCommande']) ? date('d/m/Y H:i', strtotime($c['dateCommande'])) : '—';
                            ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($articleName); ?></strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-info"><?php echo (int)(isset($c['quantite']) ? $c['quantite'] : 0); ?></span>
                                    </td>
                                    <td><?php echo $dateCommande; ?></td>
                                    <td>
                                        <span class="badge bg-success">
                                            <i class="fas fa-check-circle me-1"></i><?php echo htmlspecialchars(isset($c['statut']) ? ucfirst($c['statut']) : ''); ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <form method="post" action="index.php?controleur=commande&action=annuler" style="display:inline;">
                                            <input type="hidden" name="id" value="<?php echo $cmdId; ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                    onclick="return confirm('Êtes-vous sûr de vouloir annuler cette commande ?');">
                                                <i class="fas fa-times me-1"></i>Annuler
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Historique -->
    <div class="card border-secondary">
        <div class="card-header bg-secondary text-white">
            <h4 class="mb-0">
                <i class="fas fa-history me-2"></i>Historique des réservations
                <span class="badge bg-light text-secondary ms-2"><?php echo count($historique); ?></span>
            </h4>
        </div>
        <div class="card-body">
            <?php if (empty($historique)): ?>
                <div class="text-center text-muted py-4">
                    <i class="fas fa-archive fa-3x mb-3"></i>
                    <p class="mb-0">Aucun historique</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th><i class="fas fa-utensils me-1"></i>Article</th>
                                <th><i class="fas fa-sort-numeric-up me-1"></i>Quantité</th>
                                <th><i class="fas fa-calendar me-1"></i>Date de réservation</th>
                                <th><i class="fas fa-info-circle me-1"></i>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($historique as $c):
                                $articleName = isset($c['nomArticle']) ? $c['nomArticle'] : '—';
                                $dateCommande = isset($c['dateCommande']) ? date('d/m/Y H:i', strtotime($c['dateCommande'])) : '—';
                                $statut = isset($c['statut']) ? $c['statut'] : '';
                                
                                // Badge selon le statut
                                $badgeClass = 'bg-secondary';
                                $icon = 'fa-info-circle';
                                if ($statut === 'récupérée') {
                                    $badgeClass = 'bg-success';
                                    $icon = 'fa-check-circle';
                                } elseif ($statut === 'annulée') {
                                    $badgeClass = 'bg-danger';
                                    $icon = 'fa-times-circle';
                                }
                            ?>
                                <tr class="table-secondary">
                                    <td><?php echo htmlspecialchars($articleName); ?></td>
                                    <td>
                                        <span class="badge bg-light text-dark"><?php echo (int)(isset($c['quantite']) ? $c['quantite'] : 0); ?></span>
                                    </td>
                                    <td><?php echo $dateCommande; ?></td>
                                    <td>
                                        <span class="badge <?php echo $badgeClass; ?>">
                                            <i class="fas <?php echo $icon; ?> me-1"></i><?php echo htmlspecialchars(ucfirst($statut)); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="mt-4 text-center">
        <a href="index.php?controleur=user&action=home" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Retour à l'accueil
        </a>
        <a href="index.php?controleur=Article&action=lister" class="btn btn-primary">
            <i class="fas fa-plus-circle me-2"></i>Nouvelle réservation
        </a>
    </div>
</div>
