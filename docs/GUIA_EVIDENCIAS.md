# Guía de evidencias para la entrega

Responde punto por punto a la retroalimentación del tutor:

> "no se evidencia en la entrega pantallazos, acceso ejecutable, instrucciones básicas de
> instalación ni evaluación y refinamiento documentados. Los dos enlaces del video redirigen
> al inicio de sesión. La descripción de herramientas no permite acreditar funcionalidades construidas."

| Observación | Cómo se atiende |
|---|---|
| Pantallazos | Sección 1 de esta guía (lista de capturas por HU) |
| Acceso ejecutable | Sección 2 (repositorio/ZIP + script SQL) |
| Instrucciones de instalación | [INSTALACION.md](INSTALACION.md) y [README.md](../README.md) |
| Evaluación y refinamiento | [EVALUACION_Y_REFINAMIENTO.md](EVALUACION_Y_REFINAMIENTO.md) |
| Enlaces del video | Sección 3 |
| Herramientas vs. funcionalidades | Sección 4 (tabla para pegar en el documento) |

---

## 1. Capturas de pantalla a incluir en el documento

Tómalas siguiendo el [MANUAL_DE_USUARIO.md](MANUAL_DE_USUARIO.md) sobre XAMPP.
Que se vea la **barra de direcciones** (prueba que corre en `localhost`).
Cada captura con un pie de figura: *"Figura N. … (HU0X, criterio Y)"*.

| # | Pantalla | Qué debe verse | HU |
|---|---|---|---|
| 1 | XAMPP Control Panel | Apache y MySQL en verde | Entorno |
| 2 | phpMyAdmin | Base `kora_sport` con sus 10 tablas | Entorno |
| 3 | Panel → Inicio | Indicadores | — |
| 4 | Panel → Productos (formulario) | Campos, fotos y tallas | HU01 |
| 5 | Panel → Productos → error | "No puedes registrar la misma talla dos veces" u otra validación | HU01 |
| 6 | Panel → Detalle de producto | Fotos e inventario por talla con *Disponible/Agotado* | HU01, HU02 |
| 7 | Tienda → Catálogo | Tarjetas con fotos y precios | HU07 |
| 8 | Tienda → Detalle | Selector de talla con existencias | HU07 |
| 9 | Tienda → Carrito | Productos, cantidades, subtotal y total | HU08 |
| 10 | Tienda → Carrito → error | "No hay suficientes unidades…" | HU08, HU02 |
| 11 | Tienda → Registro | Requisitos de contraseña en verde/rojo | HU06 |
| 12 | Tienda → Registro → error | "Este correo ya está registrado" | HU06 |
| 13 | Tienda → Finalizar compra con *Bogotá* | Contraentrega deshabilitada | HU09 |
| 14 | Tienda → Finalizar compra con *Ibagué* | Contraentrega disponible | HU09 |
| 15 | Tienda → Confirmación | Número de pedido y botón de WhatsApp | HU10 |
| 16 | WhatsApp Web | Mensaje prellenado con el pedido | HU10 |
| 17 | Panel → Pedidos → Ver detalle | Dirección, ciudad, método y productos | HU03 |
| 18 | Panel → Pedidos → Cancelado | Mensaje "cantidades devueltas" + existencias restauradas | HU04 |
| 19 | Panel → Ventas | Venta generada desde el pedido entregado | HU05 |
| 20 | Consola con `php tests\run.php` | "56 de 56 pruebas exitosas" | Evaluación |

---

## 2. Acceso ejecutable

Entrega **las tres cosas** para que el tutor pueda ejecutar el prototipo:

1. **El código completo**, en un repositorio público (GitHub/GitLab) o un ZIP compartido
   con acceso para "cualquier persona con el enlace". Incluye la carpeta `uploads/productos`
   (las fotografías) y `database/kora_sport.sql`.
2. **Las instrucciones**: el enlace a `docs/INSTALACION.md` o copia de la sección "Inicio rápido".
3. **Credenciales de prueba**: `demo@korasport.com` / `Demo123*`.

Opcional: publicar el prototipo en un hosting gratuito con PHP y MySQL y entregar la URL.
Si lo haces, recuerda agregar antes el inicio de sesión del administrador
(ver recomendaciones en EVALUACION_Y_REFINAMIENTO.md), porque el panel quedaría público.

---

## 3. Videos: enlaces que redirigen al inicio de sesión

El tutor no pudo ver los videos porque el archivo quedó compartido solo con personas
de la organización (OneDrive/SharePoint institucional pide iniciar sesión).

**OneDrive / SharePoint:**
1. Clic derecho sobre el video → **Compartir** → **Configuración del vínculo** (⚙).
2. Elige **"Cualquier persona con el vínculo"** y permiso **"Puede ver"** → **Aplicar** → **Copiar vínculo**.
3. Si esa opción aparece deshabilitada, la universidad la bloqueó: usa una de las alternativas.

**Alternativas:**
- **YouTube** → subir como **"No listado"** (solo lo ve quien tenga el enlace).
- **Google Drive** → Compartir → Acceso general → **"Cualquier persona con el enlace"** → Lector.

**Siempre:** abre el enlace en una **ventana de incógnito** antes de entregarlo.
Si se reproduce sin pedir cuenta, el tutor también podrá verlo.

**Guion sugerido (5–7 min):** instalación rápida (30 s) → tienda: registro, carrito,
compra con contraentrega y WhatsApp → panel: pedido, detalle, entregado → ventas →
cancelación y devolución de inventario → ejecución de `php tests\run.php`.

---

## 4. Herramientas y funcionalidades construidas (tabla para el documento)

Reemplaza la descripción general de herramientas por una tabla que relacione cada
herramienta con lo que se construyó y dónde se puede verificar:

| Herramienta | Uso concreto en KORA SPORT | Evidencia verificable |
|---|---|---|
| PHP 8 (POO) | Casos de uso, entidades, reglas de negocio y controladores con arquitectura hexagonal | `src/` · capturas 4–19 |
| MySQL / MariaDB | 10 tablas relacionadas, llaves foráneas, transacciones (pedido + inventario + venta) | `database/kora_sport.sql` · captura 2 |
| HTML5 + Bootstrap 5 | Interfaz adaptable del panel y la tienda | `views/` · capturas 3–19 |
| CSS3 | Identidad visual KORA SPORT | `assets/css/` |
| JavaScript | Validación de contraseña en vivo, cálculo del total, límites de cantidad por talla, regla de contraentrega | `assets/js/` · capturas 11, 13, 14 |
| WhatsApp (enlace `wa.me`) | Envío del resumen del pedido | captura 16 |
| XAMPP | Servidor Apache + MySQL local | captura 1 |
| Pruebas automáticas (PHP) | 56 pruebas de las reglas de negocio | `tests/` · captura 20 |
