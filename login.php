<?php
require_once __DIR__ . '/includes/auth.php';

if (is_user_logged_in()) {
    header('Location: user_home.php');
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Invalid session, please try again.';
    } else {
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $remember = isset($_POST['remember']);

        if ($email === '' || $password === '') {
            $errors[] = 'Please enter both email and password.';
        } else {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
            $stmt->execute(['email' => $email]);
            $user = $stmt->fetch();

            if (!$user || !password_verify($password, $user['password_hash'])) {
                $errors[] = 'Incorrect email or password.';
            } elseif ($user['status'] !== 'Active') {
                $errors[] = 'This account is inactive. Contact your administrator.';
            } else {
                session_regenerate_id(true);
                $_SESSION['user_id']   = $user['id'];
                $_SESSION['user_name'] = $user['name'];

                if ($remember) {
                    $token = bin2hex(random_bytes(32));
                    $pdo->prepare("UPDATE users SET remember_token = :t WHERE id = :id")
                        ->execute(['t' => $token, 'id' => $user['id']]);
                    setcookie('remember_token', $token, time() + (86400 * 30), '/', '', false, true);
                }

                header('Location: user_home.php');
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
<title>Login</title>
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
        <h1 class="auth-title">Login</h1>

        <?php foreach ($errors as $e): ?>
            <div class="auth-error"><?= htmlspecialchars($e) ?></div>
        <?php endforeach; ?>

        <form method="POST" action="login.php" autocomplete="off">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

            <div class="auth-field">
                <span class="field-icon">✉</span>
                <input type="email" name="email" placeholder="Email" required
                       value="<?= isset($email) ? htmlspecialchars($email) : '' ?>">
            </div>

            <div class="auth-field">
                <span class="field-icon">🔒</span>
                <input type="password" name="password" id="password" placeholder="Password" required>
                <button type="button" class="toggle-pass" onclick="togglePassword()">👁</button>
            </div>

            <div class="auth-row">
                <label><input type="checkbox" name="remember"> Remember me</label>
                <a href="forgot_password.php">Forgot password?</a>
            </div>

            <button type="submit" class="auth-btn">LOGIN</button>
        </form>

        <div class="auth-switch">Don't have an account? <a href="register.php">Sign Up</a></div>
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
