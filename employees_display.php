<?php
require_once __DIR__ . '/includes/auth.php';
require_admin_login();
require_once __DIR__ . '/includes/functions.php';

$employees = getEmployeesList($pdo);
$total     = count($employees);
$active = 0;
foreach ($employees as $e){
if ($e['status'] === 'Active'){
$active++;
}
}
$deptCount = getTotalDepartments($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Employee Showcase - EMS</title>
<link rel="stylesheet" href="assets/css/display.css">
</head>
<body>

<video class="bg-video" autoplay muted loop playsinline>
    <source src="assets/video/bg-neon.mp4" type="video/mp4">
</video>
<div class="bg-overlay"></div>

<div class="display-topbar">
    <div class="display-title">
        <span class="dot"></span>
        <h1>EMS — Employee Showcase</h1>
    </div>
    <a href="employees.php" class="back-link">← Back to Employees</a>
</div>

<div class="display-stats">
    <div class="display-stat">
        <div class="num"><?= $total ?></div>
        <div class="lbl">Total Employees</div>
    </div>
    <div class="display-stat">
        <div class="num"><?= $active ?></div>
        <div class="lbl">Active</div>
    </div>
    <div class="display-stat">
        <div class="num"><?= $deptCount ?></div>
        <div class="lbl">Departments</div>
    </div>
</div>

<div class="display-grid">
    <?php foreach ($employees as $emp): ?>
        <div class="emp-card">
            <span class="emp-status <?= $emp['status'] === 'Active' ? 'active' : 'inactive' ?>">
                <?= htmlspecialchars($emp['status']) ?>
            </span>
            <div class="emp-card-top">
                <div class="emp-avatar"><?= strtoupper(substr($emp['name'], 0, 1)) ?></div>
                <div>
                    <div class="emp-name"><?= htmlspecialchars($emp['name']) ?></div>
                    <div class="emp-code"><?= htmlspecialchars($emp['emp_code']) ?></div>
                </div>
            </div>
            <div class="emp-meta">
                <div><span>Dept:</span> <?= htmlspecialchars($emp['department'] ?? '-') ?></div>
                <div><span>Role:</span> <?= htmlspecialchars($emp['designation'] ?? '-') ?></div>
                <div><span>Email:</span> <?= htmlspecialchars($emp['email']) ?></div>
                <div><span>Phone:</span> <?= htmlspecialchars($emp['phone']) ?></div>
            </div>
        </div>
    <?php endforeach; ?>

    <?php if (empty($employees)): ?>
        <div class="empty-state">No employees to display yet.</div>
    <?php endif; ?>
</div>

</body>
</html>
