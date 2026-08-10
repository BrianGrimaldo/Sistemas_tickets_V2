<?php
require_once __DIR__ . '/../config/database.php';

class Ticket {
    private $db;

    // Mapeo de tipo de solicitud → prioridad automática
    private static $prioridadMap = [
        // 🔴 Prioridad Alta
        'Falla de internet o red' => 'Alta',
        'Sin acceso a WiFi' => 'Alta',
        'Sin acceso a red Ethernet' => 'Alta',
        'Equipo no enciende' => 'Alta',
        'Falla de laptop o PC' => 'Alta',
        'Falla de impresora crítica' => 'Alta',
        'Error en sistemas críticos' => 'Alta',
        'Cuenta de correo bloqueada' => 'Alta',
        'Recuperación de acceso urgente' => 'Alta',
        'Falla de cámaras CCTV' => 'Alta',
        'DVR/NVR fuera de servicio' => 'Alta',
        'Virus o malware' => 'Alta',
        'Pérdida de información' => 'Alta',
        'Acceso denegado a Drive compartido' => 'Alta',
        'Configuración urgente de equipo' => 'Alta',
        'Falla de servidor' => 'Alta',
        'Caída de servicios tecnológicos' => 'Alta',

        // 🟡 Prioridad Media
        'Creación de correo electrónico' => 'Media',
        'Configuración de correo electrónico' => 'Media',
        'Acceso a Google Drive' => 'Media',
        'Instalación de software' => 'Media',
        'Configuración de software' => 'Media',
        'Falla de aplicaciones web' => 'Media',
        'Falla de Microsoft Office' => 'Media',
        'Configuración de antivirus' => 'Media',
        'Instalación de impresoras' => 'Media',
        'Configuración de impresoras' => 'Media',
        'Instalación de cámaras CCTV' => 'Media',
        'Configuración de cámaras' => 'Media',
        'Soporte de red' => 'Media',
        'Configuración de repetidor WiFi' => 'Media',
        'Configuración de router o switch' => 'Media',
        'Asignación de equipos' => 'Media',
        'Mantenimiento preventivo' => 'Media',
        'Actualización de software' => 'Media',
        'Soporte remoto' => 'Media',
        'Soporte técnico presencial' => 'Media',
        'Desarrollo de sistemas' => 'Media',
        'Soporte a sistemas internos' => 'Media',
        'Diseño gráfico' => 'Media',
        'Diseño UI/UX' => 'Media',
        'Configuración de usuarios y permisos' => 'Media',
        'Inventario de equipos' => 'Media',
        'Configuración de respaldos' => 'Media',

        // 🟢 Prioridad Baja
        'Cambio de contraseña' => 'Baja',
        'Solicitud de acceso' => 'Baja',
        'Capacitación de sistemas' => 'Baja',
        'Instalación de periféricos' => 'Baja',
        'Limpieza de equipo' => 'Baja',
        'Optimización de equipo' => 'Baja',
        'Actualización de datos de usuario' => 'Baja',
        'Solicitud de diseño' => 'Baja',
        'Mejora visual de sistema' => 'Baja',
        'Revisión general de equipo' => 'Baja',
        'Documentación técnica' => 'Baja',
        'Solicitud de asesoría tecnológica' => 'Baja',
        'Revisión de respaldos' => 'Baja',
        'Configuración personalizada' => 'Baja',
        'Solicitud de mejora de sistema' => 'Baja',
        'Registro de huellas' => 'Baja',
        'Registro de personal' => 'Baja',
    ];

