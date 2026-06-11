<?php
require_once __DIR__ . '/../config/database.php';

class TicketMensaje {
    private $db;

    public function __construct() {
        $this->db = Database::connect();
        
        // Auto-migration: check if ticket_mensajes table exists, if not create it
        try {
            $stmt = $this->db->query("SHOW TABLES LIKE 'ticket_mensajes'");
            if ($stmt->rowCount() == 0) {
                $this->db->exec("
                    CREATE TABLE `ticket_mensajes` (
                      `id` INT AUTO_INCREMENT PRIMARY KEY,
                      `ticket_id` INT NOT NULL,
                      `remitente` ENUM('solicitante', 'soporte') NOT NULL,
                      `nombre_remitente` VARCHAR(100) NOT NULL,
                      `mensaje` TEXT NOT NULL,
                      `archivo` VARCHAR(255) NULL,
                      `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                      `leido` TINYINT DEFAULT 0,
                      FOREIGN KEY (`ticket_id`) REFERENCES `tickets`(`id`) ON DELETE CASCADE
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
                ");
            }
        } catch (PDOException $e) {
            // Silently ignore or handle
        }

        // Auto-migration to add archivo if it doesn't exist
        try {
            $stmt = $this->db->query("SHOW COLUMNS FROM ticket_mensajes LIKE 'archivo'");
            if (!$stmt->fetch()) {
                $this->db->exec("ALTER TABLE ticket_mensajes ADD COLUMN archivo VARCHAR(255) NULL AFTER mensaje");
            }
        } catch (Exception $e) {
            // Silence if already exists or fails silently
        }
    }

    public function create($ticketId, $remitente, $nombreRemitente, $mensaje, $archivo = null) {
        $stmt = $this->db->prepare("
            INSERT INTO ticket_mensajes (ticket_id, remitente, nombre_remitente, mensaje, archivo) 
            VALUES (:ticket_id, :remitente, :nombre_remitente, :mensaje, :archivo)
        ");
        return $stmt->execute([
            'ticket_id' => $ticketId,
            'remitente' => $remitente,
            'nombre_remitente' => $nombreRemitente,
            'mensaje' => $mensaje,
            'archivo' => $archivo
        ]);
    }

    public function getMensajesPorTicket($ticketId) {
        $stmt = $this->db->prepare("
            SELECT * FROM ticket_mensajes 
            WHERE ticket_id = :ticket_id 
            ORDER BY id ASC
        ");
        $stmt->execute(['ticket_id' => $ticketId]);
        return $stmt->fetchAll();
    }

    public function getNuevosMensajes($ticketId, $lastMessageId, $remitenteDestinatario) {
        $stmt = $this->db->prepare("
            SELECT * FROM ticket_mensajes 
            WHERE ticket_id = :ticket_id AND id > :last_message_id
            ORDER BY id ASC
        ");
        $stmt->execute([
            'ticket_id' => $ticketId,
            'last_message_id' => $lastMessageId
        ]);
        return $stmt->fetchAll();
    }

    public function marcarComoLeidos($ticketId, $remitenteDestinatario) {
        $stmt = $this->db->prepare("
            UPDATE ticket_mensajes 
            SET leido = 1 
            WHERE ticket_id = :ticket_id AND remitente = :remitente_destinatario AND leido = 0
        ");
        return $stmt->execute([
            'ticket_id' => $ticketId,
            'remitente_destinatario' => $remitenteDestinatario
        ]);
    }

    /**
     * Cuenta mensajes no leídos de solicitantes en tickets asignados a un trabajador específico.
     */
    public function getUnreadCountByWorker($trabajadorId) {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) as total
            FROM ticket_mensajes m
            INNER JOIN tickets t ON m.ticket_id = t.id
            WHERE t.trabajador_id = :trabajador_id
              AND m.remitente = 'solicitante'
              AND m.leido = 0
        ");
        $stmt->execute(['trabajador_id' => $trabajadorId]);
        $row = $stmt->fetch();
        return (int)($row['total'] ?? 0);
    }

    /**
     * Obtiene el detalle de mensajes no leídos agrupados por ticket para un trabajador.
     */
    public function getUnreadDetailsByWorker($trabajadorId) {
        $stmt = $this->db->prepare("
            SELECT t.id as ticket_id, t.consecutivo, t.nombre_solicitante,
                   COUNT(m.id) as unread_count,
                   MAX(m.created_at) as last_message_at,
                   (SELECT m2.mensaje FROM ticket_mensajes m2 
                    WHERE m2.ticket_id = t.id AND m2.remitente = 'solicitante' AND m2.leido = 0 
                    ORDER BY m2.id DESC LIMIT 1) as last_message
            FROM ticket_mensajes m
            INNER JOIN tickets t ON m.ticket_id = t.id
            WHERE t.trabajador_id = :trabajador_id
              AND m.remitente = 'solicitante'
              AND m.leido = 0
            GROUP BY t.id
            ORDER BY last_message_at DESC
            LIMIT 10
        ");
        $stmt->execute(['trabajador_id' => $trabajadorId]);
        return $stmt->fetchAll();
    }

    /**
     * Marca como leídos todos los mensajes de solicitantes en tickets asignados a un trabajador.
     */
    public function marcarTodosComoLeidosPorTrabajador($trabajadorId) {
        $stmt = $this->db->prepare("
            UPDATE ticket_mensajes m
            INNER JOIN tickets t ON m.ticket_id = t.id
            SET m.leido = 1
            WHERE t.trabajador_id = :trabajador_id
              AND m.remitente = 'solicitante'
              AND m.leido = 0
        ");
        return $stmt->execute(['trabajador_id' => $trabajadorId]);
    }
}
