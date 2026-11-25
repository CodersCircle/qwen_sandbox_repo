<?php
declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/../src/Auth/auth.php';

if (is_logged_in()) { header('Location: /admin/dashboard.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    if (attempt_login(db(), trim($_POST['username'] ?? ''), $_POST['password'] ?? '')) {
        header('Location: /admin/dashboard.php'); exit;
    }
    $error = 'Invalid username or password.';
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Login - MES CHAFB</title>
<link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<?php include __DIR__ . '/../views/layouts/nav.php'; ?>
<main class="container narrow">
  <div class="card">
    <h1>Admin Login</h1>
    <?php if ($error): ?><div class="alert" style="border-color:var(--bad)"><?= e($error) ?></div><?php endif; ?>
    <form method="post" class="form">
      <?= csrf_field() ?>
      <label>Username <input name="username" required autofocus autocomplete="username"></label>
      <label>Password <input name="password" type="password" required autocomplete="current-password"></label>
      <button class="btn">Sign In</button>
    </form>
    <p class="muted">Demo credentials: <code>admin / admin123</code></p>
  </div>
</main>
</body>
</html>
