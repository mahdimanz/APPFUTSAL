<?php
// 1. Koneksi Database
include "config/koneksi.php"; 

// 2. Ambil Data Lapangan dari Database
$today = date('Y-m-d');
$query_lapangan = mysqli_query($conn, "SELECT * FROM lapangan");

// Penentuan jam operasional
$jam_op_mulai = 8;
$jam_op_selesai = 23;

/**
 * Fungsi diperbaiki: Menyesuaikan nama kolom 'status_booking'
 * dan nilai ENUM ('approve', 'belum approve', 'selesai')
 */
function getTerisi($conn, $id_lapangan, $tanggal) {
    $list_jam = [];
    // Perbaikan: Ganti 'status' menjadi 'status_booking' & sesuaikan nilai ENUM-nya
    $q = mysqli_query($conn, "SELECT jam_mulai, jam_selesai FROM booking 
                              WHERE lapangan_id = '$id_lapangan' 
                              AND tanggal = '$tanggal' 
                              AND status_booking IN ('approve', 'belum approve', 'selesai')");
    
    if($q) {
        while($row = mysqli_fetch_assoc($q)) {
            $start = (int)substr($row['jam_mulai'], 0, 2);
            $end = (int)substr($row['jam_selesai'], 0, 2);
            
            for ($i = $start; $i < $end; $i++) {
                $list_jam[] = sprintf("%02d:00", $i);
            }
        }
    }
    return array_unique($list_jam); 
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GOAL Bookings - Futsal Booking Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root { 
            --primary-color: #0d6efd; 
            --accent-color: #00bcd4; 
            --light-bg: #f4f7f6; 
            --dark-text: #2d3436; 
            --shadow-light: 0 10px 25px rgba(0, 0, 0, 0.05); 
        }
        
        body { font-family: 'Segoe UI', Roboto, sans-serif; margin: 0; background-color: var(--light-bg); color: var(--dark-text); }
        
        /* Navbar */
        .header { background-color: var(--primary-color); color: white; padding: 15px 8%; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 1000; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .logo { font-weight: 800; font-size: 1.4em; text-decoration: none; color: white; letter-spacing: 1px; }
        .nav-right { display: flex; align-items: center; gap: 20px; }
        .nav-link { color: rgba(255,255,255,0.9); text-decoration: none; font-weight: 500; font-size: 0.95rem; }
        .btn-auth { background-color: white; color: var(--primary-color); padding: 8px 22px; border-radius: 8px; text-decoration: none; font-weight: bold; transition: 0.3s; }
        .btn-auth:hover { background-color: #f8f9fa; transform: translateY(-2px); }

        /* Hero */
        .hero { 
            background: linear-gradient(rgba(13, 110, 253, 0.8), rgba(13, 110, 253, 0.8)), url('https://images.unsplash.com/photo-1574629810360-7efbbe195018?auto=format&fit=crop&q=80&w=1200'); 
            background-size: cover; background-position: center; padding: 100px 20px; text-align: center; color: white; 
        }
        .hero h1 { font-size: 3rem; font-weight: 800; margin-bottom: 10px; }
        .hero p { font-size: 1.1rem; opacity: 0.9; }

        /* Lapangan Section */
        .lapangan-section { padding: 60px 8%; text-align: center; }
        .section-title { font-weight: 800; margin-bottom: 40px; position: relative; display: inline-block; }
        .section-title::after { content: ''; width: 50%; height: 4px; background: var(--primary-color); position: absolute; bottom: -10px; left: 25%; border-radius: 2px; }
        
        .lapangan-container { display: flex; flex-wrap: wrap; gap: 30px; justify-content: center; }
        
        /* Card */
        .lapangan-card { 
            background: white; border-radius: 15px; width: 340px; overflow: hidden; 
            box-shadow: var(--shadow-light); transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); 
            cursor: pointer; position: relative;
        }
        .lapangan-card:hover { transform: translateY(-12px); box-shadow: 0 20px 35px rgba(0,0,0,0.1); }
        
        .lapangan-header { position: relative; height: 200px; }
        .lapangan-image { width: 100%; height: 100%; object-fit: cover; }
        
        .status-badge { 
            position: absolute; top: 15px; right: 15px; padding: 6px 14px; 
            border-radius: 8px; font-weight: 800; color: white; font-size: 0.7rem; text-transform: uppercase; 
        }
        .status-penuh { background-color: #ea868f; color: #000; }
        .status-tersedia { background-color: #198754; }

        .lapangan-body { padding: 25px; text-align: left; }
        .lapangan-body h3 { margin: 0; font-size: 1.4em; font-weight: 700; color: var(--dark-text); }
        .harga-info { font-size: 1.1rem; color: #198754; font-weight: 700; margin: 10px 0 20px 0; display: block; }
        
        /* Grid Jam */
        .jadwal-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; margin-top: 12px; }
        .slot { 
            padding: 8px 0; border-radius: 6px; font-size: 0.75rem; 
            text-align: center; font-weight: 700; transition: 0.2s;
        }
        .slot.penuh { background-color: #f8d7da; color: #842029; border: 1px solid #f5c2c7; } 
        .slot.kosong { background-color: #e7f1ff; color: #0d6efd; border: 1px solid #cfe2ff; } 
        
        .booking-button { 
            width: 100%; padding: 14px; background-color: var(--primary-color); 
            color: white; border: none; border-radius: 10px; font-weight: 800; 
            cursor: pointer; margin-top: 25px; transition: 0.3s; text-transform: uppercase; letter-spacing: 1px;
        }
        .booking-button:hover { background-color: #0b5ed7; box-shadow: 0 5px 15px rgba(13, 110, 253, 0.3); }

        footer { background:#2d3436; color:rgba(255,255,255,0.7); padding:40px; text-align:center; font-size: 0.9rem; }
    </style>
</head>
<body>

    <header class="header">
        <a href="index.php" class="logo">⚽ GOAL FUTSAL</a>
        <div class="nav-right">
            <a href="index.php" class="nav-link">Beranda</a>
            <a href="user/kontak.php" class="nav-link">Kontak</a>
            <a href="auth/login.php" class="btn-auth shadow-sm">MASUK | DAFTAR</a>
        </div>
    </header>

    <section class="hero">
        <h1>MAINKAN SEKARANG!</h1>
        <p>Sistem booking futsal termudah, tercepat, dan transparan.</p>
    </section>

    <section class="lapangan-section">
        <h2 class="section-title">Ketersediaan Hari Ini</h2>
        <div class="lapangan-container">
            
            <?php while($lap = mysqli_fetch_assoc($query_lapangan)): 
                $id_lapangan = $lap['id'];
                $booked_hours = getTerisi($conn, $id_lapangan, $today);
                $is_full = count($booked_hours) >= ($jam_op_selesai - $jam_op_mulai);
            ?>
            
            <div class="lapangan-card" onclick="location.href='auth/login.php'">
                <div class="lapangan-header">
                    <img src="uploads/lapangan/<?= $lap['foto'] ?>" 
                         onerror="this.src='https://images.unsplash.com/photo-1529900748604-07564a03e7a6?w=400'" 
                         class="lapangan-image">
                    
                    <div class="status-badge <?= $is_full ? 'status-penuh' : 'status-tersedia' ?>">
                        <i class="bi bi-circle-fill me-1" style="font-size: 0.5rem;"></i>
                        <?= $is_full ? 'Penuh' : 'Tersedia' ?>
                    </div>
                </div>
                
                <div class="lapangan-body">
                    <h3><?= htmlspecialchars($lap['nama_lapangan']) ?></h3>
                    <span class="harga-info">Rp <?= number_format($lap['harga_per_jam'], 0, ',', '.') ?> <small class="text-muted fw-normal">/ jam</small></span>
                    
                    <div class="d-flex align-items-center mb-2">
                        <i class="bi bi-clock-history me-2 text-primary"></i>
                        <small class="fw-bold text-muted">Jadwal Hari Ini (8:00 - 23:00):</small>
                    </div>

                    <div class="jadwal-grid">
                        <?php 
                        for($h = $jam_op_mulai; $h < $jam_op_selesai; $h++): 
                            $time_check = sprintf("%02d:00", $h);
                            $status_slot = in_array($time_check, $booked_hours) ? 'penuh' : 'kosong';
                        ?>
                            <div class="slot <?= $status_slot ?>">
                                <?= $time_check ?>
                            </div>
                        <?php endfor; ?>
                    </div>
                    
                    <button class="booking-button">
                        <i class="bi bi-calendar-check me-2"></i> Pesan Sekarang
                    </button>
                </div>
            </div>
            <?php endwhile; ?>

        </div>
    </section>

    <?php include "./admin/layout/footer.php"; ?>
    
</body>
</html>