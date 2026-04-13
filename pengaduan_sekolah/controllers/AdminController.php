<?php
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/SiswaModel.php';

class AdminController {
    private UserModel $userModel;
    private SiswaModel $siswaModel;

    public function __construct() {
        $this->userModel  = new UserModel();
        $this->siswaModel = new SiswaModel();
    }

    // Halaman 2: Dashboard Admin — list semua akun
    public function dashboard(): void {
        $users  = $this->userModel->getAll();
        $siswas = $this->siswaModel->getAll();
        $msg    = $_SESSION['msg'] ?? null;
        $err    = $_SESSION['err'] ?? null;
        unset($_SESSION['msg'], $_SESSION['err']);
        include __DIR__ . '/../views/admin/dashboard.php';
    }

    // ==================== CRUD KEPALA SEKOLAH ====================
    public function storeUser(): void {
        $nama     = trim($_POST['nama'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $role     = $_POST['role'] ?? 'kepala_sekolah';

        if (empty($nama) || empty($username) || empty($password)) {
            $_SESSION['err'] = "Semua field wajib diisi.";
            header("Location: index.php?action=admin");
            exit;
        }
        if ($this->userModel->usernameExists($username)) {
            $_SESSION['err'] = "Username sudah digunakan.";
            header("Location: index.php?action=admin");
            exit;
        }
        $this->userModel->create(['nama' => $nama, 'username' => $username, 'password' => $password, 'role' => $role]);
        $_SESSION['msg'] = "Akun berhasil ditambahkan.";
        header("Location: index.php?action=admin");
        exit;
    }

    public function editUser(): void {
        $id   = (int)($_GET['id'] ?? 0);
        $user = $this->userModel->findById($id);
        if (!$user) {
            header("Location: index.php?action=admin");
            exit;
        }
        $type = 'edit_user';
        include __DIR__ . '/../views/admin/dashboard.php';
    }

    public function updateUser(): void {
        $id       = (int)($_POST['id'] ?? 0);
        $nama     = trim($_POST['nama'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $role     = $_POST['role'] ?? 'kepala_sekolah';

        if ($this->userModel->usernameExists($username, $id)) {
            $_SESSION['err'] = "Username sudah digunakan.";
            header("Location: index.php?action=admin");
            exit;
        }
        $this->userModel->update($id, ['nama' => $nama, 'username' => $username, 'password' => $password, 'role' => $role]);
        $_SESSION['msg'] = "Akun berhasil diperbarui.";
        header("Location: index.php?action=admin");
        exit;
    }

    public function deleteUser(): void {
        $id = (int)($_GET['id'] ?? 0);
        // Jangan hapus diri sendiri
        if ($id === (int)$_SESSION['id']) {
            $_SESSION['err'] = "Tidak dapat menghapus akun sendiri.";
            header("Location: index.php?action=admin");
            exit;
        }
        $this->userModel->delete($id);
        $_SESSION['msg'] = "Akun berhasil dihapus.";
        header("Location: index.php?action=admin");
        exit;
    }

    // ==================== CRUD SISWA ====================
    public function storeSiswa(): void {
        $nis      = trim($_POST['nis'] ?? '');
        $nama     = trim($_POST['nama'] ?? '');
        $kelas    = trim($_POST['kelas'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if (empty($nis) || empty($nama) || empty($kelas) || empty($username) || empty($password)) {
            $_SESSION['err'] = "Semua field wajib diisi.";
            header("Location: index.php?action=admin");
            exit;
        }
        if ($this->siswaModel->usernameExists($username)) {
            $_SESSION['err'] = "Username siswa sudah digunakan.";
            header("Location: index.php?action=admin");
            exit;
        }
        if ($this->siswaModel->nisExists($nis)) {
            $_SESSION['err'] = "NIS sudah terdaftar.";
            header("Location: index.php?action=admin");
            exit;
        }
        $this->siswaModel->create(['nis' => $nis, 'nama' => $nama, 'kelas' => $kelas, 'username' => $username, 'password' => $password]);
        $_SESSION['msg'] = "Akun siswa berhasil ditambahkan.";
        header("Location: index.php?action=admin");
        exit;
    }

    public function editSiswa(): void {
        $id    = (int)($_GET['id'] ?? 0);
        $siswa = $this->siswaModel->findById($id);
        if (!$siswa) {
            header("Location: index.php?action=admin");
            exit;
        }
        $type = 'edit_siswa';
        include __DIR__ . '/../views/admin/dashboard.php';
    }

    public function updateSiswa(): void {
        $id       = (int)($_POST['id'] ?? 0);
        $nis      = trim($_POST['nis'] ?? '');
        $nama     = trim($_POST['nama'] ?? '');
        $kelas    = trim($_POST['kelas'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if ($this->siswaModel->usernameExists($username, $id)) {
            $_SESSION['err'] = "Username siswa sudah digunakan.";
            header("Location: index.php?action=admin");
            exit;
        }
        if ($this->siswaModel->nisExists($nis, $id)) {
            $_SESSION['err'] = "NIS sudah terdaftar.";
            header("Location: index.php?action=admin");
            exit;
        }
        $this->siswaModel->update($id, ['nis' => $nis, 'nama' => $nama, 'kelas' => $kelas, 'username' => $username, 'password' => $password]);
        $_SESSION['msg'] = "Akun siswa berhasil diperbarui.";
        header("Location: index.php?action=admin");
        exit;
    }

    public function deleteSiswa(): void {
        $id = (int)($_GET['id'] ?? 0);
        $this->siswaModel->delete($id);
        $_SESSION['msg'] = "Akun siswa berhasil dihapus.";
        header("Location: index.php?action=admin");
        exit;
    }
}
