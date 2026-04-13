<?php
require_once __DIR__ . '/../models/PengaduanModel.php';
require_once __DIR__ . '/../models/KategoriModel.php';
require_once __DIR__ . '/../models/SiswaModel.php';

class KepalaSekolahController {
    private PengaduanModel $pengaduanModel;
    private KategoriModel $kategoriModel;
    private SiswaModel $siswaModel;

    public function __construct() {
        $this->pengaduanModel = new PengaduanModel();
        $this->kategoriModel  = new KategoriModel();
        $this->siswaModel     = new SiswaModel();
    }

    // Halaman 3: List semua pengaduan dengan filter
    public function dashboard(): void {
        $filters = [
            'status'      => $_GET['status']      ?? '',
            'id_kategori' => $_GET['id_kategori'] ?? '',
            'nis'         => $_GET['nis']          ?? '',
            'tanggal'     => $_GET['tanggal']      ?? '',
            'bulan'       => $_GET['bulan']        ?? '',
        ];
        $pengaduans = $this->pengaduanModel->getAll(array_filter($filters));
        $kategoris  = $this->kategoriModel->getAll();
        $siswas     = $this->siswaModel->getAll();
        $stats      = $this->pengaduanModel->countByStatus();
        $totalAll   = $this->pengaduanModel->countAll();
        $msg        = $_SESSION['msg'] ?? null;
        unset($_SESSION['msg']);
        include __DIR__ . '/../views/kepala_sekolah/dashboard.php';
    }

    // Halaman 4: Detail pengaduan + form feedback
    public function detail(): void {
        $id        = (int)($_GET['id'] ?? 0);
        $pengaduan = $this->pengaduanModel->findById($id);
        if (!$pengaduan) {
            header("Location: index.php?action=kepala_sekolah");
            exit;
        }
        $msg = $_SESSION['msg'] ?? null;
        unset($_SESSION['msg']);
        include __DIR__ . '/../views/kepala_sekolah/detail.php';
    }

    // POST: Update status dan feedback
    public function updateFeedback(): void {
        $id       = (int)($_POST['id'] ?? 0);
        $status   = $_POST['status'] ?? 'Menunggu';
        $feedback = trim($_POST['feedback'] ?? '');

        $this->pengaduanModel->updateStatusFeedback($id, $status, $feedback);
        $_SESSION['msg'] = "Pengaduan berhasil diperbarui.";
        header("Location: index.php?action=ks_detail&id=$id");
        exit;
    }
}
