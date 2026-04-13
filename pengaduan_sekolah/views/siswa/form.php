<?php
// Page 5: Siswa – Form Kirim Pengaduan
$pageTitle  = 'Kirim Pengaduan';
$activeMenu = 'form';
include __DIR__ . '/../partials/header.php';
?>

<?php if (!empty($msg)): ?>
  <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($msg) ?></div>
<?php endif; ?>
<?php if (!empty($err)): ?>
  <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($err) ?></div>
<?php endif; ?>

<div class="form-page-grid">
  <!-- Form Pengaduan -->
  <div class="card">
    <div class="card-header">
      <h2 class="card-title"><i class="fas fa-paper-plane"></i> Form Pengaduan Baru</h2>
    </div>
    <div class="card-body">
      <form action="index.php?action=siswa_store" method="POST" class="pengaduan-form">
        <div class="form-group">
          <label class="form-label"><i class="fas fa-tag"></i> Kategori Pengaduan</label>
          <select name="id_kategori" class="form-control" required>
            <option value="">-- Pilih Kategori --</option>
            <?php foreach ($kategoris as $k): ?>
              <option value="<?= $k['id_kategori'] ?>"><?= htmlspecialchars($k['ket_kategori']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label class="form-label"><i class="fas fa-map-marker-alt"></i> Lokasi Kejadian</label>
          <input type="text" name="lokasi" class="form-control" required
                 placeholder="Contoh: Kantin, Lapangan, Kelas XII IPA 1..."/>
        </div>

        <div class="form-group">
          <label class="form-label"><i class="fas fa-align-left"></i> Keterangan / Detail Pengaduan</label>
          <textarea name="ket" class="form-control" rows="6" required
                    placeholder="Jelaskan pengaduan Anda secara lengkap dan jelas..."></textarea>
        </div>

        <div class="form-actions">
          <button type="reset" class="btn btn-secondary">
            <i class="fas fa-undo"></i> Reset
          </button>
          <button type="submit" class="btn btn-primary">
            <i class="fas fa-paper-plane"></i> Kirim Pengaduan
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Info Panel -->
  <div class="info-panel">
    <div class="card">
      <div class="card-header">
        <h2 class="card-title"><i class="fas fa-info-circle"></i> Informasi</h2>
      </div>
      <div class="card-body">
        <div class="info-item">
          <div class="info-icon accent-orange"><i class="fas fa-shield-alt"></i></div>
          <div>
            <strong>Anonim & Aman</strong>
            <p>Pengaduanmu hanya bisa dilihat oleh Kepala Sekolah.</p>
          </div>
        </div>
        <div class="info-item">
          <div class="info-icon accent-blue"><i class="fas fa-clock"></i></div>
          <div>
            <strong>Proses Cepat</strong>
            <p>Kepala sekolah akan merespons dalam waktu sesingkat mungkin.</p>
          </div>
        </div>
        <div class="info-item">
          <div class="info-icon accent-green"><i class="fas fa-history"></i></div>
          <div>
            <strong>Pantau Status</strong>
            <p>Cek riwayat pengaduan untuk melihat perkembangan.</p>
          </div>
        </div>
        <a href="index.php?action=siswa_riwayat" class="btn btn-secondary btn-block mt-3">
          <i class="fas fa-history"></i> Lihat Riwayat Pengaduan
        </a>
      </div>
    </div>

    <div class="card mt-3">
      <div class="card-header">
        <h2 class="card-title"><i class="fas fa-user-circle"></i> Identitas Saya</h2>
      </div>
      <div class="card-body">
        <dl class="detail-list compact">
          <dt>Nama</dt>
          <dd><?= htmlspecialchars($_SESSION['nama']) ?></dd>
          <dt>NIS</dt>
          <dd><?= htmlspecialchars($_SESSION['nis']) ?></dd>
        </dl>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
