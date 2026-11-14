# Security & Loop Audit Report — File 2 of 2
# Admin Panel: https://www.meschafb.com/csadmin/
**Audit date:** 2026-11-15 · **Method:** external black-box review (unauthenticated requests only; no credential guessing, no data extraction)
**Application:** Complaint Handling System admin area (PHP sessions + Apache, "Giao" style Bootstrap 3 admin theme)

---

## ⚠️ HEADLINE FINDING — THE ADMIN PANEL HAS NO SERVER-SIDE AUTHENTICATION GATE

Without any login, session cookie, or token, the following admin pages returned **HTTP 200 with full application content** to a plain anonymous `curl` request:

| Unauthenticated URL | Result |
|---|---|
| `/csadmin/dashboard.php` | **200** – full admin dashboard shell (menu, complaint counters layout) |
| `/csadmin/list_complaint_booking.php?ds=1&cs=1` | **200** – complaint filter/search UI + print link |
| `/csadmin/list_occupant.php?cs=1` | **200** – occupant (resident) listing UI with location/quarter/status filters |
| `/csadmin/chanage_password.php` | **200** – password-change form for the admin account |
| `/csadmin/ajax/AjaxActions.php` | **200** – live AJAX handler (echoes its request array) |
| `/csadmin/ajax/`, `/csadmin/js/`, `/csadmin/includes/` | **200** – **Apache directory listings** exposing source filenames + modification dates |

This means authorization is enforced **only by hiding links / client-side redirect after login page**, not by checking `$_SESSION['logged_in']` at the top of each admin script. Any visitor can reach admin functionality directly by typing the URL. For an army-installation complaint system this exposes PII of servicemembers/residents (names, mobile numbers, quarters, dockets) as soon as any listing endpoint returns rows (the tested instance currently renders empty tables without a valid session context, but the pages, forms, filters and handlers are fully reachable — and `AjaxActions.php` responds).

**Fix (mandatory, every admin file):**
```php
// /csadmin/includes/auth.php  — require() as line 1 of EVERY csadmin/*.php
session_start();
if (empty($_SESSION['admin_user_id'])) {
    header('Location: /csadmin/index.php'); exit;
}
session_regenerate_id(true); // on privilege change
```

---

## A. LOOP FINDINGS (admin panel)

