<?php
/**
 * PUNTO DE ENTRADA PRINCIPAL
 * 
 * Este archivo es el enrutador principal de la aplicación.
 * Gestiona las solicitudes GET y las direcciona al controlador y acción correspondiente.
 * 
 * Uso:
 * ?controller=producto&action=index     => Listar productos
 * ?controller=producto&action=create    => Mostrar formulario crear
 * ?controller=producto&action=store     => Guardar producto (POST)
 * ?controller=producto&action=edit&id=1 => Mostrar formulario editar
 * ?controller=producto&action=update    => Actualizar producto (POST)
 * ?controller=producto&action=delete&id=1 => Confirmar eliminación
 */

// Obtener parámetros de enrutamiento
$controller = $_GET['controller'] ?? 'producto';
$action = $_GET['action'] ?? 'index';

// Validar y construir la ruta del controlador
$controllerFile = __DIR__ . '/../controllers/' . ucfirst($controller) . 'Controller.php';

// Verificar que el archivo del controlador exista
if (!file_exists($controllerFile)) {
    die('Error: Controlador no encontrado: ' . htmlspecialchars($controller));
}

// Incluir el controlador
require_once $controllerFile;

// Crear instancia del controlador
$controllerClassName = ucfirst($controller) . 'Controller';
$controllerInstance = new $controllerClassName();

// Verificar que el método (acción) existe
if (!method_exists($controllerInstance, $action)) {
    die('Error: Acción no encontrada: ' . htmlspecialchars($action));
}

// Ejecutar la acción del controlador
$controllerInstance->$action();
