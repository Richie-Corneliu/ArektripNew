<?php
require __DIR__ . '/../connect/koneksi.php';
header('Content-Type: application/json');

// kalau user login, update/insert aktivitasnya
if (isset($_SESSION['user_id'])) {
    $sid = session_id();
    $stmt = $pdo->prepare("INSERT INTO user_sessions (user_id, session_id)
                           VALUES (?, ?)
                           ON DUPLICATE KEY UPDATE last_activity = NOW()");
    $stmt->execute([$_SESSION['user_id'], $sid]);
}

// bersihkan sesi yang sudah lama (anggap offline kalau > 2 menit tidak aktif)
$pdo->exec("DELETE FROM user_sessions
            WHERE last_activity < (NOW() - INTERVAL 2 MINUTE)");

$stmt = $pdo->query("SELECT u.username
                     FROM user_sessions s
                     JOIN users u ON u.id = s.user_id
                     ORDER BY u.username");

$usernames = $stmt->fetchAll(PDO::FETCH_COLUMN);

echo json_encode([
    'success' => true,
    'users'   => $usernames
]);
