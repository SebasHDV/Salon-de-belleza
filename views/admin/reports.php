<!-- Admin Reports View -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="fw-bold h3"><i class="bi bi-graph-up me-2"></i>Reportes e Informes</h1>
        <p class="text-muted mb-0">Analiza el rendimiento del salón</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= BASE_URL ?>/admin/exportCsv?fecha_desde=<?= $fechaDesde ?>&fecha_hasta=<?= $fechaHasta ?>" 
           class="btn btn-success rounded-3">
            <i class="bi bi-file-earmark-excel me-1"></i> Exportar CSV
        </a>
        <a href="<?= BASE_URL ?>/admin/exportPdf?fecha_desde=<?= $fechaDesde ?>&fecha_hasta=<?= $fechaHasta ?>" 
           class="btn btn-danger rounded-3" target="_blank">
            <i class="bi bi-file-earmark-pdf me-1"></i> Exportar PDF
        </a>
    </div>
</div>

<!-- Filtro de fechas -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-3">
        <form method="GET" action="<?= BASE_URL ?>/admin/reports" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Fecha Desde</label>
                <input type="date" class="form-control rounded-3" name="fecha_desde" value="<?= $fechaDesde ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Fecha Hasta</label>
                <input type="date" class="form-control rounded-3" name="fecha_hasta" value="<?= $fechaHasta ?>">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary rounded-3 w-100">
                    <i class="bi bi-search me-1"></i> Generar Reporte
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Métricas del período -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 text-center p-4">
            <i class="bi bi-cash-stack display-4 text-success mb-2"></i>
            <h4 class="fw-bold"><?= formatPrice($ingresos) ?></h4>
            <p class="text-muted small mb-0">Ingresos del Período</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 text-center p-4">
            <i class="bi bi-calendar-check display-4 text-primary mb-2"></i>
            <h4 class="fw-bold"><?= $totalCitas ?></h4>
            <p class="text-muted small mb-0">Total de Citas</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 text-center p-4">
            <i class="bi bi-check2-all display-4 text-success mb-2"></i>
            <h4 class="fw-bold"><?= $citasCompletadas ?></h4>
            <p class="text-muted small mb-0">Completadas</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 text-center p-4">
            <i class="bi bi-x-circle display-4 text-danger mb-2"></i>
            <h4 class="fw-bold"><?= $citasCanceladas ?></h4>
            <p class="text-muted small mb-0">Canceladas</p>
        </div>
    </div>
</div>

<!-- Gráficas -->
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-transparent border-0 p-4 pb-0">
                <h5 class="fw-bold"><i class="bi bi-bar-chart me-2"></i>Ingresos por Día</h5>
            </div>
            <div class="card-body p-4">
                <canvas id="reportRevenueChart" height="250"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-transparent border-0 p-4 pb-0">
                <h5 class="fw-bold"><i class="bi bi-trophy me-2"></i>Top Servicios</h5>
            </div>
            <div class="card-body p-4">
                <canvas id="reportServicesChart" height="250"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Tabla detallada -->
<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-header bg-transparent border-0 p-4 pb-0">
        <h5 class="fw-bold"><i class="bi bi-table me-2"></i>Detalle de Citas</h5>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Cliente</th>
                    <th>Fecha</th>
                    <th>Hora</th>
                    <th>Servicios</th>
                    <th>Total</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($citasFiltradas as $cita): ?>
                    <tr>
                        <td><span class="badge bg-secondary">#<?= $cita['id'] ?></span></td>
                        <td><?= sanitize($cita['usuario_nombre'] . ' ' . $cita['usuario_apellido']) ?></td>
                        <td><?= $cita['fecha'] ?></td>
                        <td><?= formatTime($cita['hora']) ?></td>
                        <td>
                            <?php foreach ($cita['servicios'] as $s): ?>
                                <small class="badge bg-primary bg-opacity-10 text-primary"><?= sanitize($s['nombre']) ?></small>
                            <?php endforeach; ?>
                        </td>
                        <td class="fw-bold"><?= formatPrice($cita['total']) ?></td>
                        <td><?= getStatusBadge($cita['estado']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
const reportData = {
    revenueByDay: <?= json_encode($revenueByDay) ?>,
    popularServices: <?= json_encode($popularServices) ?>
};

// Gráfica de ingresos por día
const revenueCtx = document.getElementById('reportRevenueChart').getContext('2d');
new Chart(revenueCtx, {
    type: 'bar',
    data: {
        labels: reportData.revenueByDay.map(item => item.fecha),
        datasets: [{
            label: 'Ingresos',
            data: reportData.revenueByDay.map(item => item.ingresos),
            backgroundColor: 'rgba(99, 102, 241, 0.7)',
            borderColor: 'rgba(99, 102, 241, 1)',
            borderWidth: 1,
            borderRadius: 6
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, ticks: { callback: v => '$' + v.toLocaleString() } }
        }
    }
});

// Gráfica de servicios populares
const servicesCtx = document.getElementById('reportServicesChart').getContext('2d');
new Chart(servicesCtx, {
    type: 'doughnut',
    data: {
        labels: reportData.popularServices.map(item => item.nombre),
        datasets: [{
            data: reportData.popularServices.map(item => item.total),
            backgroundColor: [
                '#6366f1', '#8b5cf6', '#a78bfa', '#c4b5fd', '#ddd6fe',
                '#818cf8', '#a5b4fc', '#c7d2fe', '#e0e7ff', '#eef2ff'
            ],
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: { position: 'bottom', labels: { padding: 15, usePointStyle: true } }
        }
    }
});
</script>
