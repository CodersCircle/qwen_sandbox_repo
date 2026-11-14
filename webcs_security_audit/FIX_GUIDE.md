# 🔧 MESCHAFB — Complete Fix Guide (webcs_security_audit)

**Site:** https://www.meschafb.com/ + /csadmin/
**Purpose:** Har vulnerability ka exact fix — copy-paste ready code ke saath
**Priority:** P0 = turant karo | P1 = is week mein | P2 = is month mein

---

## FIX 1 (P0) — Server-Side Auth Gate: `/csadmin/*` ke sabhi pages bina login khul rahe hain

**Problem:** `dashboard.php`, `list_complaint_booking.php`, `list_occupant.php`, `add_complaint_booking.php`, `chanage_password.php`, `ajax/AjaxActions.php` — koi bhi anonymous user directly khol sakta hai. Koi `session` check nahi hai.

**Fix:** Ek file banao `/csadmin/includes/auth_check.php`:

```php
<?php
// /csadmin/includes/auth_check.php
// HAR admin page ki pehli line honi chahiye: require_once 'includes/auth_check.php';

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/csadmin/',
        'domain'   => 'www.meschafb.com',
        'secure'   => true,      // HTTPS only
        'httponly' => true,      // JS access band
        'samesite' => 'Strict'   // CSRF mitigation
    ]);
    session_start();
}

// Login page ko allow karo, baaki sab ke liye session zaroori
$self = basename($_SERVER['SCRIPT_NAME']);
$publicPages = ['index.php', 'login.php', 'logout.php'];

if (!isset($_SESSION['admin_id']) && !in_array($self, $publicPages)) {
    header('Location: index.php');   // login page par bhejo
    exit;
}

// AJAX requests ke liye JSON 401, redirect nahi
if (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])
    && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'
    && !isset($_SESSION['admin_id'])) {
    http_response_code(401);
    echo json_encode(['status' => 'unauthorized']);
    exit;
}
```

**Har admin file ke bilkul top par ye line add karo** (PHP open tag ke turant baad):

```php
<?php require_once __DIR__ . '/includes/auth_check.php';   // dashboard.php etc.
// subfolders me (jaise ajax/AjaxActions.php):
<?php require_once __DIR__ . '/../includes/auth_check.php';
```

**Login success par session set karo** (`login.php` me password verify hone ke baad):

```php
session_regenerate_id(true);              // session fixation attack rokta hai
$_SESSION['admin_id'] = $row['id'];
$_SESSION['admin_user'] = $row['username'];
```

**Verify (fix ke baad ye 401/redirect dikhna chahiye):**
```bash
curl -I "https://www.meschafb.com/csadmin/dashboard.php"          # → 302 to index.php
curl -I "https://www.meschafb.com/csadmin/list_occupant.php"      # → 302
curl -X POST "https://www.meschafb.com/csadmin/ajax/AjaxActions.php" -H "X-Requested-With: XMLHttpRequest"  # → 401
```

---

## FIX 2 (P0) — IDOR / Mobile Number Leak: `add_complaint_booking.php?editid=N`

**Problem:** Bina login ke `editid=1..55` badal-badal kar poore camp ke **name + mobile + quarter** leak ho rahe the (LEAK_PROOF_REPORT.md Proof 3). Ye DPDP Act 2023 / GDPR violation hai.

**Fix (2 layers):**

**Layer 1:** FIX 1 ka auth gate — bina login page hi nahi khulega.

**Layer 2:** Server par record ownership verify karo (horizontal privilege check):

```php
// add_complaint_booking.php — editid use karne se PEHLE
$editid = filter_input(INPUT_GET, 'editid', FILTER_VALIDATE_INT);
if ($editid === false || $editid === null) { die('Invalid ID'); }

$stmt = $pdo->prepare("SELECT * FROM complaints WHERE id = ? AND assigned_to = ?");
$stmt->execute([$editid, $_SESSION['admin_id']]);  // sirf apna record
$row = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$row) { http_response_code(403); die('Not your record'); }
```

**Extra hardening:** Auto-increment `editid` chhod kar random UUID use karo taaki enumeration possible hi na ho.

---

## FIX 3 (P0) — Open Directory Listing (`/csadmin/includes/`, `/classes/`, `/ajax/`)

**Problem:** Apache "Index of /" se poora source-file inventory public hai.

