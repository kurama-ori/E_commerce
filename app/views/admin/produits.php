<h1>Gestion des produits</h1>
<a class="btn" href="/admin/produits/nouveau">+ Nouveau produit</a>
<table class="table">
    <thead><tr><th>#</th><th>Photo</th><th>Nom</th><th>Catégorie</th><th>Prix</th><th>Stock</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($produits as $p): ?>
        <tr>
            <td><?= $p['id'] ?></td>
            <td><?php if ($p['photo']): ?><img src="/uploads/<?= htmlspecialchars($p['photo']) ?>" width="50"><?php endif; ?></td>
            <td><?= htmlspecialchars($p['nom']) ?></td>
            <td><?= htmlspecialchars($p['categorie'] ?? '') ?></td>
            <td><?= number_format($p['prix'], 2, ',', ' ') ?></td>
            <td><?= (int) $p['stock'] ?></td>
            <td>
                <a href="/admin/produits/<?= $p['id'] ?>/modifier">Modifier</a>
                <form method="post" action="/admin/produits/<?= $p['id'] ?>/supprimer" style="display:inline"
                      onsubmit="return confirm('Supprimer ce produit ?')">
                    <button type="submit">Supprimer</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
