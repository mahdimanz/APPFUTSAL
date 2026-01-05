<?php
include "../config/koneksi.php";

$error = ""; 

if (isset($_POST['register'])) {
    $nama  = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass  = md5($_POST['password']);

    // 1. Cek apakah email sudah terdaftar
    $cek_email = mysqli_query($conn, "SELECT email FROM users WHERE email = '$email'");
    
    if (mysqli_num_rows($cek_email) > 0) {
        $error = "Email sudah terdaftar! Silakan gunakan email lain.";
    } else {
        // 2. Insert data
        $query = "INSERT INTO users (nama, email, password, role) 
                  VALUES ('$nama', '$email', '$pass', 'user')";
        
        // Menggunakan penanganan error agar tidak muncul Fatal Error di layar
        try {
            if (mysqli_query($conn, $query)) {
                echo "<script>
                        alert('Registrasi Berhasil! Silakan Login.');
                        window.location.href='login.php';
                      </script>";
                exit;
            }
        } catch (mysqli_sql_exception $e) {
            // Cek jika error disebabkan oleh index UNIQUE pada kolom role
            if (strpos($e->getMessage(), "Duplicate entry") !== false && strpos($e->getMessage(), "role") !== false) {
                $error = "Gagal mendaftar: Database menolak role ganda. Silakan hapus indeks UNIQUE pada kolom 'role' di PHPMyAdmin.";
            } else {
                $error = "Terjadi kesalahan sistem: " . $e->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Daftar Akun - GOAL FUTSAL</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { 
            /* Background Biru Muda */
            background-color: #e3f2fd; 
            font-family: 'Segoe UI', sans-serif;
        }
        .card { 
            border: none; 
            border-radius: 12px; 
        }
        .card-header { 
            border-radius: 12px 12px 0 0 !important; 
            padding: 20px;
        }
        .btn-primary { 
            border-radius: 8px; 
            padding: 10px;
            font-weight: 600;
            background: linear-gradient(45deg, #0d6efd, #0a58ca);
            border: none;
        }
        .form-control { 
            border-radius: 8px; 
            padding: 10px 15px;
        }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow" style="width: 500px;">
        <div class="card-header bg-primary text-white text-center">
            <h4 class="mb-0 fw-bold">GOAL FUTSAL</h4>
            <small class="opacity-75">Buat akun baru Anda</small>
        </div>

        <div class="card-body p-4">
            <?php if ($error != ""): ?>
                <div class="alert alert-danger d-flex align-items-center gap-2 py-2 mb-3" role="alert">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <small><?= $error ?></small>
                </div>
            <?php endif; ?>

            <form method="post">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Nama Lengkap</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-person text-muted"></i></span>
                        <input type="text" name="nama" class="form-control" placeholder="Nama Anda" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-envelope text-muted"></i></span>
                        <input type="email" name="email" class="form-control" placeholder="email@contoh.com" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-lock text-muted"></i></span>
                        <input type="password" name="password" class="form-control" placeholder="******" required>
                    </div>
                </div>

                <div class="d-grid mt-4">
                    <button name="register" class="btn btn-primary shadow-sm">
                        DAFTAR SEKARANG
                    </button>
                </div>
            </form>
        </div>

        <div class="card-footer bg-white border-0 text-center pb-4">
            <small class="text-muted">Sudah punya akun? 
                <a href="login.php" class="text-primary fw-bold text-decoration-none">Login Masuk</a>
            </small>
        </div>
    </div>
</div>

</body>
</html>