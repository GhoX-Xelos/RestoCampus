<?php
// Définir le fuseau horaire
date_default_timezone_set('Europe/Paris');

// Variables attendues : $commandes (array)
// Séparer les commandes en cours et calculer les statistiques par article
$commandesEnCours = [];
$historique = [];
$statsParArticle = [];

foreach ($commandes as $c) {
    $statut = isset($c['statut']) ? $c['statut'] : '';
    $nomArticle = isset($c['nomArticle']) ? $c['nomArticle'] : 'Article inconnu';
    $quantite = isset($c['quantite']) ? (int)$c['quantite'] : 1;
    
    // Séparer les commandes
    if ($statut === 'réservée') {
        $commandesEnCours[] = $c;
    } else {
        $historique[] = $c;
    }
    
    // Calculer les stats par article
    if (!isset($statsParArticle[$nomArticle])) {
        $statsParArticle[$nomArticle] = [
            'total' => 0,
            'en_cours' => 0,
            'recuperees' => 0,
            'annulees' => 0
        ];
    }
    
    $statsParArticle[$nomArticle]['total'] += $quantite;
    
    if ($statut === 'réservée') {
        $statsParArticle[$nomArticle]['en_cours'] += $quantite;
    } elseif ($statut === 'récupérée') {
        $statsParArticle[$nomArticle]['recuperees'] += $quantite;
    } elseif ($statut === 'annulée') {
        $statsParArticle[$nomArticle]['annulees'] += $quantite;
    }
}

// Trier les articles par nombre total de réservations (décroissant)
arsort($statsParArticle);
?>

