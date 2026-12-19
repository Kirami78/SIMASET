<?php
/**
 * Konfigurasi Koneksi Database SIMASET
 * Kompatibel dengan Laragon 2026 v.8.10.0 (PHP 8.x + MySQL/MariaDB)
 *
 * Keamanan (NFR-I.6 / NFR-S.1):
 * - Menggunakan PDO dengan ATTR_EMULATE_PREPARES => false
 *   sehingga semua query DML menggunakan native Prepared Statements.
 */

declare(strict_types=1);

define('DB_HOST', '127.0.0.1'); // Lebih stabil di Windows/Laragon daripada 'localhost'
define('DB_PORT', '3306');
define('DB_NAME', 'simaset');
define('DB_USER', 'root');
define('DB_PASS', '');          // Default password Laragon adalah kosong
define('DB_CHARSET', 'utf8mb4');

/**
 * Mengembalikan instance koneksi PDO (singleton per request).
 *
 * @return PDO
 */
function getDbConnection(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=%s',
        DB_HOST,
        DB_PORT,
        DB_NAME,
        DB_CHARSET
    );

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false, // Wajib native Prepared Statements (NFR-I.6)
    ];

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        return $pdo;
    } catch (PDOException $e) {
        http_response_code(500);
        $errorDetail = htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
        echo <<<HTML
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koneksi Database Gagal - SIMASET</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center min-vh-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card border-danger shadow-sm">
                    <div class="card-header bg-danger text-white fw-semibold">
                        Koneksi Database Gagal
                    </div>
                    <div class="card-body">
                        <p class="mb-2">Aplikasi <strong>SIMASET</strong> tidak dapat terhubung ke database <code>simaset</code> di Laragon.</p>
                        <ul class="small text-muted mb-3">
                            <li>Pastikan service <strong>MySQL / MariaDB</strong> di Laragon 2026 v.8.10.0 sudah berjalan (klik <em>Start All</em>).</li>
                            <li>Pastikan database <code>simaset</code> sudah dibuat dengan mengimpor file <code>database/simaset.sql</code>.</li>
                            <li>Jika port atau password MySQL berbeda, sesuaikan konfigurasi di <code>config/database.php</code>.</li>
                        </ul>
                        <div class="alert alert-secondary small mb-0">
                            <strong>Detail teknis:</strong> {$errorDetail}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
HTML;
        exit;
    }
}