    public function __construct() {
        $this->db = Database::connect();
        
        // Auto-migration to add telefono_solicitante if it doesn't exist
        try {
            $stmt = $this->db->query("SHOW COLUMNS FROM tickets LIKE 'telefono_solicitante'");
            if (!$stmt->fetch()) {
                $this->db->exec("ALTER TABLE tickets ADD COLUMN telefono_solicitante VARCHAR(20) NULL AFTER correo_solicitante");
            }
        } catch (Exception $e) {
            // Silence if already exists or fails silently
        }

        // Auto-migration to add nombre_solicitante if it doesn't exist
        try {
            $stmt = $this->db->query("SHOW COLUMNS FROM tickets LIKE 'nombre_solicitante'");
            if (!$stmt->fetch()) {
                $this->db->exec("ALTER TABLE tickets ADD COLUMN nombre_solicitante VARCHAR(150) NOT NULL DEFAULT '' AFTER consecutivo");
            }
        } catch (Exception $e) {
            // Silence if already exists or fails silently
        }

        // Auto-migration to add empresa if it doesn't exist
        try {
            $stmt = $this->db->query("SHOW COLUMNS FROM tickets LIKE 'empresa'");
            if (!$stmt->fetch()) {
                $this->db->exec("ALTER TABLE tickets ADD COLUMN empresa VARCHAR(100) NOT NULL DEFAULT '' AFTER nombre_solicitante");
            }
        } catch (Exception $e) {
            // Silence if already exists or fails silently
        }

        // Auto-migration to add resolved_at if it doesn't exist
        try {
            $stmt = $this->db->query("SHOW COLUMNS FROM tickets LIKE 'resolved_at'");
            if (!$stmt->fetch()) {
                $this->db->exec("ALTER TABLE tickets ADD COLUMN resolved_at TIMESTAMP NULL DEFAULT NULL AFTER updated_at");
            }
        } catch (Exception $e) {
            // Silence if already exists or fails silently
        }
    }

    /**
     * Determina la prioridad automáticamente basándose en el tipo de solicitud.
     */
    public static function getPrioridadByTipo($tipo_solicitud) {
        return self::$prioridadMap[$tipo_solicitud] ?? 'Media';
    }

    public static function normalizeEmpresa($input) {
        $input = trim(strtolower($input));
        if (empty($input)) return 'Otros';
        
        $mappings = [
            'Einsur supply' => ['esu', 'einsur', 'masai'],
            'SCG' => ['scg', 'servicios y calibraciones', 'servicio'],
            'Prosime' => ['prosime'],
            'PSV industrial' => ['psv'],
            'Cafe valentina' => ['cafe', 'valentina'],
            'La casita do brasil' => ['la casita'],
            'INNOVA' => ['innova'],
            'CVO' => ['cvo'],
            'JVA' => ['jva']
        ];

        foreach ($mappings as $company => $keywords) {
            foreach ($keywords as $keyword) {
                if (strpos($input, strtolower($keyword)) !== false) {
                    return $company;
                }
            }
        }
        
        return 'Otros';
    }

    public function generateConsecutivo() {
        $year = date('Y');
        $prefix = "EINSUR-" . $year . "-IT-";
        
        $stmt = $this->db->prepare("SELECT consecutivo FROM tickets WHERE consecutivo LIKE :pattern ORDER BY id DESC LIMIT 1");
        $stmt->execute(['pattern' => $prefix . '%']);
        $last = $stmt->fetch();
        
        $num = 1;
        if ($last) {
            $parts = explode('-', $last['consecutivo']);
            $num = (int)end($parts) + 1;
        }
        
        return $prefix . sprintf('%03d', $num);
    }

