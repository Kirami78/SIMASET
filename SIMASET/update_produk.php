<?php
/**
 * Ubah Data Produk (Update - FR-P.3)
 * Memenuhi FR-P.3, FR-C.1, FR-C.3, NFR-I.6, NFR-I.8, NFR-I.10
 * Skenario Black Box: 8.C.2 (stok negatif -1 ditolak), 8.C.3 (Batal), 8.E.3 (ID tidak ditemukan)
 */

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/helpers.php';

$pdo = getDbConnection();

$id = parsePositiveInt($_GET['id'] ?? $_POST['id'] ?? null);
if ($id === null) {
    setFlash('error', 'Parameter Tidak Valid', 'ID produk tidak valid atau tidak disertakan.');
    redirect('index.php');
}

$stmtFind = $pdo->prepare('SELECT id_produk, nama_produk, harga, stok FROM produk WHERE id_produk = ? LIMIT 1');
$stmtFind->execute([$id]);
$produk = $stmtFind->fetch();

if (!$produk) {
    setFlash('error', 'Data Tidak Ditemukan', "Data produk dengan ID {$id} tidak ditemukan.");
    redirect('index.php');
}

$namaProduk = (string) $produk['nama_produk'];
$hargaRaw   = (string) $produk['harga'];
$stokRaw    = (string) $produk['stok'];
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
            $stmtUpdate = $pdo->prepare(
                'UPDATE produk SET nama_produk = ?, harga = ?, stok = ? WHERE id_produk = ?'
            );
            $stmtUpdate->execute([
                $namaProduk,
                $validation['harga'],
                $validation['stok'],
                $id,
            ]);

            setFlash('success', 'Berhasil!', 'Data produk berhasil diperbarui.');
            redirect('index.php');
        } catch (PDOException $e) {
            $errors['general'] = 'Terjadi kesalahan saat memperbarui data produk.';
        }
    }

    $formErrors = array_values($errors);
}

$pageTitle  = "Edit Produk #{$id} — SIMASET";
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
        <div class="col-12 col-lg-4 split-form-aside aside-edit d-flex flex-column justify-content-between">
            <div>
                <span class="badge bg-white bg-opacity-10 text-white rounded-pill px-3 py-1 mb-3 font-mono-num">
                    Update &middot; ID #<?= $id ?>
                </span>
                <h1 class="h4 fw-bold text-white mb-2">Perbarui Data Produk</h1>
                <p class="small text-white-50 mb-4">
                    Sesuaikan nama produk, harga satuan, atau jumlah stok yang tersedia. Klik <strong>Batal</strong> untuk kembali tanpa menyimpan perubahan.
                </p>

                <ul class="rule-list">
                    <li>
                        <i class="bi bi-info-circle-fill text-warning mt-1"></i>
                        <span>Harga dan stok wajib berupa angka bulat <code>>= 0</code>.</span>
                    </li>
                    <li>
                        <i class="bi bi-info-circle-fill text-warning mt-1"></i>
                        <span>Nilai negatif (misal <code>-1</code>) akan otomatis ditolak sistem.</span>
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

            <form method="POST" action="update_produk.php?id=<?= $id ?>" novalidate>
                <input type="hidden" name="id" value="<?= $id ?>">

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
                                   required>
                            <?php if (isset($errors['harga'])): ?>
                                <div class="invalid-feedback"><?= e($errors['harga']) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="col-12 col-md-5">
                        <label for="stok" class="form-label fw-semibold">
                            Stok Tersedia <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-stack"></i></span>
                            <input type="text"
                                   inputmode="numeric"
                                   class="form-control font-mono-num <?= isset($errors['stok']) ? 'is-invalid' : '' ?>"
                                   id="stok"
                                   name="stok"
                                   value="<?= e($stokRaw) ?>"
                                   required>
                            <?php if (isset($errors['stok'])): ?>
                                <div class="invalid-feedback"><?= e($errors['stok']) ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="form-text">Stok harus >= 0.</div>
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex flex-column flex-sm-row justify-content-end gap-2">
                    <a href="index.php" class="btn btn-light border rounded-pill px-4">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-warm rounded-pill px-4">
                        <i class="bi bi-check2-circle me-1"></i>Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
