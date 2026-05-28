-- ============================================================
--  Script de création de la base de données - CRUD Boissons
-- ============================================================

-- La base `ma_base` est déjà créée par Docker via MYSQL_DATABASE dans docker-compose.yml
-- Ce script crée uniquement la table et insère les données de démonstration.
USE ma_base;

CREATE TABLE IF NOT EXISTS boissons (
    id       INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    name     VARCHAR(100)    NOT NULL,
    price    DECIMAL(8, 2)   NOT NULL DEFAULT 0.00,
    quantity INT UNSIGNED    NOT NULL DEFAULT 0,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Données de démonstration
INSERT INTO boissons (name, price, quantity) VALUES
    ('Coca-Cola 33cl',    1.50, 48),
    ('Eau minérale 50cl', 0.80, 100),
    ('Jus d\'orange 1L',  2.20, 30),
    ('Bière blonde 25cl', 2.00, 60),
    ('Café expresso',     1.20, 200);
