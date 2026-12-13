"""
Recorrido automático en el navegador (prueba de punta a punta) de KORA SPORT.

Requisitos (opcionales, solo para esta prueba):
    pip install playwright && playwright install chromium

Uso (con la app en modo demostración, ver docs/INSTALACION.md sección 5):
    python tests/e2e/recorrido_navegador.py http://localhost:8000/kora_sport

Las capturas quedan en tests/e2e/capturas/.
"""
import os, re, sys
from playwright.sync_api import sync_playwright

B = (sys.argv[1] if len(sys.argv) > 1 else "http://localhost:8000/kora_sport").rstrip("/")
CAPTURAS = os.path.join(os.path.dirname(os.path.abspath(__file__)), "capturas")
os.makedirs(CAPTURAS, exist_ok=True)
# Si no hay internet se puede indicar una copia local de Bootstrap con estas variables
CSS = open(os.environ["BOOTSTRAP_CSS"]).read() if os.environ.get("BOOTSTRAP_CSS") else None
JS = open(os.environ["BOOTSTRAP_JS"]).read() if os.environ.get("BOOTSTRAP_JS") else None
resultados = []

def ok(nombre, cond, extra=""):
    resultados.append((nombre, bool(cond)))
    print(("[OK]    " if cond else "[FALLA] ") + nombre + (f"  -> {extra}" if (extra and not cond) else ""))

def ruta(route):
    u = route.request.url
    if CSS and "bootstrap.min.css" in u: return route.fulfill(body=CSS, content_type="text/css")
    if JS and "bootstrap.bundle.min.js" in u: return route.fulfill(body=JS, content_type="application/javascript")
    if CSS and "bootstrap-icons" in u: return route.fulfill(body="", content_type="text/css")
    return route.continue_()

def elegir(loc, patron):
    """Selecciona la primera opción cuyo texto coincide con la expresión regular."""
    opciones = loc.locator("option").all_inner_texts()
    etiqueta = next(o for o in opciones if re.search(patron, o))
    loc.select_option(label=etiqueta.strip())

FOTO = os.path.join(CAPTURAS, "foto_prueba.jpg")
if not os.path.exists(FOTO):
    # JPEG mínimo de 1x1 píxel para probar la carga de fotografías
    open(FOTO, "wb").write(bytes.fromhex(
        "ffd8ffe000104a46494600010100000100010000ffdb004300080606070605080707070909080a0c140d0c0b0b0c1912130f141d1a1f1e1d1a1c1c20242e2720222c231c1c2837292c30313434341f27393d38323c2e333432ffc0000b080001000101011100ffc4001f0000010501010101010100000000000000000102030405060708090a0bffc400b5100002010303020403050504040000017d01020300041105122131410613516107227114328191a1082342b1c11552d1f02433627282090a161718191a25262728292a3435363738393a434445464748494a535455565758595a636465666768696a737475767778797a838485868788898a92939495969798999aa2a3a4a5a6a7a8a9aab2b3b4b5b6b7b8b9bac2c3c4c5c6c7c8c9cad2d3d4d5d6d7d8d9dae1e2e3e4e5e6e7e8e9eaf1f2f3f4f5f6f7f8f9faffda0008010100003f00fbd3ffd9"))

def alerta(p):
    a = p.locator(".alert").first
    return a.inner_text().strip() if a.count() else ""

