<?php
require 'koneksi.php';

// Cek apakah tombol daftar ditekan
if (isset($_POST['register'])) {
    $nama = $_POST['nama_lengkap'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi_password'];

    // 1. Cek apakah username sudah dipakai orang lain
    $cek_user = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    
    if (mysqli_num_rows($cek_user) > 0) {
        echo "<script>alert('Username sudah terdaftar! Cari username lain.');</script>";
    } 
    // 2. Cek apakah password dan konfirmasi password sama
    else if ($password != $konfirmasi) {
        echo "<script>alert('Konfirmasi password tidak cocok!');</script>";
    } 
    else {
        // 3. Simpan ke database
        // Catatan: Password disimpan langsung (sesuai logika login kamu saat ini)
        $query = "INSERT INTO users (nama_lengkap, username, password) 
                  VALUES ('$nama', '$username', '$password')";
        
        if (mysqli_query($conn, $query)) {
            echo "<script>
                    alert('Registrasi Berhasil! Silakan Login.'); 
                    document.location.href = 'login.php';
                  </script>";
        } else {
            echo "<script>alert('Gagal Mendaftar!');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - SIAB</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f1f5f9;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card-login {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            width: 100%;
            max-width: 400px;
        }
    </style>
</head>
<body>

    <div class="card-login">
        <h3 class="text-center fw-bold text-primary mb-4">Daftar Akun</h3>
        
        <form method="POST">
            <div class="mb-3">
                <label class="form-label small">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" class="form-control" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label small">Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label small">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label small">Konfirmasi Password</label>
                <input type="password" name="konfirmasi_password" class="form-control" required>
            </div>

            <button type="submit" name="register" class="btn btn-primary w-100 mb-3">Daftar Sekarang</button>
            
            <div class="text-center">
                <small>Sudah punya akun? <a href="login.php">Login disini</a></small>
            </div>
        </form>
    </div>

</body>
</html>