**Fix:** `/csadmin/.htaccess` (aur root `.htaccess`) me:

```apache
Options -Indexes

# PHP source files ko direct access se bachao (includes/classes me logic hai)
<FilesMatch "\.(inc|sql|log|md|bak)$">
    Require all denied
</FilesMatch>

# includes/ aur classes/ folders ko toh browser se access hi na ho
RedirectMatch 403 ^/csadmin/(includes|classes)/.*\.php$
```

Ya nginx use karte ho toh:
```nginx
location ~ /(includes|classes|config)/ { deny all; }
autoindex off;
```

**Verify:** `curl -I https://www.meschafb.com/csadmin/includes/` → `403 Forbidden` aana chahiye (abhi `200 OK` + listing aa rahi hai).

---

## FIX 4 (P0) — Production Debug Mode OFF: `ajax/AjaxActions.php`

**Problem:** File har request ka input `<pre>Array(...)</pre>` me echo kar rahi hai — attacker ko internal parameter names, SQL structure ka hint milta hai.

**Fix:**
```php
// REMOVE ya comment out karo:
echo "<pre>"; print_r($_REQUEST); echo "</pre>";   // ❌ DELETE THIS LINE
var_dump($_POST);                                   // ❌ DELETE THIS LINE

// Error reporting production me band:
ini_set('display_errors', '0');
error_reporting(E_ALL);
ini_set('log_errors', '1');
ini_set('error_log', '/var/log/meschafb/error.log');  // errors sirf server log me
```

---

## FIX 5 (P1) — chanage_password.php: Plain-Text Password Fields + Client-Side Old-Password Check

**Problem (source code me verified, lines 225–249):**
```html
<input type="text" name="old_pasword" ... />         <!-- ❌ type=text = dikhta hai! -->
<input type="text" name="new_password" ... />        <!-- ❌ shoulder-surf, screen-record, autofill leak -->
<input type="hidden" name="old_password_hid" ... />  <!-- ❌ purana password client se aa raha = bypass -->
```
JS validation (`validatePaswrod()`) sirf empty-check karti hai — koi security nahi.

**Fix — HTML:**
```html
<input type="password" name="old_password" autocomplete="current-password" required />
<input type="password" name="new_password" autocomplete="new-password" minlength="10" required />
<input type="password" name="retype_new_password" autocomplete="new-password" required />
<!-- hidden old_password_hid field PURI TARAH HATA DO -->
```

**Fix — Server (password verify DB se karo, client se nahi; hash store karo):**
```php
// POST handler
if (!$csrf_valid)                     { die('Invalid token'); }
if ($_POST['new_password'] !== $_POST['retype_new_password']) { die('Passwords do not match'); }

$stmt = $pdo->prepare("SELECT password FROM admins WHERE id = ?");
$stmt->execute([$_SESSION['admin_id']]);
$hash = $stmt->fetchColumn();

// ❌ PURANA TARIKA (plain text compare): if ($_POST['old_pasword'] == $hash)
if (!password_verify($_POST['old_password'], $hash)) {
    die('Old password incorrect');
}
$newHash = password_hash($_POST['new_password'], PASSWORD_BCRYPT);
$pdo->prepare("UPDATE admins SET password = ? WHERE id = ?")->execute([$newHash, $_SESSION['admin_id']]);
session_regenerate_id(true);
```

**DB migration:** agar passwords abhi plain text me stored hain, ek time par sab ko reset karwa kar bcrypt/argon2 hashes migrate karo.

**Note:** File ka naam bhi sudharo — `chanage_password.php` → `change_password.php` (rename ke baad saare links update karo).

---

## FIX 6 (P1) — CSRF Tokens: Saare Forms + AJAX

**Problem:** Kisi bhi form mein CSRF token nahi — malicious site se admin ke through complaint delete / password change karwana possible.

**Fix — token generate (`auth_check.php` ke neeche add karo):**
```php
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
```

**Har form me hidden field:**
```html
<form method="post" action="chanage_password.php">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
    ...
</form>
```

**Har POST handler me verify:**
```php
if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? '')) {
    http_response_code(419); die('CSRF check failed');
}
```

**AJAX ke liye** header bhejo:
```js
$.ajaxSetup({ headers: { 'X-CSRF-Token': document.querySelector('meta[name=csrf-token]').content } });
```

---

