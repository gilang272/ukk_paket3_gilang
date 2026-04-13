<?php
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/SiswaModel.php';

class AuthController {
    private UserModel $userModel;
    private SiswaModel $siswaModel;

    public function __construct() {
        $this->userModel  = new UserModel();
        $this->siswaModel = new SiswaModel();
    }

    public function loginForm(): void {
        $error = $_SESSION['error'] ?? null;
        unset($_SESSION['error']);
        include __DIR__ . '/../views/login.php';
    }

    public function login(): void {
        $username = trim($_POST['username'] ?? '');
        $password = md5(trim($_POST['password'] ?? ''));

        // Cek tabel admin (role: admin / kepala_sekolah)
        $user = $this->userModel->findByUsername($username);
        if ($user && $user['password'] === $password) {
            $_SESSION['login']    = true;
            $_SESSION['id']       = $user['id'];
            $_SESSION['nama']     = $user['nama'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role']     = $user['role'];

            if ($user['role'] === 'admin') {
                header("Location: index.php?action=admin");
            } else {
                header("Location: index.php?action=kepala_sekolah");
            }
            exit;
        }

        // Cek tabel siswa
        $siswa = $this->siswaModel->findByUsername($username);
        if ($siswa && $siswa['password'] === $password) {
            $_SESSION['login']    = true;
            $_SESSION['id']       = $siswa['id'];
            $_SESSION['nis']      = $siswa['nis'];
            $_SESSION['nama']     = $siswa['nama'];
            $_SESSION['username'] = $siswa['username'];
            $_SESSION['role']     = 'siswa';

            header("Location: index.php?action=siswa");
            exit;
        }

        $_SESSION['error'] = "Username atau password salah!";
        header("Location: index.php?action=loginForm");
        exit;
    }

    public function logout(): void {
        session_destroy();
        header("Location: index.php?action=loginForm");
        exit;
    }
}
