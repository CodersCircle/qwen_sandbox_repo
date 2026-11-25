<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/Models/Complaint.php';

// Public complaint submission (user side) — replaces complaint.php
start_secure_session();

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $name  = trim($_POST['name'] ?? '');
    $phone = preg_replace('/\D/', '', $_POST['contact_number'] ?? '');
    $qtr   = trim($_POST['qtr_no'] ?? '');
    $subj  = trim($_POST['subject'] ?? '');
    $desc  = trim($_POST['description'] ?? '');

    if ($name === '' || strlen($phone) < 10 || $qtr === '' || $subj === '' || $desc === '') {
        $msg = 'Please fill all valid fields.';
    } else {
        $token = Complaint::create(db(), $name, $phone, $qtr, $subj, $desc, $_POST['category'] ?? 'Civil');
        $msg = "Complaint registered! Your tracking token: <b>{$token}</b> (save it to check status).";
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>File a Complaint - MES CHAFB</title>
<link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<?php include __DIR__ . '/../views/layouts/nav.php'; ?>
<main class="container narrow">
  <h1>Register Complaint</h1>
  <?php if ($msg): ?><div class="alert"><?= $msg ?></div><?php endif; ?>
  <form method="post" class="card form">
    <?= csrf_field() ?>
    <label>Name <input name="name" required maxlength="80"></label>
    <label>Contact Number <input name="contact_number" inputmode="numeric" pattern="[0-9]{10}" required></label>
    <label>Quarter No. <input name="qtr_no" required maxlength="20"></label>
    <label>Category
      <select name="category"><option>Civil</option><option>Electrical</option><option>Plumbing</option><option>Carpentry</option></select>
    </label>
    <label>Subject <input name="subject" required maxlength="120"></label>
    <label>Description <textarea name="description" rows="4" required maxlength="2000"></textarea></label>
    <button class="btn">Submit Complaint</button>
  </form>
  <p class="muted">You will receive a tracking token like <code>MES-2026-XXXXXX</code>. Use <a href="/docket_status.php">Check Status</a> to track.</p>
</main>
</body>
</html>
