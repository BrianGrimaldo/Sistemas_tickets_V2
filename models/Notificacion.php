<?php
require_once __DIR__ . '/../config/database.php';

class Notificacion {
    private $db;

    public function __construct() {
        $this->db = Database::connect();
        
        // Auto-migration: check if notificaciones_nuevos_tickets table exists, if not create it
        try {
            $stmt = $this->db->query("SHOW TABLES LIKE 'notificaciones_nuevos_tickets'");
            if ($stmt->rowCount() == 0) {
                $this->db->exec("
                    CREATE TABLE `notificaciones_nuevos_tickets` (
                      `usuario_id` INT NOT NULL,
                      `ticket_id` INT NOT NULL,
                      `leido` TINYINT DEFAULT 0,
                      `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                      PRIMARY KEY (`usuario_id`, `ticket_id`),
                      FOREIGN KEY (`usuario_id`) REFERENCES `usuarios`(`id`) ON DELETE CASCADE,
                      FOREIGN KEY (`ticket_id`) REFERENCES `tickets`(`id`) ON DELETE CASCADE
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
                ");
            }
        } catch (PDOException $e) {
            // Silently ignore or log
        }
    }

    /**
     * Crea una notificación de nuevo ticket para todos los trabajadores registrados.
     */
    public function crearNotificacionNuevoTicket($ticketId) {
        // Obtener todos los trabajadores
        $stmt = $this->db->query("SELECT id FROM usuarios");
        $usuarios = $stmt->fetchAll();
        
        if (empty($usuarios)) return;

        $query = "INSERT IGNORE INTO notificaciones_nuevos_tickets (usuario_id, ticket_id, leido) VALUES ";
        $placeholders = [];
        $params = [];
        
        foreach ($usuarios as $index => $u) {
            $placeholders[] = "(:usuario_id_{$index}, :ticket_id_{$index}, 0)";
            $params["usuario_id_{$index}"] = $u['id'];
            $params["ticket_id_{$index}"] = $ticketId;
        }
        
        $query .= implode(', ', $placeholders);
        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
    }

    /**
     * Obtiene la cantidad de notificaciones de nuevos tickets no leídas para un trabajador.
     */
    public function getUnreadNewTicketsCount($usuarioId) {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) as total 
            FROM notificaciones_nuevos_tickets n
            INNER JOIN tickets t ON n.ticket_id = t.id
            WHERE n.usuario_id = :usuario_id AND n.leido = 0
        ");
        $stmt->execute(['usuario_id' => $usuarioId]);
        $row = $stmt->fetch();
        return (int)($row['total'] ?? 0);
    }

    /**
     * Obtiene la lista de notificaciones de nuevos tickets no leídas para un trabajador.
     */
    public function getUnreadNewTicketsDetails($usuarioId) {
        $stmt = $this->db->prepare("
            SELECT n.ticket_id, t.consecutivo, t.nombre_solicitante, t.created_at as last_message_at,
                   'nuevo_ticket' as tipo,
                   1 as unread_count,
                   CONCAT('🎫 Nuevo ticket de ', t.nombre_solicitante, ' - ', t.tipo_solicitud) as last_message
            FROM notificaciones_nuevos_tickets n
            INNER JOIN tickets t ON n.ticket_id = t.id
            WHERE n.usuario_id = :usuario_id AND n.leido = 0
            ORDER BY t.created_at DESC
            LIMIT 10
        ");
        $stmt->execute(['usuario_id' => $usuarioId]);
        return $stmt->fetchAll();
    }

    /**
     * Marca como leída la notificación de nuevo ticket para un trabajador específico.
     */
    public function marcarComoLeida($ticketId, $usuarioId) {
        $stmt = $this->db->prepare("
            UPDATE notificaciones_nuevos_tickets 
            SET leido = 1 
            WHERE ticket_id = :ticket_id AND usuario_id = :usuario_id AND leido = 0
        ");
        return $stmt->execute([
            'ticket_id' => $ticketId,
            'usuario_id' => $usuarioId
        ]);
    }

    /**
     * Marca como leídas TODAS las notificaciones de nuevos tickets para un trabajador específico.
     */
    public function marcarTodasComoLeidas($usuarioId) {
        $stmt = $this->db->prepare("
            UPDATE notificaciones_nuevos_tickets 
            SET leido = 1 
            WHERE usuario_id = :usuario_id AND leido = 0
        ");
        return $stmt->execute([
            'usuario_id' => $usuarioId
        ]);
    }
}
