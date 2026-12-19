<?php
require_once __DIR__ . '/includes/flash.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/classes/Produk.php';

$db = new Database();
$produkModel = new Produk($db);

$namaProduk = '';
$hargaRaw = '';
$stokRaw = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namaProduk = trim((string) ($_POST['nama_produk'] ?? ''));
    $hargaRaw = trim((string) ($_POST['harga'] ?? ''));
    $stokRaw = trim((string) ($_POST['stok'] ?? ''));

    $errors = Produk::validate($namaProduk, $hargaRaw, $stokRaw);

    if (!empty($errors)) {
        setFlash('error', 'Validasi Gagal', implode(' ', $errors));
    } else {
        try {
            $produkModel->create($namaProduk, (int) $hargaRaw, (int) $stokRaw);
            $ms = $db->getTotalQueryMs();
            setFlash('success', 'Berhasil', "Data produk berhasil disimpan ({$ms} ms).");
            redirect('index.php');
        } catch (PDOException $e) {
            error_log('Create Produk Error: ' . $e->getMessage());
            setFlash('error', 'Gagal Menyimpan', 'Terjadi kesalahan saat menyimpan data produk.');
        }
    }
}

$pageTitle = 'Tambah Produk';
require_once __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white py-3">
                <h1 class="h6 fw-semibold mb-0">Tambah Produk</h1>
            </div>
            <div class="card-body">
                <form method="POST" action="tambah_produk.php" novalidate>
                    <div class="mb-3">
                        <label for="nama_produk" class="form-label">Nama Produk</label>
                        <input type="text" class="form-control" id="nama_produk" name="nama_produk"
                               maxlength="100" required value="<?= e($namaProduk) ?>">
                    </div>
                    <div class="mb-3">
                        <label for="harga" class="form-label">Harga (Rp)</label>
                        <input type="number" class="form-control num" id="harga" name="harga"
                               min="0" step="1" required value="<?= e($hargaRaw) ?>">
                    </div>
                    <div class="mb-4">
                        <label for="stok" class="form-label">Stok</label>
                        <input type="number" class="form-control num" id="stok" name="stok"
                               min="0" step="1" required value="<?= e($stokRaw) ?>">
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-dark">Simpan</button>
                        <a href="index.php" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>