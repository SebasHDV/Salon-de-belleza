<?php
/**
 * AuthController - AppSalon
 * Gestiona autenticación: login, registro, logout, confirmación, recuperación de contraseña
 */

require_once MODELS_PATH . '/User.php';

class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    /**
     * Mostrar formulario de login / Procesar login
     */
    public function login() {
        // Si ya está autenticado, redirigir
        if (isAuthenticated()) {
            redirect(isAdmin() ? 'admin/dashboard' : 'appointments');
        }

        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Verificar CSRF
            if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
                $errors[] = 'Token de seguridad inválido. Intenta de nuevo.';
            }

            $email = sanitize($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            // Validaciones
            if (empty($email)) $errors[] = 'El email es obligatorio.';
            if (empty($password)) $errors[] = 'La contraseña es obligatoria.';
            if ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'El email no es válido.';

            if (empty($errors)) {
                $user = $this->userModel->findByEmail($email);

                if (!$user) {
                    $errors[] = 'El usuario no existe.';
                } elseif (!$user['confirmado']) {
                    $errors[] = 'Tu cuenta no ha sido confirmada. Revisa tu email.';
                } elseif (!$user['activo']) {
                    $errors[] = 'Tu cuenta ha sido desactivada. Contacta al administrador.';
                } elseif (!$this->userModel->verifyPassword($password, $user['password'])) {
                    $errors[] = 'Contraseña incorrecta.';
                } else {
                    // Login exitoso - Crear sesión
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['nombre'] . ' ' . $user['apellido'];
                    $_SESSION['user_email'] = $user['email'];
                    $_SESSION['admin'] = $user['admin'];

                    setFlashMessage('success', '¡Bienvenido/a, ' . $user['nombre'] . '!');
                    redirect($user['admin'] ? 'admin/dashboard' : 'appointments');
                }
            }
        }

        // Renderizar vista
        $title = 'Iniciar Sesión';
        $pageTitle = 'Iniciar Sesión';
        include VIEWS_PATH . '/layout/header.php';
        include VIEWS_PATH . '/auth/login.php';
        include VIEWS_PATH . '/layout/footer.php';
    }

    /**
     * Mostrar formulario de registro / Procesar registro
     */
    public function register() {
        if (isAuthenticated()) {
            redirect('');
        }

        $errors = [];
        $data = [
            'nombre' => '',
            'apellido' => '',
            'email' => '',
            'telefono' => ''
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
                $errors[] = 'Token de seguridad inválido.';
            }

            $data['nombre'] = sanitize($_POST['nombre'] ?? '');
            $data['apellido'] = sanitize($_POST['apellido'] ?? '');
            $data['email'] = sanitize($_POST['email'] ?? '');
            $data['telefono'] = sanitize($_POST['telefono'] ?? '');
            $password = $_POST['password'] ?? '';
            $password2 = $_POST['password2'] ?? '';

            // Validaciones
            if (empty($data['nombre'])) $errors[] = 'El nombre es obligatorio.';
            if (strlen($data['nombre']) > 60) $errors[] = 'El nombre no puede exceder 60 caracteres.';
            if (empty($data['apellido'])) $errors[] = 'El apellido es obligatorio.';
            if (strlen($data['apellido']) > 60) $errors[] = 'El apellido no puede exceder 60 caracteres.';
            if (empty($data['email'])) $errors[] = 'El email es obligatorio.';
            if ($data['email'] && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'El email no es válido.';
            if (empty($password)) $errors[] = 'La contraseña es obligatoria.';
            if (strlen($password) < 6) $errors[] = 'La contraseña debe tener al menos 6 caracteres.';
            if ($password !== $password2) $errors[] = 'Las contraseñas no coinciden.';

            // Verificar email único
            if (empty($errors) && $this->userModel->findByEmail($data['email'])) {
                $errors[] = 'El email ya está registrado.';
            }

            if (empty($errors)) {
                $token = generateToken();
                
                $result = $this->userModel->create([
                    'nombre' => $data['nombre'],
                    'apellido' => $data['apellido'],
                    'email' => $data['email'],
                    'password' => $password,
                    'telefono' => $data['telefono'],
                    'token' => $token,
                    'confirmado' => 0,
                    'admin' => 0
                ]);

                if ($result) {
                    // Enviar email de confirmación
                    $confirmUrl = 'http://localhost' . BASE_URL . '/auth/confirm?token=' . $token;
                    $emailBody = emailTemplate(
                        'Confirma tu cuenta',
                        '<p>Hola ' . sanitize($data['nombre']) . ',</p>
                         <p>Gracias por registrarte en AppSalon. Para activar tu cuenta, haz clic en el siguiente botón:</p>',
                        'Confirmar Cuenta',
                        $confirmUrl
                    );
                    sendEmail($data['email'], 'Confirma tu cuenta - AppSalon', $emailBody);

                    setFlashMessage('success', 'Cuenta creada exitosamente. Revisa tu email para confirmar tu cuenta. (En entorno local, tu cuenta será confirmada automáticamente)');
                    
                    // En entorno local, confirmar automáticamente
                    $this->userModel->confirm($token);
                    
                    redirect('auth/login');
                } else {
                    $errors[] = 'Error al crear la cuenta. Intenta de nuevo.';
                }
            }
        }

        $title = 'Crear Cuenta';
        $pageTitle = 'Crear Cuenta';
        include VIEWS_PATH . '/layout/header.php';
        include VIEWS_PATH . '/auth/register.php';
        include VIEWS_PATH . '/layout/footer.php';
    }

    /**
     * Cerrar sesión
     */
    public function logout() {
        $_SESSION = [];
        session_destroy();
        
        // Iniciar nueva sesión para flash message
        session_start();
        setFlashMessage('success', 'Has cerrado sesión correctamente.');
        redirect('auth/login');
    }

    /**
     * Confirmar cuenta por token
     */
    public function confirm() {
        $token = sanitize($_GET['token'] ?? '');

        if (empty($token)) {
            setFlashMessage('error', 'Token no válido.');
            redirect('auth/login');
        }

        $user = $this->userModel->findByToken($token);

        if (!$user) {
            setFlashMessage('error', 'Token no válido o ya utilizado.');
            redirect('auth/login');
        }

        $this->userModel->confirm($token);
        setFlashMessage('success', '¡Cuenta confirmada! Ya puedes iniciar sesión.');
        redirect('auth/login');
    }

    /**
     * Formulario de recuperación de contraseña
     */
    public function forgotPassword() {
        $errors = [];
        $success = false;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
                $errors[] = 'Token de seguridad inválido.';
            }

            $email = sanitize($_POST['email'] ?? '');

            if (empty($email)) $errors[] = 'El email es obligatorio.';
            if ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'El email no es válido.';

            if (empty($errors)) {
                $user = $this->userModel->findByEmail($email);

                if ($user) {
                    $token = generateToken();
                    $this->userModel->update($user['id'], ['token' => $token]);

                    $resetUrl = 'http://localhost' . BASE_URL . '/auth/resetPassword?token=' . $token;
                    $emailBody = emailTemplate(
                        'Recuperar Contraseña',
                        '<p>Hola ' . sanitize($user['nombre']) . ',</p>
                         <p>Recibimos una solicitud para restablecer tu contraseña. Haz clic en el botón para crear una nueva:</p>
                         <p><small>Si no solicitaste este cambio, ignora este mensaje.</small></p>',
                        'Restablecer Contraseña',
                        $resetUrl
                    );
                    sendEmail($email, 'Recuperar Contraseña - AppSalon', $emailBody);
                }

                // Siempre mostrar éxito por seguridad (no revelar si el email existe)
                $success = true;
            }
        }

        $title = 'Recuperar Contraseña';
        $pageTitle = 'Recuperar Contraseña';
        include VIEWS_PATH . '/layout/header.php';
        include VIEWS_PATH . '/auth/forgot-password.php';
        include VIEWS_PATH . '/layout/footer.php';
    }

    /**
     * Restablecer contraseña con token
     */
    public function resetPassword() {
        $errors = [];
        $token = sanitize($_GET['token'] ?? $_POST['token'] ?? '');

        if (empty($token)) {
            setFlashMessage('error', 'Token no válido.');
            redirect('auth/login');
        }

        $user = $this->userModel->findByToken($token);
        if (!$user) {
            setFlashMessage('error', 'Token no válido o expirado.');
            redirect('auth/login');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
                $errors[] = 'Token de seguridad inválido.';
            }

            $password = $_POST['password'] ?? '';
            $password2 = $_POST['password2'] ?? '';

            if (empty($password)) $errors[] = 'La contraseña es obligatoria.';
            if (strlen($password) < 6) $errors[] = 'La contraseña debe tener al menos 6 caracteres.';
            if ($password !== $password2) $errors[] = 'Las contraseñas no coinciden.';

            if (empty($errors)) {
                $this->userModel->update($user['id'], [
                    'password' => $password,
                    'token' => null
                ]);

                setFlashMessage('success', 'Contraseña actualizada correctamente. Ya puedes iniciar sesión.');
                redirect('auth/login');
            }
        }

        $title = 'Restablecer Contraseña';
        $pageTitle = 'Restablecer Contraseña';
        include VIEWS_PATH . '/layout/header.php';
        include VIEWS_PATH . '/auth/reset-password.php';
        include VIEWS_PATH . '/layout/footer.php';
    }
}
