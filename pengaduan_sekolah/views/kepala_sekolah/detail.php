<?php
// Page 4: Kepala Sekolah – Detail + Feedback Pengaduan
$pageTitle  = 'Detail Pengaduan';
$activeMenu = 'dashboard';
include __DIR__ . '/../partials/header.php';
?>

<div class="mb-3">
  <a href="index.php?action=kepala_sekolah" class="btn btn-secondary btn-sm">
    <i class="fas fa-arrow-left"></i> Kembali
  </a>
</div>

<?php if (!empty($msg)): ?>
  <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<div class="detail-grid">
  <!-- KIRI: Info Pengaduan -->
  <div class="card">
    <div class="card-header">
      <h2 class="card-title"><i class="fas fa-file-alt"></i> Informasi Pengaduan</h2>
    </div>
    <div class="card-body">
      <dl class="detail-list">
        <dt>ID Pengaduan</dt>
        <dd><code>#<?= $pengaduan['id_pengaduan'] ?></code></dd>

        <dt>Tanggal Masuk</dt>
        <dd><i class="fas fa-calendar"></i> <?= date('d F Y, H:i', strtotime($pengaduan['created_at'])) ?></dd>

        <dt>Nama Siswa</dt>
        <dd><strong><?= htmlspecialchars($pengaduan['nama_siswa']) ?></strong></dd>

        <dt>NIS</dt>
        <dd><?= htmlspecialchars($pengaduan['nis']) ?></dd>

        <dt>Kelas</dt>
        <dd><?= htmlspecialchars($pengaduan['kelas']) ?></dd>

        <dt>Kategori</dt>
        <dd><span class="badge badge-purple"><?= htmlspecialchars($pengaduan['ket_kategori']) ?></span></dd>

        <dt>Lokasi</dt>
        <dd><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($pengaduan['lokasi']) ?></dd>

        <dt>Keterangan</dt>
        <dd class="ket-text"><?= nl2br(htmlspecialchars($pengaduan['ket'])) ?></dd>

        <dt>Status Saat Ini</dt>
        <dd>
          <?php
            $sc = ['Menunggu' => 'badge-orange', 'Proses' => 'badge-blue', 'Selesai' => 'badge-green'];
          ?>
          <span class="badge <?= $sc[$pengaduan['status']] ?? 'badge-orange' ?>">
            <?= $pengaduan['status'] ?>
          </span>
        </dd>

        <?php if (!empty($pengaduan['feedback'])): ?>
        <dt>Feedback Sebelumnya</dt>
        <dd class="feedback-display"><?= nl2br(htmlspecialchars($pengaduan['feedback'])) ?></dd>
        <?php endif; ?>
      </dl>
    </div>
  </div>

  <!-- KANAN: Form Update Status & Feedback -->
  <div class="card">
    <div class="card-header">
      <h2 class="card-title"><i class="fas fa-reply"></i> Berikan Respons</h2>
    </div>
    <div class="card-body">
      <form action="index.php?action=ks_update_feedback" method="POST">
        <input type="hidden" name="id" value="<?= $pengaduan['id_pengaduan'] ?>"/>

        <div class="form-group">
          <label class="form-label">Update Status</label>
          <select name="status" class="form-control" id="statusSelect" required>
            <?php foreach (['Menunggu','Proses','Selesai'] as $s): ?>
              <option value="<?= $s ?>" <?= $pengaduan['status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label class="form-label">Feedback / Balasan</label>
          <textarea name="feedback" class="form-control" rows="6"
            placeholder="Tuliskan tanggapan atau tindak lanjut terhadap pengaduan ini..."><?= htmlspecialchars($pengaduan['feedback'] ?? '') ?></textarea>
        </div>

        <div class="form-actions">
          <button type="submit" class="btn btn-primary btn-block">
            <i class="fas fa-paper-plane"></i> Kirim Respons
          </button>
        </div>
      </form>

      <!-- Progress Timeline -->
      <div class="progress-timeline mt-4">
        <h4 class="timeline-title"><i class="fas fa-stream"></i> Progress</h4>
        <div class="timeline">
          <div class="timeline-step <?= in_array($pengaduan['status'], ['Menunggu','Proses','Selesai']) ? 'done' : '' ?>">
            <div class="step-dot"><i class="fas fa-inbox"></i></div>
            <div class="step-text">Pengaduan Diterima</div>
          </div>
          <div class="timeline-step <?= in_array($pengaduan['status'], ['Proses','Selesai']) ? 'done' : '' ?>">
            <div class="step-dot"><i class="fas fa-cogs"></i></div>
            <div class="step-text">Sedang Diproses</div>
          </div>
          <div class="timeline-step <?= $pengaduan['status'] === 'Selesai' ? 'done' : '' ?>">
            <div class="step-dot"><i class="fas fa-check-circle"></i></div>
            <div class="step-text">Selesai</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
