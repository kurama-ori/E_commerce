<section class="hero">
    <h1>Bienvenue sur E-Shop</h1>
    <p>Découvrez nos derniers produits.</p>
    <a class="btn" href="/produits">Voir le catalogue</a>
</section>

<h2>Nouveautés</h2>
<div class="grid">
    <?php foreach ($derniers as $p): ?>
        <article class="card">
            <?php if ($p['photo']): ?>
                <img src="/uploads/<?= htmlspecialchars($p['photo']) ?>" alt="<?= htmlspecialchars($p['nom']) ?>">
            <?php endif; ?>
            <h3><?= htmlspecialchars($p['nom']) ?></h3>
            <p class="prix"><?= number_format($p['prix'], 2, ',', ' ') ?> Ar</p>
            <a class="btn" href="/produits/<?= $p['id'] ?>">Voir</a>
        </article>
    <?php endforeach; ?>
</div>
