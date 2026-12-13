# Manual de instalación y ejecución — KORA SPORT

Este manual permite instalar y ejecutar el prototipo en un equipo nuevo.
Hay dos opciones; **la opción A es la recomendada** para la evaluación.

| Opción | Requisitos | Cuándo usarla |
|---|---|---|
| **A. XAMPP** | XAMPP 8.1 o superior | Equipo Windows/macOS/Linux sin experiencia previa |
| **B. Modo demostración** | Solo PHP 8.1+ | Ver la aplicación sin instalar MySQL (los datos se guardan en un archivo temporal) |

---

## Requisitos

- **PHP 8.1 o superior** con la extensión `mysqli` (XAMPP 8.1, 8.2 y 8.3 ya la incluyen).
- **MySQL 5.7+ o MariaDB 10.4+** (XAMPP incluye MariaDB).
- Navegador actualizado (Chrome, Edge o Firefox).
- Conexión a internet para cargar Bootstrap desde su CDN (estilos e íconos).

Para comprobar la versión de PHP de XAMPP en Windows:

```bat
C:\xampp\php\php.exe -v
```

---

## Opción A — XAMPP (recomendada)

### 1. Copiar el proyecto

Copia la carpeta del proyecto dentro de `htdocs` con el nombre **kora_sport**:

```
C:\xampp\htdocs\kora_sport\
    ├── index.php
    ├── bootstrap.php
    ├── config\
    ├── tienda\
    └── ...
```

> ⚠️ Error frecuente: copiar una carpeta "contenedora" y que quede
> `htdocs\kora_sport\kora_sport\index.php`. El archivo `index.php` debe estar
> directamente dentro de `htdocs\kora_sport\`.

### 2. Iniciar los servicios

Abre **XAMPP Control Panel** y pulsa **Start** en **Apache** y en **MySQL**.
Ambos deben quedar en verde.

### 3. Crear la base de datos

**Con phpMyAdmin (más sencillo):**

1. Abre <http://localhost/phpmyadmin>.
2. Pestaña **Importar** → **Seleccionar archivo** → `C:\xampp\htdocs\kora_sport\database\kora_sport.sql`.
3. Pulsa **Importar** (al final de la página).
4. A la izquierda aparecerá la base de datos **kora_sport** con 10 tablas.

**Por consola (alternativa):**

```bat
cd C:\xampp\htdocs\kora_sport
C:\xampp\mysql\bin\mysql.exe -u root < database\kora_sport.sql
```

> El script **borra y vuelve a crear** la base `kora_sport`. Incluye 5 productos con
> fotografías, 2 clientes y el usuario de prueba de la tienda.

### 4. Revisar la configuración (solo si es necesario)

Por defecto se usan los datos de XAMPP (`root` sin contraseña). Si tu MySQL tiene
otra contraseña, otro puerto o renombraste la carpeta, edita **`config/config.php`**:

```php
'base_url' => '/kora_sport',      // nombre de la carpeta dentro de htdocs
'db' => [
    'host' => 'localhost',
    'puerto' => 3306,
    'usuario' => 'root',
    'contrasena' => '',
    'base_datos' => 'kora_sport',
],
```

### 5. Verificar y abrir

| Paso | Dirección | Resultado esperado |
|---|---|---|
| Prueba de conexión | <http://localhost/kora_sport/prueba_conexion.php> | "¡Conexión exitosa!" y "Productos registrados: 5" |
| Panel administrativo | <http://localhost/kora_sport/> | Inicio con indicadores |
| Tienda virtual | <http://localhost/kora_sport/tienda/> | Catálogo con 5 productos |

**Cuenta de prueba de la tienda:** `demo@korasport.com` / `Demo123*`
(también se puede crear una cuenta nueva desde "Registrarse").

El recorrido sugerido para evaluar cada historia de usuario está en
[MANUAL_DE_USUARIO.md](MANUAL_DE_USUARIO.md).

---

## Opción B — Modo demostración sin MySQL

Útil para una revisión rápida. Usa los mismos controladores, casos de uso y vistas,
pero reemplaza los repositorios MySQL por repositorios en memoria
(es una demostración práctica de la arquitectura hexagonal).

Desde la carpeta **que contiene** a `kora_sport` (por ejemplo `C:\xampp\htdocs`):

```bat
cd C:\xampp\htdocs
C:\xampp\php\php.exe -S localhost:8000 kora_sport\tests\e2e\servidor_demo.php
```

Abre <http://localhost:8000/kora_sport/>. Los datos viven en un archivo temporal;
para reiniciarlos, borra `kora_e2e.ser` de la carpeta temporal del sistema.

> También se puede usar el servidor integrado de PHP **con** MySQL (sin Apache):
> `C:\xampp\php\php.exe -S localhost:8000` desde la misma carpeta y abrir
> <http://localhost:8000/kora_sport/>.

---

## Ejecutar las pruebas automáticas

```bat
cd C:\xampp\htdocs\kora_sport
C:\xampp\php\php.exe tests\run.php
```

Resultado esperado: `Resultado: 56 de 56 pruebas exitosas`.

Prueba opcional en navegador (requiere Python y Playwright):

```bash
pip install playwright && playwright install chromium
python tests/e2e/recorrido_navegador.py http://localhost:8000/kora_sport
```

Recorre la tienda y el panel completos (42 verificaciones) y guarda capturas en
`tests/e2e/capturas/`. Debe ejecutarse sobre el **modo demostración** (opción B),
porque crea y elimina registros.

---

## Solución de problemas

| Síntoma | Causa probable | Solución |
|---|---|---|
| `Not Found` al abrir `localhost/kora_sport` | La carpeta quedó con otro nombre o anidada | Verifica que exista `htdocs\kora_sport\index.php` |
| La página carga sin estilos y el menú no lleva a ningún lado | La carpeta se llama distinto a `kora_sport` | Cambia `base_url` en `config/config.php` |
| `No fue posible conectarse a la base de datos` / `Unknown database 'kora_sport'` | No se importó el SQL o MySQL está apagado | Inicia MySQL en XAMPP y repite el paso 3 |
| `Access denied for user 'root'` | MySQL tiene contraseña | Escríbela en `config/config.php` → `contrasena` |
| Apache no inicia (puerto 80 ocupado) | Skype/IIS usan el puerto 80 | En XAMPP: Config → `httpd.conf` → cambia `Listen 80` por `Listen 8081` y usa `http://localhost:8081/kora_sport/` |
| MySQL no inicia (puerto 3306 ocupado) | Otro MySQL instalado | Detén el otro servicio o cambia el puerto en XAMPP y en `config/config.php` |
| `KORA SPORT requiere PHP 8.1 o superior` | XAMPP antiguo | Instala XAMPP 8.2 desde <https://www.apachefriends.org> |
| Al subir fotos: "Ocurrió un error al cargar una fotografía" | Límite de PHP (`upload_max_filesize` = 2 MB en algunos XAMPP) | En `C:\xampp\php\php.ini` usa `upload_max_filesize=8M` y `post_max_size=40M`; reinicia Apache |
| Las fotos no se guardan | Sin permisos de escritura | Da permiso de escritura a `uploads/productos` |

---

## Datos de demostración incluidos

| Tipo | Datos |
|---|---|
| Categorías | Tenis deportivos, Tenis casuales, Running |
| Productos | 5 modelos con 2–3 fotografías cada uno y existencias por talla (algunas tallas agotadas a propósito) |
| Clientes | `Cliente Demo` (con cuenta en la tienda) y `Laura Gómez` (registrada desde el panel) |
| Pedidos / ventas | Ninguno: se generan al probar |
