
<?php
$nom = $produit['nom'];
$description = $produit['description'];
$prix = $produit['prix'];
$stock = $produit['stock'];
$photo = $produit['photo'];
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($nom) ?> - Hexashop</title>

    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/css/font-awesome.css">
    <link rel="stylesheet" href="/assets/css/templatemo-hexashop.css">
    <link rel="stylesheet" href="/assets/css/owl-carousel.css">
    <link rel="stylesheet" href="/assets/css/lightbox.css">
</head>

<body>

<!-- Header -->
<header class="header-area header-sticky">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav class="main-nav">

                    <a href="/" class="logo">
                        <img src="/assets/images/logo.png" alt="Logo">
                    </a>

                    <ul class="nav">
                        <li><a href="/">Accueil</a></li>
                        <li><a href="/produits">Produits</a></li>
                    </ul>

                    <a class="menu-trigger">
                        <span>Menu</span>
                    </a>

                </nav>
            </div>
        </div>
    </div>
</header>

<!-- Titre -->
<div class="page-heading" id="top">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="inner-content">
                    <h2><?= htmlspecialchars($nom) ?></h2>
                    <span>Détails du produit</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Produit -->
<section class="section" id="product">
    <div class="container">
        <div class="row">

            <div class="col-lg-8">
                <div class="left-images">

                    <?php if (!empty($photo)): ?>
                        <img src="/assets/images/<?= htmlspecialchars($photo) ?>" alt="<?= htmlspecialchars($nom) ?>">
                    <?php else: ?>
                        <img src="/assets/images/single-product-01.jpg" alt="<?= htmlspecialchars($nom) ?>">
                    <?php endif; ?>

                </div>
            </div>

            <div class="col-lg-4">
                <div class="right-content">

                    <h4><?= htmlspecialchars($nom) ?></h4>

                    <span class="price">
                        <?= number_format((float)$prix, 0, ',', ' ') ?> Ar
                    </span>

                    <span><?= nl2br(htmlspecialchars($description ?? '')) ?></span>

                    <div class="quote">
                        <i class="fa fa-quote-left"></i>
                        <p>Découvrez notre produit dans notre boutique.</p>
                    </div>

                    <div class="quantity-content">
                        <div class="left-content">
                            <h6>Stock disponible</h6>
                        </div>

                        <div class="right-content">
                            <h6><?= htmlspecialchars((string)$stock) ?> unités</h6>
                        </div>
                    </div>

                    <div class="total">
                        <h4>
                            Prix : <?= number_format((float)$prix, 0, ',', ' ') ?> Ar
                        </h4>

                        <div class="main-border-button">
                            <a href="/">Retour à la boutique</a>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

<!-- Footer -->
<footer>
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="under-footer">
                    <p>Copyright © 2026 Hexashop. Tous droits réservés.</p>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Scripts -->
<script src="/assets/js/jquery-2.1.0.min.js"></script>
<script src="/assets/js/popper.js"></script>
<script src="/assets/js/bootstrap.min.js"></script>
<script src="/assets/js/owl-carousel.js"></script>
<script src="/assets/js/accordions.js"></script>
<script src="/assets/js/datepicker.js"></script>
<script src="/assets/js/scrollreveal.min.js"></script>
<script src="/assets/js/waypoints.min.js"></script>
<script src="/assets/js/jquery.counterup.min.js"></script>
<script src="/assets/js/imgfix.min.js"></script>
<script src="/assets/js/slick.js"></script>
<script src="/assets/js/lightbox.js"></script>
<script src="/assets/js/isotope.js"></script>
<script src="/assets/js/quantity.js"></script>
<script src="/assets/js/custom.js"></script>

</body>
</html>
