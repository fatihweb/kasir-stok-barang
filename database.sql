-- ============================================================
-- Kasir & Stok Barang — Database MySQL
-- Cara import: buka phpMyAdmin > tab Import > pilih file ini > Go
-- (atau: mysql -u root < database.sql)
-- ============================================================

CREATE DATABASE IF NOT EXISTS kasir_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kasir_db;

-- ------------------------------------------------------------
-- Tabel: products (produk & stok)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS products (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    sku        VARCHAR(50)  NOT NULL UNIQUE,
    name       VARCHAR(255) NOT NULL,
    category   VARCHAR(100) NOT NULL DEFAULT 'Sembako',
    unit       VARCHAR(20)  NOT NULL DEFAULT 'pcs',
    price      DECIMAL(12,2) NOT NULL DEFAULT 0,   -- harga jual
    cost       DECIMAL(12,2) NOT NULL DEFAULT 0,   -- harga modal
    stock      INT NOT NULL DEFAULT 0,
    min_stock  INT NOT NULL DEFAULT 5,             -- batas peringatan stok menipis
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Tabel: transactions (transaksi penjualan)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS transactions (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    invoice        VARCHAR(20) NOT NULL UNIQUE,
    total          DECIMAL(12,2) NOT NULL,
    payment_method ENUM('Tunai','QRIS','Transfer','Kartu') NOT NULL DEFAULT 'Tunai',
    amount_paid    DECIMAL(12,2) NOT NULL,
    change_amount  DECIMAL(12,2) NOT NULL DEFAULT 0,
    created_at     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Tabel: transaction_items (rincian item per transaksi)
-- product_name disimpan sebagai teks agar struk tetap benar
-- meskipun produknya nanti dihapus/diubah.
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS transaction_items (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    transaction_id INT NOT NULL,
    product_id     INT NULL,
    product_name   VARCHAR(255) NOT NULL,
    price          DECIMAL(12,2) NOT NULL,
    qty            INT NOT NULL,
    subtotal       DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (transaction_id) REFERENCES transactions (id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products (id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Tabel: stock_movements (log pergerakan stok)
-- type: masuk | keluar | penjualan | penyesuaian
-- qty: positif = bertambah, negatif = berkurang
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS stock_movements (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    product_id   INT NOT NULL,
    type         ENUM('masuk','keluar','penjualan','penyesuaian') NOT NULL,
    qty          INT NOT NULL,
    stock_before INT NOT NULL,
    stock_after  INT NOT NULL,
    note         VARCHAR(255) NULL,
    reference    VARCHAR(20) NULL,  -- contoh: nomor invoice penjualan
    created_at   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products (id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Data contoh: 8 produk toko kelontong
-- (hapus bagian ini kalau mau mulai dari toko kosong)
-- ------------------------------------------------------------
INSERT INTO products (sku, name, category, unit, price, cost, stock, min_stock) VALUES
('BRG-001', 'Beras Premium 5kg',      'Sembako',    'pcs',   68500, 62000, 20, 5),
('BRG-002', 'Minyak Goreng 1 Liter',  'Sembako',    'pcs',   38500, 34000, 24, 6),
('BRG-003', 'Gula Pasir 1kg',         'Sembako',    'pcs',   17500, 15500, 30, 5),
('BRG-004', 'Mie Instan Goreng',      'Makanan',    'pcs',    3500,  2800, 48, 10),
('BRG-005', 'Kopi Sachet 10s',        'Minuman',    'pack',  12500, 10000, 15, 5),
('BRG-006', 'Teh Celup isi 25',       'Minuman',    'box',   14500, 11500, 12, 4),
('BRG-007', 'Sabun Mandi Batang',     'Perawatan',  'pcs',    5500,  4200, 36, 8),
('BRG-008', 'Telur Ayam 1kg',         'Sembako',    'kg',    28000, 25000,  4, 5);
-- Catatan: Telur Ayam sengaja dibuat stok 4 (< min 5) supaya
-- peringatan "Stok Menipis" langsung terlihat di Beranda.
