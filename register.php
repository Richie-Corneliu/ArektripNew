<?php
include 'koneksi.php';

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    // Validasi basic
    if ($username === '' || $email === '' || $password === '' || $confirm === '') {
        $errors[] = 'Semua field wajib diisi.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format email tidak valid.';
    }

    if (strlen($password) < 6) {
        $errors[] = 'Password minimal 6 karakter.';
    }

    if ($password !== $confirm) {
        $errors[] = 'Konfirmasi password tidak cocok.';
    }

    if (!$errors) {
        // cek username/email sudah terpakai atau belum
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        $count = $stmt->fetchColumn();

        if ($count > 0) {
            $errors[] = 'Username atau email sudah digunakan.';
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash, role)
                                   VALUES (?, ?, ?, 'user')");
            $stmt->execute([$username, $email, $password_hash]);

            $success = 'Registrasi berhasil. Silakan login.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Daftar Akun • ArekTrip</title>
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
      <a href="login.php">Login</a>
    </nav>
  </div>
</header>

<main class="container section">
  <h1>Daftar Akun</h1>

  <?php if ($errors): ?>
    <div class="notice err">
      <ul>
        <?php foreach ($errors as $e): ?>
          <li><?= htmlspecialchars($e) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <?php if ($success): ?>
    <div class="notice ok">
      <?= htmlspecialchars($success) ?>
    </div>
  <?php endif; ?>

  <form method="post" class="form">
    <div>
      <label for="username">Username</label><br>
      <input type="text" id="username" name="username"
             value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
             placeholder="Username">
    </div>
    <div>
      <label for="email">Email</label><br>
      <input type="email" id="email" name="email"
             value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
             placeholder="email@example.com">
    </div>
    <div>
      <label for="password">Password</label><br>
      <input type="password" id="password" name="password" placeholder="Password">
    </div>
    <div>
      <label for="confirm_password">Konfirmasi Password</label><br>
      <input type="password" id="confirm_password" name="confirm_password" placeholder="Ulangi password">
    </div>
    <div>
      <button class="btn primary" type="submit">Daftar</button>
    </div>
  </form>

  <p class="small">
    Sudah punya akun? <a href="login.php">Login di sini</a>.
  </p>
</main>

<footer class="footer">
  <div class="container">
    © <span id="y"></span> ArekTrip
    <div id="online-users" class="small"></div>
  </div>
</footer>
<script src="script.js"></script>
<script>document.getElementById('y').textContent = new Date().getFullYear()</script>
</body>
</html>
