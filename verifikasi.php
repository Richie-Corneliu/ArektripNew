<?php
include 'koneksi.php';

if (!isset($_GET['id'], $_GET['aksi'])) {
    die("Akses tidak valid");
}

$id = (int) $_GET['id'];
$aksi = $_GET['aksi'];

if ($aksi !== 'paid') {
    die("Aksi tidak dikenali");
}

$query = mysqli_query(
    $koneksi,
    "UPDATE reservasi SET status = 'paid' WHERE id = $id"
);

if ($query) {
    header("Location: reservasi.php");
    exit;
} else {
    echo "Gagal verifikasi pembayaran";
}
