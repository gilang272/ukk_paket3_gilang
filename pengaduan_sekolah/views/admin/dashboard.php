<?php
// Page 2: Admin Dashboard — CRUD akun siswa & kepala sekolah
$pageTitle  = 'Kelola Akun';
$activeMenu = 'dashboard';
include __DIR__ . '/../partials/header.php';
?>

<?php if (!empty($msg)): ?>
  <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($msg) ?></div>
<?php endif; ?>
<?php if (!empty($err)): ?>
  <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($err) ?></div>
<?php endif; ?>

<!-- STAT CARDS -->
<div class="stats-grid">
  <div class="stat-card accent-blue">
    <div class="stat-icon"><i class="fas fa-users-cog"></i></div>
    <div class="stat-info">
      <span class="stat-num"><?= count(array_filter($users, fn($u) => $u['role'] === 'kepala_sekolah')) ?></span>
      <span class="stat-label">Kepala Sekolah</span>
    </div>
  </div>
  <div class="stat-card accent-green">
    <div class="stat-icon"><i class="fas fa-user-graduate"></i></div>
    <div class="stat-info">
      <span class="stat-num"><?= count($siswas) ?></span>
      <span class="stat-label">Total Siswa</span>
    </div>
  </div>
</div>

<!-- SECTION: KEPALA SEKOLAH -->
<div class="card mt-4">
  <div class="card-header flex-between">
    <h2 class="card-title"><i class="fas fa-user-tie"></i> Data Kepala Sekolah</h2>
    <button class="btn btn-primary btn-sm" onclick="openModal('modalAddUser')">
      <i class="fas fa-plus"></i> Tambah
    </button>
  </div>
  <div class="card-body">
    <?php if (empty($users)): ?>
      <p class="empty-state">Belum ada akun kepala sekolah.</p>
    <?php else: ?>
    <div class="table-responsive">
      <table class="table">
        <thead><tr><th>No</th><th>Nama</th><th>Username</th><th>Role</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php $no = 1; foreach ($users as $u): if ($u['role'] === 'admin') continue; ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($u['nama']) ?></td>
            <td><code><?= htmlspecialchars($u['username']) ?></code></td>
            <td><span class="badge badge-blue">Kepala Sekolah</span></td>
            <td class="action-cell">
              <button class="btn btn-warning btn-xs"
                onclick="openEditUser(<?= $u['id'] ?>, '<?= addslashes($u['nama']) ?>', '<?= addslashes($u['username']) ?>', '<?= $u['role'] ?>')">
                <i class="fas fa-edit"></i>
              </button>
              <a href="index.php?action=admin_delete_user&id=<?= $u['id'] ?>"
                 class="btn btn-danger btn-xs"
                 onclick="return confirm('Hapus akun ini?')">
                <i class="fas fa-trash"></i>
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

<!-- SECTION: SISWA -->
<div class="card mt-4">
  <div class="card-header flex-between">
    <h2 class="card-title"><i class="fas fa-user-graduate"></i> Data Siswa</h2>
    <button class="btn btn-primary btn-sm" onclick="openModal('modalAddSiswa')">
      <i class="fas fa-plus"></i> Tambah
    </button>
  </div>
  <div class="card-body">
    <?php if (empty($siswas)): ?>
      <p class="empty-state">Belum ada akun siswa.</p>
    <?php else: ?>
    <div class="table-responsive">
      <table class="table">
        <thead><tr><th>No</th><th>NIS</th><th>Nama</th><th>Kelas</th><th>Username</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php $no = 1; foreach ($siswas as $s): ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($s['nis']) ?></td>
            <td><?= htmlspecialchars($s['nama']) ?></td>
            <td><span class="badge badge-green"><?= htmlspecialchars($s['kelas']) ?></span></td>
            <td><code><?= htmlspecialchars($s['username']) ?></code></td>
            <td class="action-cell">
              <button class="btn btn-warning btn-xs"
                onclick="openEditSiswa(<?= $s['id'] ?>, '<?= addslashes($s['nis']) ?>', '<?= addslashes($s['nama']) ?>', '<?= addslashes($s['kelas']) ?>', '<?= addslashes($s['username']) ?>')">
                <i class="fas fa-edit"></i>
              </button>
              <a href="index.php?action=admin_delete_siswa&id=<?= $s['id'] ?>"
                 class="btn btn-danger btn-xs"
                 onclick="return confirm('Hapus siswa ini?')">
                <i class="fas fa-trash"></i>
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

<!-- MODAL: Tambah User (Kepala Sekolah) -->
<div class="modal-overlay" id="modalAddUser">
  <div class="modal-box">
    <div class="modal-header">
      <h3><i class="fas fa-user-plus"></i> Tambah Kepala Sekolah</h3>
      <button class="modal-close" onclick="closeModal('modalAddUser')">&times;</button>
    </div>
    <form action="index.php?action=admin_store_user" method="POST" class="modal-form">
      <input type="hidden" name="role" value="kepala_sekolah"/>
      <div class="form-group">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="nama" class="form-control" required placeholder="Nama lengkap"/>
      </div>
      <div class="form-group">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control" required placeholder="Username login"/>
      </div>
      <div class="form-group">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required placeholder="Password"/>
      </div>
      <div class="modal-actions">
        <button type="button" class="btn btn-secondary" onclick="closeModal('modalAddUser')">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </div>