### L-1. Login redirect loop risk: `index.php` ↔ `login.html` (HIGH)
- The login form (`/csadmin/`) posts to `action=""` (itself).
- On failed login the error message links to **`index.html`**: `<a href="index.html">Invalid username or password</a>`.
- Dashboard/menu links also point to **`login.html`**.
- Neither `index.html` nor `login.html` exists in `/csadmin/` (both fall through to the server's catch-all that serves the *public homepage*, md5-identical to `/`).

Result: broken link cycle — login error → static homepage (no way back to the form), and menu "Login" → non-existent `login.html`. If someone adds redirects like `index.html→index.php` while `index.php` later redirects unauthenticated users to `login.html` which redirects back, this exact mix of `.php/.html` targets is a well-known cause of `ERR_TOO_MANY_REDIRECTS`.
**Fix:** standardize on one entry (`index.php`), post to an explicit endpoint (`process_login.php`), and make logout/login redirects terminate: `logout.php` must destroy the session then send the user to the login page **once** (guard: if already logged out, do not chain further redirects).

### L-2. `logout.php` issues a new session before redirect (MEDIUM)
Observed response headers for `GET /csadmin/logout.php`:
```
302 Found
Set-Cookie: PHPSESSID=0425fc...; path=/     ← brand-new session ID minted during logout
location: index.php
```
Classic bug: `session_start()` runs, then the code redirects, so an anonymous visitor gets a fresh cookie instead of a destroyed one; if `unset()`/`session_destroy()` ordering is wrong, stale session data survives → inconsistent auth state and possible bounce loops between `index.php` and post-logout targets.
**Fix:**
```php
session_start();
$_SESSION = [];
if (ini_get("session.use_cookies")) {
    setcookie(session_name(), '', time()-42000, '/');
}
session_destroy();
header('Location: index.php'); exit;   // exactly one redirect
```

### L-3. Filter/pagination self-posting loops (LOW–MEDIUM)
`list_complaint_booking.php` uses `action=""` plus JS `location.href='list_complaint_booking.php?perpage='+per_page`, and dashboard links carry state flags `?ds=1..5&cs=1` that the same page re-emits in its filter form. With no validation of `ds/cs/perpage`, a bad value can make the page render a form whose submit returns the same invalid state (user-visible refresh loop). Combined with the missing-auth gate above, these GET parameters (`ds`, `cs`, `perpage`, `location_name`, `group_name`, `status`) are the prime SQL-injection test surface for a follow-up white-box review.
**Fix:** cast params to int / allowlist values; ignore unknown values instead of echoing them back; paginate with validated bounds.

### L-4. Directory-listing crawl loops (LOW)
Because `Options +Indexes` is on under `/csadmin/`, every listing page offers sort links (`?C=N;O=D`, `?C=M;O=A`…) that re-query the same directory endlessly — crawlers/bots loop over these variants and cache them. It also hands attackers a complete file map (`AjaxActions.php`, `functions.php`, `subs_core.php`, `out.php`, `CJKdata.php`, old jQuery files…).
**Fix:** `Options -Indexes` globally for `/csadmin/`.

---

## B. SECURITY FINDINGS (admin panel)

### S-1. Missing authentication / broken access control (CRITICAL)
See headline table above. CVSS-equivalent: network, low complexity, no privileges required to reach admin functions of a defence-establishment system. Remediate first; everything else below is secondary until this is closed.

### S-2. No CSRF token + GET-based destructive actions (CRITICAL)
The login form and the admin forms contain **no anti-CSRF token** anywhere in the HTML. Worse, record deletion is wired to a **GET navigation**:
```js
function deleteUnitConfirm(str){ var r=confirm("Are you sure to delete this record?");
                                if(r==true){ window.location = str; } }   // ← GET delete link
```
A confirm dialog is not a security control: an attacker page can hotlink `.../delete_record.php?id=N` inside an image tag while the admin is logged in → silent record deletion (and pre-rendered `<img src>` needs no click at all if confirmation is skipped server-side). Password change (`chanage_password.php`) posts to `action="#"` with no token → **forced admin password change via CSRF** is possible once the endpoint is identified.
**Fix:** synchronizer-token pattern on every form/AJAX; state changes must be POST(+token); add `SameSite=Lax/Strict` cookies.

### S-3. Insecure direct object references & enumerable IDs (HIGH)
Admin screens act on raw numeric keys (`?ds=1&cs=1`, `list_occupant.php?cs=1`, quarter/location numeric IDs, per-record delete URLs built server-side). With S-1 present, any internet user can iterate these IDs across the whole complaint/occupant dataset.
**Fix:** server-side authorization per record + non-enumerable identifiers.

### S-4. Credentials handled insecurely (HIGH)
Evidence from served HTML:
- Login form has **no CAPTCHA and no lockout signal**; server replies distinctly ("Invalid username or password") — usable for unlimited online password guessing against a single valid account.
- Password-change page accepts `old_pasword` / `new_password` / `retype_new_password` as **`type="text"`** (not `password`) and ships a hidden field `old_password_hid` — i.e., the current password is round-tripped through the browser in plaintext, ending up in page cache, proxies and shoulder-surfing.
- Client-side comparison of passwords (`action="#"` + JS) again implies weak server checks.
**Fix:** `type="password"` + autocomplete attributes; never echo old password into any field; verify old password server-side from hash; add rate-limit/CAPTCHA and account lockout; enforce password policy + bcrypt/argon2 storage.

### S-5. Session cookie hardening absent (HIGH)
`Set-Cookie: PHPSESSID=...; path=/` — missing `Secure`, `HttpOnly`, `SameSite`. The same cookie name/scope is shared with the public site root, so a single XSS anywhere under the domain (public site has many DOM sinks) steals the **admin** session.
**Fix:**
```
session.cookie_secure=1; session.cookie_httponly=1; session.cookie_samesite=Lax
session.name=CSADMINSESSID; session.cookie_path=/csadmin
session.use_strict_mode=1; regenerate on login
```

### S-6. Security headers missing (HIGH)
No `X-Frame-Options`/CSP `frame-ancestors` ⇒ the admin login and dashboards can be framed → **clickjacking of an authenticated administrator** (e.g., overlay tricks on the delete links). Also no HSTS, X-Content-Type-Options, Referrer-Policy.
**Fix:** as per report 1 §S-1, plus CSP `frame-ancestors 'none'` scoped to `/csadmin/`.

### S-7. Server information disclosure (MEDIUM)
- `Server: Apache` banner (version stripped but product exposed) and legacy `Expires: Thu, 19 Nov 1981` PHP fingerprint.
- Full source-file inventory leaked by open directories (incl. `includes/functions.php`, `subs_core.php`, `out.php`, CJK font dictionary `.dat` files ≈1.4 MB — indicating an unused PDF/Indic-transliteration library still deployed).
- Filename typo `chanage_password.php` and debug leftover `ajax/AjaxActions.php` printing its `$_REQUEST` array (`<pre>Array()</pre>`) — a live parameter-discovery oracle for the admin AJAX controller.
**Fix:** close indexes, delete unused libraries/debug echoes, move AJAX dispatch behind auth+allowlist of actions.

### S-8. Outdated vulnerable JS stack inside admin (MEDIUM)
jQuery **1.3.2 / 1.7.1 / 1.8.3** (multiple known XSS prototype-pollution/`htmlPrefilter` CVEs incl. CVE-2020-11022 family for <3.5), jQuery UI 1.10.1, Bootstrap 3.x EOL, pikaday/moment bundles loaded on every admin page. These amplify any injection point found in the listing pages (S-3).
**Fix:** consolidate on one supported jQuery (≥3.7), upgrade or remove dead plugins, add SRI/self-host.

### S-9. Catch-all 200 masking brute-force & scans (LOW–MEDIUM)
Requests to `/csadmin/login.php`, `/csadmin/dashboard-notexist.php` etc. return the *public* homepage with status 200 instead of 404/403, defeating WAF/log detection of probing.
**Fix:** real status codes; log + alert repeated failures per IP.

---

## C. Priority action list (admin panel)
1. **Add a session check at the top of every `/csadmin/*.php`** (auth.php include) — closes CRITICAL S-1/L-3 exploitation path today.
2. CSRF tokens everywhere; convert GET deletes to authorized POSTs (S-2).
3. Harden login: CAPTCHA/rate-limit/lockout, `type=password`, no old-password round-trip (S-4).
4. Cookie/session hardening + dedicated session name/path + regenerate on login (S-5, L-2).
5. `Options -Indexes`, remove debug echo in `AjaxActions.php`, fix `index.html`/`login.html` broken redirect cycle (L-1, L-4, S-7).
6. Add `frame-ancestors 'none'`, HSTS, XCTO headers to `/csadmin/` (S-6).
7. Upgrade jQuery/jQuery UI/Bootstrap inside the panel (S-8).
8. White-box review of `list_complaint_booking.php`, `list_occupant.php`, `AjaxActions.php` for SQL injection on `ds, cs, perpage, location_name, group_name, status` parameters (L-3, S-3).

---
*Both reports are based solely on externally observable responses; internal code was not accessed. Findings marked "recommend white-box check" require source review to confirm.*
