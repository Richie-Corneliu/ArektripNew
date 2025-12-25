<?php
include 'koneksi.php';

if (
  !isset($_POST['wisata_id']) ||
  !isset($_POST['nama']) ||
  !isset($_POST['email']) ||
  !isset($_POST['telepon'])
) {
  die("Akses tidak valid");
}

$wisata_id = (int) $_POST['wisata_id'];
$nama    = mysqli_real_escape_string($koneksi, $_POST['nama']);
$email   = mysqli_real_escape_string($koneksi, $_POST['email']);
$telepon = mysqli_real_escape_string($koneksi, $_POST['telepon']);

/* Ambil data wisata */
$q = mysqli_query($koneksi, "SELECT * FROM wisata WHERE id = $wisata_id");
if (!$q || mysqli_num_rows($q) === 0) {
  die("Data wisata tidak ditemukan");
}
$wisata = mysqli_fetch_assoc($q);

$total = (int) $wisata['harga'];
$kode_reservasi = 'ARK-' . date('Ymd') . '-' . rand(1000,9999);

/* SIMPAN KE DB (INI YANG SEBELUMNYA TIDAK ADA) */
$insert = mysqli_query(
  $koneksi,
  "INSERT INTO reservasi 
  (kode_reservasi, wisata_id, nama, email, telepon, total, status)
  VALUES
  ('$kode_reservasi', $wisata_id, '$nama', '$email', '$telepon', $total, 'pending')"
);

if (!$insert) {
  die("Gagal menyimpan reservasi");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Pembayaran | ArekTrip</title>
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
  </div>
</header>

<section class="section">
  <div class="container payment-card card">
    <div class="content">

      <h2>Pembayaran</h2>

      <p>Terima kasih <strong><?= htmlspecialchars($nama); ?></strong>,</p>
      <p>Reservasi kamu berhasil dibuat dengan kode:</p>

      <h3><?= $kode_reservasi; ?></h3>

      <hr>

      <p><strong><?= htmlspecialchars($wisata['nama']); ?></strong></p>
      <p>Total pembayaran:</p>

      <p class="checkout-price">
        Rp <?= number_format($total, 0, ',', '.'); ?>
      </p>

      <div class="payment-info">
        Silakan transfer ke rekening berikut:<br><br>
        <strong>BCA 083648xxxx</strong><br>
        a.n ArekTrip
      </div>

      <p class="small" style="margin-top:1rem;">
        Status reservasi saat ini: <strong>Pending</strong><br>
        Menunggu verifikasi pembayaran.
      </p>
      <div class="payment-actions" style="margin-top:1.5rem;">
  <a href="index.php" class="btn primary">
    Kembali ke Beranda
  </a>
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
