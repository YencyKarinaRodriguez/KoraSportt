<?php

declare(strict_types=1);

namespace KoraSport\Tests\E2E;

use KoraSport\Application\Port\Transaccion;
use KoraSport\Domain\Model\Cliente;
use KoraSport\Domain\Model\Genero;
use KoraSport\Domain\Model\Producto;
use KoraSport\Domain\Model\TallaInventario;
use KoraSport\Domain\Repository\CategoriaRepository;
use KoraSport\Domain\Repository\ClienteRepository;
use KoraSport\Domain\Repository\ImagenProductoRepository;
use KoraSport\Domain\Repository\InventarioRepository;
use KoraSport\Domain\Repository\PedidoRepository;
use KoraSport\Domain\Repository\ProductoRepository;
use KoraSport\Domain\Repository\VentaRepository;
use KoraSport\Infrastructure\Contenedor;
use KoraSport\Tests\Dobles as D;

require_once __DIR__ . '/../Dobles/MemoriaBD.php';
require_once __DIR__ . '/../Dobles/TransaccionEnMemoria.php';
require_once __DIR__ . '/../Dobles/RepositoriosEnMemoria.php';

/**
 * Contenedor para pruebas de punta a punta en el navegador:
 * hereda TODO (controladores, casos de uso, vistas, sesión, disco)
 * y solo cambia los repositorios MySQL por repositorios en memoria
 * que se guardan en un archivo entre una petición y otra.
 */
final class ContenedorEnMemoria extends Contenedor
{
    private static ?D\MemoriaBD $bd = null;

    private static function memoria(): D\MemoriaBD
    {
        if (self::$bd === null) {
            $archivo = getenv('KORA_E2E_ESTADO') ?: sys_get_temp_dir() . '/kora_e2e.ser';
            self::$bd = is_file($archivo) ? unserialize((string) file_get_contents($archivo)) : self::datosIniciales();
            register_shutdown_function(static fn () => file_put_contents($archivo, serialize(self::$bd)));
        }

        return self::$bd;
    }

    protected function categorias(): CategoriaRepository { return new D\CategoriasEnMemoria(self::memoria()); }
    protected function productos(): ProductoRepository { return new D\ProductosEnMemoria(self::memoria()); }
    protected function imagenes(): ImagenProductoRepository { return new D\ImagenesEnMemoria(self::memoria()); }
    protected function inventario(): InventarioRepository { return new D\InventarioEnMemoria(self::memoria()); }
    protected function clientes(): ClienteRepository { return new D\ClientesEnMemoria(self::memoria()); }
    protected function pedidos(): PedidoRepository { return new D\PedidosEnMemoria(self::memoria()); }
    protected function ventas(): VentaRepository { return new D\VentasEnMemoria(self::memoria()); }
    protected function transaccion(): Transaccion { return new D\TransaccionEnMemoria(self::memoria()); }

    /** Mismos datos de demostración que database/kora_sport.sql */
    private static function datosIniciales(): D\MemoriaBD
    {
        $bd = new D\MemoriaBD();
        $bd->categorias = [
            1 => ['id' => 1, 'nombre' => 'Tenis deportivos'],
            2 => ['id' => 2, 'nombre' => 'Tenis casuales'],
            3 => ['id' => 3, 'nombre' => 'Running'],
        ];

        $productos = new D\ProductosEnMemoria($bd);
        $imagenes = new D\ImagenesEnMemoria($bd);
        $inventario = new D\InventarioEnMemoria($bd);

        $catalogo = [
            ['Tenis Air Max blanco y gris', 'KS-AM-001', 1, Genero::CABALLERO, 189900, ['022173d5cd7f6ef27a8316bcdb10ad06', '1fd83f939287455f55ea76f4c7510e8b', 'a1c58c3d789c57c3bc4b5cd15dd22aa2'], ['40' => 4, '41' => 3, '42' => 2]],
            ['Tenis plataforma beige', 'KS-PL-002', 2, Genero::DAMA, 159900, ['285496a7d08fbe5f32399b91c11dc5f9', '508000248cdf698e7441bc4d2eaa6354', '9f72f533caaf1ad406a593434fa7b14e'], ['35' => 2, '36' => 5, '37' => 4, '38' => 1]],
            ['Tenis urbano blanco y rosa', 'KS-UR-003', 2, Genero::DAMA, 149900, ['5b029ad7341e82306f6b16aa5cefdd3b', '5e5240a912551f8ef951cd1ee112263c'], ['36' => 3, '37' => 3, '38' => 0]],
            ['Tenis retro multicolor', 'KS-RT-004', 1, Genero::CABALLERO, 179900, ['5b041e8d174a6d1938195a17247068c0', '9c30a2e9f8426fc1262dad00a7207581', 'aa8652aa06bfe6f27492db583fb78dc3'], ['40' => 2, '41' => 2, '42' => 1]],
            ['Tenis running plateado', 'KS-RN-005', 3, Genero::CABALLERO, 209900, ['b379507ad96f5b9ff3171943617b82d9', 'd61fcd0f8132748d3458e8797fa8e382', 'eeff441103cc1914d845b1f0d3ccf725'], ['39' => 3, '40' => 3, '41' => 0]],
        ];

        foreach ($catalogo as [$nombre, $ref, $cat, $genero, $precio, $fotos, $tallas]) {
            $id = $productos->registrar(new Producto(null, $nombre, $ref, $cat, $genero, 'Producto de demostración.', $precio * 0.65, $precio));
            foreach ($fotos as $orden => $foto) {
                $imagenes->agregar($id, "$foto.jpg", "../uploads/productos/$foto.jpg", $orden + 1);
            }
            foreach ($tallas as $talla => $cantidad) {
                $inventario->guardarTalla($id, new TallaInventario((string) $talla, $cantidad));
            }
        }

        $clientes = new D\ClientesEnMemoria($bd);
        $clientes->registrar(new Cliente(null, 'Cliente Demo', '3001234567', 'Calle 10 # 5-20, Ibagué', 'demo@korasport.com', password_hash('Demo123*', PASSWORD_DEFAULT)));
        $clientes->registrar(new Cliente(null, 'Laura Gómez', '3109876543', 'Carrera 5 # 30-12, Ibagué'));

        return $bd;
    }
}
