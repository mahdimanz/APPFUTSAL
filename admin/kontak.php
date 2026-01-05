<?php

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak Kami - GOAL Bookings</title>
    
    <style>
        /* Variabel Warna (Diambil dari desain index.php modern) */
        :root {
            --primary-color: #007bff;     /* Biru Primer */
            --accent-color: #00bcd4;      /* Cyan/Turquoise untuk Aksen */
            --light-bg: #f8f9fa;          /* Background sangat terang */
            --dark-text: #343a40;         /* Teks gelap */
            --shadow-light: 0 6px 18px rgba(0, 0, 0, 0.08); /* Bayangan halus */
            --shadow-hover: 0 10px 20px rgba(0, 0, 0, 0.15); 
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--light-bg);
            color: var(--dark-text);
            margin: 0;
            padding: 0;
        }

        /* --- HEADER & FOOTER (Dipertahankan dari desain modern index.php) --- */
        .header { 
            background-color: var(--dark-text); color: white; padding: 15px 5%; 
            display: flex; justify-content: space-between; align-items: center; 
        }
        .logo { font-weight: 700; font-size: 1.6em; text-decoration: none; color: white;}
        .nav-link { color: white; text-decoration: none; margin-left: 20px; }
        .btn-auth { 
            background-color: var(--accent-color); color: white; padding: 8px 15px; 
            border: none; border-radius: 5px; cursor: pointer; text-decoration: none; 
            transition: background-color 0.3s;
        }
        .btn-auth:hover { background-color: #0097a7; }
        
        footer { 
            background-color: var(--dark-text); color: white; text-align: center; 
            padding: 25px 0; margin-top: 50px; font-size: 0.9em; 
        }
        
        /* --- Hero/Banner Kontak --- */
        .contact-hero {
            background-color: var(--primary-color);
            color: white;
            padding: 80px 20px 40px;
            text-align: center;
            margin-bottom: 40px;
        }
        .contact-hero h1 {
            font-size: 2.8em;
            margin-bottom: 5px;
            font-weight: 700;
        }
        .contact-hero p {
            font-size: 1.1em;
            opacity: 0.9;
        }

        /* --- CONTACT CONTAINER & BOXES --- */
        .contact-container {
            max-width: 1100px;
            margin: -80px auto 50px; /* Diangkat ke atas hero untuk efek modern */
            padding: 20px;
            display: flex;
            gap: 40px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .contact-info, .contact-form-wrapper {
            flex: 1;
            min-width: 300px;
            padding: 40px; /* Padding lebih besar */
            border-radius: 12px; /* Lebih membulat */
            background-color: white;
            box-shadow: var(--shadow-light); /* Bayangan modern */
            transition: box-shadow 0.3s;
        }
        .contact-info:hover, .contact-form-wrapper:hover {
            box-shadow: var(--shadow-hover);
        }

        .contact-info h2, .contact-form-wrapper h2 {
            color: var(--primary-color);
            border-bottom: 1px solid #ddd; /* Garis pemisah lebih halus */
            padding-bottom: 15px;
            margin-bottom: 30px;
            font-weight: 600;
        }

        /* Contact Details Styling (Ikon & Teks) */
        .contact-detail {
            margin-bottom: 25px;
            display: flex;
            align-items: center; /* Ikon dan teks sejajar di tengah */
            border-left: 3px solid var(--accent-color); /* Garis aksen vertikal */
            padding-left: 15px;
        }
        
        .contact-detail i {
            font-size: 1.6em; /* Ikon lebih besar */
            color: var(--primary-color);
            margin-right: 15px;
            background-color: var(--light-bg);
            border-radius: 50%;
            padding: 10px;
        }
        .contact-detail strong {
            color: var(--dark-text);
            font-weight: 600;
            display: block;
        }
        .contact-detail div {
            line-height: 1.4;
        }

        /* Styling Form */
        .form-group { margin-bottom: 25px; }
        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: var(--dark-text);
            font-size: 0.95em;
        }
        .form-group input, .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px; /* Lebih membulat */
            background-color: var(--light-bg);
        }
        .form-group input:focus, .form-group textarea:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 0 3px rgba(0, 188, 212, 0.2); /* Bayangan fokus yang lembut */
        }
        .submit-btn {
            background-color: var(--primary-color);
            color: white;
            padding: 14px 30px; 
            border-radius: 8px;
            font-size: 1.05em;
        }

        /* Map Section */
        .map-section {
            padding: 0 5%;
            margin-top: 50px;
            text-align: center;
        }
        .map-embed {
            height: 400px;
            border-radius: 12px;
            box-shadow: var(--shadow-light); 
        }

        /* Font Awesome CDN (Diperlukan untuk ikon) */
        @import url('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css');
    </style>
