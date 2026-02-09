# Tiendita - Sistema CRUD de Productos


Aplicación web en **PHP 7+** con arquitectura **MVC** que implementa un sistema CRUD completo para la gestión de productos de una tienda de artículos de uso diario.

Desarrollado utilizando:
- **PHP 7+** con orientación a objetos
- **MySQL** como base de datos
- **PDO** para conexiones seguras
- **Bootstrap 5** para interfaz responsiva
- **HTML5** y **CSS3**

---

##  Estructura del Proyecto

```
project/
├── controllers/
│   └── ProductoController.php      # Lógica de negocio
├── models/
│   └── Producto.php                # Modelo de datos
├── views/
│   └── productos/
│       ├── index.php               # Listado de productos
│       ├── create.php              # Formulario crear
│       ├── edit.php                # Formulario editar
│       └── delete.php              # Confirmación eliminar
├── config/
│   └── database.php                # Conexión PDO
├── public/
│   └── index.php                   # Punto de entrada
├── database.sql                    # Script SQL
└── README.md                       # Este archivo
```

---

## configuración Inicial

### 1. Requisitos Previos

- **XAMPP** instalado
- **PHP 7+**
- **MySQL 5.7+**
- Navegador web moderno

### 2. Crear la Base de Datos

#### Opción A: Usando phpMyAdmin 

1. Abre `http://localhost/phpmyadmin/`
2. Haz clic en "Nueva" o "New Database"
3. Nombre: `tiendita`
4. Collation: `utf8mb4_unicode_ci`
5. Crea la base de datos
6. Selecciona `tiendita` en el menú izquierdo
7. Haz clic en "SQL" (pestaña)
8. Copia y pega el contenido de `database.sql`
9. Ejecuta (botón "Continuar" o "Go")

#### Opción B: Usando línea de comandos

```bash
# Abre el símbolo del sistema como administrador
mysql -u root -p < database.sql

# Si no tiene contraseña:
mysql -u root < database.sql
```

### 3. Configurar XAMPP

1. Coloca la carpeta del proyecto en:
   ```
   C:\xampp\htdocs\tiendita\
   ```

2. Inicia XAMPP:
   - Apache (debe estar en verde)
   - MySQL (debe estar en verde)

3. Accede a la aplicación:
   ```
   http://localhost/tiendita/public/index.php
   ```

   O crea un `.htaccess` en la carpeta raíz para acceder directamente desde `http://localhost/tiendita/`

---

##  Funcionalidades

###  CRUD Completo

| Operación | Acción | Ruta |
|-----------|--------|------|
| **Listar** | index | `?controller=producto&action=index` |
| **Crear** | create | `?controller=producto&action=create` |
| **Guardar** | store | POST a create |
| **Editar** | edit | `?controller=producto&action=edit&id=X` |
| **Actualizar** | update | POST a edit |
| **Eliminar** | delete | `?controller=producto&action=delete&id=X` |

###  Características

- Tabla de productos con información detallada
- Formularios con validación en cliente y servidor
- Alertas visuales de error y éxito
- Indicadores de stock bajo (< 10 unidades)
- Interfaz responsiva con Bootstrap 5
- Confirmación antes de eliminar
- Uso de PDO con prepared statements (seguro contra inyección SQL)
- Encriptación de valores mostrados (htmlspecialchars)

---

##  Validaciones

### Validaciones de Servidor

**Nombre:**
- Obligatorio
- Mínimo 3 caracteres

**Descripción:**
- Obligatoria

**Precio:**
- Obligatorio
- Debe ser mayor que 0
- Formato decimal aceptado

**Stock:**
- Obligatorio
- Debe ser un número entero
- No puede ser negativo

Los errores se muestran en la vista con sus campos resaltados.

---

##  Estructura de Base de Datos

### Tabla: `productos`

```sql
CREATE TABLE productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### Datos Iniciales

La base de datos viene precargada con 10 productos de ejemplo:
- Sal
- Azúcar
- Café
- Arroz
- Fideos
- Aliño
- Ajo
- Comino
- Ranchero
- Harina

---

##  Configuración de Base de Datos

El archivo `config/database.php` contiene los parámetros de conexión:

```php
private $host = 'localhost';
private $db_name = 'tiendita';
private $user = 'root';
private $password = '';  // Vacía por defecto
```

**Si cambias la contraseña de MySQL**, edita estos valores en `config/database.php`.

---

##  Acceso a la Aplicación

### URLs Principales

```
Listado:           http://localhost/tiendita/public/index.php
Crear producto:    http://localhost/tiendita/public/index.php?controller=producto&action=create
Editar (ID=1):     http://localhost/tiendita/public/index.php?controller=producto&action=edit&id=1
Eliminar (ID=1):   http://localhost/tiendita/public/index.php?controller=producto&action=delete&id=1
```

---

## Solución de Problemas

### Error: "No se puede conectar a la base de datos"

- Verifica que MySQL está corriendo en XAMPP
- Verifica el usuario y contraseña en `config/database.php`
- Verifica que la base de datos `tiendita` existe

### Error: "Controlador no encontrado"

- Verifica que la URL está correctamente escrita
- Verifica que los archivos están en la carpeta correcta

### Los productos no aparecen

- Abre phpMyAdmin y verifica que hay datos en la tabla `productos`
- Ejecuta nuevamente el script `database.sql`

---

##  Código de Ejemplo

### Crear un Producto (desde el controlador)

```php
$datos = [
    'nombre' => 'Sal',
    'descripcion' => 'Sal fina de mesa',
    'precio' => 1.50,
    'stock' => 100
];

$errores = Producto::validar($datos);

if (empty($errores)) {
    $this->producto->crear($datos);
}
```

### Obtener un Producto

```php
$producto = $this->producto->obtenerPorId(1);
echo $producto->nombre;  // Sal
```

---

## Personalización

### Cambiar colores

Los colores principales están en los archivos `views/productos/*.php`:

```css
background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
```

Reemplaza los códigos hex con tus colores.

### Agregar campos adicionales

1. Modifica la tabla en `database.sql`
2. Actualiza la clase `Producto.php`
3. Actualiza los formularios en `views/productos/`

---

## Referencias

- [PHP Documentación Oficial](https://www.php.net/docs.php)
- [PDO Tutorial](https://www.php.net/manual/en/book.pdo.php)
- [Bootstrap 5 Docs](https://getbootstrap.com/docs/5.3/)
- [MySQL Docs](https://dev.mysql.com/doc/)

---

##  Autor

Desarrollado como práctica de arquitectura MVC en PHP con XAMPP by CLARISSA CENTENO.

---

##  Licencia

Este proyecto es de código libre para uso educativo.

**Última actualización:** 7 de febrero de 2026
