<?php

class Produk
{
    private Database $db;
    private PDO $conn;

    public function __construct(Database $db)
    {
        $this->db = $db;
        $this->conn = $db->getConnection();
    }

    public static function validate(string $namaProduk, string $hargaRaw, string $stokRaw): array
    {
        $errors = [];
        $namaProduk = trim($namaProduk);
        $hargaRaw = trim($hargaRaw);
        $stokRaw = trim($stokRaw);

        if ($namaProduk === '') {
            $errors[] = 'Nama produk wajib diisi.';
        } elseif (mb_strlen($namaProduk) > 100) {
            $errors[] = 'Nama produk maksimal 100 karakter.';
        }

        $harga = filter_var($hargaRaw, FILTER_VALIDATE_INT);
        if ($hargaRaw === '' || $harga === false) {
            $errors[] = 'Harga harus berupa bilangan bulat yang valid.';
        } elseif ($harga < 0) {
            $errors[] = 'Harga tidak boleh bernilai negatif.';
        } elseif ($harga > 2147483647) {
            $errors[] = 'Harga melebihi batas maksimum tipe INT.';
        }

        $stok = filter_var($stokRaw, FILTER_VALIDATE_INT);
        if ($stokRaw === '' || $stok === false) {
            $errors[] = 'Stok harus berupa bilangan bulat yang valid.';
        } elseif ($stok < 0) {
            $errors[] = 'Stok tidak boleh bernilai negatif.';
        } elseif ($stok > 2147483647) {
            $errors[] = 'Stok melebihi batas maksimum tipe INT.';
        }

        return $errors;
    }

    public function getAll(): array
    {
        $start = microtime(true);
        $stmt = $this->conn->query(
            'SELECT id_produk, nama_produk, harga, stok FROM produk ORDER BY id_produk DESC'
        );
        $rows = $stmt->fetchAll();
        $this->db->recordQueryTime($start);

        return $rows;
    }

    public function countAll(): int
    {
        $start = microtime(true);
        $stmt = $this->conn->query('SELECT COUNT(*) FROM produk');
        $count = (int) $stmt->fetchColumn();
        $this->db->recordQueryTime($start);

        return $count;
    }

    public function getById(int $id): ?array
    {
        $start = microtime(true);
        $stmt = $this->conn->prepare(
            'SELECT id_produk, nama_produk, harga, stok FROM produk WHERE id_produk = :id'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        $this->db->recordQueryTime($start);

        return $row ?: null;
    }

    public function create(string $namaProduk, int $harga, int $stok): bool
    {
        $start = microtime(true);
        $stmt = $this->conn->prepare(
            'INSERT INTO produk (nama_produk, harga, stok) VALUES (:nama_produk, :harga, :stok)'
        );
        $ok = $stmt->execute([
            ':nama_produk' => trim($namaProduk),
            ':harga'       => $harga,
            ':stok'        => $stok,
        ]);
        $this->db->recordQueryTime($start);

        return $ok;
    }

    public function update(int $id, string $namaProduk, int $harga, int $stok): bool
    {
        $start = microtime(true);
        $stmt = $this->conn->prepare(
            'UPDATE produk SET nama_produk = :nama_produk, harga = :harga, stok = :stok WHERE id_produk = :id'
        );
        $ok = $stmt->execute([
            ':nama_produk' => trim($namaProduk),
            ':harga'       => $harga,
            ':stok'        => $stok,
            ':id'          => $id,
        ]);
        $this->db->recordQueryTime($start);

        return $ok;
    }

    public function delete(int $id): bool
    {
        $start = microtime(true);
        $stmt = $this->conn->prepare('DELETE FROM produk WHERE id_produk = :id');
        $stmt->execute([':id' => $id]);
        $this->db->recordQueryTime($start);

        return $stmt->rowCount() > 0;
    }
}