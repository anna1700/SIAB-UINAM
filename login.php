<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIAB</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f1f5f9; /* Abu-abu muda seperti Figma */
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: sans-serif;
        }
        .card-login {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        .judul-logo {
            color: #1e40af; /* Biru tua */
            font-weight: 800;
            margin-bottom: 5px;
        }
        .btn-login {
            background-color: #2563eb; /* Biru cerah */
            color: white;
            border: none;
            width: 100%;
            padding: 12px;
            border-radius: 6px;
            font-weight: bold;
        }
        .btn-login:hover {
            background-color: #1d4ed8;
        }
    </style>
</head>
<body>

    <div class="card-login">
        <h2 class="judul-logo">SIAB</h2>
        <p class="text-muted mb-4" style="font-size: 14px;">Sistem Inventaris Aset & Barang</p>

        <form action="proses_login.php" method="POST">
            <div class="mb-3 text-start">
                <label class="form-label text-secondary small">Username</label>
                <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
            </div>

            <div class="mb-4 text-start">
                <label class="form-label text-secondary small">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>

            <button type="submit" class="btn btn-login">Login</button>
            <div class="text-center mt-3">
            <small class="text-muted">Belum punya akun? <a href="register.php" class="text-decoration-none">Daftar disini</a></small>
        </div>
        </form>
    </div>

</body>
</html>