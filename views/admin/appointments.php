<!-- Admin Appointments Management -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="fw-bold h3"><i class="bi bi-calendar3 me-2"></i>Gestión de Citas</h1>
        <p class="text-muted mb-0">Administra todas las citas del salón</p>
    </div>
</div>

<!-- Filtros -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-3">
        <form method="GET" action="<?= BASE_URL ?>/admin/appointments" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Fecha</label>
                <input type="date" class="form-control rounded-3" name="fecha" 
                       value="<?= sanitize($filters['fecha'] ?? '') ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Estado</label>
                <select class="form-select rounded-3" name="estado">
                    <option value="">Todos</option>
                    <option value="pendiente" <?= ($filters['estado'] ?? '') === 'pendiente' ? 'selected' : '' ?>>Pendiente</option>
                    <option value="confirmada" <?= ($filters['estado'] ?? '') === 'confirmada' ? 'selected' : '' ?>>Confirmada</option>
                    <option value="completada" <?= ($filters['estado'] ?? '') === 'completada' ? 'selected' : '' ?>>Completada</option>
                    <option value="cancelada" <?= ($filters['estado'] ?? '') === 'cancelada' ? 'selected' : '' ?>>Cancelada</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Desde</label>
                <input type="date" class="form-control rounded-3" name="fecha_desde" 
                       value="<?= sanitize($filters['fecha_desde'] ?? '') ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Hasta</label>
                <input type="date" class="form-control rounded-3" name="fecha_hasta" 
                       value="<?= sanitize($filters['fecha_hasta'] ?? '') ?>">
            </div>
            <div class="col-md-3">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary rounded-3 flex-grow-1">
                        <i class="bi bi-funnel me-1"></i> Filtrar
                    </button>
                    <a href="<?= BASE_URL ?>/admin/appointments" class="btn btn-outline-secondary rounded-3">
                        <i class="bi bi-x-lg"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Tabla de citas -->
<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Cliente</th>
                    <th>Fecha</th>
                    <th>Hora</th>
                    <th>Servicios</th>
                    <th>Total</th>
                    <th>Estado</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($appointments)): ?>
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="bi bi-calendar-x display-4"></i>
                            <p class="mt-2">No se encontraron citas con estos filtros</p>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($appointments as $appointment): ?>
                        <tr>
                            <td><span class="badge bg-secondary">#<?= $appointment['id'] ?></span></td>
                            <td>
                                <div class="fw-semibold"><?= sanitize($appointment['usuario_nombre'] . ' ' . $appointment['usuario_apellido']) ?></div>
                                <small class="text-muted"><?= sanitize($appointment['usuario_email']) ?></small>
                            </td>
                            <td><?= formatDate($appointment['fecha']) ?></td>
                            <td><?= formatTime($appointment['hora']) ?></td>
                            <td>
                                <?php foreach ($appointment['servicios'] as $s): ?>
                                    <span class="badge bg-primary bg-opacity-10 text-primary mb-1">
                                        <?= sanitize($s['nombre']) ?>
                                    </span>
                                <?php endforeach; ?>
                            </td>
                            <td><span class="fw-bold text-primary"><?= formatPrice($appointment['total']) ?></span></td>
                            <td><?= getStatusBadge($appointment['estado']) ?></td>
                            <td class="text-center">
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-outline-secondary rounded-3 dropdown-toggle" 
                                            data-bs-toggle="dropdown">
                                        <i class="bi bi-three-dots"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li><h6 class="dropdown-header">Cambiar Estado</h6></li>
                                        <?php 
                                        $estados = ['pendiente', 'confirmada', 'completada', 'cancelada'];
                                        foreach ($estados as $estado):
                                            if ($estado !== $appointment['estado']):
                                        ?>
                                            <li>
                                                <form method="POST" action="<?= BASE_URL ?>/admin/updateStatus" class="d-inline">
                                                    <?= csrfField() ?>
                                                    <input type="hidden" name="id" value="<?= $appointment['id'] ?>">
                                                    <input type="hidden" name="estado" value="<?= $estado ?>">
                                                    <button type="submit" class="dropdown-item">
                                                        <?php
                                                        $icons = ['pendiente' => 'clock', 'confirmada' => 'check-circle', 'completada' => 'check2-all', 'cancelada' => 'x-circle'];
                                                        ?>
                                                        <i class="bi bi-<?= $icons[$estado] ?> me-2"></i>
                                                        <?= ucfirst($estado) ?>
                                                    </button>
                                                </form>
                                            </li>
                                        <?php 
                                            endif;
                                        endforeach; 
                                        ?>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <a href="<?= BASE_URL ?>/appointments/edit?id=<?= $appointment['id'] ?>" class="dropdown-item">
                                                <i class="bi bi-pencil me-2"></i> Editar
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Paginación -->
<div class="mt-4">
    <?php
    $paginationUrl = BASE_URL . '/admin/appointments?';
    if (!empty($filters)) {
        $paginationUrl .= http_build_query($filters) . '&';
    }
    echo renderPagination($pagination, $paginationUrl);
    ?>
</div>
