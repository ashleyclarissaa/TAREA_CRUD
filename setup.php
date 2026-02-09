<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configuración - Tiendita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .container {
            max-width: 700px;
        }
        .card {
            border: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            border-radius: 12px;
        }
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 12px 12px 0 0 !important;
            border-bottom: none;
        }
        .card-title {
            font-size: 1.8rem;
            margin: 0;
        }
        .card-body {
            padding: 40px 30px;
        }
        .paso {
            margin-bottom: 25px;
            padding: 15px;
            background: #f8f9fa;
            border-left: 4px solid #667eea;
            border-radius: 8px;
        }
        .paso h5 {
            color: #667eea;
            margin-bottom: 10px;
            font-weight: 600;
        }
        .paso p {
            margin: 0;
            color: #555;
            line-height: 1.6;
        }
        .paso code {
            background: #fff;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 0.9rem;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }
        .form-control {
            border-radius: 8px;
            border: 2px solid #e0e0e0;
            padding: 10px 12px;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-setup {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 12px 30px;
            font-weight: 600;
            border-radius: 8px;
            width: 100%;
            font-size: 1rem;
        }
        .btn-setup:hover {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
            color: white;
        }
        .alert-success, .alert-danger {
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .resultado {
            margin-top: 25px;
            padding: 20px;
            border-radius: 8px;
            display: none;
        }
        .resultado.exito {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
            display: block;
        }
        .resultado.error {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
            display: block;
        }
        .enlace-ir {
            text-align: center;
            margin-top: 20px;
        }
        .enlace-ir a {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 10px 30px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-block;
            font-weight: 600;
        }
        .enlace-ir a:hover {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="card-header p-4">
                <h4 class="card-title"><i class="bi bi-gear"></i> Configuración Inicial - Tiendita</h4>
            </div>
            <div class="card-body">
                <?php
                // Crear base de datos automáticamente
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $host = $_POST['host'] ?? 'localhost';
                    $user = $_POST['user'] ?? 'root';
                    $password = $_POST['password'] ?? '';
                    
                    try {
                        // Conectar a MySQL (sin base de datos específica)
                        $pdo = new PDO("mysql:host={$host}", $user, $password);
                        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                        
                        // Leer el archivo SQL
                        $sqlFile = __DIR__ . '/database.sql';
                        if (!file_exists($sqlFile)) {
                            throw new Exception('Archivo database.sql no encontrado');
                        }
                        
                        $sql = file_get_contents($sqlFile);
                        
                        // Ejecutar todas las consultas
                        $pdo->exec($sql);
                        
                        $exito = true;
                        $mensaje = '✅ ¡Base de datos configurada exitosamente! La tabla "tiendita" y los datos iniciales han sido creados.';
                        
                    } catch (PDOException $e) {
                        $exito = false;
                        $mensaje = '❌ Error al configurar la base de datos: ' . htmlspecialchars($e->getMessage());
                    } catch (Exception $e) {
                        $exito = false;
                        $mensaje = '❌ Error: ' . htmlspecialchars($e->getMessage());
                    }
                }
                ?>

                <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
                    <div class="resultado <?php echo $exito ? 'exito' : 'error'; ?>">
                        <h5>
                            <i class="bi bi-<?php echo $exito ? 'check-circle' : 'x-circle'; ?>"></i>
                            <?php echo $exito ? 'Éxito' : 'Error'; ?>
                        </h5>
                        <p><?php echo $mensaje; ?></p>
                        
                        <?php if ($exito): ?>
                            <div class="enlace-ir">
                                <a href="public/index.php">
                                    <i class="bi bi-arrow-right"></i> Ir a la Aplicación
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <h5 class="mb-4"><i class="bi bi-info-circle"></i> Instrucciones de Configuración</h5>
                    
                    <div class="paso">
                        <h5><i class="bi bi-1-circle-fill"></i> Requisitos</h5>
                        <p>Asegúrate de que XAMPP está ejecutándose y MySQL está activo.</p>
                    </div>

                    <div class="paso">
                        <h5><i class="bi bi-2-circle-fill"></i> Credenciales de MySQL</h5>
                        <p>Ingresa los datos de conexión a MySQL. Por defecto:</p>
                        <ul style="margin: 10px 0 0 0; padding-left: 20px;">
                            <li><strong>Host:</strong> localhost</li>
                            <li><strong>Usuario:</strong> root</li>
                            <li><strong>Contraseña:</strong> (vacía)</li>
                        </ul>
                    </div>

                    <form method="POST" class="mt-4">
                        <div class="form-group">
                            <label for="host" class="form-label">Host de MySQL</label>
                            <input 
                                type="text" 
                                class="form-control" 
                                id="host" 
                                name="host" 
                                value="localhost"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="user" class="form-label">Usuario MySQL</label>
                            <input 
                                type="text" 
                                class="form-control" 
                                id="user" 
                                name="user" 
                                value="root"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="password" class="form-label">Contraseña MySQL</label>
                            <input 
                                type="password" 
                                class="form-control" 
                                id="password" 
                                name="password" 
                                placeholder="Dejar vacío si no tiene contraseña"
                            >
                        </div>

                        <button type="submit" class="btn-setup">
                            <i class="bi bi-play-circle"></i> Crear Base de Datos
                        </button>
                    </form>

                    <div class="paso mt-4">
                        <h5><i class="bi bi-lightbulb"></i> Nota</h5>
                        <p>Este script creará automáticamente:</p>
                        <ul style="margin: 10px 0 0 0; padding-left: 20px;">
                            <li>La base de datos <code>tiendita</code></li>
                            <li>La tabla <code>productos</code></li>
                            <li>10 registros de ejemplo</li>
                        </ul>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <footer class="text-center mt-5 text-white">
            <p>&copy; 2026 Tiendita. Sistema de Gestión de Productos.</p>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
