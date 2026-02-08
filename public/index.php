<?php
// 1. Obtener controlador y acción de la URL, valores por defecto
$controller = isset($_GET['controller']) ? $_GET['controller'] : 'producto';
$action = isset($_GET['action']) ? $_GET['action'] : 'index';
$id = isset($_GET['id']) ? $_GET['id'] : null;

// 2. Definir la ruta del archivo controlador
// Convertimos 'producto' a 'ProductoController'
$controllerName = ucfirst($controller) . 'Controller';
$controllerFile = '../controllers/' . $controllerName . '.php';

// 3. Verificar si el archivo existe
if (file_exists($controllerFile)) {
    require_once $controllerFile;
    
   
    $controllerObject = new $controllerName();

    // 4. Verificar si el método (acción) existe en el controlador
    if (method_exists($controllerObject, $action)) {
        if ($id) {
            
            $controllerObject->$action($id);
        } else {
            
            $controllerObject->$action();
        }
    } else {
        echo "Error: La acción '$action' no existe.";
    }
} else {
    echo "Error: El controlador '$controller' no existe.";
}
?>