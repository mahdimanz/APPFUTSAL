<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id   = $_SESSION['user']['id']; 
// Ambil nama user dari session untuk mengisi kolom nama_user di tabel booking
$nama_user = $_SESSION['user']['nama']; 

/* ============================================================
    LOGIKA SIMPAN DATA
   ============================================================ */
if (isset($_POST['booking'])) {
    $lapangan_id = $_POST['lapangan_id'];
    $tanggal     = $_POST['tanggal'];
    $mulai       = $_POST['mulai'];
    $selesai     = $_POST['selesai'];
    $total       = $_POST['total_harga'];

    // PERBAIKAN: Menambahkan 'nama_user' ke dalam field list dan values
    $query = "INSERT INTO booking 
              (user_id, nama_user, lapangan_id, tanggal, jam_mulai, jam_selesai, total_harga, status_booking, status_bayar) 
              VALUES 
              ('$user_id', '$nama_user', '$lapangan_id', '$tanggal', '$mulai', '$selesai', '$total', 'belum approve', 'belum bayar')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Booking berhasil dikirim! Menunggu persetujuan admin.'); location='dashboard.php';</script>";
        exit;
    } else {
        echo "<script>alert('Gagal: " . mysqli_error($conn) . "');</script>";
    }
}

// Ambil data lapangan
$lap = mysqli_query($conn, "SELECT * FROM lapangan");

/* Fungsi Cek Ketersediaan Jam */
function getBookedHours($conn, $lapangan_id, $tanggal) {
    $booked = [];
    $query = mysqli_query($conn, "SELECT jam_mulai, jam_selesai FROM booking 
                                  WHERE lapangan_id = '$lapangan_id' 
                                  AND tanggal = '$tanggal' 
                                  AND (status_booking = 'approve' OR status_booking = 'belum approve')");
    
    if($query) {
        while ($row = mysqli_fetch_assoc($query)) {
            $start = (int)substr($row['jam_mulai'], 0, 2);
            $end = (int)substr($row['jam_selesai'], 0, 2);
            for ($i = $start; $i < $end; $i++) {
                $booked[] = $i;
            }
        }
    }
    return $booked;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Booking - Goal Futsal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        .card, .btn, .form-select, .form-control, .alert, img { border-radius: 8px !important; }
        .bg-promo { background-color: #fff3cd; border: 1px solid #ffeeba; border-radius: 8px; }
        option:disabled { background-color: #f8d7da; color: #dc3545; }
        .navbar { border-radius: 0px 0px 15px 15px !important; }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary px-4 shadow-sm mb-4">
    <span class="navbar-brand fw-bold">⚽ BOOKING LAPANGAN</span>
    <a href="dashboard.php" class="btn btn-outline-light btn-sm fw-bold px-3">KEMBALI</a>
</nav>

<div class="container">
    <div class="row">
        <?php while($l = mysqli_fetch_assoc($lap)) : ?>
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <img src="../uploads/lapangan/<?= $l['foto'] ?>" class="card-img-top" style="height:180px;object-fit:cover">
                <div class="card-body">
                    <h5 class="fw-bold text-center mb-3 text-uppercase"><?= $l['nama_lapangan'] ?></h5>
                    
                    <div class="bg-promo p-2 text-center small mb-3">
                        <i class="bi bi-info-circle"></i> Pilih tanggal untuk cek jam kosong
                    </div>

                    <form method="post" action="">
                        <input type="hidden" name="lapangan_id" value="<?= $l['id'] ?>">
                        <input type="hidden" name="total_harga" class="totalInput">

                        <div class="mb-2">
                            <label class="small fw-bold text-muted">TANGGAL MAIN</label>
                            <input type="date" name="tanggal" class="form-control" 
                                   onchange="window.location.search = 'id=<?= $l['id'] ?>&tgl=' + this.value"
                                   value="<?= (isset($_GET['tgl']) && $_GET['id'] == $l['id']) ? $_GET['tgl'] : date('Y-m-d') ?>" required>
                        </div>
                        
                        <?php 
                        $current_tgl = (isset($_GET['tgl']) && $_GET['id'] == $l['id']) ? $_GET['tgl'] : date('Y-m-d');
                        $booked_list = getBookedHours($conn, $l['id'], $current_tgl);
                        ?>

                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="small fw-bold text-muted">JAM MULAI</label>
                                <select name="mulai" class="form-select" onchange="hitungTotal(this.form)" required>
                                    <option value="">Pilih</option>
                                    <?php for($h=8; $h<=22; $h++): 
                                        $jam = str_pad($h, 2, "0", STR_PAD_LEFT).":00";
                                        $is_booked = in_array($h, $booked_list);
                                    ?>
                                        <option value="<?= $jam ?>" <?= $is_booked ? 'disabled' : '' ?>>
                                            <?= $jam ?> <?= $is_booked ? '(Penuh)' : '' ?>
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="small fw-bold text-muted">JAM SELESAI</label>
                                <select name="selesai" class="form-select" onchange="hitungTotal(this.form)" required>
                                    <option value="">Pilih</option>
                                    <?php for($h=8; $h<=23; $h++): 
                                        $jam = str_pad($h, 2, "0", STR_PAD_LEFT).":00";
                                        $is_booked = in_array($h-1, $booked_list); 
                                    ?>
                                        <option value="<?= $jam ?>" <?= $is_booked ? 'disabled' : '' ?>>
                                            <?= $jam ?>
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>

                        <div class="p-3 bg-light text-center mb-3 border">
                            <small class="text-muted d-block text-uppercase" style="font-size: 10px;">Total Pembayaran</small>
                            <h3 class="fw-bold mb-0 text-primary totalText">Rp 0</h3>
                        </div>

                        <button name="booking" type="submit" class="btn btn-primary w-100 fw-bold py-2 shadow-sm">
                            KONFIRMASI BOOKING
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<script>
function hitungTotal(form) {
    let mulai = form.mulai.value;
    let selesai = form.selesai.value;

    if (mulai && selesai) {
        let hMulai = parseInt(mulai.split(':')[0]);
        let hSelesai = parseInt(selesai.split(':')[0]);
        let durasi = hSelesai - hMulai;

        if (durasi > 0) {
            // Contoh perhitungan: Rp 20.000 per jam
            let total = durasi * 20000; 
            form.querySelector('.totalText').innerText = "Rp " + total.toLocaleString('id-ID');
            form.querySelector('.totalInput').value = total;
        } else {
            form.querySelector('.totalText').innerHTML = "<span class='text-danger fs-6'>Jam Tidak Valid</span>";
            form.querySelector('.totalInput').value = 0;
        }
    }
}
</script>
</body>
</html>