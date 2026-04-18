<!-- Create Service View -->
<div class="row justify-content-center">
    <div class="col-lg-7 col-md-9">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-primary text-white p-4">
                <h2 class="fw-bold mb-0 h4">
                    <i class="bi bi-plus-circle me-2"></i> Nuevo Servicio
                </h2>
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

                <form method="POST" action="<?= BASE_URL ?>/services/create" novalidate>
                    <?= csrfField() ?>

                    <div class="mb-3">
                        <label for="nombre" class="form-label fw-semibold">Nombre del Servicio *</label>
                        <input type="text" class="form-control form-control-lg rounded-3" id="nombre" name="nombre" 
                               value="<?= sanitize($data['nombre']) ?>" required maxlength="100"
                               placeholder="Ej: Corte de Cabello">
                    </div>

                    <div class="mb-3">
                        <label for="descripcion" class="form-label fw-semibold">Descripción</label>
                        <textarea class="form-control rounded-3" id="descripcion" name="descripcion" 
                                  rows="3" placeholder="Describe el servicio..."><?= sanitize($data['descripcion']) ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="precio" class="form-label fw-semibold">Precio (MXN) *</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" class="form-control form-control-lg rounded-end-3" id="precio" 
                                       name="precio" value="<?= $data['precio'] ?>" min="1" step="0.01" required
                                       placeholder="0.00">
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="duracion" class="form-label fw-semibold">Duración (minutos) *</label>
                            <div class="input-group">
                                <input type="number" class="form-control form-control-lg rounded-start-3" id="duracion" 
                                       name="duracion" value="<?= $data['duracion'] ?>" min="15" max="480" step="15" required
                                       placeholder="30">
                                <span class="input-group-text">min</span>
                            </div>
                        </div>
                    </div>

                    <div class="form-check form-switch mb-4">
                        <input class="form-check-input" type="checkbox" id="activo" name="activo" 
                               <?= $data['activo'] ? 'checked' : '' ?>>
                        <label class="form-check-label fw-semibold" for="activo">Servicio Activo</label>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-lg rounded-3 flex-grow-1">
                            <i class="bi bi-check-lg me-2"></i> Guardar Servicio
                        </button>
                        <a href="<?= BASE_URL ?>/services/adminIndex" class="btn btn-outline-secondary btn-lg rounded-3">
                            Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