<div class="container mt-4">
    <h2 class="mb-4">
        <i class="fas fa-users-cog me-2"></i>Gestion des commandes - Toutes les réservations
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

    <!-- Statistiques -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-primary">
                <div class="card-body text-center">
                    <h5 class="card-title text-primary"><?php echo count($commandesEnCours); ?></h5>
                    <p class="card-text">Commandes en cours</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-info">
                <div class="card-body text-center">
                    <h5 class="card-title text-info"><?php echo count($historique); ?></h5>
                    <p class="card-text">Historique</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-success">
                <div class="card-body text-center">
                    <?php 
                    $recuperees = array_filter($historique, function($c) { 
                        return isset($c['statut']) && $c['statut'] === 'récupérée'; 
                    });
                    ?>
                    <h5 class="card-title text-success"><?php echo count($recuperees); ?></h5>
                    <p class="card-text">Récupérées</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-warning">
                <div class="card-body text-center">
                    <?php 
                    $annulees = array_filter($historique, function($c) { 
                        return isset($c['statut']) && $c['statut'] === 'annulée'; 
                    });
                    ?>
                    <h5 class="card-title text-warning"><?php echo count($annulees); ?></h5>
                    <p class="card-text">Annulées</p>
                </div>
            </div>
        </div>
    </div>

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
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th><i class="fas fa-user me-1"></i>Étudiant</th>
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
                                $etudiant = (isset($c['prenomUtilisateur']) ? $c['prenomUtilisateur'] : '') . ' ' . 
                                           (isset($c['nomUtilisateur']) ? $c['nomUtilisateur'] : '') . 
                                           ' (' . (isset($c['loginUtilisateur']) ? $c['loginUtilisateur'] : '') . ')';
                            ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars(trim($etudiant)); ?></strong>
                                    </td>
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
                                        <div class="btn-group" role="group">
                                            <button type="button" class="btn btn-sm btn-outline-success" 
                                                    onclick="marquerRecuperee(<?php echo $cmdId; ?>)"
                                                    title="Marquer comme récupérée">
                                                <i class="fas fa-check"></i>
                                            </button>
                                            <form method="post" action="index.php?controleur=commande&action=annuler" style="display:inline;">
                                                <input type="hidden" name="id" value="<?php echo $cmdId; ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                        onclick="return confirm('Êtes-vous sûr de vouloir annuler cette commande ?');"
                                                        title="Annuler la commande">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Statistiques par Article -->
    <div class="card border-info">
        <div class="card-header bg-info text-white">
            <h4 class="mb-0">
                <i class="fas fa-chart-pie me-2"></i>Statistiques par Article
                <span class="badge bg-light text-info ms-2"><?php echo count($statsParArticle); ?> articles</span>
            </h4>
        </div>
        <div class="card-body">
            <?php if (empty($statsParArticle)): ?>
                <div class="text-center text-muted py-4">
                    <i class="fas fa-chart-line fa-3x mb-3"></i>
                    <p class="mb-0">Aucune statistique disponible</p>
                </div>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($statsParArticle as $article => $stats): ?>
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card border-light h-100">
                                <div class="card-header bg-light">
                                    <h6 class="card-title mb-0">
                                        <i class="fas fa-utensils me-2"></i>
                                        <?php echo htmlspecialchars($article); ?>
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="row text-center">
                                        <div class="col-6">
                                            <div class="border-end">
                                                <h5 class="text-primary mb-1"><?php echo $stats['total']; ?></h5>
                                                <small class="text-muted">Total</small>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <h5 class="text-warning mb-1"><?php echo $stats['en_cours']; ?></h5>
                                            <small class="text-muted">En cours</small>
                                        </div>
                                    </div>
                                    <hr class="my-3">
                                    <div class="row text-center">
                                        <div class="col-6">
                                            <div class="border-end">
                                                <span class="badge bg-success fs-6"><?php echo $stats['recuperees']; ?></span>
                                                <br><small class="text-muted">Récupérées</small>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <span class="badge bg-danger fs-6"><?php echo $stats['annulees']; ?></span>
                                            <br><small class="text-muted">Annulées</small>
                                        </div>
                                    </div>
                                    
                                    <!-- Barre de progression -->
                                    <?php if ($stats['total'] > 0): ?>
                                        <?php 
                                        $pourcentageRecuperees = ($stats['recuperees'] / $stats['total']) * 100;
                                        $pourcentageEnCours = ($stats['en_cours'] / $stats['total']) * 100;
                                        $pourcentageAnnulees = ($stats['annulees'] / $stats['total']) * 100;
                                        ?>
                                        <div class="mt-3">
                                            <div class="progress" style="height: 8px;">
                                                <div class="progress-bar bg-success" role="progressbar" 
                                                     style="width: <?php echo $pourcentageRecuperees; ?>%" 
                                                     title="<?php echo round($pourcentageRecuperees, 1); ?>% récupérées"></div>
                                                <div class="progress-bar bg-warning" role="progressbar" 
                                                     style="width: <?php echo $pourcentageEnCours; ?>%" 
                                                     title="<?php echo round($pourcentageEnCours, 1); ?>% en cours"></div>
                                                <div class="progress-bar bg-danger" role="progressbar" 
                                                     style="width: <?php echo $pourcentageAnnulees; ?>%" 
                                                     title="<?php echo round($pourcentageAnnulees, 1); ?>% annulées"></div>
                                            </div>
                                            <div class="text-center mt-2">
                                                <small class="text-muted">
                                                    Taux de succès: <strong><?php echo round($pourcentageRecuperees, 1); ?>%</strong>
                                                </small>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <!-- Résumé global -->
                <?php 
                // Alternative à array_column pour PHP < 5.5
                $totalGlobal = 0;
                $totalRecuperees = 0;
                $totalEnCours = 0;
                $totalAnnulees = 0;
                foreach ($statsParArticle as $stats) {
                    $totalGlobal += $stats['total'];
                    $totalRecuperees += $stats['recuperees'];
                    $totalEnCours += $stats['en_cours'];
                    $totalAnnulees += $stats['annulees'];
                }
                ?>
                <div class="card border-primary mt-4">
                    <div class="card-header bg-primary text-white">
                        <h6 class="mb-0">
                            <i class="fas fa-chart-bar me-2"></i>Résumé Global
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-3">
                                <h4 class="text-primary"><?php echo $totalGlobal; ?></h4>
                                <small class="text-muted">Total réservations</small>
                            </div>
                            <div class="col-3">
                                <h4 class="text-success"><?php echo $totalRecuperees; ?></h4>
                                <small class="text-muted">Récupérées</small>
                            </div>
                            <div class="col-3">
                                <h4 class="text-warning"><?php echo $totalEnCours; ?></h4>
                                <small class="text-muted">En cours</small>
                            </div>
                            <div class="col-3">
                                <h4 class="text-danger"><?php echo $totalAnnulees; ?></h4>
                                <small class="text-muted">Annulées</small>
                            </div>
                        </div>
                        <?php if ($totalGlobal > 0): ?>
                            <div class="mt-3">
                                <div class="text-center">
                                    <strong>Taux de succès global: 
                                        <span class="text-success"><?php echo round(($totalRecuperees / $totalGlobal) * 100, 1); ?>%</span>
                                    </strong>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="mt-4 text-center">
        <a href="index.php?controleur=user&action=home" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Retour à l'accueil
        </a>
        <a href="index.php?controleur=ArticleDisponible&action=lister" class="btn btn-primary">
            <i class="fas fa-calendar-check me-2"></i>Gérer les disponibilités
        </a>
    </div>
</div>

<script>
function marquerRecuperee(commandeId) {
    if (confirm('Marquer cette commande comme récupérée ?')) {
        // Créer un formulaire pour envoyer la requête
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = 'index.php?controleur=commande&action=marquer_recuperee';
        
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'id';
        input.value = commandeId;
        
        form.appendChild(input);
        document.body.appendChild(form);
        form.submit();
    }
}
</script>