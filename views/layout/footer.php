        </div>
    </main>

    <!-- Footer -->
    <footer class="site-footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4 mb-md-0">
                    <h5 class="footer-brand">
                        <span class="me-2">✂️</span> <?= APP_NAME ?>
                    </h5>
                    <p class="text-muted small">
                        Tu salón de belleza de confianza. Reserva fácilmente tus citas y disfruta de los mejores servicios profesionales.
                    </p>
                </div>
                <div class="col-md-4 mb-4 mb-md-0">
                    <h6 class="text-uppercase fw-bold mb-3">Horario de Atención</h6>
                    <ul class="list-unstyled text-muted small">
                        <li class="mb-1"><i class="bi bi-clock me-2"></i> Lunes a Viernes: 9:00 AM - 7:00 PM</li>
                        <li class="mb-1"><i class="bi bi-clock me-2"></i> Sábados: 9:00 AM - 5:00 PM</li>
                        <li><i class="bi bi-clock me-2"></i> Domingos: Cerrado</li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h6 class="text-uppercase fw-bold mb-3">Contacto</h6>
                    <ul class="list-unstyled text-muted small">
                        <li class="mb-1"><i class="bi bi-telephone me-2"></i> (555) 123-4567</li>
                        <li class="mb-1"><i class="bi bi-envelope me-2"></i> info@appsalon.com</li>
                        <li><i class="bi bi-geo-alt me-2"></i> Av. Principal #123, Centro</li>
                    </ul>
                    <div class="mt-3">
                        <a href="#" class="social-icon"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="social-icon"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="social-icon"><i class="bi bi-twitter-x"></i></a>
                    </div>
                </div>
            </div>
            <hr class="mt-4 mb-3 border-secondary">
            <div class="text-center text-muted small">
                <p class="mb-0">&copy; <?= date('Y') ?> <?= APP_NAME ?> v<?= APP_VERSION ?>. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="<?= BASE_URL ?>/js/app.js"></script>
    
    <?php if (isset($extraJs)): ?>
        <?= $extraJs ?>
    <?php endif; ?>
</body>
</html>
