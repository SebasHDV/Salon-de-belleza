<?php
/**
 * AppSalon - Front Controller (Router Principal)
 * Todas las rutas del sistema se gestionan desde aquí
 */

// Iniciar sesión
session_start();

// Cargar configuración y funciones
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

// Generar token CSRF si no existe
generateCSRFToken();

// Obtener la URL solicitada
$url = $_GET['url'] ?? '';
$url = rtrim($url, '/');
$url = filter_var($url, FILTER_SANITIZE_URL);
$segments = $url ? explode('/', $url) : [];

// Determinar controlador y acción
$page = $segments[0] ?? 'home';
$action = $segments[1] ?? 'index';
$param = $segments[2] ?? null;

// Si hay un sub-parámetro adicional (para API: /api/citas/usuario/5)
$subParam = $segments[3] ?? null;

try {
    switch ($page) {
        // =========================================
        // HOME - Listado público de servicios
        // =========================================
        case 'home':
        case '':
            require_once CONTROLLERS_PATH . '/ServiceController.php';
            $controller = new ServiceController();
            $controller->index();
            break;

        // =========================================
        // AUTH - Autenticación
        // =========================================
        case 'auth':
            require_once CONTROLLERS_PATH . '/AuthController.php';
            $controller = new AuthController();

            switch ($action) {
                case 'login':
                    $controller->login();
                    break;
                case 'register':
                    $controller->register();
                    break;
                case 'logout':
                    $controller->logout();
                    break;
                case 'confirm':
                    $controller->confirm();
                    break;
                case 'forgotPassword':
                    $controller->forgotPassword();
                    break;
                case 'resetPassword':
                    $controller->resetPassword();
                    break;
                default:
                    $controller->login();
            }
            break;

        // =========================================
        // SERVICES - Servicios
        // =========================================
        case 'services':
            require_once CONTROLLERS_PATH . '/ServiceController.php';
            $controller = new ServiceController();

            switch ($action) {
                case 'index':
                    $controller->index();
                    break;
                case 'adminIndex':
                    $controller->adminIndex();
                    break;
                case 'create':
                    $controller->create();
                    break;
                case 'edit':
                    $controller->edit($param);
                    break;
                case 'delete':
                    $controller->delete($param);
                    break;
                default:
                    $controller->index();
            }
            break;

        // =========================================
        // APPOINTMENTS - Citas
        // =========================================
        case 'appointments':
            require_once CONTROLLERS_PATH . '/AppointmentController.php';
            $controller = new AppointmentController();

            switch ($action) {
                case 'index':
                    $controller->index();
                    break;
                case 'create':
                    $controller->create();
                    break;
                case 'edit':
                    $controller->edit($param);
                    break;
                case 'cancel':
                    $controller->cancel($param);
                    break;
                case 'checkAvailability':
                    $controller->checkAvailability();
                    break;
                default:
                    $controller->index();
            }
            break;

        // =========================================
        // ADMIN - Panel de Administración
        // =========================================
        case 'admin':
            require_once CONTROLLERS_PATH . '/AdminController.php';
            $controller = new AdminController();

            switch ($action) {
                case 'dashboard':
                    $controller->dashboard();
                    break;
                case 'users':
                    $controller->users();
                    break;
                case 'toggleUser':
                    $controller->toggleUser($param);
                    break;
                case 'toggleAdmin':
                    $controller->toggleAdmin($param);
                    break;
                case 'appointments':
                    $controller->appointments();
                    break;
                case 'updateStatus':
                    $controller->updateStatus($param);
                    break;
                case 'reports':
                    $controller->reports();
                    break;
                case 'exportCsv':
                    $controller->exportCsv();
                    break;
                case 'exportPdf':
                    $controller->exportPdf();
                    break;
                case 'apiDashboard':
                    $controller->apiDashboard();
                    break;
                default:
                    $controller->dashboard();
            }
            break;

        // =========================================
        // API REST
        // =========================================
        case 'api':
            header('Content-Type: application/json; charset=utf-8');
            header('Access-Control-Allow-Origin: *');
            header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
            header('Access-Control-Allow-Headers: Content-Type, Authorization');

            // Handle CORS preflight
            if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
                http_response_code(200);
                exit;
            }

            switch ($action) {
                case 'servicios':
                    require_once CONTROLLERS_PATH . '/ServiceController.php';
                    $controller = new ServiceController();
                    $controller->apiIndex();
                    break;

                case 'citas':
                    require_once CONTROLLERS_PATH . '/AppointmentController.php';
                    $controller = new AppointmentController();

                    if ($param === 'usuario' && $subParam) {
                        // GET /api/citas/usuario/{id}
                        $controller->apiUserAppointments($subParam);
                    } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
                        // POST /api/citas
                        $controller->apiStore();
                    } elseif ($_SERVER['REQUEST_METHOD'] === 'PUT' && $param) {
                        // PUT /api/citas/{id}
                        $controller->apiUpdate($param);
                    } else {
                        jsonResponse(['success' => false, 'message' => 'Endpoint no encontrado'], 404);
                    }
                    break;

                default:
                    jsonResponse(['success' => false, 'message' => 'Endpoint no encontrado'], 404);
            }
            break;

        // =========================================
        // 404 - Página no encontrada
        // =========================================
        default:
            http_response_code(404);
            $title = 'Página no encontrada';
            $pageTitle = '404';
            include VIEWS_PATH . '/layout/header.php';
            echo '<div class="text-center py-5">';
            echo '<h1 class="display-1 fw-bold text-muted">404</h1>';
            echo '<p class="lead text-muted">La página que buscas no existe</p>';
            echo '<a href="' . BASE_URL . '/" class="btn btn-primary rounded-3 mt-3">';
            echo '<i class="bi bi-house me-2"></i>Ir al Inicio</a>';
            echo '</div>';
            include VIEWS_PATH . '/layout/footer.php';
    }
} catch (Exception $e) {
    if (DEBUG_MODE) {
        http_response_code(500);
        echo '<div style="padding:20px;font-family:monospace;background:#fee2e2;border:1px solid #fca5a5;border-radius:8px;margin:20px;">';
        echo '<h2 style="color:#dc2626;">Error del Sistema</h2>';
        echo '<p><strong>Mensaje:</strong> ' . htmlspecialchars($e->getMessage()) . '</p>';
        echo '<p><strong>Archivo:</strong> ' . htmlspecialchars($e->getFile()) . ':' . $e->getLine() . '</p>';
        echo '<pre style="background:#fff;padding:10px;border-radius:4px;overflow:auto;">' . htmlspecialchars($e->getTraceAsString()) . '</pre>';
        echo '</div>';
    } else {
        http_response_code(500);
        $title = 'Error';
        include VIEWS_PATH . '/layout/header.php';
        echo '<div class="text-center py-5">';
        echo '<i class="bi bi-exclamation-triangle display-1 text-danger"></i>';
        echo '<h2 class="mt-3">Algo salió mal</h2>';
        echo '<p class="text-muted">Ha ocurrido un error inesperado. Por favor, intenta de nuevo.</p>';
        echo '<a href="' . BASE_URL . '/" class="btn btn-primary rounded-3 mt-3">Ir al Inicio</a>';
        echo '</div>';
        include VIEWS_PATH . '/layout/footer.php';
    }
}
