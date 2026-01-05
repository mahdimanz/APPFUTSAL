<?php
session_start();
include "../config/koneksi.php";

$tgl1 = $_GET['tgl1'] ?? '';
$tgl2 = $_GET['tgl2'] ?? '';

$where = "";
if($tgl1 && $tgl2){
    $where = "WHERE tanggal BETWEEN '$tgl1' AND '$tgl2'";
}

$q = mysqli_query($conn,"
SELECT b.*, u.nama, l.nama AS lapangan
FROM booking b
JOIN users u ON b.user_id=u.id
JOIN lapangan l ON b.lapangan_id=l.id
$where
ORDER BY b.id DESC
");
?>
<!DOCTYPE html>
<html>
<head>
<title>Laporan Booking</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
<h4>📄 Laporan Booking</h4>

<form class="row g-2 mb-3">
<div class="col-md-3">
<input type="date" name="tgl1" class="form-control" required>
</div>
<div class="col-md-3">
<input type="date" name="tgl2" class="form-control" required>
</div>
<div class="col-md-6">
<button class="btn btn-primary">Filter</button>
<a href="laporan_pdf.php?tgl1=<?= $tgl1 ?>&tgl2=<?= $tgl2 ?>" class="btn btn-danger">Export PDF</a>
</div>
</form>

<table class="table table-bordered bg-white">
<tr>
<th>User</th><th>Lapangan</th><th>Tanggal</th><th>Total</th>
</tr>
<?php while($d=mysqli_fetch_assoc($q)){ ?>
<tr>
<td><?= $d['nama'] ?></td>
<td><?= $d['lapangan'] ?></td>
<td><?= $d['tanggal'] ?></td>
<td>Rp <?= number_format($d['total_harga']) ?></td>
</tr>
<?php } ?>
</table>
</div>
</body>
</html>
