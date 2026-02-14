<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-warning">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">
                        <i class="fas fa-exclamation-triangle me-2"></i>Confirmer l'annulation
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (isset($commande) && $commande): ?>
                        <div class="alert alert-info">
                            <h6 class="alert-heading">Détails de la commande :</h6>
                            <p class="mb-1"><strong>Article :</strong> <?php echo htmlspecialchars($commande['nomArticle'] ?? 'Article'); ?></p>
                            <p class="mb-1"><strong>Quantité :</strong> <?php echo (int)($commande['quantite'] ?? 1); ?></p>
                            <p class="mb-0"><strong>Date :</strong> <?php echo isset($commande['dateCommande']) ? date('d/m/Y H:i', strtotime($commande['dateCommande'])) : 'Non définie'; ?></p>
                        </div>
                        
                        <div class="alert alert-warning">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Attention :</strong> Cette action annulera définitivement votre réservation. 
                            Le stock sera automatiquement remis disponible pour les autres étudiants.
                        </div>

                        <form method="post" action="index.php?controleur=commande&action=annuler&id=<?php echo urlencode($commande['id'] ?? ''); ?>">
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="index.php?controleur=commande&action=mesCommandes" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-1"></i>Retour
                                </a>
                                <button type="submit" class="btn btn-danger">
                                    <i class="fas fa-times me-1"></i>Confirmer l'annulation
                                </button>
                            </div>
                        </form>
                    <?php else: ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            Commande introuvable.
                        </div>
                        <a href="index.php?controleur=commande&action=mesCommandes" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Retour à mes commandes
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>