CREATE DATABASE IF NOT EXISTS techmarket_db
USE techmarket_db;
CREATE TABLE produits (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(200) NOT NULL,
    description TEXT,
    prix DECIMAL(10,2) NOT NULL,
    ancien_prix DECIMAL(10,2) DEFAULT NULL,
    badge VARCHAR(50) DEFAULT NULL,
    badge_type ENUM('new','sale') DEFAULT NULL,
    image_url VARCHAR(255) NOT NULL,
    categorie ENUM('composant','ecran','smartphone','gaming','mobilite') NOT NULL,
    stock INT UNSIGNED NOT NULL DEFAULT 0,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE utilisateurs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150) UNIQUE NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    nom VARCHAR(100) NOT NULL,
    role ENUM('client','admin') DEFAULT 'client',
    date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE newsletter (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150) UNIQUE NOT NULL,
    date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE commandes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    date_commande TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    montant_total DECIMAL(10,2) NOT NULL,
    statut ENUM('en_attente','payee','expediee','livree','annulee') DEFAULT 'en_attente',
    adresse_facturation TEXT NOT NULL,
    adresse_livraison TEXT NOT NULL,
    mode_paiement VARCHAR(50) DEFAULT 'carte bancaire',
    FOREIGN KEY (user_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
);
CREATE TABLE commande_produits (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    commande_id INT UNSIGNED NOT NULL,
    produit_id INT UNSIGNED NOT NULL,
    quantite INT UNSIGNED NOT NULL,
    prix_unitaire DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (commande_id) REFERENCES commandes(id) ON DELETE CASCADE,
    FOREIGN KEY (produit_id) REFERENCES produits(id)
);
INSERT INTO utilisateurs (email, mot_de_passe, nom) VALUES
('test@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Utilisateur Test');

SELECT*FROM utilisateurs
INSERT INTO produits (nom, description, prix, ancien_prix, badge, badge_type, image_url, categorie, stock) 
VALUES 
('Google Pixel 8 Pro', 'Écran Super Actua, 512 Go Obsidian', 999.00, NULL, 'Nouveau', 'new', 'photos/Google Pixel 8 Pro.jpg', 'smartphone', 16),
('PS5 Slim', 'Console Sony PlayStation 5 modèle Slim', 475.00, 549.00, '-13%', 'sale', 'photos/PS5 Slim.jpg', 'gaming', 11),
('Dell Monitor Stand', 'Compact Form Factor AIO CFS25', 189.00, NULL, 'Nouveau', 'new', 'photos/Dell Monitor Stand.jpg', 'ecran', 14),
('Razer DeathAdder V3 Pro', 'Souris gaming sans fil Pro Gamer', 149.00, 169.00, '-12%', 'sale', 'photos/Razer DeathAdder V3 Pro.jpg', 'gaming', 35),
('iPad Pro M4', '13 pouces, OLED, 512Go WiFi', 1299.00, NULL, 'Nouveau', 'new', 'photos/iPad Pro M4.jpg', 'smartphone', 9),
('Corsair Vengeance RGB', '64GB (2x32GB) DDR5 6000MHz CL38', 245.00, 289.00, '-15%', 'sale', 'photos/Corsair Vengeance RGB.jpg', 'composant', 40),
('Asus ROG Zephyrus Duo', 'Double écran, RTX 4080, Ryzen 9', 3499.00, NULL, 'Nouveau', 'new', 'photos/Asus ROG Zephyrus Duo.jpg', 'gaming', 4),
('Sony WH-1000XM5', 'Réduction de bruit active premium', 329.00, 399.00, '-17%', 'sale', 'photos/Sony WH-1000XM5.jpg', 'gaming', 18),
('SSD Samsung 990 Pro', '2 To NVMe Gen4 High Speed', 179.00, NULL, 'Nouveau', 'new', 'photos/SSD Samsung 990 Pro.jpg', 'composant', 50),
('Logitech G Pro X 2', 'LIGHTSPEED Wireless Gaming Headset', 229.00, 269.00, '-15%', 'sale', 'photos/Logitech G Pro X 2.jpg', 'gaming', 22);
SELECT*FROM produits
