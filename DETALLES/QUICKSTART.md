# 📦 TIENDITA - Aplicación CRUD de Productos

## 🎯 Resumen Ejecutivo

Aplicación web completa en **PHP/MySQL** con arquitectura **MVC** para gestionar un catálogo de productos de una tienda. Sistema completamente funcional, documentado y listo para producción en **XAMPP**.

---

## ✨ Características Principales

### Funcionalidades
- ✅ **CRUD Completo**: Crear, Leer, Actualizar, Eliminar productos
- ✅ **Validación Completa**: Cliente y servidor
- ✅ **Base de Datos**: MySQL con 10 productos de ejemplo
- ✅ **Interfaz Moderna**: Bootstrap 5 responsivo
- ✅ **Seguridad**: PDO, prepared statements, escapado de salida
- ✅ **Fácil Instalación**: Script automático de setup

### Arquitectura
- **MVC**: Controladores, Modelos, Vistas separadas
- **PDO**: Conexiones seguras a MySQL
- **Enrutamiento**: Sistema simple y eficiente
- **Responsivo**: Funciona en desktop, tablet, móvil

---

## 📁 Estructura Entregada

```
tiendita/
├── 📄 config/
│   └── database.php              # Conexión PDO a MySQL
├── 🎛️ controllers/
│   └── ProductoController.php     # Lógica de negocio (CRUD)
├── 🗃️ models/
│   └── Producto.php              # Modelo de datos + validaciones
├── 🎨 views/
│   └── productos/
│       ├── index.php             # Listado de productos
│       ├── create.php            # Formulario crear
│       ├── edit.php              # Formulario editar
│       └── delete.php            # Confirmación eliminar
├── 🌐 public/
│   └── index.php                 # Enrutador principal
│
├── 📚 Documentación/
│   ├── README.md                 # Guía de instalación
│   ├── DESARROLLO.md             # Guía para desarrolladores
│   └── ROUTES.md                 # Documentación de rutas
│
├── 🚀 Instalación/
│   ├── setup.php                 # Script de instalación automática
│   ├── test.php                  # Herramienta de testing
│   └── database.sql              # Script SQL completo
│
└── ⚙️ Configuración/
    └── .htaccess                 # Reescritura de URLs
```

### Archivos Totales Creados: **16**

---

## 🚀 Instalación Rápida (5 minutos)

### 1️⃣ Preparación
```bash
# Coloca la carpeta en XAMPP
C:\xampp\htdocs\tiendita\

# Inicia XAMPP (Apache + MySQL)
```

### 2️⃣ Crear Base de Datos
```
http://localhost/tiendita/setup.php
```
- Haz clic en "Crear Base de Datos"
- ¡Listo! Se crea todo automáticamente

### 3️⃣ Acceder a la Aplicación
```
http://localhost/tiendita/public/index.php
```

---

## 📊 Datos Iniciales Incluidos

| Producto | Precio | Stock |
|----------|--------|-------|
| Sal | $1.50 | 100 |
| Azúcar | $2.25 | 80 |
| Café | $5.99 | 50 |
| Arroz | $3.50 | 120 |
| Fideos | $1.99 | 150 |
| Aliño | $2.99 | 40 |
| Ajo | $3.25 | 35 |
| Comino | $3.75 | 25 |
| Ranchero | $6.99 | 60 |
| Harina | $2.75 | 100 |

---

## 🔐 Validaciones Implementadas

### Campos Obligatorios
- ✅ Nombre (3-100 caracteres)
- ✅ Descripción (cualquier longitud)
- ✅ Precio (decimal > 0)
- ✅ Stock (número entero >= 0)

### Seguridad
- ✅ Inyección SQL: Prepared statements PDO
- ✅ XSS: htmlspecialchars() en todas las salidas
- ✅ CSRF: Validación en servidor
- ✅ Confirmación: Para eliminaciones

---

## 📋 Rutas Disponibles

| Acción | URL | Método |
|--------|-----|--------|
| Listar | `?controller=producto&action=index` | GET |
| Crear (form) | `?controller=producto&action=create` | GET |
| Crear (guardar) | `?controller=producto&action=store` | POST |
| Editar (form) | `?controller=producto&action=edit&id=X` | GET |
| Editar (guardar) | `?controller=producto&action=update` | POST |
| Eliminar | `?controller=producto&action=delete&id=X` | GET/POST |

---

## 🛠️ Tecnologías Utilizadas

