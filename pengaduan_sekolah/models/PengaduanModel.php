<?php
require_once __DIR__ . '/../config/database.php';

class PengaduanModel {
    private mysqli $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    // Semua pengaduan dengan join siswa & kategori (untuk kepala sekolah)
    public function getAll(array $filters = []): array {
        $sql = "SELECT p.*, s.nama AS nama_siswa, s.kelas, k.ket_kategori
                FROM pengaduan p
                JOIN siswa s ON p.nis = s.nis
                JOIN kategori k ON p.id_kategori = k.id_kategori
                WHERE 1=1";
        $params = [];
        $types  = "";

        if (!empty($filters['status'])) {
            $sql .= " AND p.status = ?";
            $params[] = $filters['status'];
            $types   .= "s";
        }
        if (!empty($filters['id_kategori'])) {
            $sql .= " AND p.id_kategori = ?";
            $params[] = $filters['id_kategori'];
            $types   .= "i";
        }
        if (!empty($filters['nis'])) {
            $sql .= " AND p.nis = ?";
            $params[] = $filters['nis'];
            $types   .= "s";
        }
        if (!empty($filters['tanggal'])) {
            $sql .= " AND DATE(p.created_at) = ?";
            $params[] = $filters['tanggal'];
            $types   .= "s";
        }
        if (!empty($filters['bulan'])) {
            $sql .= " AND DATE_FORMAT(p.created_at, '%Y-%m') = ?";
            $params[] = $filters['bulan'];
            $types   .= "s";
        }

        $sql .= " ORDER BY p.created_at DESC";

        $stmt = $this->db->prepare($sql);
        if ($params) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // Pengaduan milik siswa berdasarkan NIS
    public function getByNis(string $nis): array {
        return $this->getAll(['nis' => $nis]);
    }

    // Satu pengaduan berdasarkan id
    public function findById(int $id): ?array {
        $stmt = $this->db->prepare(
            "SELECT p.*, s.nama AS nama_siswa, s.kelas, k.ket_kategori
             FROM pengaduan p
             JOIN siswa s ON p.nis = s.nis
             JOIN kategori k ON p.id_kategori = k.id_kategori
             WHERE p.id_pengaduan = ? LIMIT 1"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row ?: null;
    }

    // Kirim pengaduan baru
    public function create(array $data): bool {
        $stmt = $this->db->prepare(
            "INSERT INTO pengaduan (nis, id_kategori, lokasi, ket) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("siss", $data['nis'], $data['id_kategori'], $data['lokasi'], $data['ket']);
        return $stmt->execute();
    }

    // Update status dan feedback oleh kepala sekolah
    public function updateStatusFeedback(int $id, string $status, string $feedback): bool {
        $stmt = $this->db->prepare(
            "UPDATE pengaduan SET status=?, feedback=? WHERE id_pengaduan=?"
        );
        $stmt->bind_param("ssi", $status, $feedback, $id);
        return $stmt->execute();
    }

    // Jumlah pengaduan per status (untuk statistik)
    public function countByStatus(): array {
        $res  = $this->db->query(
            "SELECT status, COUNT(*) AS total FROM pengaduan GROUP BY status"
        );
        $data = ['Menunggu' => 0, 'Proses' => 0, 'Selesai' => 0];
        while ($row = $res->fetch_assoc()) {
            $data[$row['status']] = (int)$row['total'];
        }
        return $data;
    }

    // Total semua pengaduan
    public function countAll(): int {
        $res = $this->db->query("SELECT COUNT(*) AS total FROM pengaduan");
        return (int)$res->fetch_assoc()['total'];
    }
}
