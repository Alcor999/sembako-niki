-- ========================================
-- CREATE SUPPLIER SYSTEM TABLES
-- ========================================

-- Create suppliers table
CREATE TABLE IF NOT EXISTS suppliers (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nama_supplier VARCHAR(255) NOT NULL,
    kontak VARCHAR(255) NULL,
    alamat VARCHAR(255) NULL,
    kota VARCHAR(100) NULL,
    email VARCHAR(100) NULL,
    bank_account VARCHAR(100) NULL,
    keterangan TEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX idx_nama (nama_supplier)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create supplier_products table (pivot dengan hpp berbeda per supplier)
CREATE TABLE IF NOT EXISTS supplier_products (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    supplier_id BIGINT UNSIGNED NOT NULL,
    product_id BIGINT NOT NULL,
    hpp DECIMAL(15, 2) NOT NULL,
    min_order INT NOT NULL DEFAULT 1,
    delivery_days INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    UNIQUE KEY unique_supplier_product (supplier_id, product_id),
    INDEX idx_supplier (supplier_id),
    INDEX idx_product (product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create purchases table (Purchase Order ke supplier)
CREATE TABLE IF NOT EXISTS purchases (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    supplier_id BIGINT UNSIGNED NOT NULL,
    no_po VARCHAR(100) NOT NULL UNIQUE,
    tanggal_po DATETIME NOT NULL,
    tanggal_terima DATETIME NULL,
    total DECIMAL(15, 2) NOT NULL DEFAULT 0,
    status ENUM('draft', 'ordered', 'received', 'cancelled') NOT NULL DEFAULT 'draft',
    keterangan TEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX idx_supplier (supplier_id),
    INDEX idx_status (status),
    INDEX idx_tanggal (tanggal_po)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create purchase_items table (Detail item dari PO)
CREATE TABLE IF NOT EXISTS purchase_items (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    purchase_id BIGINT UNSIGNED NOT NULL,
    product_id BIGINT NOT NULL,
    qty INT NOT NULL,
    hpp DECIMAL(15, 2) NOT NULL,
    subtotal DECIMAL(15, 2) NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX idx_purchase (purchase_id),
    INDEX idx_product (product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- INSERT DUMMY DATA SUPPLIERS
-- ========================================

INSERT INTO suppliers (id, nama_supplier, kontak, alamat, kota, email, bank_account, keterangan, created_at, updated_at) VALUES
(1, 'PT Mitra Logistik Indonesia', '0812-3456-7890', 'Jl. Gatot Subroto No. 456', 'Jakarta', 'mitralogistik@gmail.com', 'BCA 1234567890', 'Supplier utama untuk produk makanan', '2026-01-22 00:00:00', '2026-01-22 00:00:00'),
(2, 'CV Berkah Bersama', '0852-9876-5432', 'Jl. Ahmad Yani No. 123', 'Surabaya', 'berkahbersama@yahoo.com', 'Mandiri 9876543210', 'Supplier minuman dan snack', '2026-01-22 00:00:00', '2026-01-22 00:00:00'),
(3, 'Toko Sembako Maju', '0821-5555-6666', 'Jl. Diponegoro No. 789', 'Bandung', 'sembakumaju@gmail.com', 'BNI 5555666677', 'Distributor resmi beras premium', '2026-01-22 00:00:00', '2026-01-22 00:00:00');

-- ========================================
-- INSERT DUMMY DATA SUPPLIER_PRODUCTS (HPP berbeda per supplier)
-- ========================================

-- Supplier 1: PT Mitra Logistik Indonesia
INSERT INTO supplier_products (supplier_id, product_id, hpp, min_order, delivery_days, created_at, updated_at) VALUES
(1, 1, 2500.00, 10, 2, '2026-01-22 00:00:00', '2026-01-22 00:00:00'),  -- Mie Instan Indomie
(1, 2, 3500.00, 5, 3, '2026-01-22 00:00:00', '2026-01-22 00:00:00'),   -- Air Mineral Aqua
(1, 3, 2800.00, 10, 2, '2026-01-22 00:00:00', '2026-01-22 00:00:00'),  -- Mie Sedap Goreng
(1, 4, 50000.00, 2, 4, '2026-01-22 00:00:00', '2026-01-22 00:00:00'),  -- Beras Premium 5kg
(1, 5, 20000.00, 3, 2, '2026-01-22 00:00:00', '2026-01-22 00:00:00');  -- Minyak Goreng Bimoli 2L

-- Supplier 2: CV Berkah Bersama
INSERT INTO supplier_products (supplier_id, product_id, hpp, min_order, delivery_days, created_at, updated_at) VALUES
(2, 1, 2600.00, 20, 1, '2026-01-22 00:00:00', '2026-01-22 00:00:00'),
(2, 2, 3400.00, 6, 2, '2026-01-22 00:00:00', '2026-01-22 00:00:00'),
(2, 3, 2900.00, 15, 1, '2026-01-22 00:00:00', '2026-01-22 00:00:00'),
(2, 5, 21000.00, 2, 1, '2026-01-22 00:00:00', '2026-01-22 00:00:00');

-- Supplier 3: Toko Sembako Maju
INSERT INTO supplier_products (supplier_id, product_id, hpp, min_order, delivery_days, created_at, updated_at) VALUES
(3, 4, 48000.00, 5, 3, '2026-01-22 00:00:00', '2026-01-22 00:00:00'),
(3, 5, 19500.00, 4, 2, '2026-01-22 00:00:00', '2026-01-22 00:00:00');

