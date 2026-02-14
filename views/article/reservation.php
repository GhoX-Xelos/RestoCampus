<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-shopping-cart me-2"></i>Réservation de repas</h2>
                <div class="text-muted">
                    <i class="fas fa-clock me-1"></i>Créneaux de réservation : 7h30 - 10h00
                </div>
            </div>
        </div>
    </div>

    <?php
    date_default_timezone_set('Europe/Paris');
    $currentTime = date('H:i');
    $isReservationOpen = ($currentTime >= '07:30' && $currentTime <= '23:59');
    ?>

    <?php if (!$isReservationOpen): ?>
        <div class="alert alert-warning" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>Attention !</strong> Les réservations sont ouvertes uniquement de 7h30 à 10h00.
            <br><small>Heure actuelle : <?php echo $currentTime; ?></small>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['success']) && $_GET['success'] == '1'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            <strong>Commande validée !</strong> Votre réservation a été enregistrée avec succès.
            <div class="mt-2">
                <a href="index.php?controleur=Commande&action=mesCommandes" class="btn btn-sm btn-outline-success">
                    <i class="fas fa-list me-1"></i>Voir mes commandes
                </a>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            <strong>Erreur !</strong> 
            <?php if ($_GET['error'] == 'selection'): ?>
                Veuillez sélectionner un repas avant de valider.
            <?php elseif ($_GET['error'] == 'creation'): ?>
                Impossible de créer la réservation. Veuillez réessayer.
            <?php elseif ($_GET['error'] == 'commande_existante'): ?>
                Vous avez déjà une commande en cours. Vous devez l'annuler avant de pouvoir en faire une nouvelle.
                <div class="mt-2">
                    <a href="index.php?controleur=Commande&action=mesCommandes" class="btn btn-sm btn-outline-danger">
                        <i class="fas fa-list me-1"></i>Gérer mes commandes
                    </a>
                </div>
            <?php else: ?>
                Une erreur est survenue lors de la réservation.
            <?php endif; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($aDejaCommande) && $aDejaCommande): ?>
        <div class="alert alert-warning" role="alert">
            <h5 class="alert-heading">
                <i class="fas fa-lock me-2"></i>Réservation bloquée
            </h5>
            <p class="mb-2">
                Vous avez déjà une commande en cours : <strong><?php echo htmlspecialchars(isset($commandeEnCours['nomArticle']) ? $commandeEnCours['nomArticle'] : 'Commande'); ?></strong>
            </p>
            <p class="mb-0">
                Pour faire une nouvelle réservation, vous devez d'abord annuler votre commande actuelle.
            </p>
            <hr>
            <div class="mb-0">
                <a href="index.php?controleur=Commande&action=mesCommandes" class="btn btn-warning btn-sm">
                    <i class="fas fa-edit me-1"></i>Gérer mes commandes
                </a>
            </div>
        </div>
    <?php endif; ?>

    <form method="post" action="index.php?controleur=Article&action=reserver" id="reservationForm">
        <div class="row">
            <?php if (!empty($articlesDisponibles)): ?>
                <?php foreach ($articlesDisponibles as $article): ?>
                    <?php 
                    // Ne pas afficher les articles sans stock disponible
                    if (isset($article['quantiteMax']) && $article['quantiteMax'] <= 0) {
                        continue;
                    }
                    ?>
                    <div class="col-lg-6 col-xl-4 mb-4">
                        <div class="card h-100 <?php echo $isReservationOpen ? 'border-success' : 'border-muted'; ?>">
                            <div class="card-header bg-light">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-utensils me-2"></i>
                                    <?php echo htmlspecialchars(isset($article['nom']) ? $article['nom'] : 'Article sans nom'); ?>
                                </h5>
                            </div>
                            <div class="card-body">
                                <p class="card-text">
                                    <?php echo htmlspecialchars(isset($article['description']) ? $article['description'] : 'Pas de description'); ?>
                                </p>
                                
                                <div class="mb-3">
                                    <small class="text-muted">
                                        <i class="fas fa-calendar me-1"></i>
                                        Disponible du <?php echo date('d/m/Y H:i', strtotime($article['dateheureDebut'])); ?>
                                        au <?php echo date('d/m/Y H:i', strtotime($article['dateheureFin'])); ?>
                                    </small>
                                </div>

                                <div class="mb-3">
                                    <?php 
                                    $quantiteRestante = isset($article['quantiteMax']) ? (int)$article['quantiteMax'] : 0;
                                    $badgeClass = 'bg-info';
                                    if ($quantiteRestante <= 2) {
                                        $badgeClass = 'bg-warning text-dark';
                                    }
                                    if ($quantiteRestante == 0) {
                                        $badgeClass = 'bg-danger';
                                    }
                                    ?>
                                    <span class="badge <?php echo $badgeClass; ?>">
                                        <i class="fas fa-users me-1"></i>
                                        Stock restant : <?php echo $quantiteRestante; ?>
                                    </span>
                                </div>

                                <?php if ($isReservationOpen && (!isset($aDejaCommande) || !$aDejaCommande)): ?>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" 
                                               name="article_selectionne" 
                                               value="<?php echo $article['id']; ?>" 
                                               id="article_<?php echo $article['id']; ?>">
                                        <label class="form-check-label" for="article_<?php echo $article['id']; ?>">
                                            <strong>Je souhaite réserver ce repas</strong>
                                        </label>
                                    </div>
                                <?php elseif (isset($aDejaCommande) && $aDejaCommande): ?>
                                    <div class="text-muted">
                                        <i class="fas fa-ban me-1"></i>
                                        Réservation bloquée (commande en cours)
                                    </div>
                                <?php else: ?>
                                    <div class="text-muted">
                                        <i class="fas fa-lock me-1"></i>
                                        Réservation fermée
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        <i class="fas fa-info-circle me-2"></i>
                        Aucun repas disponible à la réservation pour le moment.
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <?php if ($isReservationOpen && !empty($articlesDisponibles) && (!isset($aDejaCommande) || !$aDejaCommande)): ?>
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card border-primary">
                        <div class="card-body">
                            <h5 class="card-title text-primary">
                                <i class="fas fa-check-circle me-2"></i>Confirmer ma réservation
                            </h5>
                            <p class="card-text">
                                Vérifiez votre sélection et cliquez sur "Réserver" pour confirmer votre choix.
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Vous pourrez consulter vos réservations dans "Mes Commandes"
                                </small>
                                <div>
                                    <button type="button" class="btn btn-outline-secondary me-2" onclick="window.history.back();">
                                        <i class="fas fa-arrow-left me-1"></i>Retour
                                    </button>
                                    <button type="submit" class="btn btn-primary" id="btnReserver">
                                        <i class="fas fa-check me-1"></i>Réserver le repas sélectionné
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const radioButtons = document.querySelectorAll('input[name="article_selectionne"]');
    const btnReserver = document.getElementById('btnReserver');
    
    function updateReserverButton() {
        const selectedRadio = document.querySelector('input[name="article_selectionne"]:checked');
        if (btnReserver) {
            if (selectedRadio) {
                btnReserver.disabled = false;
                btnReserver.innerHTML = '<i class="fas fa-check me-1"></i>Réserver le repas sélectionné';
            } else {
                btnReserver.disabled = true;
                btnReserver.innerHTML = '<i class="fas fa-check me-1"></i>Sélectionnez un repas';
            }
        }
    }
    
    radioButtons.forEach(function(radio) {
        radio.addEventListener('change', updateReserverButton);
    });
    
    // Initial state
    updateReserverButton();
});
</script>