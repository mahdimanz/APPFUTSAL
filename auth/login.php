<?php
session_start();
include "../config/koneksi.php";

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $pass  = md5($_POST['password']);

    $q = mysqli_query($conn,"
        SELECT * FROM users 
        WHERE email='$email' AND password='$pass'
    ");

    $d = mysqli_fetch_assoc($q);

    if ($d) {
        $_SESSION['user'] = $d;

        // redirect otomatis
        if ($d['role'] == 'admin') {
            header("Location: ../admin/dashboard.php");
        } else {
            header("Location: ../user/dashboard.php");
        }
    } else {
        echo "Login gagal";
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Login Futsal Booking</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #84bef7ff, #2f78e6ff);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            width: 420px;
            border-radius: 12px;
            overflow: hidden;
        }
        .login-header {
            background: #0d6efd;
            color: white;
            text-align: center;
            padding: 20px;
        }
        .login-header h4 {
            margin: 0;
            font-weight: 600;
        }
        .form-control {
            border-radius: 8px;
        }
        .btn-login {
            border-radius: 8px;
            padding: 10px;
            font-weight: 600;
        }
    </style>
</head>

<body>

<div class="card shadow login-card">
    <div class="login-header">
        <h4><i class="bi bi-shield-lock-fill"></i> Login Futsal Booking</h4>
    </div>

    <div class="card-body p-4">
        <?php if (isset($error)) { ?>
            <div class="alert alert-danger text-center">
                <?= $error ?>
            </div>
        <?php } ?>

        <form method="post">
            <div class="mb-3">
                <label class="form-label">Email</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
                    <input type="email" name="email" class="form-control" placeholder="Masukkan email" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                </div>
            </div>

            <div class="d-grid">
                <button name="login" class="btn btn-primary btn-login">
                    Login
                </button>
            </div>
        </form>
    </div>

    <div class="card-footer text-center bg-light">
        <small>Belum punya akun?
            <a href="register.php" class="fw-semibold text-primary">Daftar</a>
        </small>
    </div>
</div>

</body>
</html>
