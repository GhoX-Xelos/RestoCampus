<div class="container mt-5">
    <h2>Planifier des disponibilités</h2>

    <?php if (isset($message)): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            <?php echo htmlspecialchars($message); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-calendar-plus me-2"></i>Nouvelle disponibilité
                    </h5>
                </div>
                <div class="card-body">
                    <form method="post" action="index.php?controleur=ArticleDisponible&action=planifier">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="heure_debut" class="form-label">
                                        <i class="fas fa-play me-1"></i>Heure de début
                                    </label>
                                    <input type="datetime-local" id="heure_debut" name="heure_debut" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="heure_fin" class="form-label">
                                        <i class="fas fa-stop me-1"></i>Heure de fin
                                    </label>
                                    <input type="datetime-local" id="heure_fin" name="heure_fin" class="form-control" required>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="quantite" class="form-label">
                                <i class="fas fa-users me-1"></i>Quantité maximale
                            </label>
                            <input type="number" id="quantite" name="quantite" class="form-control" min="1" max="100" required>
                            <div class="form-text">Nombre maximum de réservations pour ce créneau</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-utensils me-1"></i>Articles concernés
                            </label>
                            <?php if (!empty($articles)): ?>
                                <div class="row">
                                    <?php foreach ($articles as $article): ?>
                                        <div class="col-md-6 col-lg-4 mb-2">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="articles[]" 
                                                       value="<?php echo htmlspecialchars($article['idArticle']); ?>" 
                                                       id="article_<?php echo htmlspecialchars($article['idArticle']); ?>">
                                                <label class="form-check-label" for="article_<?php echo htmlspecialchars($article['idArticle']); ?>">
                                                    <?php echo htmlspecialchars($article['nom']); ?>
                                                </label>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-warning">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    Aucun article disponible. Veuillez d'abord créer des articles.
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="index.php?controleur=ArticleDisponible&action=lister" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-1"></i>Retour à la liste
                            </a>
                            <?php if (!empty($articles)): ?>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i>Enregistrer les disponibilités
                                </button>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-info">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>Aide
                    </h6>
                </div>
                <div class="card-body">
                    <h6>Comment ça marche ?</h6>
                    <ul class="small">
                        <li>Définissez une période (début/fin)</li>
                        <li>Indiquez le nombre maximum de réservations</li>
                        <li>Sélectionnez les articles concernés</li>
                        <li>Une disponibilité sera créée pour chaque article sélectionné</li>
                    </ul>

                    <hr>

                    <h6>Conseils</h6>
                    <ul class="small text-muted">
                        <li>Créneaux recommandés : 7h30-10h00</li>
                        <li>Planifiez à l'avance pour les étudiants</li>
                        <li>Ajustez les quantités selon la demande</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Définir des valeurs par défaut pour les heures
    const maintenant = new Date();
    const demain = new Date(maintenant);
    demain.setDate(demain.getDate() + 1);
    
    const heureDebut = new Date(demain);
    heureDebut.setHours(7, 30, 0, 0);
    
    const heureFin = new Date(demain);
    heureFin.setHours(10, 0, 0, 0);
    
    function formatDateTime(date) {
        return date.toISOString().slice(0, 16);
    }
    
    document.getElementById('heure_debut').value = formatDateTime(heureDebut);
    document.getElementById('heure_fin').value = formatDateTime(heureFin);
    document.getElementById('quantite').value = 10;
});
</script>