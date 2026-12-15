<?php $edit = $produit !== null; ?>
<h1><?= $edit ? 'Modifier le produit' : 'Nouveau produit' ?></h1>
<form method="post" enctype="multipart/form-data" class="form"
      action="<?= $edit ? '/admin/produits/' . $produit['id'] : '/admin/produits' ?>">
    <label>Nom <input type="text" name="nom" required value="<?= htmlspecialchars($produit['nom'] ?? '') ?>"></label>
    <label>Description <textarea name="description" rows="4"><?= htmlspecialchars($produit['description'] ?? '') ?></textarea></label>
    <label>Prix <input type="number" step="0.01" name="prix" required value="<?= $produit['prix'] ?? '' ?>"></label>
    <label>Stock <input type="number" name="stock" value="<?= $produit['stock'] ?? 0 ?>"></label>
    <label>Catégorie
        <select name="categorie_id">
            <option value="">-- Aucune --</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= $c['id'] ?>" <?= ($produit['categorie_id'] ?? null) == $c['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Photo <input type="file" name="photo" accept="image/*"></label>
    <?php if ($edit && $produit['photo']): ?>
        <img src="/uploads/<?= htmlspecialchars($produit['photo']) ?>" width="100">
    <?php endif; ?>
    <button class="btn" type="submit">Enregistrer</button>
</form>
