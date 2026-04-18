<!-- Login View -->
<div class="row justify-content-center">
    <div class="col-lg-5 col-md-7">
        <div class="auth-card card shadow-lg border-0 rounded-4 overflow-hidden">
            <div class="auth-header text-center p-4">
                <div class="auth-icon mb-3">
                    <i class="bi bi-person-circle"></i>
                </div>
                <h2 class="fw-bold mb-1">Bienvenido de vuelta</h2>
                <p class="text-muted mb-0">Inicia sesión en tu cuenta</p>
            </div>
            
            <div class="card-body p-4">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <ul class="mb-0 list-unstyled">
                            <?php foreach ($errors as $error): ?>
                                <li><?= sanitize($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?= BASE_URL ?>/auth/login" id="loginForm" novalidate>
                    <?= csrfField() ?>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">
                            <i class="bi bi-envelope me-1"></i> Email
                        </label>
                        <input type="email" class="form-control form-control-lg rounded-3" id="email" name="email" 
                               placeholder="tu@email.com" value="<?= sanitize($_POST['email'] ?? '') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">
                            <i class="bi bi-lock me-1"></i> Contraseña
                        </label>
                        <div class="input-group">
                            <input type="password" class="form-control form-control-lg rounded-start-3" id="password" 
                                   name="password" placeholder="Tu contraseña" required>
                            <button class="btn btn-outline-secondary rounded-end-3" type="button" id="togglePassword">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="remember">
                            <label class="form-check-label small" for="remember">Recordarme</label>
                        </div>
                        <a href="<?= BASE_URL ?>/auth/forgotPassword" class="small text-decoration-none">
                            ¿Olvidaste tu contraseña?
                        </a>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100 rounded-3 fw-semibold">
                        <i class="bi bi-box-arrow-in-right me-2"></i> Iniciar Sesión
                    </button>
                </form>

                <hr class="my-4">

                <p class="text-center mb-0">
                    ¿No tienes cuenta? 
                    <a href="<?= BASE_URL ?>/auth/register" class="fw-semibold text-decoration-none">
                        Crear cuenta gratis
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('togglePassword')?.addEventListener('click', function() {
    const pwd = document.getElementById('password');
    const icon = this.querySelector('i');
    if (pwd.type === 'password') {
        pwd.type = 'text';
        icon.classList.replace('bi-eye', 'bi-eye-slash');
    } else {
        pwd.type = 'password';
        icon.classList.replace('bi-eye-slash', 'bi-eye');
    }
});
</script>
