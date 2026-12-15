
<div class="mb-3">
    <a href="/admin/produits/ajout" class="btn btn-primary">
        + Ajouter un produit
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-striped align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Prix</th>
                        <th>Catégorie</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($produits as $p): ?>

                        <tr>
                            <td><?= htmlspecialchars((string)$p['id']) ?></td>

                            <td><?= htmlspecialchars($p['nom']) ?></td>

                            <td>
                                <?= number_format($p['prix'], 0, ',', ' ') ?> Ar
                            </td>

                            <td>
                                <?= htmlspecialchars($p['categorie'] ?? 'Sans catégorie') ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                    <?php if (empty($produits)): ?>
                        <tr>
                            <td colspan="4" class="text-center">
                                Aucun produit enregistré.
                            </td>
                        </tr>
                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>
</div>
