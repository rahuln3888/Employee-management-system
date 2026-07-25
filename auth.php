<?php
/**
 * Auth helpers: session bootstrap, guards, CSRF tokens.
 */
require_once __DIR__ . '/../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** Generate / return a CSRF token for the current session */
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** Verify a submitted CSRF token */
function csrf_verify(?string $token): bool {
    return !empty($token) && !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/** Is a regular user currently logged in? */
function is_user_logged_in(): bool {
    return !empty($_SESSION['user_id']);
}

/** Is an admin currently logged in? */
function is_admin_logged_in(): bool {
    return !empty($_SESSION['admin_id']);
}

/** Redirect to login if no user session exists */
function require_user_login(): void {
    if (!is_user_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

/** Redirect to admin login if no admin session exists */
function require_admin_login(): void {
    if (!is_admin_logged_in()) {
        header('Location: admin_login.php');
        exit;
    }
}
