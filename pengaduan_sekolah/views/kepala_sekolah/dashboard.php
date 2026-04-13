<?php
// Page 3: Kepala Sekolah – Daftar Pengaduan
$pageTitle  = 'Daftar Pengaduan';
$activeMenu = 'dashboard';
include __DIR__ . '/../partials/header.php';
?>

<?php if (!empty($msg)): ?>
  <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<!-- STAT CARDS -->
<div class="stats-grid">
  <div class="stat-card accent-purple">
    <div class="stat-icon"><i class="fas fa-inbox"></i></div>
    <div class="stat-info">
      <span class="stat-num"><?= $totalAll ?></span>
      <span class="stat-label">Total Pengaduan</span>
    </div>
  </div>
  <div class="stat-card accent-orange">
    <div class="stat-icon"><i class="fas fa-clock"></i></div>
    <div class="stat-info">
      <span class="stat-num"><?= $stats['Menunggu'] ?></span>
      <span class="stat-label">Menunggu</span>
    </div>
  </div>
  <div class="stat-card accent-blue">
    <div class="stat-icon"><i class="fas fa-spinner"></i></div>
    <div class="stat-info">
      <span class="stat-num"><?= $stats['Proses'] ?></span>
      <span class="stat-label">Dalam Proses</span>
    </div>
  </div>
  <div class="stat-card accent-green">
    <div class="stat-icon"><i class="fas fa-check-double"></i></div>
    <div class="stat-info">
      <span class="stat-num"><?= $stats['Selesai'] ?></span>
      <span class="stat-label">Selesai</span>
    </div>
  </div>
</div>

<!-- FILTER -->
<div class="card mt-4">
  <div class="card-header">
    <h2 class="card-title"><i class="fas fa-filter"></i> Filter Pengaduan</h2>
  </div>
  <div class="card-body">
    <form method="GET" action="index.php" class="filter-form">
      <input type="hidden" name="action" value="kepala_sekolah"/>
      <div class="filter-grid">
        <div class="form-group">
          <label class="form-label">Status</label>
          <select name="status" class="form-control">
            <option value="">Semua Status</option>
            <?php foreach (['Menunggu','Proses','Selesai'] as $s): ?>
              <option value="<?= $s ?>" <?= ($_GET['status'] ?? '') === $s ? 'selected' : '' ?>><?= $s ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Kategori</label>
          <select name="id_kategori" class="form-control">
            <option value="">Semua Kategori</option>
            <?php foreach ($kategoris as $k): ?>
              <option value="<?= $k['id_kategori'] ?>" <?= ($_GET['id_kategori'] ?? '') == $k['id_kategori'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($k['ket_kategori']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Siswa</label>
          <select name="nis" class="form-control">
            <option value="">Semua Siswa</option>
            <?php foreach ($siswas as $sw): ?>
              <option value="<?= $sw['nis'] ?>" <?= ($_GET['nis'] ?? '') === $sw['nis'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($sw['nama']) ?> (<?= $sw['kelas'] ?>)
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Tanggal</label>
          <input type="date" name="tanggal" class="form-control" value="<?= htmlspecialchars($_GET['tanggal'] ?? '') ?>"/>
        </div>
        <div class="form-group">
          <label class="form-label">Bulan</label>
          <input type="month" name="bulan" class="form-control" value="<?= htmlspecialchars($_GET['bulan'] ?? '') ?>"/>
        </div>
        <div class="form-group align-end">
          <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-search"></i> Cari</button>
        </div>
      </div>
      <?php if (!empty(array_filter($_GET, fn($v,$k) => $k !== 'action' && $v !== '', ARRAY_FILTER_USE_BOTH))): ?>
        <a href="index.php?action=kepala_sekolah" class="btn btn-secondary btn-sm mt-2">
          <i class="fas fa-times"></i> Reset Filter
        </a>
      <?php endif; ?>
    </form>
  </div>
</div>

<!-- TABEL PENGADUAN -->
<div class="card mt-4">
  <div class="card-header">
    <h2 class="card-title"><i class="fas fa-clipboard-list"></i> List Pengaduan
      <span class="badge badge-purple"><?= count($pengaduans) ?></span>
    </h2>
  </div>
  <div class="card-body">
    <?php if (empty($pengaduans)): ?>
      <div class="empty-state-box">
        <i class="fas fa-inbox fa-3x"></i>
        <p>Belum ada pengaduan yang masuk.</p>
      </div>
    <?php else: ?>
    <div class="table-responsive">
      <table class="table">
        <thead>
          <tr>
            <th>No</th><th>Tanggal</th><th>Siswa</th><th>Kelas</th>
            <th>Kategori</th><th>Lokasi</th><th>Status</th><th>Aksi</th>
          </tr>
        </thead>
        <tbody>
        <?php $no = 1; foreach ($pengaduans as $p): ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><span class="date-txt"><?= date('d M Y', strtotime($p['created_at'])) ?></span></td>
            <td><strong><?= htmlspecialchars($p['nama_siswa']) ?></strong></td>
            <td><?= htmlspecialchars($p['kelas']) ?></td>
            <td><?= htmlspecialchars($p['ket_kategori']) ?></td>
            <td><?= htmlspecialchars($p['lokasi']) ?></td>
            <td>
              <?php
                $statusClass = ['Menunggu' => 'badge-orange', 'Proses' => 'badge-blue', 'Selesai' => 'badge-green'];
                $statusIco   = ['Menunggu' => 'fa-clock', 'Proses' => 'fa-spinner fa-spin', 'Selesai' => 'fa-check'];
              ?>
              <span class="badge <?= $statusClass[$p['status']] ?? 'badge-orange' ?>">
                <i class="fas <?= $statusIco[$p['status']] ?? 'fa-clock' ?>"></i>
                <?= $p['status'] ?>
              </span>
            </td>
            <td>
              <a href="index.php?action=ks_detail&id=<?= $p['id_pengaduan'] ?>" class="btn btn-primary btn-xs">
                <i class="fas fa-eye"></i> Detail
              </a>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
