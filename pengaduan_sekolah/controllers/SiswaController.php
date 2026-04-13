<?php
require_once __DIR__ . '/../models/PengaduanModel.php';
require_once __DIR__ . '/../models/KategoriModel.php';

class SiswaController {
    private PengaduanModel $pengaduanModel;
    private KategoriModel $kategoriModel;

    public function __construct() {
        $this->pengaduanModel = new PengaduanModel();
        $this->kategoriModel  = new KategoriModel();
    }

    // Halaman 5: Form kirim pengaduan
    public function form(): void {
        $kategoris = $this->kategoriModel->getAll();
        $msg       = $_SESSION['msg'] ?? null;
        $err       = $_SESSION['err'] ?? null;
        unset($_SESSION['msg'], $_SESSION['err']);
        include __DIR__ . '/../views/siswa/form.php';
    }

    // POST: Simpan pengaduan baru
    public function store(): void {
        $nis         = $_SESSION['nis'] ?? '';
        $id_kategori = (int)($_POST['id_kategori'] ?? 0);
        $lokasi      = trim($_POST['lokasi'] ?? '');
        $ket         = trim($_POST['ket'] ?? '');

        if (empty($lokasi) || empty($ket) || !$id_kategori) {
            $_SESSION['err'] = "Semua field wajib diisi.";
            header("Location: index.php?action=siswa");
            exit;
        }
        $this->pengaduanModel->create([
            'nis'         => $nis,
            'id_kategori' => $id_kategori,
            'lokasi'      => $lokasi,
            'ket'         => $ket,
        ]);
        $_SESSION['msg'] = "Pengaduan berhasil dikirim!";
        header("Location: index.php?action=siswa_riwayat");
        exit;
    }

    // Halaman 6: Riwayat pengaduan siswa
    public function riwayat(): void {
        $nis        = $_SESSION['nis'] ?? '';
        $pengaduans = $this->pengaduanModel->getByNis($nis);
        $msg        = $_SESSION['msg'] ?? null;
        unset($_SESSION['msg']);
        include __DIR__ . '/../views/siswa/riwayat.php';
    }

    // Halaman 7: Detail pengaduan siswa (status + feedback)
    public function detail(): void {
        $id        = (int)($_GET['id'] ?? 0);
        $nis       = $_SESSION['nis'] ?? '';
        $pengaduan = $this->pengaduanModel->findById($id);

        // Proteksi: siswa hanya bisa lihat pengaduan miliknya
        if (!$pengaduan || $pengaduan['nis'] !== $nis) {
            header("Location: index.php?action=siswa_riwayat");
            exit;
        }
        include __DIR__ . '/../views/siswa/detail.php';
    }
}
