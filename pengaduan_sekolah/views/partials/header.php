<?php
// views/partials/header.php
$pageTitle  = $pageTitle  ?? 'Sistem Pengaduan Sekolah';
$activeMenu = $activeMenu ?? '';
$role       = $_SESSION['role'] ?? '';
$nama       = $_SESSION['nama'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($pageTitle) ?> — SiPadu Sekolah</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <?php
    // Build base URL from script: e.g. /pengaduan_sekolah/index.php -> /pengaduan_sekolah/
    $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') . '/';
  ?>
  <link rel="stylesheet" href="<?= $basePath ?>style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>
<body>
<?php if ($role): ?>
<div class="layout">
  <!-- SIDEBAR -->
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
      <div class="sidebar-logo"><i class="fas fa-school"></i></div>
      <div class="sidebar-brand-text">
        <span class="brand-name">SiPadu</span>
        <span class="brand-sub">Sistem Pengaduan</span>
      </div>
    </div>

    <div class="sidebar-user">
      <div class="user-avatar"><i class="fas fa-user-circle"></i></div>
      <div class="user-info">
        <span class="user-name"><?= htmlspecialchars($nama) ?></span>
        <span class="user-role">
          <?php
            $roleLabel = ['admin' => 'Administrator', 'kepala_sekolah' => 'Kepala Sekolah', 'siswa' => 'Siswa'];
            echo $roleLabel[$role] ?? $role;
          ?>
        </span>
      </div>
    </div>

    <nav class="sidebar-nav">
      <?php if ($role === 'admin'): ?>
        <a href="index.php?action=admin" class="nav-item <?= ($activeMenu === 'dashboard') ? 'active' : '' ?>">
          <i class="fas fa-tachometer-alt"></i><span>Kelola Akun</span>
        </a>
      <?php elseif ($role === 'kepala_sekolah'): ?>
        <a href="index.php?action=kepala_sekolah" class="nav-item <?= ($activeMenu === 'dashboard') ? 'active' : '' ?>">
          <i class="fas fa-clipboard-list"></i><span>Daftar Pengaduan</span>
        </a>
      <?php elseif ($role === 'siswa'): ?>
        <a href="index.php?action=siswa" class="nav-item <?= ($activeMenu === 'form') ? 'active' : '' ?>">
          <i class="fas fa-paper-plane"></i><span>Kirim Pengaduan</span>
        </a>
        <a href="index.php?action=siswa_riwayat" class="nav-item <?= ($activeMenu === 'riwayat') ? 'active' : '' ?>">
          <i class="fas fa-history"></i><span>Riwayat Pengaduan</span>
        </a>
      <?php endif; ?>
    </nav>

    <div class="sidebar-footer">
      <a href="index.php?action=logout" class="nav-item logout-btn">
        <i class="fas fa-sign-out-alt"></i><span>Keluar</span>
      </a>
    </div>
  </aside>

  <!-- MAIN CONTENT -->
  <main class="main-content">
    <header class="topbar">
      <button class="menu-toggle" id="menuToggle"><i class="fas fa-bars"></i></button>
      <h1 class="page-title"><?= htmlspecialchars($pageTitle) ?></h1>
    </header>
    <div class="content-body">
<?php endif; ?>
