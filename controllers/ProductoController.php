<?php
require_once '../config/Database.php';
require_once '../models/Producto.php';

class ProductoController {
    private $db;
    private $producto;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->producto = new Producto($this->db);
    }

    // Listo productos (index)
    public function index() {
        $stmt = $this->producto->getAll();
        $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        require_once '../views/producto/index.php';
    }

    // Muestro formulario de crear
    public function create() {
        require_once '../views/producto/create.php';
    }

    // Guardo en base de datos
    public function store() {
        // Validaciones
        $nombre = $_POST['nombre'] ?? '';
        $precio = $_POST['precio'] ?? 0;
        $stock = $_POST['stock'] ?? 0;
        $errores = [];

        if (strlen($nombre) < 3) $errores[] = "El nombre debe tener al menos 3 caracteres.";
        if ($precio <= 0) $errores[] = "El precio debe ser mayor a 0.";
        if ($stock < 0) $errores[] = "El stock no puede ser negativo.";

        if (empty($errores)) {
            $this->producto->nombre = $nombre;
            $this->producto->descripcion = $_POST['descripcion'];
            $this->producto->precio = $precio;
            $this->producto->stock = $stock;

            if ($this->producto->create()) {
                header("Location: index.php?controller=producto&action=index");
            } else {
                $error = "Error al guardar.";
                require_once '../views/producto/create.php';
            }
        } else {
            require_once '../views/producto/create.php';
        }
    }

    // Muestro formulario de edición
    public function edit($id) {
        $datosProducto = $this->producto->getById($id);
        require_once '../views/producto/edit.php';
    }

    // Actualizo en base de datos
    public function update($id) {
        $this->producto->id = $id;
        $this->producto->nombre = $_POST['nombre'];
        $this->producto->descripcion = $_POST['descripcion'];
        $this->producto->precio = $_POST['precio'];
        $this->producto->stock = $_POST['stock'];

        if ($this->producto->update()) {
            header("Location: index.php?controller=producto&action=index");
        } else {
            echo "Error al actualizar.";
        }
    }

    // Muestro confirmación de eliminación
    public function delete($id) {
        $datosProducto = $this->producto->getById($id);
        require_once '../views/producto/delete.php';
    }

    // Elimino definitivamente
    public function destroy($id) {
        $this->producto->id = $id;
        if ($this->producto->delete()) {
            header("Location: index.php?controller=producto&action=index");
        } else {
            echo "Error al eliminar.";
        }
    }
}
?>