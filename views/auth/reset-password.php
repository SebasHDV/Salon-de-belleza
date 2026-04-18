<!-- Reset Password View -->
<div class="row justify-content-center">
    <div class="col-lg-5 col-md-7">
        <div class="auth-card card shadow-lg border-0 rounded-4 overflow-hidden">
            <div class="auth-header text-center p-4">
                <div class="auth-icon mb-3">
                    <i class="bi bi-shield-lock"></i>
                </div>
                <h2 class="fw-bold mb-1">Nueva Contraseña</h2>
                <p class="text-muted mb-0">Ingresa tu nueva contraseña</p>
            </div>
            
            <div class="card-body p-4">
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

                <form method="POST" action="<?= BASE_URL ?>/auth/resetPassword" novalidate>
                    <?= csrfField() ?>
                    <input type="hidden" name="token" value="<?= sanitize($token) ?>">

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">
                            <i class="bi bi-lock me-1"></i> Nueva Contraseña
                        </label>
                        <input type="password" class="form-control form-control-lg rounded-3" id="password" 
                               name="password" placeholder="Mínimo 6 caracteres" required minlength="6">
                    </div>

                    <div class="mb-4">
                        <label for="password2" class="form-label fw-semibold">
                            <i class="bi bi-lock-fill me-1"></i> Confirmar Contraseña
                        </label>
                        <input type="password" class="form-control form-control-lg rounded-3" id="password2" 
                               name="password2" placeholder="Repite la contraseña" required>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100 rounded-3 fw-semibold">
                        <i class="bi bi-check-lg me-2"></i> Actualizar Contraseña
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
