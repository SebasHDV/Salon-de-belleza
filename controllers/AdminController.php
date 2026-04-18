<?php
/**
 * AdminController - AppSalon
 * Gestiona el panel de administración: dashboard, usuarios, citas y reportes
 */

require_once MODELS_PATH . '/User.php';
require_once MODELS_PATH . '/Appointment.php';
require_once MODELS_PATH . '/AppointmentService.php';
require_once MODELS_PATH . '/Service.php';

class AdminController {
    private $userModel;
    private $appointmentModel;
    private $appointmentServiceModel;
    private $serviceModel;

    public function __construct() {
        $this->userModel = new User();
        $this->appointmentModel = new Appointment();
        $this->appointmentServiceModel = new AppointmentService();
        $this->serviceModel = new Service();
    }

    /**
     * Dashboard principal del admin
     */
    public function dashboard() {
        requireAdmin();

        // Métricas principales
        $citasHoy = $this->appointmentModel->countToday();
        $totalIngresos = $this->appointmentModel->getTotalRevenue();
        $totalClientes = $this->userModel->countClients();
        $totalServicios = $this->serviceModel->count();

        // Citas del día
        $citasDelDia = $this->appointmentModel->getToday();
        foreach ($citasDelDia as &$cita) {
            $cita['servicios'] = $this->appointmentServiceModel->getServicesByAppointment($cita['id']);
        }

        // Datos para gráficas
        $revenueByMonth = $this->appointmentModel->getRevenueByMonth();
        $countByStatus = $this->appointmentModel->getCountByStatus();
        $popularServices = $this->appointmentModel->getPopularServices();

        $title = 'Panel de Administración';
        $pageTitle = 'Dashboard';
        include VIEWS_PATH . '/layout/header.php';
        include VIEWS_PATH . '/admin/dashboard.php';
        include VIEWS_PATH . '/layout/footer.php';
    }

    /**
     * Gestión de usuarios
     */
    public function users() {
        requireAdmin();

        $search = sanitize($_GET['search'] ?? '');
        $page = (int)($_GET['pg'] ?? 1);

        if ($search) {
            $users = $this->userModel->search($search);
            $totalUsers = count($users);
            $pagination = paginate($totalUsers, $page, 15);
        } else {
            $totalUsers = $this->userModel->count();
            $pagination = paginate($totalUsers, $page, 15);
            $users = $this->userModel->getAll($pagination['per_page'], $pagination['offset']);
        }

        $title = 'Gestión de Usuarios';
        $pageTitle = 'Gestión de Usuarios';
        include VIEWS_PATH . '/layout/header.php';
        include VIEWS_PATH . '/admin/users.php';
        include VIEWS_PATH . '/layout/footer.php';
    }

    /**
     * Alternar estado activo/inactivo de un usuario
     */
    public function toggleUser($id = null) {
        requireAdmin();
        
        $id = $id ?? ($_POST['id'] ?? null);
        if ($id && $_SERVER['REQUEST_METHOD'] === 'POST') {
            if (verifyCSRFToken($_POST['csrf_token'] ?? '')) {
                // No permitir desactivarse a sí mismo
                if ($id != getUserId()) {
                    $this->userModel->toggleActive($id);
                    setFlashMessage('success', 'Estado del usuario actualizado.');
                } else {
                    setFlashMessage('error', 'No puedes desactivar tu propia cuenta.');
                }
            }
        }
        redirect('admin/users');
    }

    /**
     * Alternar rol admin/cliente de un usuario
     */
    public function toggleAdmin($id = null) {
        requireAdmin();
        
        $id = $id ?? ($_POST['id'] ?? null);
        if ($id && $_SERVER['REQUEST_METHOD'] === 'POST') {
            if (verifyCSRFToken($_POST['csrf_token'] ?? '')) {
                if ($id != getUserId()) {
                    $this->userModel->toggleAdmin($id);
                    setFlashMessage('success', 'Rol del usuario actualizado.');
                } else {
                    setFlashMessage('error', 'No puedes cambiar tu propio rol.');
                }
            }
        }
        redirect('admin/users');
    }

    /**
     * Gestión de citas (admin)
     */
    public function appointments() {
        requireAdmin();

        $filters = [
            'fecha' => sanitize($_GET['fecha'] ?? ''),
            'estado' => sanitize($_GET['estado'] ?? ''),
            'fecha_desde' => sanitize($_GET['fecha_desde'] ?? ''),
            'fecha_hasta' => sanitize($_GET['fecha_hasta'] ?? '')
        ];

        // Limpiar filtros vacíos
        $filters = array_filter($filters);

        $page = (int)($_GET['pg'] ?? 1);
        $totalAppointments = $this->appointmentModel->countAll($filters);
        $pagination = paginate($totalAppointments, $page, 15);
        $appointments = $this->appointmentModel->getAll($filters, $pagination['per_page'], $pagination['offset']);

        foreach ($appointments as &$appointment) {
            $appointment['servicios'] = $this->appointmentServiceModel->getServicesByAppointment($appointment['id']);
        }

        $title = 'Gestión de Citas';
        $pageTitle = 'Gestión de Citas';
        include VIEWS_PATH . '/layout/header.php';
        include VIEWS_PATH . '/admin/appointments.php';
        include VIEWS_PATH . '/layout/footer.php';
    }

