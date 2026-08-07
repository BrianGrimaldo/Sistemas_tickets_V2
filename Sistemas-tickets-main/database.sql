CREATE DATABASE IF NOT EXISTS `sistemas_tickets` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `sistemas_tickets`;

-- Tabla de Usuarios/Trabajadores
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nombre` VARCHAR(100) NOT NULL,
  `correo` VARCHAR(100) UNIQUE NOT NULL,
  `contrasena` VARCHAR(255) NOT NULL,
  `puesto` VARCHAR(100) NOT NULL,
  `disponibilidad` VARCHAR(30) NOT NULL DEFAULT 'Disponible',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de Tickets
CREATE TABLE IF NOT EXISTS `tickets` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `consecutivo` VARCHAR(50) UNIQUE NOT NULL,
  `nombre_solicitante` VARCHAR(150) NOT NULL,
  `empresa` VARCHAR(100) NOT NULL,
  `correo_solicitante` VARCHAR(100) NOT NULL,
  `telefono_solicitante` VARCHAR(20) NULL,
  `area` VARCHAR(50) NOT NULL,
  `descripcion_soporte` TEXT NOT NULL,
  `prioridad` VARCHAR(20) NOT NULL,
  `estado` VARCHAR(30) NOT NULL DEFAULT 'Abierto',
  `descripcion_solucion` TEXT NULL,
  `tipo_solicitud` VARCHAR(100) NOT NULL,
  `evidencia` TEXT NULL,
  `evidencia_solucion` TEXT NULL,
  `trabajador_id` INT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `resolved_at` TIMESTAMP NULL DEFAULT NULL,
  FOREIGN KEY (`trabajador_id`) REFERENCES `usuarios`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insertar usuario administrador inicial (Contraseña: admin123)
INSERT INTO `usuarios` (`nombre`, `correo`, `contrasena`, `puesto`) VALUES
('Administrador', 'sistemas@einsursupply.com', '$2y$10$FyZvypMPd0cBkWA02CPLi.Ocgk3tiLrbHkmGe25ZSz.svROAzOsNy', 'Administrador de TI')
ON DUPLICATE KEY UPDATE `id`=`id`;

-- Tabla de Mensajes (Chat de Tickets)
CREATE TABLE IF NOT EXISTS `ticket_mensajes` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `ticket_id` INT NOT NULL,
  `remitente` ENUM('solicitante', 'soporte') NOT NULL,
  `nombre_remitente` VARCHAR(100) NOT NULL,
  `mensaje` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `leido` TINYINT DEFAULT 0,
  FOREIGN KEY (`ticket_id`) REFERENCES `tickets`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de Notificaciones de Nuevos Tickets para Trabajadores
CREATE TABLE IF NOT EXISTS `notificaciones_nuevos_tickets` (
  `usuario_id` INT NOT NULL,
  `ticket_id` INT NOT NULL,
  `leido` TINYINT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`usuario_id`, `ticket_id`),
  FOREIGN KEY (`usuario_id`) REFERENCES `usuarios`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`ticket_id`) REFERENCES `tickets`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de Historial de Cambios de Tickets
CREATE TABLE IF NOT EXISTS `ticket_historial` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `ticket_id` INT NOT NULL,
  `usuario_id` INT NULL,
  `accion` VARCHAR(100) NOT NULL,
  `campo` VARCHAR(50) NULL,
  `valor_anterior` TEXT NULL,
  `valor_nuevo` TEXT NULL,
  `descripcion` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`ticket_id`) REFERENCES `tickets`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`usuario_id`) REFERENCES `usuarios`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de Tickets Internos de los Trabajadores
CREATE TABLE IF NOT EXISTS `tickets_internos` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `consecutivo` VARCHAR(50) UNIQUE NOT NULL,
  `titulo` VARCHAR(255) NOT NULL,
  `descripcion` TEXT NOT NULL,
  `trabajador_id` INT NOT NULL,
  `estado` VARCHAR(50) NOT NULL DEFAULT 'En proceso',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `resolved_at` TIMESTAMP NULL DEFAULT NULL,
  FOREIGN KEY (`trabajador_id`) REFERENCES `usuarios`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
