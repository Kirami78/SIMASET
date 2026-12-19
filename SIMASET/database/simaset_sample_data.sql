-- ============================================================================
-- SIMASET - Data Contoh (Opsional)
-- Jalankan file ini SETELAH mengimpor simaset.sql jika ingin langsung melihat
-- data awal di tabel pengguna dan produk.
-- Catatan: Untuk pengujian Black Box 8.B.2 (tabel saat kosong), JANGAN impor
-- file ini terlebih dahulu.
-- ============================================================================

USE `simaset`;

INSERT INTO `pengguna` (`nama`, `email`) VALUES
    ('Wawan', 'Wawan@Ipwija.ac.id'),
    ('Siti Rahmawati', 'siti.rahma@example.com'),
    ('Andi Pratama', 'andi.pratama@example.com');

INSERT INTO `produk` (`nama_produk`, `harga`, `stok`) VALUES
    ('Macbook Pro 1 Tb', 10000000, 5),
    ('Keyboard Mechanical RGB', 750000, 18),
    ('Monitor LED 24 Inch', 2150000, 10);
