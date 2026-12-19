<?php
/**
 * Ubah Data Pengguna (Update - FR-U.3)
 * Memenuhi FR-U.3, FR-C.1, FR-C.3, NFR-I.6, NFR-I.8, NFR-I.10
 * Skenario Black Box: 8.C.1, 8.C.3, 8.E.3 (update_pengguna.php?id=99999)
 */

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/helpers.php';

$pdo = getDbConnection();

$id = parsePositiveInt($_GET['id'] ?? $_POST['id'] ?? null);
if ($id === null) {
    setFlash('error', 'Parameter Tidak Valid', 'ID pengguna tidak valid atau tidak disertakan.');
    redirect('index.php');
}

$stmtFind = $pdo->prepare('SELECT id_pengguna, nama, email FROM pengguna WHERE id_pengguna = ? LIMIT 1');
$stmtFind->execute([$id]);
$pengguna = $stmtFind->fetch();

if (!$pengguna) {
    setFlash('error', 'Data Tidak Ditemukan', "Data pengguna dengan ID {$id} tidak ditemukan.");
    redirect('index.php');
}

$nama       = (string) $pengguna['nama'];
$email      = (string) $pengguna['email'];
$errors     = [];
$formErrors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama   = cleanInput($_POST['nama'] ?? '');
    $email  = cleanInput($_POST['email'] ?? '');
    $errors = validatePengguna($nama, $email);

    if (empty($errors)) {
        $stmtCheck = $pdo->prepare('SELECT id_pengguna FROM pengguna WHERE email = ? AND id_pengguna <> ? LIMIT 1');
        $stmtCheck->execute([$email, $id]);
        if ($stmtCheck->fetch()) {
            $errors['email'] = 'Email sudah digunakan oleh pengguna lain.';
        }
    }

    if (empty($errors)) {
        try {
            $stmtUpdate = $pdo->prepare('UPDATE pengguna SET nama = ?, email = ? WHERE id_pengguna = ?');
            $stmtUpdate->execute([$nama, $email, $id]);

            setFlash('success', 'Berhasil!', 'Data pengguna berhasil diperbarui.');
            redirect('index.php');
        } catch (PDOException $e) {
            if ((string) $e->getCode() === '23000') {
                $errors['email'] = 'Email sudah digunakan oleh pengguna lain.';
            } else {
                $errors['general'] = 'Terjadi kesalahan saat memperbarui data pengguna.';
            }
        }
    }

    $formErrors = array_values($errors);
}

$pageTitle  = "Edit Pengguna #{$id} — SIMASET";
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
        <div class="col-12 col-lg-4 split-form-aside aside-edit d-flex flex-column justify-content-between">
            <div>
                <span class="badge bg-white bg-opacity-10 text-white rounded-pill px-3 py-1 mb-3 font-mono-num">
                    Update &middot; ID #<?= $id ?>
                </span>
                <h1 class="h4 fw-bold text-white mb-2">Perbarui Data Pengguna</h1>
                <p class="small text-white-50 mb-4">
                    Ubah informasi nama atau alamat email pengguna yang dipilih. Klik <strong>Batal</strong> jika tidak ingin menyimpan perubahan.
                </p>

                <ul class="rule-list">
                    <li>
                        <i class="bi bi-info-circle-fill text-warning mt-1"></i>
                        <span>Perubahan langsung diterapkan ke tabel <code>pengguna</code> setelah validasi lolos.</span>
                    </li>
                    <li>
                        <i class="bi bi-info-circle-fill text-warning mt-1"></i>
                        <span>Email tidak boleh bentrok dengan pengguna lain.</span>
                    </li>
                </ul>
            </div>

            <div class="small text-white-50 pt-4 border-top border-white border-opacity-10 mt-4">
                <i class="bi bi-shield-check me-1"></i>Query UPDATE menggunakan Prepared Statement
            </div>
        </div>

        <!-- Panel Form Kanan -->
        <div class="col-12 col-lg-8 split-form-body">
            <?php if (!empty($errors['general'])): ?>
                <div class="alert alert-danger rounded-3" role="alert">
                    <?= e($errors['general']) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="update_pengguna.php?id=<?= $id ?>" novalidate>
                <input type="hidden" name="id" value="<?= $id ?>">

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
                               required>
                        <?php if (isset($errors['email'])): ?>
                            <div class="invalid-feedback"><?= e($errors['email']) ?></div>
                        <?php endif; ?>
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex flex-column flex-sm-row justify-content-end gap-2">
                    <a href="index.php" class="btn btn-light border rounded-pill px-4">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-teal rounded-pill px-4">
                        <i class="bi bi-check2-circle me-1"></i>Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
