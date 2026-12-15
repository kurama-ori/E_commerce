<?php
namespace app\Middlewares;

use Flight;

class AuthMiddleware
{
    public function before(array $params): void
    {
        if (empty($_SESSION['user'])) {
            Flight::redirect('/login');
            exit;
        }
    }
}
