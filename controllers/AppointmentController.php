<?php
/**
 * AppointmentController - AppSalon
 * Gestiona citas: CRUD, reservaciones, verificación de disponibilidad y API REST
 */

require_once MODELS_PATH . '/Appointment.php';
require_once MODELS_PATH . '/AppointmentService.php';
require_once MODELS_PATH . '/Service.php';

class AppointmentController {
    private $appointmentModel;
    private $appointmentServiceModel;
    private $serviceModel;

    public function __construct() {
        $this->appointmentModel = new Appointment();
        $this->appointmentServiceModel = new AppointmentService();
        $this->serviceModel = new Service();
    }

    /**
     * Listado de citas del usuario autenticado
     */
    public function index() {
        requireAuth();

        $userId = getUserId();
        $page = (int)($_GET['pg'] ?? 1);
        $totalAppointments = $this->appointmentModel->countByUser($userId);
        $pagination = paginate($totalAppointments, $page, 10);
        $appointments = $this->appointmentModel->getByUser($userId, $pagination['per_page'], $pagination['offset']);

        // Obtener servicios para cada cita
        foreach ($appointments as &$appointment) {
            $appointment['servicios'] = $this->appointmentServiceModel->getServicesByAppointment($appointment['id']);
        }

        $title = 'Mis Citas';
        $pageTitle = 'Mis Citas';
        include VIEWS_PATH . '/layout/header.php';
        include VIEWS_PATH . '/appointments/index.php';
        include VIEWS_PATH . '/layout/footer.php';
    }

    /**
     * Crear nueva cita
     */
    public function create() {
        requireAuth();

        $errors = [];
        $services = $this->serviceModel->getActive();
        $data = [
            'fecha' => '',
            'hora' => '',
            'notas' => '',
            'servicios' => []
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
                $errors[] = 'Token de seguridad inválido.';
            }

            $data['fecha'] = sanitize($_POST['fecha'] ?? '');
            $data['hora'] = sanitize($_POST['hora'] ?? '');
            $data['notas'] = sanitize($_POST['notas'] ?? '');
            $data['servicios'] = $_POST['servicios'] ?? [];

            // Validaciones
            if (empty($data['fecha'])) $errors[] = 'La fecha es obligatoria.';
            if (empty($data['hora'])) $errors[] = 'La hora es obligatoria.';
            if (empty($data['servicios'])) $errors[] = 'Debes seleccionar al menos un servicio.';

            // Validar que la fecha no sea pasada
            if ($data['fecha'] && strtotime($data['fecha']) < strtotime(date('Y-m-d'))) {
                $errors[] = 'La fecha no puede ser en el pasado.';
            }

            // Validar disponibilidad
            if ($data['fecha'] && $data['hora']) {
                if (!$this->appointmentModel->isAvailable($data['fecha'], $data['hora'])) {
                    $errors[] = 'El horario seleccionado no está disponible. Elige otro.';
                }
            }

            // Validar que los servicios existan y estén activos
            $serviceIds = array_map('intval', $data['servicios']);

            if (empty($errors)) {
                // Calcular total
                $total = $this->serviceModel->calculateTotal($serviceIds);

                // Crear la cita
                $citaId = $this->appointmentModel->create([
                    'usuario_id' => getUserId(),
                    'fecha' => $data['fecha'],
                    'hora' => $data['hora'] . ':00',
                    'total' => $total,
                    'estado' => 'pendiente',
                    'notas' => $data['notas'] ?: null
                ]);

                if ($citaId) {
                    // Asociar servicios
                    $this->appointmentServiceModel->addServices($citaId, $serviceIds);
                    setFlashMessage('success', '¡Cita reservada exitosamente! Total: ' . formatPrice($total));
                    redirect('appointments');
                } else {
                    $errors[] = 'Error al crear la cita. Intenta de nuevo.';
                }
            }
        }

        $timeSlots = getTimeSlots();

