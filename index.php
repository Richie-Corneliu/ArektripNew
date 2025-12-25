<?php
include 'koneksi.php';

// Ambil wisata
$qWisata = "SELECT * FROM wisata WHERE kategori='wisata'";
$resWisata = mysqli_query($conn, $qWisata);

// Ambil kuliner
$qKuliner = "SELECT * FROM wisata WHERE kategori='kuliner'";
$resKuliner = mysqli_query($conn, $qKuliner);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ArekTrip — Wisata & Kuliner Surabaya</title>
  <link rel="stylesheet" href="styles.css">
  <meta name="description" content="ArekTrip: Rekomendasi tempat wisata dan kuliner di Surabaya lengkap dengan petunjuk lokasi Google Maps.">
  <link rel="icon" type="image/png" href="Asset/Logo.png">
</head>
<body>

  <!-- ================= HEADER ================= -->
  <header class="header">
    <div class="container navbar">
      <a class="logo" href="index.php">
        <img src="Asset/Logo.png" alt="Logo ArekTrip">
        <span>ArekTrip</span>
      </a>
      <nav class="nav" aria-label="Navigasi utama">
        <a href="#wisata">Wisata</a>
        <a href="#kuliner">Kuliner</a>
        <a href="itinerary.php">Itinerary</a>
        <a href="contact.php">Kontak</a>

        <?php if (isset($_SESSION['user_id'])): ?>
          <a href="login.php">Logout</a>
        <?php else: ?>
          <a href="login.php">Login</a>
        <?php endif; ?>
      </nav>
      <button id="theme-toggle" class="icon-btn" aria-label="Ganti tema" aria-pressed="false">
        <span class="icon-sun">☀️</span><span class="icon-moon">🌙</span>
      </button>
    </div>
  </header>



  <!-- ================= HERO SECTION ================= -->
  <section class="hero">
    <video autoplay muted loop playsinline class="hero-bg">
      <source src="Asset/surabaya.mp4" type="video/mp4">
    </video>

    <div class="container hero-grid">
      <div>
        <h1>Jelajah <em>Wisata</em> & <em>Kuliner</em> Favorit di Surabaya</h1>
        <p>ArekTrip membantu kamu menemukan tempat seru dan makanan khas yang wajib dicoba.</p>

        <div class="cta">
          <a class="btn primary" href="#wisata">Mulai Eksplor</a>
          <a class="btn" href="about.html">Pelajari ArekTrip</a>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= WISATA SECTION ================= -->
  <main>
    <section id="wisata" class="section container">
      <h2>Rekomendasi Wisata</h2>

      <div class="grid">

      <?php while ($row = mysqli_fetch_assoc($resWisata)) : ?>

        <div class="card">
          <?php
            // Gambar fallback
            $raw = trim($row['gambar_card'] ?? '');
            $imgSrc = 'Asset/Logo.png';

            if ($raw !== '') {
                if (strpos($raw, 'data:') === 0 || preg_match('#^https?://#i', $raw)) {
                    $imgSrc = $raw;
                } else {
                    $fileName = ltrim($raw, " /\\");
                    if (stripos($fileName, 'Asset/') === 0) $fileName = substr($fileName, 6);
                    $filePath = __DIR__ . '/Asset/' . $fileName;
                    if (file_exists($filePath)) $imgSrc = 'Asset/' . $fileName;
                }
            }
          ?>

          <img src="<?= htmlspecialchars($imgSrc); ?>" alt="<?= htmlspecialchars($row['nama']); ?>">

          <div class="content">
            <h3><?= htmlspecialchars($row['nama']); ?></h3>
            <p><?= htmlspecialchars(substr($row['deskripsi_singkat'], 0, 100)); ?>...</p>
          </div>

          <div class="actions">
            <a href="detail.php?id=<?= $row['id']; ?>" class="btn primary">Lihat Selengkapnya</a>
          </div>
        </div>

      <?php endwhile; ?>

      </div>
    </section>

    <!-- ================= KULINER SECTION ================= -->
    <section id="kuliner" class="section container">
      <h2>Rekomendasi Kuliner</h2>

      <div class="grid">

      <?php while ($row = mysqli_fetch_assoc($resKuliner)) : ?>

        <div class="card">
          <?php
            // Gambar fallback
            $raw = trim($row['gambar_card'] ?? '');
            $imgSrc = 'Asset/Logo.png';

            if ($raw !== '') {
                if (strpos($raw, 'data:') === 0 || preg_match('#^https?://#i', $raw)) {
                    $imgSrc = $raw;
                } else {
                    $fileName = ltrim($raw, " /\\");
                    if (stripos($fileName, 'Asset/') === 0) $fileName = substr($fileName, 6);
                    $filePath = __DIR__ . '/Asset/' . $fileName;
                    if (file_exists($filePath)) $imgSrc = 'Asset/' . $fileName;
                }
            }
          ?>

          <img src="<?= htmlspecialchars($imgSrc); ?>" alt="<?= htmlspecialchars($row['nama']); ?>">

          <div class="content">
            <h3><?= htmlspecialchars($row['nama']); ?></h3>
            <p><?= htmlspecialchars(substr($row['deskripsi_singkat'], 0, 100)); ?>...</p>
          </div>

          <div class="actions">
            <a href="detail.php?id=<?= $row['id']; ?>" class="btn primary">Lihat Selengkapnya</a>
          </div>
        </div>

      <?php endwhile; ?>

      </div>
    </section>
  </main>

  <!-- ================= FOOTER ================= -->
  <footer class="footer">
    <div class="container">
      © <span id="y"></span> ArekTrip • Made with HTML, CSS, & JS
    </div>
  </footer>

  <script src="script.js"></script>
  <script>
    document.getElementById('y').textContent = new Date().getFullYear();
  </script>

</body>
</html>