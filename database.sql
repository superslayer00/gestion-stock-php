-- Base de données du projet Gestion de stock.
-- Pour l'installer : mysql -u root < database.sql

SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS mon_stock
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE mon_stock;

DROP TABLE IF EXISTS produits;

CREATE TABLE produits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(120) NOT NULL,
    quantite INT NOT NULL DEFAULT 0
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

-- Quelques produits de départ pour tester l'application.
INSERT INTO produits (nom, quantite) VALUES
    ('Ramette de papier A4', 24),
    ('Carton de déménagement', 3),
    ('Rouleau adhésif large', 12),
    ('Boîte de gants nitrile', 0),
    ('Clé USB 32 Go', 7);
