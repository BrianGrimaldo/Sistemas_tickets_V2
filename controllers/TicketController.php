<?php
require_once __DIR__ . '/../models/Ticket.php';
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../models/TicketMensaje.php';
require_once __DIR__ . '/../services/NotificationService.php';
require_once __DIR__ . '/../models/Notificacion.php';
require_once __DIR__ . '/../models/TicketHistorial.php';

class TicketController {
    private $ticketModel;
    private $usuarioModel;
    private $mensajeModel;
    private $notificacionModel;
    private $historialModel;

    public function __construct() {
        $this->ticketModel = new Ticket();
        $this->usuarioModel = new Usuario();
        $this->mensajeModel = new TicketMensaje();
        $this->notificacionModel = new Notificacion();
        $this->historialModel = new TicketHistorial();
    }

    private function checkAuth() {
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?c=auth&a=login');
            exit;
        }
    }

    public function index() {
        $this->checkAuth();

        $filters = [
            'estado' => $_GET['estado'] ?? '',
            'prioridad' => $_GET['prioridad'] ?? '',
            'trabajador_id' => $_GET['trabajador_id'] ?? '',
            'search' => trim($_GET['search'] ?? ''),
            'fecha_desde' => $_GET['fecha_desde'] ?? '',
            'fecha_hasta' => $_GET['fecha_hasta'] ?? '',
            'empresa' => $_GET['empresa'] ?? '',
        ];

        $tickets = $this->ticketModel->getAll($filters);
        $trabajadores = $this->usuarioModel->getAll();
        $counts = $this->ticketModel->getCounts();

        require_once __DIR__ . '/../views/tickets/index.php';
    }

    public function create() {
        $error = null;
        $success = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre_solicitante = trim($_POST['nombre_solicitante'] ?? '');
            $empresa = trim($_POST['empresa'] ?? '');
            $correo_solicitante = trim($_POST['correo_solicitante'] ?? '');
            $telefono_solicitante = trim($_POST['telefono_solicitante'] ?? '');
            $area = trim($_POST['area'] ?? '');
            $descripcion_soporte = trim($_POST['descripcion_soporte'] ?? '');
            $tipo_solicitud = trim($_POST['tipo_solicitud'] ?? '');

            if (empty($nombre_solicitante) || empty($empresa) || empty($correo_solicitante) || empty($telefono_solicitante) || empty($area) || empty($descripcion_soporte) || empty($tipo_solicitud)) {
                $error = 'Todos los campos son obligatorios.';
            } elseif (!filter_var($correo_solicitante, FILTER_VALIDATE_EMAIL)) {
                $error = 'Por favor ingresa un correo electrónico válido.';
            } else {
                // Procesar evidencia si fue subida (múltiple)
                $evidencia_db = $this->processMultipleUploads('evidencia', $error);

                if ($error === null) {
                    $ticketId = $this->ticketModel->create($nombre_solicitante, $empresa, $correo_solicitante, $telefono_solicitante, $area, $descripcion_soporte, $tipo_solicitud, $evidencia_db);
                    if ($ticketId) {
                        $newTicket = $this->ticketModel->getById($ticketId);
                        NotificationService::notifyTicketCreated($newTicket);
                        
                        // Notificar a todos los trabajadores en el panel
                        $this->notificacionModel->crearNotificacionNuevoTicket($ticketId);
                        
                        // Put the new ticket info into session so the confirmation view can access it for the WhatsApp notification button
                        $_SESSION['last_created_ticket'] = $newTicket;
                        
                        $success = 'El ticket ' . htmlspecialchars($newTicket['consecutivo']) . ' se ha registrado con éxito. Se han enviado las notificaciones de alerta a soporte.';
                    } else {
                        $error = 'No se pudo crear el ticket. Intenta de nuevo.';
                    }
                }
            }
        }

        // Fetch workers and calculate availability counts
        $trabajadores = $this->usuarioModel->getAll();
        $disponibilidadCounts = [
            'disponibles' => 0,
            'trabajando' => 0,
            'no_disponibles' => 0
        ];
        foreach ($trabajadores as $u) {
            if (($u['disponibilidad'] ?? 'Disponible') === 'No Disponible') {
                $disponibilidadCounts['no_disponibles']++;
            } else {
                $active_tickets = ($u['en_proceso_count'] ?? 0) + ($u['soporte_fisico_count'] ?? 0);
                if ($active_tickets > 0) {
                    $disponibilidadCounts['trabajando']++;
                } else {
                    $disponibilidadCounts['disponibles']++;
                }
            }
        }

        require_once __DIR__ . '/../views/tickets/create.php';
    }

    public function show() {
        $this->checkAuth();

        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: index.php?c=ticket&a=index');
            exit;
        }

        $ticket = $this->ticketModel->getById($id);
        if (!$ticket) {
            die('Ticket no encontrado.');
        }

        // Marcar notificación de nuevo ticket como leída para este trabajador
        if (isset($_SESSION['user'])) {
            $this->notificacionModel->marcarComoLeida($id, $_SESSION['user']['id']);
        }

        $trabajadores = $this->usuarioModel->getAll();
        $error = null;
        $success = null;

        // Procesar actualizaciones
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';

            if ($action === 'update') {
                $trabajador_id = $_POST['trabajador_id'] ?? '';
                $estado = $_POST['estado'] ?? '';
                $descripcion_solucion = trim($_POST['descripcion_solucion'] ?? '');
                
                if (empty($estado)) {
                    $error = 'El estado es obligatorio.';
                } elseif ($estado === 'Resuelto' && empty($descripcion_solucion)) {
                    $error = 'La descripción de la solución es obligatoria para marcar el ticket como Resuelto.';
                } else {
                    // 1. Obtener datos antes del cambio
                    $oldEstado = $ticket['estado'];
                    $oldTrabajadorId = $ticket['trabajador_id'];
                    $oldTrabajadorNombre = $ticket['trabajador_nombre'] ?: 'Sin asignar';
                    
                    // CAPTURAR QUEUES ANTES DEL CAMBIO
                    $oldQueues = [];
                    if (!empty($oldTrabajadorId)) {
                        $oldQueues[$oldTrabajadorId] = $this->ticketModel->getActiveTicketsByWorker($oldTrabajadorId);
                    }
                    if (!empty($trabajador_id) && $trabajador_id != $oldTrabajadorId) {
                        $oldQueues[$trabajador_id] = $this->ticketModel->getActiveTicketsByWorker($trabajador_id);
                    }
                    
                    // 2. Procesar evidencia de solución si fue subida (múltiple)
                    $nuevas_evidencias = $this->processMultipleUploads('evidencia', $error);
                    $evidencia_solucion_db = $ticket['evidencia_solucion'] ?? null;
                    if ($error === null && $nuevas_evidencias !== null) {
                        $evidencia_solucion_db = $nuevas_evidencias;
                    }
                    
                    if ($error === null) {
                        // 3. Actualizar asignación
                        $this->ticketModel->assign($id, $trabajador_id ?: null);

                        // 4. Actualizar estado y solución
                        if ($this->ticketModel->updateStatusAndSolution($id, $estado, $descripcion_solucion, $evidencia_solucion_db)) {
                            $success = 'Ticket actualizado con éxito.';
                            
                            // Obtener el ticket actualizado para comparar y notificar
                            $ticket = $this->ticketModel->getById($id);
                            $newEstado = $ticket['estado'];
                            $newTrabajadorId = $ticket['trabajador_id'];
                            $newTrabajadorNombre = $ticket['trabajador_nombre'] ?: 'Sin asignar';

                            // Registrar historial de asignación si cambió
                            if ($newTrabajadorId != $oldTrabajadorId) {
                                $this->historialModel->registrar(
                                    $id,
                                    $_SESSION['user']['id'],
                                    'asignacion',
                                    'trabajador_id',
                                    $oldTrabajadorNombre,
                                    $newTrabajadorNombre,
                                    "Asignación del ticket cambiada de \"$oldTrabajadorNombre\" a \"$newTrabajadorNombre\"."
                                );
                            }

                            // Registrar historial de estado si cambió
                            if ($newEstado !== $oldEstado) {
                                $this->historialModel->registrar(
                                    $id,
                                    $_SESSION['user']['id'],
                                    'cambio_estado',
                                    'estado',
                                    $oldEstado,
                                    $newEstado,
                                    "Estado del ticket actualizado de \"$oldEstado\" a \"$newEstado\"."
                                );
                            }

                            // Registrar historial de solución si se resolvió
                            if ($newEstado === 'Resuelto' && ($ticket['descripcion_solucion'] ?? '') !== ($descripcion_solucion ?? '')) {
                                $this->historialModel->registrar(
                                    $id,
                                    $_SESSION['user']['id'],
                                    'solucion',
                                    'descripcion_solucion',
                                    $ticket['descripcion_solucion'],
                                    $descripcion_solucion,
                                    "Se registró la solución al ticket: \"$descripcion_solucion\"."
                                );
                            }

                            // 5. Si se cambió a Resuelto por primera vez, notificar
                            if ($newEstado === 'Resuelto' && $oldEstado !== 'Resuelto') {
                                NotificationService::notifyTicketResolved($ticket);
                                $success .= ' Se notificó la resolución al solicitante por correo y WhatsApp.';
                            }
                            // 6. Si se reabrió, notificar
                            elseif ($newEstado === 'Reabierto' && $oldEstado !== 'Reabierto') {
                                NotificationService::notifyTicketReopened($ticket);
                                $success .= ' Se notificó la reapertura al solicitante por correo y WhatsApp.';
                            }
                            // 7. Si se cambió de estado (y no está resuelto ni reabierto), notificar
                            elseif ($newEstado !== $oldEstado && $newEstado !== 'Resuelto' && $newEstado !== 'Reabierto') {
                                $trabajador = null;
                                if (!empty($ticket['trabajador_id'])) {
                                    $trabajador = $this->usuarioModel->getById($ticket['trabajador_id']);
                                }
                                if ($trabajador) {
                                    NotificationService::notifyTicketAssigned($ticket, $trabajador);
                                } else {
                                    NotificationService::notifyTicketAssigned($ticket, null);
                                }
                            }

                            // DETECTAR DESPLAZAMIENTO DE COLA (QUEUE SHIFT) Y NOTIFICAR AL NUEVO TURNO #1
                            foreach ($oldQueues as $workerId => $oldQueue) {
                                if (empty($workerId)) continue;
                                $newQueue = $this->ticketModel->getActiveTicketsByWorker($workerId);
                                
                                if (!empty($newQueue)) {
                                    $nextTicket = $newQueue[0];
                                    
                                    // Verificar si este ticket estaba en la cola vieja en una posición > 0 (Turno 2 o posterior)
                                    $foundInOldQueueAtIndexGreaterThanZero = false;
                                    foreach ($oldQueue as $index => $t) {
                                        if ($index > 0 && $t['id'] == $nextTicket['id']) {
                                            $foundInOldQueueAtIndexGreaterThanZero = true;
                                            break;
                                        }
                                    }
                                    
                                    if ($foundInOldQueueAtIndexGreaterThanZero) {
                                        // ¡Su turno ha llegado! Notificar de inmediato
                                        NotificationService::notifyTicketTurnArrived($nextTicket);
                                    }
                                }
                            }
                        } else {
                            $error = 'No se pudo actualizar el ticket.';
                        }
                    }
                }
            }
        }

        // Cargar historial de cambios para mostrar en la vista
        $historial = $this->historialModel->getByTicketId($id);

        $colaTrabajador = [];
        if (!empty($ticket['trabajador_id'])) {
            $colaTrabajador = $this->ticketModel->getActiveTicketsByWorker($ticket['trabajador_id']);
        }

        // Load messages for the ticket and mark customer messages as read
        $chatMensajes = $this->mensajeModel->getMensajesPorTicket($id);
        $this->mensajeModel->marcarComoLeidos($id, 'solicitante');

        require_once __DIR__ . '/../views/tickets/show.php';
    }

    public function consultar() {
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $consecutivo = trim($_POST['consecutivo'] ?? '');
            if (empty($consecutivo)) {
                $error = 'Por favor ingresa el consecutivo del ticket.';
            } else {
                $ticket = $this->ticketModel->getByConsecutivo($consecutivo);
                if ($ticket) {
                    header('Location: index.php?c=ticket&a=consultarDetalle&id=' . $ticket['id']);
                    exit;
                } else {
                    $error = 'No se encontró ningún ticket con el consecutivo ingresado.';
                }
            }
        }
        // Pasar historial de tickets visitados a la vista
        $ticketsRecientes = $_SESSION['tickets_visitados'] ?? [];
        require_once __DIR__ . '/../views/tickets/consultar.php';
    }

    public function consultarDetalle() {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: index.php?c=ticket&a=consultar');
            exit;
        }

        $ticket = $this->ticketModel->getById($id);
        if (!$ticket) {
            die('Ticket no encontrado.');
        }

        // Guardar en historial de sesión para acceso rápido
        $visitados = $_SESSION['tickets_visitados'] ?? [];
        // Eliminar si ya existía para reinsertarlo al inicio
        $visitados = array_filter($visitados, fn($v) => $v['id'] != $ticket['id']);
        array_unshift($visitados, [
            'id'          => $ticket['id'],
            'consecutivo' => $ticket['consecutivo'],
            'estado'      => $ticket['estado'],
        ]);
        // Mantener solo los últimos 5
        $_SESSION['tickets_visitados'] = array_values(array_slice($visitados, 0, 5));

        $chatMensajes = $this->mensajeModel->getMensajesPorTicket($id);
        $this->mensajeModel->marcarComoLeidos($id, 'soporte');

        require_once __DIR__ . '/../views/tickets/consultar_detalle.php';
    }

    public function tutorial() {
        require_once __DIR__ . '/../views/tickets/tutorial.php';
    }

    public function ajaxEnviarMensaje() {
        header('Content-Type: application/json');
        
        $ticketId = $_POST['ticket_id'] ?? null;
        $mensaje = trim($_POST['mensaje'] ?? '');
        $archivo_subido = isset($_FILES['archivo']) && $_FILES['archivo']['error'] === UPLOAD_ERR_OK;
        
        if (!$ticketId || (empty($mensaje) && !$archivo_subido)) {
            echo json_encode(['success' => false, 'error' => 'Datos insuficientes.']);
            exit;
        }

        $ticket = $this->ticketModel->getById($ticketId);
        if (!$ticket) {
            echo json_encode(['success' => false, 'error' => 'Ticket no encontrado.']);
            exit;
        }

        if (isset($_SESSION['user'])) {
            $remitente = 'soporte';
            $nombreRemitente = $_SESSION['user']['nombre'];
        } else {
            $remitente = 'solicitante';
            $nombreRemitente = $ticket['nombre_solicitante'];
        }

        $archivo_db = null;
        if ($archivo_subido) {
            $fileTmpPath = $_FILES['archivo']['tmp_name'];
            $fileName = $_FILES['archivo']['name'];
            $fileNameCmps = explode(".", $fileName);
            $fileExtension = strtolower(end($fileNameCmps));
            $newFileName = time() . '_chat_' . preg_replace('/[^a-zA-Z0-9_.-]/', '', $fileName);
            
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx', 'xls', 'xlsx', 'txt', 'zip'];
            if (in_array($fileExtension, $allowedExtensions)) {
                $uploadFileDir = __DIR__ . '/../public/uploads/';
                if (!is_dir($uploadFileDir)) {
                    mkdir($uploadFileDir, 0755, true);
                }
                $dest_path = $uploadFileDir . $newFileName;
                if (move_uploaded_file($fileTmpPath, $dest_path)) {
                    $archivo_db = 'uploads/' . $newFileName;
                } else {
                    echo json_encode(['success' => false, 'error' => 'Error al mover el archivo adjunto.']);
                    exit;
                }
            } else {
                echo json_encode(['success' => false, 'error' => 'Formato de archivo no admitido (JPG, JPEG, PNG, GIF, PDF, DOC, DOCX, XLS, XLSX, TXT, ZIP).']);
                exit;
            }
        }

        $inserted = $this->mensajeModel->create($ticketId, $remitente, $nombreRemitente, $mensaje, $archivo_db);
        if ($inserted) {
            // Si es soporte quien escribe, notificar al solicitante por correo
            if ($remitente === 'soporte' && !empty($ticket['correo_solicitante'])) {
                require_once __DIR__ . '/../services/NotificationService.php';
                NotificationService::notifyNewChatMessage($ticket, $nombreRemitente, $mensaje);
            }
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Error al guardar el mensaje.']);
        }
        exit;
    }

    public function ajaxGetMensajes() {
        header('Content-Type: application/json');
        
        $ticketId = $_GET['ticket_id'] ?? null;
        $lastId = intval($_GET['last_id'] ?? 0);
        
        if (!$ticketId) {
            echo json_encode(['success' => false, 'error' => 'ID de ticket requerido.']);
            exit;
        }

        $roleDestinatario = isset($_SESSION['user']) ? 'solicitante' : 'soporte';
        
        $this->mensajeModel->marcarComoLeidos($ticketId, $roleDestinatario);
        $nuevos = $this->mensajeModel->getNuevosMensajes($ticketId, $lastId, $roleDestinatario);
        
        echo json_encode([
            'success' => true,
            'mensajes' => $nuevos
        ]);
        exit;
    }

    public function ajaxGetNotificaciones() {
        header('Content-Type: application/json');
        
        if (!isset($_SESSION['user'])) {
            echo json_encode(['success' => false, 'count' => 0, 'items' => []]);
            exit;
        }

        $workerId = $_SESSION['user']['id'];
        
        // 1. Mensajes de chat no leídos (tickets asignados al trabajador)
        $chatCount = $this->mensajeModel->getUnreadCountByWorker($workerId);
        $chatItems = $this->mensajeModel->getUnreadDetailsByWorker($workerId);
        foreach ($chatItems as &$item) {
            $item['tipo'] = 'nuevo_mensaje';
        }
        unset($item);

        // 2. Notificaciones de nuevos tickets
        $ticketCount = $this->notificacionModel->getUnreadNewTicketsCount($workerId);
        $ticketItems = $this->notificacionModel->getUnreadNewTicketsDetails($workerId);

        // Combinar conteos
        $totalCount = $chatCount + $ticketCount;

        // Combinar y ordenar items por fecha descendente
        $combinedItems = array_merge($chatItems, $ticketItems);
        usort($combinedItems, function($a, $b) {
            return strcmp($b['last_message_at'], $a['last_message_at']);
        });

        // Limitar a los 10 más recientes
        $combinedItems = array_slice($combinedItems, 0, 10);
        
        echo json_encode([
            'success' => true,
            'count' => $totalCount,
            'items' => $combinedItems
        ]);
        exit;
    }

    public function ajaxMarcarTodasLeidas() {
        header('Content-Type: application/json');
        
        if (!isset($_SESSION['user'])) {
            echo json_encode(['success' => false, 'error' => 'No autorizado']);
            exit;
        }

        $workerId = $_SESSION['user']['id'];
        
        try {
            // Marcar todas las notificaciones de nuevos tickets como leídas
            $this->notificacionModel->marcarTodasComoLeidas($workerId);
            
            // Marcar todos los mensajes nuevos como leídos
            $this->mensajeModel->marcarTodosComoLeidosPorTrabajador($workerId);
            
            echo json_encode(['success' => true]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
        exit;
    }

    private function processMultipleUploads($inputName, &$error) {
        if (!isset($_FILES[$inputName])) {
            return null;
        }

        $files = $_FILES[$inputName];
        $uploadedPaths = [];

        // Check if it's multiple (meaning 'name' is an array)
        if (is_array($files['name'])) {
            $fileCount = count($files['name']);
            for ($i = 0; $i < $fileCount; $i++) {
                if ($files['error'][$i] === UPLOAD_ERR_NO_FILE) {
                    continue;
                }
                if ($files['error'][$i] !== UPLOAD_ERR_OK) {
                    $error = 'Hubo un error al subir uno de los archivos.';
                    return null;
                }

                $fileTmpPath = $files['tmp_name'][$i];
                $fileName = $files['name'][$i];
                $fileNameCmps = explode(".", $fileName);
                $fileExtension = strtolower(end($fileNameCmps));
                $newFileName = time() . '_' . $i . '_' . preg_replace('/[^a-zA-Z0-9_.-]/', '', $fileName);
                
                $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'docx', 'doc', 'xls', 'xlsx', 'txt', 'zip'];
                if (in_array($fileExtension, $allowedExtensions)) {
                    $uploadFileDir = __DIR__ . '/../public/uploads/';
                    if (!is_dir($uploadFileDir)) {
                        mkdir($uploadFileDir, 0755, true);
                    }
                    $dest_path = $uploadFileDir . $newFileName;
                    if (move_uploaded_file($fileTmpPath, $dest_path)) {
                        $uploadedPaths[] = 'uploads/' . $newFileName;
                    } else {
                        $error = 'Hubo un error al mover uno de los archivos de evidencia.';
                        return null;
                    }
                } else {
                    $error = 'Formato de archivo no admitido (Formatos permitidos: JPG, JPEG, PNG, GIF, PDF, DOCX, DOC, XLS, XLSX, TXT, ZIP).';
                    return null;
                }
            }
        } else {
            // Single file upload fallback
            if ($files['error'] === UPLOAD_ERR_OK) {
                $fileTmpPath = $files['tmp_name'];
                $fileName = $files['name'];
                $fileNameCmps = explode(".", $fileName);
                $fileExtension = strtolower(end($fileNameCmps));
                $newFileName = time() . '_' . preg_replace('/[^a-zA-Z0-9_.-]/', '', $fileName);
                
                $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'docx', 'doc', 'xls', 'xlsx', 'txt', 'zip'];
                if (in_array($fileExtension, $allowedExtensions)) {
                    $uploadFileDir = __DIR__ . '/../public/uploads/';
                    if (!is_dir($uploadFileDir)) {
                        mkdir($uploadFileDir, 0755, true);
                    }
                    $dest_path = $uploadFileDir . $newFileName;
                    if (move_uploaded_file($fileTmpPath, $dest_path)) {
                        $uploadedPaths[] = 'uploads/' . $newFileName;
                    } else {
                        $error = 'Hubo un error al mover el archivo de evidencia.';
                        return null;
                    }
                } else {
                    $error = 'Formato de archivo no admitido.';
                    return null;
                }
            } elseif ($files['error'] !== UPLOAD_ERR_NO_FILE) {
                $error = 'Hubo un error al subir el archivo.';
                return null;
            }
        }

        if (empty($uploadedPaths)) {
            return null;
        }

    }

    public function delete() {
        $this->checkAuth();

        $correos_autorizados = ['sistemas@einsursupply.com', 'aux3.sistemas@einsursupply.com'];
        if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['correo'], $correos_autorizados)) {
            die('Acción no autorizada.');
        }

        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: index.php?c=ticket&a=index');
            exit;
        }

        $ticket = $this->ticketModel->getById($id);
        if (!$ticket) {
            die('Ticket no encontrado.');
        }

        if ($this->ticketModel->delete($id)) {
            header('Location: index.php?c=ticket&a=index');
            exit;
        } else {
            die('Error al eliminar el ticket.');
        }
    }
}
