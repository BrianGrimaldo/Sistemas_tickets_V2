<?php
require_once __DIR__ . '/../models/Usuario.php';

class UsuarioController {
    private $usuarioModel;

    public function __construct() {
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?c=auth&a=login');
            exit;
        }
        $this->usuarioModel = new Usuario();
    }

    public function index() {
        require_once __DIR__ . '/../models/TicketInterno.php';
        $ticketInternoModel = new TicketInterno();
        $ticketInternoModel->checkAndAutoPauseTickets();

        $trabajadores = $this->usuarioModel->getAll();
        require_once __DIR__ . '/../views/trabajadores/index.php';
    }

    public function create() {
        $error = null;
        $success = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = trim($_POST['nombre'] ?? '');
            $correo = trim($_POST['correo'] ?? '');
            $contrasena = $_POST['contrasena'] ?? '';
            $puesto = trim($_POST['puesto'] ?? '');
            $empresa_acceso = trim($_POST['empresa_acceso'] ?? 'Todas');

            if (empty($nombre) || empty($correo) || empty($contrasena) || empty($puesto)) {
                $error = 'Todos los campos son obligatorios.';
            } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
                $error = 'El formato del correo es inválido.';
            } else {
                // Verificar si existe el correo
                $existing = $this->usuarioModel->getByCorreo($correo);
                if ($existing) {
                    $error = 'El correo ya está registrado por otro trabajador.';
                } else {
                    $created = $this->usuarioModel->create($nombre, $correo, $contrasena, $puesto, $empresa_acceso);
                    if ($created) {
                        header('Location: index.php?c=usuario&a=index');
                        exit;
                    } else {
                        $error = 'Ocurrió un error al registrar el trabajador.';
                    }
                }
            }
        }

        require_once __DIR__ . '/../views/trabajadores/create.php';
    }

    public function edit() {
        $correos_autorizados = ['sistemas@einsursupply.com', 'aux3.sistemas@einsursupply.com'];
        if (!in_array($_SESSION['user']['correo'], $correos_autorizados)) {
            header('Location: index.php?c=usuario&a=index');
            exit;
        }

        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: index.php?c=usuario&a=index');
            exit;
        }

        $trabajador = $this->usuarioModel->getById($id);
        if (!$trabajador) {
            die('Trabajador no encontrado.');
        }

        $error = null;
        $success = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = trim($_POST['nombre'] ?? '');
            $correo = trim($_POST['correo'] ?? '');
            $contrasena = $_POST['contrasena'] ?? '';
            $puesto = trim($_POST['puesto'] ?? '');
            $empresa_acceso = trim($_POST['empresa_acceso'] ?? 'Todas');

            if (empty($nombre) || empty($correo) || empty($puesto)) {
                $error = 'Los campos Nombre, Correo y Puesto son obligatorios.';
            } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
                $error = 'El formato del correo es inválido.';
            } else {
                // Verificar si existe el correo en otro usuario
                $existing = $this->usuarioModel->getByCorreo($correo);
                if ($existing && $existing['id'] != $id) {
                    $error = 'El correo ya está registrado por otro trabajador.';
                } else {
                    $updated = $this->usuarioModel->update($id, $nombre, $correo, $puesto, $contrasena ?: null, $empresa_acceso);
                    if ($updated) {
                        // Si el usuario editado es el actual logueado, actualizar la sesión
                        if ($_SESSION['user']['id'] == $id) {
                            $_SESSION['user']['nombre'] = $nombre;
                            $_SESSION['user']['correo'] = $correo;
                            $_SESSION['user']['puesto'] = $puesto;
                            $_SESSION['user']['empresa_acceso'] = $empresa_acceso;
                        }
                        
                        header('Location: index.php?c=usuario&a=index');
                        exit;
                    } else {
                        $error = 'Ocurrió un error al actualizar los datos.';
                    }
                }
            }
        }

        require_once __DIR__ . '/../views/trabajadores/edit.php';
    }

    public function updateDisponibilidad() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $disponibilidad = trim($_POST['disponibilidad'] ?? 'Disponible');
            if (in_array($disponibilidad, ['Disponible', 'No Disponible'])) {
                $id = $_SESSION['user']['id'];
                $updated = $this->usuarioModel->updateDisponibilidad($id, $disponibilidad);
                if ($updated) {
                    $_SESSION['user']['disponibilidad'] = $disponibilidad;
                }
            }
        }
        $referer = $_SERVER['HTTP_REFERER'] ?? 'index.php?c=ticket&a=index';
        header("Location: $referer");
        exit;
    }
}
