    <!-- Footer -->
    <footer class="bg-primary text-white mt-5 py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="d-flex align-items-center mb-3">
                        <img src="<?php echo BASE_URL; ?>assets/images/logo-stikom.png" alt="Logo STIKOM Bali" height="50" class="me-3">
                        <div>
                            <h5 class="mb-1"><?php echo APP_NAME; ?></h5>
                            <p class="text-white-50 mb-0"><?php echo INSTITUTION; ?></p>
                        </div>
                    </div>
                    <p class="small">
                        Sistem informasi untuk memudahkan pemesanan dan pengelolaan fasilitas kampus secara online.
                    </p>
                </div>
                <div class="col-md-3">
                    <h6>Menu</h6>
                    <ul class="list-unstyled">
                        <li><a href="<?php echo BASE_URL; ?>index.php" class="text-white text-decoration-none">Beranda</a></li>
                        <li><a href="<?php echo BASE_URL; ?>fasilitas.php" class="text-white text-decoration-none">Fasilitas</a></li>
                        <?php if (is_logged_in()): ?>
                        <li><a href="<?php echo BASE_URL; ?>booking_form.php" class="text-white text-decoration-none">Booking</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h6>Kontak</h6>
                    <ul class="list-unstyled text-white-50 small">
                        <li><i class="bi bi-geo-alt"></i> Jl. Raya Puputan, Denpasar</li>
                        <li><i class="bi bi-telephone"></i> (0361) 123456</li>
                        <li><i class="bi bi-envelope"></i> info@stikom-bali.ac.id</li>
                    </ul>
                </div>
            </div>
            <hr class="bg-white">
            <div class="text-center">
                <small>&copy; <?php echo date('Y'); ?> <?php echo INSTITUTION; ?>. All rights reserved.</small>
            </div>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo BASE_URL; ?>assets/js/script.js"></script>
</body>
</html>

