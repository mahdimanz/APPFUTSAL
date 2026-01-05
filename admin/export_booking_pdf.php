<?php
require_once __DIR__.'/../fpdf/fpdf.php';
require_once __DIR__.'/../config/koneksi.php';

$dari   = $_GET['dari'];
$sampai = $_GET['sampai'];

$q = mysqli_query($conn,"
    SELECT b.*, u.nama AS user, l.nama AS lapangan
    FROM booking b
    JOIN users u ON b.user_id=u.id
    JOIN lapangan l ON b.lapangan_id=l.id
    WHERE b.tanggal BETWEEN '$dari' AND '$sampai'
      AND b.status_bayar='Lunas'
");

$pdf = new FPDF('L');
$pdf->AddPage();

$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,10,'LAPORAN BOOKING FUTSAL',0,1,'C');

$pdf->SetFont('Arial','',10);
$pdf->Cell(0,8,"Periode: $dari s/d $sampai",0,1,'C');
$pdf->Ln(5);

$pdf->SetFont('Arial','B',10);
$pdf->Cell(40,8,'Tanggal',1);
$pdf->Cell(50,8,'User',1);
$pdf->Cell(50,8,'Lapangan',1);
$pdf->Cell(50,8,'Jam',1);
$pdf->Cell(40,8,'Total',1);
$pdf->Ln();

$total = 0;
$pdf->SetFont('Arial','',10);

while($d=mysqli_fetch_assoc($q)){
    $pdf->Cell(40,8,$d['tanggal'],1);
    $pdf->Cell(50,8,$d['user'],1);
    $pdf->Cell(50,8,$d['lapangan'],1);
    $pdf->Cell(50,8,$d['jam_mulai'].'-'.$d['jam_selesai'],1);
    $pdf->Cell(40,8,'Rp '.number_format($d['total_harga']),1);
    $pdf->Ln();
    $total += $d['total_harga'];
}

$pdf->SetFont('Arial','B',11);
$pdf->Cell(190,10,'TOTAL',1);
$pdf->Cell(40,10,'Rp '.number_format($total),1);

$pdf->Output();
