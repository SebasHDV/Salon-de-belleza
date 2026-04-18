<!-- Register View -->
<div class="row justify-content-center">
    <div class="col-lg-6 col-md-8">
        <div class="auth-card card shadow-lg border-0 rounded-4 overflow-hidden">
            <div class="auth-header text-center p-4">
                <div class="auth-icon mb-3">
                    <i class="bi bi-person-plus"></i>
                </div>
                <h2 class="fw-bold mb-1">Crear Cuenta</h2>
                <p class="text-muted mb-0">Regístrate y comienza a reservar tus citas</p>
            </div>
            
            <div class="card-body p-4">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?= sanitize($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?= BASE_URL ?>/auth/register" id="registerForm" novalidate>
                    <?= csrfField() ?>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nombre" class="form-label fw-semibold">
                                <i class="bi bi-person me-1"></i> Nombre
                            </label>
                            <input type="text" class="form-control form-control-lg rounded-3" id="nombre" name="nombre" 
                                   placeholder="Tu nombre" value="<?= sanitize($data['nombre']) ?>" required maxlength="60">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="apellido" class="form-label fw-semibold">
                                <i class="bi bi-person me-1"></i> Apellido
                            </label>
                            <input type="text" class="form-control form-control-lg rounded-3" id="apellido" name="apellido" 
                                   placeholder="Tu apellido" value="<?= sanitize($data['apellido']) ?>" required maxlength="60">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">
                            <i class="bi bi-envelope me-1"></i> Email
                        </label>
                        <input type="email" class="form-control form-control-lg rounded-3" id="email" name="email" 
                               placeholder="tu@email.com" value="<?= sanitize($data['email']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="telefono" class="form-label fw-semibold">
                            <i class="bi bi-telephone me-1"></i> Teléfono <span class="text-muted">(opcional)</span>
                        </label>
                        <input type="tel" class="form-control form-control-lg rounded-3" id="telefono" name="telefono" 
                               placeholder="(555) 123-4567" value="<?= sanitize($data['telefono']) ?>" maxlength="20">
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label fw-semibold">
                                <i class="bi bi-lock me-1"></i> Contraseña
                            </label>
                            <input type="password" class="form-control form-control-lg rounded-3" id="password" 
                                   name="password" placeholder="Mínimo 6 caracteres" required minlength="6">
                            <div class="form-text">Al menos 6 caracteres</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="password2" class="form-label fw-semibold">
                                <i class="bi bi-lock-fill me-1"></i> Confirmar
                            </label>
                            <input type="password" class="form-control form-control-lg rounded-3" id="password2" 
                                   name="password2" placeholder="Repite la contraseña" required>
                        </div>
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" id="terms" required>
                        <label class="form-check-label small" for="terms">
                            Acepto los <a href="#" class="text-decoration-none">Términos y Condiciones</a>
                        </label>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100 rounded-3 fw-semibold">
                        <i class="bi bi-person-plus me-2"></i> Crear Cuenta
                    </button>
                </form>

                <hr class="my-4">

                <p class="text-center mb-0">
                    ¿Ya tienes cuenta? 
                    <a href="<?= BASE_URL ?>/auth/login" class="fw-semibold text-decoration-none">
                        Inicia sesión
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>
