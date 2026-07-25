<?php
require_once __DIR__ . '/includes/auth.php';
require_admin_login();
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_verify($_POST['csrf_token'] ?? null)) {
    header('Location: designations.php');
    exit;
}

$id = (int) ($_POST['id'] ?? 0);

if ($id > 0) {
    $deleted = deleteDesignation($pdo, $id);
    header('Location: designations.php?flash=' . ($deleted ? 'deleted' : 'not-empty'));
} else {
    header('Location: designations.php');
}
exit;