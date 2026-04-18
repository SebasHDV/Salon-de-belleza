<!-- Create Appointment View -->
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-primary text-white p-4">
                <h2 class="fw-bold mb-1 h4">
                    <i class="bi bi-calendar-plus me-2"></i> Reservar Nueva Cita
                </h2>
                <p class="mb-0 opacity-75">Selecciona fecha, hora y servicios para tu cita</p>
            </div>
            
            <div class="card-body p-4">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?= sanitize($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?= BASE_URL ?>/appointments/create" id="appointmentForm" novalidate>
                    <?= csrfField() ?>

                    <!-- Paso 1: Fecha y Hora -->
                    <div class="appointment-step mb-4">
                        <h5 class="fw-bold mb-3">
                            <span class="step-number">1</span> Fecha y Hora
                        </h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="fecha" class="form-label fw-semibold">
                                    <i class="bi bi-calendar3 me-1"></i> Fecha
                                </label>
                                <input type="date" class="form-control form-control-lg rounded-3" id="fecha" name="fecha" 
                                       value="<?= sanitize($data['fecha']) ?>" min="<?= date('Y-m-d') ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="hora" class="form-label fw-semibold">
                                    <i class="bi bi-clock me-1"></i> Hora
                                </label>
                                <select class="form-select form-select-lg rounded-3" id="hora" name="hora" required>
                                    <option value="">Selecciona primero una fecha</option>
                                </select>
                                <div id="horaLoading" class="text-muted small mt-1 d-none">
                                    <span class="spinner-border spinner-border-sm me-1"></span> Cargando horarios...
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Paso 2: Servicios -->
                    <div class="appointment-step mb-4">
                        <h5 class="fw-bold mb-3">
                            <span class="step-number">2</span> Selecciona Servicios
                        </h5>
                        <div class="row g-3" id="servicesList">
                            <?php foreach ($services as $service): ?>
                                <div class="col-md-6">
                                    <div class="form-check service-check-card p-3 rounded-3 border" 
                                         id="serviceCard_<?= $service['id'] ?>">
                                        <input class="form-check-input service-checkbox" type="checkbox" 
                                               name="servicios[]" value="<?= $service['id'] ?>"
                                               id="service_<?= $service['id'] ?>"
                                               data-precio="<?= $service['precio'] ?>"
                                               data-nombre="<?= sanitize($service['nombre']) ?>"
                                               <?= in_array($service['id'], $data['servicios']) ? 'checked' : '' ?>>
                                        <label class="form-check-label w-100 cursor-pointer" for="service_<?= $service['id'] ?>">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div>
                                                    <div class="fw-semibold"><?= sanitize($service['nombre']) ?></div>
                                                    <small class="text-muted"><?= $service['duracion'] ?> min</small>
                                                </div>
                                                <span class="badge bg-primary rounded-pill"><?= formatPrice($service['precio']) ?></span>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Paso 3: Notas y Resumen -->
                    <div class="appointment-step mb-4">
                        <h5 class="fw-bold mb-3">
                            <span class="step-number">3</span> Detalles Adicionales
                        </h5>
                        <div class="mb-3">
                            <label for="notas" class="form-label fw-semibold">
                                <i class="bi bi-chat-text me-1"></i> Notas (opcional)
                            </label>
                            <textarea class="form-control rounded-3" id="notas" name="notas" rows="2" 
                                      placeholder="Indicaciones especiales para tu cita..."><?= sanitize($data['notas']) ?></textarea>
                        </div>
                    </div>

                    <!-- Resumen -->
                    <div class="appointment-summary rounded-4 p-4 mb-4" id="appointmentSummary">
                        <h5 class="fw-bold mb-3"><i class="bi bi-receipt me-2"></i>Resumen de tu Cita</h5>
                        <div id="summaryContent">
                            <p class="text-muted mb-0">Selecciona servicios para ver el resumen</p>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold fs-5">Total:</span>
                            <span class="fw-bold fs-4 text-primary" id="totalPrice">$0.00</span>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-lg rounded-3 flex-grow-1" id="btnReservar">
                            <i class="bi bi-calendar-check me-2"></i> Confirmar Reserva
                        </button>
                        <a href="<?= BASE_URL ?>/appointments" class="btn btn-outline-secondary btn-lg rounded-3">
                            Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="<?= BASE_URL ?>/js/appointments.js"></script>
