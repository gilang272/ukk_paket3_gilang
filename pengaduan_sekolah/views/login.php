<?php
// Page 1: Login
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login — SiPadu Sekolah</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <link rel="stylesheet" href="style.css"/>
</head>
<body class="login-body">
  <div class="login-wrapper">
    <div class="login-card">
      <div class="login-header">
        <div class="login-icon"><i class="fas fa-school"></i></div>
        <h1 class="login-title">SiPadu</h1>
        <p class="login-subtitle">Sistem Pengaduan Sekolah</p>
      </div>

      <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form action="index.php?action=login" method="POST" class="login-form">
        <div class="form-group">
          <label class="form-label" for="username"><i class="fas fa-user"></i> Username</label>
          <input type="text" id="username" name="username" class="form-control" placeholder="Masukkan username" required autocomplete="username"/>
        </div>
        <div class="form-group">
          <label class="form-label" for="password"><i class="fas fa-lock"></i> Password</label>
          <div class="input-icon-right">
            <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password" required autocomplete="current-password"/>
            <button type="button" class="toggle-pass" onclick="togglePass()"><i class="fas fa-eye" id="eyeIcon"></i></button>
          </div>
        </div>
        <button type="submit" class="btn btn-primary btn-block">
          <i class="fas fa-sign-in-alt"></i> Masuk
        </button>
      </form>

      <div class="login-footer-note">
        <p>Masuk sesuai akun yang diberikan oleh administrator.</p>
      </div>
    </div>
  </div>

  <script>
    function togglePass() {
      const p   = document.getElementById('password');
      const ico = document.getElementById('eyeIcon');
      if (p.type === 'password') { p.type = 'text';     ico.className = 'fas fa-eye-slash'; }
      else                       { p.type = 'password'; ico.className = 'fas fa-eye'; }
    }
  </script>
</body>
</html>
