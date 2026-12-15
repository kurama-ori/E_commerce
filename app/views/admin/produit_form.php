
<div class="card shadow-sm">
    <div class="card-body">

        <form action="/admin/produits/ajout" method="POST" enctype="multipart/form-data">

            <div class="mb-3">
                <label class="form-label">Nom du produit</label>
                <input type="text" name="nom" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Prix (Ar)</label>
                <input type="number" name="prix" class="form-control" min="0" step="0.01" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="4"></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Note</label>
                <input type="number" name="note" class="form-control" min="0" max="5" step="0.1">
            </div>

            <div class="mb-3">
                <label class="form-label">Catégorie</label>

                <select name="categorie_id" class="form-select" required>

                    <option value="">Choisir une catégorie</option>

                    <?php foreach ($categories as $c): ?>
                        <option value="<?= $c['id'] ?>">
                            <?= htmlspecialchars($c['nom']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Photo</label>
                <input type="file" name="photo" class="form-control" accept="image/jpeg,image/png,image/webp">
            </div>

            <button type="submit" class="btn btn-success">
                Enregistrer
            </button>

            <a href="/admin/produits" class="btn btn-secondary">
                Annuler
            </a>

        </form>

    </div>
</div>
