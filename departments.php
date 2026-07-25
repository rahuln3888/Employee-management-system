<?php
require_once __DIR__ . '/includes/auth.php';
require_admin_login();
require_once __DIR__ . '/includes/functions.php';

$editId = !empty($_GET['edit']) ? (int) $_GET['edit'] : null;
$editDept = $editId ? getDepartmentById($pdo, $editId) : null;
if ($editId && !$editDept) {
    header('Location: departments.php');
    exit;
}

$errors = [];
$name  = $editDept['name'] ?? '';
$color = $editDept['color'] ?? '#3B82F6';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Invalid session, please try again.';
    } else {
        $name  = trim($_POST['name'] ?? '');
        $color = trim($_POST['color'] ?? '#3B82F6');
        $formEditId = !empty($_POST['edit_id']) ? (int) $_POST['edit_id'] : null;

        if ($name === '') {
            $errors[] = 'Department name is required.';
        } elseif (departmentNameExists($pdo, $name, $formEditId)) {
            $errors[] = 'A department with that name already exists.';
        } else {
            if ($formEditId) {
                updateDepartment($pdo, $formEditId, $name, $color);
                header('Location: departments.php?flash=updated');
            } else {
                createDepartment($pdo, $name, $color);
                header('Location: departments.php?flash=created');
            }
            exit;
        }
    }
}

$departments = getDepartmentsWithStats($pdo);
$totalEmployees = array_sum(array_column($departments, 'employee_count'));
$flash = $_GET['flash'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Departments - EMS</title>
<link rel="stylesheet" href="assets/css/display.css">
</head>
<body>

<video class="bg-video" autoplay muted loop playsinline>
    <source src="assets/video/bg-departments.mp4" type="video/mp4">
</video>
<div class="bg-overlay"></div>

<div class="display-topbar fade-in" style="animation-delay:0.05s;">
    <div class="display-title">
        <span class="dot"></span>
        <h1>EMS — Departments</h1>
    </div>
    <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
</div>

<div class="display-stats fade-in" style="animation-delay:0.12s;">
    <div class="display-stat">
        <div class="num"><?= count($departments) ?></div>
        <div class="lbl">Total Departments</div>
    </div>
    <div class="display-stat">
        <div class="num"><?= $totalEmployees ?></div>
        <div class="lbl">Total Employees</div>
    </div>
</div>

<?php if ($flash === 'created'): ?>
    <div class="showcase-alert fade-in">Department added successfully.</div>
<?php elseif ($flash === 'updated'): ?>
    <div class="showcase-alert fade-in">Department updated successfully.</div>
<?php elseif ($flash === 'deleted'): ?>
    <div class="showcase-alert fade-in">Department deleted.</div>
<?php elseif ($flash === 'not-empty'): ?>
    <div class="showcase-alert error fade-in">Can't delete — this department still has employees assigned to it.</div>
<?php endif; ?>

<?php foreach ($errors as $e): ?>
    <div class="showcase-alert error fade-in"><?= htmlspecialchars($e) ?></div>
<?php endforeach; ?>

<!-- Add / edit department form -->
<form method="POST" action="departments.php" class="showcase-form-bar fade-in" style="animation-delay:0.18s;">
    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
    <input type="hidden" name="edit_id" value="<?= $editId ?: '' ?>">
    <input type="text" name="name" placeholder="Department name" required value="<?= htmlspecialchars($name) ?>">
    <input type="color" name="color" value="<?= htmlspecialchars($color) ?>" title="Department color">
    <button type="submit" class="showcase-btn"><?= $editId ? 'Save Changes' : '+ Add Department' ?></button>
    <?php if ($editId): ?>
        <a href="departments.php" class="back-link">Cancel</a>
    <?php endif; ?>
</form>

<div class="display-grid">
    <?php foreach ($departments as $i => $dept): ?>
        <div class="dept-card fade-in" style="animation-delay:<?= 0.22 + ($i * 0.05) ?>s;">
            <div class="dept-card-top">
                <span class="dept-swatch" style="background: <?= htmlspecialchars($dept['color']) ?>;"></span>
                <div>
                    <div class="dept-name"><?= htmlspecialchars($dept['name']) ?></div>
                    <div class="dept-count"><?= $dept['employee_count'] ?> employee<?= $dept['employee_count'] == 1 ? '' : 's' ?></div>
                </div>
            </div>
            <div class="dept-actions">
                <a href="departments.php?edit=<?= $dept['id'] ?>">✏️ Edit</a>
                <form method="POST" action="department_delete.php" class="inline-form"
                      onsubmit="return confirm('Delete <?= htmlspecialchars(addslashes($dept['name'])) ?>?');">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    <input type="hidden" name="id" value="<?= $dept['id'] ?>">
                    <button type="submit" class="danger">🗑️ Delete</button>
                </form>
            </div>
        </div>
    <?php endforeach; ?>

    <?php if (empty($departments)): ?>
        <div class="empty-state">No departments yet. Add your first one above.</div>
    <?php endif; ?>
</div>

</body>
</html>
