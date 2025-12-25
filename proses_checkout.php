<?php
include 'koneksi.php';

// VALIDASI
if (
    !isset($_POST['wisata_id'], $_POST['nama'], $_POST['email'], $_POST['telepon'], $_POST['total'])
) {
    die("Data tidak lengkap");
}

$wisata_id = (int) $_POST['wisata_id'];
$nama      = mysqli_real_escape_string($koneksi, $_POST['nama']);
$email     = mysqli_real_escape_string($koneksi, $_POST['email']);
$telepon   = mysqli_real_escape_string($koneksi, $_POST['telepon']);
$total     = (int) $_POST['total'];

// GENERATE KODE RESERVASI
$kode_reservasi = 'ARK-' . date('Ymd') . '-' . rand(1000, 9999);

// SIMPAN KE DATABASE (STATUS PENDING)
$query = "
    INSERT INTO reservasi
    (kode_reservasi, wisata_id, nama, email, telepon, total, status)
    VALUES
    ('$kode_reservasi', $wisata_id, '$nama', '$email', '$telepon', $total, 'pending')
";

$result = mysqli_query($koneksi, $query);

if (!$result) {
    die("Gagal menyimpan reservasi: " . mysqli_error($koneksi));
}

// AMBIL ID TRANSAKSI
$reservasi_id = mysqli_insert_id($koneksi);

// REDIRECT KE HALAMAN PAYMENT (NEXT STEP)
header("Location: payment.php?id=$reservasi_id");
exit;
