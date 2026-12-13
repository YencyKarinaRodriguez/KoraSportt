# Arquitectura de KORA SPORT

## 1. Antes y después

**Versión 1:** cada página (`productos/index.php`, `tienda/finalizar_compra.php`...) mezclaba
en un solo archivo de hasta 1.200 líneas las consultas SQL, las reglas de negocio, el HTML,
el CSS y el JavaScript. La misma lógica (por ejemplo, "registrar un pedido y descontar el
inventario") estaba copiada en dos lugares con pequeñas diferencias.

**Versión 2:** el código se organizó con **arquitectura hexagonal** (también llamada
*Puertos y Adaptadores*). La funcionalidad es la misma; cambia dónde vive cada responsabilidad.

## 2. Idea central

```mermaid
flowchart LR
    subgraph Entrada["Adaptadores de entrada"]
        N[Navegador] --> P["Páginas<br/>productos/index.php<br/>tienda/carrito.php ..."]
        P --> C["Controladores<br/>Infrastructure/Http/Controller"]
    end

    subgraph Nucleo["Núcleo (no depende de nada externo)"]
        C --> UC["Casos de uso<br/>Application/*"]
        UC --> D["Dominio<br/>entidades y reglas<br/>Domain/Model"]
        UC --> PU(["Puertos (interfaces)<br/>Domain/Repository<br/>Application/Port"])
    end

    subgraph Salida["Adaptadores de salida"]
        PU -.implementa.- M["MySQL<br/>Persistence/MySql"]
        PU -.implementa.- S["Sesión PHP<br/>Session"]
        PU -.implementa.- F["Disco<br/>Storage"]
        PU -.implementa.- T["Memoria<br/>(pruebas)"]
    end
```

- El **dominio** y los **casos de uso** no conocen MySQL, `$_POST`, `$_SESSION` ni HTML.
- Necesitan guardar o leer datos a través de **puertos**: interfaces como `PedidoRepository`.
- La **infraestructura** implementa esos puertos (`MySqlPedidoRepository`) y conecta
  el mundo exterior (HTTP) con los casos de uso.
- La regla de dependencias: **las flechas siempre apuntan hacia el núcleo**.

Beneficio comprobable: las pruebas automáticas (`tests/`) ejecutan todos los casos de uso
reemplazando MySQL por repositorios en memoria, sin cambiar una sola línea del núcleo.
El "modo demostración" (docs/INSTALACION.md, opción B) usa la misma técnica.

## 3. Capas y carpetas

| Capa | Carpeta | Contiene | Ejemplos |
|---|---|---|---|
| **Dominio** | `src/Domain/Model` | Entidades, objetos de valor y enums con sus reglas | `Pedido`, `Telefono`, `CiudadEntrega`, `EstadoPedido` |
| | `src/Domain/Repository` | Puertos de persistencia (interfaces) | `ProductoRepository`, `InventarioRepository` |
| | `src/Domain/Exception` | Errores de negocio con mensajes para el usuario | `ReglaDeNegocioException` |
| **Aplicación** | `src/Application/<Módulo>` | Un caso de uso por acción del usuario | `RegistrarPedido`, `CambiarEstadoPedido`, `GuardarProducto` |
| | `src/Application/Port` | Puertos para servicios técnicos | `Transaccion`, `AlmacenImagenes`, `CifradorContrasenas` |
| **Infraestructura** | `src/Infrastructure/Persistence/MySql` | Adaptadores MySQL (todo el SQL está aquí) | `MySqlPedidoRepository` |
| | `src/Infrastructure/Http` | Controladores, petición y vistas | `PedidoController`, `Peticion`, `Vista` |
| | `src/Infrastructure/Session`, `Storage`, `Security` | Sesión, archivos, contraseñas | `SesionTienda`, `AlmacenImagenesLocal` |
| | `src/Infrastructure/Contenedor.php` | Ensambla todas las piezas (inyección de dependencias) | |
| **Presentación** | `views/`, `assets/` | HTML, CSS y JS sin lógica de negocio | `views/tienda/carrito.php` |

## 4. Recorrido de una petición: "cambiar un pedido a Entregado"

1. El navegador envía el formulario a `pedidos/index.php`.
2. `pedidos/index.php` solo hace `$app->pedidosAdmin()->index();`.
3. `PedidoController` lee los datos con `Peticion` y llama al caso de uso
   `CambiarEstadoPedido::ejecutar($pedidoId, 'entregado')`.
4. El caso de uso abre una `Transaccion`, bloquea el pedido con `PedidoRepository::bloquear()`
   y le pregunta a la entidad si el cambio es válido: `$pedido->validarCambioA($nuevo)`
   (un pedido entregado o cancelado no se modifica).
5. Como el estado es *entregado*, registra la venta con `VentaRepository` (HU05).
6. Si todo sale bien se confirma la transacción; si algo falla, se revierte completa.
7. El controlador redirige con el mensaje "Pedido entregado y venta registrada automáticamente".

## 5. Principios de Programación Orientada a Objetos aplicados

| Principio | Dónde se ve |
|---|---|
| **Encapsulamiento** | `Telefono`, `Correo`, `CiudadEntrega` y `DatosEntrega` tienen constructor privado: solo se crean con `crear()`, que valida. Es imposible tener un teléfono inválido en el sistema. Las propiedades son `readonly`. |
| **Abstracción** | Los casos de uso dependen de interfaces (`InventarioRepository`), no de MySQL. |
| **Polimorfismo** | `MySqlInventarioRepository` e `InventarioEnMemoria` se usan indistintamente. `EstadoPedido::color()` y `etiqueta()` reemplazan los `if`/arreglos sueltos. |
| **Herencia** | `Controlador` → `ControladorTienda` → `CarritoController`: comparten redirección, manejo de errores y datos del menú. Jerarquía de excepciones: `ReglaDeNegocioException` → `ReferenciaDuplicadaException`. |
| **Composición** | `Pedido` contiene `LineaPedido[]`; `FinalizarCompra` usa `Carrito` y `RegistrarPedido`. |

### SOLID

| Principio | Aplicación |
|---|---|
| **S** – Responsabilidad única | Cada caso de uso hace una cosa; los controladores solo traducen HTTP; las vistas solo muestran. |
| **O** – Abierto/cerrado | Agregar otra base de datos = crear un adaptador nuevo, sin modificar casos de uso. |
| **L** – Sustitución de Liskov | Cualquier implementación de un repositorio funciona en su lugar (lo demuestran las pruebas). |
| **I** – Segregación de interfaces | Un puerto por concepto (`AlmacenCarrito`, `AlmacenImagenes`, `CifradorContrasenas`...). |
| **D** – Inversión de dependencias | El núcleo define las interfaces; la infraestructura las implementa. `Contenedor` es el único que conoce las clases concretas. |

### Clean Code

- Nombres en español que expresan la intención (`descontar`, `devolverExistenciasDePedido`, `esIbague`).
- Funciones cortas; sin números ni textos mágicos repetidos (constantes y `config/config.php`).
- **DRY:** el registro de pedidos existía dos veces (panel y tienda); ahora ambos usan `RegistrarPedido`.
  Los estilos y menús de la tienda estaban copiados en 6 páginas; ahora hay un CSS y un layout.
- Sin CSS ni JavaScript dentro del HTML (`style=""`, `onclick=""`); todo está en `assets/`.
- `declare(strict_types=1)` en todo el código PHP.
- Todo lo que se imprime pasa por `e()` (escapado contra XSS) y todo el SQL usa consultas preparadas.

## 6. Guía rápida para quien viene de Java

| Java | En este proyecto (PHP 8.1+) |
|---|---|
| `package com.kora.domain.model;` | `namespace KoraSport\Domain\Model;` |
| `import ...;` | `use KoraSport\Domain\Model\Pedido;` |
| Classpath / Maven | `bootstrap.php` registra un autocargador PSR-4: `KoraSport\X\Y` → `src/X/Y.php` |
| `record Categoria(int id, String nombre)` | `final class` con propiedades `public readonly` en el constructor |
| `enum` con métodos | `enum EstadoPedido: string { ... public function color(): string }` |
| `interface` / `implements` | Igual: `interface PedidoRepository`, `class MySqlPedidoRepository implements PedidoRepository` |
| Spring `@Configuration` / `@Bean` | `Contenedor.php` crea y conecta los objetos manualmente |
| `@Controller` + `@GetMapping` | Archivo de página (`tienda/carrito.php`) + método del controlador |
| Thymeleaf / JSP | `views/*.php` renderizadas por `Vista` |
| JDBC `PreparedStatement` | `mysqli` con `prepare`/`bind_param` (en `BaseDeDatos`) |
| `@Transactional` | `$this->transaccion->ejecutar(function () { ... })` |
| JUnit | `php tests/run.php` (mini‑framework propio, sin dependencias) |
| `Optional<T>` | Tipos anulables `?Producto`; `?? throw new ...` |
| `HttpSession` | `$_SESSION`, encapsulado en `SesionTienda` |

### Cómo agregar una funcionalidad nueva (ejemplo)

1. **Dominio:** si hay una regla nueva, va en la entidad o en un objeto de valor.
2. **Puerto:** si se necesita un dato nuevo, se agrega el método a la interfaz del repositorio.
3. **Adaptador:** se implementa ese método con SQL en `MySql...Repository` (y en el doble de pruebas).
4. **Caso de uso:** una clase en `src/Application/<Módulo>` con un método `ejecutar()`.
5. **Controlador + vista:** se llama al caso de uso y se muestra el resultado.
6. **Contenedor:** se conecta la nueva clase.
7. **Prueba:** un caso en `tests/casos/`.
