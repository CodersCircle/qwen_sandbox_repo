<nav class="topnav">
  <a class="brand" href="/">MES CHAFB <span>Web CS (Secure Rebuild)</span></a>
  <div class="links">
    <a href="/index.php">Home</a>
    <a href="/complaint.php">File Complaint</a>
    <a href="/docket_status.php">Track Status</a>
    <?php if (is_logged_in()): ?>
      <a href="/admin/dashboard.php">Admin Panel</a>
      <a href="/logout.php">Logout (<?= e($_SESSION['user']['username']) ?>)</a>
    <?php else: ?>
      <a href="/login.php">Admin Login</a>
    <?php endif; ?>
  </div>
</nav>
