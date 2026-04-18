<?php
/**
 * Header Layout - AppSalon
 * Template principal del sitio con navegación
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="AppSalon - Sistema de Gestión de Citas para Salón de Belleza. Reserva tu cita online.">
    <title><?= isset($title) ? sanitize($title) . ' | ' . APP_NAME : APP_NAME ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Custom Styles -->
    <link href="<?= BASE_URL ?>/css/styles.css" rel="stylesheet">
    
    <?php if (isset($extraCss)): ?>
        <?= $extraCss ?>
    <?php endif; ?>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary-gradient shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center fw-bold" href="<?= BASE_URL ?>/">
                <span class="brand-icon me-2">✂️</span>
                <span class="brand-text"><?= APP_NAME ?></span>
            </a>
            
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>/">
                            <i class="bi bi-scissors me-1"></i> Servicios
                        </a>
                    </li>
                    <?php if (isAuthenticated()): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= BASE_URL ?>/appointments">
                                <i class="bi bi-calendar-check me-1"></i> Mis Citas
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= BASE_URL ?>/appointments/create">
                                <i class="bi bi-calendar-plus me-1"></i> Reservar
                            </a>
                        </li>
                    <?php endif; ?>
                    
                    <?php if (isAdmin()): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-gear me-1"></i> Administración
                            </a>
                            <ul class="dropdown-menu dropdown-menu-dark">
                                <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/dashboard">
                                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                                </a></li>
                                <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/users">
                                    <i class="bi bi-people me-2"></i> Usuarios
                                </a></li>
                                <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/appointments">
                                    <i class="bi bi-calendar3 me-2"></i> Citas
                                </a></li>
                                <li><a class="dropdown-item" href="<?= BASE_URL ?>/services/adminIndex">
                                    <i class="bi bi-list-check me-2"></i> Servicios
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/reports">
                                    <i class="bi bi-graph-up me-2"></i> Reportes
                                </a></li>
                            </ul>
                        </li>
                    <?php endif; ?>
                </ul>

                <ul class="navbar-nav">
                    <?php if (isAuthenticated()): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
                                <div class="user-avatar me-2">
                                    <?= strtoupper(substr(getUserName(), 0, 1)) ?>
                                </div>
                                <?= sanitize(getUserName()) ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark">
                                <li><span class="dropdown-item-text text-muted small">
                                    <?= sanitize($_SESSION['user_email'] ?? '') ?>
                                </span></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="<?= BASE_URL ?>/appointments">
                                    <i class="bi bi-calendar-check me-2"></i> Mis Citas
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="<?= BASE_URL ?>/auth/logout">
                                    <i class="bi bi-box-arrow-right me-2"></i> Cerrar Sesión
                                </a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= BASE_URL ?>/auth/login">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Iniciar Sesión
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-light btn-sm ms-2 rounded-pill px-3" href="<?= BASE_URL ?>/auth/register">
                                <i class="bi bi-person-plus me-1"></i> Registrarse
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container py-4">
            <?php renderFlashMessage(); ?>
