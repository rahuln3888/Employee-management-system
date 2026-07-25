<?php
require_once __DIR__ . '/includes/auth.php';
require_admin_login();
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_verify($_POST['csrf_token'] ?? null)) {
    header('Location: employees.php');
    exit;
}

$id = (int) ($_POST['id'] ?? 0);

if ($id > 0) {
    deleteEmployee($pdo, $id);
    header('Location: employees.php?flash=deleted');
} else {
    header('Location: employees.php');
}
exit;
