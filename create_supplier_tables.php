<?php
require 'vendor/autoload.php';

$dotenv = \Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

$conn = new PDO(
    'mysql:host=' . getenv('DB_HOST'),
    getenv('DB_USERNAME'),
    getenv('DB_PASSWORD')
);

$dbname = getenv('DB_DATABASE');

// Create database if not exists
$conn->exec("CREATE DATABASE IF NOT EXISTS $dbname");
$conn->exec("USE $dbname");

// Create tables
$queries = [
    'CREATE TABLE IF NOT EXISTS `supplier_products` (
        `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
        `supplier_id` BIGINT UNSIGNED NOT NULL,
        `product_id` BIGINT UNSIGNED NOT NULL,
        `hpp` DECIMAL(12, 2) NOT NULL,
        `min_order` INT DEFAULT 1,
        `delivery_days` INT DEFAULT 1,
        `created_at` TIMESTAMP NULL,
        `updated_at` TIMESTAMP NULL,
        UNIQUE KEY `unique_supplier_product` (`supplier_id`, `product_id`),
        FOREIGN KEY (`supplier_id`) REFERENCES `suppliers`(`id`) ON DELETE CASCADE,
        FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci',
    
    'CREATE TABLE IF NOT EXISTS `purchases` (
        `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
        `supplier_id` BIGINT UNSIGNED NOT NULL,
        `no_po` VARCHAR(100) NOT NULL UNIQUE,
        `tanggal_po` DATETIME NOT NULL,
        `tanggal_terima` DATETIME NULL,
        `total` DECIMAL(15, 2) DEFAULT 0,
        `status` ENUM(\"draft\", \"ordered\", \"received\", \"cancelled\") DEFAULT \"draft\",
        `keterangan` TEXT NULL,
        `created_at` TIMESTAMP NULL,
        `updated_at` TIMESTAMP NULL,
        FOREIGN KEY (`supplier_id`) REFERENCES `suppliers`(`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci',
    
    'CREATE TABLE IF NOT EXISTS `purchase_items` (
        `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
        `purchase_id` BIGINT UNSIGNED NOT NULL,
        `product_id` BIGINT UNSIGNED NOT NULL,
        `qty` INT NOT NULL,
        `hpp` DECIMAL(12, 2) NOT NULL,
        `subtotal` DECIMAL(15, 2) NOT NULL,
        `created_at` TIMESTAMP NULL,
        `updated_at` TIMESTAMP NULL,
        FOREIGN KEY (`purchase_id`) REFERENCES `purchases`(`id`) ON DELETE CASCADE,
        FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
];

foreach ($queries as $query) {
    try {
        $conn->exec($query);
        echo "✓ Table created successfully\n";
    } catch (PDOException $e) {
        echo "✗ Error: " . $e->getMessage() . "\n";
    }
}

echo "\n✓ All supplier tables created!\n";
