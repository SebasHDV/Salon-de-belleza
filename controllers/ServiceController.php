<?php
/**
 * ServiceController - AppSalon
 * Gestiona el CRUD de servicios y el listado público
 */

require_once MODELS_PATH . '/Service.php';

class ServiceController {
    private $serviceModel;

    public function __construct() {
        $this->serviceModel = new Service();
    }

    /**
     * Listado público de servicios
     */
    public function index() {
        $services = $this->serviceModel->getActive();

        $title = 'Nuestros Servicios';
        $pageTitle = 'Nuestros Servicios';
        include VIEWS_PATH . '/layout/header.php';
        include VIEWS_PATH . '/services/index.php';
        include VIEWS_PATH . '/layout/footer.php';
    }

    /**
     * Listado de servicios para admin
     */
    public function adminIndex() {
        requireAdmin();

        $page = (int)($_GET['pg'] ?? 1);
        $totalServices = $this->serviceModel->count();
        $pagination = paginate($totalServices, $page, 10);
        $services = $this->serviceModel->getAll($pagination['per_page'], $pagination['offset']);

        $title = 'Gestión de Servicios';
        $pageTitle = 'Gestión de Servicios';
        include VIEWS_PATH . '/layout/header.php';
        include VIEWS_PATH . '/services/admin-index.php';
        include VIEWS_PATH . '/layout/footer.php';
    }

    /**
     * Crear nuevo servicio
     */
    public function create() {
        requireAdmin();

        $errors = [];
        $data = [
            'nombre' => '',
            'descripcion' => '',
            'precio' => '',
            'duracion' => '',
            'activo' => 1
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
                $errors[] = 'Token de seguridad inválido.';
            }

            $data['nombre'] = sanitize($_POST['nombre'] ?? '');
            $data['descripcion'] = sanitize($_POST['descripcion'] ?? '');
            $data['precio'] = floatval($_POST['precio'] ?? 0);
            $data['duracion'] = intval($_POST['duracion'] ?? 0);
            $data['activo'] = isset($_POST['activo']) ? 1 : 0;

            // Validaciones
            if (empty($data['nombre'])) $errors[] = 'El nombre del servicio es obligatorio.';
            if (strlen($data['nombre']) > 100) $errors[] = 'El nombre no puede exceder 100 caracteres.';
            if ($data['precio'] <= 0) $errors[] = 'El precio debe ser mayor a 0.';
            if ($data['duracion'] <= 0) $errors[] = 'La duración debe ser mayor a 0 minutos.';
            if ($data['duracion'] > 480) $errors[] = 'La duración no puede exceder 8 horas (480 minutos).';

            if (empty($errors)) {
                $result = $this->serviceModel->create($data);
                if ($result) {
                    setFlashMessage('success', 'Servicio creado exitosamente.');
                    redirect('services/adminIndex');
                } else {
                    $errors[] = 'Error al crear el servicio.';
                }
            }
        }

        $title = 'Nuevo Servicio';
        $pageTitle = 'Nuevo Servicio';
        include VIEWS_PATH . '/layout/header.php';
        include VIEWS_PATH . '/services/create.php';
        include VIEWS_PATH . '/layout/footer.php';
    }

    /**
     * Editar servicio existente
     */
    public function edit($id = null) {
        requireAdmin();

        $id = $id ?? ($_GET['id'] ?? null);
        if (!$id) {
            setFlashMessage('error', 'Servicio no encontrado.');
            redirect('services/adminIndex');
        }

        $service = $this->serviceModel->findById($id);
        if (!$service) {
            setFlashMessage('error', 'Servicio no encontrado.');
            redirect('services/adminIndex');
        }

        $errors = [];
        $data = $service;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
                $errors[] = 'Token de seguridad inválido.';
            }

            $data['nombre'] = sanitize($_POST['nombre'] ?? '');
            $data['descripcion'] = sanitize($_POST['descripcion'] ?? '');
            $data['precio'] = floatval($_POST['precio'] ?? 0);
            $data['duracion'] = intval($_POST['duracion'] ?? 0);
            $data['activo'] = isset($_POST['activo']) ? 1 : 0;

            if (empty($data['nombre'])) $errors[] = 'El nombre del servicio es obligatorio.';
            if ($data['precio'] <= 0) $errors[] = 'El precio debe ser mayor a 0.';
            if ($data['duracion'] <= 0) $errors[] = 'La duración debe ser mayor a 0 minutos.';

            if (empty($errors)) {
                $result = $this->serviceModel->update($id, $data);
                if ($result) {
                    setFlashMessage('success', 'Servicio actualizado exitosamente.');
                    redirect('services/adminIndex');
                } else {
                    $errors[] = 'Error al actualizar el servicio.';
                }
            }
        }

        $title = 'Editar Servicio';
        $pageTitle = 'Editar Servicio';
        include VIEWS_PATH . '/layout/header.php';
        include VIEWS_PATH . '/services/edit.php';
        include VIEWS_PATH . '/layout/footer.php';
    }

    /**
     * Eliminar servicio
     */
    public function delete($id = null) {
        requireAdmin();
        
        $id = $id ?? ($_POST['id'] ?? null);
        if (!$id) {
            setFlashMessage('error', 'Servicio no encontrado.');
            redirect('services/adminIndex');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
                setFlashMessage('error', 'Token de seguridad inválido.');
                redirect('services/adminIndex');
            }

            $result = $this->serviceModel->delete($id);
            if ($result) {
                setFlashMessage('success', 'Servicio eliminado exitosamente.');
            } else {
                setFlashMessage('error', 'Error al eliminar el servicio.');
            }
        }
        
        redirect('services/adminIndex');
    }

    /**
     * API: Obtener todos los servicios activos (JSON)
     */
    public function apiIndex() {
        $services = $this->serviceModel->getActive();
        jsonResponse(['success' => true, 'data' => $services]);
    }
}
