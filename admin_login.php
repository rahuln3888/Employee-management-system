<?php
require_once __DIR__ . '/includes/auth.php';

if (is_admin_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$errors = [];
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Invalid session, please try again.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($username === '' || $password === '') {
            $errors[] = 'Please enter both username and password.';
        } else {
            $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = :u OR email = :u LIMIT 1");
            $stmt->execute(['u' => $username]);
            $admin = $stmt->fetch();

            if (!$admin || !password_verify($password, $admin['password_hash'])) {
                $errors[] = 'Incorrect username or password.';
            } else {
                session_regenerate_id(true);
                $_SESSION['admin_id']       = $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];

                header('Location: dashboard.php');
                exit;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login</title>
<link rel="stylesheet" href="assets/css/auth.css">
</head>
<body class="auth-body">
<div class="auth-card">
    <?php include 'includes/auth_wave.php'; ?>

    <div class="auth-topbar">
        <span class="auth-flame">🔥</span>
        <span class="auth-menu">☰</span>
    </div>

    <div class="auth-body-inner">
        <h1 class="auth-title">Admin Login</h1>

        <?php foreach ($errors as $e): ?>
            <div class="auth-error"><?= htmlspecialchars($e) ?></div>
        <?php endforeach; ?>

        <form method="POST" action="admin_login.php" autocomplete="off">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

            <div class="auth-field">
                <span class="field-icon">👤</span>
                <input type="text" name="username" placeholder="Username or Email" required
                       value="<?= htmlspecialchars($username) ?>">
            </div>

            <div class="auth-field">
                <span class="field-icon">🔒</span>
                <input type="password" name="password" id="password" placeholder="Password" required>
                <button type="button" class="toggle-pass" onclick="togglePassword()">👁</button>
            </div>

            <div class="auth-row">
                <label></label>
                <a href="forgot_password.php">Forgot password?</a>
            </div>

            <button type="submit" class="auth-btn">LOGIN AS ADMIN</button>
        </form>

        <div class="auth-switch">Not an admin? <a href="login.php">User Login</a></div>
    </div>
</div>

<script>
function togglePassword() {
    const field = document.getElementById('password');
    field.type = field.type === 'password' ? 'text' : 'password';
}
</script>
</body>
</html>
