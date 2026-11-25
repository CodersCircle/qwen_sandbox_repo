<?php
declare(strict_types=1);
require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../src/Auth/auth.php';
require_once __DIR__ . '/../src/Models/Occupant.php';

// 🔒 auth gate — original csadmin me ye missing tha
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    require_csrf();
    if ($_POST['action'] === 'save') {
        $id = ($_POST['id'] ?? '') !== '' ? (int)$_POST['id'] : null;
        Occupant::upsert(db(), $id, trim($_POST['name']), preg_replace('/\D/', '', $_POST['contact_number']), trim($_POST['qtr_no']));
        $_SESSION['flash'] = $id ? 'Occupant updated.' : 'Occupant added.';
    } elseif ($_POST['action'] === 'delete' && $_SESSION['user']['role'] === 'admin') {
        db()->prepare('DELETE FROM occupants WHERE id=?')->execute([(int)$_POST['id']]);
        $_SESSION['flash'] = 'Occupant deleted.';
    }
    header('Location: /admin/list_occupants.php'); exit;
}

$search = trim($_GET['search'] ?? '');
$rows = Occupant::all(db(), $search);
$editId = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
$editRow = null;
if ($editId) {
    foreach ($rows as $r) if ((int)$r['id'] === $editId) { $editRow = $r; break; }
}
$flash = $_SESSION['flash'] ?? ''; unset($_SESSION['flash']);
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Occupants - Admin</title>
<link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<?php include __DIR__ . '/../../views/layouts/nav.php'; ?>
<main class="container">
  <h1>Occupant Directory</h1>
  <?php if ($flash): ?><div class="alert"><?= e($flash) ?></div><?php endif; ?>

  <form method="post" class="card form">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="id" value="<?= $editRow ? (int)$editRow['id'] : '' ?>">
    <h3><?= $editRow ? 'Edit Occupant #'.(int)$editRow['id'] : 'Add New Occupant' ?></h3>
    <label>Name <input name="name" required maxlength="80" value="<?= e($editRow['name'] ?? '') ?>"></label>
    <label>Contact Number <input name="contact_number" pattern="[0-9]{10}" required value="<?= e($editRow['contact_number'] ?? '') ?>"></label>
    <label>Quarter No. <input name="qtr_no" required maxlength="20" value="<?= e($editRow['qtr_no'] ?? '') ?>"></label>
    <button class="btn"><?= $editRow ? 'Update' : 'Add' ?></button>
    <?php if ($editRow): ?><a class="muted" style="margin-left:12px" href="/admin/list_occupants.php">Cancel edit</a><?php endif; ?>
  </form>

  <form method="get" class="filters card" style="padding:14px">
    <input name="search" placeholder="Search name / qtr / number" value="<?= e($search) ?>">
    <button class="btn sm">Search</button>
  </form>

  <table>
    <thead><tr><th>ID</th><th>Name</th><th>Qtr</th><th>Contact</th><th>Unit</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?= (int)$r['id'] ?></td>
        <td><?= e($r['name']) ?></td>
        <td><?= e($r['qtr_no']) ?></td>
        <td><?= e($r['contact_number']) ?></td>
        <td><?= e($r['unit']) ?></td>
        <td style="display:flex;gap:8px">
          <a class="btn sm" href="/admin/list_occupants.php?edit=<?= (int)$r['id'] ?>&search=<?= e(urlencode($search)) ?>">Edit</a>
          <?php if ($_SESSION['user']['role'] === 'admin'): ?>
          <form method="post" onsubmit="return confirm('Delete occupant?')">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
            <button class="btn sm red">Delete</button>
          </form>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="6" class="muted">No occupants found.</td></tr><?php endif; ?>
    </tbody>
  </table>
</main>
</body>
</html>
