<?php
/**
 * Tambah Data Pengguna (Create - FR-U.2)
 * Memenuhi FR-U.2, FR-U.5, FR-C.1, FR-C.3, NFR-I.6, NFR-I.8, NFR-I.10
 * Skenario Black Box: 8.A.1, 8.A.2, 8.A.3, 8.E.1
 */

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/helpers.php';

$pdo        = getDbConnection();
$nama       = '';
$email      = '';
$errors     = [];
$formErrors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama   = cleanInput($_POST['nama'] ?? '');
    $email  = cleanInput($_POST['email'] ?? '');
    $errors = validatePengguna($nama, $email);

    if (empty($errors)) {
        $stmtCheck = $pdo->prepare('SELECT id_pengguna FROM pengguna WHERE email = ? LIMIT 1');
        $stmtCheck->execute([$email]);
        if ($stmtCheck->fetch()) {
            $errors['email'] = 'Email sudah digunakan oleh pengguna lain. Gunakan email yang berbeda.';
        }
    }

    if (empty($errors)) {
        try {
            $stmtInsert = $pdo->prepare('INSERT INTO pengguna (nama, email) VALUES (?, ?)');
            $stmtInsert->execute([$nama, $email]);

            setFlash('success', 'Berhasil!', 'Data pengguna berhasil ditambahkan.');
            redirect('index.php');
        } catch (PDOException $e) {
            if ((string) $e->getCode() === '23000') {
                $errors['email'] = 'Email sudah terdaftar di database.';
            } else {
                $errors['general'] = 'Terjadi kesalahan saat menyimpan data pengguna. Silakan coba lagi.';
            }
        }
    }

    $formErrors = array_values($errors);
}

$pageTitle  = 'Input Pengguna Baru — SIMASET';
$activePage = 'pengguna';

require_once __DIR__ . '/includes/header.php';
?>

<div class="mb-3">
    <a href="index.php" class="text-decoration-none text-muted small fw-semibold">
        <i class="bi bi-arrow-left me-1"></i>Kembali ke Ringkasan &amp; Data
    </a>
</div>

<div class="split-form-card">
    <div class="row g-0">
        <!-- Panel Informasi Kiri -->
        <div class="col-12 col-lg-4 split-form-aside d-flex flex-column justify-content-between">
            <div>
                <span class="badge bg-white bg-opacity-10 text-white rounded-pill px-3 py-1 mb-3">
                    Entitas Pengguna &middot; Create
                </span>
                <h1 class="h4 fw-bold text-white mb-2">Registrasi Pengguna Baru</h1>
                <p class="small text-white-50 mb-4">
                    Tambahkan data akun pengguna baru ke tabel <code>pengguna</code>. Seluruh input diproses menggunakan PDO Prepared Statements.
                </p>

                <ul class="rule-list">
                    <li>
                        <i class="bi bi-check-circle-fill text-info mt-1"></i>
                        <span><strong>Nama Lengkap</strong> wajib diisi (maksimal 100 karakter).</span>
                    </li>
                    <li>
                        <i class="bi bi-check-circle-fill text-info mt-1"></i>
                        <span><strong>Email</strong> wajib menggunakan format valid beserta domain (contoh: <code>nama@domain.ac.id</code>).</span>
                    </li>
                    <li>
                        <i class="bi bi-check-circle-fill text-info mt-1"></i>
                        <span><strong>Email Unik</strong> tidak boleh sama dengan pengguna yang sudah terdaftar.</span>
                    </li>
                </ul>
            </div>

            <div class="small text-white-50 pt-4 border-top border-white border-opacity-10 mt-4">
                <i class="bi bi-lock-fill me-1"></i>Dilindungi dari SQL Injection &amp; XSS
            </div>
        </div>

        <!-- Panel Form Kanan -->
        <div class="col-12 col-lg-8 split-form-body">
            <?php if (!empty($errors['general'])): ?>
                <div class="alert alert-danger rounded-3" role="alert">
                    <?= e($errors['general']) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="create_pengguna.php" novalidate>
                <div class="mb-4">
                    <label for="nama" class="form-label fw-semibold">
                        Nama Lengkap <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                        <input type="text"
                               class="form-control <?= isset($errors['nama']) ? 'is-invalid' : '' ?>"
                               id="nama"
                               name="nama"
                               maxlength="100"
                               value="<?= e($nama) ?>"
                               placeholder="Contoh: Wawan"
                               required>
                        <?php if (isset($errors['nama'])): ?>
                            <div class="invalid-feedback"><?= e($errors['nama']) ?></div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="email" class="form-label fw-semibold">
                        Alamat Email <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                        <input type="email"
                               class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                               id="email"
                               name="email"
                               maxlength="100"
                               value="<?= e($email) ?>"
                               placeholder="Contoh: Wawan@Ipwija.ac.id"
                               required>
                        <?php if (isset($errors['email'])): ?>
                            <div class="invalid-feedback"><?= e($errors['email']) ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="form-text">Pastikan format email lengkap termasuk ekstensi domain.</div>
                </div>

                <hr class="my-4">

                <div class="d-flex flex-column flex-sm-row justify-content-end gap-2">
                    <a href="index.php" class="btn btn-light border rounded-pill px-4">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-teal rounded-pill px-4">
                        <i class="bi bi-check2-circle me-1"></i>Simpan Pengguna
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
