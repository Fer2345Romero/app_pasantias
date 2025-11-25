<?php
// index.php (Punto de entrada único de la aplicación)

require_once __DIR__ . '/config/config.php';

// Iniciar sesión globalmente
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Definir Controlador y Acción por defecto
$controllerName = $_GET['controller'] ?? 'Auth'; // Por defecto: AuthController
$actionName = $_GET['action'] ?? 'login'; // Por defecto: login

// 2. Construir los nombres de clase y archivo
$controllerClass = $controllerName . 'Controller';
$controllerFile = 'controllers/' . $controllerClass . '.php';

// 3. Verificar si el archivo del controlador existe
if (!file_exists($controllerFile)) {
    // Si no existe, cargar una página de error o redirigir al home/login
    http_response_code(404);
    echo "Controlador $controllerClass no encontrado.";
    exit;
}

// 4. Incluir el controlador y crear su instancia
require_once $controllerFile;

// Verificar si la clase existe
if (!class_exists($controllerClass)) {
    http_response_code(500);
    echo "Clase de controlador no encontrada.";
    exit;
}
$controller = new $controllerClass();

// 5. Verificar si la acción (método) existe
if (!method_exists($controller, $actionName)) {
    http_response_code(404);
    echo "Acción $actionName no encontrada en el controlador $controllerClass.";
    exit;
}

// 6. Ejecutar la acción
$controller->$actionName();