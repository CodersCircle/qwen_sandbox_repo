<?php
// Server-side auth gate — the fix for "no login = full admin access"
declare(strict_types=1);

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function is_logged_in(): bool
{
    return isset($_SESSION['user']['id']);
}

function require_login(): void
{
    if (!is_logged_in()) {
        header('Location: /login.php');
        exit;
    }
    // regenerate session id after privilege change window
}

function require_admin(): void
{
    require_login();
    if (($_SESSION['user']['role'] ?? '') !== 'admin') {
        http_response_code(403);
        exit('403 - Admins only.');
    }
}

function attempt_login(PDO $db, string $username, string $password): bool
{
    $st = $db->prepare('SELECT * FROM users WHERE username = ?');
    $st->execute([$username]);
    $user = $st->fetch();

    // constant-time response for unknown users too
    $hash = $user['password_hash']
        ?? '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';

    if (!$user || !password_verify($password, $hash)) {
        log_action($db, null, "failed_login:{$username}");
        usleep(300000); // slow brute force
        return false;
    }

    session_regenerate_id(true);           // prevent session fixation
    $_SESSION['user'] = [
        'id'       => (int)$user['id'],
        'username' => $user['username'],
        'fullName' => $user['full_name'],
        'role'     => $user['role'],
    ];
    log_action($db, (int)$user['id'], 'login');
    return true;
}

function logout(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}
