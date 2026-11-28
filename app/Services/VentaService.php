<?php

namespace App\Services;

use App\Models\DetalleVenta;
use App\Models\Inventario;
use App\Models\Producto;
use App\Models\User;
use App\Models\Venta;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Lógica de negocio de la venta (equivale a sp_registrar_venta_simple, pero con varios ítems).
 * La usan tanto la web como la API REST, así el cálculo es idéntico en ambos.
 */
class VentaService
{
    public const IVA = 0.19;

    /**
     * @param array $items [['id_producto'=>1,'cantidad'=>2.5], ...]
     */
    public function registrar(User $cajero, ?int $idCliente, array $items, float $descuento = 0): Venta
    {
        // Une líneas repetidas del mismo producto
        $agrupado = [];
        foreach ($items as $it) {
            $id = (int) ($it['id_producto'] ?? 0);
            $agrupado[$id] = ($agrupado[$id] ?? 0) + (float) ($it['cantidad'] ?? 0);
        }
        if (! $agrupado) {
            throw ValidationException::withMessages(['items' => 'Agrega al menos un producto a la venta.']);
        }

        return DB::transaction(function () use ($cajero, $idCliente, $agrupado, $descuento) {
            $subtotal = 0;
            $lineas = [];

            foreach ($agrupado as $idProducto => $cantidad) {
                $p = Producto::lockForUpdate()->find($idProducto);
                if (! $p) {
                    throw ValidationException::withMessages(['items' => "El producto $idProducto no existe."]);
                }
                if ($cantidad <= 0) {
                    throw ValidationException::withMessages(['items' => "Cantidad inválida para {$p->nombre}."]);
                }
                if ((float) $p->stock_actual < $cantidad) {
                    throw ValidationException::withMessages(['items' =>
                        "Stock insuficiente para {$p->nombre} (disponible: {$p->stock_actual})."]);
                }
                $linea = round((float) $p->precio * $cantidad, 2);
                $subtotal += $linea;
                $lineas[] = [$p, $cantidad, $linea];
            }

            if ($descuento < 0 || $descuento > $subtotal) {
                throw ValidationException::withMessages(['descuento' => 'El descuento no puede superar el subtotal.']);
            }

            $iva = round(($subtotal - $descuento) * self::IVA, 2);
            $total = round($subtotal - $descuento + $iva, 2);

            // Consecutivo de factura: FAC-00001, FAC-00002 ...
            $ultimo = Venta::lockForUpdate()->orderByDesc('id_venta')->value('numero_factura');
            $n = $ultimo ? ((int) substr($ultimo, 4)) + 1 : 1;
            $numero = 'FAC-' . str_pad((string) $n, 5, '0', STR_PAD_LEFT);

            $ahora = Carbon::now();
            $venta = Venta::create([
                'id_usuario' => $cajero->id_usuario,
                'id_cliente' => $idCliente,
                'numero_factura' => $numero,
                'fecha' => $ahora->toDateString(),
                'hora' => $ahora->format('H:i:s'),
                'subtotal' => $subtotal,
                'descuento' => $descuento,
                'iva' => $iva,
                'total' => $total,
            ]);

            foreach ($lineas as [$p, $cantidad, $linea]) {
                DetalleVenta::create([
                    'id_venta' => $venta->id_venta,
                    'id_producto' => $p->id_producto,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $p->precio,
                    'subtotal' => $linea,
                ]);

                // Actualiza stock y deja trazabilidad en Inventario (salida)
                $p->stock_actual = (float) $p->stock_actual - $cantidad;
                $p->save();

                Inventario::create([
                    'id_producto' => $p->id_producto,
                    'id_usuario' => $cajero->id_usuario,
                    'tipo_movimiento' => 'salida',
                    'cantidad' => $cantidad,
                    'fecha_movimiento' => $ahora,
                    'observacion' => "Venta $numero",
                ]);
            }

            return $venta->load(['detalles.producto.tipoMedida', 'cliente', 'usuario']);
        });
    }
}
