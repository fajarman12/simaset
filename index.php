<?php
require_once __DIR__ . '/includes/flash.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/classes/Pengguna.php';
require_once __DIR__ . '/classes/Produk.php';

$db = new Database();
$penggunaModel = new Pengguna($db);
$produkModel = new Produk($db);

$totalPengguna = $penggunaModel->countAll();
$totalProduk = $produkModel->countAll();
$daftarPengguna = $penggunaModel->getAll();
$daftarProduk = $produkModel->getAll();

$pageTitle = 'Dashboard';
require_once __DIR__ . '/includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 fw-semibold mb-0">Dashboard SIMASET</h1>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <div class="text-muted small">Total Pengguna</div>
                <div class="fs-3 fw-semibold num"><?= $totalPengguna ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <div class="text-muted small">Total Produk</div>
                <div class="fs-3 fw-semibold num"><?= $totalProduk ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <div class="text-muted small">Waktu Query Halaman</div>
                <div class="fs-3 fw-semibold num"><?= number_format($db->getTotalQueryMs(), 2) ?> <span class="fs-6 fw-normal text-muted">ms</span></div>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Data Pengguna -->
<div class="card mb-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h2 class="h6 fw-semibold mb-0">Data Pengguna</h2>
        <a href="tambah_pengguna.php" class="btn btn-sm btn-dark">+ Tambah Pengguna</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th style="width: 170px;" class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($daftarPengguna)): ?>
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">Belum ada data pengguna.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($daftarPengguna as $i => $row): ?>
                        <tr>
                            <td class="num"><?= $i + 1 ?></td>
                            <td><?= e($row['nama']) ?></td>
                            <td><?= e($row['email']) ?></td>
                            <td class="text-end">
                                <a href="update_pengguna.php?id=<?= (int) $row['id_pengguna'] ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                                <button type="button"
                                    class="btn btn-sm btn-outline-danger btn-delete"
                                    data-url="delete.php?type=pengguna&amp;id=<?= (int) $row['id_pengguna'] ?>"
                                    data-name="<?= e($row['nama']) ?>">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Tabel Data Produk -->
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h2 class="h6 fw-semibold mb-0">Data Produk</h2>
        <a href="tambah_produk.php" class="btn btn-sm btn-dark">+ Tambah Produk</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Nama Produk</th>
                    <th class="text-end">Harga</th>
                    <th class="text-end">Stok</th>
                    <th style="width: 170px;" class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($daftarProduk)): ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada data produk.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($daftarProduk as $i => $row): ?>
                        <tr>
                            <td class="num"><?= $i + 1 ?></td>
                            <td><?= e($row['nama_produk']) ?></td>
                            <td class="text-end num">Rp <?= number_format((int) $row['harga'], 0, ',', '.') ?></td>
                            <td class="text-end num"><?= number_format((int) $row['stok'], 0, ',', '.') ?></td>
                            <td class="text-end">
                                <a href="update_produk.php?id=<?= (int) $row['id_produk'] ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                                <button type="button"
                                    class="btn btn-sm btn-outline-danger btn-delete"
                                    data-url="delete.php?type=produk&amp;id=<?= (int) $row['id_produk'] ?>"
                                    data-name="<?= e($row['nama_produk']) ?>">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>