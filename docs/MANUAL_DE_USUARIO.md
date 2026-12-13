# Manual de usuario — Recorrido para evaluar el prototipo

Recorrido de unos 10 minutos que pasa por las 10 historias de usuario.
Parte de la base de datos recién importada (`database/kora_sport.sql`).

---

## Parte 1. Tienda virtual — <http://localhost/kora_sport/tienda/>

### 1.1 Consultar el catálogo (HU07)
1. Abre la tienda: se ven 5 productos con carrusel de fotos, nombre, categoría, género y precio.
2. Pulsa **Ver producto** en *Tenis Air Max blanco y gris*.
3. Se muestran todas las fotos, la descripción y el selector de tallas con las existencias.

### 1.2 Agregar al carrito (HU08)
1. Elige la talla **41** (3 disponibles). El campo cantidad no permite más de 3.
2. Escribe **2** y pulsa **Agregar al carrito**.
3. En el carrito verás el producto, la talla, el precio, el subtotal y el **total**.
4. Cambia la talla o la cantidad y pulsa **Guardar**; prueba también **Eliminar**.
5. El contador del menú superior muestra cuántas unidades hay en el carrito.

### 1.3 Crear cuenta e iniciar sesión (HU06)
1. Pulsa **Continuar con la compra**: como no hay sesión, la tienda lleva al inicio de sesión (HU09-1).
2. Pulsa **Regístrate**. Prueba:
   - Teléfono con menos de 10 dígitos → error.
   - Correo `demo@korasport.com` → "Este correo ya está registrado".
   - Contraseña sin mayúscula o sin carácter especial → la lista de requisitos se marca en rojo.
3. Completa el registro con datos válidos → vuelve al inicio de sesión con un mensaje de éxito.
4. Inicia sesión: la tienda te devuelve directamente a **Finalizar compra**.

### 1.4 Finalizar la compra (HU09)
1. La dirección del registro aparece precargada y se puede modificar.
2. Escribe la ciudad **Bogotá**: la opción *Pago contraentrega* queda deshabilitada.
3. Cambia a **Ibagué, Tolima**: la opción se habilita.
4. Elige el método de pago, marca la casilla de confirmación y pulsa **Confirmar pedido**.

### 1.5 Confirmación y WhatsApp (HU10)
1. Se muestra el número de pedido, el resumen y el total.
2. **Enviar pedido por WhatsApp** abre WhatsApp con el mensaje listo
   (número de pedido, productos, tallas, cantidades, total y método de pago).
   El cliente lo revisa y lo envía.

---

## Parte 2. Panel administrativo — <http://localhost/kora_sport/>

### 2.1 Inicio
Indicadores: productos activos, clientes, pedidos pendientes y ventas acumuladas.

### 2.2 Productos e inventario (HU01, HU02)
1. **Productos** → formulario *Registrar nuevo producto*: nombre, referencia, categoría,
   género, descripción, precios (se formatean como `150.000`), de 1 a 5 fotografías y
   las tallas con su cantidad (**+ Agregar talla**).
2. Prueba los controles: talla repetida, sin fotografía, referencia ya existente.
3. En el listado: 👁 **ver** (fotos, precios, inventario por talla con estado
   *Disponible/Agotado*), ✏️ **editar** y 🗑 **eliminar** (se oculta, pero se conserva su historial).
4. Abre el detalle del producto comprado en la Parte 1: la talla 41 ahora tiene **1** unidad (HU02-3).

### 2.3 Clientes
Registrar, editar y eliminar clientes. Un cliente con pedidos no se puede eliminar.

### 2.4 Pedidos (HU03, HU04)
1. El pedido de la Parte 1 aparece como **Pendiente**. **Ver detalle** muestra dirección,
   ciudad, método de pago y productos.
2. Cambia el estado a **En preparación** y luego a **Enviado**.
3. Registra un pedido manual: elige un cliente, agrega productos (el total se calcula solo)
   y pulsa **Guardar pedido**.
4. Cambia ese pedido a **Cancelado**: las unidades vuelven al inventario (compruébalo en Productos)
   y el pedido se conserva como *Cancelado*.

### 2.5 Ventas (HU05)
1. Cambia el pedido de la Parte 1 a **Entregado** (pide confirmación).
2. En **Ventas** aparece la venta con número de pedido, cliente, productos, tallas,
   cantidades y total.
3. Un pedido entregado ya no se puede modificar, por lo que no se generan ventas duplicadas.
