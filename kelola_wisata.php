<?php
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['aksi'] === 'tambah') {

    $nama     = $_POST['nama'];
    $desk     = $_POST['deskripsi_singkat'];
    $card     = basename($_POST['gambar_card']);
    $baner    = basename($_POST['gambar_baner']);
    $kategori = $_POST['kategori'];

    $stmt = $conn->prepare("
        INSERT INTO wisata (nama, deskripsi_singkat, gambar_card, gambar_banner, kategori)
        VALUES (?, ?, ?, ?, ?)
    ");

    $stmt->bind_param("sssss", $nama, $desk, $card, $baner, $kategori);
    $stmt->execute();

    header("Location: index.php?status=success");
    exit;
}
