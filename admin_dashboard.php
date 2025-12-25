<?php
session_start();
include 'koneksi.php';

$adminName = $_SESSION['username'] ?? 'Admin';

/* Ambil ringkasan data */
$totalWisata = mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM wisata"));
$totalReservasi = mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM reservasi"));
$pending = mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM reservasi WHERE status = 'pending'"));
$paid = mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM reservasi WHERE status = 'paid'"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard | ArekTrip</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="styles.css">
</head>
<body>

<header class="header">
  <div class="container navbar">
    <div class="logo">
      <img src="Asset/logo.png" alt="ArekTrip">
      <span>Admin Panel</span>
    </div>
    <nav class="nav">
      <a href="index.php">Home</a>
      <a href="logout.php">Logout</a>
    </nav>
  </div>
</header>

<section class="section">
  <div class="container">

    <h2>Selamat Datang, <?= htmlspecialchars($adminName); ?></h2>
    <p class="small">Kelola data dan reservasi ArekTrip dari sini.</p>

    <!-- SUMMARY -->
    <div class="admin-summary">

      <div class="summary-card">
        <h3><?= $totalWisata; ?></h3>
        <p>Total Wisata</p>
      </div>

      <div class="summary-card">
        <h3><?= $totalReservasi; ?></h3>
        <p>Total Reservasi</p>
      </div>

      <div class="summary-card pending">
        <h3><?= $pending; ?></h3>
        <p>Pending</p>
      </div>

      <div class="summary-card paid">
        <h3><?= $paid; ?></h3>
        <p>Paid</p>
      </div>

    </div>

    <!-- MENU -->
    <div class="admin-menu">

      <a href="tambah_wisata.php" class="admin-menu-card">
        <h4>Kelola Wisata</h4>
        <p>Tambah dan atur data wisata</p>
      </a>

      <a href="reservasi.php" class="admin-menu-card">
        <h4>Reservasi</h4>
        <p>Verifikasi pembayaran user</p>
      </a>

    </div>

  </div>
</section>

<footer class="footer">
  <div class="container">
    <p class="small">Admin Panel ArekTrip</p>
  </div>
</footer>

</body>
</html>
