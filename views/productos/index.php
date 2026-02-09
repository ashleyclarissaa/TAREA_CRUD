<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Productos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="/TAREA_CRUD/public/css/style.css">
</head>
<body>
    <div class="container">
        <!-- Mensajes de éxito/error -->
        <?php if (isset($_GET['mensaje'])): ?>
            <?php if ($_GET['mensaje'] === 'creado'): ?>
                <div class="alert alert-success alert-dismissible fade show mensaje" role="alert">
                    <i class="bi bi-check-circle"></i> Producto creado exitosamente
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php elseif ($_GET['mensaje'] === 'actualizado'): ?>
                <div class="alert alert-info alert-dismissible fade show mensaje" role="alert">
                    <i class="bi bi-info-circle"></i> Producto actualizado exitosamente
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php elseif ($_GET['mensaje'] === 'eliminado'): ?>
                <div class="alert alert-warning alert-dismissible fade show mensaje" role="alert">
                    <i class="bi bi-trash"></i> Producto eliminado exitosamente
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
        <?php endif; ?>
        
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show mensaje" role="alert">
                <i class="bi bi-exclamation-circle"></i> Error: <?php echo htmlspecialchars($_GET['error']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Encabezado y botón crear -->
        <div class="site-header mb-4">
            <h1 class="site-title"><i class="bi bi-shop"></i> Tiendita - Gestión de Productos</h1>
            <a href="?controller=producto&action=create" class="btn-crear">
                <i class="bi bi-plus-circle"></i> Nuevo Producto
            </a>
        </div>

        <!-- Tabla de productos -->
        <div class="card tabla-productos">
            <div class="card-body">
                <?php if (count($productos) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Descripción</th>
                                    <th>Precio</th>
                                    <th>Stock</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($productos as $p): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($p->id); ?></td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($p->nombre); ?></strong>
                                        </td>
                                        <td><?php echo htmlspecialchars(substr($p->descripcion, 0, 50) . (strlen($p->descripcion) > 50 ? '...' : '')); ?></td>
                                        <td class="precio">$<?php echo number_format($p->precio, 2, '.', ','); ?></td>
                                        <td>
                                            <?php if ($p->stock <= 10): ?>
                                                <span class="stock-bajo"><i class="bi bi-exclamation-triangle"></i> <?php echo htmlspecialchars($p->stock); ?></span>
                                            <?php else: ?>
                                                <span class="stock-ok"><?php echo htmlspecialchars($p->stock); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="acciones">
                                                <a href="?controller=producto&action=edit&id=<?php echo $p->id; ?>" class="btn btn-warning btn-sm">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <a href="?controller=producto&action=delete&id=<?php echo $p->id; ?>" class="btn btn-danger btn-sm">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> No hay productos registrados. 
                        <a href="?controller=producto&action=create">Crear uno</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Footer -->
        <footer class="text-center mt-5 text-white">
            <p>&copy; 2026 Tiendita. Sistema de Gestión de Productos. Todos los derechos reservados.</p>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
