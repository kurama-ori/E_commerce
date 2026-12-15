PRAGMA foreign_keys = ON;

DROP TABLE IF EXISTS produits;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id       INTEGER PRIMARY KEY AUTOINCREMENT,
    email    TEXT NOT NULL UNIQUE,
    password TEXT NOT NULL
);

CREATE TABLE categories (
    id  INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
);

CREATE TABLE produits (
    id           INTEGER PRIMARY KEY AUTOINCREMENT,
    nom          TEXT NOT NULL,
    description  TEXT,
    prix         REAL NOT NULL DEFAULT 0,
    stock        INTEGER NOT NULL DEFAULT 0,
    photo        TEXT,
    categorie_id INTEGER,
    FOREIGN KEY (categorie_id) REFERENCES categories(id) ON DELETE SET NULL
);

INSERT INTO categories (nom) VALUES ('Vêtements'), ('Électronique'), ('Maison');

INSERT INTO produits (nom, description, prix, stock, categorie_id) VALUES
 ('T-shirt coton', 'T-shirt 100% coton.', 25000, 50, 1),
 ('Casque audio', 'Casque Bluetooth sans fil.', 120000, 15, 2),
 ('Lampe de bureau', 'Lampe LED réglable.', 45000, 30, 3),
 ('Veste légère', 'Veste mi-saison.', 80000, 20, 1);
