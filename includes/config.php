<?php
/**
 * Configuración General - AppSalon
 */

// Zona horaria
date_default_timezone_set('America/Mexico_City');

// Modo de depuración (cambiar a false en producción)
define('DEBUG_MODE', true);

// Configuración de errores
if (DEBUG_MODE) {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    error_reporting(0);
}

// Rutas base del proyecto
define('ROOT_PATH', dirname(__DIR__));
define('BASE_URL', '/appsalon/public');
define('CONTROLLERS_PATH', ROOT_PATH . '/controllers');
define('MODELS_PATH', ROOT_PATH . '/models');
define('VIEWS_PATH', ROOT_PATH . '/views');
define('INCLUDES_PATH', ROOT_PATH . '/includes');
define('CONFIG_PATH', ROOT_PATH . '/config');
define('PUBLIC_PATH', ROOT_PATH . '/public');
define('LIBS_PATH', ROOT_PATH . '/libs');

// Configuración de email (para PHPMailer)
define('EMAIL_HOST', 'smtp.mailtrap.io');
define('EMAIL_PORT', 2525);
define('EMAIL_USER', '');
define('EMAIL_PASS', '');
define('EMAIL_FROM', 'noreply@appsalon.com');
define('EMAIL_FROM_NAME', 'AppSalon');

// Nombre de la aplicación
define('APP_NAME', 'AppSalon');
define('APP_VERSION', '1.0.0');

// Configuración de sesiones
define('SESSION_LIFETIME', 3600); // 1 hora

// Horario de atención del salón
define('SALON_OPEN_HOUR', 9);   // 9:00 AM
define('SALON_CLOSE_HOUR', 19); // 7:00 PM
define('SLOT_INTERVAL', 30);    // Intervalos de 30 minutos
