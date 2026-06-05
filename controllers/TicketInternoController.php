<?php
require_once __DIR__ . '/../models/TicketInterno.php';

class TicketInternoController {
    private $ticketInternoModel;

    public function __construct() {
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?c=auth&a=login');
            exit;
        }
        $this->ticketInternoModel = new TicketInterno();
        $this->ticketInternoModel->checkAndAutoCloseTickets();
    }

    /**
     * Muestra el listado de tickets internos del trabajador actual.
     */
    public function index() {
        $trabajadorId = $_SESSION['user']['id'];
        $todos = $this->ticketInternoModel->getAllByTrabajador($trabajadorId);

        $ticketsEnProceso = [];
        $ticketsResueltos = [];

        foreach ($todos as $t) {
            if ($t['estado'] === 'Resuelto') {
                $ticketsResueltos[] = $t;
            } else {
                $ticketsEnProceso[] = $t;
            }
        }

        // Obtener tickets internos de TODO el equipo (para visibilidad)
        $allTeamTickets = $this->ticketInternoModel->getAllActiveWithTrabajador();
        
        // Agrupar por trabajador para la vista de equipo
        $teamByWorker = [];
        foreach ($allTeamTickets as $tt) {
            $wid = $tt['trabajador_id'];
            if (!isset($teamByWorker[$wid])) {
                $teamByWorker[$wid] = [
                    'nombre' => $tt['trabajador_nombre'],
                    'puesto' => $tt['trabajador_puesto'],
                    'tickets' => []
                ];
            }
            $teamByWorker[$wid]['tickets'][] = $tt;
        }

        require_once __DIR__ . '/../views/tickets_internos/index.php';
    }

    /**
     * Registra un nuevo ticket interno.
     */
    public function create() {
        $error = null;
        $success = null;

        // Para mostrar el siguiente consecutivo sugerido en el formulario
        $siguienteConsecutivo = $this->ticketInternoModel->generateConsecutivo();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $titulo = trim($_POST['titulo'] ?? '');
            $descripcion = trim($_POST['descripcion'] ?? '');
            $trabajadorId = $_SESSION['user']['id'];

            if (empty($titulo) || empty($descripcion)) {
                $error = 'Por favor completa el título y la descripción del ticket interno.';
            } else {
                $ticketId = $this->ticketInternoModel->create($titulo, $descripcion, $trabajadorId);
                if ($ticketId) {
                    header('Location: index.php?c=ticketInterno&a=index');
                    exit;
                } else {
                    $error = 'Ocurrió un error al registrar el ticket interno.';
                }
            }
        }

        require_once __DIR__ . '/../views/tickets_internos/create.php';
    }

    /**
     * Resuelve un ticket interno.
     */
    public function resolve() {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: index.php?c=ticketInterno&a=index');
            exit;
        }

        $ticket = $this->ticketInternoModel->getById($id);
        if (!$ticket) {
            die('Ticket interno no encontrado.');
        }

        // Validar que pertenezca al trabajador actual
        if ($ticket['trabajador_id'] != $_SESSION['user']['id']) {
            die('Acción no autorizada.');
        }

        $resolved = $this->ticketInternoModel->resolve($id);
        if ($resolved) {
            header('Location: index.php?c=ticketInterno&a=index');
            exit;
        } else {
            die('Ocurrió un error al marcar el ticket como resuelto.');
        }
    }

    /**
     * Pausa un ticket interno.
     */
    public function pause() {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: index.php?c=ticketInterno&a=index');
            exit;
        }

        $ticket = $this->ticketInternoModel->getById($id);
        if (!$ticket) {
            die('Ticket interno no encontrado.');
        }

        if ($ticket['trabajador_id'] != $_SESSION['user']['id']) {
            die('Acción no autorizada.');
        }

        $paused = $this->ticketInternoModel->pause($id);
        if ($paused) {
            header('Location: index.php?c=ticketInterno&a=index');
            exit;
        } else {
            die('Ocurrió un error al pausar el ticket.');
        }
    }

    /**
     * Reanuda un ticket interno.
     */
    public function resume() {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: index.php?c=ticketInterno&a=index');
            exit;
        }

        $ticket = $this->ticketInternoModel->getById($id);
        if (!$ticket) {
            die('Ticket interno no encontrado.');
        }

        if ($ticket['trabajador_id'] != $_SESSION['user']['id']) {
            die('Acción no autorizada.');
        }

        // Auto-pausar otros tickets del usuario antes de reanudar
        $this->ticketInternoModel->pauseActiveTicketsOfUser($_SESSION['user']['id'], $id);

        $resumed = $this->ticketInternoModel->resume($id);
        if ($resumed) {
            header('Location: index.php?c=ticketInterno&a=index');
            exit;
        } else {
            die('Ocurrió un error al reanudar el ticket.');
        }
    }
}
