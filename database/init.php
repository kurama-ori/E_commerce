<?php
// Usage : php database/init.php
// (Re)crée database/app.sqlite à partir de schema.sql + compte admin.
$dbFile = __DIR__ . '/app.sqlite';
if (file_exists($dbFile)) {
    unlink($dbFile);
}

$pdo = new PDO('sqlite:' . $dbFile);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec(file_get_contents(__DIR__ . '/schema.sql'));

$st = $pdo->prepare('INSERT INTO users (email, password) VALUES (?, ?)');
$st->execute(['admin@shop.com', password_hash('admin123', PASSWORD_DEFAULT)]);

echo "Base créée : $dbFile\nAdmin : admin@shop.com / admin123\n";
