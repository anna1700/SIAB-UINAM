<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }

if (!isset($_GET['id'])) { header("Location: aset.php"); exit; }
$id = $_GET['id'];
$query_ambil = "SELECT * FROM barang WHERE id = $id";
$result = mysqli_query($conn, $query_ambil);
$data = mysqli_fetch_assoc($result);

// --- FUNGSI UPLOAD (SAMA DENGAN TAMBAH.PHP) ---
function upload_gambar() {
    $namaFile = $_FILES['gambar']['name'];
    $ukuranFile = $_FILES['gambar']['size'];
    $error = $_FILES['gambar']['error'];
    $tmpName = $_FILES['gambar']['tmp_name'];

    if ($error === 4) { return false; } // Tidak ganti gambar

    $ekstensiGambarValid = ['jpg', 'jpeg', 'png'];
    $ekstensiGambar = explode('.', $namaFile);
    $ekstensiGambar = strtolower(end($ekstensiGambar));
    if (!in_array($ekstensiGambar, $ekstensiGambarValid)) { return false; }
    
    // --- MAGIC FOLDER ---
    $folderTujuan = 'assets/img/';
    if (!file_exists($folderTujuan)) {
        mkdir($folderTujuan, 0777, true);
    }
    // --------------------

    $namaFileBaru = uniqid() . '.' . $ekstensiGambar;
    move_uploaded_file($tmpName, $folderTujuan . $namaFileBaru);
    return $namaFileBaru;
}

// PROSES UPDATE
if (isset($_POST['update'])) {
    $nama = $_POST['nama_barang'];
    $kategori = $_POST['kategori'];
    $stok = $_POST['stok'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];
    $gambarLama = $_POST['gambarLama'];

    // Cek upload gambar
    if ($_FILES['gambar']['error'] === 4) {
        $gambar = $gambarLama;
    } else {
        $gambar = upload_gambar();
        // Hapus gambar lama di folder assets/img
        if ($gambarLama != 'no-image.png' && file_exists("assets/img/" . $gambarLama)) {
            unlink("assets/img/" . $gambarLama);
        }
    }

    $query_update = "UPDATE barang SET 
                        nama_barang = '$nama', kategori = '$kategori', 
                        stok = '$stok', harga = '$harga', 
                        deskripsi = '$deskripsi', gambar = '$gambar'
                     WHERE id = $id";

    if (mysqli_query($conn, $query_update)) {
        echo "<script>alert('Data Berhasil Diupdate!'); window.location='aset.php';</script>";
    } else {
        echo "<script>alert('Gagal Update Data');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Aset</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5 mb-5">
        <div class="card shadow-sm mx-auto" style="max-width: 600px;">
            <div class="card-body">
                <h4 class="mb-4">Edit Data Barang</h4>
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="gambarLama" value="<?= $data['gambar']; ?>">

                    <div class="mb-3">
                        <label>Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control" value="<?= $data['nama_barang']; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="d-block">Gambar Saat Ini</label>
                        <img src="assets/img/<?= $data['gambar']; ?>" width="100" class="mb-2 rounded border">
                        <input type="file" name="gambar" class="form-control form-control-sm">
                    </div>
                    
                    <div class="mb-3">
                        <label>Kategori</label>
                        <select name="kategori" class="form-select">
                            <option value="Elektronik" <?php if($data['kategori'] == 'Elektronik') echo 'selected'; ?>>Elektronik</option>
                            <option value="Furniture" <?php if($data['kategori'] == 'Furniture') echo 'selected'; ?>>Furniture</option>
                            <option value="ATK" <?php if($data['kategori'] == 'ATK') echo 'selected'; ?>>ATK</option>
                            <option value="Lainnya" <?php if($data['kategori'] == 'Lainnya') echo 'selected'; ?>>Lainnya</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col mb-3">
                            <label>Stok</label>
                            <input type="number" name="stok" class="form-control" value="<?= $data['stok']; ?>" required>
                        </div>
                        <div class="col mb-3">
                            <label>Harga (Rp)</label>
                            <input type="number" name="harga" class="form-control" value="<?= $data['harga']; ?>" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3"><?= $data['deskripsi']; ?></textarea>
                    </div>

                    <a href="aset.php" class="btn btn-secondary">Batal</a>
                    <button type="submit" name="update" class="btn btn-success">Update Data</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>