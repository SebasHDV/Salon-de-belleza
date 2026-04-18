<!-- Forgot Password View -->
<div class="row justify-content-center">
    <div class="col-lg-5 col-md-7">
        <div class="auth-card card shadow-lg border-0 rounded-4 overflow-hidden">
            <div class="auth-header text-center p-4">
                <div class="auth-icon mb-3">
                    <i class="bi bi-key"></i>
                </div>
                <h2 class="fw-bold mb-1">Recuperar Contraseña</h2>
                <p class="text-muted mb-0">Ingresa tu email y te enviaremos un enlace para restablecer tu contraseña</p>
            </div>
            
            <div class="card-body p-4">
                <?php if (isset($success) && $success): ?>
                    <div class="alert alert-success d-flex align-items-center">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        <div>
                            Si el email existe en nuestro sistema, recibirás un enlace para restablecer tu contraseña.
                            <br><small class="text-muted">(En entorno local, revisa el archivo logs/emails.log)</small>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <ul class="mb-0 list-unstyled">
                            <?php foreach ($errors as $error): ?>
                                <li><?= sanitize($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?= BASE_URL ?>/auth/forgotPassword" novalidate>
                    <?= csrfField() ?>

                    <div class="mb-4">
                        <label for="email" class="form-label fw-semibold">
                            <i class="bi bi-envelope me-1"></i> Email registrado
                        </label>
                        <input type="email" class="form-control form-control-lg rounded-3" id="email" name="email" 
                               placeholder="tu@email.com" required>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100 rounded-3 fw-semibold">
                        <i class="bi bi-send me-2"></i> Enviar Enlace
                    </button>
                </form>

                <hr class="my-4">

                <p class="text-center mb-0">
                    <a href="<?= BASE_URL ?>/auth/login" class="text-decoration-none">
                        <i class="bi bi-arrow-left me-1"></i> Volver al login
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>
