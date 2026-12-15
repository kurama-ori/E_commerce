<?php

use app\Controllers\AdminController;
use app\Controllers\AuthController;
use app\Controllers\HomeController;
use app\Controllers\ProduitController;
use app\Middlewares\AuthMiddleware;

// ---------- Front ----------
Flight::route('GET /', [HomeController::class, 'index']);
Flight::route('GET /produits', [ProduitController::class, 'liste']);
Flight::route('GET /produits/@id:[0-9]+', [ProduitController::class, 'fiche']);

// ---------- Auth ----------
Flight::route('GET /login', [AuthController::class, 'loginForm']);
Flight::route('POST /login', [AuthController::class, 'login']);
Flight::route('GET /logout', [AuthController::class, 'logout']);

// ---------- Backoffice ----------
Flight::group('/admin', function () {
    Flight::route('GET /', [AdminController::class, 'dashboard']);
    Flight::route('GET /produits', [AdminController::class, 'produits']);
    Flight::route('GET /produits/nouveau', [AdminController::class, 'create']);
    Flight::route('POST /produits', [AdminController::class, 'store']);
    Flight::route('GET /produits/@id:[0-9]+/modifier', [AdminController::class, 'edit']);
    Flight::route('POST /produits/@id:[0-9]+', [AdminController::class, 'update']);
    Flight::route('POST /produits/@id:[0-9]+/supprimer', [AdminController::class, 'delete']);
}, [new AuthMiddleware()]);
