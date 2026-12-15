<h1>Nos produits</h1>

<div class="filtres">
    <a href="/produits" class="<?= $catActive ? '' : 'actif' ?>">Tous</a>
    <?php foreach ($categories as $c): ?>
        <a href="/produits?categorie=<?= $c['id'] ?>" class="<?= $catActive == $c['id'] ? 'actif' : '' ?>">
            <?= htmlspecialchars($c['nom']) ?>
        </a>
    <?php endforeach; ?>
</div>

<div class="grid">
    <?php foreach ($produits as $p): ?>
        <article class="card">
            <?php if ($p['photo']): ?>
                <img src="/uploads/<?= htmlspecialchars($p['photo']) ?>" alt="<?= htmlspecialchars($p['nom']) ?>">
            <?php endif; ?>
            <h3><?= htmlspecialchars($p['nom']) ?></h3>
            <small><?= htmlspecialchars($p['categorie'] ?? '') ?></small>
            <p class="prix"><?= number_format($p['prix'], 2, ',', ' ') ?> Ar</p>
            <a class="btn" href="/produits/<?= $p['id'] ?>">Voir</a>
        </article>
    <?php endforeach; ?>
    <?php if (!$produits): ?><p>Aucun produit.</p><?php endif; ?>
</div>
