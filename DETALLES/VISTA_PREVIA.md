# 📸 Vista Previa - Tiendita

## Interfaz de Usuario

La aplicación utiliza **Bootstrap 5** con un diseño moderno y responsive.

---

## 🖥️ Página Principal - Listado de Productos

```
┌─────────────────────────────────────────────────────────────┐
│  🏪 Tiendita - Gestión de Productos      [+ Nuevo Producto]│
├─────────────────────────────────────────────────────────────┤
│                                                              │
│  ✅ Producto creado exitosamente                           │
│                                                              │
│  ┌────┬─────────┬──────────────┬────────┬────────┬────────┐│
│  │ ID │ Nombre  │ Descripción  │ Precio │ Stock  │ Acciones││
│  ├────┼─────────┼──────────────┼────────┼────────┼────────┤│
│  │ 1  │ Sal     │ Sal fina...  │ $1.50  │ 100    │ ✏️ 🗑️  ││
│  │ 2  │ Azúcar  │ Azúcar blan..│ $2.25  │ 80     │ ✏️ 🗑️  ││
│  │ 3  │ Café    │ Café molido..│ $5.99  │ ⚠️ 50  │ ✏️ 🗑️  ││
│  │ 4  │ Arroz   │ Arroz blanco │ $3.50  │ 120    │ ✏️ 🗑️  ││
│  │ 5  │ Fideos  │ Fideos pasta │ $1.99  │ 150    │ ✏️ 🗑️  ││
│  └────┴─────────┴──────────────┴────────┴────────┴────────┘│
│                                                              │
│  Stock bajo (< 10): Se muestra en rojo ⚠️                  │
│                                                              │
└─────────────────────────────────────────────────────────────┘
```

**Características:**
- Tabla con scroll horizontal en móvil
- Colores gradiente azul-morado
- Iconos de Bootstrap Icons
- Botones accesibles (✏️ editar, 🗑️ eliminar)

---

## 📝 Formulario - Crear Producto

```
┌─────────────────────────────────────────────────────────────┐
│  ✏️ Crear Nuevo Producto                                   │
├─────────────────────────────────────────────────────────────┤
│                                                              │
│  ❌ Errores encontrados:                                    │
│    • El nombre debe tener mínimo 3 caracteres              │
│    • El precio debe ser mayor que 0                        │
│                                                              │
│  Nombre del Producto *                                      │
│  ┌──────────────────────────────────────────────────────┐  │
│  │ Sa                                                   │  │
│  └──────────────────────────────────────────────────────┘  │
│  ⚠️ El nombre debe tener mínimo 3 caracteres              │
│                                                              │
│  Descripción *                                              │
│  ┌──────────────────────────────────────────────────────┐  │
│  │ Sal fina de mesa, bolsa 500g                         │  │
│  │                                                       │  │
│  └──────────────────────────────────────────────────────┘  │
│                                                              │
│  Precio ($) *          │  Stock (Cantidad) *                │
│  ┌────────────────────┐│ ┌────────────────────┐            │
│  │ -5                 ││ │ abc                │            │
│  └────────────────────┘│ └────────────────────┘            │
│  ⚠️ Mayor que 0       │ ⚠️ Número entero                   │
│                                                              │
│  [💾 Guardar] [❌ Cancelar]                                 │
│                                                              │
└─────────────────────────────────────────────────────────────┘
```

**Características:**
- Validación en tiempo real (servidor)
- Errores mostrados bajo cada campo
- Campos inválidos resaltados en rojo
- Datos se mantienen si hay error
- Botones prominentes

---

## ✏️ Formulario - Editar Producto

```
┌─────────────────────────────────────────────────────────────┐
│  ✏️ Editar Producto                                        │
├─────────────────────────────────────────────────────────────┤
│                                                              │
│  ID: 1 | Creado: 07/02/2026 10:30                          │
│                                                              │
│  Nombre del Producto *                                      │
│  ┌──────────────────────────────────────────────────────┐  │
│  │ Sal Fina de Mesa                                     │  │
│  └──────────────────────────────────────────────────────┘  │
│                                                              │
│  Descripción *                                              │
│  ┌──────────────────────────────────────────────────────┐  │
│  │ Sal fina de mesa, bolsa 500g, apta para cocina      │  │
│  │                                                       │  │
│  └──────────────────────────────────────────────────────┘  │
│                                                              │
│  Precio ($) *          │  Stock (Cantidad) *                │
│  ┌────────────────────┐│ ┌────────────────────┐            │
│  │ 1.50               ││ │ 100                │            │
│  └────────────────────┘│ └────────────────────┘            │
│                                                              │
│  [💾 Actualizar] [❌ Cancelar]                              │
│                                                              │
└─────────────────────────────────────────────────────────────┘
```

