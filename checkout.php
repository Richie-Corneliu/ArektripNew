<?php
include 'koneksi.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
  die("Akses tidak valid");
}

$id = (int) $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM wisata WHERE id = $id");
if (!$query || mysqli_num_rows($query) === 0) {
  die("Data tidak ditemukan");
}

$data = mysqli_fetch_assoc($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Checkout | ArekTrip</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="styles.css">
</head>
<body>

<header class="header">
  <div class="container navbar">
    <div class="logo">
      <img src="Asset/logo.png" alt="ArekTrip">
      <span>ArekTrip</span>
    </div>
    <nav class="nav">
      <a href="index.php">Beranda</a>
      <a href="itinerary.php">Itinerary</a>
      <button class="icon-btn" id="theme-toggle">
        <span class="icon-sun">☀️</span>
        <span class="icon-moon">🌙</span>
      </button>
    </nav>
  </div>
</header>

<section class="section">
  <div class="container checkout-grid">

    <!-- SUMMARY -->
    <div class="checkout-summary card">
      <div class="content">
        <h3>Ringkasan Pesanan</h3>
        <p><strong><?= htmlspecialchars($data['nama']); ?></strong></p>
    <a href="<?= htmlspecialchars($data['lokasi']); ?>" target="_blank" class="map-link">
    Lihat lokasi di Google Maps
    </a>

        <p class="checkout-price">
          Rp <?= number_format($data['harga'], 0, ',', '.'); ?>
        </p>
      </div>
    </div>

    <!-- FORM -->
    <div class="checkout-form card">
      <div class="content">
        <h3>Data Pemesan</h3>

        <form method="post" action="payment.php">
          <input type="hidden" name="wisata_id" value="<?= $data['id']; ?>">

          <label>Nama Lengkap</label>
          <input type="text" name="nama" required>

          <label>Email</label>
          <input type="email" name="email" required>

          <label>No. Telepon</label>
          <input type="text" name="telepon" required>

          <button type="submit" class="btn primary">
            Lanjut ke Pembayaran
          </button>
        </form>
      </div>
    </div>

  </div>
</section>

<footer class="footer">
  <div class="container">
    <p class="small">© <?= date('Y'); ?> ArekTrip</p>
  </div>
</footer>

<script src="script.js"></script>
</body>
</html>
