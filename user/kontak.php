<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak & Profil - GOAL FUTSAL</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #007bff;
            --dark-bg: #343a40;
            --light-bg: #f4f6f9;
        }

        body { background-color: var(--light-bg); font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        
        /* Navbar */
        .navbar { background-color: var(--dark-bg); }
        
        /* Profile Card */
        .info-card { border: none; border-radius: 15px; background: #fff; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .icon-box { 
            width: 45px; height: 45px; 
            background: #e7f1ff; color: var(--primary-color); 
            display: flex; align-items: center; justify-content: center; 
            border-radius: 10px; font-size: 1.2rem;
        }

        /* Map Placeholder */
        .map-container {
            width: 100%; height: 250px;
            background: #eee; border-radius: 10px;
            overflow: hidden;
        }

        /* Facility Badge */
        .facility-badge {
            background: #f8f9fa; border: 1px solid #dee2e6;
            padding: 8px 15px; border-radius: 50px;
            font-size: 0.9rem; display: inline-block; margin: 5px;
        }

        .btn-send { background-color: var(--primary-color); border: none; padding: 12px; border-radius: 8px; font-weight: 600; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="../index.php">⚽ GOAL FUTSAL</a>
        <div class="ms-auto">
            <a href="../index.php" class="btn btn-outline-light btn-sm">Kembali ke Beranda</a>
        </div>
    </div>
</nav>

<div class="container my-5">
    <div class="row g-4">
        
        <div class="col-lg-7">
            <div class="card info-card p-4 h-100">
                <h2 class="fw-bold mb-4">Profil Goal Futsal Center</h2>
                
                <p class="text-muted mb-4">
                    Goal Futsal adalah pusat olahraga futsal premium yang berdedikasi untuk memberikan pengalaman bermain terbaik bagi komunitas sepak bola. Dengan standar internasional dan fasilitas modern, kami menjadi pilihan utama bagi pemain amatir maupun profesional.
                </p>

                <div class="row g-4 mb-4">
                    <div class="col-md-6 d-flex align-items-start gap-3">
                        <div class="icon-box"><i class="bi bi-geo-alt"></i></div>
                        <div>
                            <h6 class="fw-bold mb-1">Lokasi</h6>
                            <small class="text-muted">Jl. Olahraga No. 123, Jakarta Selatan, Indonesia</small>
                        </div>
                    </div>
                    <div class="col-md-6 d-flex align-items-start gap-3">
                        <div class="icon-box"><i class="bi bi-clock"></i></div>
                        <div>
                            <h6 class="fw-bold mb-1">Jam Operasional</h6>
                            <small class="text-muted">Setiap Hari: 08:00 - 24:00 WIB</small>
                        </div>
                    </div>
                    <div class="col-md-6 d-flex align-items-start gap-3">
                        <div class="icon-box"><i class="bi bi-whatsapp"></i></div>
                        <div>
                            <h6 class="fw-bold mb-1">WhatsApp Admin</h6>
                            <small class="text-muted">+62 812-3456-7890</small>
                        </div>
                    </div>
                    <div class="col-md-6 d-flex align-items-start gap-3">
                        <div class="icon-box"><i class="bi bi-envelope"></i></div>
                        <div>
                            <h6 class="fw-bold mb-1">Email</h6>
                            <small class="text-muted">info@goalfutsal.com</small>
                        </div>
                    </div>
                </div>

                <h5 class="fw-bold mb-3">Fasilitas Unggulan</h5>
                <div class="mb-4">
                    <span class="facility-badge"><i class="bi bi-check2-circle text-success me-1"></i> Lapangan Sintetis FIFA</span>
                    <span class="facility-badge"><i class="bi bi-check2-circle text-success me-1"></i> Lapangan Vynil</span>
                    <span class="facility-badge"><i class="bi bi-check2-circle text-success me-1"></i> Ruang Ganti Ber-AC</span>
                    <span class="facility-badge"><i class="bi bi-check2-circle text-success me-1"></i> Kantin & Cafe</span>
                    <span class="facility-badge"><i class="bi bi-check2-circle text-success me-1"></i> Free Wi-Fi</span>
                    <span class="facility-badge"><i class="bi bi-check2-circle text-success me-1"></i> Parkir Luas</span>
                    <span class="facility-badge"><i class="bi bi-check2-circle text-success me-1"></i> Mushola</span>
                </div>

                <h5 class="fw-bold mb-3">Lokasi Maps</h5>
                <div class="map-container">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15863.648177579458!2d106.8202!3d-6.2115!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNsKwMTInNDEuNCJTIDEwNiw0OScxMi43IkU!5e0!3m2!1sid!2sid!4v1634567890123!5m2!1sid!2sid" 
                        width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card info-card p-4">
                <h3 class="fw-bold mb-3">Hubungi Admin</h3>
                <p class="text-muted small mb-4">Punya pertanyaan seputar booking atau kerjasama? Kirimkan pesan Anda melalui formulir di bawah ini.</p>

                <?php 
                // Simulasi pesan sukses setelah submit (PHP)
                if(isset($_POST['submit'])){
                    echo '<div class="alert alert-success">Pesan Anda berhasil dikirim! Admin akan segera membalas.</div>';
                }
                ?>

                <form action="" method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control bg-light border-0" placeholder="Masukkan nama Anda" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Alamat Email / No. WA</label>
                        <input type="text" name="kontak" class="form-control bg-light border-0" placeholder="Contoh: 0812..." required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Subjek</label>
                        <select name="subjek" class="form-select bg-light border-0">
                            <option value="Booking">Tanya Jadwal & Booking</option>
                            <option value="Kerjasama">Kerjasama / Turnamen</option>
                            <option value="Masalah">Kendala Pembayaran</option>
                            <option value="Saran">Saran & Kritik</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold small">Pesan</label>
                        <textarea name="pesan" class="form-control bg-light border-0" rows="5" placeholder="Tuliskan pesan Anda secara detail..." required></textarea>
                    </div>
                    <button type="submit" name="submit" class="btn btn-primary btn-send w-100 shadow-sm">
                        <i class="bi bi-send-fill me-2"></i> Kirim Pesan Sekarang
                    </button>
                </form>

                <hr class="my-4 text-muted">

                <div class="text-center">
                    <p class="small text-muted mb-2">Ikuti Media Sosial Kami</p>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="#" class="btn btn-sm btn-outline-dark rounded-circle"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="btn btn-sm btn-outline-dark rounded-circle"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="btn btn-sm btn-outline-dark rounded-circle"><i class="bi bi-tiktok"></i></a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<footer class="text-center py-4 text-muted">
    <small>&copy; <?= date('Y') ?> GOAL FUTSAL. All Rights Reserved.</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>