    /**
     * Actualizar estado de una cita
     */
    public function updateStatus($id = null) {
        requireAdmin();
        
        $id = $id ?? ($_POST['id'] ?? null);
        $status = sanitize($_POST['estado'] ?? '');

        $validStatuses = ['pendiente', 'confirmada', 'completada', 'cancelada'];

        if ($id && in_array($status, $validStatuses) && $_SERVER['REQUEST_METHOD'] === 'POST') {
            if (verifyCSRFToken($_POST['csrf_token'] ?? '')) {
                $this->appointmentModel->updateStatus($id, $status);
                setFlashMessage('success', 'Estado de la cita actualizado a: ' . ucfirst($status));
            }
        }
        redirect('admin/appointments');
    }

    /**
     * Reportes
     */
    public function reports() {
        requireAdmin();

        $fechaDesde = sanitize($_GET['fecha_desde'] ?? date('Y-m-01'));
        $fechaHasta = sanitize($_GET['fecha_hasta'] ?? date('Y-m-d'));

        // Datos de reportes
        $ingresos = $this->appointmentModel->getTotalRevenue([
            'fecha_desde' => $fechaDesde,
            'fecha_hasta' => $fechaHasta
        ]);

        $citasFiltradas = $this->appointmentModel->getAll([
            'fecha_desde' => $fechaDesde,
            'fecha_hasta' => $fechaHasta
        ], 1000, 0);

        $totalCitas = count($citasFiltradas);
        $citasCompletadas = count(array_filter($citasFiltradas, fn($c) => $c['estado'] === 'completada'));
        $citasCanceladas = count(array_filter($citasFiltradas, fn($c) => $c['estado'] === 'cancelada'));

        $revenueByDay = $this->appointmentModel->getRevenueByDay($fechaDesde, $fechaHasta);
        $popularServices = $this->appointmentModel->getPopularServices(10);

        foreach ($citasFiltradas as &$cita) {
            $cita['servicios'] = $this->appointmentServiceModel->getServicesByAppointment($cita['id']);
        }

        $title = 'Reportes';
        $pageTitle = 'Reportes e Informes';
        include VIEWS_PATH . '/layout/header.php';
        include VIEWS_PATH . '/admin/reports.php';
        include VIEWS_PATH . '/layout/footer.php';
    }

    /**
     * Exportar reporte a CSV
     */
    public function exportCsv() {
        requireAdmin();

        $fechaDesde = sanitize($_GET['fecha_desde'] ?? date('Y-m-01'));
        $fechaHasta = sanitize($_GET['fecha_hasta'] ?? date('Y-m-d'));

        $citas = $this->appointmentModel->getAll([
            'fecha_desde' => $fechaDesde,
            'fecha_hasta' => $fechaHasta
        ], 10000, 0);

        // Headers para descarga CSV
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=reporte_citas_' . date('Y-m-d') . '.csv');

        $output = fopen('php://output', 'w');
        
        // BOM para Excel
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Encabezados
        fputcsv($output, ['ID', 'Cliente', 'Email', 'Fecha', 'Hora', 'Total', 'Estado', 'Servicios', 'Notas']);

        foreach ($citas as $cita) {
            $servicios = $this->appointmentServiceModel->getServicesByAppointment($cita['id']);
            $serviciosNames = implode(', ', array_column($servicios, 'nombre'));
            
            fputcsv($output, [
                $cita['id'],
                $cita['usuario_nombre'] . ' ' . $cita['usuario_apellido'],
                $cita['usuario_email'],
                $cita['fecha'],
                $cita['hora'],
                $cita['total'],
                ucfirst($cita['estado']),
                $serviciosNames,
                $cita['notas'] ?? ''
            ]);
        }

        fclose($output);
        exit;
    }

