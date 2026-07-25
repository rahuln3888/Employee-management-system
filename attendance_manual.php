<?php
require_once __DIR__ . '/includes/auth.php';
require_admin_login();
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_verify($_POST['csrf_token'] ?? null)) {
    header('Location: attendance.php');
    exit;
}

$employeeId = (int) ($_POST['employee_id'] ?? 0);
$status     = $_POST['status'] ?? '';

if ($employeeId > 0 && in_array($status, ['Present', 'Absent', 'Leave'], true)) {
    markAttendance($pdo, $employeeId, $status);
    header('Location: attendance.php?flash=updated');
} else {
    header('Location: attendance.php');
}
exit;