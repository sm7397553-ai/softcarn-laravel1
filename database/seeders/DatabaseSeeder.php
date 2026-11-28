<?php

namespace Database\Seeders;

use App\Models\CategoriaProducto;
use App\Models\Cliente;
use App\Models\DetalleVenta;
use App\Models\Inventario;
use App\Models\Producto;
use App\Models\TipoMedida;
use App\Models\User;
use App\Models\Venta;
use Illuminate\Database\Seeder;

/** Datos de prueba: los mismos del script Salsamentaria_BD_CORREGIDA.sql */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([['Carnes', 3], ['Embutidos', 8], ['Quesos', 15], ['Huevos', 18], ['Lácteos', 7], ['Abarrotes', 30]] as [$n, $d]) {
            CategoriaProducto::create(['nombre' => $n, 'dias_alerta_vencimiento' => $d]);
        }

        foreach (['Kilogramo', 'Unidad', 'Libra', 'Paquete'] as $n) {
            TipoMedida::create(['nombre' => $n]);
        }

        // La contraseña se guarda con hash (cast 'hashed' del modelo)
        foreach ([
            ['1001001001', 'Admin Demo', 'admin@salsamentaria.com', 'Admin123', 'administrador'],
            ['1002002002', 'Cajero Demo', 'cajero@salsamentaria.com', 'Cajero123', 'cajero'],
            ['1003003003', 'Laura Pérez', 'laura@salsamentaria.com', 'Laura123', 'cajero'],
            ['1004004004', 'Carlos Ruiz', 'carlos@salsamentaria.com', 'Carlos123', 'administrador'],
            ['1005005005', 'María Gómez', 'maria@salsamentaria.com', 'Maria123', 'cajero'],
        ] as [$doc, $nom, $mail, $pass, $rol]) {
            User::create(['documento' => $doc, 'nombres' => $nom, 'email' => $mail,
                'password' => $pass, 'rol' => $rol, 'estado' => 'activo']);
        }

        foreach ([
            ['52100100', 'Pedro Ramírez', '3001112233', 'pedro@email.com', 'Calle 10 #5-20'],
            ['52200200', 'Ana Torres', '3102223344', 'ana@email.com', 'Carrera 15 #8-12'],
            ['52300300', 'Luis Mendoza', '3203334455', 'luis@email.com', 'Av. 30 #45-10'],
            ['52400400', 'Sofía Vargas', '3014445566', 'sofia@email.com', 'Calle 50 #20-5'],
            ['52500500', 'Jorge Castillo', '3155556677', 'jorge@email.com', 'Carrera 7 #12-34'],
            ['52600600', 'Elena Morales', '3006667788', 'elena@email.com', 'Calle 22 #3-15'],
            ['52700700', 'Diego Herrera', '3117778899', 'diego@email.com', 'Av. Boyacá #100-2'],
            ['52800800', 'Camila Rojas', '3128889900', 'camila@email.com', 'Calle 80 #10-50'],
        ] as [$doc, $nom, $tel, $mail, $dir]) {
            Cliente::create(['documento' => $doc, 'nombre' => $nom, 'telefono' => $tel, 'email' => $mail, 'direccion' => $dir]);
        }

        // [categoria, medida, nombre, precio, stock, días hasta vencer]
        // Los vencimientos son relativos a hoy para que la alerta de "próximos a vencer" siempre tenga datos.
        $productos = [
            [1, 1, 'Carne de res', 18000, 27.5, 2], [1, 1, 'Cerdo en canal', 12000, 25, 5],
            [1, 1, 'Pollo entero', 9500, 35, -1], [2, 1, 'Salchichón', 12500, 13.8, 6],
            [2, 1, 'Chorizo antioqueño', 14000, 11, 20], [2, 1, 'Jamón de cerdo', 16000, 10, 30],
            [3, 1, 'Queso costeño', 15000, 6.5, 10], [3, 1, 'Queso mozzarella', 22000, 6, 40],
            [4, 2, 'Huevos AA', 600, 170, 12], [4, 2, 'Huevos codorniz', 400, 50, 25],
            [5, 2, 'Leche entera 1L', 4500, 40, 6], [5, 1, 'Yogurt natural', 8000, 20, 9],
            [6, 2, 'Pan tajado', 3500, 30, 60], [6, 4, 'Aceite 1L', 12000, 25, 90],
            [2, 1, 'Mortadela', 11000, 15, 7],
        ];
        foreach ($productos as [$cat, $med, $nom, $precio, $stock, $dias]) {
            $p = Producto::create(['id_categoria' => $cat, 'id_tipo_medida' => $med, 'nombre' => $nom,
                'precio' => $precio, 'stock_actual' => $stock]);
            Inventario::create(['id_producto' => $p->id_producto, 'id_usuario' => 1, 'tipo_movimiento' => 'entrada',
                'cantidad' => $stock, 'fecha_movimiento' => now()->subDays(3),
                'fecha_vencimiento' => now()->addDays($dias)->toDateString(), 'observacion' => 'Inventario inicial']);
        }

        // Ventas históricas: [usuario, cliente, factura, fecha, hora, subtotal, descuento, iva, total]
        $ventas = [
            [2, 1, 'FAC-00101', '2026-09-10', '14:05:00', 45000, 0, 8550, 53550],
            [2, 2, 'FAC-00102', '2026-09-10', '15:20:00', 18600, 0, 3534, 22134],
            [3, 3, 'FAC-00103', '2026-09-11', '09:15:00', 24000, 1000, 4370, 27370],
            [2, null, 'FAC-00104', '2026-09-11', '16:30:00', 47500, 0, 9025, 56525],
            [3, 4, 'FAC-00105', '2026-09-12', '10:00:00', 33000, 0, 6270, 39270],
            [2, 5, 'FAC-00106', '2026-09-12', '11:45:00', 12000, 0, 2280, 14280],
            [1, 1, 'FAC-00107', '2026-09-13', '08:30:00', 56000, 2000, 10260, 64260],
            [3, 6, 'FAC-00108', '2026-09-13', '17:00:00', 22500, 0, 4275, 26775],
            [2, 7, 'FAC-00109', '2026-09-14', '12:10:00', 38000, 0, 7220, 45220],
            [3, null, 'FAC-00110', '2026-09-14', '18:20:00', 15000, 500, 2755, 17255],
        ];
        // Guardamos usuario/fecha/hora/factura de cada venta para dejar su salida de
        // inventario correctamente trazada (antes esto NO se hacía: el stock_actual
        // quedaba fijo en la cantidad de la entrada y nunca reflejaba lo vendido).
        $ventaInfo = [];
        foreach ($ventas as $idx => [$u, $c, $f, $fe, $h, $s, $d, $i, $t]) {
            $venta = Venta::create(['id_usuario' => $u, 'id_cliente' => $c, 'numero_factura' => $f, 'fecha' => $fe,
                'hora' => $h, 'subtotal' => $s, 'descuento' => $d, 'iva' => $i, 'total' => $t]);
            $ventaInfo[$idx + 1] = $venta;
        }

        // Detalles: [venta, producto, cantidad, precio_unitario, subtotal]
        $detalles = [
            [1, 1, 2, 18000, 36000], [1, 9, 15, 600, 9000], [2, 4, 1.2, 12500, 15000], [2, 9, 6, 600, 3600],
            [3, 3, 2, 9500, 19000], [3, 9, 8.333, 600, 5000], [4, 1, 1.5, 18000, 27000], [4, 5, 1, 14000, 14000],
            [4, 9, 10.833, 600, 6500], [5, 7, 1.5, 15000, 22500], [5, 9, 17.5, 600, 10500], [6, 4, 0.96, 12500, 12000],
            [7, 1, 2, 18000, 36000], [7, 8, 0.5, 22000, 11000], [7, 9, 15, 600, 9000], [8, 5, 1, 14000, 14000],
            [8, 9, 14.167, 600, 8500], [9, 2, 2, 12000, 24000], [9, 6, 0.5, 16000, 8000], [9, 9, 10, 600, 6000],
            [10, 4, 1.2, 12500, 15000],
        ];
        foreach ($detalles as [$v, $p, $c, $pu, $s]) {
            DetalleVenta::create(['id_venta' => $v, 'id_producto' => $p, 'cantidad' => $c,
                'precio_unitario' => $pu, 'subtotal' => $s]);

            // Cada línea vendida descuenta el stock y deja su propio movimiento de
            // salida (igual que VentaService::registrar en una venta real), para que
            // stock_actual siempre cuadre con entradas - salidas de Inventario.
            $venta = $ventaInfo[$v];
            Producto::whereKey($p)->decrement('stock_actual', $c);
            Inventario::create([
                'id_producto' => $p,
                'id_usuario' => $venta->id_usuario,
                'tipo_movimiento' => 'salida',
                'cantidad' => $c,
                'fecha_movimiento' => $venta->fecha->toDateString() . ' ' . $venta->hora,
                'observacion' => "Venta {$venta->numero_factura}",
            ]);
        }
    }
}
