<?php
require_once __DIR__ . '/../config/database.php';

class Usuario {
    private $db;

    public function __construct() {
        $this->db = Database::connect();
        // Auto-migration: check if disponibilidad column exists, if not create it
        try {
            $stmt = $this->db->query("SHOW COLUMNS FROM usuarios LIKE 'disponibilidad'");
            if ($stmt->rowCount() == 0) {
                $this->db->exec("ALTER TABLE usuarios ADD COLUMN disponibilidad VARCHAR(30) NOT NULL DEFAULT 'Disponible'");
            }
        } catch (PDOException $e) {
            // Silently ignore
        }

        // Auto-migration: check if empresa_acceso column exists
        try {
            $stmt = $this->db->query("SHOW COLUMNS FROM usuarios LIKE 'empresa_acceso'");
            if ($stmt->rowCount() == 0) {
                $this->db->exec("ALTER TABLE usuarios ADD COLUMN empresa_acceso VARCHAR(100) NOT NULL DEFAULT 'Todas'");
            }
        } catch (PDOException $e) {
            // Silently ignore
        }
    }

    public function getByCorreo($correo) {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE correo = :correo LIMIT 1");
        $stmt->execute(['correo' => $correo]);
        return $stmt->fetch();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function getAll() {
        $stmt = $this->db->query("
            SELECT u.*, 
                   SUM(CASE WHEN t.estado = 'En proceso' THEN 1 ELSE 0 END) as en_proceso_count,
                   SUM(CASE WHEN t.estado = 'Soporte Físico' THEN 1 ELSE 0 END) as soporte_fisico_count,
                   (SELECT COUNT(*) FROM tickets_internos ti WHERE ti.trabajador_id = u.id AND ti.estado IN ('En proceso', 'Pausado')) as ticket_interno_count,
                   (SELECT ti.titulo FROM tickets_internos ti WHERE ti.trabajador_id = u.id AND ti.estado IN ('En proceso', 'Pausado') ORDER BY ti.estado ASC, ti.id DESC LIMIT 1) as ticket_interno_titulo
            FROM usuarios u
            LEFT JOIN tickets t ON u.id = t.trabajador_id
            GROUP BY u.id
            ORDER BY u.nombre ASC
        ");
        $workers = $stmt->fetchAll();

        // Enrich each worker with details of active tickets
        foreach ($workers as &$w) {
            // Active regular tickets
            $stmtT = $this->db->prepare("
                SELECT consecutivo, nombre_solicitante, tipo_solicitud, estado, prioridad
                FROM tickets 
                WHERE trabajador_id = :wid AND estado IN ('En proceso', 'Soporte Físico')
                ORDER BY FIELD(prioridad, 'Urgente', 'Alta', 'Media', 'Baja'), id DESC
            ");
            $stmtT->execute(['wid' => $w['id']]);
            $w['active_tickets'] = $stmtT->fetchAll();

            // Active/Paused internal tickets
            $stmtI = $this->db->prepare("
                SELECT consecutivo, titulo, descripcion, estado, created_at
                FROM tickets_internos 
                WHERE trabajador_id = :wid AND estado IN ('En proceso', 'Pausado')
                ORDER BY estado ASC, id DESC
            ");
            $stmtI->execute(['wid' => $w['id']]);
            $w['active_internos'] = $stmtI->fetchAll();
        }
        unset($w);

        return $workers;
    }

    public function create($nombre, $correo, $contrasena, $puesto, $empresa_acceso = 'Todas') {
        $hashed = password_hash($contrasena, PASSWORD_BCRYPT);
        $stmt = $this->db->prepare("INSERT INTO usuarios (nombre, correo, contrasena, puesto, empresa_acceso) VALUES (:nombre, :correo, :contrasena, :puesto, :empresa_acceso)");
        return $stmt->execute([
            'nombre' => $nombre,
            'correo' => $correo,
            'contrasena' => $hashed,
            'puesto' => $puesto,
            'empresa_acceso' => $empresa_acceso
        ]);
    }

    public function update($id, $nombre, $correo, $puesto, $contrasena = null, $empresa_acceso = 'Todas') {
        if (!empty($contrasena)) {
            $hashed = password_hash($contrasena, PASSWORD_BCRYPT);
            $stmt = $this->db->prepare("UPDATE usuarios SET nombre = :nombre, correo = :correo, contrasena = :contrasena, puesto = :puesto, empresa_acceso = :empresa_acceso WHERE id = :id");
            return $stmt->execute([
                'id' => $id,
                'nombre' => $nombre,
                'correo' => $correo,
                'contrasena' => $hashed,
                'puesto' => $puesto,
                'empresa_acceso' => $empresa_acceso
            ]);
        } else {
            $stmt = $this->db->prepare("UPDATE usuarios SET nombre = :nombre, correo = :correo, puesto = :puesto, empresa_acceso = :empresa_acceso WHERE id = :id");
            return $stmt->execute([
                'id' => $id,
                'nombre' => $nombre,
                'correo' => $correo,
                'puesto' => $puesto,
                'empresa_acceso' => $empresa_acceso
            ]);
        }
    }

    public function updateDisponibilidad($id, $disponibilidad) {
        $stmt = $this->db->prepare("UPDATE usuarios SET disponibilidad = :disponibilidad WHERE id = :id");
        return $stmt->execute([
            'id' => $id,
            'disponibilidad' => $disponibilidad
        ]);
    }
}
