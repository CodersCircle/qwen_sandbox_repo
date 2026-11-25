<?php
declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/../src/Models/Otp.php';

// Registration with SERVER-SIDE OTP verification (original: client-side JS only)
// + resend cooldown 60s + daily cap 5 (fixes infinite SMS loop)
$step = $_SESSION['reg_step'] ?? 'form';
$msg = ''; $err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $action = $_POST['do'] ?? '';
    $phone  = preg_replace('/\D/', '', $_POST['contact_number'] ?? '');

    if ($action === 'send_otp') {
        if (strlen($phone) !== 10) {
            $err = 'Enter a valid 10-digit mobile number.';
        } else {
            [$ok, $m] = Otp::send(db(), $phone);
            if ($ok) { $msg = $m; $_SESSION['reg_phone'] = $phone; $_SESSION['reg_step'] = 'verify'; $step = 'verify'; }
            else     { $err = $m; }
        }
    } elseif ($action === 'verify_otp') {
        [$ok, $m] = Otp::verify(db(), $_SESSION['reg_phone'] ?? '', $_POST['otp'] ?? '');
        if ($ok) {
            // auto-fill occupant name fields step — demo: mark verified & go to registration form
            $_SESSION['otp_verified'] = true;
            $msg = 'Mobile verified! Complete your profile below.';
        } else { $err = $m; }
    } elseif ($action === 'register') {
        if (empty($_SESSION['otp_verified'])) { $err = 'Verify OTP first.'; }
        else {
            Occupant::upsert(db(), null, trim($_POST['name']), $_SESSION['reg_phone'], trim($_POST['qtr_no']));
            log_action(db(), null, 'self_registration');
            unset($_SESSION['otp_verified'], $_SESSION['reg_phone'], $_SESSION['reg_step']);
            $step = 'done'; $msg = 'Registration complete. You can now file complaints.';
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Registration - MES CHAFB</title>
<link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<?php include __DIR__ . '/../views/layouts/nav.php'; ?>
<main class="container narrow">
  <h1>Self Registration</h1>
  <?php if ($msg): ?><div class="alert"><?= e($msg) ?></div><?php endif; ?>
  <?php if ($err): ?><div class="alert" style="border-color:var(--bad)"><?= e($err) ?></div><?php endif; ?>

  <?php if ($step !== 'done'): ?>
  <form method="post" class="card form">
    <?= csrf_field() ?>
    <label>Mobile Number <input name="contact_number" pattern="[0-9]{10}" required inputmode="numeric"
      value="<?= e($_SESSION['reg_phone'] ?? '') ?>" <?= isset($_SESSION['reg_phone']) ? 'readonly' : '' ?>>
    </label>
    <?php if ($step === 'verify'): ?>
      <label>OTP (6 digits) <input name="otp" pattern="[0-9]{6}" required inputmode="numeric"></label>
      <button class="btn" name="do" value="verify_otp">Verify OTP</button>
      <button class="btn sm" name="do" value="send_otp" style="margin-left:8px">Resend OTP</button>
      <p class="muted">Resend allowed once per 60 seconds, max 5/day.</p>
    <?php else: ?>
      <button class="btn" name="do" value="send_otp">Send OTP</button>
    <?php endif; ?>
  </form>

  <?php if (!empty($_SESSION['otp_verified'])): ?>
  <form method="post" class="card form">
    <?= csrf_field() ?>
    <h3>Your Details</h3>
    <label>Full Name <input name="name" required maxlength="80"></label>
    <label>Quarter No. <input name="qtr_no" required maxlength="20"></label>
    <button class="btn green" name="do" value="register">Complete Registration</button>
  </form>
  <?php endif; ?>
  <?php else: ?>
  <a class="btn" href="/complaint.php">File a Complaint →</a>
  <?php endif; ?>
</main>
<script>
// UI countdown for resend (server enforces the real limit)
document.querySelectorAll('button[value=send_otp]').forEach(b=>{
  b.form.addEventListener('submit',()=>{try{sessionStorage.setItem('lastOtp',Date.now())}catch(e){}});
});
const last=+sessionStorage.getItem('lastOtp')||0,left=60-Math.floor((Date.now()-last)/1000);
if(left>0){document.querySelectorAll('button[value=send_otp]').forEach(b=>{b.disabled=true;
  const t=setInterval(()=>{b.textContent=`Resend OTP (${--left}s)`;if(left<=0){clearInterval(t);b.disabled=false;b.textContent='Resend OTP'}},1000);});}
</script>
</body>
</html>
