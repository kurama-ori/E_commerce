<?php // app/views/layout.php ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($titre ?? 'E-commerce') ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<?= $header ?>
<main class="container">
    <?= $contenu ?>
</main>
<?= $footer ?>
<script src="/assets/js/main.js"></script>
</body>
</html>