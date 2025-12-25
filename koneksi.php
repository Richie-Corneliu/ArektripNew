<?php
// Mulai session supaya semua halaman yang include koneksi punya session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = "localhost"; // atau localhost
$user = "root";      // user default
$pass = "";          // kosong jika default
$db   = "arektrip";  // nama database kamu
$charset = "utf8mb4";


// mysqli (untuk kode lama yang mengandalkan $conn)
$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Koneksi MySQLi gagal: " . mysqli_connect_error());

}
// ALIAS (INI PENTING)
$koneksi = $conn;



// PDO (lebih aman untuk prepared statements di bagian admin/login dll.)
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die("Koneksi PDO gagal: " . $e->getMessage());
}

?>
