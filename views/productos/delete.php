<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmar Eliminación</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="/TAREA_CRUD/public/css/style.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="card-header" style="background:transparent;padding:14px 18px">
                <h4 class="mb-0"><i class="bi bi-exclamation-triangle-fill text-danger"></i> Confirmar Eliminación</h4>
            </div>
            <div class="card-body">
                <div class="icono-alerta">
                    <i class="bi bi-trash"></i>
                </div>
                
                <h5>¿Eliminar este producto?</h5>
                <p class="text-muted">Esta acción no se puede deshacer</p>

                <!-- Información del producto -->
                <div class="producto-info">
                    <h5><?php echo htmlspecialchars($producto->nombre); ?></h5>
                    <p>Precio: <strong>$<?php echo number_format($producto->precio, 2, '.', ','); ?></strong></p>
                    <p>Stock: <strong><?php echo htmlspecialchars($producto->stock); ?> unidades</strong></p>
                </div>

                <!-- Botones -->
                <form method="POST" action="?controller=producto&action=delete&id=<?php echo $producto->id; ?>">
                    <div class="botones">
                        <button type="submit" name="confirmar" value="1" class="btn btn-confirmar">
                            <i class="bi bi-trash"></i> Eliminar
                        </button>
                        <a href="?controller=producto&action=index" class="btn btn-cancelar">
                            <i class="bi bi-x-circle"></i> Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
