<!-- Admin Dashboard -->
<div class="mb-4">
    <h1 class="fw-bold h3"><i class="bi bi-speedometer2 me-2"></i>Dashboard</h1>
    <p class="text-muted mb-0">Resumen general del salón — <?= formatDate(date('Y-m-d')) ?></p>
</div>

<!-- Métricas principales -->
<div class="row g-4 mb-4">
    <div class="col-md-6 col-lg-3">
        <div class="card metric-card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted small mb-1 text-uppercase fw-bold">Citas Hoy</p>
                        <h2 class="fw-bold mb-0"><?= $citasHoy ?></h2>
                    </div>
                    <div class="metric-icon bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-primary bg-opacity-10 border-0 py-2 px-4">
                <small class="text-primary"><i class="bi bi-calendar me-1"></i>Hoy</small>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card metric-card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted small mb-1 text-uppercase fw-bold">Ingresos</p>
                        <h2 class="fw-bold mb-0"><?= formatPrice($totalIngresos) ?></h2>
                    </div>
                    <div class="metric-icon bg-success bg-opacity-10 text-success">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-success bg-opacity-10 border-0 py-2 px-4">
                <small class="text-success"><i class="bi bi-graph-up me-1"></i>Completadas</small>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card metric-card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted small mb-1 text-uppercase fw-bold">Clientes</p>
                        <h2 class="fw-bold mb-0"><?= $totalClientes ?></h2>
                    </div>
                    <div class="metric-icon bg-info bg-opacity-10 text-info">
                        <i class="bi bi-people"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-info bg-opacity-10 border-0 py-2 px-4">
                <small class="text-info"><i class="bi bi-person-check me-1"></i>Activos</small>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card metric-card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted small mb-1 text-uppercase fw-bold">Servicios</p>
                        <h2 class="fw-bold mb-0"><?= $totalServicios ?></h2>
                    </div>
                    <div class="metric-icon bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-scissors"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-warning bg-opacity-10 border-0 py-2 px-4">
                <small class="text-warning"><i class="bi bi-list me-1"></i>Disponibles</small>
            </div>
        </div>
    </div>
</div>

<!-- Gráficas -->
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-transparent border-0 p-4 pb-0">
                <h5 class="fw-bold"><i class="bi bi-graph-up me-2"></i>Ingresos Mensuales</h5>
            </div>
            <div class="card-body p-4">
                <canvas id="revenueChart" height="250"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-transparent border-0 p-4 pb-0">
                <h5 class="fw-bold"><i class="bi bi-pie-chart me-2"></i>Estados de Citas</h5>
            </div>
            <div class="card-body p-4">
                <canvas id="statusChart" height="250"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-transparent border-0 p-4 pb-0">
                <h5 class="fw-bold"><i class="bi bi-bar-chart me-2"></i>Servicios Populares</h5>
            </div>
            <div class="card-body p-4">
                <canvas id="popularServicesChart" height="250"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-transparent border-0 p-4 pb-0 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0"><i class="bi bi-calendar-day me-2"></i>Citas de Hoy</h5>
                <span class="badge bg-primary rounded-pill"><?= count($citasDelDia) ?></span>
            </div>
            <div class="card-body p-4">
                <?php if (empty($citasDelDia)): ?>
                    <div class="text-center py-4">
                        <i class="bi bi-calendar-x display-4 text-muted"></i>
                        <p class="text-muted mt-2">No hay citas programadas para hoy</p>
                    </div>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($citasDelDia as $cita): ?>
                            <div class="list-group-item border-0 px-0 py-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="fw-semibold">
                                            <?= sanitize($cita['usuario_nombre'] . ' ' . $cita['usuario_apellido']) ?>
                                        </div>
                                        <small class="text-muted">
                                            <i class="bi bi-clock me-1"></i><?= formatTime($cita['hora']) ?>
                                            — <?php 
                                                $servicios = array_column($cita['servicios'], 'nombre');
                                                echo sanitize(implode(', ', $servicios));
                                            ?>
                                        </small>
                                    </div>
                                    <div class="text-end">
                                        <?= getStatusBadge($cita['estado']) ?>
                                        <div class="fw-bold text-primary small mt-1"><?= formatPrice($cita['total']) ?></div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
// Datos para las gráficas (pasados desde PHP)
const dashboardData = {
    revenueByMonth: <?= json_encode($revenueByMonth) ?>,
    countByStatus: <?= json_encode($countByStatus) ?>,
    popularServices: <?= json_encode($popularServices) ?>
};
</script>
<script src="<?= BASE_URL ?>/js/dashboard.js"></script>
