<?php
/**
 * ARCHIVO DE TESTING Y DESARROLLO
 * 
 * Este archivo contiene funciones de prueba para verificar la instalación
 * Accede a: http://localhost/tiendita/test.php
 */

// Incluir configuración de base de datos
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Producto.php';

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Testing - Tiendita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px 0;
        }
        .container {
            max-width: 900px;
        }
        .card {
            border: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px 10px 0 0 !important;
        }
        .test-result {
            padding: 15px;
            margin: 10px 0;
            border-radius: 8px;
            border-left: 4px solid;
        }
        .test-success {
            background: #d4edda;
            border-color: #28a745;
            color: #155724;
        }
        .test-error {
            background: #f8d7da;
            border-color: #dc3545;
            color: #721c24;
        }
        .test-info {
            background: #d1ecf1;
            border-color: #17a2b8;
            color: #0c5460;
        }
        pre {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            overflow-x: auto;
        }
        .tabla-test {
            font-size: 0.9rem;
        }
        .tabla-test td {
            padding: 8px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="card-header">
                <h2 class="mb-0"><i class="bi bi-tools"></i> Testing - Tiendita</h2>
            </div>
            <div class="card-body">
                <p class="lead">Verifica que la instalación se completó correctamente.</p>

                <!-- Test 1: Conexión a Base de Datos -->
                <h4 class="mt-4 mb-3">1. Conexión a Base de Datos</h4>
                <?php
                try {
                    $db = new Database();
                    $pdo = $db->getConnection();
                    echo '<div class="test-result test-success">
                        <strong><i class="bi bi-check-circle"></i> Conexión exitosa</strong>
                        <p class="mb-0">Se conectó correctamente a MySQL (tiendita)</p>
                    </div>';
                } catch (Exception $e) {
                    echo '<div class="test-result test-error">
                        <strong><i class="bi bi-x-circle"></i> Error de conexión</strong>
                        <p class="mb-0">' . htmlspecialchars($e->getMessage()) . '</p>
                    </div>';
                    exit;
                }
                ?>

                <!-- Test 2: Tabla Productos -->
                <h4 class="mt-4 mb-3">2. Tabla de Productos</h4>
                <?php
                try {
                    $stmt = $pdo->query("SELECT COUNT(*) as total FROM productos");
                    $result = $stmt->fetch(PDO::FETCH_OBJ);
                    
                    if ($result->total > 0) {
                        echo '<div class="test-result test-success">
                            <strong><i class="bi bi-check-circle"></i> Tabla exitosa</strong>
                            <p class="mb-0">Tabla "productos" existe con <strong>' . $result->total . ' registros</strong></p>
                        </div>';
                    } else {
                        echo '<div class="test-result test-info">
                            <strong><i class="bi bi-info-circle"></i> Tabla vacía</strong>
                            <p class="mb-0">La tabla existe pero no tiene registros. Ejecuta database.sql para insertar datos.</p>
                        </div>';
                    }
                } catch (PDOException $e) {
                    echo '<div class="test-result test-error">
                        <strong><i class="bi bi-x-circle"></i> Tabla no encontrada</strong>
                        <p class="mb-0">Ejecuta setup.php o database.sql para crear la tabla</p>
                    </div>';
                }
                ?>

                <!-- Test 3: Modelo Producto -->
                <h4 class="mt-4 mb-3">3. Modelo Producto</h4>
                <?php
                try {
                    $producto = new Producto($pdo);
                    $productos = $producto->obtenerTodos();
                    
                    echo '<div class="test-result test-success">
                        <strong><i class="bi bi-check-circle"></i> Modelo funcional</strong>
                        <p class="mb-0">Clase Producto cargada correctamente. ' . count($productos) . ' productos encontrados.</p>
                    </div>';
                } catch (Exception $e) {
                    echo '<div class="test-result test-error">
                        <strong><i class="bi bi-x-circle"></i> Error en modelo</strong>
                        <p class="mb-0">' . htmlspecialchars($e->getMessage()) . '</p>
                    </div>';
                }
                ?>

                <!-- Test 4: Listar Productos -->
                <h4 class="mt-4 mb-3">4. Listado de Productos</h4>
                <?php
                if (count($productos) > 0) {
                    echo '<div class="test-result test-success">
                        <strong><i class="bi bi-check-circle"></i> Productos encontrados</strong>
                    </div>';
                    
                    echo '<table class="table table-striped tabla-test">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Precio</th>
                                <th>Stock</th>
                            </tr>
                        </thead>
                        <tbody>';
                    
                    foreach (array_slice($productos, 0, 5) as $p) {
                        echo '<tr>
                            <td>' . htmlspecialchars($p->id) . '</td>
                            <td>' . htmlspecialchars($p->nombre) . '</td>
                            <td>$' . number_format($p->precio, 2) . '</td>
                            <td>' . htmlspecialchars($p->stock) . '</td>
                        </tr>';
                    }
                    
                    echo '</tbody></table>';
                    
                    if (count($productos) > 5) {
                        echo '<p class="text-muted">Mostrando 5 de ' . count($productos) . ' productos...</p>';
                    }
                } else {
                    echo '<div class="test-result test-info">
                        <strong><i class="bi bi-info-circle"></i> No hay productos</strong>
                        <p class="mb-0">Ejecuta database.sql para insertar datos de ejemplo.</p>
                    </div>';
                }
                ?>

                <!-- Test 5: Validación -->
                <h4 class="mt-4 mb-3">5. Sistema de Validación</h4>
                <?php
                // Prueba de validación
                $testData = [
                    'nombre' => 'Te',
                    'descripcion' => '',
                    'precio' => '-5',
                    'stock' => 'abc'
                ];
                
                $errores = Producto::validar($testData);
                
                if (count($errores) > 0) {
                    echo '<div class="test-result test-success">
                        <strong><i class="bi bi-check-circle"></i> Validación funcional</strong>
                        <p class="mb-0">Se detectaron ' . count($errores) . ' errores correctamente:</p>
                        <ul style="margin-top: 10px; margin-bottom: 0;">';
                    foreach ($errores as $error) {
                        echo '<li>' . htmlspecialchars($error) . '</li>';
                    }
                    echo '</ul>
                    </div>';
                } else {
                    echo '<div class="test-result test-error">
                        <strong><i class="bi bi-x-circle"></i> Validación con error</strong>
                        <p class="mb-0">No se detectaron los errores esperados</p>
                    </div>';
                }
                ?>

                <!-- Test 6: Archivos -->
                <h4 class="mt-4 mb-3">6. Estructura de Archivos</h4>
                <?php
                $archivos = [
                    'config/database.php' => 'Configuración de BD',
                    'models/Producto.php' => 'Modelo de datos',
                    'controllers/ProductoController.php' => 'Controlador',
                    'views/productos/index.php' => 'Vista listado',
                    'views/productos/create.php' => 'Vista crear',
                    'views/productos/edit.php' => 'Vista editar',
                    'views/productos/delete.php' => 'Vista eliminar',
                    'public/index.php' => 'Punto de entrada'
                ];
                
                $todosExisten = true;
                echo '<table class="table table-striped tabla-test">
                    <thead class="table-dark">
                        <tr><th>Archivo</th><th>Estado</th></tr>
                    </thead>
                    <tbody>';
                
                foreach ($archivos as $ruta => $desc) {
                    $existe = file_exists(__DIR__ . '/' . $ruta);
                    $todosExisten = $todosExisten && $existe;
                    
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($ruta) . '<br><small class="text-muted">' . $desc . '</small></td>';
                    echo '<td>';
                    if ($existe) {
                        echo '<span class="badge bg-success"><i class="bi bi-check-circle"></i> OK</span>';
                    } else {
                        echo '<span class="badge bg-danger"><i class="bi bi-x-circle"></i> NO ENCONTRADO</span>';
                    }
                    echo '</td>';
                    echo '</tr>';
                }
                
                echo '</tbody></table>';
                
                if ($todosExisten) {
                    echo '<div class="test-result test-success">
                        <strong><i class="bi bi-check-circle"></i> Estructura completa</strong>
                        <p class="mb-0">Todos los archivos están en su lugar</p>
                    </div>';
                }
                ?>

                <!-- Resumen -->
                <div class="alert alert-info mt-4">
                    <h5><i class="bi bi-info-circle"></i> Próximos Pasos</h5>
                    <ol class="mb-0">
                        <li>Si hay errores, verifica que XAMPP está ejecutándose</li>
                        <li>Verifica que la base de datos "tiendita" existe</li>
                        <li>Ejecuta <code>setup.php</code> para crear la BD automáticamente</li>
                        <li>Accede a la aplicación: <a href="public/index.php">Ir a Tiendita</a></li>
                    </ol>
                </div>
            </div>
        </div>

        <footer class="text-center text-white mb-4">
            <p>&copy; 2026 Tiendita. Sistema de Gestión de Productos.</p>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
