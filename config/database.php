<?php
/**
 * Configuración de la conexión a la base de datos
 * Utiliza PDO para conexiones seguras a MySQL
 */

class Database
{
    // Parámetros de conexión
    private $host = 'localhost';
    private $db_name = 'tiendita';
    private $user = 'root';
    private $password = '';
    private $charset = 'utf8mb4';
    
    // Conexión
    private $pdo;
    
    /**
     * Constructor - Establece la conexión a la base de datos
     */
    public function __construct()
    {
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->db_name};charset={$this->charset}";
            $this->pdo = new PDO($dsn, $this->user, $this->password);
            
            // Configurar PDO para lanzar excepciones en caso de error
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
        } catch (PDOException $e) {
            die('Error de conexión: ' . $e->getMessage());
        }
    }
    
    /**
     * Obtiene la instancia de PDO para realizar consultas
     * 
     * @return PDO
     */
    public function getConnection()
    {
        return $this->pdo;
    }
}
