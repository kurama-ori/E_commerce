<?php
namespace app\Controllers;

use app\Models\CategorieModel;
use app\Models\ProduitModel;
use Flight;

class ProduitController
{
    public function liste(): void
    {
        $cat = Flight::request()->query['categorie'] ?? null;
        $cat = $cat ? (int) $cat : null;
        Flight::render('produits', [
            'produits'   => ProduitModel::all($cat),
            'categories' => CategorieModel::all(),
            'catActive'  => $cat,
        ], 'content');
        Flight::render('layout', ['titre' => 'Produits']);
    }

    public function fiche(int $id): void
    {
        $produit = ProduitModel::find($id);
        if (!$produit) {
            Flight::halt(404, 'Produit introuvable');
        }
        Flight::render('fiche', ['produit' => $produit], 'content');
        Flight::render('layout', ['titre' => $produit['nom']]);
    }
}
