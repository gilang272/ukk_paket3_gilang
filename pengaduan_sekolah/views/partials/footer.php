<?php
// views/partials/footer.php
$role = $_SESSION['role'] ?? '';
?>
<?php if ($role): ?>
    </div><!-- end content-body -->
  </main><!-- end main-content -->
</div><!-- end layout -->
<?php endif; ?>

<script>
  // Sidebar toggle for mobile
  const toggle  = document.getElementById('menuToggle');
  const sidebar = document.getElementById('sidebar');
  if (toggle && sidebar) {
    toggle.addEventListener('click', () => {
      sidebar.classList.toggle('open');
    });
  }
  // Auto-hide alerts
  document.querySelectorAll('.alert').forEach(el => {
    setTimeout(() => {
      el.style.opacity = '0';
      el.style.transform = 'translateY(-10px)';
      setTimeout(() => el.remove(), 400);
    }, 4000);
  });
</script>
</body>
</html>
