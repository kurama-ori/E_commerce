<?php
namespace app\Models;

use Flight;

class CategorieModel
{
    public static function all(): array
    {
        return Flight::db()->query('SELECT * FROM categories ORDER BY nom')->fetchAll();
    }
}
