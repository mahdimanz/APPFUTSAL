<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Update status_booking menjadi approve dan status_bayar jadi sudah bayar
    $query = "UPDATE booking SET status_booking = 'approve', status_bayar = 'sudah bayar' WHERE id = '$id'";
    
    if (mysqli_query($conn, $query)) {
        header("Location: index.php?status=success");
    } else {
        header("Location: index.php?status=error");
    }
}
?>