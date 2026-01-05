<?php
include "../config/koneksi.php";

$data = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) total FROM booking WHERE status='Pending'")
);

echo $data['total'];
