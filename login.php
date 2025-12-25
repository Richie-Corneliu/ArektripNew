<?php
session_start();
include 'koneksi.php';

$isLoggedIn = isset($_SESSION['user_id']);
$error = '';

// Proses login jika belum login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$isLoggedIn) {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        // hanya dijalankan bila username & password tidak kosong
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {

            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role']     = $user['role'];

            // Simpan session
            $sid = session_id();
            $stmt = $pdo->prepare("
                INSERT INTO user_sessions (user_id, session_id)
                VALUES (?, ?)
                ON DUPLICATE KEY UPDATE last_activity = NOW()
            ");
            $stmt->execute([$user['id'], $sid]);

            // Redirect berdasarkan role
            if ($user['role'] === 'admin') {
                header('Location: admin_dashboard.php');
            } else {
                header('Location: index.php');
            }
            exit;
        } else {
            $error = 'Username atau password salah.';
        }
    }
}
// jika bukan POST, tidak melakukan apa-apa dan tampilkan form di bawah
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login • ArekTrip</title>
  <link rel="stylesheet" href="styles.css">
</head>

<body>

<header class="header">
  <div class="container navbar">
    <a class="logo" href="index.php">
      <img src="Asset/Logo.png" alt="Logo ArekTrip">
      <span>ArekTrip</span>
    </a>
    <nav class="nav">
      <a href="index.php#wisata">Wisata</a>
      <a href="index.php#kuliner">Kuliner</a>
      <a href="about.php">Tentang</a>
      <a href="contact.php">Kontak</a>

      <?php if ($isLoggedIn): ?>
        <a href="logout.php">Logout</a>
      <?php else: ?>
        <a aria-current="page" href="login.php">Login</a>
      <?php endif; ?>
    </nav>
      <button id="theme-toggle" class="icon-btn" aria-label="Ganti tema" aria-pressed="false">
        <span class="icon-sun">☀️</span><span class="icon-moon">🌙</span>
      </button>
  </div>
</header>

<main class="container section">
  <h1>Login</h1>

  <?php if ($isLoggedIn): ?>
    <div class="notice ok">
      Kamu sudah login sebagai <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>.
    </div>

    <p>
      <a href="index.php" class="btn">Kembali ke beranda</a>
      <a href="logout.php" class="btn secondary">Logout</a>
    </p>

  <?php else: ?>

    <?php if ($error): ?>
      <div class="notice err"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" class="form">
      <div>
        <label for="username">Username</label><br>
        <input type="text" id="username" name="username" placeholder="Username">
      </div>

      <div>
        <label for="password">Password</label><br>
        <input type="password" id="password" name="password" placeholder="Password">
      </div>

      <div>
        <button class="btn primary" type="submit">Masuk</button>
      </div>
    </form>

    <p class="small">
      Belum punya akun? <a href="register.php">Daftar di sini</a>.
    </p>

  <?php endif; ?>
</main>

<footer class="footer">
  <div class="container">
    © <span id="y"></span> ArekTrip
  </div>
</footer>

  <script src="script.js"></script>
  <script>
    document.getElementById('y').textContent = new Date().getFullYear();
  </script>

</body>
</html>
