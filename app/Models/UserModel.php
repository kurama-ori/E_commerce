<?php
namespace app\Models;

use Flight;

class UserModel
{
    public static function findByEmail(string $email): ?array
    {
        $st = Flight::db()->prepare('SELECT * FROM users WHERE email = ?');
        $st->execute([$email]);
        return $st->fetch() ?: null;
    }
}
