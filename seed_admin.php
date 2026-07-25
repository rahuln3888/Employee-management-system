<?php
/**
 * Run this once from the browser to create the first admin account,
 * then DELETE this file. Do not leave it on a live server.
 */
require_once __DIR__ . '/config/db.php';

$username = 'admin';
$email    = 'admin@ems.com';
$password = 'Admin@123'; // change this before running, or edit after login

$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("SELECT id FROM admins WHERE username = :u OR email = :e");
$stmt->execute(['u' => $username, 'e' => $email]);

if ($stmt->fetch()) {
    echo "Admin already exists.";
} else {
    $stmt = $pdo->prepare("INSERT INTO admins (username, email, password_hash) VALUES (:u, :e, :p)");
    $stmt->execute(['u' => $username, 'e' => $email, 'p' => $hash]);
    echo "Admin created. Username: $username / Password: $password — please log in and delete this file now.";
}
