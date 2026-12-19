<?php
require_once __DIR__ . '/includes/flash.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/classes/Pengguna.php';
require_once __DIR__ . '/classes/Produk.php';

$allowedTypes = ['pengguna', 'produk'];
$type = (string) ($_GET['type'] ?? '');
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!in_array($type, $allowedTypes, true) || !$id || $id <= 0) {
    setFlash('error', 'Akses Tidak Valid', 'Parameter penghapusan tidak lengkap atau tabel tidak diizinkan.');
    redirect('index.php');
}

$db = new Database();

try {
    $model = $type === 'pengguna' ? new Pengguna($db) : new Produk($db);
    $deleted = $model->delete($id);
    $ms = $db->getTotalQueryMs();

    if ($deleted) {
        $label = $type === 'pengguna' ? 'Data pengguna' : 'Data produk';
        setFlash('success', 'Berhasil Dihapus', "{$label} telah dihapus ({$ms} ms).");
    } else {
        setFlash('error', 'Tidak Ditemukan', 'Data yang ingin dihapus sudah tidak ada di database.');
    }
} catch (PDOException $e) {
    error_log('Delete Error: ' . $e->getMessage());
    setFlash('error', 'Gagal Menghapus', 'Terjadi kesalahan pada server saat menghapus data.');
}

redirect('index.php');