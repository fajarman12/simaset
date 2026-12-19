<?php
require_once __DIR__ . '/includes/flash.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/classes/Pengguna.php';

$db = new Database();
$penggunaModel = new Pengguna($db);

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id <= 0) {
    setFlash('error', 'ID Tidak Valid', 'Parameter ID pengguna tidak ditemukan atau tidak valid.');
    redirect('index.php');
}

$data = $penggunaModel->getById($id);
if ($data === null) {
    setFlash('error', 'Tidak Ditemukan', 'Data pengguna yang diminta tidak ada di database.');
    redirect('index.php');
}

$nama = $data['nama'];
$email = $data['email'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim((string) ($_POST['nama'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));

    $errors = Pengguna::validate($nama, $email);

    if (empty($errors) && $penggunaModel->emailExists($email, $id)) {
        $errors[] = 'Email sudah digunakan oleh pengguna lain.';
    }

    if (!empty($errors)) {
        setFlash('error', 'Validasi Gagal', implode(' ', $errors));
    } else {
        try {
            $penggunaModel->update($id, $nama, $email);
            $ms = $db->getTotalQueryMs();
            setFlash('success', 'Berhasil', "Data pengguna berhasil diperbarui ({$ms} ms).");
            redirect('index.php');
        } catch (PDOException $e) {
            error_log('Update Pengguna Error: ' . $e->getMessage());
            $msg = $e->getCode() === '23000'
                ? 'Email sudah terdaftar di sistem.'
                : 'Terjadi kesalahan saat memperbarui data pengguna.';
            setFlash('error', 'Gagal Memperbarui', $msg);
        }
    }
}

$pageTitle = 'Update Pengguna';
require_once __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white py-3">
                <h1 class="h6 fw-semibold mb-0">Edit Pengguna</h1>
            </div>
            <div class="card-body">
                <form method="POST" action="update_pengguna.php?id=<?= (int) $id ?>" novalidate>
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
                        <button type="submit" class="btn btn-dark">Simpan Perubahan</button>
                        <a href="index.php" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>