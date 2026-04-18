<!-- Admin Users Management -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="fw-bold h3"><i class="bi bi-people me-2"></i>Gestión de Usuarios</h1>
        <p class="text-muted mb-0">Administra los usuarios del sistema</p>
    </div>
</div>

<!-- Búsqueda -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-3">
        <form method="GET" action="<?= BASE_URL ?>/admin/users" class="d-flex gap-2">
            <div class="input-group">
                <span class="input-group-text bg-transparent border-end-0">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" class="form-control border-start-0 rounded-end-3" name="search" 
                       value="<?= sanitize($search) ?>" placeholder="Buscar por nombre o email...">
            </div>
            <button type="submit" class="btn btn-primary rounded-3 px-4">Buscar</button>
            <?php if ($search): ?>
                <a href="<?= BASE_URL ?>/admin/users" class="btn btn-outline-secondary rounded-3">Limpiar</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<!-- Tabla de usuarios -->
<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Usuario</th>
                    <th>Email</th>
                    <th>Teléfono</th>
                    <th>Rol</th>
                    <th>Estado</th>
                    <th>Confirmado</th>
                    <th>Registro</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($users)): ?>
                    <tr>
                        <td colspan="9" class="text-center py-4 text-muted">
                            <i class="bi bi-person-x display-6"></i>
                            <p class="mt-2">No se encontraron usuarios</p>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($users as $user): ?>
                        <tr class="<?= !$user['activo'] ? 'table-light text-muted' : '' ?>">
                            <td><span class="badge bg-secondary">#<?= $user['id'] ?></span></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="user-avatar-sm me-2">
                                        <?= strtoupper(substr($user['nombre'], 0, 1)) ?>
                                    </div>
                                    <div class="fw-semibold"><?= sanitize($user['nombre'] . ' ' . $user['apellido']) ?></div>
                                </div>
                            </td>
                            <td><?= sanitize($user['email']) ?></td>
                            <td><?= sanitize($user['telefono'] ?? '—') ?></td>
                            <td>
                                <?php if ($user['admin']): ?>
                                    <span class="badge bg-danger rounded-pill"><i class="bi bi-shield-fill me-1"></i>Admin</span>
                                <?php else: ?>
                                    <span class="badge bg-info rounded-pill"><i class="bi bi-person me-1"></i>Cliente</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($user['activo']): ?>
                                    <span class="badge bg-success rounded-pill">Activo</span>
                                <?php else: ?>
                                    <span class="badge bg-danger rounded-pill">Inactivo</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($user['confirmado']): ?>
                                    <i class="bi bi-check-circle-fill text-success"></i>
                                <?php else: ?>
                                    <i class="bi bi-x-circle-fill text-danger"></i>
                                <?php endif; ?>
                            </td>
                            <td><small><?= date('d/m/Y', strtotime($user['created_at'])) ?></small></td>
                            <td class="text-center">
                                <?php if ($user['id'] != getUserId()): ?>
                                    <div class="btn-group btn-group-sm">
                                        <!-- Toggle Activo -->
                                        <form method="POST" action="<?= BASE_URL ?>/admin/toggleUser" class="d-inline">
                                            <?= csrfField() ?>
                                            <input type="hidden" name="id" value="<?= $user['id'] ?>">
                                            <button type="submit" class="btn btn-outline-<?= $user['activo'] ? 'warning' : 'success' ?> rounded-start-3"
                                                    title="<?= $user['activo'] ? 'Desactivar' : 'Activar' ?>">
                                                <i class="bi bi-<?= $user['activo'] ? 'pause-circle' : 'play-circle' ?>"></i>
                                            </button>
                                        </form>
                                        <!-- Toggle Admin -->
                                        <form method="POST" action="<?= BASE_URL ?>/admin/toggleAdmin" class="d-inline">
                                            <?= csrfField() ?>
                                            <input type="hidden" name="id" value="<?= $user['id'] ?>">
                                            <button type="submit" class="btn btn-outline-<?= $user['admin'] ? 'info' : 'danger' ?> rounded-end-3"
                                                    title="<?= $user['admin'] ? 'Quitar admin' : 'Hacer admin' ?>"
                                                    onclick="return confirm('¿Cambiar rol de este usuario?')">
                                                <i class="bi bi-shield-<?= $user['admin'] ? 'minus' : 'plus' ?>"></i>
                                            </button>
                                        </form>
                                    </div>
                                <?php else: ?>
                                    <span class="badge bg-light text-muted">Tú</span>
                                <?php endif; ?>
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
    <?= renderPagination($pagination, BASE_URL . '/admin/users?search=' . urlencode($search)) ?>
</div>
