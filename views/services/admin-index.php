<!-- Admin Services Management -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="fw-bold h3"><i class="bi bi-list-check me-2"></i>Gestión de Servicios</h1>
        <p class="text-muted mb-0">Administra los servicios del salón</p>
    </div>
    <a href="<?= BASE_URL ?>/services/create" class="btn btn-primary rounded-3">
        <i class="bi bi-plus-lg me-1"></i> Nuevo Servicio
    </a>
</div>

<?php if (empty($services)): ?>
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body text-center py-5">
            <i class="bi bi-scissors display-1 text-muted"></i>
            <h3 class="mt-3 text-muted">No hay servicios</h3>
            <p class="text-muted">Comienza agregando tu primer servicio.</p>
            <a href="<?= BASE_URL ?>/services/create" class="btn btn-primary rounded-3">
                <i class="bi bi-plus-lg me-1"></i> Crear Servicio
            </a>
        </div>
    </div>
<?php else: ?>
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Servicio</th>
                        <th>Precio</th>
                        <th>Duración</th>
                        <th>Estado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($services as $service): ?>
                        <tr>
                            <td><span class="badge bg-secondary">#<?= $service['id'] ?></span></td>
                            <td>
                                <div class="fw-semibold"><?= sanitize($service['nombre']) ?></div>
                                <small class="text-muted"><?= sanitize(substr($service['descripcion'], 0, 60)) ?>...</small>
                            </td>
                            <td><span class="fw-bold text-primary"><?= formatPrice($service['precio']) ?></span></td>
                            <td><i class="bi bi-clock me-1"></i><?= $service['duracion'] ?> min</td>
                            <td>
                                <?php if ($service['activo']): ?>
                                    <span class="badge bg-success rounded-pill">Activo</span>
                                <?php else: ?>
                                    <span class="badge bg-danger rounded-pill">Inactivo</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <a href="<?= BASE_URL ?>/services/edit?id=<?= $service['id'] ?>" 
                                       class="btn btn-outline-primary rounded-start-3" title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="<?= BASE_URL ?>/services/delete" class="d-inline"
                                          onsubmit="return confirm('¿Estás seguro de eliminar este servicio?')">
                                        <?= csrfField() ?>
                                        <input type="hidden" name="id" value="<?= $service['id'] ?>">
                                        <button type="submit" class="btn btn-outline-danger rounded-end-3" title="Eliminar">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Paginación -->
    <div class="mt-4">
        <?= renderPagination($pagination, BASE_URL . '/services/adminIndex?') ?>
    </div>
<?php endif; ?>
