<?php
// Prevent double-rendering if this view is accidentally included twice in one request.
if (!empty($GLOBALS['__rendered_dispo_list'])) {
    return;
}
$GLOBALS['__rendered_dispo_list'] = true;
?>

<div class="container mt-5">
    <h2>Liste des disponibilités</h2>

    <div class="mb-3">
        <a href="index.php?controleur=ArticleDisponible&action=planifier" class="btn btn-success">+ Ajouter disponibilité</a>
    </div>

    <?php if (!empty($dispos)): ?>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Article</th>
                    <th>Début</th>
                    <th>Fin</th>
                    <th>Quantité max</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($dispos as $d): ?>
                    <?php
                        $id = isset($d['id']) ? $d['id'] : '';
                        $articleId = isset($d['article_id']) ? $d['article_id'] : '';
                        $nom = isset($d['nom']) ? $d['nom'] : (isset($d['nomArticle']) ? $d['nomArticle'] : '');
                        $dateDebut = isset($d['dateheureDebut']) ? $d['dateheureDebut'] : '';
                        $dateFin = isset($d['dateheureFin']) ? $d['dateheureFin'] : '';
                        $quantiteMax = isset($d['quantiteMax']) ? $d['quantiteMax'] : '';
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($nom); ?></td>
                        <td><?php echo htmlspecialchars($dateDebut); ?></td>
                        <td><?php echo htmlspecialchars($dateFin); ?></td>
                        <td><?php echo htmlspecialchars($quantiteMax); ?></td>
                        <td>
                            <a href="index.php?controleur=ArticleDisponible&action=supprimer&id=<?php echo urlencode($id); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer cette disponibilité ?')">Supprimer</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-info">Aucune disponibilité pour le moment.</div>
    <?php endif; ?>
</div>
