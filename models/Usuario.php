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
                   (SELECT COUNT(*) FROM tickets_internos ti WHERE ti.trabajador_id = u.id AND ti.estado = 'En proceso') as ticket_interno_count,
                   (SELECT ti.titulo FROM tickets_internos ti WHERE ti.trabajador_id = u.id AND ti.estado = 'En proceso' ORDER BY ti.id DESC LIMIT 1) as ticket_interno_titulo
            FROM usuarios u
            LEFT JOIN tickets t ON u.id = t.trabajador_id
            GROUP BY u.id
            ORDER BY u.nombre ASC
        ");
        return $stmt->fetchAll();
    }

    public function create($nombre, $correo, $contrasena, $puesto) {
        $hashed = password_hash($contrasena, PASSWORD_BCRYPT);
        $stmt = $this->db->prepare("INSERT INTO usuarios (nombre, correo, contrasena, puesto) VALUES (:nombre, :correo, :contrasena, :puesto)");
        return $stmt->execute([
            'nombre' => $nombre,
            'correo' => $correo,
            'contrasena' => $hashed,
            'puesto' => $puesto
        ]);
    }

    public function update($id, $nombre, $correo, $puesto, $contrasena = null) {
        if (!empty($contrasena)) {
            $hashed = password_hash($contrasena, PASSWORD_BCRYPT);
            $stmt = $this->db->prepare("UPDATE usuarios SET nombre = :nombre, correo = :correo, contrasena = :contrasena, puesto = :puesto WHERE id = :id");
            return $stmt->execute([
                'id' => $id,
                'nombre' => $nombre,
                'correo' => $correo,
                'contrasena' => $hashed,
                'puesto' => $puesto
            ]);
        } else {
            $stmt = $this->db->prepare("UPDATE usuarios SET nombre = :nombre, correo = :correo, puesto = :puesto WHERE id = :id");
            return $stmt->execute([
                'id' => $id,
                'nombre' => $nombre,
                'correo' => $correo,
                'puesto' => $puesto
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
