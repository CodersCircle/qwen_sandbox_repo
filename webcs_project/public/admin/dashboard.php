<?php
declare(strict_types=1);
require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../src/Auth/auth.php';
require_once __DIR__ . '/../src/Models/Complaint.php';

// 🔒 SERVER-SIDE AUTH GATE — bina login yahan se aage kuch nahi milega
require_login();

$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    require_csrf();
    if ($_POST['action'] === 'update_status') {
        Complaint::updateStatus(db(), (int)$_POST['id'], $_POST['status'] ?? '', trim($_POST['remark'] ?? '') ?: null);
        $flash = 'Complaint updated.';
    }
}

require_once __DIR__ . '/../src/Models/Complaint.php';

$search = trim($_GET['search'] ?? '');
$statusF = $_GET['status'] ?? '';
$rows = Complaint::all(db(), $search, $statusF);

$counts = db()->query("SELECT status, COUNT(*) n FROM complaints GROUP BY status")->fetchAll(PDO::FETCH_KEY_PAIR);
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Dashboard - MES CHAFB</title>
<link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<?php include __DIR__ . '/../../views/layouts/nav.php'; ?>
<main class="container">
  <h1>Dashboard</h1>
  <p class="muted">Welcome, <?= e($_SESSION['user']['fullName']) ?> · role: <?= e($_SESSION['user']['role']) ?></p>

  <div class="grid">
    <div class="stat"><b><?= (int)($counts['open'] ?? 0) ?></b> Open complaints</div>
    <div class="stat"><b><?= (int)($counts['in_progress'] ?? 0) ?></b> In progress</div>
    <div class="stat"><b><?= (int)($counts['closed'] ?? 0) ?></b> Closed</div>
    <div class="stat"><b><a href="/admin/list_occupants.php" style="font-size:1.7rem">Occupants →</a></b> Directory</div>
  </div>

  <?php if ($flash): ?><div class="alert"><?= e($flash) ?></div><?php endif; ?>

  <form method="get" class="filters card" style="padding:14px">
    <input name="search" placeholder="Search name / qtr / subject / token" value="<?= e($search) ?>">
    <select name="status">
      <option value="">All statuses</option>
      <?php foreach (['open','in_progress','closed'] as $s): ?>
        <option value="<?= $s ?>" <?= $statusF===$s?'selected':'' ?>><?= ucfirst(str_replace('_',' ',$s)) ?></option>
      <?php endforeach; ?>
    </select>
    <button class="btn sm">Filter</button>
  </form>

  <table>
    <thead><tr><th>Token</th><th>Name</th><th>Qtr</th><th>Contact</th><th>Subject</th><th>Status</th><th>Date</th><th>Action</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><code><?= e($r['token']) ?></code></td>
        <td><?= e($r['name']) ?></td>
        <td><?= e($r['qtr_no']) ?></td>
        <td><?= e($r['contact_number']) ?></td>
        <td><?= e($r['subject']) ?></td>
        <td><span class="pill <?= e($r['status']) ?>"><?= e(str_replace('_',' ',$r['status'])) ?></span></td>
        <td><?= e($r['created_on']) ?></td>
        <td>
          <form method="post" style="display:flex;gap:6px">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="update_status">
            <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
            <select name="status" style="padding:5px;background:#0b1120;color:#e2e8f0;border:1px solid #334155;border-radius:6px">
              <?php foreach (['open','in_progress','closed'] as $s): ?>
                <option <?= $r['status']===$s?'selected':'' ?>><?= $s ?></option>
              <?php endforeach; ?>
            </select>
            <input name="remark" placeholder="Remark" style="padding:5px;width:110px;background:#0b1120;color:#e2e8f0;border:1px solid #334155;border-radius:6px">
            <button class="btn sm">Save</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="8" class="muted">No complaints found.</td></tr><?php endif; ?>
    </tbody>
  </table>
</main>
</body>
</html>
