<?php
include 'koneksi.php';

$data = null;
$error = null;

if (isset($_POST['kode_reservasi'])) {
  $kode = mysqli_real_escape_string($koneksi, $_POST['kode_reservasi']);

  $query = mysqli_query(
    $koneksi,
    "SELECT r.*, w.nama AS nama_wisata
     FROM reservasi r
     JOIN wisata w ON r.wisata_id = w.id
     WHERE r.kode_reservasi = '$kode'"
  );

  if ($query && mysqli_num_rows($query) > 0) {
    $data = mysqli_fetch_assoc($query);
  } else {
    $error = "Kode reservasi tidak ditemukan.";
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Itinerary | ArekTrip</title>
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
      <button class="icon-btn" id="theme-toggle">
        <span class="icon-sun">☀️</span>
        <span class="icon-moon">🌙</span>
      </button>
    </nav>
  </div>
</header>

<section class="section">
  <div class="container itinerary-wrapper card">
    <div class="content">

      <h2>Cek Status Reservasi</h2>

      <form method="post" class="itinerary-form">
        <label>Kode Reservasi</label>
        <input
          type="text"
          name="kode_reservasi"
          placeholder="Contoh: ARK-20251218-4652"
          required>
        <button type="submit" class="btn primary">
          Cek Status
        </button>
      </form>

      <?php if ($error): ?>
        <div class="notice err" style="margin-top:1rem;">
          <?= $error; ?>
        </div>
      <?php endif; ?>

      <?php if ($data): ?>
        <div class="itinerary-result">

          <h3>Detail Reservasi</h3>

          <p><strong>Kode Reservasi:</strong><br><?= $data['kode_reservasi']; ?></p>
          <p><strong>Wisata:</strong><br><?= htmlspecialchars($data['nama_wisata']); ?></p>
          <p><strong>Total:</strong><br>Rp <?= number_format($data['total'], 0, ',', '.'); ?></p>

          <p>
            <strong>Status:</strong><br>
            <?php if ($data['status'] === 'paid'): ?>
              <span class="badge paid">Paid</span>
            <?php else: ?>
              <span class="badge pending">Pending</span>
            <?php endif; ?>
          </p>

          <?php if ($data['status'] === 'pending'): ?>
            <p class="small">
              Reservasi kamu masih menunggu verifikasi admin.
            </p>
          <?php else: ?>
            <p class="small">
              Reservasi kamu telah dikonfirmasi. Selamat menikmati perjalanan.
            </p>
          <?php endif; ?>

        </div>
      <?php endif; ?>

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
