<?php
declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/../src/Models/Complaint.php';

// Public status check — by random TOKEN only. No numeric IDs, no PII dump.
$msg = ''; $row = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $token = trim($_POST['token'] ?? '');
    if ($token !== '') {
        $row = Complaint::byToken(db(), $token);
        $msg = $row ? '' : 'No complaint found for that token.';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Track Complaint - MES CHAFB</title>
<link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<?php include __DIR__ . '/../views/layouts/nav.php'; ?>
<main class="container narrow">
  <h1>Check Complaint Status</h1>
  <form method="post" class="card form">
    <?= csrf_field() ?>
    <label>Tracking Token (e.g. MES-2026-00A1F3) <input name="token" required maxlength="30" autocomplete="off"></label>
    <button class="btn">Check Status</button>
  </form>

  <?php if ($msg): ?><div class="alert" style="border-color:var(--bad)"><?= e($msg) ?></div><?php endif; ?>

  <?php if ($row): ?>
  <div class="card">
    <h3><?= e($row['subject']) ?> <span class="pill <?= e($row['status']) ?>"><?= e(str_replace('_',' ',$row['status'])) ?></span></h3>
    <p class="muted">Token: <code><?= e($row['token']) ?></code> · Quarter: <?= e($row['qtr_no']) ?> · Filed on: <?= e($row['created_on']) ?></p>
    <?php if ($row['closed_on']): ?><p class="muted">Closed on: <?= e($row['closed_on']) ?></p><?php endif; ?>
    <?php if ($row['remark']): ?><p><b>Remark:</b> <?= e($row['remark']) ?></p><?php endif; ?>
  </div>
  <?php endif; ?>
</main>
</body>
</html>
