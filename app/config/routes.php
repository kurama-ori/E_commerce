<?php
use App\Models\ProduitModel;
use App\Controllers\AdminController;

require_once __DIR__ . '/../Models/ProduitModel.php';
require_once __DIR__ . '/../Controllers/AdminController.php';

Flight::route('/', function () {
    Flight::render('home', ['titre' => 'Accueil']);
});

Flight::route('/produit/@id:[0-9]+', function ($id) {
    $model = new ProduitModel(Flight::db());
    $produit = $model->fiche_produit($id);
    if (!$produit) {
        Flight::notFound();
        return;
    }
    Flight::render('single-product', [
        'produit' => $produit
    ]);
});
Flight::route('GET /admin/produits', [
    'App\Controllers\AdminController',
    'produits'
]);
Flight::route('GET /admin/produits/ajout', [
    'App\Controllers\AdminController',
    'ajoutForm'
]);
Flight::route('POST /admin/produits/ajout', [
    'App\Controllers\AdminController',
    'ajout'
]);