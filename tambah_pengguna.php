<?php
require_once __DIR__ . '/includes/flash.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/classes/Pengguna.php';

$db = new Database();
$penggunaModel = new Pengguna($db);

$nama = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim((string) ($_POST['nama'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));

    $errors = Pengguna::validate($nama, $email);

    if (empty($errors) && $penggunaModel->emailExists($email)) {
        $errors[] = 'Email sudah terdaftar, gunakan email lain.';
    }

    if (!empty($errors)) {
        setFlash('error', 'Validasi Gagal', implode(' ', $errors));
    } else {
        try {
            $penggunaModel->create($nama, $email);
            $ms = $db->getTotalQueryMs();
            setFlash('success', 'Berhasil', "Data pengguna berhasil disimpan ({$ms} ms).");
            redirect('index.php');
        } catch (PDOException $e) {
            error_log('Create Pengguna Error: ' . $e->getMessage());
            $msg = $e->getCode() === '23000'
                ? 'Email sudah terdaftar di sistem.'
                : 'Terjadi kesalahan saat menyimpan data pengguna.';
            setFlash('error', 'Gagal Menyimpan', $msg);
        }
    }
}

$pageTitle = 'Tambah Pengguna';
require_once __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white py-3">
                <h1 class="h6 fw-semibold mb-0">Tambah Pengguna</h1>
            </div>
            <div class="card-body">
                <form method="POST" action="tambah_pengguna.php" novalidate>
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" id="nama" name="nama"
                               maxlength="100" required value="<?= e($nama) ?>">
                    </div>
                    <div class="mb-4">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email"
                               maxlength="100" required value="<?= e($email) ?>">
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