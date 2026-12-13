# Evaluación y refinamiento del prototipo

Este documento responde a la observación del tutor sobre la falta de
**evaluación y refinamiento documentados**. Registra cómo se verificó cada criterio de
aceptación, qué problemas se encontraron y qué se corrigió.

## 1. Estrategia de evaluación

| Nivel | Herramienta | Qué verifica | Resultado |
|---|---|---|---|
| Pruebas unitarias y de casos de uso | `php tests/run.php` | Reglas de negocio de las 10 HU sin base de datos | **56 / 56** exitosas |
| Pruebas de vistas | `tests/casos/06_vistas.php` | Todas las páginas se generan sin errores y escapan HTML | incluidas en las 56 |
| Prueba de punta a punta en navegador | `tests/e2e/recorrido_navegador.py` (Chrome) | Flujo completo de cliente y administrador con formularios, sesión, redirecciones y carga de fotos | **42 / 42** verificaciones |
| Prueba manual guiada | [MANUAL_DE_USUARIO.md](MANUAL_DE_USUARIO.md) | Recorrido de evaluación sobre XAMPP + MySQL | a registrar con capturas ([GUIA_EVIDENCIAS.md](GUIA_EVIDENCIAS.md)) |

> Las pruebas automáticas usan repositorios en memoria. El SQL de los adaptadores MySQL
> se conservó de la versión 1 (ya probada en XAMPP); la prueba manual sobre MySQL confirma
> la integración.

## 2. Matriz de trazabilidad: criterios de aceptación ↔ pruebas

| HU | Criterio | Prueba automática | Resultado |
|---|---|---|---|
| **HU01** | 1. Registrar productos | `02_productos` › Registrar producto… · E2E "Producto registrado con foto" | ✅ |
| | 2. Nombre, referencia, descripción y precio | `02_productos` › Campos obligatorios | ✅ |
| | 3. Cargar fotografías | `02_productos` › Fotografías: mínimo 1, máximo 5, tipo y tamaño · E2E "La foto subida se sirve" | ✅ |
| | 4. Consultar y modificar | `02_productos` › Modificar producto · E2E "Producto actualizado" | ✅ |
| **HU02** | 1. Cantidades por talla | `02_productos` › Registrar producto… (6 unidades en 2 tallas) | ✅ |
| | 2. Mostrar existencias | `06_vistas` › Panel: detalle de producto | ✅ |
| | 3. Descontar al confirmar pedidos | `04_pedidos` › Registrar pedido… descuenta · E2E "Talla 41: 3 - 2 = 1" | ✅ |
| | 4. Impedir compras mayores al inventario | `04_pedidos` › No se puede pedir más… · `05_tienda` › El carrito valida existencias | ✅ |
| **HU03** | 1. Mostrar pedidos | `06_vistas` › Panel: pedidos | ✅ |
| | 2. Consultar detalles | E2E "Detalle del pedido muestra ciudad y método" | ✅ *(agregado en v2)* |
| | 3. Actualizar estado | `04_pedidos` › Cambiar estado… | ✅ |
| | 4. Cinco estados | `01_dominio` › Los cinco estados del pedido | ✅ |
| **HU04** | 1–4. Cancelar, devolver unidades, actualizar existencias, conservar pedido | `04_pedidos` › Cancelar devuelve unidades… · E2E "Existencias vuelven a 5" | ✅ |
| **HU05** | 1–3. Venta con total, productos y cantidades | `04_pedidos` › Entregar registra la venta… | ✅ |
| | 4. Sin ventas duplicadas | `04_pedidos` › No se generan ventas duplicadas | ✅ |
| **HU06** | 1. Nombre, teléfono, dirección, correo y contraseña | `03_clientes` › Crear cuenta… | ✅ |
| | 2. Teléfono de 10 dígitos | `01_dominio` › Teléfono… | ✅ |
| | 3. Correo no registrado | `03_clientes` › Correo ya registrado | ✅ |
| | 4. Contraseña segura | `01_dominio` › Contraseña segura · E2E "Servidor rechaza contraseña débil" | ✅ |
| | 5. Confirmar contraseña | `01_dominio` › …y confirmación | ✅ |
| **HU07** | 1–4. Productos, fotos, precios, detalle, tallas y existencias | `05_tienda` › Catálogo… · `06_vistas` › Tienda: detalle | ✅ |
| **HU08** | 1–5. Agregar, mostrar, modificar/eliminar, validar existencias, total | `05_tienda` › Agregar…, Modificar…, El carrito valida… | ✅ |
| **HU09** | 1. Exigir sesión | E2E "Finalizar compra exige iniciar sesión" | ✅ |
| | 2. Mostrar y modificar dirección | E2E "Dirección precargada del cliente" | ✅ |
| | 3. Solicitar ciudad | `01_dominio` › Datos de entrega: validaciones | ✅ |
| | 4. Nequi, Bancolombia, Llave Bre-B | `06_vistas` › Finalizar compra | ✅ |
| | 5. Contraentrega solo en Ibagué | `01_dominio` › Contraentrega solo en Ibagué · E2E (deshabilitada en Bogotá, habilitada en "Ibagué, Tolima") | ✅ *(corregido en v2)* |
| | 6. Validar inventario | `05_tienda` › Si no hay existencias al confirmar… | ✅ |
| | 7. Registrar y descontar | `05_tienda` › Finalizar compra registra el pedido… | ✅ |
| **HU10** | 1–4. Confirmación, mensaje, WhatsApp, revisión por el cliente | `05_tienda` › Mensaje de WhatsApp… · E2E "Enlace de WhatsApp" | ✅ |

