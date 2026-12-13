# Registro de cambios

## Versión 2.0.0 — Reestructuración

Objetivo: mismas funcionalidades, código organizado con arquitectura hexagonal y
principios de POO, más la documentación que pidió el tutor.

### Estructura
- Las páginas (`productos/index.php`, `tienda/carrito.php`, …) conservan sus mismas URLs,
  pero ahora solo invocan a un controlador (2 líneas cada una).
- Nuevo código organizado en `src/Domain`, `src/Application` y `src/Infrastructure`.
- HTML en `views/`, CSS en `assets/css/` y JavaScript en `assets/js/` (antes estaban mezclados).
- `config/conexion.php` → `config/config.php` (un solo lugar para BD, URL base y WhatsApp).
- `includes/header.php`, `sidebar.php`, `footer.php` → `views/admin/_layout/`.
- Eliminados: `login.php` (vacío) y `assets/js/app.js` (vacío).
- `assets/css/estilos.css` → `assets/css/admin.css`; nuevo `assets/css/tienda.css`.

### Agregado
- `database/kora_sport.sql`: esquema completo + datos de demostración.
- Pruebas automáticas (`tests/run.php`, 56 pruebas) y prueba en navegador (`tests/e2e/`).
- Botón **Ver detalle** en los pedidos del panel (HU03 criterio 2).
- Enlace **Ver tienda** en el menú del panel; columna *Correo* en clientes.
- Talla de cada producto en el mensaje de WhatsApp y en la confirmación.
- Archivos `.htaccess` de protección.
- Documentación en `README.md` y `docs/`.

### Corregido
- Contraentrega con la ciudad sugerida "Ibagué, Tolima" (antes se bloqueaba por la coma).
- Precio "120.000" que se mostraba como "120" al corregir un error del formulario.
- Formulario de clientes que pasaba a modo edición tras un error al registrar.
- Texto "máximo 5 MB" cuando el límite real era 6 MB.
- Mensajes técnicos de MySQL que llegaban al usuario.

### Sin cambios
Reglas de negocio, validaciones, mensajes al usuario, nombres de tablas y columnas,
claves de sesión, formato de rutas de las fotografías y URLs de todas las páginas.
Se usan exactamente las mismas tablas y columnas, por lo que la base de datos creada con la versión 1 también sirve para la versión 2.
