<?php
require_once __DIR__ . '/includes/auth.php';
require_admin_login();
require_once __DIR__ . '/includes/functions.php';

$editId   = !empty($_GET['id']) ? (int) $_GET['id'] : null;
$employee = $editId ? getEmployeeById($pdo, $editId) : null;

if ($editId && !$employee) {
    header('Location: employees.php');
    exit;
}

$errors = [];

// Defaults (used for both a fresh form and a form that fails validation)
$name           = $employee['name'] ?? '';
$email          = $employee['email'] ?? '';
$phone          = $employee['phone'] ?? '';
$departmentId   = $employee['department_id'] ?? '';
$designationId  = $employee['designation_id'] ?? '';
$status         = $employee['status'] ?? 'Active';
$hireDate       = $employee['hire_date'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Invalid session, please try again.';
    } else {
        $name          = trim($_POST['name'] ?? '');
        $email         = trim($_POST['email'] ?? '');
        $phone         = trim($_POST['phone'] ?? '');
        $departmentId  = $_POST['department_id'] ?? '';
        $designationId = $_POST['designation_id'] ?? '';
        $status        = $_POST['status'] ?? 'Active';
        $hireDate      = $_POST['hire_date'] ?? '';

        if ($name === '' || $email === '') {
            $errors[] = 'Name and email are required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        } elseif (emailExists($pdo, $email, $editId)) {
            $errors[] = 'Another employee already uses this email.';
        }

        if (empty($errors)) {
            $data = [
                'name'           => $name,
                'email'          => $email,
                'phone'          => $phone,
                'department_id'  => $departmentId !== '' ? (int) $departmentId : null,
                'designation_id' => $designationId !== '' ? (int) $designationId : null,
                'status'         => $status,
                'hire_date'      => $hireDate !== '' ? $hireDate : null,
            ];

            if ($editId) {
                updateEmployee($pdo, $editId, $data);
                header('Location: employees.php?flash=updated');
            } else {
                $data['emp_code'] = generateNextEmpCode($pdo);
                createEmployee($pdo, $data);
                header('Location: employees.php?flash=created');
            }
            exit;
        }
    }
}

$departments  = getAllDepartmentsList($pdo);
$designations = getAllDesignationsList($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $editId ? 'Edit' : 'Add' ?> Employee - Employee Management System</title>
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
                    <h2><?= $editId ? 'Edit Employee' : 'Add Employee' ?></h2>
                    <p><?= $editId ? 'Update ' . htmlspecialchars($employee['name']) . "'s details" : 'Add a new employee to the system' ?></p>
                </div>
                <a href="employees.php" class="btn-outline">← Back to Employees</a>
            </div>

            <?php foreach ($errors as $e): ?>
                <div class="alert-error"><?= htmlspecialchars($e) ?></div>
            <?php endforeach; ?>

            <div class="form-card">
                <form method="POST" action="employee_form.php<?= $editId ? '?id=' . $editId : '' ?>">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

                    <?php if ($editId): ?>
                        <div class="form-group">
                            <label>Employee ID</label>
                            <input type="text" value="<?= htmlspecialchars($employee['emp_code']) ?>" disabled>
                        </div>
                    <?php endif; ?>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Full Name *</label>
                            <input type="text" id="name" name="name" required value="<?= htmlspecialchars($name) ?>">
                        </div>
                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" id="email" name="email" required value="<?= htmlspecialchars($email) ?>">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone">Phone</label>
                            <input type="text" id="phone" name="phone" value="<?= htmlspecialchars($phone) ?>">
                        </div>
                        <div class="form-group">
                            <label for="hire_date">Hire Date</label>
                            <input type="date" id="hire_date" name="hire_date" value="<?= htmlspecialchars($hireDate) ?>">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="department_id">Department</label>
                            <select id="department_id" name="department_id">
                                <option value="">— Select Department —</option>
                                <?php foreach ($departments as $dept): ?>
                                    <option value="<?= $dept['id'] ?>" <?= (string) $departmentId === (string) $dept['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($dept['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="designation_id">Designation</label>
                            <select id="designation_id" name="designation_id">
                                <option value="">— Select Designation —</option>
                                <?php foreach ($designations as $des): ?>
                                    <option value="<?= $des['id'] ?>" <?= (string) $designationId === (string) $des['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($des['title']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="status">Status</label>
                        <select id="status" name="status">
                            <option value="Active" <?= $status === 'Active' ? 'selected' : '' ?>>Active</option>
                            <option value="Inactive" <?= $status === 'Inactive' ? 'selected' : '' ?>>Inactive</option>
                        </select>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-primary"><?= $editId ? 'Save Changes' : 'Add Employee' ?></button>
                        <a href="employees.php" class="btn-outline">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
