<?php

namespace App\Controllers;

use App\Models\ProduitModel;
use Flight;

class AdminController {
    public static function produits() {
        $model = new ProduitModel(Flight::db());
        $produits = $model->listeProduits();

        Flight::render('admin/produits', ['produits' => $produits], 'contenu');
        Flight::render('admin/layout', ['titre' => 'Gestion des produits']);
    }
    public static function ajoutForm() {
        $model = new ProduitModel(Flight::db());
        $categories = $model->listeCategories();

        Flight::render('admin/produit_form', ['categories' => $categories], 'contenu');
        Flight::render('admin/layout', ['titre' => 'Ajouter un produit']);
    }
    public static function ajout() {
        $d = Flight::request()->data;
        $photo = null;

        // Récupérer la photo
        if (!empty($_FILES['photo']['name'])) {
            $nomPhoto = time() . '_' . $_FILES['photo']['name'];
            $destination = __DIR__ . '/../../public/uploads/' . $nomPhoto;
            move_uploaded_file($_FILES['photo']['tmp_name'], $destination);
            $photo = $nomPhoto;
        }
        $model = new ProduitModel(Flight::db());
        $model->ajouterProduit([ 'nom' => $d->nom, 'prix' => $d->prix, 'description' => $d->description, 'note' => $d->note, 'categorie_id' => $d->categorie_id, 'photo' => $photo ]);
        Flight::redirect('/admin/produits');
    }
}