</div>

<!-- MODAL: Edit User -->
<div class="modal-overlay" id="modalEditUser">
  <div class="modal-box">
    <div class="modal-header">
      <h3><i class="fas fa-user-edit"></i> Edit Kepala Sekolah</h3>
      <button class="modal-close" onclick="closeModal('modalEditUser')">&times;</button>
    </div>
    <form action="index.php?action=admin_update_user" method="POST" class="modal-form">
      <input type="hidden" name="id"   id="editUserId"/>
      <input type="hidden" name="role" id="editUserRole"/>
      <div class="form-group">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="nama" id="editUserNama" class="form-control" required/>
      </div>
      <div class="form-group">
        <label class="form-label">Username</label>
        <input type="text" name="username" id="editUserUsername" class="form-control" required/>
      </div>
      <div class="form-group">
        <label class="form-label">Password Baru <small>(kosongkan jika tidak diubah)</small></label>
        <input type="password" name="password" class="form-control" placeholder="Password baru (opsional)"/>
      </div>
      <div class="modal-actions">
        <button type="button" class="btn btn-secondary" onclick="closeModal('modalEditUser')">Batal</button>
        <button type="submit" class="btn btn-primary">Perbarui</button>
      </div>
    </form>
  </div>
</div>

<!-- MODAL: Tambah Siswa -->
<div class="modal-overlay" id="modalAddSiswa">
  <div class="modal-box">
    <div class="modal-header">
      <h3><i class="fas fa-user-graduate"></i> Tambah Siswa</h3>
      <button class="modal-close" onclick="closeModal('modalAddSiswa')">&times;</button>
    </div>
    <form action="index.php?action=admin_store_siswa" method="POST" class="modal-form">
      <div class="form-group">
        <label class="form-label">NIS</label>
        <input type="text" name="nis" class="form-control" required placeholder="Nomor Induk Siswa"/>
      </div>
      <div class="form-group">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="nama" class="form-control" required placeholder="Nama siswa"/>
      </div>
      <div class="form-group">
        <label class="form-label">Kelas</label>
        <input type="text" name="kelas" class="form-control" required placeholder="Contoh: XII IPA 1"/>
      </div>
      <div class="form-group">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control" required placeholder="Username login"/>
      </div>
      <div class="form-group">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required placeholder="Password"/>
      </div>
      <div class="modal-actions">
        <button type="button" class="btn btn-secondary" onclick="closeModal('modalAddSiswa')">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </div>
</div>

<!-- MODAL: Edit Siswa -->
<div class="modal-overlay" id="modalEditSiswa">
  <div class="modal-box">
    <div class="modal-header">
      <h3><i class="fas fa-user-edit"></i> Edit Siswa</h3>
      <button class="modal-close" onclick="closeModal('modalEditSiswa')">&times;</button>
    </div>
    <form action="index.php?action=admin_update_siswa" method="POST" class="modal-form">
      <input type="hidden" name="id" id="editSiswaId"/>
      <div class="form-group">
        <label class="form-label">NIS</label>
        <input type="text" name="nis" id="editSiswaNis" class="form-control" required/>
      </div>
      <div class="form-group">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="nama" id="editSiswaNama" class="form-control" required/>
      </div>
      <div class="form-group">
        <label class="form-label">Kelas</label>
        <input type="text" name="kelas" id="editSiswaKelas" class="form-control" required/>
      </div>
      <div class="form-group">
        <label class="form-label">Username</label>
        <input type="text" name="username" id="editSiswaUsername" class="form-control" required/>
      </div>
      <div class="form-group">
        <label class="form-label">Password Baru <small>(kosongkan jika tidak diubah)</small></label>
        <input type="password" name="password" class="form-control" placeholder="Password baru (opsional)"/>
      </div>
      <div class="modal-actions">
        <button type="button" class="btn btn-secondary" onclick="closeModal('modalEditSiswa')">Batal</button>
        <button type="submit" class="btn btn-primary">Perbarui</button>
      </div>
    </form>
  </div>
</div>

<script>
function openModal(id)  { document.getElementById(id).classList.add('show'); }
function closeModal(id) { document.getElementById(id).classList.remove('show'); }

function openEditUser(id, nama, username, role) {
  document.getElementById('editUserId').value       = id;
  document.getElementById('editUserNama').value     = nama;
  document.getElementById('editUserUsername').value = username;
  document.getElementById('editUserRole').value     = role;
  openModal('modalEditUser');
}
function openEditSiswa(id, nis, nama, kelas, username) {
  document.getElementById('editSiswaId').value       = id;
  document.getElementById('editSiswaNis').value      = nis;
  document.getElementById('editSiswaNama').value     = nama;
  document.getElementById('editSiswaKelas').value    = kelas;
  document.getElementById('editSiswaUsername').value = username;
  openModal('modalEditSiswa');
}
// Close modal when clicking overlay
document.querySelectorAll('.modal-overlay').forEach(overlay => {
  overlay.addEventListener('click', e => {
    if (e.target === overlay) overlay.classList.remove('show');
  });
});
</script>

<?php include __DIR__ . '/../partials/footer.php'; ?>
