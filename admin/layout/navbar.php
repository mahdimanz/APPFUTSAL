<nav class="navbar navbar-expand-lg navbar-dark shadow-sm" style="background-color: #007bff; padding: 12px 0;">
    <div class="container-fluid px-5">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="dashboard.php">
            <span class="me-2" style="font-size: 1.2em;">⚽</span> GOAL FUTSAL | Admin
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbarContent" aria-controls="adminNavbarContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="adminNavbarContent">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 gap-3">
                <li class="nav-item">
                    <a class="nav-link text-white d-flex align-items-center" href="dashboard.php">
                        <span class="me-2">📊</span> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white d-flex align-items-center" href="booking.php">
                        <span class="me-2">📅</span> Booking
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white d-flex align-items-center" href="lapangan.php">
                        <span class="me-2">🏟️</span> Lapangan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white d-flex align-items-center" href="users.php">
                        <span class="me-2">👥</span> Users
                    </a>
                </li>
                <li class="nav-item ms-lg-3">
                    <a class="nav-link text-white d-flex align-items-center" href="../auth/logout.php" onclick="return confirm('Apakah Anda yakin ingin keluar?')">
                        <span class="me-2">🚪</span> Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<style>
    /* CSS Tambahan agar tampilan lebih manis */
    .nav-link {
        font-weight: 500;
        transition: all 0.3s ease;
        border-radius: 8px;
    }
    
    .nav-link:hover {
        background-color: rgba(255, 255, 255, 0.2);
        color: #fff !important;
    }

    .navbar-brand:hover {
        opacity: 0.9;
    }
</style>