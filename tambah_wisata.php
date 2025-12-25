<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
  $nama  = mysqli_real_escape_string($koneksi, $_POST['nama']);
  $desk  = mysqli_real_escape_string($koneksi, $_POST['deskripsi_singkat']);
  $lokasi = mysqli_real_escape_string($koneksi, $_POST['lokasi']);
  $kategori = mysqli_real_escape_string($koneksi, $_POST['kategori']);
  $harga = (int) $_POST['harga'];

  /* upload gambar */
  $card = 'Asset/' . $_FILES['gambar_card']['name'];
  $banner = 'Asset/' . $_FILES['gambar_banner']['name'];

  move_uploaded_file($_FILES['gambar_card']['tmp_name'], $card);
  move_uploaded_file($_FILES['gambar_banner']['tmp_name'], $banner);

  mysqli_query(
    $koneksi,
    "INSERT INTO wisata
     (nama, deskripsi_singkat, lokasi, kategori, harga, gambar_card, gambar_banner)
     VALUES
     ('$nama','$desk','$lokasi','$kategori',$harga,'$card','$banner')"
  );

  header("Location: admin_dashboard.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Wisata | Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="styles.css">
</head>
<body>

<header class="header">
  <div class="container navbar">
    <div class="logo">
      <img src="Asset/logo.png" alt="ArekTrip">
      <span>Admin ArekTrip</span>
    </div>
    <nav class="nav">
      <a href="admin_dashboard.php">Dashboard</a>
      <a href="reservasi.php">Reservasi</a>
    </nav>
  </div>
</header>

<section class="section">
  <div class="container card" style="max-width:640px;">
    <div class="content">

      <h2>Tambah Wisata</h2>

      <form method="post" enctype="multipart/form-data" class="form">

        <label>Nama Wisata</label>
        <input type="text" name="nama" required>

        <label>Deskripsi Singkat</label>
        <textarea name="deskripsi_singkat" rows="3" required></textarea>

        <label>Link Google Maps</label>
        <input type="text" name="lokasi" required>

        <label>Kategori</label>
        <select name="kategori" required>
          <option value="wisata">Wisata</option>
          <option value="kuliner">Kuliner</option>
        </select>

        <label>Harga</label>
        <input type="number" name="harga" required>

        <label>Gambar Card</label>
        <input type="file" name="gambar_card" required>

        <label>Gambar Banner</label>
        <input type="file" name="gambar_banner" required>

        <button type="submit" name="simpan" class="btn primary">
          Simpan Wisata
        </button>

      </form>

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