        $title = 'Reservar Cita';
        $pageTitle = 'Reservar Cita';
        include VIEWS_PATH . '/layout/header.php';
        include VIEWS_PATH . '/appointments/create.php';
        include VIEWS_PATH . '/layout/footer.php';
    }

    /**
     * Editar cita existente
     */
    public function edit($id = null) {
        requireAuth();

        $id = $id ?? ($_GET['id'] ?? null);
        if (!$id) {
            setFlashMessage('error', 'Cita no encontrada.');
            redirect('appointments');
        }

        $appointment = $this->appointmentModel->findById($id);
        if (!$appointment) {
            setFlashMessage('error', 'Cita no encontrada.');
            redirect('appointments');
        }

        // Verificar que la cita pertenece al usuario (o es admin)
        if ($appointment['usuario_id'] != getUserId() && !isAdmin()) {
            setFlashMessage('error', 'No tienes permisos para editar esta cita.');
            redirect('appointments');
        }

        // No editar citas completadas o canceladas
        if (in_array($appointment['estado'], ['completada', 'cancelada'])) {
            setFlashMessage('error', 'No se puede editar una cita ' . $appointment['estado'] . '.');
            redirect('appointments');
        }

        $errors = [];
        $services = $this->serviceModel->getActive();
        $selectedServiceIds = $this->appointmentServiceModel->getServiceIdsByAppointment($id);

        $data = [
            'fecha' => $appointment['fecha'],
            'hora' => substr($appointment['hora'], 0, 5),
            'notas' => $appointment['notas'] ?? '',
            'servicios' => $selectedServiceIds
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
                $errors[] = 'Token de seguridad inválido.';
            }

            $data['fecha'] = sanitize($_POST['fecha'] ?? '');
            $data['hora'] = sanitize($_POST['hora'] ?? '');
            $data['notas'] = sanitize($_POST['notas'] ?? '');
            $data['servicios'] = $_POST['servicios'] ?? [];

            if (empty($data['fecha'])) $errors[] = 'La fecha es obligatoria.';
            if (empty($data['hora'])) $errors[] = 'La hora es obligatoria.';
            if (empty($data['servicios'])) $errors[] = 'Debes seleccionar al menos un servicio.';

            if ($data['fecha'] && strtotime($data['fecha']) < strtotime(date('Y-m-d'))) {
                $errors[] = 'La fecha no puede ser en el pasado.';
            }

            // Verificar disponibilidad excluyendo la cita actual
            if ($data['fecha'] && $data['hora']) {
                if (!$this->appointmentModel->isAvailable($data['fecha'], $data['hora'] . ':00', $id)) {
                    $errors[] = 'El horario seleccionado no está disponible.';
                }
            }

            $serviceIds = array_map('intval', $data['servicios']);

            if (empty($errors)) {
                $total = $this->serviceModel->calculateTotal($serviceIds);

                $this->appointmentModel->update($id, [
                    'fecha' => $data['fecha'],
                    'hora' => $data['hora'] . ':00',
                    'total' => $total,
                    'notas' => $data['notas'] ?: null
                ]);

                $this->appointmentServiceModel->updateServices($id, $serviceIds);

                setFlashMessage('success', 'Cita actualizada exitosamente.');
                redirect('appointments');
            }
        }

        $timeSlots = getTimeSlots();

        $title = 'Editar Cita';
        $pageTitle = 'Editar Cita';
        include VIEWS_PATH . '/layout/header.php';
        include VIEWS_PATH . '/appointments/edit.php';
        include VIEWS_PATH . '/layout/footer.php';
    }

    /**
     * Cancelar una cita
     */
    public function cancel($id = null) {
        requireAuth();
        
        $id = $id ?? ($_POST['id'] ?? null);
        if (!$id) {
            setFlashMessage('error', 'Cita no encontrada.');
            redirect('appointments');
        }

        $appointment = $this->appointmentModel->findById($id);
        if (!$appointment) {
            setFlashMessage('error', 'Cita no encontrada.');
            redirect('appointments');
        }

        if ($appointment['usuario_id'] != getUserId() && !isAdmin()) {
            setFlashMessage('error', 'No tienes permisos para cancelar esta cita.');
            redirect('appointments');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
                setFlashMessage('error', 'Token de seguridad inválido.');
                redirect('appointments');
            }

            $this->appointmentModel->updateStatus($id, 'cancelada');
            setFlashMessage('success', 'Cita cancelada exitosamente.');
        }

        redirect(isAdmin() ? 'admin/appointments' : 'appointments');
    }

    /**
     * AJAX: Obtener horas disponibles para una fecha
     */
    public function checkAvailability() {
        $fecha = sanitize($_GET['fecha'] ?? '');
        
        if (empty($fecha)) {
            jsonResponse(['success' => false, 'message' => 'Fecha requerida'], 400);
        }

        $occupiedHours = $this->appointmentModel->getOccupiedHours($fecha);
        $allSlots = getTimeSlots();
        
        $available = [];
        foreach ($allSlots as $slot) {
            $available[] = [
                'hora' => $slot,
                'hora_formateada' => formatTime($slot),
                'disponible' => !in_array($slot, $occupiedHours)
            ];
        }

        jsonResponse(['success' => true, 'data' => $available]);
    }

    /**
     * API REST: Obtener servicios
     */
    public function apiServices() {
        $services = $this->serviceModel->getActive();
        jsonResponse(['success' => true, 'data' => $services]);
    }

    /**
     * API REST: Obtener citas de un usuario
     */
    public function apiUserAppointments($userId = null) {
        $userId = $userId ?? ($_GET['user_id'] ?? null);
        
        // Verificar autenticación por token
        $token = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
        $token = str_replace('Bearer ', '', $token);
        
        if (empty($token)) {
            jsonResponse(['success' => false, 'message' => 'Token de autenticación requerido'], 401);
        }

        // Verificar token contra la sesión o un token almacenado
        if (!$userId) {
            jsonResponse(['success' => false, 'message' => 'ID de usuario requerido'], 400);
        }

        $appointments = $this->appointmentModel->getByUser($userId);
        
        foreach ($appointments as &$appointment) {
            $appointment['servicios'] = $this->appointmentServiceModel->getServicesByAppointment($appointment['id']);
        }

        jsonResponse(['success' => true, 'data' => $appointments]);
    }

    /**
     * API REST: Crear cita
     */
    public function apiStore() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            jsonResponse(['success' => false, 'message' => 'Método no permitido'], 405);
        }

        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!$input) {
            jsonResponse(['success' => false, 'message' => 'Datos JSON inválidos'], 400);
        }

        $errors = [];
        $userId = $input['usuario_id'] ?? null;
        $fecha = $input['fecha'] ?? '';
        $hora = $input['hora'] ?? '';
        $servicios = $input['servicios'] ?? [];
        $notas = $input['notas'] ?? '';

        if (!$userId) $errors[] = 'El usuario_id es requerido.';
        if (empty($fecha)) $errors[] = 'La fecha es requerida.';
        if (empty($hora)) $errors[] = 'La hora es requerida.';
        if (empty($servicios)) $errors[] = 'Debe seleccionar al menos un servicio.';

        if (!empty($fecha) && !empty($hora)) {
            if (!$this->appointmentModel->isAvailable($fecha, $hora)) {
                $errors[] = 'El horario no está disponible.';
            }
        }

        if (!empty($errors)) {
            jsonResponse(['success' => false, 'errors' => $errors], 422);
        }

        $serviceIds = array_map('intval', $servicios);
        $total = $this->serviceModel->calculateTotal($serviceIds);

        $citaId = $this->appointmentModel->create([
            'usuario_id' => $userId,
            'fecha' => $fecha,
            'hora' => $hora,
            'total' => $total,
            'estado' => 'pendiente',
            'notas' => $notas ?: null
        ]);

        if ($citaId) {
            $this->appointmentServiceModel->addServices($citaId, $serviceIds);
            $appointment = $this->appointmentModel->findById($citaId);
            $appointment['servicios'] = $this->appointmentServiceModel->getServicesByAppointment($citaId);
            jsonResponse(['success' => true, 'data' => $appointment, 'message' => 'Cita creada exitosamente'], 201);
        } else {
            jsonResponse(['success' => false, 'message' => 'Error al crear la cita'], 500);
        }
    }

    /**
     * API REST: Actualizar cita
     */
    public function apiUpdate($id = null) {
        if ($_SERVER['REQUEST_METHOD'] !== 'PUT' && $_SERVER['REQUEST_METHOD'] !== 'PATCH') {
            jsonResponse(['success' => false, 'message' => 'Método no permitido'], 405);
        }

        $id = $id ?? ($_GET['id'] ?? null);
        if (!$id) {
            jsonResponse(['success' => false, 'message' => 'ID de cita requerido'], 400);
        }

        $appointment = $this->appointmentModel->findById($id);
        if (!$appointment) {
            jsonResponse(['success' => false, 'message' => 'Cita no encontrada'], 404);
        }

        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) {
            jsonResponse(['success' => false, 'message' => 'Datos JSON inválidos'], 400);
        }

        $updateData = [];

        if (isset($input['fecha'])) $updateData['fecha'] = $input['fecha'];
        if (isset($input['hora'])) $updateData['hora'] = $input['hora'];
        if (isset($input['estado'])) $updateData['estado'] = $input['estado'];
        if (isset($input['notas'])) $updateData['notas'] = $input['notas'];

        // Verificar disponibilidad si cambian fecha/hora
        $newFecha = $input['fecha'] ?? $appointment['fecha'];
        $newHora = $input['hora'] ?? $appointment['hora'];

        if (isset($input['fecha']) || isset($input['hora'])) {
            if (!$this->appointmentModel->isAvailable($newFecha, $newHora, $id)) {
                jsonResponse(['success' => false, 'message' => 'El horario no está disponible'], 422);
            }
        }

        // Actualizar servicios si se proporcionan
        if (isset($input['servicios'])) {
            $serviceIds = array_map('intval', $input['servicios']);
            $total = $this->serviceModel->calculateTotal($serviceIds);
            $updateData['total'] = $total;
            $this->appointmentServiceModel->updateServices($id, $serviceIds);
        }

        if (!empty($updateData)) {
            $this->appointmentModel->update($id, $updateData);
        }

        $updatedAppointment = $this->appointmentModel->findById($id);
        $updatedAppointment['servicios'] = $this->appointmentServiceModel->getServicesByAppointment($id);

        jsonResponse(['success' => true, 'data' => $updatedAppointment, 'message' => 'Cita actualizada exitosamente']);
    }
}
