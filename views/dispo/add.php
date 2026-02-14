<div class="container mt-5">
    <h2>Ajouter une disponibilité</h2>

    <form method="post" action="index.php?controleur=ArticleDisponible&action=ajouter">

        <?php if (!empty($articles)): ?>
            <div class="mb-3">
                <label for="article_id" class="form-label">Article</label>
                <select id="article_id" name="article_id" class="form-select" required>
                    <option value="">-- Choisir un article --</option>
                    <?php foreach ($articles as $a): ?>
                        <?php $aid = isset($a['id']) ? $a['id'] : (isset($a['idArticle']) ? $a['idArticle'] : ''); ?>
                        <?php $label = isset($a['nom']) ? $a['nom'] : (isset($a['nomArticle']) ? $a['nomArticle'] : $aid); ?>
                        <option value="<?php echo htmlspecialchars($aid); ?>"><?php echo htmlspecialchars($label); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php else: ?>
            <div class="mb-3">
                <label for="article_id" class="form-label">ID de l'article</label>
                <input type="number" id="article_id" name="article_id" class="form-control" required>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="mb-3 col-md-4">
                <label for="dateheureDebut" class="form-label">Début (date & heure)</label>
                <input type="datetime-local" id="dateheureDebut" name="dateheureDebut" class="form-control">
            </div>
            <div class="mb-3 col-md-4">
                <label for="dateheureFin" class="form-label">Fin (date & heure)</label>
                <input type="datetime-local" id="dateheureFin" name="dateheureFin" class="form-control">
            </div>
            <div class="mb-3 col-md-4">
                <label for="quantiteMax" class="form-label">Quantité max</label>
                <input type="number" id="quantiteMax" name="quantiteMax" class="form-control" min="0">
            </div>
        </div>

        <button type="submit" class="btn btn-success">Enregistrer</button>
        <a href="index.php?controleur=ArticleDisponible&action=lister" class="btn btn-secondary">Annuler</a>
    </form>
</div>
