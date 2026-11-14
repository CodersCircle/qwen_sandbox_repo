# Security & Loop Audit Report — File 1 of 2
# Main Public Site: https://www.meschafb.com/
**Audit date:** 2026-11-15 · **Method:** external black-box review (HTTP requests + analysis of publicly served HTML/JS only; no exploitation, no brute-force)
**Application:** "Complaint Handling System" — Military Engineer Services, Command Hospital Airforce Bangalore (PHP + Apache + jQuery)

---

## A. LOOP FINDINGS (public site)

### L-1. Redirect / rewrite loop risk at the root domain (MEDIUM)
Observed behavior:
| Request | Result |
|---|---|
| `http://www.meschafb.com/` | 301 → `https://www.meschafb.com/` ✅ (correct) |
| `https://meschafb.com/` (non-www) | **200 OK served directly — NO redirect to www** ❌ |
| Any unknown path (`/robots.txt`, `/.env`, `/phpinfo.php`, `/login.php`, `/admin/`…) | **200 OK serving the homepage** (catch-all rewrite) ❌ |

Risk: the non-www host is not canonicalized to www, so the same site is reachable under multiple hostnames (session/cookie scope ambiguity, duplicate content). Combined with the catch-all rewrite, the server answers *every* path with 200 — a classic precondition for **redirect loops** if an HTTPS-forcing rule or app-level canonical redirect is ever added inconsistently across the two vhosts (e.g., app redirects to `www.` while webserver redirects `www.`→apex ⇒ `ERR_TOO_MANY_REDIRECTS`).

Fix:
```apache
# Single canonical rule set in one place (.htaccess), never split between app and server
RewriteCond %{HTTPS} off [OR]
RewriteCond %{HTTP_HOST} !^www\.meschafb\.com$ [NC]
RewriteRule ^ https://www.meschafb.com%{REQUEST_URI} [R=301,L]
```
and remove the catch-all rewrite for non-existent files: add `RewriteCond %{REQUEST_FILENAME} !-f` / `!-d` guards, return real **404** for missing paths.

### L-2. Infinite OTP resend loop via unauthenticated AJAX endpoint (HIGH)
`ajax_directory.js` exposes `resendOTPNumber()` which calls:
```
POST/GET /AjaxActions.php?action=RESENDOTP&resentotp=1&mobile_no=<any>&resentotpno=<any>
```
There is **no CAPTCHA, no session binding, and no rate limit**. An attacker (or a buggy client auto-retry) can call this in a loop → infinite SMS-generation loop against any Indian mobile number (SMS-bombing / cost abuse / harassment). Client-side JS also contains dead retry branches (`reloadPage()`, duplicated `if(res==0)` conditions) that show validation logic was copy-pasted without testing.

Fix: server-side throttle (max 3 OTPs per mobile per 10 min + per-IP limit), require a server-issued session token/CAPTCHA before `RESENDOTP`, and make the OTP request idempotent with expiry.

### L-3. JavaScript logic loops / broken control flow (LOW–MEDIUM)
In `ajax_directory.js`:
- `checkMobileNumberExist()`: two identical branches `if(res==0){...} else if(res==0){...}` — the second is unreachable; the intended "mobile exists" path never runs.
- `checkBookingOTPNumber()`: success handler has an unconditional `{ ... }` block (the `if` was removed) — UI state is applied even on empty/error responses, which can trigger repeated user retries.
- Every function ends with `return false;` regardless of AJAX result → forms depend entirely on fragile client-side gating; failures cause users to resubmit repeatedly (duplicate complaint bookings).

Fix: restore proper conditionals, centralize AJAX error handling (`error:` callbacks are absent everywhere — failed requests silently hang the UI).

### L-4. Double-loading of scripts/pages (LOW)
`index.php` loads `js/jquery.min.js` twice (head + body); pages load both `jquery.touchwipe.js` **and** `jquery.wipetouch.min.js`, both `modernizr.js` **and** `vendor/custom.modernizr.js`, both `jquery.easing.js` **and** `jquery.easing.1.3.min.js`. Redundant includes increase attack surface and cause plugin re-init loops (slider/carousel handlers bound twice).

---

## B. SECURITY FINDINGS (public site)

### S-1. Missing security headers on every response (HIGH)
Response headers contain only `Server: Apache` + `Content-Type`. Absent:
`Strict-Transport-Security`, `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`, `Content-Security-Policy`, `Permissions-Policy`.
⇒ Clickjacking, MIME-sniffing XSS, protocol downgrade, and no CSP to blunt injected scripts.

Fix (Apache):
```apache
Header always set Strict-Transport-Security "max-age=31536000; includeSubDomains"
Header always set X-Frame-Options "SAMEORIGIN"
Header always set X-Content-Type-Options "nosniff"
Header always set Referrer-Policy "strict-origin-when-cross-origin"
Header unset Server / ServerTokens Prod   # also hide version banner
```

### S-2. Client-side-only OTP validation = account/complaint takeover (CRITICAL)
`docket_status.php` validates Re-Open OTP **in the browser**:
```js
document.getElementById('userotp_'+getdocket).value != document.getElementById('hidOTP_'+getdocket).value
```
The pattern `hidOTP_<docket>` means the real OTP is placed in a hidden field of the page returned by the server. Anyone viewing source (or intercepting the response) reads the OTP and can close/re-open **any complaint using only its docket number** — no ownership proof required. The same client-compare pattern exists in `confirmCloseOTPComplaint()`.

