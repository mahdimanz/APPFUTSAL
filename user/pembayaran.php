<?php
session_start();
include "../config/koneksi.php";

// Proteksi User
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Pastikan ID ada di URL
if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$id_booking = $_GET['id'];
$query = mysqli_query($conn, "SELECT b.*, l.nama_lapangan FROM booking b JOIN lapangan l ON b.lapangan_id = l.id WHERE b.id = '$id_booking'");
$data = mysqli_fetch_assoc($query);

// Proses Upload (Semua logika harus di dalam blok IF ini)
if (isset($_POST['upload'])) {
    
    // 1. Cek apakah file dipilih
    if (!isset($_FILES['bukti_bayar']) || $_FILES['bukti_bayar']['error'] == 4) {
        echo "<script>alert('Silakan pilih file terlebih dahulu!'); window.location='pembayaran.php?id=$id_booking';</script>";
        exit;
    }

    $file_name = $_FILES['bukti_bayar']['name'];
    $file_tmp  = $_FILES['bukti_bayar']['tmp_name'];
    $file_size = $_FILES['bukti_bayar']['size'];
    
    // 2. Ambil ekstensi file
    $ekstensi = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    $nama_baru = "BUKTI-" . $id_booking . "-" . time() . "." . $ekstensi;
    
    // 3. Tentukan folder tujuan
    $folder_tujuan = '../uploads/pembayaran/';
    
    // 4. Validasi Ekstensi (Keamanan tambahan)
    $ekstensi_boleh = ['jpg', 'jpeg', 'png'];
    if (!in_array($ekstensi, $ekstensi_boleh)) {
        echo "<script>alert('Hanya boleh file gambar (JPG, PNG)!'); window.location='pembayaran.php?id=$id_booking';</script>";
        exit;
    }

    // 5. Validasi ukuran (maks 2MB)
    if ($file_size > 2000000) {
        echo "<script>alert('Ukuran file terlalu besar! Maksimal 2MB'); window.location='pembayaran.php?id=$id_booking';</script>";
        exit;
    }

    // 6. Pindahkan file
    if (move_uploaded_file($file_tmp, $folder_tujuan . $nama_baru)) {
        // Update database
        $sql = "UPDATE booking SET 
                bukti_bayar = '$nama_baru', 
                status_bayar = 'sudah bayar' 
                WHERE id = '$id_booking'";
        
        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Bukti pembayaran berhasil diupload!'); window.location='dashboard.php';</script>";
            exit;
        } else {
            echo "Error Database: " . mysqli_error($conn);
        }
    } else {
        echo "Gagal memindahkan file ke $folder_tujuan. Pastikan folder tersebut ada dan bisa ditulis (Permission 777).";
    }
} // <--- SEKARANG KURUNG TUTUP DI SINI (Setelah semua proses selesai)
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Pembayaran - GOAL FUTSAL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white py-3">
                        <h5 class="mb-0">Upload Bukti Bayar #<?= $data['id'] ?></h5>
                    </div>
                    <div class="card-body p-4">
                        <table class="table table-sm mb-4">
                            <tr><td>Lapangan</td><td>: <strong><?= $data['nama_lapangan'] ?></strong></td></tr>
                            <tr><td>Total Bayar</td><td>: <strong>Rp <?= number_format($data['total_harga']) ?></strong></td></tr>
                        </table>

                        <form action="" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Pilih Foto Bukti Transfer</label>
                                <input type="file" name="bukti_bayar" class="form-control" accept="image/*" required>
                                <div class="form-text text-danger">* Format: JPG/PNG, Maksimal 2MB</div>
                            </div>
                            <div class="d-grid gap-2">
                                <button type="submit" name="upload" class="btn btn-primary">Kirim Bukti Pembayaran</button>
                                <a href="dashboard.php" class="btn btn-light">Batal</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>