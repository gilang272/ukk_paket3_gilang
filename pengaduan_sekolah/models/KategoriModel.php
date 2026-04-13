<?php
require_once __DIR__ . '/../config/database.php';

class KategoriModel {
    private mysqli $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    public function getAll(): array {
        $res = $this->db->query("SELECT * FROM kategori ORDER BY ket_kategori");
        return $res->fetch_all(MYSQLI_ASSOC);
    }
}
