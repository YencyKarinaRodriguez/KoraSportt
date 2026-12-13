# KORA SPORT — Sistema de gestión y tienda virtual

Prototipo funcional para la administración de una tienda de calzado deportivo:
**panel administrativo** (productos, inventario por tallas, clientes, pedidos y ventas) y
**tienda virtual** (catálogo, carrito, compra y envío del pedido por WhatsApp).

| | |
|---|---|
| **Lenguajes** | PHP 8.1+ (orientado a objetos), JavaScript, HTML5, CSS3 |
| **Base de datos** | MySQL / MariaDB (la que trae XAMPP) |
| **Interfaz** | Bootstrap 5.3 + Bootstrap Icons |
| **Arquitectura** | Hexagonal (Puertos y Adaptadores) — ver [docs/ARQUITECTURA.md](docs/ARQUITECTURA.md) |
| **Entorno** | XAMPP (Apache + MySQL) |

---

## Inicio rápido (XAMPP en Windows, 5 minutos)

1. Copia esta carpeta a `C:\xampp\htdocs\kora_sport`
   (debe quedar `C:\xampp\htdocs\kora_sport\index.php`).
2. Abre el **XAMPP Control Panel** e inicia **Apache** y **MySQL**.
3. Entra a <http://localhost/phpmyadmin> → pestaña **Importar** → selecciona
   `database/kora_sport.sql` → **Importar** (crea la BD con datos de demostración).
4. Verifica la conexión: <http://localhost/kora_sport/prueba_conexion.php>
5. Abre la aplicación:

| Módulo | Dirección |
|---|---|
| Panel administrativo | <http://localhost/kora_sport/> |
| Tienda virtual | <http://localhost/kora_sport/tienda/> |

**Cliente de prueba para la tienda:** `demo@korasport.com` / `Demo123*`

Instrucciones detalladas y solución de problemas:
**[docs/INSTALACION.md](docs/INSTALACION.md)**.

---

## Funcionalidades (historias de usuario)

| HU | Funcionalidad | Dónde verla |
|---|---|---|
| HU01 | Registrar, consultar y modificar productos con fotos (1 a 5) | Panel → Productos |
| HU02 | Existencias por talla; se descuentan al pedir y no se puede vender más de lo disponible | Panel → Productos → 👁 |
| HU03 | Listado de pedidos, detalle y cambio de estado (pendiente, en preparación, enviado, entregado, cancelado) | Panel → Pedidos |
| HU04 | Cancelar un pedido devuelve las unidades al inventario | Panel → Pedidos → Cancelado |
| HU05 | Al entregar un pedido se registra la venta automáticamente (sin duplicados) | Panel → Ventas |
| HU06 | Registro (teléfono de 10 dígitos, correo único, contraseña segura) e inicio de sesión | Tienda → Registrarse |
| HU07 | Catálogo con fotos, precios, tallas y existencias | Tienda |
| HU08 | Carrito: agregar, cambiar talla/cantidad, eliminar, total automático | Tienda → Carrito |
| HU09 | Finalizar compra: dirección, ciudad, Nequi / Bancolombia / Llave Bre-B, contraentrega solo en Ibagué | Tienda → Continuar con la compra |
| HU10 | Mensaje de WhatsApp con número de pedido, productos y total | Confirmación del pedido |

La verificación de cada criterio de aceptación está en
**[docs/EVALUACION_Y_REFINAMIENTO.md](docs/EVALUACION_Y_REFINAMIENTO.md)**.

---

## Estructura del proyecto

```
kora_sport/
├── index.php, productos/, clientes/, pedidos/, ventas/   ← páginas del panel (puntos de entrada)
├── tienda/                                               ← páginas de la tienda (puntos de entrada)
├── bootstrap.php          ← arranque: autocarga de clases + configuración
├── config/config.php      ← ÚNICO archivo de configuración (BD, URL, WhatsApp)
├── src/
│   ├── Domain/            ← NÚCLEO: entidades, reglas de negocio e interfaces (puertos)
│   ├── Application/       ← casos de uso (uno por historia de usuario)
│   └── Infrastructure/    ← adaptadores: MySQL, sesión, disco, controladores HTTP
├── views/                 ← plantillas HTML (solo presentación)
├── assets/                ← CSS, JavaScript e imágenes
├── uploads/productos/     ← fotografías de los productos
├── database/kora_sport.sql
├── tests/                 ← pruebas automáticas
└── docs/                  ← documentación
```

Cada archivo de página (por ejemplo `productos/index.php`) tiene solo dos líneas:
arranca la aplicación y llama al controlador correspondiente.

---

## Pruebas automáticas

No necesitan MySQL (usan repositorios en memoria):

```bash
php tests/run.php                       # Linux / macOS
C:\xampp\php\php.exe tests\run.php      # Windows con XAMPP
```

Resultado esperado: `Resultado: 56 de 56 pruebas exitosas`.

---

## Documentación

| Documento | Contenido |
|---|---|
| [docs/INSTALACION.md](docs/INSTALACION.md) | Manual de instalación y ejecución (XAMPP y modo demostración) |
| [docs/MANUAL_DE_USUARIO.md](docs/MANUAL_DE_USUARIO.md) | Recorrido guiado por cada módulo para evaluar el prototipo |
| [docs/ARQUITECTURA.md](docs/ARQUITECTURA.md) | Arquitectura hexagonal, principios de POO y SOLID aplicados |
| [docs/EVALUACION_Y_REFINAMIENTO.md](docs/EVALUACION_Y_REFINAMIENTO.md) | Matriz HU ↔ pruebas, resultados y mejoras realizadas |
| [docs/GUIA_EVIDENCIAS.md](docs/GUIA_EVIDENCIAS.md) | Capturas a incluir en la entrega y cómo compartir el video |
| [CAMBIOS.md](CAMBIOS.md) | Qué cambió respecto a la primera versión |
