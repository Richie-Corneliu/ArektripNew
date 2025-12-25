<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Kontak • ArekTrip</title>
  <link rel="stylesheet" href="styles.css">
  <meta name="description" content="Hubungi tim ArekTrip.">
  <link rel="icon" type="image/png" href="Asset/Logo.png">
</head>
<body>
  <header class="header">
    <div class="container navbar">
      <a class="logo" href="index.html">
        <img src="Asset/Logo.png" alt="Logo ArekTrip">
        <span>ArekTrip</span>
      </a>
      <nav class="nav" aria-label="Navigasi utama">
        <a href="index.php#wisata">Wisata</a>
        <a href="index.php#kuliner">Kuliner</a>
        <a href="about.php">Tentang</a>
        <a aria-current="page" href="#">Kontak</a>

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

  <main class="container section">
    <h1>Kontak</h1>
    <p>Kirimi kami masukan untuk menambah destinasi atau kuliner favoritmu.</p>
    <form id="contact-form" class="form" novalidate>
      <div>
        <label for="name">Nama</label><br>
        <input id="name" name="name" type="text" placeholder="Nama lengkap">
      </div>
      <div>
        <label for="email">Email</label><br>
        <input id="email" name="email" type="email" placeholder="nama@email.com">
      </div>
      <div>
        <label for="message">Pesan</label><br>
        <textarea id="message" name="message" rows="5" placeholder="Tulis pesanmu..."></textarea>
      </div>
      <div id="form-output" class="notice" aria-live="polite"></div>
      <div>
        <button class="btn primary" type="submit">Kirim</button>
      </div>
    </form>
  </main>

  <footer class="footer">
    <div class="container">
      © <span id="y"></span> ArekTrip
    </div>
  </footer>
  <script src="script.js"></script>
  <script>document.getElementById('y').textContent = new Date().getFullYear()</script>
</body>
</html>
