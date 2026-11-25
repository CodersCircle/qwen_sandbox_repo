<?php
declare(strict_types=1);
require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../src/Auth/auth.php';

// FIX for chanage_password.php:
// 1) auth gate (original bina login khulta tha)
// 2) type="password" fields (original plain text the)
// 3) purana password SERVER-side verify (hidden old_password_hid bypass band)
// 4) CSRF token
// 5) bcrypt hash store (plain text/MD5 nahi)
require_login();

$msg = ''; $err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $old = $_POST['old_password'] ?? '';
    $new = $_POST['new_password'] ?? '';
    $con = $_POST['confirm_password'] ?? '';

    $st = db()->prepare('SELECT * FROM users WHERE id=?');
    $st->execute([$_SESSION['user']['id']]);
    $user = $st->fetch();

    if (!$user || !password_verify($old, $user['password_hash'])) {
        $err = 'Current password is incorrect.';
        log_action(db(), (int)$user['id'], 'wrong_old_password');
    } elseif (strlen($new) < 8) {
        $err = 'New password must be at least 8 characters.';
    } elseif ($new !== $con) {
        $err = 'New password and confirmation do not match.';
    } else {
        $hash = password_hash($new, PASSWORD_BCRYPT, ['cost' => 12]);
        db()->prepare('UPDATE users SET password_hash=? WHERE id=?')->execute([$hash, $user['id']]);
        log_action(db(), (int)$user['id'], 'password_changed');
        $msg = 'Password changed successfully.';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Change Password - Admin</title>
<link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<?php include __DIR__ . '/../../views/layouts/nav.php'; ?>
<main class="container narrow">
  <div class="card">
    <h1>Change Password</h1>
    <?php if ($msg): ?><div class="alert"><?= e($msg) ?></div><?php endif; ?>
    <?php if ($err): ?><div class="alert" style="border-color:var(--bad)"><?= e($err) ?></div><?php endif; ?>
    <form method="post" class="form" autocomplete="off">
      <?= csrf_field() ?>
      <label>Current Password <input name="old_password" type="password" required autocomplete="current-password"></label>
      <label>New Password (min 8 chars) <input name="new_password" type="password" minlength="8" required autocomplete="new-password"></label>
      <label>Confirm New Password <input name="confirm_password" type="password" minlength="8" required autocomplete="new-password"></label>
      <button class="btn">Update Password</button>
    </form>
  </div>
</main>
</body>
</html>
