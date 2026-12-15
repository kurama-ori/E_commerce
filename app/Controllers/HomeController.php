<?php
namespace app\Controllers;

use app\Models\ProduitModel;
use Flight;

class HomeController
{
    public function index(): void
    {
        Flight::render('home', ['derniers' => ProduitModel::latest(4)], 'content');
        Flight::render('layout', ['titre' => 'Accueil']);
    }
}
