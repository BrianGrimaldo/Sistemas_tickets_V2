<?php
require_once __DIR__ . '/../config/database.php';

class TicketInterno {
    private $db;

    public function __construct() {
        $this->db = Database::connect();
        
        // Auto-migration: check if tickets_internos table exists, if not create it
        try {
            $stmt = $this->db->query("SHOW TABLES LIKE 'tickets_internos'");
            if ($stmt->rowCount() == 0) {
                $this->db->exec("
                    CREATE TABLE `tickets_internos` (
                      `id` INT AUTO_INCREMENT PRIMARY KEY,
                      `consecutivo` VARCHAR(50) UNIQUE NOT NULL,
                      `titulo` VARCHAR(255) NOT NULL,
                      `descripcion` TEXT NOT NULL,
                      `trabajador_id` INT NOT NULL,
                      `estado` VARCHAR(50) NOT NULL DEFAULT 'En proceso',
                      `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                      `resumed_at` TIMESTAMP NULL DEFAULT NULL,
                      `acumulado_segundos` INT DEFAULT 0,
                      `resolved_at` TIMESTAMP NULL DEFAULT NULL,
                      FOREIGN KEY (`trabajador_id`) REFERENCES `usuarios`(`id`) ON DELETE CASCADE
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
                ");
            } else {
                // Agregar columnas si no existen
                $stmtCol = $this->db->query("SHOW COLUMNS FROM `tickets_internos` LIKE 'resumed_at'");
                if ($stmtCol->rowCount() == 0) {
                    $this->db->exec("ALTER TABLE `tickets_internos` ADD COLUMN `resumed_at` TIMESTAMP NULL DEFAULT NULL AFTER `created_at`");
                    $this->db->exec("UPDATE `tickets_internos` SET `resumed_at` = `created_at` WHERE `resumed_at` IS NULL");
                }
                $stmtCol2 = $this->db->query("SHOW COLUMNS FROM `tickets_internos` LIKE 'acumulado_segundos'");
                if ($stmtCol2->rowCount() == 0) {
                    $this->db->exec("ALTER TABLE `tickets_internos` ADD COLUMN `acumulado_segundos` INT DEFAULT 0 AFTER `resumed_at`");
                }
            }
        } catch (PDOException $e) {
            // Silently ignore or log
        }
    }

    /**
     * Genera un consecutivo único para ticket interno (ej. INT-2026-001)
     */
    public function generateConsecutivo() {
        $year = date('Y');
        $prefix = "INT-" . $year . "-";
        
        $stmt = $this->db->prepare("SELECT consecutivo FROM tickets_internos WHERE consecutivo LIKE :pattern ORDER BY id DESC LIMIT 1");
        $stmt->execute(['pattern' => $prefix . '%']);
        $last = $stmt->fetch();
        
        $num = 1;
        if ($last) {
            $parts = explode('-', $last['consecutivo']);
            $num = (int)end($parts) + 1;
        }
        
        return $prefix . sprintf('%03d', $num);
    }

    /**
     * Pausa todos los tickets activos de un trabajador específico.
     */
    public function pauseActiveTicketsOfUser($userId, $exceptId = null) {
        $stmt = $this->db->prepare("
            SELECT id FROM tickets_internos 
            WHERE trabajador_id = :userId AND estado = 'En proceso'
            " . ($exceptId ? "AND id != :exceptId" : "") . "
        ");
        $params = ['userId' => $userId];
        if ($exceptId) {
            $params['exceptId'] = $exceptId;
        }
        $stmt->execute($params);
        $activeTickets = $stmt->fetchAll();
        foreach ($activeTickets as $at) {
            $this->pause($at['id']);
        }
    }

    /**
     * Crea un nuevo ticket interno.
     */
    public function create($titulo, $descripcion, $trabajadorId) {
        // Pausar cualquier otra tarea activa primero
        $this->pauseActiveTicketsOfUser($trabajadorId);

        $consecutivo = $this->generateConsecutivo();
        $stmt = $this->db->prepare("
            INSERT INTO tickets_internos (consecutivo, titulo, descripcion, trabajador_id, estado, resumed_at)
            VALUES (:consecutivo, :titulo, :descripcion, :trabajador_id, 'En proceso', NOW())
        ");
        $result = $stmt->execute([
            'consecutivo' => $consecutivo,
            'titulo' => $titulo,
            'descripcion' => $descripcion,
            'trabajador_id' => $trabajadorId
        ]);
        return $result ? $this->db->lastInsertId() : false;
    }

    /**
     * Obtiene un ticket interno por ID.
     */
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM tickets_internos WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Obtiene todos los tickets internos asignados a un trabajador específico.
     */
    public function getAllByTrabajador($trabajadorId) {
        $stmt = $this->db->prepare("
            SELECT * FROM tickets_internos 
            WHERE trabajador_id = :trabajador_id 
            ORDER BY id DESC
        ");
        $stmt->execute(['trabajador_id' => $trabajadorId]);
        return $stmt->fetchAll();
    }

    /**
     * Marca un ticket interno como resuelto.
     */
    public function resolve($id) {
        $ticket = $this->getById($id);
        if (!$ticket) return false;

        $acumulado = (int)$ticket['acumulado_segundos'];
        if ($ticket['estado'] === 'En proceso') {
            $referenceTime = new DateTime($ticket['resumed_at'] ?? $ticket['created_at']);
            $now = new DateTime();
            $diffSeconds = $now->getTimestamp() - $referenceTime->getTimestamp();
            if ($diffSeconds > 0) {
                $acumulado += $diffSeconds;
            }
        }

        $stmt = $this->db->prepare("
            UPDATE tickets_internos 
            SET estado = 'Resuelto', resolved_at = NOW(), acumulado_segundos = :acumulado 
            WHERE id = :id
        ");
        return $stmt->execute([
            'acumulado' => $acumulado,
            'id' => $id
        ]);
    }

    /**
     * Pausa un ticket interno.
     */
    public function pause($id) {
        $ticket = $this->getById($id);
        if (!$ticket || $ticket['estado'] !== 'En proceso') {
            return false;
        }

        $referenceTime = new DateTime($ticket['resumed_at'] ?? $ticket['created_at']);
        $now = new DateTime();
        $diffSeconds = $now->getTimestamp() - $referenceTime->getTimestamp();
        if ($diffSeconds < 0) {
            $diffSeconds = 0;
        }

        $newAcumulado = (int)$ticket['acumulado_segundos'] + $diffSeconds;

        $stmt = $this->db->prepare("
            UPDATE tickets_internos 
            SET estado = 'Pausado', acumulado_segundos = :acumulado 
            WHERE id = :id
        ");
        return $stmt->execute([
            'acumulado' => $newAcumulado,
            'id' => $id
        ]);
    }

    /**
     * Reanuda un ticket interno.
     */
    public function resume($id) {
        $ticket = $this->getById($id);
        if (!$ticket || $ticket['estado'] !== 'Pausado') {
            return false;
        }

        $stmt = $this->db->prepare("
            UPDATE tickets_internos 
            SET estado = 'En proceso', resumed_at = NOW() 
            WHERE id = :id
        ");
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Obtiene los tickets internos activos (En proceso o Pausados) de un trabajador.
     */
    public function getActiveByTrabajador($trabajadorId) {
        $stmt = $this->db->prepare("
            SELECT * FROM tickets_internos 
            WHERE trabajador_id = :trabajador_id AND estado IN ('En proceso', 'Pausado') 
            ORDER BY id DESC
        ");
        $stmt->execute(['trabajador_id' => $trabajadorId]);
        return $stmt->fetchAll();
    }

    /**
     * Obtiene TODOS los tickets internos con el nombre del trabajador.
     * Para vista de equipo completo.
     */
    public function getAllWithTrabajador() {
        $stmt = $this->db->query("
            SELECT ti.*, u.nombre as trabajador_nombre, u.puesto as trabajador_puesto
            FROM tickets_internos ti
            JOIN usuarios u ON ti.trabajador_id = u.id
            ORDER BY ti.estado ASC, ti.id DESC
        ");
        return $stmt->fetchAll();
    }

    /**
     * Obtiene todos los tickets internos activos/pausados de todos los trabajadores con info.
     */
    public function getAllActiveWithTrabajador() {
        $stmt = $this->db->query("
            SELECT ti.*, u.nombre as trabajador_nombre, u.puesto as trabajador_puesto
            FROM tickets_internos ti
            JOIN usuarios u ON ti.trabajador_id = u.id
            WHERE ti.estado IN ('En proceso', 'Pausado')
            ORDER BY ti.estado ASC, ti.id DESC
        ");
        return $stmt->fetchAll();
    }

    /**
     * Retorna el DateTime correspondiente al umbral de cierre automático (6:00 PM) para un ticket.
     */
    public function getAutoCloseThreshold($ticket) {
        $referenceTime = new DateTime($ticket['resumed_at'] ?? $ticket['created_at']);
        $referenceDateStr = $referenceTime->format('Y-m-d');
        $thresholdToday = new DateTime($referenceDateStr . ' 18:00:00');
        
        if ($referenceTime >= $thresholdToday) {
            // Si comenzó después de las 6:00 PM, el umbral es las 6:00 PM del día siguiente
            $thresholdToday->modify('+1 day');
        }
        return $thresholdToday;
    }

    /**
     * Revisa todos los tickets internos activos ('En proceso' o 'Pausado') de todos los usuarios
     * y los cierra automáticamente si ha pasado su umbral de las 6:00 PM.
     */
    public function checkAndAutoCloseTickets() {
        $stmt = $this->db->query("
            SELECT * FROM tickets_internos 
            WHERE estado IN ('En proceso', 'Pausado')
        ");
        $tickets = $stmt->fetchAll();
        
        $now = new DateTime();
        
        foreach ($tickets as $t) {
            $threshold = $this->getAutoCloseThreshold($t);
            if ($now >= $threshold) {
                $acumulado = (int)$t['acumulado_segundos'];
                if ($t['estado'] === 'En proceso') {
                    $referenceTime = new DateTime($t['resumed_at'] ?? $t['created_at']);
                    $diffSeconds = $threshold->getTimestamp() - $referenceTime->getTimestamp();
                    if ($diffSeconds > 0) {
                        $acumulado += $diffSeconds;
                    }
                }
                
                $stmtClose = $this->db->prepare("
                    UPDATE tickets_internos 
                    SET estado = 'Resuelto', resolved_at = :resolved_at, acumulado_segundos = :acumulado
                    WHERE id = :id
                ");
                $stmtClose->execute([
                    'resolved_at' => $threshold->format('Y-m-d H:i:s'),
                    'acumulado' => $acumulado,
                    'id' => $t['id']
                ]);
            }
        }
    }

    /**
     * Calcula los segundos totales de trabajo de un ticket
     */
    public static function getTrabajoSegundos($ticket) {
        $acumulado = (int)($ticket['acumulado_segundos'] ?? 0);
        if ($ticket['estado'] === 'En proceso') {
            $referenceTime = new DateTime($ticket['resumed_at'] ?? $ticket['created_at']);
            $now = new DateTime();
            $diffSeconds = $now->getTimestamp() - $referenceTime->getTimestamp();
            if ($diffSeconds > 0) {
                $acumulado += $diffSeconds;
            }
        }
        // Fallback para tickets resueltos antes de la migración (sin acumulado_segundos)
        if ($ticket['estado'] === 'Resuelto' && $acumulado === 0 && !empty($ticket['resolved_at'])) {
            $createdDt = new DateTime($ticket['created_at']);
            $resolvedDt = new DateTime($ticket['resolved_at']);
            $acumulado = $resolvedDt->getTimestamp() - $createdDt->getTimestamp();
            if ($acumulado < 0) $acumulado = 0;
        }
        return $acumulado;
    }

    /**
     * Formatea segundos en formato legible (ej. 2h 15min)
     */
    public static function formatSegundos($seconds) {
        if ($seconds < 60) {
            return "menos de 1 min";
        }
        $minutes = floor($seconds / 60);
        $hours = floor($minutes / 60);
        $days = floor($hours / 24);

        $minutes = $minutes % 60;
        $hours = $hours % 24;

        if ($days > 0) {
            return "{$days}d {$hours}h";
        } elseif ($hours > 0) {
            return "{$hours}h {$minutes}min";
        } else {
            return "{$minutes} min";
        }
    }
}
