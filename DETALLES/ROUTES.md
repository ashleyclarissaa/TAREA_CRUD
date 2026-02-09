/**
 * DOCUMENTACIÓN DE RUTAS Y ENRUTAMIENTO
 * 
 * Sistema de enrutamiento MVC para la aplicación Tiendita
 */

// ================================================================
// RUTAS DISPONIBLES
// ================================================================

/**
 * LISTAR TODOS LOS PRODUCTOS
 * 
 * Ruta: ?controller=producto&action=index
 * Método: GET
 * Acción: ProductoController->index()
 * Vista: views/productos/index.php
 * 
 * Ejemplo:
 * http://localhost/tiendita/public/index.php?controller=producto&action=index
 * 
 * Descripción:
 * Muestra una tabla con todos los productos registrados en la base de datos.
 * Incluye opciones para editar y eliminar productos.
 */


/**
 * FORMULARIO CREAR PRODUCTO
 * 
 * Ruta: ?controller=producto&action=create
 * Método: GET (mostrar formulario)
 * Acción: ProductoController->create()
 * Vista: views/productos/create.php
 * 
 * Ejemplo:
 * http://localhost/tiendita/public/index.php?controller=producto&action=create
 * 
 * Descripción:
 * Muestra el formulario para crear un nuevo producto.
 * Los datos se envían mediante POST a la acción "store".
 */


/**
 * GUARDAR NUEVO PRODUCTO
 * 
 * Ruta: ?controller=producto&action=store
 * Método: POST
 * Acción: ProductoController->store()
 * Vista: views/productos/create.php (si hay errores)
 * 
 * Parámetros POST:
 * - nombre (string): Nombre del producto (3-100 caracteres)
 * - descripcion (text): Descripción del producto
 * - precio (decimal): Precio del producto (> 0)
 * - stock (integer): Cantidad en stock (>= 0)
 * 
 * Descripción:
 * Valida los datos y guarda el nuevo producto en la base de datos.
 * Si la validación es exitosa, redirige a index con mensaje de éxito.
 * Si hay errores, muestra el formulario nuevamente con los errores.
 */


/**
 * FORMULARIO EDITAR PRODUCTO
 * 
 * Ruta: ?controller=producto&action=edit&id=X
 * Método: GET (mostrar formulario)
 * Acción: ProductoController->edit()
 * Vista: views/productos/edit.php
 * Parámetro: id (integer) - ID del producto a editar
 * 
 * Ejemplo:
 * http://localhost/tiendita/public/index.php?controller=producto&action=edit&id=1
 * 
 * Descripción:
 * Muestra el formulario para editar un producto específico.
 * Los datos se envían mediante POST a la acción "update".
 */


/**
 * ACTUALIZAR PRODUCTO
 * 
 * Ruta: ?controller=producto&action=update
 * Método: POST
 * Acción: ProductoController->update()
 * Vista: views/productos/edit.php (si hay errores)
 * 
 * Parámetros POST:
 * - id (integer): ID del producto a actualizar
 * - nombre (string): Nombre del producto (3-100 caracteres)
 * - descripcion (text): Descripción del producto
 * - precio (decimal): Precio del producto (> 0)
 * - stock (integer): Cantidad en stock (>= 0)
 * 
 * Descripción:
 * Valida los datos y actualiza el producto en la base de datos.
 * Si la validación es exitosa, redirige a index con mensaje de actualización.
 * Si hay errores, muestra el formulario nuevamente con los errores.
 */


/**
 * CONFIRMACIÓN ELIMINAR PRODUCTO
 * 
 * Ruta: ?controller=producto&action=delete&id=X
 * Método: GET (mostrar confirmación) o POST (confirmar eliminación)
 * Acción: ProductoController->delete()
 * Vista: views/productos/delete.php
 * Parámetro: id (integer) - ID del producto a eliminar
 * 
 * Ejemplo (GET):
 * http://localhost/tiendita/public/index.php?controller=producto&action=delete&id=1
 * 
 * Descripción:
 * GET: Muestra una pantalla de confirmación antes de eliminar.
 * POST: Elimina el producto de la base de datos (después de confirmar).
 */


