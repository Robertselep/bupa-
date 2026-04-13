<?php
// includes/footer.php
?>
    </main>
    
    <!-- Footer -->
    <footer class="text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5><i class="fas fa-futbol text-warning"></i> Burneh Putra FC</h5>
                    <p class="text-white-50">Mencetak generasi pemain sepakbola berprestasi dan berkarakter.</p>
                </div>
                <div class="col-md-3">
                    <h6>Menu</h6>
                    <ul class="list-unstyled">
                        <li><a href="index.php" class="text-white-50 text-decoration-none">Beranda</a></li>
                        <li><a href="form-pendaftaran.php" class="text-white-50 text-decoration-none">Pendaftaran</a></li>
                        <li><a href="user-profil.php" class="text-white-50 text-decoration-none">Profil</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h6>Ikuti Kami</h6>
                    <div class="social-links">
                        <a href="https://www.instagram.com/burnehputra.fc?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==" class="text-white me-2" target="_blank"><i class="fab fa-instagram fa-lg"></i></a>
                        <a href="https://wa.me/6289525651721" class="text-white me-2" target="_blank"><i class="fab fa-whatsapp fa-lg"></i></a>
                    </div>
                </div>
            </div>
            <hr class="bg-white opacity-25">
            <div class="text-center text-white-50">
                <small>&copy; <?php echo date('Y'); ?> Burneh Putra FC. All rights reserved.</small>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script>
        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            document.querySelectorAll('.alert').forEach(function(alert) {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(function() {
                    if (alert.parentNode) {
                        alert.remove();
                    }
                }, 500);
            });
        }, 5000);

        // Add active class to current nav item
        document.addEventListener('DOMContentLoaded', function() {
            const currentPage = window.location.pathname.split('/').pop();
            document.querySelectorAll('.navbar-nav .nav-link').forEach(link => {
                const linkPage = link.getAttribute('href');
                if (linkPage === currentPage) {
                    link.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>