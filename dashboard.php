<?php
require_once __DIR__ . '/includes/auth.php';
require_admin_login();
require_once __DIR__ . '/includes/functions.php';

$totalEmployees   = getTotalEmployees($pdo);
$newThisMonth     = getNewEmployeesThisMonth($pdo);
$totalDepartments = getTotalDepartments($pdo);
$presentToday     = getPresentToday($pdo);
$onLeaveToday     = getOnLeaveToday($pdo);
$recentEmployees  = getRecentEmployees($pdo, 5);
$byDepartment = getEmployeesByDepartment($pdo);
$presentPct = $totalEmployees > 0 ? round(($presentToday / $totalEmployees) * 100, 2) : 0;
$leavePct   = $totalEmployees > 0 ? round(($onLeaveToday / $totalEmployees) * 100, 2) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard - Employee Management System</title>
<link rel="stylesheet" href="assets/css/style.css">

</head>
<body>
<div class="layout">
    <?php include 'includes/sidebar.php'; ?>

    <div class="main">
        <?php include 'includes/header.php'; ?>
            <div class="content-header">
                <div>
                    <h2>Employee management Dashboard</h2>
                    <p>Welcome back, Admin🥰</p>
                </div>
                 <div class = "dashboard-bg">
                <img src="assets/images/employees-bg.png" alt="Employees">
             </div>
            </div>

            <!-- Stat cards -->
            <div class="stats-grid">
                <div class="stat-card blue">
                    <div class="stat-icon">👥</div>
                    <div>
                        <div class="stat-label">Total Employees</div>
                        <div class="stat-value"><?= $totalEmployees ?></div>
                        
                    </div>
                </div>
                <div class="stat-card green">
                    <div class="stat-icon">✅</div>
                    <div>
                        <div class="stat-label">Active employees</div>
                        <div class="stat-value"><?= $presentToday ?></div>
                   </div>
                    </div>
            
                <div class="stat-card yellow">
                    <div class="stat-icon">🪪</div>
                    <div>
                        <div class="stat-label">Present Today</div>
                        <div class="stat-value"><?= $presentToday ?></div>
                        <div class="stat-sub"><?= $presentPct ?>% of total</div>
                    </div>
                </div>
                <div class="stat-card purple">
                    <div class="stat-icon">📅</div>
                    <div>
                        <div class="stat-label">On Leave</div>
                        <div class="stat-value"><?= $onLeaveToday ?></div>
                        <div class="stat-sub"><?= $leavePct ?>% of total</div>
                    </div>
                </div>
            </div>

            <!-- Recent employees table -->
            <div class="table-card">
                <h3>Recent Employees</h3>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th><th>Name</th><th>Department</th><th>Designation</th>
                            <th>Email</th><th>Phone</th><th>Status</th><th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($recentEmployees as $emp): ?>
                        <tr>
                            <td><?= htmlspecialchars($emp['emp_code']) ?></td>
                            <td>
                                <div class="emp-cell">
                                    <span class="avatar"><?= strtoupper(substr($emp['name'], 0, 1)) ?></span>
                                    <?= htmlspecialchars($emp['name']) ?>
                                </div>
                            </td>
                            <td><?= htmlspecialchars($emp['department'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($emp['designation'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($emp['email']) ?></td>
                            <td><?= htmlspecialchars($emp['phone']) ?></td>
                            <td>
                                <span class="status-badge <?= $emp['status'] === 'Active' ? '' : 'inactive' ?>">
                                    <?= htmlspecialchars($emp['status']) ?>
                                </span>
                            </td>
                            <td>
                                <div class="action-icons">
                                    <span title="View">👁</span>
                                    <span title="More">⋮</span>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($recentEmployees)): ?>
                        <tr><td colspan="8" style="text-align:center; color:#9ca3af;">No employees found.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
                <div class="view-all-wrap">
                    <a href="employees.php" class="btn-outline">View All Employees</a>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
