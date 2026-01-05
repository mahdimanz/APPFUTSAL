<?php
require('../fpdf/fpdf.php');
include "../config/koneksi.php";

/* ======================
   VALIDASI ID
====================== */
if (!isset($_GET['id'])) {
    die("ID booking tidak ditemukan");
}

$id = $_GET['id'];

/* ======================
   QUERY DATA BOOKING
====================== */
$q = mysqli_query($conn,"
    SELECT 
        b.*,
        u.nama AS nama_user,
        l.nama AS nama_lapangan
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
====================== */
$pdf = new FPDF();
$pdf->AddPage();

$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'INVOICE BOOKING FUTSAL',0,1,'C');

$pdf->Ln(5);
$pdf->SetFont('Arial','',12);

$pdf->Cell(50,8,'Nama User',0,0);
$pdf->Cell(5,8,':',0,0);
$pdf->Cell(0,8,$d['nama_user'],0,1);

$pdf->Cell(50,8,'Lapangan',0,0);
$pdf->Cell(5,8,':',0,0);
$pdf->Cell(0,8,$d['nama_lapangan'],0,1);

$pdf->Cell(50,8,'Tanggal',0,0);
$pdf->Cell(5,8,':',0,0);
$pdf->Cell(0,8,$d['tanggal'],0,1);

$pdf->Cell(50,8,'Jam',0,0);
$pdf->Cell(5,8,':',0,0);
$pdf->Cell(0,8,$d['jam_mulai'].' - '.$d['jam_selesai'],0,1);

$pdf->Cell(50,8,'Total Bayar',0,0);
$pdf->Cell(5,8,':',0,0);
$pdf->Cell(0,8,'Rp '.number_format($d['total_harga'],0,',','.'),0,1);

$pdf->Ln(8);
$pdf->Cell(0,8,'Status Booking: '.$d['status'],0,1);
$pdf->Cell(0,8,'Status Pembayaran: '.$d['status_bayar'],0,1);

$pdf->Output();