</head>
<body>

    <header class="header">
        <a href="/APPFUTSAL/index.php" class="logo">⚽ GOAL FUTSAL</a>
        <nav>
            <a href="/APPFUTSAL/index.php" class="nav-link">Beranda</a>
            <a href="user/dashboard.php" class="nav-link">Dashboard</a>
        </nav>
        <a href="auth/login.php" class="btn-auth">Daftar / Masuk</a>
    </header>
    
    <section class="contact-hero">
        <h1>Hubungi Kami</h1>
        <p>Kami siap membantu Anda kapan saja. Sampaikan pertanyaan Anda melalui formulir atau kontak langsung.</p>
    </section>

    <div class="contact-container">
        
        <div class="contact-form-wrapper">
            <h2>Kirim Pesan Cepat</h2>
            
            <form action="kirim_pesan.php" method="POST"> 
                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" required placeholder="Nama Anda">
                </div>
                
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required placeholder="email@contoh.com">
                </div>
                
                <div class="form-group">
                    <label for="subjek">Subjek Pesan</label>
                    <input type="text" id="subjek" name="subjek" required placeholder="Tanyakan jadwal, harga, dll.">
                </div>
                
                <div class="form-group">
                    <label for="pesan">Isi Pesan</label>
                    <textarea id="pesan" name="pesan" rows="5" required placeholder="Detail pesan Anda..."></textarea>
                </div>
                
                <button type="submit" class="submit-btn">Kirim Pesan</button>
            </form>
        </div>
        
        <div class="contact-info">
            <h2>Informasi Kontak Resmi</h2>
            <p style="margin-bottom: 30px;">Layanan pelanggan kami tersedia setiap hari untuk menjawab kebutuhan booking Anda.</p>

            <div class="contact-detail">
                <i class="fas fa-map-marker-alt"></i>
                <div>
                    <strong>Alamat Lapangan Utama</strong>
                    <br>Jl. Futsal Mania No. 10, Jakarta Selatan, 12345
                </div>
            </div>

            <div class="contact-detail">
                <i class="fab fa-whatsapp"></i>
                <div>
                    <strong>WhatsApp & Hotline Booking</strong>
                    <br>+62 812-3456-7890 (Layanan Cepat)
                </div>
            </div>

            <div class="contact-detail">
                <i class="fas fa-envelope"></i>
                <div>
                    <strong>Email Dukungan</strong>
                    <br>support@goalfutsal.com
                </div>
            </div>
            
            <div class="contact-detail">
                <i class="fas fa-clock"></i>
                <div>
                    <strong>Jam Operasional</strong>
                    <br>Setiap Hari: 08:00 - 24:00 WIB
                </div>
            </div>
        </div>

    </div>
    
    <section class="map-section">
        <h2>Lokasi Lapangan Kami</h2>
        <div class="map-embed">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.082710186716!2d106.82470007421396!3d-6.25732959373516!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNsKwMTUnMjYuNCJTIDEwNsKwNDknMjUuOCJF!5e0!3m2!1sid!2sid!4v1628173456789!5m2!1sid!2sid" 
                width="100%" 
                height="100%" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </section>

    <footer>
        <p>© 2025 GOAL FUTSAL. Dikelola oleh APPFUTSAL.</p>
    </footer>

</body>
</html>