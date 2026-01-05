<?php
session_start();
include "../config/koneksi.php";

// Proteksi Admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$nama = $_SESSION['user']['nama'];
$tgl_hari_ini = date('Y-m-d');
$tahun_ini = date('Y');

/* ======================
    DATA DASHBOARD
   ====================== */
$total_booking = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM booking"));
$total_user    = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM users WHERE role='user'"));
$total_lapangan= mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM lapangan"));

/* ======================
    BOOKING TERBARU
   ====================== */
$booking_terbaru = mysqli_query($conn,"
    SELECT b.*, l.nama_lapangan AS lapangan
    FROM booking b
    JOIN lapangan l ON b.lapangan_id = l.id
    ORDER BY b.id DESC
    LIMIT 5
");

/* ======================
    DATA GRAFIK (12 BULAN)
   ====================== */
$data_pendapatan = array_fill(1, 12, 0); 
$sql_grafik = mysqli_query($conn,"
    SELECT MONTH(tanggal) bulan, SUM(total_harga) total
    FROM booking
    WHERE status_bayar='sudah bayar' AND YEAR(tanggal) = '$tahun_ini'
    GROUP BY MONTH(tanggal)
");
while($row = mysqli_fetch_assoc($sql_grafik)) {
    $data_pendapatan[(int)$row['bulan']] = (int)$row['total'];
}
$bulan_labels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Dashboard Admin - GOAL FUTSAL</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; font-family: 'Segoe UI', sans-serif; display: flex; flex-direction: column; min-height: 100vh; }
        .main-content { flex: 1; }
        .card, .btn, .alert, .table, .badge { border-radius: 8px !important; }
        .bg-grad-blue { background: linear-gradient(45deg, #0d6efd, #0dcaf0); color: white; border: none; }
        .bg-grad-green { background: linear-gradient(45deg, #198754, #20c997); color: white; border: none; }
        .bg-grad-orange { background: linear-gradient(45deg, #fd7e14, #ffc107); color: white; border: none; }
        .stat-card i { font-size: 2.5rem; opacity: 0.3; }
        .today-booking { background-color: #fff9db !important; }
        footer { background: #ffffff; border-top: 1px solid #dee2e6; padding: 20px 0; margin-top: 40px; }
    </style>
</head>
<body>

<?php include "layout/navbar.php"; ?>

<div class="main-content">
    <div class="container mt-4">
        <div class="alert alert-white border shadow-sm d-flex align-items-center gap-3">
            <i class="bi bi-speedometer2 fs-3 text-primary"></i>
            <div>
                <h5 class="mb-0 fw-bold">Dashboard Utama</h5>
                <small class="text-muted">Halo <?= htmlspecialchars($nama) ?>, selamat bertugas kembali.</small>
            </div>
        </div>

        <div class="row g-4 mt-1">
            <div class="col-md-4">
                <div class="card shadow-sm bg-grad-blue stat-card">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small text-uppercase opacity-75">Total Booking</div>
                            <h2 class="fw-bold mb-0"><?= $total_booking['total'] ?></h2>
                        </div>
                        <i class="bi bi-calendar-check-fill"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm bg-grad-green stat-card">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small text-uppercase opacity-75">Total User</div>
                            <h2 class="fw-bold mb-0"><?= $total_user['total'] ?></h2>
                        </div>
                        <i class="bi bi-people-fill"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm bg-grad-orange stat-card">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small text-uppercase opacity-75">Total Lapangan</div>
                            <h2 class="fw-bold mb-0"><?= $total_lapangan['total'] ?></h2>
                        </div>
                        <i class="bi bi-dribbble"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-white fw-bold py-3">
                        <i class="bi bi-clock-history me-2 text-primary"></i>Transaksi Terbaru
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light text-muted small text-uppercase">
                                    <tr>
                                        <th class="ps-3">User</th>
                                        <th>Lapangan</th>
                                        <th>Waktu</th>
                                        <th>Status Booking</th> <th class="text-center">Pembayaran</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($b = mysqli_fetch_assoc($booking_terbaru)): ?>
                                    <tr class="<?= ($b['tanggal'] == $tgl_hari_ini) ? 'today-booking' : '' ?>">
                                        <td class="ps-3 fw-medium"><?= htmlspecialchars($b['nama_user']) ?></td>
                                        <td><?= htmlspecialchars($b['lapangan']) ?></td>
                                        <td>
                                            <small class="d-block fw-bold"><?= date('d M Y', strtotime($b['tanggal'])) ?></small>
                                            <small class="text-muted"><?= substr($b['jam_mulai'],0,5) ?>-<?= substr($b['jam_selesai'],0,5) ?></small>
                                        </td>
                                        <td>
                                            <?php 
                                                $sb_status = $b['status_booking'];
                                                $badge_color = ($sb_status == 'approve') ? 'success' : 'warning';
                                            ?>
                                            <span class="badge bg-<?= $badge_color ?> px-2 py-1">
                                                <i class="bi <?= ($sb_status == 'approve') ? 'bi-check-circle' : 'bi-hourglass-split' ?> me-1"></i>
                                                <?= strtoupper($sb_status) ?>
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <?php if($b['status_bayar'] == 'belum bayar'): ?>
                                                <a href="booking.php?id=<?= $b['id'] ?>" class="btn btn-sm btn-outline-warning fw-bold shadow-sm">
                                                    <i class="bi bi-cash-stack"></i> Bayar
                                                </a>
                                            <?php else: ?>
                                                <span class="text-success small fw-bold"><i class="bi bi-patch-check-fill"></i> LUNAS</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white fw-bold py-3 text-center">
                        <i class="bi bi-graph-up-arrow me-2 text-primary"></i>Laporan Pendapatan <?= $tahun_ini ?>
                    </div>
                    <div class="card-body">
                        <canvas id="chartPendapatan" height="300"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<footer>
    <div class="container text-center">
        <span class="text-muted">© <?= date('Y') ?> <strong>GOAL FUTSAL</strong>. Dashboard Admin v1.0</span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('chartPendapatan').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode($bulan_labels) ?>,
        datasets: [{
            label: 'Pendapatan (Rp)',
            data: <?= json_encode(array_values($data_pendapatan)) ?>,
            backgroundColor: 'rgba(13, 110, 253, 0.8)',
            borderColor: '#0d6efd',
            borderWidth: 1,
            borderRadius: 5,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, ticks: { callback: value => 'Rp ' + value.toLocaleString() } }
        }
    }
});
</script>

</body>
</html>