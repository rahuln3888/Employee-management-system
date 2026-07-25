<?php
require_once __DIR__ . '/includes/auth.php';
require_admin_login();
require_once __DIR__ . '/includes/functions.php';

$search       = trim($_GET['search'] ?? '');
$departmentId = !empty($_GET['department']) ? (int) $_GET['department'] : null;

$employees   = getEmployeesList($pdo, $search, $departmentId);
$departments = getAllDepartmentsList($pdo);

$flash = $_GET['flash'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Employees - Employee Management System</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="layout">
    <?php include 'includes/sidebar.php'; ?>

    <div class="main">
        <?php include 'includes/header.php'; ?>

        <div class="content">
            <div class="content-header">
                <div>
                    <h2>Employees</h2>
                    <p><?= count($employees) ?> employee<?= count($employees) === 1 ? '' : 's' ?> found</p>
                </div>
                <div style="display:flex; gap:10px;">
                    <a href="employee_form.php" class="btn-primary">+ Add Employee</a>
                    <a href="employees_display.php" class="btn-outline">🎬 Fullscreen Showcase</a>
                </div>
            </div>

            <?php if ($flash === 'created'): ?>
                <div class="alert-success">Employee added successfully.</div>
            <?php elseif ($flash === 'updated'): ?>
                <div class="alert-success">Employee updated successfully.</div>
            <?php elseif ($flash === 'deleted'): ?>
                <div class="alert-success">Employee deleted.</div>
            <?php endif; ?>

            <!-- Search + filter bar -->
            <form method="GET" action="employees.php" class="filter-bar">
                <input type="text" name="search" placeholder="Search by name, ID or email..."
                       value="<?= htmlspecialchars($search) ?>" class="filter-input">

                <select name="department" class="filter-select" onchange="this.form.submit()">
                    <option value="">All Departments</option>
                    <?php foreach ($departments as $dept): ?>
                        <option value="<?= $dept['id'] ?>" <?= $departmentId === (int) $dept['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($dept['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <button type="submit" class="btn-outline-sm">Search</button>
                <?php if ($search !== '' || $departmentId): ?>
                    <a href="employees.php" class="btn-clear">Clear</a>
                <?php endif; ?>
            </form>

            <!-- Employees table -->
            <div class="table-card">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th><th>Name</th><th>Department</th><th>Designation</th>
                            <th>Email</th><th>Phone</th><th>Status</th><th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($employees as $emp): ?>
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
                                    <a href="employee_form.php?id=<?= $emp['id'] ?>" title="Edit">✏️</a>
                                    <form method="POST" action="employee_delete.php" class="inline-form"
                                          onsubmit="return confirm('Delete <?= htmlspecialchars(addslashes($emp['name'])) ?>? This cannot be undone.');">
                                        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                                        <input type="hidden" name="id" value="<?= $emp['id'] ?>">
                                        <button type="submit" class="icon-btn-plain" title="Delete">🗑️</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($employees)): ?>
                        <tr><td colspan="8" style="text-align:center; color:#9ca3af; padding: 30px;">
                            No employees found<?= $search !== '' ? ' for "' . htmlspecialchars($search) . '"' : '' ?>.
                        </td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>
