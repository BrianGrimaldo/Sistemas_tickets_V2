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
                      `resolved_at` TIMESTAMP NULL DEFAULT NULL,
                      FOREIGN KEY (`trabajador_id`) REFERENCES `usuarios`(`id`) ON DELETE CASCADE
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
                ");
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
     * Crea un nuevo ticket interno.
     */
    public function create($titulo, $descripcion, $trabajadorId) {
        $consecutivo = $this->generateConsecutivo();
        $stmt = $this->db->prepare("
            INSERT INTO tickets_internos (consecutivo, titulo, descripcion, trabajador_id, estado)
            VALUES (:consecutivo, :titulo, :descripcion, :trabajador_id, 'En proceso')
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
        $stmt = $this->db->prepare("
            UPDATE tickets_internos 
            SET estado = 'Resuelto', resolved_at = NOW() 
            WHERE id = :id
        ");
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Obtiene los tickets internos activos (En proceso) de un trabajador.
     */
    public function getActiveByTrabajador($trabajadorId) {
        $stmt = $this->db->prepare("
            SELECT * FROM tickets_internos 
            WHERE trabajador_id = :trabajador_id AND estado = 'En proceso' 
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
     * Obtiene todos los tickets internos activos de todos los trabajadores con info.
     */
    public function getAllActiveWithTrabajador() {
        $stmt = $this->db->query("
            SELECT ti.*, u.nombre as trabajador_nombre, u.puesto as trabajador_puesto
            FROM tickets_internos ti
            JOIN usuarios u ON ti.trabajador_id = u.id
            WHERE ti.estado = 'En proceso'
            ORDER BY ti.id DESC
        ");
        return $stmt->fetchAll();
    }
}
