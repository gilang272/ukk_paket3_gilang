<?php
session_start();

// Load config
require_once "config/database.php";

// Load all models
require_once "models/UserModel.php";
require_once "models/SiswaModel.php";
require_once "models/KategoriModel.php";
require_once "models/PengaduanModel.php";

// Load all controllers
require_once "controllers/AuthController.php";
require_once "controllers/AdminController.php";
require_once "controllers/KepalaSekolahController.php";
require_once "controllers/SiswaController.php";

// Helper: proteksi role
function requireLogin(): void {
    if (empty($_SESSION['login'])) {
        header("Location: index.php?action=loginForm");
        exit;
    }
}
function requireRole(string ...$roles): void {
    requireLogin();
    if (!in_array($_SESSION['role'] ?? '', $roles)) {
        header("Location: index.php?action=loginForm");
        exit;
    }
}

$action = $_GET['action'] ?? 'loginForm';

$auth   = new AuthController();
$admin  = new AdminController();
$ks     = new KepalaSekolahController();
$siswa  = new SiswaController();

switch ($action) {

    // ==============================
    // AUTH
    // ==============================
    case 'loginForm':
        if (!empty($_SESSION['login'])) {
            $role = $_SESSION['role'];
            if ($role === 'admin')           { header("Location: index.php?action=admin"); exit; }
            if ($role === 'kepala_sekolah')  { header("Location: index.php?action=kepala_sekolah"); exit; }
            if ($role === 'siswa')           { header("Location: index.php?action=siswa"); exit; }
        }
        $auth->loginForm();
        break;

    case 'login':
        $auth->login();
        break;

    case 'logout':
        $auth->logout();
        break;

    // ==============================
    // ADMIN (halaman 2)
    // ==============================
    case 'admin':
        requireRole('admin');
        $admin->dashboard();
        break;

    case 'admin_store_user':
        requireRole('admin');
        $admin->storeUser();
        break;

    case 'admin_edit_user':
        requireRole('admin');
        $admin->editUser();
        break;

    case 'admin_update_user':
        requireRole('admin');
        $admin->updateUser();
        break;

    case 'admin_delete_user':
        requireRole('admin');
        $admin->deleteUser();
        break;

    case 'admin_store_siswa':
        requireRole('admin');
        $admin->storeSiswa();
        break;

    case 'admin_edit_siswa':
        requireRole('admin');
        $admin->editSiswa();
        break;

    case 'admin_update_siswa':
        requireRole('admin');
        $admin->updateSiswa();
        break;

    case 'admin_delete_siswa':
        requireRole('admin');
        $admin->deleteSiswa();
        break;

    // ==============================
    // KEPALA SEKOLAH (halaman 3 & 4)
    // ==============================
    case 'kepala_sekolah':
        requireRole('kepala_sekolah');
        $ks->dashboard();
        break;

    case 'ks_detail':
        requireRole('kepala_sekolah');
        $ks->detail();
        break;

    case 'ks_update_feedback':
        requireRole('kepala_sekolah');
        $ks->updateFeedback();
        break;

    // ==============================
    // SISWA (halaman 5, 6, 7)
    // ==============================
    case 'siswa':
        requireRole('siswa');
        $siswa->form();
        break;

    case 'siswa_store':
        requireRole('siswa');
        $siswa->store();
        break;

    case 'siswa_riwayat':
        requireRole('siswa');
        $siswa->riwayat();
        break;

    case 'siswa_detail':
        requireRole('siswa');
        $siswa->detail();
        break;

    default:
        $auth->loginForm();
        break;
}