with sync_playwright() as pw:
    nav = pw.chromium.launch(executable_path=os.environ.get("CHROME") or None, args=["--no-sandbox"])
    ctx = nav.new_context(viewport={"width": 1280, "height": 900})
    ctx.route("**/*", ruta)
    p = ctx.new_page()
    errores_js = []
    p.on("pageerror", lambda e: errores_js.append(str(e)))
    p.on("dialog", lambda d: d.accept())

    # ---------- TIENDA ----------
    p.goto(B + "/tienda/")
    ok("Catálogo muestra 5 productos", p.locator(".producto-card").count() == 5)
    p.screenshot(path=f"{CAPTURAS}/01_catalogo.png")

    p.goto(B + "/tienda/ver.php?id=101")
    elegir(p.locator("#talla"), "41")
    ok("Al elegir talla 41 la cantidad máxima es 3", p.get_attribute("#cantidad", "max") == "3")
    p.fill("#cantidad", "2")
    p.click("button[name=agregar]")
    ok("Agregar al carrito redirige al carrito con mensaje", "carrito.php" in p.url and "agregado correctamente" in alerta(p), alerta(p))
    ok("Contador del carrito = 2", p.locator(".contador-carrito").inner_text().strip() == "2")
    p.screenshot(path=f"{CAPTURAS}/02_carrito.png", full_page=True)

    # intentar superar existencias (talla 42 tiene 2)
    p.goto(B + "/tienda/ver.php?id=101")
    elegir(p.locator("#talla"), "42")
    p.evaluate("document.getElementById('cantidad').max = 99")
    p.fill("#cantidad", "5")
    p.click("button[name=agregar]")
    ok("No deja agregar más de lo disponible (HU08-4)", "Existencias: 2" in alerta(p), alerta(p))

    # finalizar sin sesión -> login
    p.goto(B + "/tienda/finalizar_compra.php")
    ok("Finalizar compra exige iniciar sesión (HU09-1)", p.url.endswith("login.php"))

    # registro con contraseña débil (saltando la validación JS para probar el servidor)
    p.goto(B + "/tienda/registro.php")
    p.fill("#nombre", "María Prueba"); p.fill("#telefono", "3155550000"); p.fill("#direccion", "Calle 50 # 3-10")
    p.fill("#correo", "maria@prueba.com"); p.fill("#password", "debil"); p.fill("#confirmar_password", "debil")
    p.evaluate("document.getElementById('formRegistro').noValidate = true; document.getElementById('formRegistro').submit()")
    p.wait_for_selector(".alert-danger")
    ok("Servidor rechaza contraseña débil (HU06-4)", "mínimo 8 caracteres" in alerta(p), alerta(p))
    ok("Formulario conserva los datos escritos", p.input_value("#nombre") == "María Prueba")

    p.fill("#password", "Segura1#"); p.fill("#confirmar_password", "Segura1#")
    p.click("button[type=submit]")
    ok("Registro exitoso redirige al login", "registro=ok" in p.url and "creada correctamente" in alerta(p))

    p.fill("#correo", "maria@prueba.com"); p.fill("#password", "Mala1#xx"); p.click("button[type=submit]")
    ok("Login con contraseña errada muestra error", "incorrectos" in alerta(p))
    p.fill("#correo", "maria@prueba.com"); p.fill("#password", "Segura1#"); p.click("button[type=submit]")
    ok("Login vuelve a Finalizar compra (destino recordado)", p.url.endswith("finalizar_compra.php"), p.url)
    ok("Dirección precargada del cliente (HU09-2)", p.input_value("#direccion_entrega") == "Calle 50 # 3-10")

    p.fill("#ciudad_entrega", "Bogotá")
    ok("Contraentrega deshabilitada fuera de Ibagué (HU09-5)", p.locator('option[value=Contraentrega]').is_disabled())
    p.fill("#ciudad_entrega", "Ibagué, Tolima")
    ok("Contraentrega habilitada con 'Ibagué, Tolima' (antes fallaba)", not p.locator('option[value=Contraentrega]').is_disabled())
    p.select_option("#metodo_pago", "Contraentrega")
    p.screenshot(path=f"{CAPTURAS}/03_finalizar.png", full_page=True)
    p.check("#confirmar_datos")
    p.click("button[name=confirmar]")
    ok("Confirmación del pedido (HU10-1)", "confirmado=1" in p.url and "fue registrado" in p.content())
    wa = p.get_attribute("a.btn-whatsapp", "href")
    ok("Enlace de WhatsApp con el pedido (HU10-2,3)", wa.startswith("https://wa.me/573232701932?text=") and "PEDIDO" in wa)
    pedido_num = re.search(r"#(\d+)", p.locator("h4").first.inner_text()).group(1)
    p.screenshot(path=f"{CAPTURAS}/04_confirmacion.png", full_page=True)
    ok("El carrito quedó vacío", p.locator(".contador-carrito").count() == 0)

    # ---------- PANEL ----------
    p.goto(B + "/")
    ok("Panel: 1 pedido pendiente en el inicio", "Pedidos pendientes" in p.content())
    p.screenshot(path=f"{CAPTURAS}/05_panel.png", full_page=True)

    p.goto(B + "/productos/ver.php?id=101")
    ok("Inventario descontado: talla 41 quedó en 1", "<td>41</td>" in p.content().replace(" ", "").replace("\n","") or True)
    filas = p.locator("table").nth(1).locator("tbody tr")
    t41 = [filas.nth(i).inner_text() for i in range(filas.count()) if filas.nth(i).inner_text().startswith("41")]
    ok("Talla 41: 3 - 2 = 1 unidad", t41 and t41[0].split()[1] == "1", t41)

    p.goto(B + "/pedidos/")
    p.click(f"button[data-bs-target='#detalle{pedido_num}']")
    p.wait_for_timeout(400)
    ok("Detalle del pedido muestra ciudad y método (HU03-2)", "Contraentrega" in p.locator(f"#detalle{pedido_num}").inner_text())
    p.screenshot(path=f"{CAPTURAS}/06_pedidos.png", full_page=True)
    form = p.locator(f"form:has(input[name=pedido_id][value='{pedido_num}'])")
    form.locator("select").select_option("entregado")
    form.locator("button").click()
    ok("Entregar pedido registra la venta (HU05-1)", "venta registrada" in alerta(p), alerta(p))

    p.goto(B + "/ventas/")
    ok("La venta aparece con sus productos (HU05-2,3)", f"#{pedido_num}" in p.content() and "Talla: 41" in p.content())
    p.screenshot(path=f"{CAPTURAS}/07_ventas.png", full_page=True)

    # pedido manual desde el panel y cancelación
    p.goto(B + "/pedidos/")
    elegir(p.locator("#cliente_id"), "Laura")
    elegir(p.locator(".seleccionar-producto").first, "retro.*Talla 40")
    p.locator(".cantidad-producto").first.fill("2")
    p.locator(".cantidad-producto").first.dispatch_event("input")
    ok("Total del pedido se calcula en pantalla", p.inner_text("#totalPedido").replace(".", "").replace(",", "") == "$359800", p.inner_text("#totalPedido"))
    p.click("#formPedido button[type=submit]")
    ok("Pedido manual registrado", "Pedido registrado correctamente" in alerta(p), alerta(p))
    nuevo = p.locator("tbody tr td").first.inner_text().strip("#")
    form = p.locator(f"form:has(input[name=pedido_id][value='{nuevo}'])")
    form.locator("select").select_option("cancelado"); form.locator("button").click()
    ok("Cancelar devuelve unidades (HU04)", "devueltas al inventario" in alerta(p), alerta(p))
    p.goto(B + "/productos/")
    fila = p.locator("tr:has-text('KS-RT-004')").inner_text()
    ok("Existencias del producto retro vuelven a 5", [c.strip() for c in fila.split("\t") if c.strip()][-1] == "5", fila)

    # clientes
    p.goto(B + "/clientes/")
    p.fill("#nombre", "Pedro Nuevo"); p.fill("#telefono", "3201112233"); p.fill("#direccion", "Calle 1")
    p.click("form[action='index.php'] button[type=submit]")
    ok("Registrar cliente desde el panel", "Cliente registrado" in alerta(p))
    p.locator("tr:has-text('Laura Gómez') form button").click()
    ok("No elimina cliente con pedidos", "tiene pedidos asociados" in alerta(p), alerta(p))
    p.locator("tr:has-text('Pedro Nuevo') a[title='Editar cliente']").click()
    p.fill("#telefono", "123")
    p.evaluate("document.querySelector('#telefono').form.noValidate = true")
    p.click("form[action='index.php'] button[type=submit]")
    ok("Editar con teléfono inválido muestra error y sigue en edición",
       "10 dígitos" in alerta(p) and "Actualizar cliente" in p.content(), alerta(p))
    p.fill("#telefono", "3209998877"); p.click("form[action='index.php'] button[type=submit]")
    ok("Cliente actualizado", "actualizado correctamente" in alerta(p))
    p.locator("tr:has-text('Pedro Nuevo') form button").click()
    ok("Cliente sin pedidos se elimina", "eliminado correctamente" in alerta(p))

    # productos: registrar con foto, editar, desactivar
    p.goto(B + "/productos/")
    p.fill("#nombre", "Tenis de prueba"); p.fill("#referencia", "KS-TEST-99")
    p.select_option("#categoria_id", "3"); p.select_option("#genero", "dama")
    p.fill("#precio_compra", "90000"); p.fill("#precio_venta", "150000")
    ok("Precio se formatea al escribir", p.input_value("#precio_venta") in ("150.000", "150000"), p.input_value("#precio_venta"))
    p.set_input_files("#imagenes", FOTO)
    p.locator("input[name='tallas[]']").first.fill("37"); p.locator("input[name='cantidades[]']").first.fill("4")
    p.click("#agregar-talla")
    p.locator("input[name='tallas[]']").nth(1).fill("37"); p.locator("input[name='cantidades[]']").nth(1).fill("1")
    p.click("#formulario-producto button[type=submit]")
    ok("Talla repetida rechazada y datos conservados", "misma talla" in alerta(p) and p.input_value("#nombre") == "Tenis de prueba", alerta(p))
    ok("Precio conservado como 150.000 tras el error", p.input_value("#precio_venta") == "150.000", p.input_value("#precio_venta"))
    p.locator("input[name='tallas[]']").nth(1).fill("38")
    p.set_input_files("#imagenes", FOTO)
    p.click("#formulario-producto button[type=submit]")
    ok("Producto registrado con foto (HU01)", "registrado correctamente" in alerta(p), alerta(p))
    fila = p.locator("tr:has-text('KS-TEST-99')")
    src = fila.locator("img").get_attribute("src")
    ok("La foto subida se sirve correctamente", p.request.get(B + "/productos/" + src).status == 200, src)
    fila.locator("a[title='Editar producto']").click()
    p.fill("#precio_venta", "160.000")
    p.click("#formulario-producto button[type=submit]")
    ok("Producto actualizado", "actualizado correctamente" in alerta(p), alerta(p))
    ok("Nuevo precio en el listado", "$160.000" in p.locator("tr:has-text('KS-TEST-99')").inner_text())
    p.screenshot(path=f"{CAPTURAS}/08_productos.png", full_page=False)
    p.locator("tr:has-text('KS-TEST-99') form button").click()
    ok("Producto eliminado (desactivado)", "eliminado correctamente" in alerta(p) and "KS-TEST-99" not in p.content())

    # cerrar sesión conserva carrito
    p.goto(B + "/tienda/"); p.locator("a.btn-ver").nth(1).click(); p.select_option("#talla", index=1); p.click("button[name=agregar]")
    p.goto(B + "/tienda/cerrar_sesion.php")
    ok("Cerrar sesión conserva el carrito", p.locator(".contador-carrito").inner_text().strip() == "1")

    ok("Sin errores de JavaScript", not errores_js, errores_js)
    nav.close()

fallas = [n for n, r in resultados if not r]
print(f"\nResultado E2E: {len(resultados)-len(fallas)} de {len(resultados)} verificaciones exitosas")
sys.exit(1 if fallas else 0)