**Características:**
- Muestra información de creación
- Pre-carga datos actuales
- Mismo diseño que crear (consistencia)
- Botón de actualizar en lugar de guardar

---

## 🗑️ Confirmación - Eliminar Producto

```
┌──────────────────────────────────────────────┐
│  ⚠️ CONFIRMAR ELIMINACIÓN                    │
├──────────────────────────────────────────────┤
│                                              │
│             🗑️                              │
│                                              │
│  ¿Eliminar este producto?                   │
│  Esta acción no se puede deshacer            │
│                                              │
│  ┌──────────────────────────────────────┐   │
│  │          Sal Fina de Mesa            │   │
│  │ Precio: $1.50                        │   │
│  │ Stock: 100 unidades                  │   │
│  └──────────────────────────────────────┘   │
│                                              │
│  [🗑️ Eliminar] [❌ Cancelar]                 │
│                                              │
└──────────────────────────────────────────────┘
```

**Características:**
- Modal de confirmación rojo
- Muestra detalles del producto
- Advertencia clara de irreversibilidad
- Botones destacados

---

## 📱 Responsive Design

### Pantalla Completa (Desktop)
```
Tabla completa con todos los campos visible
Formularios de 2 columnas
```

### Tableta (Tablet)
```
Tabla con scroll horizontal
Formularios adaptados al ancho
```

### Móvil (Mobile)
```
Tabla de solo lectura con stack
Formularios en una sola columna
Botones a ancho completo
```

---

## 🎨 Paleta de Colores

| Elemento | Color | Uso |
|----------|-------|-----|
| Primario | `#667eea` (Azul) | Botones, encabezados |
| Secundario | `#764ba2` (Morado) | Gradientes, bordes |
| Éxito | `#28a745` (Verde) | Precios, validación OK |
| Error | `#dc3545` (Rojo) | Errores, stock bajo |
| Advertencia | `#ffc107` (Amarillo) | Alertas |
| Info | `#17a2b8` (Cian) | Información |
| Fondo | Gradiente azul-morado | Fondo de página |

---

## ✨ Animaciones y Efectos

- ✅ **Transiciones**: Suave al pasar sobre elementos
- ✅ **Sombras**: Profundidad en tarjetas
- ✅ **Hover**: Botones cambian color
- ✅ **Alertas**: Desaparecen automáticamente
- ✅ **Formularios**: Focus con borde de color

---

## 📊 Estados de Stock

| Stock | Apariencia | Significado |
|-------|-----------|------------|
| > 10 | Verde ✅ | Stock adecuado |
| 1-10 | Rojo ⚠️ | Stock bajo |
| 0 | Rojo ⚠️ | Agotado |

---

## 🔔 Mensajes del Sistema

### Creación Exitosa
```
✅ Producto creado exitosamente
(Verde, auto-cierre en 5 segundos)
```

### Actualización Exitosa
```
ℹ️ Producto actualizado exitosamente
(Azul, auto-cierre en 5 segundos)
```

### Eliminación Exitosa
```
🗑️ Producto eliminado exitosamente
(Amarillo, auto-cierre en 5 segundos)
```

### Error
```
❌ Error al guardar el producto
(Rojo, requiere cerrar manualmente)
```

---

## 🎯 Accesibilidad

- ✅ Labels con `<label for="">` conectados
- ✅ Atributos `required` en campos obligatorios
- ✅ Mensajes de error descriptivos
- ✅ Contraste suficiente de colores
- ✅ Navegación por teclado
- ✅ Iconos con títulos

---

## 📦 Elementos de Bootstrap Utilizados

- `container` - Contenedor principal
- `card` - Tarjetas
- `table-striped` - Tablas con rayas
- `btn-primary`, `btn-danger`, etc. - Botones
- `alert` - Alertas
- `form-group` - Grupos de formularios
- `form-control` - Inputs
- `modal` - Modales
- `badge` - Badges
- `d-flex`, `justify-content`, etc. - Grid

---

**Última actualización:** 7 de febrero de 2026
