-- =============================================
-- AppSalon - Sistema de Gestión de Citas
-- Script SQL Completo
-- =============================================

-- Crear base de datos
CREATE DATABASE IF NOT EXISTS appsalon_mvc_php CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE appsalon_mvc_php;

-- =============================================
-- Tabla: usuarios
-- =============================================
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(60) NOT NULL,
    apellido VARCHAR(60) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    telefono VARCHAR(20) DEFAULT NULL,
    token VARCHAR(64) DEFAULT NULL,
    confirmado TINYINT(1) NOT NULL DEFAULT 0,
    admin TINYINT(1) NOT NULL DEFAULT 0,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Tabla: servicios
-- =============================================
CREATE TABLE IF NOT EXISTS servicios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT DEFAULT NULL,
    precio DECIMAL(10,2) NOT NULL,
    duracion INT NOT NULL COMMENT 'Duración en minutos',
    activo TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Tabla: citas
-- =============================================
CREATE TABLE IF NOT EXISTS citas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    fecha DATE NOT NULL,
    hora TIME NOT NULL,
    total DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    estado ENUM('pendiente','confirmada','completada','cancelada') NOT NULL DEFAULT 'pendiente',
    notas TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_citas_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE ON UPDATE CASCADE,
    INDEX idx_fecha (fecha),
    INDEX idx_estado (estado),
    INDEX idx_usuario (usuario_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Tabla: citas_servicios (pivote)
-- =============================================
CREATE TABLE IF NOT EXISTS citas_servicios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cita_id INT NOT NULL,
    servicio_id INT NOT NULL,
    CONSTRAINT fk_cs_cita FOREIGN KEY (cita_id) REFERENCES citas(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_cs_servicio FOREIGN KEY (servicio_id) REFERENCES servicios(id) ON DELETE CASCADE ON UPDATE CASCADE,
    UNIQUE KEY unique_cita_servicio (cita_id, servicio_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Datos de prueba: Usuarios
-- =============================================
-- Contraseña: password123 (hash generado con password_hash)
INSERT INTO usuarios (nombre, apellido, email, password, telefono, confirmado, admin, activo) VALUES
('Admin', 'AppSalon', 'admin@appsalon.com', '$2y$10$2AavkroAt2EEhgSxHDIGzulRWO.z4YKST.CqhyJI2q/RkGO3PP5vO', '5551234567', 1, 1, 1),
('Juan', 'Pérez', 'cliente@appsalon.com', '$2y$10$2AavkroAt2EEhgSxHDIGzulRWO.z4YKST.CqhyJI2q/RkGO3PP5vO', '5559876543', 1, 0, 1);

-- =============================================
-- Datos de prueba: Servicios
-- =============================================
INSERT INTO servicios (nombre, descripcion, precio, duracion) VALUES
('Corte de Cabello', 'Corte profesional personalizado para damas y caballeros. Incluye lavado y secado.', 150.00, 45),
('Tinte Completo', 'Coloración completa con productos de alta calidad. Incluye evaluación de color y cuidado post-tinte.', 450.00, 120),
('Manicure & Pedicure', 'Tratamiento completo de uñas para manos y pies. Incluye limado, cutículas y esmaltado.', 250.00, 90),
('Tratamiento Capilar', 'Hidratación profunda, keratina o botox capilar según necesidad del cliente.', 350.00, 60),
('Maquillaje Profesional', 'Maquillaje para eventos especiales, sesiones fotográficas o uso diario. Incluye asesoría de imagen.', 500.00, 75),
('Depilación con Cera', 'Depilación profesional con cera para diferentes zonas del cuerpo.', 200.00, 45),
('Peinado para Evento', 'Peinado especial para bodas, XV años, graduaciones y eventos formales.', 600.00, 90),
('Barba y Bigote', 'Arreglo profesional de barba y bigote. Incluye perfilado y aceite hidratante.', 120.00, 30);

-- =============================================
-- Datos de prueba: Citas
-- =============================================
INSERT INTO citas (usuario_id, fecha, hora, total, estado, notas) VALUES
(2, CURDATE(), '10:00:00', 400.00, 'confirmada', 'Primera visita del cliente'),
(2, CURDATE(), '14:00:00', 250.00, 'pendiente', NULL),
(2, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '11:00:00', 600.00, 'pendiente', 'Evento el fin de semana');

-- =============================================
-- Datos de prueba: Citas-Servicios
-- =============================================
INSERT INTO citas_servicios (cita_id, servicio_id) VALUES
(1, 1), -- Cita 1: Corte de Cabello
(1, 4), -- Cita 1: Tratamiento Capilar
(2, 3), -- Cita 2: Manicure & Pedicure
(3, 7); -- Cita 3: Peinado para Evento
