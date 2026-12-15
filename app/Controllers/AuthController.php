<?php
namespace app\Controllers;

use app\Models\UserModel;
use Flight;

class AuthController
{
    public function loginForm(): void
    {
        Flight::render('login', ['erreur' => null], 'content');
        Flight::render('layout', ['titre' => 'Connexion']);
    }

    public function login(): void
    {
        $req   = Flight::request();
        $email = trim($req->data['email'] ?? '');
        $pass  = $req->data['password'] ?? '';

        $user = UserModel::findByEmail($email);
        if ($user && password_verify($pass, $user['password'])) {
            $_SESSION['user'] = ['id' => $user['id'], 'email' => $user['email']];
            Flight::redirect('/admin');
            return;
        }
        Flight::render('login', ['erreur' => 'Identifiants invalides'], 'content');
        Flight::render('layout', ['titre' => 'Connexion']);
    }

    public function logout(): void
    {
        session_destroy();
        Flight::redirect('/');
    }
}