## FIX 7 (P1) — Insecure Session Cookie (PHPSESSID)

**Problem:** Cookie me `HttpOnly`, `Secure`, `SameSite` flags missing → XSS se cookie chori possible.

**Fix:** `php.ini` level:
```ini
session.cookie_secure = 1
session.cookie_httponly = 1
session.cookie_samesite = Strict
session.use_strict_mode = 1
session.regenerate_destroy = 1
```
Ya runtime (FIX 1 ke `session_set_cookie_params` me already included hai).

---

## FIX 8 (P2) — SQL Injection Guard: PDO Prepared Statements Everywhere

**Problem:** Purane code me `mysql_query("... $_GET[editid] ...")` type queries common hain is template me.

**Fix pattern:**
```php
// ❌ DANGEROUS
$sql = "SELECT * FROM complaints WHERE id = " . $_GET['editid'];

// ✅ SAFE
$stmt = $pdo->prepare("SELECT * FROM complaints WHERE id = ?");
$stmt->execute([filter_input(INPUT_GET, 'editid', FILTER_VALIDATE_INT)]);
```

Saath output escaping (XSS ke liye):
```php
echo htmlspecialchars($row['complaint_desc'], ENT_QUOTES, 'UTF-8');
// ya shortcut: <?= $val ?> ki jagah {{ }} engine use karo
```

---

## FIX 9 (P2) — SMS Resend Loop (Main Site Registration)

**Problem:** OTP resend button par koi cooldown/rate-limit nahi — user spam kar sakta hai, SMS cost loop ban jata hai.

**Fix — server-side rate limit:**
```php
$last = $_SESSION['otp_last_sent'] ?? 0;
if (time() - $last < 60) {                    // 60 sec cooldown
    die(json_encode(['error' => 'Please wait before requesting another OTP']));
}
$sentToday = get_sms_count_today($_POST['mobile']);   // DB counter
if ($sentToday >= 10) { die(json_encode(['error' => 'Daily OTP limit exceeded'])); }
$_SESSION['otp_last_sent'] = time();
```

**Fix — client side (UX layer only, server check optional nahi hai!):**
```js
btn.disabled = true;
let t = 60;
const iv = setInterval(() => {
    btn.textContent = `Resend OTP (${--t}s)`;
    if (t <= 0) { clearInterval(iv); btn.disabled = false; btn.textContent = 'Resend OTP'; }
}, 1000);
```

---

## FIX 10 (P2) — Security Headers Add Karo

`.htaccess` me:
```apache
Header always set X-Content-Type-Options "nosniff"
Header always set X-Frame-Options "SAMEORIGIN"
Header always set Referrer-Policy "strict-origin-when-cross-origin"
Header always set Content-Security-Policy "default-src 'self'; script-src 'self' 'unsafe-inline'"
```

---

## ✅ Deployment Checklist (Is Order Me Karo)

| # | Action | Time | Verify Command |
|---|--------|------|----------------|
| 1 | `auth_check.php` banao + har admin file me include | 1 hr | `curl -I .../dashboard.php` → 302 |
| 2 | `.htaccess` Options -Indexes + folder deny | 5 min | `curl -I .../includes/` → 403 |
| 3 | AjaxActions.php debug echo remove | 5 min | POST karo → `<pre>Array` na aaye |
| 4 | Password fields `type=password` + server-side verify | 1 hr | Page source me `type="text"` na mile |
| 5 | CSRF tokens sab forms me | 2 hr | Token ke bina POST → 419 |
| 6 | Cookie flags (php.ini) | 10 min | `curl -I` → Set-Cookie me HttpOnly+Secure |
| 7 | IDOR ownership check | 2 hr | Dusre user ka editid → 403 |
| 8 | SMS cooldown + rate limit | 1 hr | 60s me 2nd OTP → error |
| 9 | Security headers | 10 min | securityheaders.com scan → A grade |
| 10 | Re-audit / pen-test | — | Poora LEAK_PROOF_REPORT dobara chalao, sab fail hona chahiye |

**⚠️ Pehle staging par lagao, test karo, phir live.** Backup lena mat bhoolna.

---

*Folder: `webcs_security_audit/` — Files: FIX_GUIDE.md (ye file), LEAK_PROOF_REPORT.md, REPORT_1_main_site.md, REPORT_2_csadmin_panel.md, README.md*
