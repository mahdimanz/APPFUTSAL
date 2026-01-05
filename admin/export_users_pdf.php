<?php
require('../fpdf/fpdf.php');
include "../config/koneksi.php";

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'LAPORAN DATA USER',0,1,'C');
$pdf->Ln(5);

$pdf->SetFont('Arial','B',11);
$pdf->Cell(10,8,'No',1);
$pdf->Cell(60,8,'Nama',1);
$pdf->Cell(70,8,'Email',1);
$pdf->Cell(30,8,'Role',1);
$pdf->Ln();

$pdf->SetFont('Arial','',10);
$q = mysqli_query($conn,"SELECT * FROM users ORDER BY id DESC");
$no = 1;
while($u=mysqli_fetch_assoc($q)){
    $pdf->Cell(10,8,$no++,1);
    $pdf->Cell(60,8,$u['nama'],1);
    $pdf->Cell(70,8,$u['email'],1);
    $pdf->Cell(30,8,$u['role'],1);
    $pdf->Ln();
}

$pdf->Output();
