<div class="container mt-5">
    <h2>Liste des articles</h2>

    <div class="mb-3">
        <a href="index.php?controleur=article&action=ajouter" class="btn btn-success">+ Ajouter un article</a>
    </div>

    <?php if (!empty($articles)): ?>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($articles as $a): ?>
                    <tr>
                        <td><?php echo htmlspecialchars(isset($a['nom']) ? $a['nom'] : ''); ?></td>
                        <td><?php echo htmlspecialchars(isset($a['description']) ? $a['description'] : ''); ?></td>
                        <td>
                            <a href="index.php?controleur=article&action=modifier&id=<?php echo urlencode(isset($a['idArticle']) ? $a['idArticle'] : ''); ?>" class="btn btn-primary btn-sm">Modifier</a>
                            <a href="index.php?controleur=article&action=supprimer&id=<?php echo urlencode(isset($a['idArticle']) ? $a['idArticle'] : ''); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer cet article ?')">Supprimer</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-info">Aucun article pour le moment.</div>
    <?php endif; ?>
</div>
