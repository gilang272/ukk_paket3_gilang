<?php
// Page 7: Siswa – Detail Pengaduan
$pageTitle  = 'Detail Pengaduan';
$activeMenu = 'riwayat';
include __DIR__ . '/../partials/header.php';
$sc  = ['Menunggu' => 'badge-orange', 'Proses' => 'badge-blue', 'Selesai' => 'badge-green'];
$ico = ['Menunggu' => 'fa-clock', 'Proses' => 'fa-spinner fa-spin', 'Selesai' => 'fa-check-circle'];
?>

<div class="mb-3">
  <a href="index.php?action=siswa_riwayat" class="btn btn-secondary btn-sm">
    <i class="fas fa-arrow-left"></i> Kembali ke Riwayat
  </a>
</div>

<div class="detail-grid">
  <!-- KIRI: Detail Pengaduan -->
  <div class="card">
    <div class="card-header">
      <h2 class="card-title"><i class="fas fa-file-alt"></i> Detail Pengaduan</h2>
    </div>
    <div class="card-body">
      <dl class="detail-list">
        <dt>ID Pengaduan</dt>
        <dd><code>#<?= $pengaduan['id_pengaduan'] ?></code></dd>

        <dt>Tanggal Kirim</dt>
        <dd><i class="fas fa-calendar"></i> <?= date('d F Y, H:i', strtotime($pengaduan['created_at'])) ?></dd>

        <dt>Kategori</dt>
        <dd><span class="badge badge-purple"><?= htmlspecialchars($pengaduan['ket_kategori']) ?></span></dd>

        <dt>Lokasi</dt>
        <dd><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($pengaduan['lokasi']) ?></dd>

        <dt>Keterangan</dt>
        <dd class="ket-text"><?= nl2br(htmlspecialchars($pengaduan['ket'])) ?></dd>
      </dl>
    </div>
  </div>

  <!-- KANAN: Status & Respons -->
  <div>
    <!-- Status Card -->
    <div class="card">
      <div class="card-header">
        <h2 class="card-title"><i class="fas fa-info-circle"></i> Status Pengaduan</h2>
      </div>
      <div class="card-body text-center">
        <div class="status-display">
          <?php
            $statusIcons = ['Menunggu' => 'fa-clock', 'Proses' => 'fa-cogs', 'Selesai' => 'fa-check-circle'];
            $statusColor = ['Menunggu' => 'orange', 'Proses' => 'blue', 'Selesai' => 'green'];
            $curIcon  = $statusIcons[$pengaduan['status']] ?? 'fa-clock';
            $curColor = $statusColor[$pengaduan['status']] ?? 'orange';
          ?>
          <div class="status-icon status-<?= $curColor ?>">
            <i class="fas <?= $curIcon ?>"></i>
          </div>
          <h3 class="status-label"><?= $pengaduan['status'] ?></h3>
        </div>

        <!-- Progress Bar -->
        <div class="progress-timeline mt-3">
          <div class="timeline horizontal">
            <div class="timeline-step <?= in_array($pengaduan['status'], ['Menunggu','Proses','Selesai']) ? 'done' : '' ?>">
              <div class="step-dot"><i class="fas fa-inbox"></i></div>
              <div class="step-text">Diterima</div>
            </div>
            <div class="timeline-connector <?= in_array($pengaduan['status'], ['Proses','Selesai']) ? 'done' : '' ?>"></div>
            <div class="timeline-step <?= in_array($pengaduan['status'], ['Proses','Selesai']) ? 'done' : '' ?>">
              <div class="step-dot"><i class="fas fa-cogs"></i></div>
              <div class="step-text">Diproses</div>
            </div>
            <div class="timeline-connector <?= $pengaduan['status'] === 'Selesai' ? 'done' : '' ?>"></div>
            <div class="timeline-step <?= $pengaduan['status'] === 'Selesai' ? 'done' : '' ?>">
              <div class="step-dot"><i class="fas fa-check"></i></div>
              <div class="step-text">Selesai</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Feedback Card -->
    <div class="card mt-3">
      <div class="card-header">
        <h2 class="card-title"><i class="fas fa-comment-dots"></i> Respons Kepala Sekolah</h2>
      </div>
      <div class="card-body">
        <?php if (!empty($pengaduan['feedback'])): ?>
          <div class="feedback-box">
            <div class="feedback-icon"><i class="fas fa-reply"></i></div>
            <div class="feedback-content">
              <?= nl2br(htmlspecialchars($pengaduan['feedback'])) ?>
            </div>
          </div>
        <?php else: ?>
          <div class="empty-state-box small">
            <i class="fas fa-hourglass-half fa-2x"></i>
            <p>Belum ada respons dari kepala sekolah. Harap tunggu.</p>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
