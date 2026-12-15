<?php
function produits_par_categorie($idCategorie)
{
    $st = Flight::db()->prepare('SELECT * FROM produit WHERE categorie_id = ?');
    $st->execute([$idCategorie]);
    return $st->fetchAll();
}   