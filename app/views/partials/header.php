<header class="site-header">
    <div class="container">
        <a class="logo" href="/">E-Shop</a>
        <nav>
            <a href="/">Accueil</a>
            <a href="/produits">Produits</a>
            <?php if (!empty($_SESSION['user'])): ?>
                <a href="/admin">Backoffice</a>
                <a href="/logout">Déconnexion</a>
            <?php else: ?>
                <a href="/login">Connexion</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
