-- ============================================================================
-- SIMASET (Sistem Manajemen Multi-Tabel Sederhana)
-- Database Schema untuk MySQL / MariaDB (Laragon 2026 v.8.10.0)
-- Sesuai SRS Bab 5: Model Data
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `simaset`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `simaset`;

-- ----------------------------------------------------------------------------
-- 1. Tabel pengguna
--    Atribut:
--    - id_pengguna (INT, Primary Key, Auto Increment)
--    - nama        (VARCHAR 100)
--    - email       (VARCHAR 100, Unique)
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `pengguna` (
    `id_pengguna` INT NOT NULL AUTO_INCREMENT,
    `nama` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    PRIMARY KEY (`id_pengguna`),
    UNIQUE KEY `uq_pengguna_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 2. Tabel produk
--    Atribut:
--    - id_produk   (INT, Primary Key, Auto Increment)
--    - nama_produk (VARCHAR 100)
--    - harga       (INT)
--    - stok        (INT)
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `produk` (
    `id_produk` INT NOT NULL AUTO_INCREMENT,
    `nama_produk` VARCHAR(100) NOT NULL,
    `harga` INT NOT NULL,
    `stok` INT NOT NULL,
    PRIMARY KEY (`id_produk`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
