<h1>Connexion</h1>
<?php if ($erreur): ?><p class="erreur"><?= htmlspecialchars($erreur) ?></p><?php endif; ?>
<form method="post" action="/login" class="form">
    <label>Email <input type="email" name="email" required></label>
    <label>Mot de passe <input type="password" name="password" required></label>
    <button class="btn" type="submit">Se connecter</button>
</form>
