<?php
include 'koneksi.php';

/* Update status */
if (isset($_GET['acc'])) {
  $id = (int) $_GET['acc'];
  mysqli_query(
    $koneksi,
    "UPDATE reservasi SET status = 'paid' WHERE id = $id"
  );
  header("Location: reservasi.php");
  exit;
}

/* Ambil data */
$query = mysqli_query(
  $koneksi,
  "SELECT r.*, w.nama AS nama_wisata
   FROM reservasi r
   JOIN wisata w ON r.wisata_id = w.id
   ORDER BY r.created_at DESC"
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Admin Reservasi | ArekTrip</title>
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
      <a href="logout.php">Logout</a>
    </nav>
  </div>
</header>

<section class="section">
  <div class="container">

    <h2>Verifikasi Reservasi</h2>

    <div class="admin-table-wrapper card">
      <div class="content" style="padding:0;">

        <table class="admin-table">
          <thead>
            <tr>
              <th>Kode</th>
              <th>Wisata</th>
              <th>Nama</th>
              <th>Total</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>

          <?php if (mysqli_num_rows($query) === 0): ?>
            <tr>
              <td colspan="6" style="text-align:center;padding:1rem;">
                Tidak ada reservasi
              </td>
            </tr>
          <?php endif; ?>

          <?php while ($row = mysqli_fetch_assoc($query)): ?>
            <tr>
              <td><?= $row['kode_reservasi']; ?></td>
              <td><?= htmlspecialchars($row['nama_wisata']); ?></td>
              <td><?= htmlspecialchars($row['nama']); ?></td>
              <td>Rp <?= number_format($row['total'], 0, ',', '.'); ?></td>
              <td>
                <?php if ($row['status'] === 'paid'): ?>
                  <span class="badge paid">Paid</span>
                <?php else: ?>
                  <span class="badge pending">Pending</span>
                <?php endif; ?>
              </td>
              <td>
                <?php if ($row['status'] === 'pending'): ?>
                  <a
                    href="?acc=<?= $row['id']; ?>"
                    class="btn small primary">
                    ACC
                  </a>
                <?php else: ?>
                  <span class="small">—</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endwhile; ?>

          </tbody>
        </table>

      </div>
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
