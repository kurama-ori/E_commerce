<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titre) ?></title>
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a href="/admin/produits" class="navbar-brand">
                Administration
            </a>

            <a href="/" class="btn btn-outline-light">
                Voir la boutique
            </a>
        </div>
    </nav>
    <main class="container py-5">
        <h2 class="mb-4">
            <?= htmlspecialchars($titre) ?>
        </h2>
        <?= $contenu ?>
    </main>
    <script src="/assets/js/jquery-2.1.0.min.js"></script>
    <script src="/assets/js/bootstrap.min.js"></script>
</body>
</html>
