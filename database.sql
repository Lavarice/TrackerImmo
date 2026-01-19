-- Base de données pour Tracker d'annonces immobilières

-- 1) Crée la base (tu peux aussi le faire dans phpMyAdmin)
CREATE DATABASE IF NOT EXISTS tracker_immo
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE tracker_immo;

-- 2) Table des annonces
CREATE TABLE IF NOT EXISTS listings (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  type ENUM('maison', 'terrain') NOT NULL,
  price INT UNSIGNED NOT NULL,
  location VARCHAR(100) NOT NULL,
  url VARCHAR(500) DEFAULT NULL,
  image_url VARCHAR(500) DEFAULT NULL,
  is_favorite TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3) Quelques annonces d'exemple
INSERT INTO listings (title, type, price, location, url, image_url, is_favorite) VALUES
('Maison familiale 4 pièces', 'maison', 230000, 'Lyon', 'https://exemple.com/annonce-maison-lyon', 'https://images.pexels.com/photos/259588/pexels-photo-259588.jpeg', 0),
('Terrain constructible 800m²', 'terrain', 90000, 'Toulouse', 'https://exemple.com/terrain-toulouse', 'https://images.pexels.com/photos/1643387/pexels-photo-1643387.jpeg', 0),
('Maison de village à rénover', 'maison', 120000, 'Limoges', 'https://exemple.com/maison-limoges', 'https://images.pexels.com/photos/259588/pexels-photo-259588.jpeg', 0),
('Grand terrain agricole', 'terrain', 60000, 'Nantes', 'https://exemple.com/terrain-nantes', 'https://images.pexels.com/photos/1643387/pexels-photo-1643387.jpeg', 0);

-- Si la table existe déjà sans les colonnes image_url / is_favorite, vous pouvez lancer :
-- ALTER TABLE listings ADD COLUMN image_url VARCHAR(500) DEFAULT NULL AFTER url;
-- ALTER TABLE listings ADD COLUMN is_favorite TINYINT(1) NOT NULL DEFAULT 0 AFTER image_url;
