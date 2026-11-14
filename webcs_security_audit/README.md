# MESCHAFB Security Audit — webcs_security_audit

| File | Content |
|------|---------|
| **FIX_GUIDE.md** ⭐ | Har vulnerability ka copy-paste fix (10 fixes, P0→P2, deployment checklist) |
| LEAK_PROOF_REPORT.md | Live-verified leak proofs (commands + outputs, demo-ready) |
| REPORT_1_main_site.md | Main site loops & security audit |
| REPORT_2_csadmin_panel.md | Admin panel full audit |

## Quick Fix Priority
- **P0 (today):** Auth gate on /csadmin/*, IDOR ownership check, directory listing off, debug echo off
- **P1 (this week):** Password fields type=password + server-side hash verify, CSRF tokens, cookie flags
- **P2 (this month):** PDO everywhere, SMS rate-limit, security headers

⚠️ Apply on staging first. Never run write/delete demos on live production.
