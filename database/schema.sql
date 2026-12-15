-- sql/schema.sql
DROP TABLE IF EXISTS produit;
DROP TABLE IF EXISTS categorie;

CREATE TABLE categorie (
  id  INTEGER PRIMARY KEY AUTOINCREMENT,
  nom TEXT NOT NULL
);

CREATE TABLE produit (
  id           INTEGER PRIMARY KEY AUTOINCREMENT,
  nom          TEXT NOT NULL,
  prix         REAL NOT NULL,
  description  TEXT,
  note         INTEGER CHECK (note BETWEEN 1 AND 5),
  photo        TEXT,
  categorie_id INTEGER NOT NULL,
  FOREIGN KEY (categorie_id) REFERENCES categorie(id)
);

INSERT INTO categorie (nom) VALUES ('Men''s'), ('Women''s'), ('Kid''s');

INSERT INTO produit (nom, prix, description, note, photo, categorie_id) VALUES
 ('Classic Spring',  120.00, 'Chaussures classiques pour le printemps.', 5, 'men-01.jpg',   1),
 ('Air Force X',     140.00, 'Baskets montantes confortables.',          4, 'men-02.jpg',   1),
 ('Love Nana',        85.50, 'Modèle léger et élégant.',                 4, 'men-03.jpg',   1),
 ('New Green Jacket', 75.00, 'Veste verte pour la mi-saison.',           5, 'women-01.jpg', 2),
 ('Summer Dress',     60.00, 'Robe d''été légère.',                      3, 'women-02.jpg', 2),
 ('Elegant Heels',    95.00, 'Talons élégants pour soirée.',             4, 'women-03.jpg', 2),
 ('Kid Sneakers',     45.00, 'Baskets pour enfants.',                    5, 'kid-01.jpg',   3),
 ('Kid Hoodie',       38.00, 'Sweat à capuche enfant.',                  4, 'kid-02.jpg',   3),
 ('Kid Jacket',       52.00, 'Veste chaude enfant.',                     3, 'kid-03.jpg',   3);