<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }

$id = $_GET['id'];

// Ambil nama gambar
$query_ambil = mysqli_query($conn, "SELECT gambar FROM barang WHERE id = $id");
$data = mysqli_fetch_assoc($query_ambil);
$nama_gambar = $data['gambar'];

// Hapus file di folder assets/img
if ($nama_gambar != 'no-image.png') {
    // Cek dulu filenya ada atau tidak sebelum dihapus biar gak error
    if (file_exists("assets/img/" . $nama_gambar)) {
        unlink("assets/img/" . $nama_gambar);
    }
}

// Hapus data database
mysqli_query($conn, "DELETE FROM barang WHERE id = $id");

echo "<script>alert('Data dihapus!'); document.location.href = 'aset.php';</script>";
?>