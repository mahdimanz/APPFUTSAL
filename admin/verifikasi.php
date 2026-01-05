<?php
session_start();
include "../config/koneksi.php";

if ($_SESSION['user']['role']!='admin') {
    header("Location: ../auth/login.php");
    exit;
}

if (isset($_GET['lunas'])) {
    mysqli_query($conn,"
        UPDATE booking 
        SET status_bayar='Lunas' 
        WHERE id='".$_GET['lunas']."'
    ");
}

$q = mysqli_query($conn,"
SELECT b.*, u.nama, l.nama AS lapangan, l.foto
FROM booking b
JOIN users u ON b.user_id=u.id
JOIN lapangan l ON b.lapangan_id=l.id
WHERE b.status_bayar='Menunggu Verifikasi'
ORDER BY b.id DESC
");
?>
<!DOCTYPE html>
<html>
<head>
<title>Verifikasi Pembayaran</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
<h4>Verifikasi Pembayaran</h4>

<table class="table table-bordered bg-white">
<tr>
<th>User</th><th>Lapangan</th><th>Total</th><th>Bukti</th><th>Aksi</th>
</tr>

<?php while($d=mysqli_fetch_assoc($q)){ ?>
<tr>
<td><?= $d['nama'] ?></td>
<td><?= $d['lapangan'] ?></td>
<td>Rp <?= number_format($d['total_harga']) ?></td>
<td>
<a href="../uploads/bukti/<?= $d['bukti_bayar'] ?>" target="_blank">
Lihat Bukti
</a>
</td>
<td>
<a href="?lunas=<?= $d['id'] ?>" class="btn btn-success btn-sm">
✔ Konfirmasi
</a>
</td>
</tr>
<?php } ?>
</table>
</div>

</body>
</html>
