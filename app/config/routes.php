<?php
// Accueil

use App\Models\ProduitModel;

Flight::route('/', function() {

    $cats = [];
    Flight::render('partials/header', ['categories' => $cats], 'header');
    Flight::render('partials/footer', [], 'footer');
    Flight::render('home', [], 'contenu');
    Flight::render('layout', ['titre' => 'Accueil']);
});

Flight::route('/produit/@id:[0-9]+', function ($id) {

    require_once __DIR__ . '/../Models/ProduitModel.php';

    $model = new ProduitModel(Flight::db());
    $produit = $model->fiche_produit($id);

    if (!$produit) {
        Flight::notFound();
        return;
    }

    Flight::render('single-product', ['produit' => $produit]);
});