<?php
namespace app\Models;

use Flight;

class ProduitModel
{
    public static function all(?int $categorieId = null): array
    {
        $sql = 'SELECT p.*, c.nom AS categorie FROM produits p
                LEFT JOIN categories c ON c.id = p.categorie_id';
        $params = [];
        if ($categorieId) {
            $sql .= ' WHERE p.categorie_id = ?';
            $params[] = $categorieId;
        }
        $sql .= ' ORDER BY p.id DESC';
        $st = Flight::db()->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    public static function latest(int $n = 4): array
    {
        $st = Flight::db()->prepare('SELECT * FROM produits ORDER BY id DESC LIMIT ?');
        $st->bindValue(1, $n, \PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $st = Flight::db()->prepare('SELECT p.*, c.nom AS categorie FROM produits p
                LEFT JOIN categories c ON c.id = p.categorie_id WHERE p.id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public static function create(array $d): int
    {
        $st = Flight::db()->prepare('INSERT INTO produits (nom, description, prix, stock, photo, categorie_id)
                VALUES (:nom, :description, :prix, :stock, :photo, :categorie_id)');
        $st->execute($d);
        return (int) Flight::db()->lastInsertId();
    }

    public static function update(int $id, array $d): void
    {
        $d['id'] = $id;
        $st = Flight::db()->prepare('UPDATE produits SET nom=:nom, description=:description, prix=:prix,
                stock=:stock, photo=:photo, categorie_id=:categorie_id WHERE id=:id');
        $st->execute($d);
    }

    public static function delete(int $id): void
    {
        Flight::db()->prepare('DELETE FROM produits WHERE id = ?')->execute([$id]);
    }

    public static function count(): int
    {
        return (int) Flight::db()->query('SELECT COUNT(*) FROM produits')->fetchColumn();
    }
}
