<div class="container mt-5">
    <h2>Modifier l’article</h2>

    <?php if (!empty($article)): ?>
        <form method="post" action="index.php?controleur=article&action=modifier">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars(isset($article['id']) ? $article['id'] : ''); ?>">

            <div class="mb-3">
                <label for="nom" class="form-label">Nom</label>
                <input type="text" class="form-control" id="nom" name="nom" 
                       value="<?php echo htmlspecialchars(isset($article['nom']) ? $article['nom'] : ''); ?>" required>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="4"><?php echo htmlspecialchars(isset($article['description']) ? $article['description'] : ''); ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Mettre à jour</button>
            <a href="index.php?controleur=article&action=lister" class="btn btn-secondary">Annuler</a>
        </form>
    <?php else: ?>
        <div class="alert alert-danger">Article introuvable.</div>
    <?php endif; ?>
</div>
