<?php
require_once __DIR__ . '/../config/database.php';

class UserModel {
    private mysqli $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    // Ambil semua akun (admin + kepala sekolah)
    public function getAll(): array {
        $res = $this->db->query("SELECT * FROM admin ORDER BY role, nama");
        return $res->fetch_all(MYSQLI_ASSOC);
    }

    // Cari berdasarkan username untuk login
    public function findByUsername(string $username): ?array {
        $stmt = $this->db->prepare("SELECT * FROM admin WHERE username = ? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row ?: null;
    }

    // Tambah akun baru
    public function create(array $data): bool {
        $stmt = $this->db->prepare(
            "INSERT INTO admin (nama, username, password, role) VALUES (?, ?, MD5(?), ?)"
        );
        $stmt->bind_param("ssss", $data['nama'], $data['username'], $data['password'], $data['role']);
        return $stmt->execute();
    }

    // Ambil 1 akun berdasarkan id
    public function findById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM admin WHERE id = ? LIMIT 1");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row ?: null;
    }

    // Update akun
    public function update(int $id, array $data): bool {
        if (!empty($data['password'])) {
            $stmt = $this->db->prepare(
                "UPDATE admin SET nama=?, username=?, password=MD5(?), role=? WHERE id=?"
            );
            $stmt->bind_param("ssssi", $data['nama'], $data['username'], $data['password'], $data['role'], $id);
        } else {
            $stmt = $this->db->prepare(
                "UPDATE admin SET nama=?, username=?, role=? WHERE id=?"
            );
            $stmt->bind_param("sssi", $data['nama'], $data['username'], $data['role'], $id);
        }
        return $stmt->execute();
    }

    // Hapus akun
    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM admin WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // Cek username sudah ada
    public function usernameExists(string $username, int $excludeId = 0): bool {
        $stmt = $this->db->prepare("SELECT id FROM admin WHERE username=? AND id != ?");
        $stmt->bind_param("si", $username, $excludeId);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }
}
