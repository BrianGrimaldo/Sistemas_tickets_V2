<?php
require_once __DIR__ . '/../config/database.php';

class TicketHistorial {
    private $db;

    public function __construct() {
        $this->db = Database::connect();
        
        // Auto-migration: check if ticket_historial table exists, if not create it
        try {
            $stmt = $this->db->query("SHOW TABLES LIKE 'ticket_historial'");
            if ($stmt->rowCount() == 0) {
                $this->db->exec("
                    CREATE TABLE `ticket_historial` (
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
                ");
            }
        } catch (PDOException $e) {
            // Silently ignore or log
        }
    }

    /**
     * Registra un cambio en el historial de un ticket.
     */
    public function registrar($ticketId, $usuarioId, $accion, $campo, $valorAnterior, $valorNuevo, $descripcion) {
        $stmt = $this->db->prepare("
            INSERT INTO ticket_historial (ticket_id, usuario_id, accion, campo, valor_anterior, valor_nuevo, descripcion)
            VALUES (:ticket_id, :usuario_id, :accion, :campo, :valor_anterior, :valor_nuevo, :descripcion)
        ");
        return $stmt->execute([
            'ticket_id' => $ticketId,
            'usuario_id' => $usuarioId ?: null,
            'accion' => $accion,
            'campo' => $campo ?: null,
            'valor_anterior' => $valorAnterior,
            'valor_nuevo' => $valorNuevo,
            'descripcion' => $descripcion
        ]);
    }

    /**
     * Obtiene todo el historial de cambios de un ticket, incluyendo el nombre del usuario.
     */
    public function getByTicketId($ticketId) {
        $stmt = $this->db->prepare("
            SELECT h.*, u.nombre as usuario_nombre, u.puesto as usuario_puesto
            FROM ticket_historial h
            LEFT JOIN usuarios u ON h.usuario_id = u.id
            WHERE h.ticket_id = :ticket_id
            ORDER BY h.created_at ASC, h.id ASC
        ");
        $stmt->execute(['ticket_id' => $ticketId]);
        return $stmt->fetchAll();
    }
}
