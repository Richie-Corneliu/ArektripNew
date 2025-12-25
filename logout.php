<?php
include 'koneksi.php';

if (isset($_SESSION['user_id'])) {
    $sid = session_id();
    $stmt = $pdo->prepare("DELETE FROM user_sessions WHERE session_id = ?");
    $stmt->execute([$sid]);

    session_unset();
    session_destroy();
}

header('Location: login.php');
exit;
