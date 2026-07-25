<?php
/**
 * Run this once from the browser to RESET the admin password,
 * then DELETE this file immediately after.
 */
require_once __DIR__ . '/config/db.php';

$username    = 'admin';
$newPassword = 'Admin@123'; // ಬೇಕಿದ್ರೆ ಇಲ್ಲಿ ಬೇರೆ ಪಾಸ್‌ವರ್ಡ್ ಹಾಕಿ

$hash = password_hash($newPassword, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("SELECT id FROM admins WHERE username = :u");
$stmt->execute(['u' => $username]);
$admin = $stmt->fetch();

if ($admin) {
    $stmt = $pdo->prepare("UPDATE admins SET password_hash = :p WHERE username = :u");
    $stmt->execute(['p' => $hash, 'u' => $username]);
    echo "Password reset ಆಗಿದೆ. Username: $username / New Password: $newPassword — ಈಗ login ಮಾಡಿ, ಆಮೇಲೆ ಈ ಫೈಲ್ ಡಿಲೀಟ್ ಮಾಡಿ.";
} else {
    // admin ಇಲ್ಲದೇ ಇದ್ರೆ, ಹೊಸದಾಗಿ ಕ್ರಿಯೇಟ್ ಮಾಡುತ್ತೆ
    $stmt = $pdo->prepare("INSERT INTO admins (username, email, password_hash) VALUES (:u, :e, :p)");
    $stmt->execute(['u' => $username, 'e' => 'admin@ems.com', 'p' => $hash]);
    echo "ಹೊಸ Admin ಕ್ರಿಯೇಟ್ ಆಗಿದೆ. Username: $username / Password: $newPassword — ಈಗ login ಮಾಡಿ, ಆಮೇಲೆ ಈ ಫೈಲ್ ಡಿಲೀಟ್ ಮಾಡಿ.";
}
