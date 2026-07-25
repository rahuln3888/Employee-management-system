<?php
require_once __DIR__ . '/includes/auth.php';
require_user_login();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Welcome</title>
<link rel="stylesheet" href="assets/css/auth.css">
<style>
    .welcome-box {
        background: #fff; border-radius: 16px; padding: 40px;
        text-align: center; max-width: 420px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    .welcome-box a { color: #e8960f; font-weight: 700; text-decoration: none; }
</style>
</head>
<body class="auth-body">
    <div class="welcome-box">
        <h2>Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?> 👋</h2>
        <p style="color:#6b6b6b; margin: 14px 0 24px;">You are logged in.</p>
        <a href="logout.php">Logout</a>
    </div>
</body>
</html>
