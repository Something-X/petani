-- ============================================
-- Sistem Penyetoran dan Penjualan Hasil Tani
-- Database Schema & Sample Data
-- ============================================

CREATE DATABASE IF NOT EXISTS sistem_tani
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE sistem_tani;

-- --------------------------------------------
-- Tabel Users
-- --------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    nama      VARCHAR(100)  NOT NULL,
    username  VARCHAR(50)   NOT NULL UNIQUE,
    password  VARCHAR(255)  NOT NULL,              -- password_hash
    role      ENUM('petani','admin','pembeli') NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- --------------------------------------------
-- Tabel Panen  (setoran dari petani)
-- --------------------------------------------
CREATE TABLE IF NOT EXISTS panen (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    petani_id     INT          NOT NULL,
    komoditas     VARCHAR(100) NOT NULL,
    jumlah        DECIMAL(10,2) NOT NULL,           -- satuan kg
    tanggal_panen DATE         NOT NULL,
    status        ENUM('menunggu','diterima','ditolak') NOT NULL DEFAULT 'menunggu',
    catatan       TEXT         NULL,                -- catatan dari admin
    created_at    DATETIME     DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (petani_id) REFERENCES users(id)
);

-- --------------------------------------------
-- Tabel Stok Gudang
-- --------------------------------------------
CREATE TABLE IF NOT EXISTS stok_gudang (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    panen_id  INT           NOT NULL,
    komoditas VARCHAR(100)  NOT NULL,
    jumlah    DECIMAL(10,2) NOT NULL,               -- stok tersedia (kg)
    harga     DECIMAL(12,2) NOT NULL DEFAULT 0,    -- harga per kg
    created_at DATETIME     DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (panen_id) REFERENCES panen(id)
);

-- --------------------------------------------
-- Tabel Penjualan
-- --------------------------------------------
CREATE TABLE IF NOT EXISTS penjualan (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    pembeli_id  INT           NOT NULL,
    stok_id     INT           NOT NULL,
    jumlah      DECIMAL(10,2) NOT NULL,             -- jumlah dibeli (kg)
    total_harga DECIMAL(14,2) NOT NULL,
    tanggal     DATE          NOT NULL,
    created_at  DATETIME      DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (pembeli_id) REFERENCES users(id),
    FOREIGN KEY (stok_id)    REFERENCES stok_gudang(id)
);

-- ============================================
-- SAMPLE DATA  (password semua = "password123")
-- hash dibuat dengan: password_hash('password123', PASSWORD_BCRYPT)
-- ============================================
INSERT INTO users (nama, username, password, role) VALUES
('Budi Petani',      'petani1',  '$2y$10$YourHashHereReplaceMeWithRealHashAAAAAAAAAAAAAAAAAAAAA', 'petani'),
('Sari Petani',      'petani2',  '$2y$10$YourHashHereReplaceMeWithRealHashAAAAAAAAAAAAAAAAAAAAA', 'petani'),
('Admin Gudang',     'admin',    '$2y$10$YourHashHereReplaceMeWithRealHashAAAAAAAAAAAAAAAAAAAAA', 'admin'),
('Pembeli Satu',     'pembeli1', '$2y$10$YourHashHereReplaceMeWithRealHashAAAAAAAAAAAAAAAAAAAAA', 'pembeli'),
('Pembeli Dua',      'pembeli2', '$2y$10$YourHashHereReplaceMeWithRealHashAAAAAAAAAAAAAAAAAAAAA', 'pembeli');

-- ============================================
-- PENTING: Jalankan script PHP di bawah SEKALI
-- untuk generate hash password yang benar.
-- atau gunakan perintah:
--   php -r "echo password_hash('password123', PASSWORD_BCRYPT);"
-- lalu UPDATE secara manual.
-- ============================================
