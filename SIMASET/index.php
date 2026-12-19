<?php
/**
 * Halaman Utama SIMASET (Read Data Pengguna & Produk)
 * Memenuhi FR-U.1, FR-P.1, NFR-I.6 (Prepared Statements), NFR-I.7, NFR-I.8, NFR-I.9
 */

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/helpers.php';

$pdo = getDbConnection();

$stmtPengguna = $pdo->prepare('SELECT id_pengguna, nama, email FROM pengguna ORDER BY id_pengguna ASC');
$stmtPengguna->execute();
$daftarPengguna = $stmtPengguna->fetchAll();

$stmtProduk = $pdo->prepare('SELECT id_produk, nama_produk, harga, stok FROM produk ORDER BY id_produk ASC');
$stmtProduk->execute();
$daftarProduk = $stmtProduk->fetchAll();

// Ringkasan statistik
$totalPengguna = count($daftarPengguna);
$totalProduk   = count($daftarProduk);
$totalStok     = 0;
foreach ($daftarProduk as $p) {
    $totalStok += (int) $p['stok'];
}

$pageTitle  = 'Ringkasan & Data — SIMASET';
$activePage = 'dashboard';

require_once __DIR__ . '/includes/header.php';
?>

<!-- Hero Panel & Strip Metrik Terpadu -->
<section class="hero-panel mb-4">
    <div>
        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
            <span class="entity-tag entity-tag-teal">
                <i class="bi bi-layers-fill"></i> Ruang Kerja Admin
            </span>
        </div>
        <h1 class="h3 fw-bold mb-1">Panel Manajemen SIMASET</h1>
        <p class="text-muted mb-0 small">
            Kelola entitas <strong>Pengguna</strong> dan <strong>Produk</strong> dalam satu tampilan terpadu.
        </p>
    </div>

    <div class="metric-strip">
        <div class="metric-item">
            <span class="metric-label">Pengguna Terdaftar</span>
            <span class="metric-value font-mono-num"><?= $totalPengguna ?></span>
        </div>
        <div class="metric-item">
            <span class="metric-label">Jenis Produk</span>
            <span class="metric-value font-mono-num"><?= $totalProduk ?></span>
        </div>
        <div class="metric-item">
            <span class="metric-label">Akumulasi Stok</span>
            <span class="metric-value font-mono-num"><?= number_format($totalStok, 0, ',', '.') ?> <small class="fs-6 fw-normal text-muted">unit</small></span>
        </div>
    </div>
</section>

<!-- Bar Kontrol Filter Tampilan -->
<div class="mb-3">
    <div class="view-switcher" role="group" aria-label="Filter tampilan tabel">
        <button type="button" class="btn active" data-view-filter="all">Semua Tabel</button>
        <button type="button" class="btn" data-view-filter="pengguna">Pengguna (<?= $totalPengguna ?>)</button>
        <button type="button" class="btn" data-view-filter="produk">Produk (<?= $totalProduk ?>)</button>
    </div>
</div>

<!-- ===================================================================== -->
<!-- PANEL 1: MANAJEMEN ENTITAS PENGGUNA (FR-U.1 .. FR-U.5)                -->
<!-- ===================================================================== -->
<section id="panel-pengguna" class="data-panel mb-4" aria-labelledby="heading-pengguna">
    <div class="data-panel-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <span class="entity-tag entity-tag-teal mb-1">Entitas 01 &middot; Tabel pengguna</span>
            <h2 id="heading-pengguna" class="h5 fw-bold mb-0">Direktori Pengguna</h2>
        </div>
        <div class="d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center gap-2">
            <div class="position-relative search-pill" style="width: 235px;">
                <i class="bi bi-search search-pill-icon"></i>
                <input type="search" class="form-control form-control-sm" placeholder="Filter nama atau email..."
                       data-table-search="tbody-pengguna" aria-label="Cari pengguna">
            </div>
            <a href="create_pengguna.php" class="btn btn-outline-dark btn-sm rounded-pill px-3">
                <i class="bi bi-plus-lg me-1"></i>Baru
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-editorial align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 84px;">ID</th>
                    <th>Pengguna</th>
                    <th>Alamat Email</th>
                    <th class="text-end" style="width: 175px;">Aksi</th>
                </tr>
            </thead>
            <tbody id="tbody-pengguna">
                <?php if (empty($daftarPengguna)): ?>
                    <tr>
                        <td colspan="4" class="text-center empty-state">
                            <div class="empty-state-icon"><i class="bi bi-people"></i></div>
                            <div class="fw-bold text-dark">Tidak ada data...</div>
                            <small>Belum ada pengguna yang tersimpan. Mulai dengan klik <strong>Tambah Pengguna</strong>.</small>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($daftarPengguna as $user): ?>
                        <?php
                        $namaStr = (string) $user['nama'];
                        $inisial = strtoupper(substr(trim($namaStr), 0, 1) ?: '?');
                        ?>
                        <tr data-searchable="true">
                            <td>
                                <span class="badge text-bg-light border font-mono-num text-secondary">
                                    #<?= (int) $user['id_pengguna'] ?>
                                </span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="avatar-initial"><?= e($inisial) ?></span>
                                    <span class="fw-semibold"><?= e($namaStr) ?></span>
                                </div>
                            </td>
                            <td>
                                <a href="mailto:<?= e($user['email']) ?>" class="text-decoration-none text-secondary">
                                    <i class="bi bi-envelope me-1 small"></i><?= e($user['email']) ?>
                                </a>
                            </td>
                            <td class="text-end">
                                <div class="action-group">
                                    <a href="update_pengguna.php?id=<?= (int) $user['id_pengguna'] ?>"
                                       class="btn btn-light border btn-sm rounded-pill px-3"
                                       title="Edit Pengguna">
                                        <i class="bi bi-pencil me-1 text-primary"></i>Edit
                                    </a>
                                    <button type="button"
                                            class="btn btn-outline-danger btn-sm rounded-pill px-3 btn-delete"
                                            data-entity="Pengguna"
                                            data-name="<?= e($namaStr) ?>"
                                            data-url="delete.php?table=pengguna&amp;id=<?= (int) $user['id_pengguna'] ?>"
                                            title="Hapus Pengguna">
                                        <i class="bi bi-trash3 me-1"></i>Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <tr class="no-search-results" style="display: none;">
                        <td colspan="4" class="text-center py-4 text-muted">
                            Tidak ditemukan pengguna yang cocok dengan kata kunci pencarian.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<!-- ===================================================================== -->
