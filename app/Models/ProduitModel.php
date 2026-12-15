<?php
namespace App\Models;

use PDO;
class ProduitModel {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function fiche_produit($id) {
        $req = $this->db->prepare("SELECT * FROM produits WHERE id = ?");
        $req->execute([$id]);

        return $req->fetch();
    }

    public function listeProduits() {
        $req = $this->db->query(" SELECT p.id, p.nom, p.prix, c.nom AS categorie FROM produits p LEFT JOIN categories c ON p.categorie_id = c.id");

        return $req->fetchAll();
    }

    public function ajouterProduit($d) {
        $req = $this->db->prepare("
            INSERT INTO produits (nom, prix, description, note, categorie_id, photo)VALUES (?, ?, ?, ?, ?, ?)");

        return $req->execute([$d['nom'],$d['prix'],$d['description'],$d['note'],$d['categorie_id'],$d['photo']]);
    }
    public function listeCategories() {
        $req = $this->db->query("SELECT * FROM categories");
        return $req->fetchAll();
    }
}
