<?php
require_once __DIR__ . '/../config/database.php';

class SiswaModel {
    private mysqli $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    public function getAll(): array {
        $res = $this->db->query("SELECT * FROM siswa ORDER BY nama");
        return $res->fetch_all(MYSQLI_ASSOC);
    }

    public function findByUsername(string $username): ?array {
        $stmt = $this->db->prepare("SELECT * FROM siswa WHERE username = ? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row ?: null;
    }

    public function findByNis(string $nis): ?array {
        $stmt = $this->db->prepare("SELECT * FROM siswa WHERE nis = ? LIMIT 1");
        $stmt->bind_param("s", $nis);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row ?: null;
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM siswa WHERE id = ? LIMIT 1");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row ?: null;
    }

    public function create(array $data): bool {
        $stmt = $this->db->prepare(
            "INSERT INTO siswa (nis, nama, kelas, username, password) VALUES (?, ?, ?, ?, MD5(?))"
        );
        $stmt->bind_param("sssss", $data['nis'], $data['nama'], $data['kelas'], $data['username'], $data['password']);
        return $stmt->execute();
    }

    public function update(int $id, array $data): bool {
        if (!empty($data['password'])) {
            $stmt = $this->db->prepare(
                "UPDATE siswa SET nis=?, nama=?, kelas=?, username=?, password=MD5(?) WHERE id=?"
            );
            $stmt->bind_param("sssssi", $data['nis'], $data['nama'], $data['kelas'], $data['username'], $data['password'], $id);
        } else {
            $stmt = $this->db->prepare(
                "UPDATE siswa SET nis=?, nama=?, kelas=?, username=? WHERE id=?"
            );
            $stmt->bind_param("ssssi", $data['nis'], $data['nama'], $data['kelas'], $data['username'], $id);
        }
        return $stmt->execute();
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM siswa WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function usernameExists(string $username, int $excludeId = 0): bool {
        $stmt = $this->db->prepare("SELECT id FROM siswa WHERE username=? AND id !=?");
        $stmt->bind_param("si", $username, $excludeId);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    public function nisExists(string $nis, int $excludeId = 0): bool {
        $stmt = $this->db->prepare("SELECT id FROM siswa WHERE nis=? AND id !=?");
        $stmt->bind_param("si", $nis, $excludeId);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }
}