Fix: OTP verification must be **server-side only**; never transmit the OTP value to the client; bind OTP to a server session + docket record; hash OTPs at rest.

### S-3. Unauthenticated data-disclosure oracle in `AjaxActions.php` (HIGH)
Public actions leak existence/state of personal records:
- `CHECKQUARTERALLOTEDALREADY(locationval, quarter_no)` → tells whether a quarter is registered/approved.
- `VALIDATEMOBILENUMBER(...)` → "already registered" vs "waiting for approval" per mobile number.
- `CHECKCOMPLAINTEXISTING(...)` → returns **live docket numbers** (`alert("Complaint already exist. Docket Number is : "+getval[1])`) — enumerable identifiers for an army installation's housing complaints.
- `UPDATEFEEDBACK(getval,getid)` → writes feedback for any docket id with no auth.
No CSRF token, no rate limit, no auth on any of these.

Fix: require session-bound authorization, return generic messages, rate-limit per IP, and add anti-CSRF tokens to all state-changing AJAX.

### S-4. Insecure direct object references (IDOR) (HIGH)
Numeric primary keys are exposed and accepted everywhere: `<option value="54">` (locations), `edit_registration.php?editid=<res>` returned by AJAX, `getid` in `UPDATEFEEDBACK`, `docketnumber`+`getmobile` in `SENDUSERCLOSECOMPLAINTOTP`. Changing one parameter accesses/edits other people's records.

Fix: authorize every object access against the session owner, or use non-guessable reference IDs (UUID/HMAC).

### S-5. Mixed content + vulnerable/outdated libraries (MEDIUM)
- Conditional comment loads `http://html5shiv.googlecode.com/svn/trunk/html5.js` (plain HTTP, third-party, defunct host) → MITM script-injection vector for old IE.
- External `https://use.fontawesome.com/0ba014576e.js` and Google Fonts without SRI (`integrity` attribute) → supply-chain XSS if the CDN/account is compromised.
- jQuery 3.3.1 (CVE-2019-11358, CVE-2020-11022/23), Bootstrap 3.x (EOL, XSS in tooltip/popover), Foundation-era plugins — all outdated.
Fix: self-host all assets, add SRI hashes, upgrade jQuery ≥3.7 / Bootstrap 5, remove http:// references entirely.

### S-6. Open APK distribution channel (MEDIUM)
`/complaints.apk` (4.5 MB) is downloadable over plain link with no checksum/signature info shown, and it will keep being served even after certificate rotation. Mobile clients built from it hit the same unprotected `AjaxActions.php` endpoints.
Fix: publish SHA-256 + signing cert details; serve via a versioned path; pin TLS in the app.

### S-7. Information disclosure via catch-all 200s & fingerprinting (LOW–MEDIUM)
Every nonexistent URL returns HTTP 200 + homepage (breaks SEO, hides scan results from monitoring, aids attacker confusion). `Server: Apache` banner exposed; `Expires: Thu, 19 Nov 1981` legacy PHP session header; internal dev paths (`localhost/complaint/`, `192.168.1.6/complaint/`) hardcoded in `ajax_directory.js` reveal the development topology.
Fix: real 404/403 status codes, `ServerTokens Prod`+`ServerSignature Off`, strip internal hostnames from production JS.

### S-8. No CSRF protection on public POST forms (HIGH)
`registration.php`, `complaint.php`, `docket_status.php`, `close_complaints.php` post with `method="post"` and no token field anywhere in the HTML. Cross-site request forgery allows attackers to create/close/reopen complaints as any victim whose OTP/docket they learn.
Fix: per-session CSRF token validated on every POST + AJAX header (`X-CSRF-Token`).

### S-9. Input validation is client-side only (HIGH)
Phone fields rely on `onkeypress="return isNumber(event)"` and `maxlength/minlength` attributes. Nothing observed indicates server-side prepared statements/validation (classic PHP+MySQL complaint systems of this vintage concatenate `$_POST` into SQL). Recommend immediate white-box check of `registration.php`/`complaint.php` query construction for **SQL injection**, and output-escaping review for **reflected/stored XSS** in remarks/comments fields (feedback comments render back into `docket_status.php`).
Fix: PDO/mysqli prepared parameters everywhere; `htmlspecialchars()` on all echoed user data; server-side allowlist validation mirroring the client rules.

---

## C. Priority action list (public site)
1. Move OTP verification server-side; stop sending OTP values to the browser (S-2).
2. Auth + rate-limit + CSRF on all `AjaxActions.php` actions (S-3, S-8, L-2).
3. Add HSTS/CSP/XFO/XCTO headers; canonicalize `meschafb.com → www` with one redirect rule set (S-1, L-1).
4. Replace catch-all 200 with true 404s; hide server banner and internal IPs (S-7).
5. Upgrade jQuery/Bootstrap, self-host CDN assets with SRI, drop http:// html5shiv (S-5).
6. White-box code review for SQLi/XSS/IDOR in the PHP sources (S-9, S-4).
