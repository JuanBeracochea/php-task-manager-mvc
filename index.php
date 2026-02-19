<?php
// Controlador frontal (Front Controller)

// Configuración de errores (comentar en producción)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Obtener controlador y acción de la URL
$controller = isset($_GET['controller']) ? $_GET['controller'] : 'tarea';
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

// Capitalizar el nombre del controlador
$controllerName = ucfirst($controller) . 'Controller';
$controllerFile = __DIR__ . '/controllers/' . $controllerName . '.php';

// Verificar si existe el archivo del controlador
if (!file_exists($controllerFile)) {
    die("Error: El controlador '$controllerName' no existe.");
}

// Incluir el archivo del controlador
require_once $controllerFile;

// Verificar si existe la clase del controlador
if (!class_exists($controllerName)) {
    die("Error: La clase '$controllerName' no existe.");
}

// Instanciar el controlador
$controllerObj = new $controllerName();

// Verificar si existe el método (acción)
if (!method_exists($controllerObj, $action)) {
    die("Error: La acción '$action' no existe en el controlador '$controllerName'.");
}

// Ejecutar la acción
$controllerObj->$action();
?>