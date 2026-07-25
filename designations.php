<?php
require_once __DIR__ . '/includes/auth.php';
require_admin_login();
require_once __DIR__ . '/includes/functions.php';

$editId = !empty($_GET['edit']) ? (int) $_GET['edit'] : null;
$editDes = $editId ? getDesignationById($pdo, $editId) : null;
if ($editId && !$editDes) {
    header('Location: designations.php');
    exit;
}

$errors = [];
$title        = $editDes['title'] ?? '';
$departmentId = $editDes['department_id'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Invalid session, please try again.';
    } else {
        $title        = trim($_POST['title'] ?? '');
        $departmentId = !empty($_POST['department_id']) ? (int) $_POST['department_id'] : null;
        $formEditId   = !empty($_POST['edit_id']) ? (int) $_POST['edit_id'] : null;

        if ($title === '') {
            $errors[] = 'Designation title is required.';
        } elseif (designationNameExists($pdo, $title, $departmentId, $formEditId)) {
            $errors[] = 'That designation already exists for the selected department.';
        } else {
            if ($formEditId) {
                updateDesignation($pdo, $formEditId, $title, $departmentId);
                header('Location: designations.php?flash=updated');
            } else {
                createDesignation($pdo, $title, $departmentId);
                header('Location: designations.php?flash=created');
            }
            exit;
        }
    }
}

$designations = getDesignationsWithStats($pdo);
$departments  = getAllDepartmentsList($pdo);
$totalEmployees = array_sum(array_column($designations, 'employee_count'));
$flash = $_GET['flash'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Designations - EMS</title>
<link rel="stylesheet" href="assets/css/display.css">
</head>
<body>

<video class="bg-video" autoplay muted loop playsinline>
    <source src="assets/video/bg-neon.mp4" type="video/mp4">
</video>
<div class="bg-overlay"></div>

<div class="display-topbar fade-in" style="animation-delay:0.05s;">
    <div class="display-title">
        <span class="dot"></span>
        <h1>EMS — Designations</h1>
    </div>
    <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
</div>

<div class="display-stats fade-in" style="animation-delay:0.12s;">
    <div class="display-stat">
        <div class="num"><?= count($designations) ?></div>
        <div class="lbl">Total Designations</div>
    </div>
    <div class="display-stat">
        <div class="num"><?= $totalEmployees ?></div>
        <div class="lbl">Total Employees</div>
    </div>
</div>

<?php if ($flash === 'created'): ?>
    <div class="showcase-alert fade-in">Designation added successfully.</div>
<?php elseif ($flash === 'updated'): ?>
    <div class="showcase-alert fade-in">Designation updated successfully.</div>
<?php elseif ($flash === 'deleted'): ?>
    <div class="showcase-alert fade-in">Designation deleted.</div>
<?php elseif ($flash === 'not-empty'): ?>
    <div class="showcase-alert error fade-in">Can't delete — employees are still assigned to this designation.</div>
<?php endif; ?>

<?php foreach ($errors as $e): ?>
    <div class="showcase-alert error fade-in"><?= htmlspecialchars($e) ?></div>
<?php endforeach; ?>

<!-- Add / edit designation form -->
<form method="POST" action="designations.php" class="showcase-form-bar fade-in" style="animation-delay:0.18s;">
    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
    <input type="hidden" name="edit_id" value="<?= $editId ?: '' ?>">
    <input type="text" name="title" placeholder="Designation title" required value="<?= htmlspecialchars($title) ?>">
    <select name="department_id">
        <option value="">— No Department —</option>
        <?php foreach ($departments as $dept): ?>
            <option value="<?= $dept['id'] ?>" <?= $departmentId == $dept['id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($dept['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button type="submit" class="showcase-btn"><?= $editId ? 'Save Changes' : '+ Add Designation' ?></button>
    <?php if ($editId): ?>
        <a href="designations.php" class="back-link">Cancel</a>
    <?php endif; ?>
</form>

<div class="display-grid">
    <?php foreach ($designations as $i => $des): ?>
        <div class="dept-card fade-in" style="animation-delay:<?= 0.22 + ($i * 0.05) ?>s;">
            <div class="dept-card-top">
                <span class="dept-swatch" style="background: #3B82F6;"></span>
                <div>
                    <div class="dept-name"><?= htmlspecialchars($des['title']) ?></div>
                    <div class="dept-count">
                        <?= htmlspecialchars($des['department_name'] ?? 'No department') ?> ·
                        <?= $des['employee_count'] ?> employee<?= $des['employee_count'] == 1 ? '' : 's' ?>
                    </div>
                </div>
            </div>
            <div class="dept-actions">
                <a href="designations.php?edit=<?= $des['id'] ?>">✏️ Edit</a>
                <form method="POST" action="designation_delete.php" class="inline-form"
                      onsubmit="return confirm('Delete <?= htmlspecialchars(addslashes($des['title'])) ?>?');">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    <input type="hidden" name="id" value="<?= $des['id'] ?>">
                    <button type="submit" class="danger">🗑️ Delete</button>
                </form>
            </div>
        </div>
    <?php endforeach; ?>

    <?php if (empty($designations)): ?>
        <div class="empty-state">No designations yet. Add your first one above.</div>
    <?php endif; ?>
</div>

</body>
</html>