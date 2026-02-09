<?php
/**
 * Modelo: Producto
 * Gestiona todas las operaciones CRUD de productos
 */

class Producto
{
    private $pdo;
    private $tabla = 'productos';
    
    // Propiedades del producto
    public $id;
    public $nombre;
    public $descripcion;
    public $precio;
    public $stock;
    public $created_at;
    
    /**
     * Constructor - Recibe la conexión PDO
     * 
     * @param PDO $pdo
     */
    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }
    
    /**
     * Obtiene todos los productos
     * 
     * @return array Lista de todos los productos
     */
    public function obtenerTodos()
    {
        $sql = "SELECT * FROM {$this->tabla} ORDER BY created_at DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
    
    /**
     * Obtiene un producto por ID
     * 
     * @param int $id
     * @return object|false
     */
    public function obtenerPorId($id)
    {
        $sql = "SELECT * FROM {$this->tabla} WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }
    
    /**
     * Crea un nuevo producto
     * 
     * @param array $datos Datos del producto
     * @return bool
     */
    public function crear($datos)
    {
        $sql = "INSERT INTO {$this->tabla} (nombre, descripcion, precio, stock) 
                VALUES (?, ?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        
        return $stmt->execute([
            $datos['nombre'],
            $datos['descripcion'],
            $datos['precio'],
            $datos['stock']
        ]);
    }
    
    /**
     * Actualiza un producto existente
     * 
     * @param int $id
     * @param array $datos Datos del producto
     * @return bool
     */
    public function actualizar($id, $datos)
    {
        $sql = "UPDATE {$this->tabla} 
                SET nombre = ?, descripcion = ?, precio = ?, stock = ? 
                WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        
        return $stmt->execute([
            $datos['nombre'],
            $datos['descripcion'],
            $datos['precio'],
            $datos['stock'],
            $id
        ]);
    }
    
    /**
     * Elimina un producto por ID
     * 
     * @param int $id
     * @return bool
     */
    public function eliminar($id)
    {
        $sql = "DELETE FROM {$this->tabla} WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$id]);
    }
    
    /**
     * Valida los datos del producto
     * 
     * @param array $datos
     * @return array Array con errores (vacío si es válido)
     */
    public static function validar($datos)
    {
        $errores = [];
        
        // Validar nombre
        if (empty($datos['nombre'])) {
            $errores['nombre'] = 'El nombre es obligatorio';
        } elseif (strlen($datos['nombre']) < 3) {
            $errores['nombre'] = 'El nombre debe tener mínimo 3 caracteres';
        }
        
        // Validar descripción
        if (empty($datos['descripcion'])) {
            $errores['descripcion'] = 'La descripción es obligatoria';
        }
        
        // Validar precio
        if (empty($datos['precio'])) {
            $errores['precio'] = 'El precio es obligatorio';
        } elseif (!is_numeric($datos['precio']) || $datos['precio'] <= 0) {
            $errores['precio'] = 'El precio debe ser mayor que 0';
        }
        
        // Validar stock
        if (empty($datos['stock']) && $datos['stock'] !== '0') {
            $errores['stock'] = 'El stock es obligatorio';
        } elseif (!is_numeric($datos['stock']) || $datos['stock'] < 0) {
            $errores['stock'] = 'El stock debe ser un número no negativo';
        }
        
        return $errores;
    }
}
