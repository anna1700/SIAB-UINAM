<?php
session_start();
require 'koneksi.php';

// Cek Login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Ambil semua data barang dari database (READ)
$result = mysqli_query($conn, "SELECT * FROM barang ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Aset - SIAB</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <style>
        body { display: flex; min-height: 100vh; background-color: #f8f9fa; }
        .sidebar { min-width: 260px; max-width: 260px; background-color: #1e3a8a; color: white; min-height: 100vh; }
        .sidebar a { display: block; padding: 12px 20px; color: #bfdbfe; text-decoration: none; }
        .sidebar a:hover, .sidebar a.active { background-color: #3b82f6; color: white; }
        .main-content { flex-grow: 1; padding: 30px; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="p-4 text-center border-bottom border-secondary">
            <h4 class="fw-bold mb-0">SIAB</h4>
        </div>
        <div class="py-3">
            <a href="index.php"><i class="bi bi-grid-fill me-2"></i> Dashboard</a>
            <a href="aset.php" class="active"><i class="bi bi-box-seam-fill me-2"></i> Manajemen Aset</a>
            <a href="logout.php" class="mt-5 text-danger"><i class="bi bi-box-arrow-left me-2"></i> Logout</a>
        </div>
    </div>

    <div class="main-content">
        <h2 class="fw-bold mb-4">Manajemen Aset</h2>

        <a href="tambah.php" class="btn btn-primary mb-3">
            <i class="bi bi-plus-lg"></i> Tambah Barang Baru
        </a>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Gambar</th> 
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Harga</th>
                            <th>Aksi</th> </tr>
                    </thead>
                   <tbody>
                        <?php $no = 1; while($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            
                            <td>
                                <img src="assets/img/<?= $row['gambar']; ?>" width="60" height="60" class="rounded shadow-sm" style="object-fit: cover;">
                            </td>

                            <td><?= $row['nama_barang']; ?></td>
                            <td><?= $row['kategori']; ?></td>
                            <td><?= $row['stok']; ?></td>
                            <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                            <td>
                                <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-warning text-white"><i class="bi bi-pencil-square"></i></a>
                                <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus?');"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>