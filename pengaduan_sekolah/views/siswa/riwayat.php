<?php
// Page 6: Siswa – Riwayat Pengaduan
$pageTitle  = 'Riwayat Pengaduan';
$activeMenu = 'riwayat';
include __DIR__ . '/../partials/header.php';
?>

<?php if (!empty($msg)): ?>
  <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<div class="card">
  <div class="card-header flex-between">
    <h2 class="card-title">
      <i class="fas fa-history"></i> Riwayat Pengaduan Saya
      <span class="badge badge-purple"><?= count($pengaduans) ?></span>
    </h2>
    <a href="index.php?action=siswa" class="btn btn-primary btn-sm">
      <i class="fas fa-plus"></i> Pengaduan Baru
    </a>
  </div>
  <div class="card-body">
    <?php if (empty($pengaduans)): ?>
      <div class="empty-state-box">
        <i class="fas fa-inbox fa-3x"></i>
        <p>Belum ada pengaduan yang dikirim.</p>
        <a href="index.php?action=siswa" class="btn btn-primary mt-2">
          <i class="fas fa-paper-plane"></i> Kirim Pengaduan Pertama
        </a>
      </div>
    <?php else: ?>
    <div class="riwayat-list">
      <?php foreach ($pengaduans as $p):
        $sc  = ['Menunggu' => 'badge-orange', 'Proses' => 'badge-blue', 'Selesai' => 'badge-green'];
        $ico = ['Menunggu' => 'fa-clock', 'Proses' => 'fa-spinner fa-spin', 'Selesai' => 'fa-check-circle'];
      ?>
      <div class="riwayat-item">
        <div class="riwayat-left">
          <div class="riwayat-date">
            <span class="date-day"><?= date('d', strtotime($p['created_at'])) ?></span>
            <span class="date-month"><?= date('M Y', strtotime($p['created_at'])) ?></span>
          </div>
        </div>
        <div class="riwayat-body">
          <div class="riwayat-header">
            <span class="riwayat-kategori">
              <i class="fas fa-tag"></i> <?= htmlspecialchars($p['ket_kategori']) ?>
            </span>
            <span class="badge <?= $sc[$p['status']] ?? 'badge-orange' ?>">
              <i class="fas <?= $ico[$p['status']] ?? 'fa-clock' ?>"></i> <?= $p['status'] ?>
            </span>
          </div>
          <p class="riwayat-lokasi"><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($p['lokasi']) ?></p>
          <p class="riwayat-ket"><?= htmlspecialchars(mb_strimwidth($p['ket'], 0, 100, '...')) ?></p>
          <?php if (!empty($p['feedback'])): ?>
            <div class="feedback-preview">
              <i class="fas fa-reply"></i>
              <em>Respons: <?= htmlspecialchars(mb_strimwidth($p['feedback'], 0, 80, '...')) ?></em>
            </div>
          <?php endif; ?>
        </div>
        <div class="riwayat-right">
          <a href="index.php?action=siswa_detail&id=<?= $p['id_pengaduan'] ?>" class="btn btn-primary btn-xs">
            <i class="fas fa-eye"></i> Detail
          </a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
