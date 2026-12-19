<?php
$pageTitle = $pageTitle ?? 'SIMASET';
$currentPage = basename($_SERVER['PHP_SELF'] ?? 'index.php');

$isActive = static function (array $pages) use ($currentPage): string {
    return in_array($currentPage, $pages, true) ? 'active' : '';
};

$hariIndo = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
$bulanIndo = [
    1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
];
$tanggalSekarang = $hariIndo[(int) date('w')] . ', ' . date('j') . ' ' . $bulanIndo[(int) date('n')] . ' ' . date('Y');
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | SIMASET</title>

    <!-- Cegah kedipan putih saat mode gelap aktif -->
    <script>
        (function () {
            const saved = localStorage.getItem('simaset-theme');
            const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            const theme = saved || (prefersDark ? 'dark' : 'light');
            document.documentElement.setAttribute('data-bs-theme', theme);
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --sa-bg: #f5f6f8;
            --sa-surface: #ffffff;
            --sa-surface-subtle: #f8f9fb;
            --sa-border: #e6e8ec;
            --sa-text: #111827;
            --sa-muted: #6b7280;
            --sa-accent: #0f172a;
            --sa-accent-hover: #1e293b;
            --sa-accent-text: #ffffff;
            --sa-active-bg: #f1f5f9;
            --sa-shadow: 0 1px 2px rgba(15, 23, 42, 0.04), 0 4px 14px rgba(15, 23, 42, 0.03);
            --sa-sidebar-w: 252px;
        }

        [data-bs-theme="dark"] {
            --sa-bg: #0b0d12;
            --sa-surface: #12151d;
            --sa-surface-subtle: #181c26;
            --sa-border: #232836;
            --sa-text: #f3f4f6;
            --sa-muted: #9ca3af;
            --sa-accent: #f8fafc;
            --sa-accent-hover: #e2e8f0;
            --sa-accent-text: #0f172a;
            --sa-active-bg: #1f2533;
            --sa-shadow: 0 1px 2px rgba(0, 0, 0, 0.3);
        }

        * {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }

        body {
            background-color: var(--sa-bg);
            color: var(--sa-text);
            font-size: 0.925rem;
            -webkit-font-smoothing: antialiased;
        }

        .num {
            font-variant-numeric: tabular-nums;
        }

        /* Layout Shell */
        .sa-shell {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        .sa-sidebar {
            width: var(--sa-sidebar-w);
            background-color: var(--sa-surface);
            border-right: 1px solid var(--sa-border);
            position: sticky;
            top: 0;
            height: 100vh;
            flex-shrink: 0;
            padding: 1.25rem 0.9rem;
        }

        .sa-brand {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            text-decoration: none;
            color: var(--sa-text);
            padding: 0.25rem 0.5rem;
            margin-bottom: 1.5rem;
        }

        .sa-brand-mark {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background-color: var(--sa-accent);
            color: var(--sa-accent-text);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            flex-shrink: 0;
        }

        .sa-nav-label {
            font-size: 0.68rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--sa-muted);
            padding: 0 0.65rem;
            margin: 1rem 0 0.4rem;
        }

        .sa-nav-link {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            padding: 0.58rem 0.75rem;
            border-radius: 10px;
            color: var(--sa-muted);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.88rem;
            transition: background-color 0.15s ease, color 0.15s ease;
            margin-bottom: 0.2rem;
        }

        .sa-nav-link i {
            font-size: 1rem;
            width: 1.1rem;
            text-align: center;
        }

        .sa-nav-link:hover {
            background-color: var(--sa-active-bg);
            color: var(--sa-text);
        }

        .sa-nav-link.active {
            background-color: var(--sa-active-bg);
            color: var(--sa-text);
            font-weight: 600;
        }

        .sa-main {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .sa-topbar {
            background-color: rgba(255, 255, 255, 0.78);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--sa-border);
            position: sticky;
            top: 0;
            z-index: 1020;
            padding: 0.8rem 1.5rem;
        }

        [data-bs-theme="dark"] .sa-topbar {
            background-color: rgba(18, 21, 29, 0.78);
        }

        .sa-content {
            flex: 1;
            padding: 1.5rem;
            width: 100%;
            max-width: 1320px;
            margin: 0 auto;
        }

        @media (max-width: 991.98px) {
            .sa-topbar {
                padding: 0.7rem 1rem;
            }
            .sa-content {
                padding: 1rem;
            }
        }

        /* Bento Cards & Surfaces */
        .card {
            background-color: var(--sa-surface);
            border: 1px solid var(--sa-border);
            border-radius: 16px;
            box-shadow: var(--sa-shadow);
            overflow: hidden;
        }

        .card-header {
            background-color: var(--sa-surface) !important;
            border-bottom: 1px solid var(--sa-border);
        }

        .kpi-card {
            transition: transform 0.18s ease, border-color 0.18s ease;
        }

        .kpi-card:hover {
            transform: translateY(-2px);
            border-color: #cbd5e1;
        }

        [data-bs-theme="dark"] .kpi-card:hover {
            border-color: #3b4254;
        }

        .sa-icon-box {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background-color: var(--sa-surface-subtle);
            border: 1px solid var(--sa-border);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            color: var(--sa-text);
            flex-shrink: 0;
        }

        .sa-icon-btn {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            border: 1px solid var(--sa-border);
            background-color: var(--sa-surface);
            color: var(--sa-text);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.15s ease;
        }

        .sa-icon-btn:hover {
            background-color: var(--sa-active-bg);
            color: var(--sa-text);
        }

        /* Buttons adapted to theme */
        .btn-dark {
            background-color: var(--sa-accent);
            border-color: var(--sa-accent);
            color: var(--sa-accent-text);
            border-radius: 10px;
            font-weight: 500;
        }

        .btn-dark:hover {
            background-color: var(--sa-accent-hover);
            border-color: var(--sa-accent-hover);
            color: var(--sa-accent-text);
        }

        .btn-outline-secondary,
        .btn-outline-danger {
            border-radius: 10px;
            font-weight: 500;
        }

        /* Segmented Control */
        .sa-segmented {
            display: inline-flex;
            background-color: var(--sa-surface);
            border: 1px solid var(--sa-border);
            border-radius: 12px;
            padding: 4px;
            gap: 2px;
        }

        .sa-segmented .btn {
            border: 0;
            border-radius: 8px;
            padding: 0.36rem 0.9rem;
            font-size: 0.84rem;
            font-weight: 500;
            color: var(--sa-muted);
            background: transparent;
        }

        .sa-segmented .btn.active {
            background-color: var(--sa-accent);
            color: var(--sa-accent-text);
        }

        /* Search Input */
        .sa-search-wrap {
            position: relative;
        }

        .sa-search-wrap i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--sa-muted);
            pointer-events: none;
        }

        .sa-search-wrap .form-control {
            padding-left: 2.3rem;
            border-radius: 12px;
            border-color: var(--sa-border);
            background-color: var(--sa-surface);
            font-size: 0.875rem;
        }

        .sa-search-wrap .form-control:focus {
            border-color: #64748b;
            box-shadow: 0 0 0 3px rgba(100, 116, 139, 0.14);
        }

        /* Tables */
        .table {
            --bs-table-bg: transparent;
            --bs-table-border-color: var(--sa-border);
            margin-bottom: 0;
        }

        .table thead th {
            background-color: var(--sa-surface-subtle) !important;
            color: var(--sa-muted);
            font-size: 0.72rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            padding: 0.8rem 1.25rem;
            border-bottom: 1px solid var(--sa-border);
            white-space: nowrap;
        }

        .table tbody td {
            padding: 0.9rem 1.25rem;
            vertical-align: middle;
            font-size: 0.89rem;
        }

        .table-hover > tbody > tr:hover > * {
            background-color: var(--sa-surface-subtle);
        }

        /* Soft Status Pills */
        .sa-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.28rem 0.65rem;
            border-radius: 999px;
            white-space: nowrap;
        }

        .sa-pill-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background-color: currentColor;
        }

        .sa-pill-success {
            background-color: rgba(16, 185, 129, 0.12);
            color: #059669;
        }

        .sa-pill-warning {
            background-color: rgba(245, 158, 11, 0.14);
            color: #d97706;
        }

        .sa-pill-danger {
            background-color: rgba(239, 68, 68, 0.12);
            color: #dc2626;
        }

        [data-bs-theme="dark"] .sa-pill-success { color: #34d399; }
        [data-bs-theme="dark"] .sa-pill-warning { color: #fbbf24; }
        [data-bs-theme="dark"] .sa-pill-danger  { color: #f87171; }

        /* User Avatar Initials */
        .sa-avatar {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            font-size: 0.78rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        /* Action buttons in table */
        .sa-row-btn {
            padding: 0.3rem 0.6rem;
            font-size: 0.78rem;
            border-radius: 8px;
        }

        /* System Status Box in Sidebar */
        .sa-sys-box {
            background-color: var(--sa-surface-subtle);
            border: 1px solid var(--sa-border);
            border-radius: 12px;
            padding: 0.75rem;
            font-size: 0.78rem;
        }

        /* Dark Mode fixes for inherited Bootstrap utility classes in form pages */
        [data-bs-theme="dark"] .bg-white {
            background-color: var(--sa-surface) !important;
        }

        [data-bs-theme="dark"] .table-light {
            --bs-table-bg: var(--sa-surface-subtle);
            --bs-table-color: var(--sa-muted);
        }

        /* Footer */
        .sa-footer {
            background-color: var(--sa-surface);
            border-top: 1px solid var(--sa-border);
            padding: 0.85rem 1.5rem;
        }

        /* Thin Progress Bar */
        .sa-progress {
            height: 6px;
            border-radius: 999px;
            background-color: var(--sa-surface-subtle);
            overflow: hidden;
        }

        .sa-progress > div {
            height: 100%;
            border-radius: 999px;
            transition: width 0.35s ease;
        }

        /* SweetAlert2 Rounded Polish */
        .swal2-popup {
            border-radius: 16px !important;
            border: 1px solid var(--sa-border) !important;
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif !important;
        }
    </style>
</head>
<body>

<div class="sa-shell">
    <!-- Sidebar Desktop -->
    <aside class="sa-sidebar d-none d-lg-flex flex-column">
        <a href="index.php" class="sa-brand">
            <span class="sa-brand-mark"><i class="bi bi-layers-half"></i></span>
            <div>
                <div class="fw-bold lh-1" style="font-size: 0.98rem; letter-spacing: -0.02em;">SIMASET</div>
                <div class="text-muted" style="font-size: 0.7rem; margin-top: 2px;">Manajemen Data</div>
            </div>
        </a>

        <div class="sa-nav-label">Utama</div>
        <a href="index.php" class="sa-nav-link <?= $isActive(['index.php']) ?>">
            <i class="bi bi-grid-1x2"></i>
            <span>Dashboard</span>
        </a>

        <div class="sa-nav-label">Input Data</div>
        <a href="tambah_pengguna.php" class="sa-nav-link <?= $isActive(['tambah_pengguna.php', 'update_pengguna.php']) ?>">
            <i class="bi bi-person-plus"></i>
            <span>Kelola Pengguna</span>
        </a>
        <a href="tambah_produk.php" class="sa-nav-link <?= $isActive(['tambah_produk.php', 'update_produk.php']) ?>">
            <i class="bi bi-box-seam"></i>
            <span>Kelola Produk</span>
        </a>

        <div class="mt-auto">
            <div class="sa-sys-box">
                <div class="d-flex align-items-center justify-content-between mb-1">
                    <span class="fw-semibold">Database</span>
                    <span class="sa-pill sa-pill-success" style="font-size: 0.68rem; padding: 0.14rem 0.45rem;">
                        <span class="sa-pill-dot"></span> Aktif
                    </span>
                </div>
                <div class="text-muted">MySQL &bull; PDO Prepared</div>
                <div class="text-muted">Target query &lt; 1.000 ms</div>
            </div>
        </div>
    </aside>

    <!-- Offcanvas Sidebar Mobile -->
    <div class="offcanvas offcanvas-start" tabindex="-1" id="mobileSidebar" style="width: 260px; background-color: var(--sa-surface); border-right: 1px solid var(--sa-border);">
        <div class="offcanvas-header border-bottom" style="border-color: var(--sa-border) !important;">
            <a href="index.php" class="sa-brand mb-0">
                <span class="sa-brand-mark"><i class="bi bi-layers-half"></i></span>
                <span class="fw-bold">SIMASET</span>
            </a>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column p-3">
            <div class="sa-nav-label mt-0">Utama</div>
            <a href="index.php" class="sa-nav-link <?= $isActive(['index.php']) ?>">
                <i class="bi bi-grid-1x2"></i>
                <span>Dashboard</span>
            </a>
            <div class="sa-nav-label">Input Data</div>
            <a href="tambah_pengguna.php" class="sa-nav-link <?= $isActive(['tambah_pengguna.php', 'update_pengguna.php']) ?>">
                <i class="bi bi-person-plus"></i>
                <span>Kelola Pengguna</span>
            </a>
            <a href="tambah_produk.php" class="sa-nav-link <?= $isActive(['tambah_produk.php', 'update_produk.php']) ?>">
                <i class="bi bi-box-seam"></i>
                <span>Kelola Produk</span>
            </a>
        </div>
    </div>

    <!-- Main Area -->
    <div class="sa-main">
        <header class="sa-topbar">
            <div class="d-flex align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-2 min-w-0">
                    <button type="button" class="sa-icon-btn d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-label="Buka menu">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <div class="text-truncate">
                        <div class="fw-semibold text-truncate" style="font-size: 0.95rem;"><?= e($pageTitle) ?></div>
                        <div class="text-muted d-none d-sm-block" style="font-size: 0.74rem;"><?= e($tanggalSekarang) ?></div>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="sa-icon-btn js-theme-toggle" title="Ganti tema terang/gelap" aria-label="Ganti tema">
                        <i class="bi bi-moon-stars js-theme-icon"></i>
                    </button>
                </div>
            </div>
        </header>

        <main class="sa-content">