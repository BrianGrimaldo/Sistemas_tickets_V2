<?php
// Iniciar la sesión de PHP
session_start();

// Definir BASE_URL para rutas absolutas dinámicamente (Soporta XAMPP y Banahosting)
$baseUrl = str_replace('public/index.php', '', $_SERVER['SCRIPT_NAME']);
define('BASE_URL', $baseUrl);

// Configurar zona horaria a GMT-6 (Centroamérica)
date_default_timezone_set('America/El_Salvador');

// Definir controladores y sus rutas
require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/TicketController.php';
require_once __DIR__ . '/../controllers/UsuarioController.php';
require_once __DIR__ . '/../controllers/TicketInternoController.php';

// Enrutador básico
$controllerName = isset($_GET['c']) ? trim($_GET['c']) : 'ticket';
$actionName = isset($_GET['a']) ? trim($_GET['a']) : 'create';

// Normalizar nombres
$controllerClass = ucfirst($controllerName) . 'Controller';

if (class_exists($controllerClass)) {
    $controllerInstance = new $controllerClass();
    
    if (method_exists($controllerInstance, $actionName)) {
        $controllerInstance->$actionName();
    } else {
        // Acción no encontrada
        http_response_code(404);
        die('Acción no encontrada en el controlador.');
    }
} else {
    // Controlador no encontrado
    http_response_code(404);
    die('Controlador no encontrado en el sistema.');
}
