<?php
session_start();
include "../config/koneksi.php";

// Proteksi Halaman: Pastikan user sudah login
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];
$nama    = $_SESSION['user']['nama'];
$email   = $_SESSION['user']['email'] ?? 'User'; 

// Ambil Total Booking milik user ini
$query_total = mysqli_query($conn, "SELECT COUNT(*) as total FROM booking WHERE user_id='$user_id'");
$total = mysqli_fetch_assoc($query_total);

// Ambil Riwayat Booking
$riwayat = mysqli_query($conn, "
    SELECT b.*, l.nama_lapangan AS lapangan, l.foto 
    FROM booking b 
    JOIN lapangan l ON b.lapangan_id=l.id 
    WHERE b.user_id='$user_id' 
    ORDER BY b.id DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Goal Futsal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .card, .btn, .form-control, .badge, .alert, img, .status-badge, .navbar { 
            border-radius: 8px !important; 
        }
        
        .status-badge { 
            font-size: 0.7rem; 
            padding: 6px 10px; 
            font-weight: bold; 
            text-transform: uppercase;
            display: inline-block;
            text-align: center;
            min-width: 110px;
        }

        /* Warna Status Booking */
        .bg-approve { background-color: #198754 !important; color: white; }
        .bg-belum-approve { background-color: #ffc107 !important; color: #000; }
        .bg-selesai { background-color: #0dcaf0 !important; color: #000; }

        /* Warna Status Pembayaran */
        .bg-lunas { background-color: #1c6e1aff !important; color: white; } 
        .bg-belum-bayar { background-color: #f83f3fff !important; color: white; }

        .navbar { background-color: #0d6efd; padding: 15px 0; border-radius: 0 0 15px 15px !important; }
        .table thead th { background-color: #f8f9fa; color: #666; font-size: 0.75rem; text-transform: uppercase; border-bottom: 2px solid #dee2e6; }
        
        .btn-logout { border: 1px solid white; color: white; background: transparent; font-weight: bold; }
        .btn-logout:hover { background: #dc3545; color: white; }
        
        .aksi-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 5px;
        }

        .user-info-box {
            background: linear-gradient(45deg, #ffffff, #f1f8ff);
        }

        /* Memastikan footer tetap di bawah */
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .main-content {
            flex: 1;
        }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">⚽ GOAL FUTSAL</a>
        <div class="ms-auto d-flex align-items-center">
            <span class="text-white me-3 d-none d-sm-inline">Halo, <strong><?= strtoupper($nama) ?></strong></span>
            <a href="../auth/logout.php" class="btn btn-logout btn-sm px-3">LOGOUT</a>
        </div>
    </div>
</nav>

<div class="main-content container mt-4 mb-5">
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 p-3">
                <div class="d-flex align-items-center">
                    <div class="bg-primary bg-opacity-10 p-2 rounded-3 me-3">
                        <i class="bi bi-calendar-event text-primary fs-4"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block">Total Pesanan Anda</small>
                        <h4 class="fw-bold mb-0"><?= $total['total'] ?></h4>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <a href="booking.php" class="btn btn-success w-100 h-100 d-flex align-items-center justify-content-center py-3 shadow-sm text-decoration-none">
                <i class="bi bi-plus-lg me-2"></i><strong>BOOKING BARU</strong>
            </a>
        </div>
        
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 p-3 user-info-box">
                <div class="d-flex align-items-center">
                    <div class="bg-success bg-opacity-10 p-2 rounded-3 me-3">
                        <i class="bi bi-person-circle text-success fs-4"></i>
                    </div>
                    <div class="overflow-hidden">
                        <small class="text-muted d-block">Informasi Akun</small>
                        <div class="fw-bold text-truncate" style="max-width: 200px;"><?= strtoupper($nama) ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 border-bottom text-center">
            <h5 class="mb-0 fw-bold">RIWAYAT BOOKING SAYA</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Lapangan</th>
                            <th>Jadwal Main</th>
                            <th>Total Bayar</th>
                            <th class="text-center">Status Booking</th>
                            <th class="pe-4 text-center">Pembayaran & Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($r = mysqli_fetch_assoc($riwayat)): 
                            $kode = "GOL-" . date('dmy', strtotime($r['tanggal'])) . "-" . $r['id'];
                            $stts_booking = $r['status_booking']; 
                            $stts_bayar   = $r['status_bayar'];
                        ?>
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <img src="../uploads/lapangan/<?= $r['foto'] ?>" class="me-3 shadow-sm" width="80" height="50" style="object-fit: cover;">
                                    <div>
                                        <div class="fw-bold text-uppercase small"><?= $r['lapangan'] ?></div>
                                        <small class="text-primary fw-bold" style="font-size: 0.65rem;"><?= $kode ?></small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="fw-bold small"><?= date('d/m/Y', strtotime($r['tanggal'])) ?></div>
                                <small class="text-muted"><?= substr($r['jam_mulai'],0,5) ?> - <?= substr($r['jam_selesai'],0,5) ?></small>
                            </td>
                            <td class="fw-bold text-dark">Rp <?= number_format($r['total_harga']) ?></td>
                            
                            <td class="text-center">
                                <?php 
                                if($stts_booking == 'approve') {
                                    echo '<span class="status-badge bg-approve">APPROVE</span>';
                                } elseif($stts_booking == 'selesai') {
                                    echo '<span class="status-badge bg-selesai">SELESAI</span>';
                                } else {
                                    echo '<span class="status-badge bg-belum-approve">BELUM APPROVE</span>';
                                }
                                ?>
                            </td>

                            <td class="pe-4">
                                <div class="aksi-container">
                                    <?php if($stts_bayar == 'sudah bayar'): ?>
                                        <span class="status-badge bg-lunas">SUDAH BAYAR</span>
                                        <a href="invoice.php?id=<?= $r['id'] ?>" class="btn btn-dark btn-sm w-100">
                                            <i class="bi bi-receipt"></i> Invoice
                                        </a>
                                    <?php else: ?>
                                        <span class="status-badge bg-belum-bayar">BELUM BAYAR</span>
                                        <a href="pembayaran.php?id=<?= $r['id'] ?>" class="btn btn-warning btn-sm w-100 fw-bold">
                                            <i class="bi bi-wallet2"></i> Bayar Sekarang
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        <?php if(mysqli_num_rows($riwayat) == 0): ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted small">Belum ada riwayat booking.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include "../admin/layout/footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>