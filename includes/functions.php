<?php
/**
 * Funciones Helper - AppSalon
 */

/**
 * Sanitizar entrada de texto contra XSS
 */
function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

/**
 * Verificar si hay una sesión activa de usuario
 */
function isAuthenticated() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Verificar si el usuario actual es administrador
 */
function isAdmin() {
    return isset($_SESSION['admin']) && $_SESSION['admin'] == 1;
}

/**
 * Obtener el ID del usuario autenticado
 */
function getUserId() {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Obtener el nombre del usuario autenticado
 */
function getUserName() {
    return $_SESSION['user_name'] ?? 'Invitado';
}

/**
 * Redirigir a una URL
 */
function redirect($path) {
    header("Location: " . BASE_URL . "/$path");
    exit;
}

/**
 * Generar token CSRF
 */
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verificar token CSRF
 */
function verifyCSRFToken($token) {
    if (!isset($_SESSION['csrf_token']) || $token !== $_SESSION['csrf_token']) {
        return false;
    }
    return true;
}

/**
 * Renderizar campo oculto CSRF para formularios
 */
function csrfField() {
    $token = generateCSRFToken();
    return '<input type="hidden" name="csrf_token" value="' . $token . '">';
}

/**
 * Generar un token aleatorio
 */
function generateToken() {
    return bin2hex(random_bytes(32));
}

/**
 * Mostrar mensaje flash (éxito/error)
 */
function setFlashMessage($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

/**
 * Obtener y eliminar mensaje flash
 */
function getFlashMessage() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Renderizar alerta Bootstrap para mensajes flash
 */
function renderFlashMessage() {
    $flash = getFlashMessage();
    if ($flash) {
        $type = $flash['type'] === 'error' ? 'danger' : $flash['type'];
        $icon = match($type) {
            'success' => 'check-circle-fill',
            'danger' => 'exclamation-triangle-fill',
            'warning' => 'exclamation-circle-fill',
            'info' => 'info-circle-fill',
            default => 'info-circle-fill'
        };
        echo '<div class="alert alert-' . $type . ' alert-dismissible fade show d-flex align-items-center" role="alert">';
        echo '<i class="bi bi-' . $icon . ' me-2"></i>';
        echo '<div>' . sanitize($flash['message']) . '</div>';
        echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
        echo '</div>';
    }
}

/**
 * Formatear precio en moneda MXN
 */
function formatPrice($price) {
    return '$' . number_format($price, 2, '.', ',');
}

/**
 * Formatear fecha en español
 */
function formatDate($date) {
    $months = [
        1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
        5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
        9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
    ];
    $timestamp = strtotime($date);
    $day = date('d', $timestamp);
    $month = $months[(int)date('m', $timestamp)];
    $year = date('Y', $timestamp);
    return "$day de $month de $year";
}

/**
 * Formatear hora (24h a 12h)
 */
function formatTime($time) {
    return date('h:i A', strtotime($time));
}

/**
 * Obtener badge de estado de cita
 */
function getStatusBadge($status) {
    $badges = [
        'pendiente' => '<span class="badge bg-warning text-dark"><i class="bi bi-clock me-1"></i>Pendiente</span>',
        'confirmada' => '<span class="badge bg-primary"><i class="bi bi-check-circle me-1"></i>Confirmada</span>',
        'completada' => '<span class="badge bg-success"><i class="bi bi-check2-all me-1"></i>Completada</span>',
        'cancelada' => '<span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i>Cancelada</span>'
    ];
    return $badges[$status] ?? '<span class="badge bg-secondary">Desconocido</span>';
}

/**
 * Proteger ruta - Solo usuarios autenticados
 */
function requireAuth() {
    if (!isAuthenticated()) {
        setFlashMessage('error', 'Debes iniciar sesión para acceder a esta página.');
        redirect('auth/login');
    }
}

/**
 * Proteger ruta - Solo administradores
 */
function requireAdmin() {
    requireAuth();
    if (!isAdmin()) {
        setFlashMessage('error', 'No tienes permisos para acceder a esta página.');
        redirect('');
    }
}

/**
 * Generar los slots de hora disponibles para el salón
 */
function getTimeSlots() {
    $slots = [];
    for ($h = SALON_OPEN_HOUR; $h < SALON_CLOSE_HOUR; $h++) {
        for ($m = 0; $m < 60; $m += SLOT_INTERVAL) {
            $slots[] = sprintf('%02d:%02d:00', $h, $m);
        }
    }
    return $slots;
}

/**
 * Verificar si una petición es AJAX (XMLHttpRequest)
 */
function isAjax() {
    return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

/**
 * Responder en JSON (para API)
 */
function jsonResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

/**
 * Enviar email (simulado para entorno local)
 * En producción, reemplazar con PHPMailer
 */
function sendEmail($to, $subject, $body) {
    // Log del email para desarrollo local
    $logFile = ROOT_PATH . '/logs/emails.log';
    $logDir = dirname($logFile);
    
    if (!is_dir($logDir)) {
        mkdir($logDir, 0777, true);
    }
    
    $logEntry = "=== EMAIL LOG ===\n";
    $logEntry .= "Fecha: " . date('Y-m-d H:i:s') . "\n";
    $logEntry .= "Para: $to\n";
    $logEntry .= "Asunto: $subject\n";
    $logEntry .= "Cuerpo:\n$body\n";
    $logEntry .= "================\n\n";
    
    file_put_contents($logFile, $logEntry, FILE_APPEND);
    
    // Intentar enviar con mail() nativo de PHP (funciona en algunos XAMPP)
    $headers = "From: " . EMAIL_FROM . "\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    
    return @mail($to, $subject, $body, $headers);
}

/**
 * Generar plantilla HTML para emails
 */
function emailTemplate($title, $content, $buttonText = '', $buttonUrl = '') {
    $button = '';
    if ($buttonText && $buttonUrl) {
        $button = '<a href="' . $buttonUrl . '" style="display:inline-block;padding:12px 30px;background:#6366f1;color:#fff;text-decoration:none;border-radius:8px;margin-top:20px;">' . $buttonText . '</a>';
    }
    
    return '
    <!DOCTYPE html>
    <html>
    <head><meta charset="UTF-8"></head>
    <body style="font-family:Arial,sans-serif;background:#f4f4f4;padding:20px;">
        <div style="max-width:600px;margin:0 auto;background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 4px 6px rgba(0,0,0,0.1);">
            <div style="background:linear-gradient(135deg,#6366f1,#8b5cf6);padding:30px;text-align:center;">
                <h1 style="color:#fff;margin:0;">✂️ AppSalon</h1>
            </div>
            <div style="padding:30px;">
                <h2 style="color:#1e293b;">' . $title . '</h2>
                <div style="color:#475569;line-height:1.6;">' . $content . '</div>
                ' . $button . '
            </div>
            <div style="background:#f8fafc;padding:15px;text-align:center;color:#94a3b8;font-size:12px;">
                © ' . date('Y') . ' AppSalon. Todos los derechos reservados.
            </div>
        </div>
    </body>
    </html>';
}

/**
 * Paginar resultados
 */
function paginate($totalItems, $currentPage = 1, $perPage = 10) {
    $totalPages = ceil($totalItems / $perPage);
    $currentPage = max(1, min($currentPage, $totalPages));
    $offset = ($currentPage - 1) * $perPage;
    
    return [
        'total' => $totalItems,
        'per_page' => $perPage,
        'current_page' => $currentPage,
        'total_pages' => $totalPages,
        'offset' => $offset
    ];
}

/**
 * Renderizar paginación Bootstrap
 */
function renderPagination($pagination, $baseUrl) {
    if ($pagination['total_pages'] <= 1) return '';
    
    $html = '<nav><ul class="pagination justify-content-center">';
    
    // Anterior
    $prevDisabled = $pagination['current_page'] <= 1 ? 'disabled' : '';
    $prevPage = $pagination['current_page'] - 1;
    $html .= '<li class="page-item ' . $prevDisabled . '"><a class="page-link" href="' . $baseUrl . '&pg=' . $prevPage . '">Anterior</a></li>';
    
    // Páginas
    for ($i = 1; $i <= $pagination['total_pages']; $i++) {
        $active = $i == $pagination['current_page'] ? 'active' : '';
        $html .= '<li class="page-item ' . $active . '"><a class="page-link" href="' . $baseUrl . '&pg=' . $i . '">' . $i . '</a></li>';
    }
    
    // Siguiente
    $nextDisabled = $pagination['current_page'] >= $pagination['total_pages'] ? 'disabled' : '';
    $nextPage = $pagination['current_page'] + 1;
    $html .= '<li class="page-item ' . $nextDisabled . '"><a class="page-link" href="' . $baseUrl . '&pg=' . $nextPage . '">Siguiente</a></li>';
    
    $html .= '</ul></nav>';
    return $html;
}
