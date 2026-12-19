<?php

class Pengguna
{
    private Database $db;
    private PDO $conn;

    public function __construct(Database $db)
    {
        $this->db = $db;
        $this->conn = $db->getConnection();
    }

    public static function validate(string $nama, string $email): array
    {
        $errors = [];
        $nama = trim($nama);
        $email = trim($email);

        if ($nama === '') {
            $errors[] = 'Nama pengguna wajib diisi.';
        } elseif (mb_strlen($nama) > 100) {
            $errors[] = 'Nama pengguna maksimal 100 karakter.';
        }

        if ($email === '') {
            $errors[] = 'Email wajib diisi.';
        } elseif (mb_strlen($email) > 100) {
            $errors[] = 'Email maksimal 100 karakter.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Format email tidak valid.';
        }

        return $errors;
    }

    public function getAll(): array
    {
        $start = microtime(true);
        $stmt = $this->conn->query('SELECT id_pengguna, nama, email FROM pengguna ORDER BY id_pengguna DESC');
        $rows = $stmt->fetchAll();
        $this->db->recordQueryTime($start);

        return $rows;
    }

    public function countAll(): int
    {
        $start = microtime(true);
        $stmt = $this->conn->query('SELECT COUNT(*) FROM pengguna');
        $count = (int) $stmt->fetchColumn();
        $this->db->recordQueryTime($start);

        return $count;
    }

    public function getById(int $id): ?array
    {
        $start = microtime(true);
        $stmt = $this->conn->prepare('SELECT id_pengguna, nama, email FROM pengguna WHERE id_pengguna = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        $this->db->recordQueryTime($start);

        return $row ?: null;
    }

    public function emailExists(string $email, ?int $excludeId = null): bool
    {
        $start = microtime(true);

        if ($excludeId !== null) {
            $stmt = $this->conn->prepare(
                'SELECT COUNT(*) FROM pengguna WHERE email = :email AND id_pengguna != :id'
            );
            $stmt->execute([
                ':email' => trim($email),
                ':id'    => $excludeId,
            ]);
        } else {
            $stmt = $this->conn->prepare('SELECT COUNT(*) FROM pengguna WHERE email = :email');
            $stmt->execute([':email' => trim($email)]);
        }

        $exists = (int) $stmt->fetchColumn() > 0;
        $this->db->recordQueryTime($start);

        return $exists;
    }

    public function create(string $nama, string $email): bool
    {
        $start = microtime(true);
        $stmt = $this->conn->prepare('INSERT INTO pengguna (nama, email) VALUES (:nama, :email)');
        $ok = $stmt->execute([
            ':nama'  => trim($nama),
            ':email' => trim($email),
        ]);
        $this->db->recordQueryTime($start);

        return $ok;
    }

    public function update(int $id, string $nama, string $email): bool
    {
        $start = microtime(true);
        $stmt = $this->conn->prepare(
            'UPDATE pengguna SET nama = :nama, email = :email WHERE id_pengguna = :id'
        );
        $ok = $stmt->execute([
            ':nama'  => trim($nama),
            ':email' => trim($email),
            ':id'    => $id,
        ]);
        $this->db->recordQueryTime($start);

        return $ok;
    }

    public function delete(int $id): bool
    {
        $start = microtime(true);
        $stmt = $this->conn->prepare('DELETE FROM pengguna WHERE id_pengguna = :id');
        $stmt->execute([':id' => $id]);
        $this->db->recordQueryTime($start);

        return $stmt->rowCount() > 0;
    }
}