<?php
// Ini adalah "kunci" untuk masuk ke database
$server = "localhost";
$user = "root";       // User default Laragon
$pass = "";           // Password default Laragon (kosong)
$database = "db_inventaris"; // Nama database yang kita buat tadi

$conn = mysqli_connect($server, $user, $pass, $database);

if (!$conn) {
    die("Gawat! Koneksi Gagal: " . mysqli_connect_error());
}
?>