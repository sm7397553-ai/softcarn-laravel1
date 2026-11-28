<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\DetalleVenta;
use App\Models\Venta;
use Illuminate\Http\Request;

class ReporteController extends Controller
{
    // Clasificación de clientes por volumen de compra en el periodo (objetivo específico 1)
    private const NIVEL_ALTO = 100000;
    private const NIVEL_MEDIO = 40000;

    private function rango(Request $r): array
    {
        $r->validate(['desde' => ['nullable', 'date'], 'hasta' => ['nullable', 'date', 'after_or_equal:desde']]);
        return [$r->input('desde', now()->startOfMonth()->toDateString()), $r->input('hasta', now()->toDateString())];
    }

    public function index(Request $r)
    {
        [$desde, $hasta] = $this->rango($r);

        $ventas = Venta::with(['usuario', 'cliente'])->whereBetween('fecha', [$desde, $hasta])
            ->orderBy('fecha')->orderBy('hora')->get();

        // Ventas por día
        $porDia = $ventas->groupBy(fn ($v) => $v->fecha->toDateString())->map(fn ($g) => [
            'ventas' => $g->count(), 'total' => $g->sum('total'),
        ]);

        // Clientes según volumen de ventas
        $clientes = $ventas->whereNotNull('id_cliente')->groupBy('id_cliente')->map(function ($g) {
            $t = $g->sum('total');
            return [
                'cliente' => $g->first()->cliente->nombre, 'compras' => $g->count(), 'total' => $t,
                'tipo' => $t >= self::NIVEL_ALTO ? 'Alto volumen' : ($t >= self::NIVEL_MEDIO ? 'Volumen medio' : 'Bajo volumen'),
            ];
        })->sortByDesc('total');

        // Rotación de inventario: vendido / (vendido + stock actual)
        $rotacion = DetalleVenta::selectRaw('id_producto, SUM(cantidad) as vendido')
            ->whereHas('venta', fn ($q) => $q->whereBetween('fecha', [$desde, $hasta]))
            ->groupBy('id_producto')->with('producto.tipoMedida')->get()
            ->map(function ($d) {
                $stock = (float) $d->producto->stock_actual;
                $vend = (float) $d->vendido;
                return ['producto' => $d->producto->nombre, 'medida' => $d->producto->tipoMedida->nombre,
                    'vendido' => $vend, 'stock' => $stock, 'rotacion' => ($vend + $stock) > 0 ? $vend / ($vend + $stock) : 0];
            })->sortByDesc('rotacion');

        return view('reportes.index', compact('desde', 'hasta', 'ventas', 'porDia', 'clientes', 'rotacion') + [
            'totalPeriodo' => $ventas->sum('total'),
        ]);
    }

    /** Exportable: CSV (se abre directo en Excel). */
    public function csv(Request $r)
    {
        [$desde, $hasta] = $this->rango($r);
        $ventas = Venta::with(['usuario', 'cliente'])->whereBetween('fecha', [$desde, $hasta])->orderBy('fecha')->get();

        return response()->streamDownload(function () use ($ventas) {
            $f = fopen('php://output', 'w');
            fwrite($f, "\xEF\xBB\xBF"); // BOM para tildes en Excel
            fputcsv($f, ['Factura', 'Fecha', 'Hora', 'Cajero', 'Cliente', 'Subtotal', 'Descuento', 'IVA', 'Total'], ';');
            foreach ($ventas as $v) {
                fputcsv($f, [$v->numero_factura, $v->fecha->toDateString(), $v->hora, $v->usuario->nombres,
                    $v->cliente->nombre ?? 'Cliente ocasional', $v->subtotal, $v->descuento, $v->iva, $v->total], ';');
            }
            fclose($f);
        }, "reporte_ventas_{$desde}_{$hasta}.csv", ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
