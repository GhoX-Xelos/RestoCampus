<div class="container mt-5">
    <h2>Ajouter un article</h2>

    <form method="post" action="index.php?controleur=article&action=ajouter">
        <div class="mb-3">
            <label for="nom" class="form-label">Nom</label>
            <input type="text" class="form-control" id="nom" name="nom" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" rows="4"></textarea>
        </div>

        <button type="submit" class="btn btn-success">Enregistrer</button>
        <a href="index.php?controleur=article&action=lister" class="btn btn-secondary">Annuler</a>
    </form>
</div>
