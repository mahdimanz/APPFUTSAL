<?php
session_start();
include "../config/koneksi.php";

/* ====================
    PROTEKSI ADMIN
==================== */
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

/* ====================
    TAMBAH USER
==================== */
if (isset($_POST['tambah'])) {
    $nama  = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass  = md5($_POST['password']); // Sesuaikan jika Anda pakai password_hash atau md5
    $role  = $_POST['role'];

    // Cek Email Duplikat
    $cek = mysqli_query($conn, "SELECT email FROM users WHERE email='$email'");
    if(mysqli_num_rows($cek) == 0) {
        mysqli_query($conn,"INSERT INTO users (nama,email,password,role) VALUES ('$nama','$email','$pass','$role')");
    }
    header("Location: users.php");
    exit;
}

/* ====================
    UPDATE USER
==================== */
if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $id   = $_POST['id'];
    $role = $_POST['role'];

    mysqli_query($conn,"UPDATE users SET nama='$nama', role='$role' WHERE id='$id'");
    header("Location: users.php");
    exit;
}

/* ====================
    UPDATE ROLE CEPAT (Link Shield)
==================== */
if (isset($_GET['role']) && isset($_GET['id'])) {
    $new_role = $_GET['role'];
    $uid = $_GET['id'];
    mysqli_query($conn,"UPDATE users SET role='$new_role' WHERE id='$uid'");
    header("Location: users.php");
    exit;
}

/* ====================
    HAPUS USER
==================== */
if (isset($_GET['hapus'])) {
    mysqli_query($conn,"DELETE FROM users WHERE id=".$_GET['hapus']);
    header("Location: users.php");
    exit;
}

/* ====================
    SEARCH + PAGINATION
==================== */
$limit = 10;
$page  = $_GET['page'] ?? 1;
$start = ($page-1)*$limit;

$where = "";
if (!empty($_GET['q'])) {
    $q = mysqli_real_escape_string($conn, $_GET['q']);
    $where = "WHERE nama LIKE '%$q%' OR email LIKE '%$q%'";
}

$total_query = mysqli_query($conn,"SELECT COUNT(*) as total FROM users $where");
$total_data  = mysqli_fetch_assoc($total_query)['total'];
$pages       = ceil($total_data / $limit);

$users = mysqli_query($conn,"SELECT * FROM users $where ORDER BY id DESC LIMIT $start,$limit");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manajemen User - Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #e3f2fd; font-family: 'Segoe UI', sans-serif; }
        .card, .btn, .form-control, .modal-content, .badge { border-radius: 8px !important; }
        .table thead { background-color: #f8f9fa; }
    </style>
</head>
<body>

<?php include "layout/navbar.php"; ?>

<div class="container mt-4 mb-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold m-0"><i class="bi bi-people me-2"></i>Manajemen User</h4>
        <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#tambahUser">
            <i class="bi bi-person-plus me-1"></i> Tambah User
        </button>
    </div>

    <div class="card shadow-sm mb-3">
        <div class="card-body py-2">
            <form method="get" class="row g-2">
                <div class="col">
                    <input type="text" name="q" class="form-control border-0 bg-light" placeholder="Cari nama atau email..." value="<?= $_GET['q'] ?? '' ?>">
                </div>
                <div class="col-auto">
                    <button class="btn btn-primary px-4"><i class="bi bi-search"></i></button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($u=mysqli_fetch_assoc($users)): ?>
                        <tr>
                            <td class="ps-3 fw-bold"><?= htmlspecialchars($u['nama']) ?></td>
                            <td><?= htmlspecialchars($u['email']) ?></td>
                            <td>
                                <span class="badge <?= $u['role']=='admin'?'bg-success':'bg-secondary' ?>">
                                    <?= strtoupper($u['role']) ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="?id=<?= $u['id'] ?>&role=<?= $u['role']=='admin'?'user':'admin' ?>" 
                                   class="btn btn-warning btn-sm shadow-sm" title="Tukar Role">
                                    <i class="bi bi-arrow-left-right"></i>
                                </a>

                                <button class="btn btn-primary btn-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#edit<?= $u['id'] ?>">
                                    <i class="bi bi-pencil"></i>
                                </button>

                                <a href="?hapus=<?= $u['id'] ?>" onclick="return confirm('Hapus user ini?')" class="btn btn-danger btn-sm shadow-sm">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>

                        <div class="modal fade" id="edit<?= $u['id'] ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content border-0">
                                    <form method="post">
                                        <div class="modal-header">
                                            <h5 class="fw-bold">Edit Profil User</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                            <div class="mb-3">
                                                <label class="form-label small fw-bold">Nama Lengkap</label>
                                                <input name="nama" class="form-control" value="<?= htmlspecialchars($u['nama']) ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label small fw-bold">Role Akses</label>
                                                <select name="role" class="form-select">
                                                    <option value="admin" <?= $u['role']=='admin'?'selected':'' ?>>Admin</option>
                                                    <option value="user" <?= $u['role']=='user'?'selected':'' ?>>User</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                            <button name="update" class="btn btn-primary px-4">Update Data</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php if($pages > 1): ?>
    <nav class="mt-3">
        <ul class="pagination pagination-sm justify-content-center">
            <?php for($i=1;$i<=$pages;$i++): ?>
            <li class="page-item <?= $page==$i?'active':'' ?>">
                <a class="page-link" href="?page=<?= $i ?>&q=<?= $_GET['q'] ?? '' ?>"><?= $i ?></a>
            </li>
            <?php endfor; ?>
        </ul>
    </nav>
    <?php endif; ?>
</div>

<div class="modal fade" id="tambahUser" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0">
            <form method="post">
                <div class="modal-header">
                    <h5 class="fw-bold">Tambah User Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="small fw-bold">Nama</label>
                        <input name="nama" class="form-control" placeholder="Nama lengkap" required>
                    </div>
                    <div class="mb-2">
                        <label class="small fw-bold">Email</label>
                        <input name="email" type="email" class="form-control" placeholder="Email aktif" required>
                    </div>
                    <div class="mb-2">
                        <label class="small fw-bold">Password</label>
                        <input name="password" type="password" class="form-control" placeholder="Password minimal 6 karakter" required>
                    </div>
                    <div class="mb-2">
                        <label class="small fw-bold">Role</label>
                        <select name="role" class="form-select">
                            <option value="user">User (Pelanggan)</option>
                            <option value="admin">Admin (Pengelola)</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button name="tambah" class="btn btn-primary w-100">Simpan User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<footer class="text-center text-muted small py-4">
    &copy; <?= date('Y') ?> GOAL FUTSAL - Manajemen Sistem
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>