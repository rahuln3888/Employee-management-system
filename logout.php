<?php
require_once __DIR__ . '/includes/auth.php';

// Clear "remember me" cookie/token if present
if (!empty($_COOKIE['remember_token'])) {
    $stmt = $pdo->prepare("UPDATE users SET remember_token = NULL WHERE remember_token = :t");
    $stmt->execute(['t' => $_COOKIE['remember_token']]);
    setcookie('remember_token', '', time() - 3600, '/');
}

$wasAdmin = is_admin_logged_in();

// Clear all session data
$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params['path'], $params['domain'], $params['secure'], $params['httponly']);
}

session_destroy();

header('Location: ' . ($wasAdmin ? 'admin_login.php' : 'login.php') . '?logged_out=1');
exit;
