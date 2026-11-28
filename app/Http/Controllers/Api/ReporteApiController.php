<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Venta;
use Illuminate\Http\Request;

class ReporteApiController extends Controller
{
    /** GET /api/reportes/ventas?desde=YYYY-MM-DD&hasta=YYYY-MM-DD */
    public function ventas(Request $r)
    {
        $r->validate(['desde' => 'nullable|date', 'hasta' => 'nullable|date|after_or_equal:desde']);
        $desde = $r->input('desde', now()->startOfMonth()->toDateString());
        $hasta = $r->input('hasta', now()->toDateString());

        $v = Venta::whereBetween('fecha', [$desde, $hasta])->get();

        return response()->json([
            'desde' => $desde, 'hasta' => $hasta,
            'cantidad_ventas' => $v->count(),
            'subtotal' => round($v->sum('subtotal'), 2), 'descuento' => round($v->sum('descuento'), 2),
            'iva' => round($v->sum('iva'), 2), 'total' => round($v->sum('total'), 2),
        ]);
    }
}
