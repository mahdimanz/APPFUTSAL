<?php
session_start();
include "../config/koneksi.php";

// Proteksi Admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

/* =====================
    LOGIKA PROSES (AKSI)
===================== */

// 1. Aksi Hapus
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM booking WHERE id=$id");
    header("Location: booking.php?pesan=dihapus");
    exit;
}

// 2. Aksi Approve Cepat
if (isset($_GET['approve_cepat'])) {
    $id = $_GET['approve_cepat'];
    mysqli_query($conn, "UPDATE booking SET status_booking='approve', status_bayar='sudah bayar' WHERE id=$id");
    header("Location: booking.php?pesan=berhasil");
    exit;
}

// 3. Aksi Update via Modal Pop-up
if (isset($_POST['update_booking'])) {
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $stts_booking = mysqli_real_escape_string($conn, $_POST['status_booking']); 
    $stts_bayar = mysqli_real_escape_string($conn, $_POST['status_bayar']); 
    
    $sql = "UPDATE booking SET 
            status_booking='$stts_booking',
            status_bayar='$stts_bayar'
            WHERE id=$id";
            
    mysqli_query($conn, $sql);
    header("Location: booking.php?pesan=berhasil");
    exit;
}

/* =====================
    QUERY DATA (Menambahkan l.foto untuk gambar lapangan)
===================== */
$q = mysqli_query($conn, "
    SELECT b.*, l.nama_lapangan AS nama_lapangan, l.foto AS foto_lapangan
    FROM booking b
    JOIN lapangan l ON b.lapangan_id = l.id
    ORDER BY b.id DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin - Manajemen Booking</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; display: flex; flex-direction: column; min-height: 100vh; }
        .content { flex: 1; }
        .card { border-radius: 15px; border: none; }
        .table thead { background-color: #0d6efd; color: white; vertical-align: middle; }
        .img-table { width: 60px; height: 40px; object-fit: cover; border-radius: 4px; border: 1px solid #ddd; }
        .img-bukti { width: 50px; height: 35px; object-fit: cover; border-radius: 4px; cursor: pointer; transition: 0.3s; border: 1px solid #0d6efd; }
        .img-bukti:hover { transform: scale(1.2); z-index: 10; position: relative; }
        footer { background: #fff; border-top: 1px solid #dee2e6; padding: 20px 0; }
    </style>
</head>
<body>

<?php include "layout/navbar.php"; ?>

<div class="content">
    <div class="container-fluid px-4 mt-5 mb-5">
        <div class="card shadow">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold text-primary"><i class="bi bi-calendar-check me-2"></i>Data Booking Lapangan</h5>
            </div>
            <div class="card-body">
                
                <?php if(isset($_GET['pesan'])): ?>
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        <?php 
                            if($_GET['pesan'] == 'dihapus') echo "Data berhasil dihapus!";
                            else echo "Perubahan berhasil disimpan!";
                        ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-primary text-center">
                            <tr>
                                <th>ID</th>
                                <th>Pelanggan</th>
                                <th>Lapangan</th>
                                <th>Jadwal</th>
                                <th>Status Booking</th>
                                <th>Status Bayar</th>
                                <th>Bukti Bayar</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($d = mysqli_fetch_assoc($q)): ?>
                            <tr>
                                <td class="text-center">#<?= $d['id'] ?></td>
                                <td><strong><?= htmlspecialchars($d['nama_user']) ?></strong></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="../uploads/lapangan/<?= $d['foto_lapangan'] ?>" class="img-table me-2" onerror="this.src='https://placehold.co/60x40?text=No+Img'">
                                        <span class="small fw-bold"><?= htmlspecialchars($d['nama_lapangan']) ?></span>
                                    </div>
                                </td>
                                <td>
                                    <div class="small fw-bold text-primary"><?= date('d/m/Y', strtotime($d['tanggal'])) ?></div>
                                    <small class="text-muted"><?= substr($d['jam_mulai'],0,5) ?> - <?= substr($d['jam_selesai'],0,5) ?></small>
                                </td>
                                <td class="text-center">
                                    <?php 
                                        $bg_book = ($d['status_booking'] == 'approve') ? 'bg-success' : (($d['status_booking'] == 'selesai') ? 'bg-info' : 'bg-warning text-dark');
                                    ?>
                                    <span class="badge <?= $bg_book ?> w-100">
                                        <?= strtoupper($d['status_booking']) ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="badge <?= $d['status_bayar'] == 'sudah bayar' ? 'bg-primary' : 'bg-danger' ?> w-100">
                                        <?= strtoupper($d['status_bayar']) ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <?php if(!empty($d['bukti_bayar'])): ?>
                                        <a href="../uploads/bukti/<?= $d['bukti_bayar'] ?>" target="_blank">
                                            <img src="../uploads/pembayaran/<?= $d['bukti_bayar'] ?>" class="img-bukti shadow-sm" title="Klik untuk memperbesar">
                                        </a>
                                    <?php else: ?>
                                        <small class="text-muted italic">Kosong</small>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group shadow-sm">
                                        <?php if($d['status_booking'] == 'belum approve' && !empty($d['bukti_bayar'])): ?>
                                        <a href="booking.php?approve_cepat=<?= $d['id'] ?>" 
                                           class="btn btn-sm btn-success" title="Approve Sekarang"
                                           onclick="return confirm('Konfirmasi pembayaran ini?')">
                                            <i class="bi bi-check-lg"></i>
                                        </a>
                                        <?php endif; ?>

                                        <button class="btn btn-sm btn-outline-primary" 
                                                onclick='bukaModalEdit(<?= json_encode($d) ?>)'>
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <a href="javascript:void(0)" 
                                           onclick="konfirmasiHapus(<?= $d['id'] ?>)" 
                                           class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="" method="POST" class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold">Update Status Pesanan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <input type="hidden" name="id" id="edit-id">
                <div class="mb-3">
                    <label class="form-label fw-bold">Status Pesanan</label>
                    <select name="status_booking" id="edit-status-booking" class="form-select border-primary">
                        <option value="belum approve">Belum Approve</option>
                        <option value="approve">Approve</option>
                        <option value="selesai">Selesai</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Status Pembayaran</label>
                    <select name="status_bayar" id="edit-status-bayar" class="form-select border-primary">
                        <option value="belum bayar">Belum Bayar</option>
                        <option value="sudah bayar">Sudah Bayar</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer bg-light border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" name="update_booking" class="btn btn-primary px-4">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<footer>
    <div class="container text-center">
        <span class="text-muted">© <?= date('Y') ?> <strong>GOAL FUTSAL</strong>. Dashboard Admin v1.0</span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function bukaModalEdit(data) {
    document.getElementById('edit-id').value = data.id;
    document.getElementById('edit-status-booking').value = data.status_booking;
    document.getElementById('edit-status-bayar').value = data.status_bayar;
    var myModal = new bootstrap.Modal(document.getElementById('modalEdit'));
    myModal.show();
}
function konfirmasiHapus(id) {
    if (confirm("Apakah Anda yakin ingin menghapus data booking ini secara permanen?")) {
        window.location.href = "booking.php?hapus=" + id;
    }
}
</script>

</body>
</html>