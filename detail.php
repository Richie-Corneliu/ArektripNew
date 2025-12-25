<?php
include 'koneksi.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
  die("ID tidak valid");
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
  <title><?= htmlspecialchars($data['nama']); ?> | ArekTrip</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- CSS -->
  <link rel="stylesheet" href="styles.css">
  <script src="script.js"></script>
</head>
<body>

<!-- HEADER -->
<header class="header">
  <div class="container navbar">
    <div class="logo">
      <img src="Asset/logo.png" alt="ArekTrip">
      <span>ArekTrip</span>
    </div>
    <nav class="nav">
      <a href="index.php">Beranda</a>
      <a href="itinerary.php">Itinerary</a>
      <a href="contact.php">Kontak</a>
<button class="icon-btn" id="theme-toggle" aria-pressed="false">
  <span class="icon-sun">☀️</span>
  <span class="icon-moon">🌙</span>
</button>

</button>

    </nav>
  </div>
</header>

<!-- HERO IMAGE -->
<section class="detail-hero">
  <img
    src="<?= htmlspecialchars($data['gambar_banner']); ?>"
    alt="<?= htmlspecialchars($data['nama']); ?>">
</section>

<!-- DETAIL CONTENT -->
<section class="section">
  <div class="container detail-grid">

    <!-- MAIN -->
    <div class="detail-main card">
      <div class="content">
        <h1><?= htmlspecialchars($data['nama']); ?></h1>

        <a href="<?= htmlspecialchars($data['lokasi']); ?>" target="_blank" class="map-link">
        Lihat lokasi di Google Maps
        </a>


        <div class="detail-deskripsi">
          <?= nl2br(htmlspecialchars($data['deskripsi_singkat'])); ?>
        </div>
      </div>
    </div>

    <!-- SIDEBAR -->
    <aside class="detail-sidebar card">
      <div class="content">
        <h3>Informasi</h3>

        <p>
          <strong>Kategori:</strong><br>
          <?= htmlspecialchars($data['kategori']); ?>
        </p>

        <a
          href="checkout.php?id=<?= $data['id']; ?>"
          class="btn primary"
          style="margin-top:1rem;width:100%;justify-content:center;">
          Reservasi Sekarang
        </a>
      </div>
    </aside>

  </div>
</section>

<!-- FOOTER -->
<footer class="footer">
  <div class="container">
    <p class="small">© <?= date('Y'); ?> ArekTrip</p>
  </div>
</footer>

</body>
</html>
