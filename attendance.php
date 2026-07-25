<?php
require_once __DIR__ . '/includes/auth.php';
require_admin_login();
require_once __DIR__ . '/includes/functions.php';

$attendance = getTodayAttendanceList($pdo);
$stats      = getTodayAttendanceStats($pdo);
$flash      = $_GET['flash'] ?? '';
$csrf       = csrf_token();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Attendance - EMS</title>
<link rel="stylesheet" href="assets/css/display.css">
<style>
/* Attendance-specific additions on top of display.css */
.emp-status.present    { background: rgba(34,232,240,0.15); color: var(--neon-cyan); border: 1px solid rgba(34,232,240,0.4); }
.emp-status.absent     { background: rgba(255,79,216,0.15); color: var(--neon-pink); border: 1px solid rgba(255,79,216,0.4); }
.emp-status.leave      { background: rgba(139,92,246,0.2); color: #c4b5fd; border: 1px solid rgba(139,92,246,0.45); }
.emp-status.notmarked  { background: rgba(255,255,255,0.08); color: #9ca3af; border: 1px solid var(--glass-border); }

.override-row { display: flex; gap: 6px; margin-top: 14px; padding-top: 12px; border-top: 1px solid var(--glass-border); }
.override-row button {
    flex: 1; font-size: 11.5px; padding: 8px 4px; border-radius: 16px; cursor: pointer;
    border: 1px solid var(--glass-border); background: rgba(255,255,255,0.06); color: #cbd5e1; font-family: inherit;
}
.override-row button:hover { border-color: var(--neon-cyan); color: #fff; }
.override-row button.active-present { border-color: var(--neon-cyan); color: var(--neon-cyan); }
.override-row button.active-absent  { border-color: var(--neon-pink); color: var(--neon-pink); }
.override-row button.active-leave   { border-color: var(--neon-purple); color: #c4b5fd; }
</style>
</head>
<body>

<video class="bg-video" autoplay muted loop playsinline>
    <source src="assets/video/bg-neon.mp4" type="video/mp4">
</video>
<div class="bg-overlay"></div>

<div class="display-topbar fade-in" style="animation-delay:0.05s;">
    <div class="display-title">
        <span class="dot"></span>
        <h1>EMS — Attendance</h1>
    </div>
    <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
</div>

<div class="display-stats fade-in" style="animation-delay:0.12s;">
    <div class="display-stat"><div class="num"><?= $stats['Present'] ?></div><div class="lbl">Present</div></div>
    <div class="display-stat"><div class="num"><?= $stats['Absent'] ?></div><div class="lbl">Absent</div></div>
    <div class="display-stat"><div class="num"><?= $stats['Leave'] ?></div><div class="lbl">Leave</div></div>
    <div class="display-stat"><div class="num"><?= $stats['Not Marked'] ?></div><div class="lbl">Not Marked</div></div>
</div>

<?php if ($flash === 'updated'): ?>
    <div class="showcase-alert fade-in">Attendance updated.</div>
<?php endif; ?>

<div class="display-grid">
    <?php foreach ($attendance as $i => $row):
        $status = $row['status'] ?? 'Not Marked';
        $statusClass = ['Present' => 'present', 'Absent' => 'absent', 'Leave' => 'leave'][$status] ?? 'notmarked';
    ?>
        <div class="emp-card fade-in" style="animation-delay:<?= 0.1 + ($i * 0.04) ?>s;">
            <span class="emp-status <?= $statusClass ?>"><?= htmlspecialchars($status) ?></span>
            <div class="emp-card-top">
                <div class="emp-avatar"><?= strtoupper(substr($row['name'], 0, 1)) ?></div>
                <div>
                    <div class="emp-name"><?= htmlspecialchars($row['name']) ?></div>
                    <div class="emp-code"><?= htmlspecialchars($row['emp_code']) ?></div>
                </div>
            </div>
            <div class="emp-meta">
                <span>Dept:</span> <?= htmlspecialchars($row['department_name'] ?? '-') ?><br>
                <span>Marked:</span> <?= $row['marked_at'] ? date('h:i A', strtotime($row['marked_at'])) : '—' ?>
            </div>
            <form method="POST" action="attendance_manual.php" class="override-row">
                <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                <input type="hidden" name="employee_id" value="<?= $row['id'] ?>">
                <button type="submit" name="status" value="Present" class="<?= $status === 'Present' ? 'active-present' : '' ?>">Present</button>
                <button type="submit" name="status" value="Absent" class="<?= $status === 'Absent' ? 'active-absent' : '' ?>">Absent</button>
                <button type="submit" name="status" value="Leave" class="<?= $status === 'Leave' ? 'active-leave' : '' ?>">Leave</button>
            </form>
        </div>
    <?php endforeach; ?>

    <?php if (empty($attendance)): ?>
        <div class="empty-state">No active employees found.</div>
    <?php endif; ?>
</div>

</body>
</html>