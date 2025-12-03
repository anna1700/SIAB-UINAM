<?php
// Aktifkan session (wajib di paling atas)
session_start();

// Panggil file koneksi database
require 'koneksi.php';

// Ambil data yang dikirim dari form login
$username = $_POST['username'];
$password = $_POST['password'];

// Cari user di database
$query_sql = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
$result = mysqli_query($conn, $query_sql);

// Jika datanya ketemu (jumlah baris > 0)
if (mysqli_num_rows($result) > 0) {
    // Ambil datanya
    $data_user = mysqli_fetch_assoc($result);

    // Simpan data login ke Session (memori sementara)
    $_SESSION['login'] = true;
    $_SESSION['username'] = $username;
    $_SESSION['nama_lengkap'] = $data_user['nama_lengkap'];

    // Pindahkan ke halaman Dashboard
    echo "<script>
            alert('Login Berhasil! Selamat Datang.');
            document.location.href = 'index.php';
          </script>";
} else {
    // Jika salah
    echo "<script>
            alert('Username atau Password Salah!');
            document.location.href = 'login.php';
          </script>";
}
?>