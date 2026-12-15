<a href="/produits">&larr; Retour</a>
<div class="fiche">
    <?php if ($produit['photo']): ?>
        <img src="/uploads/<?= htmlspecialchars($produit['photo']) ?>" alt="<?= htmlspecialchars($produit['nom']) ?>">
    <?php endif; ?>
    <div>
        <h1><?= htmlspecialchars($produit['nom']) ?></h1>
        <small><?= htmlspecialchars($produit['categorie'] ?? '') ?></small>
        <p class="prix"><?= number_format($produit['prix'], 2, ',', ' ') ?> Ar</p>
        <p><?= nl2br(htmlspecialchars($produit['description'])) ?></p>
        <p>Stock : <?= (int) $produit['stock'] ?></p>
    </div>
</div>
