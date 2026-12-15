<?php
namespace app\Controllers;

use app\Models\CategorieModel;
use app\Models\ProduitModel;
use Flight;

class AdminController
{
    private function page(string $view, array $data, string $titre): void
    {
        Flight::render($view, $data, 'content');
        Flight::render('layout', ['titre' => $titre]);
    }

    public function dashboard(): void
    {
        $this->page('admin/dashboard', ['nbProduits' => ProduitModel::count()], 'Backoffice');
    }

    public function produits(): void
    {
        $this->page('admin/produits', ['produits' => ProduitModel::all()], 'Gestion des produits');
    }

    public function create(): void
    {
        $this->page('admin/produit_form', [
            'produit' => null, 'categories' => CategorieModel::all(),
        ], 'Nouveau produit');
    }

    public function store(): void
    {
        $data = $this->collect(null);
        ProduitModel::create($data);
        Flight::redirect('/admin/produits');
    }

    public function edit(int $id): void
    {
        $produit = ProduitModel::find($id);
        if (!$produit) {
            Flight::halt(404, 'Produit introuvable');
        }
        $this->page('admin/produit_form', [
            'produit' => $produit, 'categories' => CategorieModel::all(),
        ], 'Modifier le produit');
    }

    public function update(int $id): void
    {
        $produit = ProduitModel::find($id);
        if (!$produit) {
            Flight::halt(404, 'Produit introuvable');
        }
        ProduitModel::update($id, $this->collect($produit['photo']));
        Flight::redirect('/admin/produits');
    }

    public function delete(int $id): void
    {
        ProduitModel::delete($id);
        Flight::redirect('/admin/produits');
    }

    /** Récupère les champs du formulaire + gère l'upload de la photo. */
    private function collect(?string $anciennePhoto): array
    {
        $d = Flight::request()->data;
        return [
            'nom'          => trim($d['nom'] ?? ''),
            'description'  => trim($d['description'] ?? ''),
            'prix'         => (float) ($d['prix'] ?? 0),
            'stock'        => (int) ($d['stock'] ?? 0),
            'categorie_id' => !empty($d['categorie_id']) ? (int) $d['categorie_id'] : null,
            'photo'        => $this->upload() ?? $anciennePhoto,
        ];
    }

    private function upload(): ?string
    {
        $f = $_FILES['photo'] ?? null;
        if (!$f || $f['error'] !== UPLOAD_ERR_OK) {
            return null;
        }
        $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) {
            return null;
        }
        $nom = uniqid('p_', true) . '.' . $ext;
        move_uploaded_file($f['tmp_name'], Flight::get('config')['upload_dir'] . '/' . $nom);
        return $nom;
    }
}
