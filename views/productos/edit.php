<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Producto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="/TAREA_CRUD/public/css/style.css">
</head>
<body>
    <div class="container">
        <div class="card form-card mt-4">
            <div class="card-header" style="background:transparent;padding:14px 18px">
                <h4 class="mb-0"><i class="bi bi-pencil-square"></i> Editar Producto</h4>
            </div>
            <div class="card-body p-4">
                <!-- Información del producto actual -->
                <?php if ($producto): ?>
                    <div class="info-producto">
                        <small class="text-muted">
                            <strong>ID:</strong> <?php echo htmlspecialchars($producto->id); ?> | 
                            <strong>Creado:</strong> <?php echo htmlspecialchars(date('d/m/Y H:i', strtotime($producto->created_at))); ?>
                        </small>
                    </div>
                <?php endif; ?>

                <!-- Mostrar errores -->
                <?php if (!empty($errores)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong><i class="bi bi-exclamation-circle"></i> Errores encontrados:</strong>
                        <ul class="mb-0 mt-2">
                            <?php foreach ($errores as $campo => $error): ?>
                                <li><?php echo htmlspecialchars($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Formulario -->
                <form method="POST" action="?controller=producto&action=update" novalidate>
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($producto->id); ?>">

                    <div class="form-group">
                        <label for="nombre" class="form-label">Nombre del Producto *</label>
                        <input 
                            type="text" 
                            class="form-control <?php echo isset($errores['nombre']) ? 'is-invalid' : ''; ?>" 
                            id="nombre" 
                            name="nombre" 
                            placeholder="Ej: Sal, Azúcar, Café..."
                            value="<?php echo isset($_POST['nombre']) ? htmlspecialchars($_POST['nombre']) : htmlspecialchars($producto->nombre); ?>"
                            required
                        >
                        <?php if (isset($errores['nombre'])): ?>
                            <div class="invalid-feedback" style="display: block;">
                                <?php echo htmlspecialchars($errores['nombre']); ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="descripcion" class="form-label">Descripción *</label>
                        <textarea 
                            class="form-control <?php echo isset($errores['descripcion']) ? 'is-invalid' : ''; ?>" 
                            id="descripcion" 
                            name="descripcion" 
                            rows="4" 
                            placeholder="Ingrese una descripción detallada del producto..."
                            required
                        ><?php echo isset($_POST['descripcion']) ? htmlspecialchars($_POST['descripcion']) : htmlspecialchars($producto->descripcion); ?></textarea>
                        <?php if (isset($errores['descripcion'])): ?>
                            <div class="invalid-feedback" style="display: block;">
                                <?php echo htmlspecialchars($errores['descripcion']); ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="precio" class="form-label">Precio ($) *</label>
                                <input 
                                    type="number" 
                                    class="form-control <?php echo isset($errores['precio']) ? 'is-invalid' : ''; ?>" 
                                    id="precio" 
                                    name="precio" 
                                    placeholder="0.00" 
                                    step="0.01"
                                    value="<?php echo isset($_POST['precio']) ? htmlspecialchars($_POST['precio']) : htmlspecialchars($producto->precio); ?>"
                                    required
                                >
                                <?php if (isset($errores['precio'])): ?>
                                    <div class="invalid-feedback" style="display: block;">
                                        <?php echo htmlspecialchars($errores['precio']); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="stock" class="form-label">Stock (Cantidad) *</label>
                                <input 
                                    type="number" 
                                    class="form-control <?php echo isset($errores['stock']) ? 'is-invalid' : ''; ?>" 
                                    id="stock" 
                                    name="stock" 
                                    placeholder="0" 
                                    value="<?php echo isset($_POST['stock']) ? htmlspecialchars($_POST['stock']) : htmlspecialchars($producto->stock); ?>"
                                    required
                                >
                                <?php if (isset($errores['stock'])): ?>
                                    <div class="invalid-feedback" style="display: block;">
                                        <?php echo htmlspecialchars($errores['stock']); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Botones -->
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-submit btn-lg">
                            <i class="bi bi-save"></i> Actualizar Producto
                        </button>
                        <a href="?controller=producto&action=index" class="btn btn-secondary btn-cancel btn-lg">
                            <i class="bi bi-x-circle"></i> Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <footer class="text-center mt-5 text-white">
            <p>&copy; 2026 Tiendita. Sistema de Gestión de Productos.</p>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
