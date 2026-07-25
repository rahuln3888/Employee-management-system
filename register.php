<?php
require_once __DIR__ . '/includes/auth.php';

if (is_user_logged_in()) {
    header('Location: user_home.php');
    exit;
}

$errors = [];
$name = $email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Invalid session, please try again.';
    } else {
        $name            = trim($_POST['name'] ?? '');
        $email           = trim($_POST['email'] ?? '');
        $password        = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if ($name === '' || $email === '' || $password === '' || $confirmPassword === '') {
            $errors[] = 'Please fill in all fields.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        } elseif (strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters.';
        } elseif ($password !== $confirmPassword) {
            $errors[] = 'Passwords do not match.';
        } else {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email");
            $stmt->execute(['email' => $email]);
            if ($stmt->fetch()) {
                $errors[] = 'An account with that email already exists.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare(
                    "INSERT INTO users (name, email, password_hash) VALUES (:name, :email, :hash)"
                );
                $stmt->execute(['name' => $name, 'email' => $email, 'hash' => $hash]);

                header('Location: login.php?registered=1');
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
<title>Create an Account</title>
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
        <h1 class="auth-title" style="font-size:24px;">Create an account</h1>

        <?php foreach ($errors as $e): ?>
            <div class="auth-error"><?= htmlspecialchars($e) ?></div>
        <?php endforeach; ?>

        <form method="POST" action="register.php" autocomplete="off">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

            <div class="auth-field">
                <span class="field-icon">👤</span>
                <input type="text" name="name" placeholder="Name" required value="<?= htmlspecialchars($name) ?>">
            </div>

            <div class="auth-field">
                <span class="field-icon">✉</span>
                <input type="email" name="email" placeholder="Email" required value="<?= htmlspecialchars($email) ?>">
            </div>

            <div class="auth-field">
                <span class="field-icon">🔒</span>
                <input type="password" name="password" id="password" placeholder="Password" required>
                <button type="button" class="toggle-pass" onclick="togglePassword('password')">👁</button>
            </div>

            <div class="auth-field">
                <span class="field-icon">🔒</span>
                <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm Password" required>
                <button type="button" class="toggle-pass" onclick="togglePassword('confirm_password')">👁</button>
            </div>

            <div class="auth-row">
                <label><input type="checkbox" name="remember"> Remember me</label>
                <a href="forgot_password.php">Forgot password?</a>
            </div>

            <button type="submit" class="auth-btn">SIGN UP</button>
        </form>

        <div class="auth-switch">Already have an account? <a href="login.php">Login Up</a></div>
    </div>
</div>

<script>
function togglePassword(id) {
    const field = document.getElementById(id);
    field.type = field.type === 'password' ? 'text' : 'password';
}
</script>
</body>
</html>
