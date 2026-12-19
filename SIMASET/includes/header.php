<?php
/**
 * Header & Sidebar Shell Template SIMASET
 * Menggunakan Bootstrap 5 Offcanvas Sidebar (Responsif Desktop & Mobile)
 */
$pageTitle  = $pageTitle ?? 'SIMASET — Sistem Manajemen Multi-Tabel';
$activePage = $activePage ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <!-- Typography: Plus Jakarta Sans & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5.3.3 & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Custom Editorial Workspace CSS -->
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="app-shell">
    <!-- Sidebar Desktop & Offcanvas Mobile -->
    <aside class="app-sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="sidebarSimaset" aria-labelledby="sidebarLabel">
        <div class="offcanvas-header d-lg-none border-bottom border-secondary border-opacity-25">
            <div class="d-flex align-items-center gap-2" id="sidebarLabel">
                <span class="brand-mark">SM</span>
                <div>
                    <div class="fw-bold text-white lh-1">SIMASET</div>
                    <small class="text-white-50" style="font-size: 0.72rem;">Panel Admin</small>
                </div>
            </div>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#sidebarSimaset" aria-label="Tutup menu"></button>
        </div>

        <div class="offcanvas-body d-flex flex-column p-3 h-100">
            <!-- Brand Desktop -->
            <a href="index.php" class="d-none d-lg-flex align-items-center gap-3 text-decoration-none px-2 py-2 mb-4">
                <span class="brand-mark">SM</span>
                <div>
                    <div class="fw-extrabold text-white fs-5 lh-1">SIMASET</div>
                    <small class="text-white-50" style="font-size: 0.74rem;">Manajemen Data Multi-Tabel</small>
                </div>
            </a>

            <div class="sidebar-section-label">Menu Utama</div>
            <nav class="nav flex-column sidebar-nav gap-1">
                <a class="nav-link <?= $activePage === 'dashboard' ? 'active' : '' ?>" href="index.php">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>Ringkasan &amp; Data</span>
                </a>
                <a class="nav-link <?= $activePage === 'pengguna' ? 'active' : '' ?>" href="create_pengguna.php">
                    <i class="bi bi-person-plus-fill"></i>
                    <span>Input Pengguna</span>
                </a>
                <a class="nav-link <?= $activePage === 'produk' ? 'active' : '' ?>" href="create_produk.php">
                    <i class="bi bi-bag-plus-fill"></i>
                    <span>Input Produk</span>
                </a>
            </nav>
        </div>
    </aside>

    <!-- Konten Utama -->
    <div class="app-content-wrap">
        <!-- Topbar Khusus Mobile / Tablet -->
        <header class="mobile-topbar d-lg-none px-3 py-2 d-flex align-items-center justify-content-between sticky-top">
            <a href="index.php" class="d-flex align-items-center gap-2 text-decoration-none text-white">
                <span class="brand-mark" style="width: 34px; height: 34px; font-size: 0.88rem;">SM</span>
                <span class="fw-bold">SIMASET</span>
            </a>
            <button class="btn btn-outline-light btn-sm" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarSimaset" aria-controls="sidebarSimaset">
                <i class="bi bi-list me-1"></i> Menu
            </button>
        </header>

        <main class="app-main">
            <div class="container-xxl px-0">
