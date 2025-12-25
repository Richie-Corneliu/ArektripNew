<?php
require __DIR__ . '/../connect/koneksi.php';

$username = 'admin';
$email = 'admin@example.com';
$password_plain = 'admin123'; // nanti ganti yang bener
$password_hash = password_hash($password_plain, PASSWORD_DEFAULT);

// Cek apakah admin sudah ada
$stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
$stmt->execute([$username]);
if ($stmt->fetchColumn() == 0) {
    $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash, role)
                           VALUES (?, ?, ?, 'admin')");
    $stmt->execute([$username, $email, $password_hash]);
    echo "Admin dibuat. Username: $username, Password: $password_plain";
} else {
    echo "Admin dengan username '$username' sudah ada.";
}
