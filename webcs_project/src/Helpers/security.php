<?php
// Security helpers: CSRF, session hardening, escaping, rate limiting
declare(strict_types=1);

function e(?string $s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function start_secure_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) return;
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'domain'   => '',
        'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_name('WEBCS_SID');
    session_start();
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_verify(): bool
{
    $sent = $_POST['csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    return is_string($sent) && !empty($_SESSION['csrf'])
        && hash_equals($_SESSION['csrf'], $sent);
}

function require_csrf(): void
{
    if (!csrf_verify()) {
        http_response_code(419);
        exit('CSRF token mismatch. Go back and try again.');
    }
}

// SMS OTP rate limit: 60s cooldown + 5/day cap (fixes resend loop)
function otp_can_send(PDO $db, string $phone): array
{
    $row = $db->prepare("SELECT last_sent_at, sent_today FROM otp_sessions
                         WHERE phone=? ORDER BY id DESC LIMIT 1");
    $row->execute([$phone]);
    $r = $row->fetch();
    if (!$r) return [true, ''];
    $since = strtotime($r['last_sent_at'] ?? '2000-01-01');
    $today = date('Y-m-d');
    $sentTodayDate = substr((string)$r['last_sent_at'], 0, 10);
    $count = ($sentTodayDate === $today) ? (int)$r['sent_today'] : 0;
    if (time() - $since < 60)  return [false, 'Please wait 60 seconds before requesting another OTP.'];
    if ($count >= 5)           return [false, 'Daily OTP limit reached. Try again tomorrow.'];
    return [true, ''];
}

function log_action(PDO $db, ?int $userId, string $action): void
{
    $st = $db->prepare('INSERT INTO audit_log (user_id, action, ip) VALUES (?,?,?)');
    $st->execute([$userId, $action, $_SERVER['REMOTE_ADDR'] ?? 'cli']);
}
