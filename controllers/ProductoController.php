<?php
/**
 * Controlador: ProductoController
 * Gestiona todas las acciones relacionadas con productos
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Producto.php';

class ProductoController
{
    private $db;
    private $producto;
    
    /**
     * Constructor - Inicializa la conexión y el modelo
     */
    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->producto = new Producto($this->db);
    }
    
    /**
     * Acción: Listar todos los productos
     */
    public function index()
    {
        $productos = $this->producto->obtenerTodos();
        require __DIR__ . '/../views/productos/index.php';
    }
    
    /**
     * Acción: Mostrar formulario para crear producto
     */
    public function create()
    {
        $producto = null;
        $errores = [];
        require __DIR__ . '/../views/productos/create.php';
    }
    
    /**
     * Acción: Guardar nuevo producto
     */
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $datos = [
                'nombre' => $_POST['nombre'] ?? '',
                'descripcion' => $_POST['descripcion'] ?? '',
                'precio' => $_POST['precio'] ?? '',
                'stock' => $_POST['stock'] ?? ''
            ];
            
            // Validar datos
            $errores = Producto::validar($datos);
            
            if (empty($errores)) {
                // Guardar en la base de datos
                if ($this->producto->crear($datos)) {
                    header('Location: ?controller=producto&action=index&mensaje=creado');
                    exit;
                } else {
                    $errores[] = 'Error al guardar el producto';
                }
            }
            
            // Mostrar formulario nuevamente con errores
            $producto = null;
            require __DIR__ . '/../views/productos/create.php';
        }
    }
    
    /**
     * Acción: Mostrar formulario para editar producto
     */
    public function edit()
    {
        $id = $_GET['id'] ?? null;
        
        if (!$id) {
            header('Location: ?controller=producto&action=index&error=no_especificado');
            exit;
        }
        
        $producto = $this->producto->obtenerPorId($id);
        
        if (!$producto) {
            header('Location: ?controller=producto&action=index&error=no_encontrado');
            exit;
        }
        
        $errores = [];
        require __DIR__ . '/../views/productos/edit.php';
    }
    
    /**
     * Acción: Actualizar producto
     */
    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? null;
            
            if (!$id) {
                header('Location: ?controller=producto&action=index&error=no_especificado');
                exit;
            }
            
            $datos = [
                'nombre' => $_POST['nombre'] ?? '',
                'descripcion' => $_POST['descripcion'] ?? '',
                'precio' => $_POST['precio'] ?? '',
                'stock' => $_POST['stock'] ?? ''
            ];
            
            // Validar datos
            $errores = Producto::validar($datos);
            
            if (empty($errores)) {
                // Actualizar en la base de datos
                if ($this->producto->actualizar($id, $datos)) {
                    header('Location: ?controller=producto&action=index&mensaje=actualizado');
                    exit;
                } else {
                    $errores[] = 'Error al actualizar el producto';
                }
            }
            
            // Mostrar formulario nuevamente con errores
            $producto = $this->producto->obtenerPorId($id);
            require __DIR__ . '/../views/productos/edit.php';
        }
    }
    
    /**
     * Acción: Eliminar producto (con confirmación)
     */
    public function delete()
    {
        $id = $_GET['id'] ?? null;
        
        if (!$id) {
            header('Location: ?controller=producto&action=index&error=no_especificado');
            exit;
        }
        
        // Obtener producto para confirmación
        $producto = $this->producto->obtenerPorId($id);
        
        if (!$producto) {
            header('Location: ?controller=producto&action=index&error=no_encontrado');
            exit;
        }
        
        // Si se confirma la eliminación
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirmar'])) {
            if ($this->producto->eliminar($id)) {
                header('Location: ?controller=producto&action=index&mensaje=eliminado');
                exit;
            } else {
                $error = 'Error al eliminar el producto';
                require __DIR__ . '/../views/productos/index.php';
            }
        }
        
        // Mostrar confirmación
        require __DIR__ . '/../views/productos/delete.php';
    }
}
