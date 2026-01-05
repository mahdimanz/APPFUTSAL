<footer class="bg-dark text-white pt-4 pb-2 mt-5">
    <div class="container">
        <div class="row align-items-center">
            
            <div class="col-md-4 text-center text-md-start mb-3 mb-md-0">
                <h6 class="text-uppercase fw-bold text-primary mb-2">Goal Futsal</h6>
                <p class="small text-secondary mb-0" style="font-size: 0.75rem;">
                    Penyedia layanan penyewaan lapangan futsal terbaik dengan proses booking cepat dan mudah.
                </p>
            </div>

            <div class="col-md-5 text-center mb-3 mb-md-0">
                <div class="d-inline-block text-start small text-secondary" style="font-size: 0.8rem;">
                    <span class="me-3"><i class="bi bi-geo-alt-fill text-primary me-1"></i> Tangerang</span>
                    <span class="me-3"><i class="bi bi-telephone-fill text-primary me-1"></i> +62 812 3456</span>
                    <span><i class="bi bi-instagram text-primary me-1"></i> @goalfutsal</span>
                </div>
            </div>

            <div class="col-md-3 text-center text-md-end">
                <a href="#" class="text-white me-3"><i class="bi bi-facebook"></i></a>
                <a href="#" class="text-white me-3"><i class="bi bi-instagram"></i></a>
                <a href="#" class="text-white"><i class="bi bi-whatsapp"></i></a>
            </div>

        </div>

        <hr class="my-3 border-secondary" style="opacity: 0.2;">

        <div class="row">
            <div class="col-12 text-center">
                <p class="text-secondary mb-2" style="font-size: 0.7rem; letter-spacing: 1px;">
                    Copyright &copy; <?= date('Y'); ?> <strong>GOAL FUTSAL</strong>. All Rights Reserved. 
                    <span class="d-none d-md-inline">|</span> 
                    Developed by <span class="text-white">FutsalAPP</span>
                </p>
            </div>
        </div>
    </div>
</footer>

<style>
    /* CSS agar footer menempel di bawah halaman */
    body {
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }
    footer {
        margin-top: auto;
        border-top: 3px solid #0d6efd; /* Garis aksen tipis di atas footer */
    }
    footer i {
        transition: 0.3s;
    }
    footer a:hover i {
        color: #0d6efd;
        transform: translateY(-2px);
    }
</style>