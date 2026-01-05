<?php
require('../fpdf/fpdf.php');
include "../config/koneksi.php";

$id = $_GET['id'];

$q = mysqli_query($conn,"
SELECT b.*, u.nama AS user, l.nama AS lapangan
FROM booking b
JOIN users u ON b.user_id=u.id
JOIN lapangan l ON b.lapangan_id=l.id
WHERE b.id='$id'
");

$d = mysqli_fetch_assoc($q);
define('FPDF_FONTPATH', __DIR__.'/../fpdf/font/');


$pdf = new FPDF();
$pdf->AddPage();

/* JUDUL */
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'INVOICE BOOKING FUTSAL',0,1,'C');

$pdf->Ln(5);
$pdf->SetFont('Arial','',12);

$pdf->Cell(50,8,'Nama User',0,0);
$pdf->Cell(5,8,':',0,0);
$pdf->Cell(0,8,$d['user'],0,1);

$pdf->Cell(50,8,'Lapangan',0,0);
$pdf->Cell(5,8,':',0,0);
$pdf->Cell(0,8,$d['lapangan'],0,1);

$pdf->Cell(50,8,'Tanggal',0,0);
$pdf->Cell(5,8,':',0,0);
$pdf->Cell(0,8,$d['tanggal'],0,1);

$pdf->Cell(50,8,'Jam',0,0);
$pdf->Cell(5,8,':',0,0);
$pdf->Cell(0,8,$d['jam_mulai'].' - '.$d['jam_selesai'],0,1);

$pdf->Cell(50,8,'Total Bayar',0,0);
$pdf->Cell(5,8,':',0,0);
$pdf->Cell(0,8,'Rp '.number_format($d['total_harga']),0,1);

$pdf->Ln(10);
$pdf->Cell(0,8,'Status Booking: '.$d['status'],0,1);
$pdf->Cell(0,8,'Status Pembayaran: '.$d['status_bayar'],0,1);

$pdf->Output();
