<?php
require_once __DIR__ . '/../models/Usuario.php';

class AuthController {
    private $usuarioModel;

    public function __construct() {
        $this->usuarioModel = new Usuario();
    }

    public function login() {
        if (isset($_SESSION['user'])) {
            header('Location: index.php?c=ticket&a=index');
            exit;
        }

        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $correo = trim($_POST['correo'] ?? '');
            $contrasena = $_POST['contrasena'] ?? '';

            if (empty($correo) || empty($contrasena)) {
                $error = 'Por favor ingresa todos los campos.';
            } else {
                $user = $this->usuarioModel->getByCorreo($correo);
                if ($user && password_verify($contrasena, $user['contrasena'])) {
                    $_SESSION['user'] = [
                        'id' => $user['id'],
                        'nombre' => $user['nombre'],
                        'correo' => $user['correo'],
                        'puesto' => $user['puesto'],
                        'disponibilidad' => $user['disponibilidad'] ?? 'Disponible',
                        'empresa_acceso' => $user['empresa_acceso'] ?? 'Todas'
                    ];
                    header('Location: index.php?c=ticket&a=index');
                    exit;
                } else {
                    $error = 'Correo o contraseña incorrectos.';
                }
            }
        }

        require_once __DIR__ . '/../views/auth/login.php';
    }

    public function logout() {
        session_destroy();
        header('Location: index.php?c=auth&a=login');
        exit;
    }
}
