<?php
/**
 * Hapus Data Pengguna / Produk (Delete - FR-U.4 & FR-P.4)
 * Memenuhi FR-U.4, FR-P.4, FR-C.1, NFR-I.6 (Prepared Statements), NFR-I.8
 * Skenario Black Box: 8.D.3 (Hapus berhasil), 8.E.2 (akses langsung tanpa id/table -> SweetAlert Error)
 */

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/helpers.php';

$tableRaw = $_POST['table'] ?? $_GET['table'] ?? null;
$idRaw    = $_POST['id'] ?? $_GET['id'] ?? null;

// Skenario 8.E.2: Akses langsung tanpa parameter id atau table
if ($tableRaw === null || $idRaw === null || trim((string) $tableRaw) === '' || trim((string) $idRaw) === '') {
    setFlash(
        'error',
        'Akses Tidak Valid',
        'Parameter "table" dan "id" wajib disertakan untuk menghapus data.'
    );
    redirect('index.php');
}

$table = strtolower(trim((string) $tableRaw));
$id    = parsePositiveInt($idRaw);

// Whitelist tabel dan query statis untuk mencegah SQL Injection
$allowedQueries = [
    'pengguna' => [
        'sql'   => 'DELETE FROM pengguna WHERE id_pengguna = ?',
        'label' => 'pengguna',
    ],
    'produk' => [
        'sql'   => 'DELETE FROM produk WHERE id_produk = ?',
        'label' => 'produk',
    ],
];

if (!isset($allowedQueries[$table])) {
    setFlash(
        'error',
        'Tabel Tidak Valid',
        'Parameter tabel yang diminta tidak dikenali oleh sistem.'
    );
    redirect('index.php');
}

if ($id === null) {
    setFlash(
        'error',
        'ID Tidak Valid',
        'Parameter ID harus berupa bilangan bulat positif.'
    );
    redirect('index.php');
}

try {
    $pdo  = getDbConnection();
    $meta = $allowedQueries[$table];

    $stmt = $pdo->prepare($meta['sql']);
    $stmt->execute([$id]);

    if ($stmt->rowCount() > 0) {
        setFlash(
            'success',
            'Berhasil Dihapus!',
            "Data {$meta['label']} dengan ID #{$id} berhasil dihapus dari database."
        );
    } else {
        setFlash(
            'error',
            'Data Tidak Ditemukan',
            "Data {$meta['label']} dengan ID #{$id} tidak ditemukan atau sudah terhapus."
        );
    }
} catch (PDOException $e) {
    setFlash(
        'error',
        'Gagal Menghapus',
        'Terjadi kesalahan pada database saat menghapus data.'
    );
}

redirect('index.php');
