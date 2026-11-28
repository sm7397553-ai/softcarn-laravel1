<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Venta;
use App\Services\VentaService;
use Illuminate\Http\Request;

class VentaApiController extends Controller
{
    public function index(Request $r)
    {
        $q = Venta::with(['usuario:id_usuario,nombres', 'cliente:id_cliente,nombre'])->withCount('detalles')->orderByDesc('id_venta');
        if (! $r->user()->esAdministrador()) {
            $q->where('id_usuario', $r->user()->id_usuario);
        }
        return response()->json($q->limit(100)->get());
    }

    public function show(Request $r, Venta $venta)
    {
        if (! $r->user()->esAdministrador() && $venta->id_usuario !== $r->user()->id_usuario) {
            return response()->json(['message' => 'Solo puedes ver tus propias ventas.'], 403);
        }
        return response()->json($venta->load('detalles.producto', 'cliente', 'usuario:id_usuario,nombres'));
    }

    /** POST /api/ventas {id_cliente?, descuento?, items:[{id_producto, cantidad}]} */
    public function store(Request $r, VentaService $svc)
    {
        $d = $r->validate([
            'id_cliente' => 'nullable|exists:cliente,id_cliente',
            'descuento' => 'nullable|numeric|min:0',
            'items' => 'required|array|min:1',
            'items.*.id_producto' => 'required|exists:producto,id_producto',
            'items.*.cantidad' => 'required|numeric|gt:0',
        ]);

        $venta = $svc->registrar($r->user(), $d['id_cliente'] ?? null, $d['items'], (float) ($d['descuento'] ?? 0));
        return response()->json($venta, 201);
    }
}