    /**
     * Exportar reporte a PDF (HTML formateado para impresión)
     */
    public function exportPdf() {
        requireAdmin();

        $fechaDesde = sanitize($_GET['fecha_desde'] ?? date('Y-m-01'));
        $fechaHasta = sanitize($_GET['fecha_hasta'] ?? date('Y-m-d'));

        $citas = $this->appointmentModel->getAll([
            'fecha_desde' => $fechaDesde,
            'fecha_hasta' => $fechaHasta
        ], 10000, 0);

        $totalIngresos = $this->appointmentModel->getTotalRevenue([
            'fecha_desde' => $fechaDesde,
            'fecha_hasta' => $fechaHasta
        ]);

        // Generar HTML para PDF
        ?>
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <title>Reporte de Citas - AppSalon</title>
            <style>
                * { margin: 0; padding: 0; box-sizing: border-box; }
                body { font-family: Arial, sans-serif; font-size: 12px; color: #333; padding: 20px; }
                .header { text-align: center; margin-bottom: 30px; border-bottom: 3px solid #6366f1; padding-bottom: 20px; }
                .header h1 { color: #6366f1; font-size: 24px; margin-bottom: 5px; }
                .header p { color: #666; }
                .summary { display: flex; justify-content: space-around; margin-bottom: 30px; }
                .summary-item { text-align: center; padding: 15px; background: #f8fafc; border-radius: 8px; }
                .summary-item h3 { color: #6366f1; font-size: 20px; }
                table { width: 100%; border-collapse: collapse; margin-top: 15px; }
                th { background: #6366f1; color: white; padding: 10px 8px; text-align: left; font-size: 11px; }
                td { padding: 8px; border-bottom: 1px solid #e2e8f0; font-size: 11px; }
                tr:nth-child(even) { background: #f8fafc; }
                .status-pendiente { color: #f59e0b; }
                .status-confirmada { color: #3b82f6; }
                .status-completada { color: #10b981; }
                .status-cancelada { color: #ef4444; }
                .footer { margin-top: 30px; text-align: center; color: #999; font-size: 10px; }
                @media print {
                    body { padding: 0; }
                    .no-print { display: none; }
                }
            </style>
        </head>
        <body>
            <div class="no-print" style="text-align:center;margin-bottom:20px;">
                <button onclick="window.print()" style="padding:10px 30px;background:#6366f1;color:white;border:none;border-radius:8px;cursor:pointer;font-size:14px;">
                    🖨️ Imprimir / Guardar como PDF
                </button>
                <button onclick="window.close()" style="padding:10px 30px;background:#64748b;color:white;border:none;border-radius:8px;cursor:pointer;font-size:14px;margin-left:10px;">
                    Cerrar
                </button>
            </div>

            <div class="header">
                <h1>✂️ AppSalon</h1>
                <p>Reporte de Citas</p>
                <p><strong>Período:</strong> <?= formatDate($fechaDesde) ?> - <?= formatDate($fechaHasta) ?></p>
            </div>

            <div class="summary">
                <div class="summary-item">
                    <p>Total de Citas</p>
                    <h3><?= count($citas) ?></h3>
                </div>
                <div class="summary-item">
                    <p>Ingresos Totales</p>
                    <h3><?= formatPrice($totalIngresos) ?></h3>
                </div>
                <div class="summary-item">
                    <p>Completadas</p>
                    <h3><?= count(array_filter($citas, fn($c) => $c['estado'] === 'completada')) ?></h3>
                </div>
            </div>

            <h2 style="color:#1e293b;margin-bottom:10px;">Detalle de Citas</h2>
            <table>
                <thead>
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
                    <?php foreach ($citas as $cita): 
                        $servicios = $this->appointmentServiceModel->getServicesByAppointment($cita['id']);
                        $serviciosNames = implode(', ', array_column($servicios, 'nombre'));
                    ?>
                    <tr>
                        <td><?= $cita['id'] ?></td>
                        <td><?= sanitize($cita['usuario_nombre'] . ' ' . $cita['usuario_apellido']) ?></td>
                        <td><?= $cita['fecha'] ?></td>
                        <td><?= formatTime($cita['hora']) ?></td>
                        <td><?= sanitize($serviciosNames) ?></td>
                        <td><?= formatPrice($cita['total']) ?></td>
                        <td class="status-<?= $cita['estado'] ?>"><?= ucfirst($cita['estado']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="footer">
                <p>Generado el <?= formatDate(date('Y-m-d')) ?> a las <?= date('H:i') ?> | AppSalon &copy; <?= date('Y') ?></p>
            </div>
        </body>
        </html>
        <?php
        exit;
    }

    /**
     * API: Datos del dashboard (para gráficas dinámicas)
     */
    public function apiDashboard() {
        requireAdmin();

        $revenueByMonth = $this->appointmentModel->getRevenueByMonth();
        $countByStatus = $this->appointmentModel->getCountByStatus();
        $popularServices = $this->appointmentModel->getPopularServices();

        jsonResponse([
            'success' => true,
            'data' => [
                'revenue_by_month' => $revenueByMonth,
                'count_by_status' => $countByStatus,
                'popular_services' => $popularServices
            ]
        ]);
    }
}
