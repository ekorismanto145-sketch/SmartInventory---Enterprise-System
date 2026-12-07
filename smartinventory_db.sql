-- Database: smartinventory_db
CREATE DATABASE IF NOT EXISTS `smartinventory_db`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `smartinventory_db`;

-- Tabel: products
CREATE TABLE IF NOT EXISTS `products` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `sku` VARCHAR(50) NOT NULL UNIQUE,
  `name` VARCHAR(255) NOT NULL,
  `category` VARCHAR(100) NOT NULL,
  `stock` INT NOT NULL DEFAULT 0,
  `min_stock` INT NOT NULL DEFAULT 5,
  `buy_price` DECIMAL(15, 2) NOT NULL DEFAULT 0.00,
  `sell_price` DECIMAL(15, 2) NOT NULL DEFAULT 0.00,
  `unit` VARCHAR(50) NOT NULL DEFAULT 'Pcs',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- View: view_stok_kritis (produk dengan stok <= min_stock)
CREATE OR REPLACE VIEW `view_stok_kritis` AS
SELECT *
FROM `products`
WHERE `stock` <= `min_stock`
ORDER BY `stock` ASC;

-- Data Contoh (Sample Data)
INSERT INTO `products` (`sku`, `name`, `category`, `stock`, `min_stock`, `buy_price`, `sell_price`, `unit`) VALUES
('BRG-001', 'Beras Premium 5Kg', 'Sembako', 25, 10, 62000.00, 72000.00, 'Karung'),
('BRG-002', 'Minyak Goreng 2L', 'Sembako', 8, 12, 30000.00, 35000.00, 'Pcs'),
('BRG-003', 'Gula Pasir 1Kg', 'Sembako', 40, 15, 14500.00, 17500.00, 'Kg'),
('BRG-004', 'Air Mineral 600ml (Dus)', 'Minuman', 5, 10, 38000.00, 48000.00, 'Dus'),
('BRG-005', 'Teh Botol Sosro 450ml', 'Minuman', 60, 20, 4200.00, 6000.00, 'Pcs'),
('BRG-006', 'Kopi Instan Sachet (Renceng)', 'Minuman', 4, 8, 11000.00, 15000.00, 'Renceng');
