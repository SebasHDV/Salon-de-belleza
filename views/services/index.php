<!-- Services Public Listing -->
<div class="page-header text-center mb-5">
    <h1 class="display-5 fw-bold gradient-text">✂️ Nuestros Servicios</h1>
    <p class="lead text-muted">Descubre todos los servicios profesionales que tenemos para ti</p>
</div>

<?php if (empty($services)): ?>
    <div class="text-center py-5">
        <i class="bi bi-scissors display-1 text-muted"></i>
        <h3 class="mt-3 text-muted">No hay servicios disponibles</h3>
        <p class="text-muted">Próximamente agregaremos nuevos servicios.</p>
    </div>
<?php else: ?>
    <div class="row g-4">
        <?php foreach ($services as $index => $service): ?>
            <div class="col-lg-4 col-md-6">
                <div class="card service-card h-100 border-0 shadow-sm rounded-4 overflow-hidden animate-fade-in" 
                     style="animation-delay: <?= $index * 0.1 ?>s">
                    <div class="service-card-header">
                        <div class="service-icon">
                            <?php
                            $icons = ['✂️', '🎨', '💅', '💆', '💄', '🪒', '👑', '🧔'];
                            echo $icons[$index % count($icons)];
                            ?>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <h3 class="card-title fw-bold h5"><?= sanitize($service['nombre']) ?></h3>
                        <p class="card-text text-muted small"><?= sanitize($service['descripcion']) ?></p>
                        
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div>
                                <span class="service-price"><?= formatPrice($service['precio']) ?></span>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-light text-dark rounded-pill">
                                    <i class="bi bi-clock me-1"></i><?= $service['duracion'] ?> min
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-0 p-4 pt-0">
                        <?php if (isAuthenticated()): ?>
                            <a href="<?= BASE_URL ?>/appointments/create" class="btn btn-primary w-100 rounded-3">
                                <i class="bi bi-calendar-plus me-1"></i> Reservar
                            </a>
                        <?php else: ?>
                            <a href="<?= BASE_URL ?>/auth/login" class="btn btn-outline-primary w-100 rounded-3">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Inicia sesión para reservar
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Call to Action -->
    <div class="text-center mt-5 py-5">
        <div class="cta-section rounded-4 p-5">
            <h2 class="fw-bold mb-3">¿Lista para verse increíble?</h2>
            <p class="text-muted mb-4">Reserva tu cita ahora y disfruta de nuestros servicios profesionales</p>
            <?php if (isAuthenticated()): ?>
                <a href="<?= BASE_URL ?>/appointments/create" class="btn btn-primary btn-lg rounded-pill px-5">
                    <i class="bi bi-calendar-plus me-2"></i> Reservar Cita
                </a>
            <?php else: ?>
                <a href="<?= BASE_URL ?>/auth/register" class="btn btn-primary btn-lg rounded-pill px-5 me-2">
                    <i class="bi bi-person-plus me-2"></i> Crear Cuenta
                </a>
                <a href="<?= BASE_URL ?>/auth/login" class="btn btn-outline-primary btn-lg rounded-pill px-5">
                    Iniciar Sesión
                </a>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>
