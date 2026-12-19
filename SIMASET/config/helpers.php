<?php
/**
 * Fungsi Utilitas & Validasi SIMASET
 * Mendukung NFR-I.8 (SweetAlert2), NFR-I.10 (Validasi & Sanitasi), dan FR-C.1..C.3
 */

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Escape output HTML untuk mencegah XSS (NFR-I.10).
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Membersihkan spasi berlebih di awal/akhir input tanpa merusak teks literal
 * (sesuai Skenario 8.E.1: karakter seperti petik tunggal disimpan aman via Prepared Statements).
 */
function cleanInput(?string $value): string
{
    return trim((string) $value);
}

/**
 * Set flash message untuk ditampilkan menggunakan SweetAlert2.
 *
 * @param string $icon  'success' | 'error' | 'warning' | 'info'
 * @param string $title Judul notifikasi
 * @param string $text  Pesan detail
 */
function setFlash(string $icon, string $title, string $text): void
{
    $_SESSION['flash_alert'] = [
        'icon'  => $icon,
        'title' => $title,
        'text'  => $text,
    ];
}

/**
 * Ambil dan hapus flash message dari session.
 *
 * @return array<string, string>|null
 */
function getFlash(): ?array
{
    if (!isset($_SESSION['flash_alert'])) {
        return null;
    }
    $flash = $_SESSION['flash_alert'];
    unset($_SESSION['flash_alert']);
    return $flash;
}

/**
 * Redirect aman ke halaman tujuan.
 */
function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/**
 * Format angka menjadi format Rupiah.
 */
function formatRupiah(int $nominal): string
{
    return 'Rp ' . number_format($nominal, 0, ',', '.');
}

/**
 * Validasi ID positif dari parameter GET/POST.
 */
function parsePositiveInt(mixed $raw): ?int
{
    if ($raw === null || is_array($raw)) {
        return null;
    }
    $str = trim((string) $raw);
    if ($str === '' || !ctype_digit($str)) {
        return null;
    }
    $intVal = (int) $str;
    return $intVal > 0 ? $intVal : null;
}

function strLenSafe(string $str): int
{
    return function_exists('mb_strlen') ? mb_strlen($str, 'UTF-8') : strlen($str);
}

/**
 * Validasi input entitas Pengguna (FR-U.5, FR-C.3, 8.A.2, 8.A.3).
 *
 * @return array<string, string> Daftar error per field (kosong jika valid)
 */
function validatePengguna(string $nama, string $email): array
{
    $errors = [];

    if ($nama === '') {
        $errors['nama'] = 'Nama wajib diisi dan tidak boleh kosong.';
    } elseif (strLenSafe($nama) > 100) {
        $errors['nama'] = 'Nama maksimal 100 karakter.';
    }

    if ($email === '') {
        $errors['email'] = 'Email wajib diisi dan tidak boleh kosong.';
    } elseif (strLenSafe($email) > 100) {
        $errors['email'] = 'Email maksimal 100 karakter.';
    } elseif (
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        !preg_match('/^[^@\s]+@[^@\s]+\.[A-Za-z]{2,}$/', $email)
    ) {
        // Memastikan format seperti "Wawan@ipwija" tanpa domain TLD juga ditolak (Skenario 8.A.3)
        $errors['email'] = 'Format email tidak valid. Contoh yang benar: nama@domain.ac.id';
    }

    return $errors;
}

/**
 * Validasi input entitas Produk (FR-P.5, FR-C.3, 8.A.5, 8.C.2).
 *
 * @return array{errors: array<string, string>, harga: ?int, stok: ?int}
 */
function validateProduk(string $namaProduk, string $hargaRaw, string $stokRaw): array
{
    $errors = [];
    $harga  = null;
    $stok   = null;

    if ($namaProduk === '') {
        $errors['nama_produk'] = 'Nama produk wajib diisi dan tidak boleh kosong.';
    } elseif (strLenSafe($namaProduk) > 100) {
        $errors['nama_produk'] = 'Nama produk maksimal 100 karakter.';
    }

    if ($hargaRaw === '') {
        $errors['harga'] = 'Harga wajib diisi.';
    } elseif (!preg_match('/^-?\d+$/', $hargaRaw)) {
        $errors['harga'] = 'Harga harus berupa angka bulat yang valid.';
    } else {
        $hargaVal = filter_var($hargaRaw, FILTER_VALIDATE_INT);
        if ($hargaVal === false) {
            $errors['harga'] = 'Nilai harga di luar batas angka bulat yang diizinkan.';
        } elseif ($hargaVal < 0) {
            $errors['harga'] = 'Harga tidak boleh bernilai negatif (minimal 0).';
        } else {
            $harga = $hargaVal;
        }
    }

    if ($stokRaw === '') {
        $errors['stok'] = 'Stok wajib diisi.';
    } elseif (!preg_match('/^-?\d+$/', $stokRaw)) {
        $errors['stok'] = 'Stok harus berupa angka bulat yang valid.';
    } else {
        $stokVal = filter_var($stokRaw, FILTER_VALIDATE_INT);
        if ($stokVal === false) {
            $errors['stok'] = 'Nilai stok di luar batas angka bulat yang diizinkan.';
        } elseif ($stokVal < 0) {
            $errors['stok'] = 'Stok tidak boleh bernilai negatif (stok harus >= 0).';
        } else {
            $stok = $stokVal;
        }
    }

    return [
        'errors' => $errors,
        'harga'  => $harga,
        'stok'   => $stok,
    ];
}
