# Guía de Desarrollo - Tiendita

## 📚 Índice

1. [Estructura del Proyecto](#estructura-del-proyecto)
2. [Instalación](#instalación)
3. [Uso de la Aplicación](#uso-de-la-aplicación)
4. [Desarrollo y Extensión](#desarrollo-y-extensión)
5. [Solución de Problemas](#solución-de-problemas)

---

## Estructura del Proyecto

### Carpetas Principales

```
tiendita/
├── config/           # Configuración (conexión a BD)
├── controllers/      # Controladores MVC
├── models/          # Modelos de datos
├── views/           # Vistas HTML
│   └── productos/   # Vistas específicas de productos
├── public/          # Archivos públicos (punto de entrada)
├── database.sql     # Script SQL
├── setup.php        # Instalación automática
├── test.php         # Testing y diagnóstico
├── .htaccess        # Reescritura de URLs
└── README.md        # Documentación
```

### Archivos Clave

| Archivo | Propósito |
|---------|-----------|
| `public/index.php` | Enrutador principal de la aplicación |
| `config/database.php` | Conexión PDO a MySQL |
| `models/Producto.php` | Modelo con lógica CRUD |
| `controllers/ProductoController.php` | Controlador con acciones |
| `views/productos/*.php` | Plantillas HTML |

---

## Instalación

### Requisitos

- XAMPP instalado
- PHP 7.0+
- MySQL 5.7+
- Navegador web moderno

### Paso 1: Descargar/Copiar Proyecto

Coloca la carpeta `tiendita` en:
```
C:\xampp\htdocs\tiendita\
```

### Paso 2: Iniciar XAMPP

1. Abre XAMPP Control Panel
2. Inicia **Apache** (debe aparecer en verde)
3. Inicia **MySQL** (debe aparecer en verde)

### Paso 3: Crear Base de Datos

**Opción A: Automática (Recomendado)**
```
http://localhost/tiendita/setup.php
```

Completa el formulario y haz clic en "Crear Base de Datos"

**Opción B: Manual con phpMyAdmin**
1. Accede a `http://localhost/phpmyadmin/`
2. Copia el contenido de `database.sql`
3. Pega en la pestaña "SQL" y ejecuta

**Opción C: Línea de comandos**
```bash
mysql -u root < C:\xampp\htdocs\tiendita\database.sql
```

### Paso 4: Verificar Instalación

```
http://localhost/tiendita/test.php
```

Debería mostrar todos los tests en verde ✅

### Paso 5: Acceder a la Aplicación

```
http://localhost/tiendita/public/index.php
```

O si .htaccess está habilitado:
```
http://localhost/tiendita/
```

---

## Uso de la Aplicación

### Página Principal (Listado)

**URL:** `?controller=producto&action=index`

Muestra:
- Tabla con todos los productos
- Botones para editar y eliminar
- Botón para crear nuevo producto
- Alertas de éxito/error

**Características:**
- Stock bajo se resalta en rojo (< 10 unidades)
- Precios formateados con 2 decimales
- Ordenado por fecha más reciente

### Crear Producto

**URL:** `?controller=producto&action=create`

Formulario con campos:
- **Nombre** (requerido, mín 3 caracteres)
- **Descripción** (requerido)
- **Precio** (requerido, > 0)
- **Stock** (requerido, >= 0)

**Validación:**
- Servidor valida todos los campos
- Errores se muestran en el formulario
- Los datos se mantienen si hay error

### Editar Producto

**URL:** `?controller=producto&action=edit&id=X`

Permite modificar todos los campos de un producto existente.
- Pre-carga datos actuales
- Mismas validaciones que crear
- Muestra ID y fecha de creación

### Eliminar Producto

**URL:** `?controller=producto&action=delete&id=X`

1. Muestra confirmación con detalles del producto
2. Después de confirmar, elimina de la BD
3. Redirige a listado con mensaje

---

## Desarrollo y Extensión

### Agregar un Nuevo Campo a Producto

**1. Modificar Base de Datos**

Edita `database.sql` o ejecuta en phpMyAdmin:
```sql
ALTER TABLE productos ADD COLUMN categoria VARCHAR(50);
```

**2. Actualizar Modelo**

En `models/Producto.php`:
```php
// Agregar propiedad
public $categoria;

// En método crear()
public function crear($datos)
{
    $sql = "INSERT INTO productos (nombre, descripcion, precio, stock, categoria) 
            VALUES (?, ?, ?, ?, ?)";
    $stmt = $this->pdo->prepare($sql);
    
    return $stmt->execute([
        $datos['nombre'],
        $datos['descripcion'],
        $datos['precio'],
        $datos['stock'],
        $datos['categoria']  // Nuevo
    ]);
}
```

**3. Actualizar Vistas**

En `views/productos/create.php` y `edit.php`:
```html
<div class="form-group">
    <label for="categoria" class="form-label">Categoría</label>
    <input type="text" class="form-control" name="categoria">
</div>
```

**4. Agregar Validación**

En `models/Producto.php`:
```php
public static function validar($datos)
{
    // ... validaciones existentes ...
    
    if (empty($datos['categoria'])) {
        $errores['categoria'] = 'La categoría es obligatoria';
    }
    
    return $errores;
}
```

### Crear Nuevo Controlador

**1. Crear archivo**
```php
// controllers/NuevoController.php
class NuevoController
{
    public function index()
    {
        // Lógica aquí
        require __DIR__ . '/../views/nuevo/index.php';
    }
}
```

**2. Acceder desde URL**
```
?controller=nuevo&action=index
```

### Cambiar Diseño/Tema

Los estilos están en las secciones `<style>` de cada vista.

**Variables principales:**
```css
/* Color primario */
#667eea

/* Color secundario */
#764ba2

/* Gradiente */
linear-gradient(135deg, #667eea 0%, #764ba2 100%)
```

---

## Solución de Problemas

### Error: "No se puede conectar a la base de datos"

**Causas comunes:**
1. MySQL no está ejecutándose
2. La base de datos `tiendita` no existe
3. Usuario/contraseña incorrectos

**Solución:**
```bash
# Verifica que MySQL está corriendo
# En XAMPP, presiona "Start" junto a MySQL

# Crea la BD ejecutando:
http://localhost/tiendita/setup.php

# O verifica la contraseña en config/database.php
```

### Error: "Tabla 'tiendita.productos' doesn't exist"

**Solución:**
1. Accede a `http://localhost/tiendita/setup.php`
2. Ingresa credenciales MySQL
3. Haz clic en "Crear Base de Datos"

### Los productos no se guardan

**Verificar:**
1. En phpMyAdmin, ¿tiene datos la tabla `productos`?
2. ¿Aparecen errores en el navegador?
3. Revisa los logs de Apache: `C:\xampp\apache\logs\error.log`

### Errores de validación inesperados

**Depuración:**
```php
// En ProductoController.php, agrega:
var_dump($errores);  // Ver qué errores se detectan
var_dump($datos);    // Ver qué datos llegan
```

### Las URLs no funcionan (página en blanco)

**Asegúrate:**
1. El archivo `public/index.php` existe
2. El parámetro `controller` está correcto
3. El parámetro `action` existe en el controlador

**Debug:**
```
http://localhost/tiendita/test.php
```

---

## Tips de Desarrollo

### Agregar Logging

```php
// En cualquier lugar del código
file_put_contents(
    __DIR__ . '/debug.log',
    date('Y-m-d H:i:s') . ' - ' . print_r($datos, true) . "\n",
    FILE_APPEND
);
```

### Debugging con var_dump

```php
// En ProductoController::index()
echo '<pre>';
var_dump($productos);
echo '</pre>';
exit;
```

### Inspeccionar SQL

```php
// En models/Producto.php
echo "SQL: " . $sql . " | Parámetros: ";
var_dump($datos);
```

### Testing Manual con CURL

```bash
# Crear producto
curl -X POST "http://localhost/tiendita/public/index.php?controller=producto&action=store" ^
  -d "nombre=Test" ^
  -d "descripcion=Descripcion" ^
  -d "precio=10" ^
  -d "stock=5"
```

---

## Buenas Prácticas Implementadas

✅ **Arquitectura MVC** - Separación clara de responsabilidades
✅ **PDO con Prepared Statements** - Seguridad contra inyección SQL
✅ **Validación en Servidor** - No confiar solo en cliente
✅ **Escapado de Salida** - htmlspecialchars() en todas partes
✅ **Códigos Limpios** - Bien comentado y estructurado
✅ **Manejo de Errores** - Try-catch donde es necesario
✅ **Interfaz Responsiva** - Bootstrap 5
✅ **Confirmaciones** - Para acciones destructivas (eliminar)

---

## Referencias Útiles

- [PHP Manual](https://www.php.net/manual/es/)
- [PDO Tutorial](https://www.php.net/manual/en/book.pdo.php)
- [Bootstrap 5](https://getbootstrap.com/docs/5.3/)
- [MySQL Reference](https://dev.mysql.com/doc/)
- [XAMPP Documentation](https://www.apachefriends.org/)

---

**Última actualización:** 7 de febrero de 2026

**Versión:** 1.0 - Estable
