<?php
require('../fpdf/fpdf.php');
include "../config/koneksi.php";

/* ======================
    VALIDASI ID
====================== */
if (!isset($_GET['id'])) {
    die("ID booking tidak ditemukan");
}

$id = mysqli_real_escape_string($conn, $_GET['id']);

/* ======================
    QUERY DATA BOOKING
====================== */
$q = mysqli_query($conn,"
    SELECT 
        b.*,
        u.nama AS nama_user,
        l.nama_lapangan AS nama_lapangan
    FROM booking b
    JOIN users u ON b.user_id = u.id
    JOIN lapangan l ON b.lapangan_id = l.id
    WHERE b.id = '$id'
");

if (!$q) {
    die("Query error: " . mysqli_error($conn));
}

$d = mysqli_fetch_assoc($q);

if (!$d) {
    die("Data booking tidak ditemukan");
}

/* ======================
    GENERATE PDF
===================== */
$pdf = new FPDF('P','mm','A5'); // Ukuran A5 agar lebih pas untuk invoice
$pdf->AddPage();

// Header
$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,10,'GOAL FUTSAL INVOICE',0,1,'C');
$pdf->SetFont('Arial','',10);
$pdf->Cell(0,5,'ID Booking: #'.$d['id'],0,1,'C');
$pdf->Ln(10);

// Garis Pemisah
$pdf->Line(10, 35, 138, 35);

$pdf->SetFont('Arial','',11);

$pdf->Cell(40,8,'Nama Pelanggan',0,0);
$pdf->Cell(5,8,':',0,0);
$pdf->Cell(0,8, $d['nama_user'],0,1);

$pdf->Cell(40,8,'Lapangan',0,0);
$pdf->Cell(5,8,':',0,0);
$pdf->Cell(0,8, $d['nama_lapangan'],0,1);

$pdf->Cell(40,8,'Tanggal Main',0,0);
$pdf->Cell(5,8,':',0,0);
$pdf->Cell(0,8, date('d/m/Y', strtotime($d['tanggal'])),0,1);

$pdf->Cell(40,8,'Jam Jadwal',0,0);
$pdf->Cell(5,8,':',0,0);
$pdf->Cell(0,8, substr($d['jam_mulai'],0,5).' - '.substr($d['jam_selesai'],0,5),0,1);

$pdf->Cell(40,8,'Total Harga',0,0);
$pdf->Cell(5,8,':',0,0);
$pdf->SetFont('Arial','B',11);
$pdf->Cell(0,8,'Rp '.number_format($d['total_harga'],0,',','.'),0,1);

$pdf->Ln(5);
$pdf->Line(10, 85, 138, 85);
$pdf->Ln(5);

$pdf->SetFont('Arial','I',10);
$pdf->Cell(40,8,'Status Booking',0,0);
$pdf->Cell(5,8,':',0,0);
$pdf->Cell(0,8, strtoupper($d['status_booking']),0,1);

$pdf->Cell(40,8,'Status Bayar',0,0);
$pdf->Cell(5,8,':',0,0);
$pdf->Cell(0,8, strtoupper($d['status_bayar']),0,1);

$pdf->Ln(10);
$pdf->SetFont('Arial','',9);
$pdf->Cell(0,5,'* Harap tunjukkan invoice ini kepada admin saat tiba di lokasi.',0,1,'C');
$pdf->Cell(0,5,'Terima kasih telah berolahraga!',0,1,'C');

$pdf->Output('I', 'Invoice-'.$d['id'].'.pdf');