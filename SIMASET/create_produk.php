<?php
/**
 * Tambah Data Produk (Create - FR-P.2)
 * Memenuhi FR-P.2, FR-P.5, FR-C.1, FR-C.3, NFR-I.6, NFR-I.8, NFR-I.10
 * Skenario Black Box: 8.A.4, 8.A.5, 8.E.1
 */

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/helpers.php';

$pdo        = getDbConnection();
$namaProduk = '';
$hargaRaw   = '';
$stokRaw    = '';
$errors     = [];
$formErrors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namaProduk = cleanInput($_POST['nama_produk'] ?? '');
    $hargaRaw   = cleanInput($_POST['harga'] ?? '');
    $stokRaw    = cleanInput($_POST['stok'] ?? '');

    $validation = validateProduk($namaProduk, $hargaRaw, $stokRaw);
    $errors     = $validation['errors'];

    if (empty($errors)) {
        try {
            $stmtInsert = $pdo->prepare('INSERT INTO produk (nama_produk, harga, stok) VALUES (?, ?, ?)');
            $stmtInsert->execute([
                $namaProduk,
                $validation['harga'],
                $validation['stok'],
            ]);

            setFlash('success', 'Berhasil!', 'Data produk berhasil ditambahkan.');
            redirect('index.php');
        } catch (PDOException $e) {
            $errors['general'] = 'Terjadi kesalahan saat menyimpan data produk. Silakan coba lagi.';
        }
    }

    $formErrors = array_values($errors);
}

$pageTitle  = 'Input Produk Baru — SIMASET';
$activePage = 'produk';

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
        <div class="col-12 col-lg-4 split-form-aside aside-warm d-flex flex-column justify-content-between">
            <div>
                <span class="badge bg-white bg-opacity-10 text-white rounded-pill px-3 py-1 mb-3">
                    Entitas Produk &middot; Create
                </span>
                <h1 class="h4 fw-bold text-white mb-2">Tambah Produk ke Katalog</h1>
                <p class="small text-white-50 mb-4">
                    Masukkan rincian produk baru beserta harga satuan dan jumlah stok awal ke dalam tabel <code>produk</code>.
                </p>

                <ul class="rule-list">
                    <li>
                        <i class="bi bi-check-circle-fill text-warning mt-1"></i>
                        <span><strong>Nama Produk</strong> wajib diisi (maksimal 100 karakter).</span>
                    </li>
                    <li>
                        <i class="bi bi-check-circle-fill text-warning mt-1"></i>
                        <span><strong>Harga</strong> harus berupa angka bulat tanpa huruf/simbol (minimal 0).</span>
                    </li>
                    <li>
                        <i class="bi bi-check-circle-fill text-warning mt-1"></i>
                        <span><strong>Stok</strong> harus berupa bilangan bulat non-negatif (<code>>= 0</code>).</span>
                    </li>
                </ul>
            </div>

            <div class="small text-white-50 pt-4 border-top border-white border-opacity-10 mt-4">
                <i class="bi bi-lock-fill me-1"></i>Validasi numerik &amp; PDO Prepared Statements
            </div>
        </div>

        <!-- Panel Form Kanan -->
        <div class="col-12 col-lg-8 split-form-body">
            <?php if (!empty($errors['general'])): ?>
                <div class="alert alert-danger rounded-3" role="alert">
                    <?= e($errors['general']) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="create_produk.php" novalidate>
                <div class="mb-4">
                    <label for="nama_produk" class="form-label fw-semibold">
                        Nama Produk <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-box-seam"></i></span>
                        <input type="text"
                               class="form-control <?= isset($errors['nama_produk']) ? 'is-invalid' : '' ?>"
                               id="nama_produk"
                               name="nama_produk"
                               maxlength="100"
                               value="<?= e($namaProduk) ?>"
                               placeholder="Contoh: Macbook Pro 1 Tb"
                               required>
                        <?php if (isset($errors['nama_produk'])): ?>
                            <div class="invalid-feedback"><?= e($errors['nama_produk']) ?></div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-12 col-md-7">
                        <label for="harga" class="form-label fw-semibold">
                            Harga Satuan <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light fw-semibold">Rp</span>
                            <input type="text"
                                   inputmode="numeric"
                                   class="form-control font-mono-num <?= isset($errors['harga']) ? 'is-invalid' : '' ?>"
                                   id="harga"
                                   name="harga"
                                   value="<?= e($hargaRaw) ?>"
                                   placeholder="10000000"
                                   required>
                            <?php if (isset($errors['harga'])): ?>
                                <div class="invalid-feedback"><?= e($errors['harga']) ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="form-text">Tulis angka murni tanpa titik/koma.</div>
                    </div>

                    <div class="col-12 col-md-5">
                        <label for="stok" class="form-label fw-semibold">
                            Stok Awal <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-stack"></i></span>
                            <input type="text"
                                   inputmode="numeric"
                                   class="form-control font-mono-num <?= isset($errors['stok']) ? 'is-invalid' : '' ?>"
                                   id="stok"
                                   name="stok"
                                   value="<?= e($stokRaw) ?>"
                                   placeholder="5"
                                   required>
                            <?php if (isset($errors['stok'])): ?>
                                <div class="invalid-feedback"><?= e($errors['stok']) ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="form-text">Bilangan bulat minimal 0.</div>
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex flex-column flex-sm-row justify-content-end gap-2">
                    <a href="index.php" class="btn btn-light border rounded-pill px-4">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-warm rounded-pill px-4">
                        <i class="bi bi-check2-circle me-1"></i>Simpan Produk
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
