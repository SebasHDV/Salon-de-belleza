<!-- My Appointments View -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="fw-bold h3"><i class="bi bi-calendar-check me-2"></i>Mis Citas</h1>
        <p class="text-muted mb-0">Gestiona todas tus citas reservadas</p>
    </div>
    <a href="<?= BASE_URL ?>/appointments/create" class="btn btn-primary rounded-3">
        <i class="bi bi-calendar-plus me-1"></i> Nueva Cita
    </a>
</div>

<?php if (empty($appointments)): ?>
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body text-center py-5">
            <i class="bi bi-calendar-x display-1 text-muted"></i>
            <h3 class="mt-3 text-muted">No tienes citas</h3>
            <p class="text-muted">Reserva tu primera cita y disfruta de nuestros servicios.</p>
            <a href="<?= BASE_URL ?>/appointments/create" class="btn btn-primary rounded-3">
                <i class="bi bi-calendar-plus me-1"></i> Reservar Cita
            </a>
        </div>
    </div>
<?php else: ?>
    <div class="row g-4">
        <?php foreach ($appointments as $appointment): ?>
            <div class="col-lg-6">
                <div class="card appointment-card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                    <div class="card-header d-flex justify-content-between align-items-center p-3 
                                <?= $appointment['estado'] === 'cancelada' ? 'bg-light' : 'bg-white' ?>">
                        <div>
                            <span class="badge bg-secondary me-1">#<?= $appointment['id'] ?></span>
                            <?= getStatusBadge($appointment['estado']) ?>
                        </div>
                        <span class="fw-bold text-primary fs-5"><?= formatPrice($appointment['total']) ?></span>
                    </div>
                    
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="appointment-date-icon me-3">
                                <div class="date-month"><?= strtoupper(date('M', strtotime($appointment['fecha']))) ?></div>
                                <div class="date-day"><?= date('d', strtotime($appointment['fecha'])) ?></div>
                            </div>
                            <div>
                                <div class="fw-semibold"><?= formatDate($appointment['fecha']) ?></div>
                                <div class="text-muted"><i class="bi bi-clock me-1"></i><?= formatTime($appointment['hora']) ?></div>
                            </div>
                        </div>

                        <!-- Servicios -->
                        <div class="mb-3">
                            <h6 class="text-muted small text-uppercase fw-bold mb-2">Servicios</h6>
                            <div class="d-flex flex-wrap gap-1">
                                <?php foreach ($appointment['servicios'] as $servicio): ?>
                                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill">
                                        <?= sanitize($servicio['nombre']) ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        
                        <?php if ($appointment['notas']): ?>
                            <div class="mb-3">
                                <small class="text-muted"><i class="bi bi-chat-text me-1"></i> <?= sanitize($appointment['notas']) ?></small>
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php if (!in_array($appointment['estado'], ['completada', 'cancelada'])): ?>
                        <div class="card-footer bg-transparent border-0 p-3 pt-0">
                            <div class="d-flex gap-2">
                                <a href="<?= BASE_URL ?>/appointments/edit?id=<?= $appointment['id'] ?>" 
                                   class="btn btn-outline-primary btn-sm rounded-3 flex-grow-1">
                                    <i class="bi bi-pencil me-1"></i> Editar
                                </a>
                                <form method="POST" action="<?= BASE_URL ?>/appointments/cancel" class="flex-grow-1"
                                      onsubmit="return confirm('¿Estás seguro de cancelar esta cita?')">
                                    <?= csrfField() ?>
                                    <input type="hidden" name="id" value="<?= $appointment['id'] ?>">
                                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-3 w-100">
                                        <i class="bi bi-x-circle me-1"></i> Cancelar
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Paginación -->
    <div class="mt-4">
        <?= renderPagination($pagination, BASE_URL . '/appointments?') ?>
    </div>
<?php endif; ?>