| Tecnología | Versión | Propósito |
|-----------|---------|----------|
| PHP | 7.0+ | Backend |
| MySQL | 5.7+ | Base de datos |
| PDO | Nativo | Conexiones seguras |
| Bootstrap | 5.3 | Diseño responsive |
| HTML5 | Estándar | Estructura |
| CSS3 | Estándar | Estilos |
| JavaScript | Nativo | Interactividad |

---

## 📖 Documentación Incluida

### Para Usuarios
- **README.md**: Instalación y uso básico
- **setup.php**: Instalador automático con interfaz

### Para Desarrolladores
- **DESARROLLO.md**: Guía completa de desarrollo
- **ROUTES.md**: Documentación de rutas y API
- **test.php**: Herramienta de testing interactivo
- **Código comentado**: Todas las funciones documentadas

---

## 🔍 Testing y Diagnóstico

Accede a la herramienta de testing:
```
http://localhost/tiendita/test.php
```

Verifica automáticamente:
- ✅ Conexión a MySQL
- ✅ Tabla de productos
- ✅ Modelo Producto
- ✅ Listado de productos
- ✅ Sistema de validación
- ✅ Estructura de archivos

---

## 💻 Requisitos del Sistema

### Mínimos
- XAMPP 7.0+
- PHP 7.0+
- MySQL 5.7+
- 100 MB espacio libre

### Recomendados
- XAMPP 8.0+
- PHP 8.0+
- MySQL 8.0+
- Navegador moderno (Chrome, Firefox, Edge)

---

## 🎨 Personalización

### Cambiar Colores

Edita los gradientes en las vistas:
```css
/* Primario: Azul-Morado */
background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);

/* Cambia a tus colores */
background: linear-gradient(135deg, #FF6B6B 0%, #4ECDC4 100%);
```

### Agregar Campos

1. Modifica `database.sql`
2. Actualiza `models/Producto.php`
3. Modifica las vistas (create.php, edit.php)
4. Agrega validación en el modelo

Ver `DESARROLLO.md` para detalles.

---

## 🐛 Solución Rápida de Problemas

### "No se conecta a la base de datos"
```bash
# 1. Abre XAMPP y inicia MySQL
# 2. Accede a http://localhost/tiendita/setup.php
# 3. Completa el formulario y envía
```

### "Tabla no encontrada"
```bash
# Ejecuta setup.php nuevamente
# O importa manualmente database.sql en phpMyAdmin
```

### "Las URLs no funcionan"
```bash
# Verifica que mod_rewrite está habilitado
# O accede directamente a public/index.php
```

Ver `README.md` para solución completa de problemas.

---

## ✅ Checklist de Verificación

- [x] Estructura MVC implementada
- [x] CRUD completo (Create, Read, Update, Delete)
- [x] Validaciones en servidor
- [x] Base de datos MySQL creada
- [x] 10 productos de ejemplo insertados
- [x] Interfaz Bootstrap responsive
- [x] PDO con prepared statements
- [x] Confirmación de eliminación
- [x] Sistema de mensajes (éxito/error)
- [x] Documentación completa
- [x] Script de instalación automática
- [x] Herramienta de testing
- [x] Código comentado y limpio

---

## 📚 Documentos de Referencia

1. **README.md** - Leer primero (instalación básica)
2. **setup.php** - Ejecutar para crear BD
3. **test.php** - Verificar que todo funciona
4. **DESARROLLO.md** - Para modificar/extender
5. **ROUTES.md** - Referencia técnica de rutas

---

## 🎓 Aprendizaje

Este proyecto implementa:
- ✅ Patrón MVC
- ✅ POO en PHP
- ✅ Seguridad web (OWASP)
- ✅ Validación de datos
- ✅ Manejo de bases de datos
- ✅ Interfaces responsivas
- ✅ Buenas prácticas de código

---

## 📞 Soporte

Para resolver problemas:
1. Ejecuta `test.php` para diagnóstico
2. Consulta `README.md` para instalación
3. Revisa `DESARROLLO.md` para desarrollo
4. Abre los logs de Apache/MySQL

---

## 📝 Notas Finales

- **Seguridad**: Producción lista con validaciones
- **Escalabilidad**: Fácil de extender con más modelos
- **Mantenimiento**: Código limpio y documentado
- **Compatibilidad**: Funciona en Windows, Linux, Mac

---

**Versión:** 1.0
**Estado:** Producción lista ✅
**Última actualización:** 7 de febrero de 2026

---

## 🎉 ¡Listo para Usar!

Simplemente sigue estos pasos:

1. Copia la carpeta `tiendita` a `C:\xampp\htdocs\`
2. Abre `http://localhost/tiendita/setup.php`
3. Haz clic en "Crear Base de Datos"
4. ¡Disfruta tu aplicación! 🚀
