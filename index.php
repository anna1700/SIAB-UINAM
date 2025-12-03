<?php
session_start();
require 'koneksi.php';

// 1. CEK SESSION (Satpam)
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// 2. LOGIKA PHP: MENGAMBIL DATA DARI DATABASE (Fitur READ)

// Hitung jumlah jenis barang
$query_jumlah = mysqli_query($conn, "SELECT COUNT(*) as total FROM barang");
$data_jumlah = mysqli_fetch_assoc($query_jumlah);

// Hitung total stok semua barang
$query_stok = mysqli_query($conn, "SELECT SUM(stok) as total_stok FROM barang");
$data_stok = mysqli_fetch_assoc($query_stok);

// Ambil 5 data barang terbaru untuk ditampilkan di tabel
$query_barang = mysqli_query($conn, "SELECT * FROM barang ORDER BY id DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SIAB</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <style>
        body { display: flex; min-height: 100vh; overflow-x: hidden; background-color: #f8f9fa; }
        
        /* Sidebar Style mirip Figma */
        .sidebar {
            min-width: 260px;
            max-width: 260px;
            background-color: #1e3a8a; /* Biru Gelap */
            color: white;
            min-height: 100vh;
        }
        .sidebar-header { padding: 20px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-menu { padding: 20px 10px; }
        .sidebar-menu a {
            display: block;
            padding: 12px 20px;
            color: #bfdbfe;
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 5px;
            transition: 0.3s;
        }
        .sidebar-menu a:hover, .sidebar-menu a.active {
            background-color: #3b82f6; /* Biru Terang saat aktif/hover */
            color: white;
        }
        
        /* Main Content */
        .main-content { flex-grow: 1; padding: 30px; }
        .card-stat { border: none; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); transition: 0.3s; }
        .card-stat:hover { transform: translateY(-5px); }
        .icon-box {
            width: 50px; height: 50px;
            background-color: #e0f2fe; color: #0284c7;
            display: flex; align-items: center; justify-content: center;
            border-radius: 50%; font-size: 24px;
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-header">
            <h4 class="fw-bold mb-0">SIAB</h4>
            <small>Sistem Inventaris Aset & Barang</small>
        </div>
        <div class="sidebar-menu">
            <a href="index.php" class="active"><i class="bi bi-grid-fill me-2"></i> Dashboard</a>
            
            <a href="aset.php"><i class="bi bi-box-seam-fill me-2"></i> Manajemen Aset</a>
            
            <a href="logout.php" class="mt-5 text-danger"><i class="bi bi-box-arrow-left me-2"></i> Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold text-dark">Dashboard Sistem Aset</h2>
                <p class="text-muted">Selamat datang, <strong><?php echo $_SESSION['nama_lengkap']; ?></strong>!</p>
            </div>
            <div class="text-end">
                <span class="badge bg-primary p-2"><?php echo date("d F Y"); ?></span>
            </div>
        </div>

        <div class="row mb-5">
            <div class="col-md-4">
                <div class="card card-stat p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Total Jenis Aset</h6>
                            <h3 class="fw-bold mb-0"><?php echo $data_jumlah['total']; ?></h3>
                        </div>
                        <div class="icon-box">
                            <i class="bi bi-box-fill"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-stat p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Total Stok Barang</h6>
                            <h3 class="fw-bold mb-0"><?php echo $data_stok['total_stok']; ?></h3>
                        </div>
                        <div class="icon-box" style="background-color: #dcfce7; color: #16a34a;">
                            <i class="bi bi-layers-fill"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-stat p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Aset Dipinjam</h6>
                            <h3 class="fw-bold mb-0">0</h3>
                        </div>
                        <div class="icon-box" style="background-color: #fef9c3; color: #ca8a04;">
                            <i class="bi bi-clock-history"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h5 class="fw-bold mb-3">Aset Terbaru Ditambahkan</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th>Stok</th>
                                <th>Harga Satuan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            // LOOPING: Menampilkan data satu per satu
                            while($row = mysqli_fetch_assoc($query_barang)) { 
                            ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td>
                                    <div class="fw-bold"><?php echo $row['nama_barang']; ?></div>
                                    <small class="text-muted"><?php echo substr($row['deskripsi'], 0, 30); ?>...</small>
                                </td>
                                <td><span class="badge bg-secondary"><?php echo $row['kategori']; ?></span></td>
                                <td><?php echo $row['stok']; ?> Unit</td>
                                <td>Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
                            </tr>
                            <?php } ?>
                            
                            <?php if(mysqli_num_rows($query_barang) == 0) { ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">Belum ada data barang.</td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

</body>
</html>