// ================================================================
// ESTRUCTURA DE RESPUESTAS
// ================================================================

/**
 * MENSAJES DE ÉXITO
 * 
 * Después de crear, actualizar o eliminar, la aplicación redirige a:
 * ?controller=producto&action=index&mensaje=creado
 * ?controller=producto&action=index&mensaje=actualizado
 * ?controller=producto&action=index&mensaje=eliminado
 * 
 * Estas alertas se muestran automáticamente y desaparecen después de 5 segundos.
 */


/**
 * MENSAJES DE ERROR
 * 
 * En caso de problemas, la aplicación redirige a:
 * ?controller=producto&action=index&error=no_encontrado
 * ?controller=producto&action=index&error=no_especificado
 * 
 * Errores de validación se muestran en el formulario.
 */


// ================================================================
// EJEMPLOS DE USO CON CURL
// ================================================================

/*
EJEMPLO 1: Listar productos
curl "http://localhost/tiendita/public/index.php?controller=producto&action=index"

EJEMPLO 2: Acceder al formulario de crear
curl "http://localhost/tiendita/public/index.php?controller=producto&action=create"

EJEMPLO 3: Crear un producto (POST)
curl -X POST "http://localhost/tiendita/public/index.php?controller=producto&action=store" \
  -d "nombre=Nuevo Producto" \
  -d "descripcion=Una descripción del producto" \
  -d "precio=9.99" \
  -d "stock=50"

EJEMPLO 4: Editar un producto (ID 1)
curl -X POST "http://localhost/tiendita/public/index.php?controller=producto&action=update" \
  -d "id=1" \
  -d "nombre=Producto Actualizado" \
  -d "descripcion=Nueva descripción" \
  -d "precio=12.50" \
  -d "stock=75"

EJEMPLO 5: Eliminar un producto (ID 1)
curl -X POST "http://localhost/tiendita/public/index.php?controller=producto&action=delete&id=1" \
  -d "confirmar=1"
*/


// ================================================================
// FLUJO DE VALIDACIÓN
// ================================================================

/**
 * El sistema valida en el servidor utilizando Producto::validar()
 * 
 * Validaciones:
 * 
 * 1. NOMBRE:
 *    - No vacío
 *    - Mínimo 3 caracteres
 *    - Máximo 100 caracteres (por schema)
 * 
 * 2. DESCRIPCIÓN:
 *    - No vacía
 *    - Sin límite de caracteres
 * 
 * 3. PRECIO:
 *    - No vacío
 *    - Número válido (acepta decimales)
 *    - Mayor que 0
 *    - Máximo 10 dígitos (8 enteros + 2 decimales por schema)
 * 
 * 4. STOCK:
 *    - No vacío
 *    - Número entero válido
 *    - Mayor o igual a 0
 *    - Sin límite superior
 * 
 * Si alguna validación falla, se devuelven todos los errores en un array
 * y se muestra nuevamente el formulario con los datos ingresados.
 */


// ================================================================
// CONFIGURACIÓN DE SEGURIDAD
// ================================================================

/**
 * PROTECCIONES IMPLEMENTADAS:
 * 
 * 1. INYECCIÓN SQL:
 *    - Uso de prepared statements con PDO
 *    - Placeholders (?) en todas las consultas
 *    - Parámetros separados de la consulta SQL
 * 
 * 2. XSS (Cross-Site Scripting):
 *    - htmlspecialchars() en todas las salidas
 *    - Especialmente en campos de entrada de usuario
 * 
 * 3. VALIDACIÓN DE ENTRADA:
 *    - Validación en servidor (no solo en cliente)
 *    - Tipos de datos validados
 *    - Longitud de campos verificada
 * 
 * 4. ERRORES:
 *    - Mensajes de error genéricos
 *    - Sin exposición de detalles técnicos al usuario
 */


// ================================================================
// NOTAS ADICIONALES
// ================================================================

/**
 * - El controlador maneja automáticamente GET y POST
 * - Las vistas reciben variables del controlador
 * - La base de datos usa timestamps para fecha de creación
 * - Stock bajo se indica visualmente (< 10 unidades)
 * - Todos los iconos son de Bootstrap Icons
 * - El diseño es completamente responsivo
 */
