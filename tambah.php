<?php
session_start();
require 'koneksi.php';

// Cek Login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// --- FUNGSI UPLOAD GAMBAR DENGAN "MAGIC FOLDER" ---
function upload_gambar() {
    $namaFile = $_FILES['gambar']['name'];
    $ukuranFile = $_FILES['gambar']['size'];
    $error = $_FILES['gambar']['error'];
    $tmpName = $_FILES['gambar']['tmp_name'];

    // Cek apakah tidak ada gambar yang diupload
    if ($error === 4) {
        return 'no-image.png'; 
    }

    // Cek ekstensi
    $ekstensiGambarValid = ['jpg', 'jpeg', 'png'];
    $ekstensiGambar = explode('.', $namaFile);
    $ekstensiGambar = strtolower(end($ekstensiGambar));
    if (!in_array($ekstensiGambar, $ekstensiGambarValid)) {
        echo "<script>alert('Yang anda upload bukan gambar!');</script>";
        return false;
    }

    // Cek ukuran
    if ($ukuranFile > 2000000) {
        echo "<script>alert('Ukuran gambar terlalu besar! (Max 2MB)');</script>";
        return false;
    }

    // --- BAGIAN MAGIC: MEMBUAT FOLDER OTOMATIS ---
    $folderTujuan = 'assets/img/'; // Kita set tujuannya ke assets/img
    
    if (!file_exists($folderTujuan)) {
        // Jika folder belum ada, buatkan sekarang!
        // 0777 = Izin penuh, true = Buat folder bertingkat (assets lalu img)
        mkdir($folderTujuan, 0777, true); 
    }
    // ---------------------------------------------

    // Generate nama file baru & Upload
    $namaFileBaru = uniqid() . '.' . $ekstensiGambar;
    move_uploaded_file($tmpName, $folderTujuan . $namaFileBaru);

    return $namaFileBaru;
}


// LOGIKA SIMPAN DATA
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama_barang'];
    $kategori = $_POST['kategori'];
    $stok = $_POST['stok'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];

    // Jalankan upload
    $gambar = upload_gambar();
    if (!$gambar) { return false; }

    $query = "INSERT INTO barang (nama_barang, kategori, stok, harga, deskripsi, gambar) 
              VALUES ('$nama', '$kategori', '$stok', '$harga', '$deskripsi', '$gambar')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data Berhasil Ditambahkan!'); window.location='aset.php';</script>";
    } else {
        echo "<script>alert('Gagal Menambahkan Data');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Tambah Aset</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5 mb-5">
        <div class="card shadow-sm mx-auto" style="max-width: 600px;">
            <div class="card-body">
                <h4 class="mb-4">Tambah Barang Baru</h4>
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label>Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label>Upload Gambar</label>
                        <input type="file" name="gambar" class="form-control" accept="image/*">
                    </div>

                    <div class="mb-3">
                        <label>Kategori</label>
                        <select name="kategori" class="form-select">
                            <option value="Elektronik">Elektronik</option>
                            <option value="Furniture">Furniture</option>
                            <option value="ATK">ATK</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col mb-3">
                            <label>Stok</label>
                            <input type="number" name="stok" class="form-control" required>
                        </div>
                        <div class="col mb-3">
                            <label>Harga (Rp)</label>
                            <input type="number" name="harga" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3"></textarea>
                    </div>
                    <a href="aset.php" class="btn btn-secondary">Batal</a>
                    <button type="submit" name="simpan" class="btn btn-primary">Simpan Data</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>