<!-- PANEL 2: MANAJEMEN ENTITAS PRODUK (FR-P.1 .. FR-P.5)                  -->
<!-- ===================================================================== -->
<section id="panel-produk" class="data-panel mb-2" aria-labelledby="heading-produk">
    <div class="data-panel-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <span class="entity-tag entity-tag-warm mb-1">Entitas 02 &middot; Tabel produk</span>
            <h2 id="heading-produk" class="h5 fw-bold mb-0">Katalog &amp; Stok Produk</h2>
        </div>
        <div class="d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center gap-2">
            <div class="position-relative search-pill" style="width: 235px;">
                <i class="bi bi-search search-pill-icon"></i>
                <input type="search" class="form-control form-control-sm" placeholder="Filter produk atau harga..."
                       data-table-search="tbody-produk" aria-label="Cari produk">
            </div>
            <a href="create_produk.php" class="btn btn-outline-dark btn-sm rounded-pill px-3">
                <i class="bi bi-plus-lg me-1"></i>Baru
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-editorial align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 84px;">ID</th>
                    <th>Nama Produk</th>
                    <th>Harga Satuan</th>
                    <th style="width: 155px;">Ketersediaan</th>
                    <th class="text-end" style="width: 175px;">Aksi</th>
                </tr>
            </thead>
            <tbody id="tbody-produk">
                <?php if (empty($daftarProduk)): ?>
                    <tr>
                        <td colspan="5" class="text-center empty-state">
                            <div class="empty-state-icon"><i class="bi bi-box-seam"></i></div>
                            <div class="fw-bold text-dark">Tidak ada data...</div>
                            <small>Belum ada produk yang tersimpan. Mulai dengan klik <strong>Tambah Produk</strong>.</small>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($daftarProduk as $produk): ?>
                        <?php
                        $stokVal = (int) $produk['stok'];
                        if ($stokVal === 0) {
                            $stockClass = 'stock-empty';
                            $stockLabel = 'Habis (0)';
                        } elseif ($stokVal <= 5) {
                            $stockClass = 'stock-low';
                            $stockLabel = number_format($stokVal, 0, ',', '.') . ' unit';
                        } else {
                            $stockClass = 'stock-ok';
                            $stockLabel = number_format($stokVal, 0, ',', '.') . ' unit';
                        }
                        ?>
                        <tr data-searchable="true">
                            <td>
                                <span class="badge text-bg-light border font-mono-num text-secondary">
                                    #<?= (int) $produk['id_produk'] ?>
                                </span>
                            </td>
                            <td class="fw-semibold"><?= e($produk['nama_produk']) ?></td>
                            <td class="font-mono-num fw-semibold text-nowrap"><?= e(formatRupiah((int) $produk['harga'])) ?></td>
                            <td>
                                <span class="stock-pill <?= $stockClass ?>">
                                    <span class="stock-dot"></span>
                                    <?= e($stockLabel) ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="action-group">
                                    <a href="update_produk.php?id=<?= (int) $produk['id_produk'] ?>"
                                       class="btn btn-light border btn-sm rounded-pill px-3"
                                       title="Edit Produk">
                                        <i class="bi bi-pencil me-1 text-primary"></i>Edit
                                    </a>
                                    <button type="button"
                                            class="btn btn-outline-danger btn-sm rounded-pill px-3 btn-delete"
                                            data-entity="Produk"
                                            data-name="<?= e($produk['nama_produk']) ?>"
                                            data-url="delete.php?table=produk&amp;id=<?= (int) $produk['id_produk'] ?>"
                                            title="Hapus Produk">
                                        <i class="bi bi-trash3 me-1"></i>Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <tr class="no-search-results" style="display: none;">
                        <td colspan="5" class="text-center py-4 text-muted">
                            Tidak ditemukan produk yang cocok dengan kata kunci pencarian.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