    public function create($nombre_solicitante, $empresa, $correo_solicitante, $telefono_solicitante, $area, $descripcion_soporte, $tipo_solicitud, $evidencia = null) {
        $consecutivo = $this->generateConsecutivo();
        $prioridad = self::getPrioridadByTipo($tipo_solicitud);
        $empresa = self::normalizeEmpresa($empresa);
        
        $stmt = $this->db->prepare("
            INSERT INTO tickets (consecutivo, nombre_solicitante, empresa, correo_solicitante, telefono_solicitante, area, descripcion_soporte, prioridad, estado, tipo_solicitud, evidencia) 
            VALUES (:consecutivo, :nombre_solicitante, :empresa, :correo_solicitante, :telefono_solicitante, :area, :descripcion_soporte, :prioridad, 'Abierto', :tipo_solicitud, :evidencia)
        ");
        
        $result = $stmt->execute([
            'consecutivo' => $consecutivo,
            'nombre_solicitante' => $nombre_solicitante,
            'empresa' => $empresa,
            'correo_solicitante' => $correo_solicitante,
            'telefono_solicitante' => $telefono_solicitante ?: null,
            'area' => $area,
            'descripcion_soporte' => $descripcion_soporte,
            'prioridad' => $prioridad,
            'tipo_solicitud' => $tipo_solicitud,
            'evidencia' => $evidencia
        ]);

        return $result ? $this->db->lastInsertId() : false;
    }

    public function getById($id) {
        $stmt = $this->db->prepare("
            SELECT t.*, u.nombre as trabajador_nombre, u.puesto as trabajador_puesto 
            FROM tickets t 
            LEFT JOIN usuarios u ON t.trabajador_id = u.id 
            WHERE t.id = :id 
            LIMIT 1
        ");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function getByConsecutivo($consecutivo) {
        $stmt = $this->db->prepare("
            SELECT t.*, u.nombre as trabajador_nombre, u.puesto as trabajador_puesto 
            FROM tickets t 
            LEFT JOIN usuarios u ON t.trabajador_id = u.id 
            WHERE t.consecutivo = :consecutivo 
            LIMIT 1
        ");
        $stmt->execute(['consecutivo' => $consecutivo]);
        return $stmt->fetch();
    }

    public function getAll($filters = []) {
        $query = "
            SELECT t.*, u.nombre as trabajador_nombre 
            FROM tickets t 
            LEFT JOIN usuarios u ON t.trabajador_id = u.id 
            WHERE 1=1
        ";
        $params = [];

        // Filtro de empresa por sesión y filtro UI
        if (isset($_SESSION['user']['empresa_acceso']) && $_SESSION['user']['empresa_acceso'] !== 'Todas') {
            $query .= " AND t.empresa = :empresa_acceso";
            $params['empresa_acceso'] = $_SESSION['user']['empresa_acceso'];
        } elseif (!empty($filters['empresa'])) {
            $query .= " AND t.empresa = :empresa";
            $params['empresa'] = $filters['empresa'];
        }

        if (!empty($filters['estado'])) {
            $query .= " AND t.estado = :estado";
            $params['estado'] = $filters['estado'];
        }

        if (!empty($filters['prioridad'])) {
            $query .= " AND t.prioridad = :prioridad";
            $params['prioridad'] = $filters['prioridad'];
        }

        if (isset($filters['trabajador_id'])) {
            if ($filters['trabajador_id'] === 'none') {
                $query .= " AND t.trabajador_id IS NULL";
            } elseif ($filters['trabajador_id'] !== '') {
                $query .= " AND t.trabajador_id = :trabajador_id";
                $params['trabajador_id'] = $filters['trabajador_id'];
            }
        }

        if (!empty($filters['search'])) {
            $query .= " AND CONCAT(t.consecutivo, ' ', t.correo_solicitante, ' ', t.nombre_solicitante, ' ', t.empresa, ' ', t.descripcion_soporte, ' ', t.area) LIKE :search";
            $params['search'] = '%' . $filters['search'] . '%';
        }

        if (!empty($filters['fecha_desde'])) {
            $query .= " AND DATE(t.created_at) >= :fecha_desde";
            $params['fecha_desde'] = $filters['fecha_desde'];
        }

        if (!empty($filters['fecha_hasta'])) {
            $query .= " AND DATE(t.created_at) <= :fecha_hasta";
            $params['fecha_hasta'] = $filters['fecha_hasta'];
        }

        $query .= " ORDER BY t.id DESC";

        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function assign($id, $trabajador_id) {
        // If assigned, we also transition status from 'Abierto' to 'En proceso' automatically
        $ticket = $this->getById($id);
        $new_estado = $ticket['estado'];
        if ($ticket['estado'] === 'Abierto') {
            $new_estado = 'En proceso';
        }

        $stmt = $this->db->prepare("
            UPDATE tickets 
            SET trabajador_id = :trabajador_id, estado = :estado 
            WHERE id = :id
        ");
        return $stmt->execute([
            'trabajador_id' => $trabajador_id ?: null,
            'estado' => $new_estado,
            'id' => $id
        ]);
    }

    public function updateStatusAndSolution($id, $estado, $descripcion_solucion, $evidencia_solucion = null) {
        if ($estado === 'Reabierto') {
            $descripcion_solucion = '';
            $evidencia_solucion = null;
        }

        $query = "UPDATE tickets SET estado = :estado, descripcion_solucion = :descripcion_solucion";
        $params = [
            'estado' => $estado,
            'descripcion_solucion' => $descripcion_solucion,
            'id' => $id
        ];

        if ($estado === 'Reabierto') {
            $query .= ", evidencia_solucion = NULL";
        } elseif ($evidencia_solucion !== null) {
            $query .= ", evidencia_solucion = :evidencia_solucion";
            $params['evidencia_solucion'] = $evidencia_solucion;
        }

        // Registrar fecha de resolución cuando el ticket se marca como Resuelto
        if ($estado === 'Resuelto') {
            $query .= ", resolved_at = NOW()";
        } else {
            // Si se reabre, limpiar la fecha de resolución
            $query .= ", resolved_at = NULL";
        }

        $query .= " WHERE id = :id";
        $stmt = $this->db->prepare($query);
        return $stmt->execute($params);
    }

    public function getCounts() {
        $query = "
            SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN estado = 'Abierto' THEN 1 ELSE 0 END) as abiertos,
                SUM(CASE WHEN estado = 'En proceso' THEN 1 ELSE 0 END) as en_proceso,
                SUM(CASE WHEN estado = 'Soporte Físico' THEN 1 ELSE 0 END) as soporte_fisico,
                SUM(CASE WHEN estado = 'Resuelto' THEN 1 ELSE 0 END) as resueltos,
                SUM(CASE WHEN estado = 'Reabierto' THEN 1 ELSE 0 END) as reabiertos
            FROM tickets
            WHERE 1=1
        ";
        $params = [];

        if (isset($_SESSION['user']['empresa_acceso']) && $_SESSION['user']['empresa_acceso'] !== 'Todas') {
            $query .= " AND empresa = :empresa_acceso";
            $params['empresa_acceso'] = $_SESSION['user']['empresa_acceso'];
        } elseif (!empty($_GET['empresa'])) {
            $query .= " AND empresa = :empresa";
            $params['empresa'] = $_GET['empresa'];
        }

        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        $res = $stmt->fetch();
        
        return [
            'total' => (int)($res['total'] ?? 0),
            'abiertos' => (int)($res['abiertos'] ?? 0),
            'en_proceso' => (int)($res['en_proceso'] ?? 0),
            'soporte_fisico' => (int)($res['soporte_fisico'] ?? 0),
            'resueltos' => (int)($res['resueltos'] ?? 0),
            'reabiertos' => (int)($res['reabiertos'] ?? 0)
        ];
    }

    public function getActiveTicketsByWorker($trabajador_id) {
        $stmt = $this->db->prepare("
            SELECT * FROM tickets 
            WHERE trabajador_id = :trabajador_id 
              AND estado != 'Resuelto' 
            ORDER BY created_at ASC, id ASC
        ");
        $stmt->execute(['trabajador_id' => $trabajador_id]);
        return $stmt->fetchAll();
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM tickets WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