## 3. Hallazgos y refinamientos realizados

| # | Hallazgo en la versión 1 | Impacto | Refinamiento en la versión 2 |
|---|---|---|---|
| 1 | **No se entregaba el script de la base de datos.** | El prototipo no se podía instalar en otro equipo. | `database/kora_sport.sql` con tablas, llaves foráneas, restricciones únicas y datos de demostración. |
| 2 | Al escribir la ciudad sugerida "Ibagué, Tolima" (la del autocompletado) el pago contraentrega quedaba bloqueado: la coma no se tenía en cuenta. | Incumplía HU09-5. | `CiudadEntrega::esIbague()` ignora tildes, mayúsculas y signos; misma regla en JavaScript. |
| 3 | El administrador no podía ver la dirección, ciudad, método de pago ni productos de un pedido. | Incumplía HU03-2. | Botón **Ver detalle** en cada pedido. |
| 4 | Tras un error en el formulario de productos, el precio "120.000" se volvía a mostrar como "120". | Datos alterados al corregir. | Función `precio_formulario()`. |
| 5 | Tras un error al **registrar** un cliente, el formulario pasaba a modo "Actualizar" sin cliente. | El siguiente envío no guardaba nada. | El modo edición depende de que exista un id. |
| 6 | El texto decía "máximo 5 MB" pero el sistema aceptaba 6 MB. | Mensaje inconsistente. | Límite único en `config/config.php`; la vista muestra el valor real. |
| 7 | Errores técnicos de MySQL se mostraban tal cual al usuario. | Exposición de detalles internos. | Mensaje amigable; el detalle va al registro de errores de PHP. |
| 8 | Lógica de pedidos duplicada en panel y tienda, con mensajes distintos. | Mantenimiento difícil. | Un solo caso de uso `RegistrarPedido`. |
| 9 | Consultas dentro de ciclos (una por producto del catálogo, una por venta). | Lentitud al crecer. | Una sola consulta agrupada. |
| 10 | Rutas `/kora_sport` escritas a mano en varios archivos. | Fallaba si se renombraba la carpeta. | `base_url` en `config/config.php`. |
| 11 | Carpetas internas accesibles desde el navegador; se podía ejecutar PHP en `uploads/`. | Riesgo de seguridad. | Archivos `.htaccess` que bloquean `src/`, `config/`, `views/`, etc. y la ejecución en `uploads/`. |
| 12 | Archivos vacíos o sin uso (`login.php` en la raíz, `assets/js/app.js`). | Confusión. | Eliminados. |
| 13 | La tienda usaba dos estilos distintos (verde Bootstrap en login/registro, verde KORA en el resto). | Identidad visual inconsistente. | Un solo `tienda.css` y un menú común. |

## 4. Recomendaciones para una siguiente iteración

| Prioridad | Recomendación | Motivo |
|---|---|---|
| Alta | **Inicio de sesión para el administrador.** Hoy cualquiera que conozca la dirección del panel puede usarlo. | No estaba en las HU, pero es indispensable antes de publicar el sistema. |
| Alta | Protección CSRF (token oculto en los formularios POST). | Evita que otra página envíe formularios en nombre del usuario. |
| Media | Comprimir las fotografías al subirlas (las actuales pesan 4–5 MB cada una). | El catálogo carga lento en celulares. |
| Media | Recuperación de contraseña para clientes. | Usabilidad. |
| Media | Historial "Mis pedidos" para el cliente. | Seguimiento del pedido desde la tienda. |
| Baja | Búsqueda y filtros en el catálogo (categoría, género, talla). | Usabilidad cuando crezca el catálogo. |
| Baja | Reportes de ventas por rango de fechas. | Control comercial. |
