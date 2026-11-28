<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Producto;
use App\Models\Venta;
use App\Services\VentaService;
use Illuminate\Http\Request;

class VentaController extends Controller
{
    public function index(Request $r)
    {
        $q = Venta::with(['usuario', 'cliente'])->withCount('detalles')->orderByDesc('id_venta');
        // El cajero solo ve sus propias ventas
        if (! $r->user()->esAdministrador()) {
            $q->where('id_usuario', $r->user()->id_usuario);
        }
        if ($r->filled('desde')) {
            $q->whereDate('fecha', '>=', $r->desde);
        }
        if ($r->filled('hasta')) {
            $q->whereDate('fecha', '<=', $r->hasta);
        }
        return view('ventas.index', ['ventas' => $q->limit(200)->get()]);
    }

    public function create()
    {
        return view('ventas.create', [
            'productos' => Producto::with('tipoMedida')->where('stock_actual', '>', 0)->orderBy('nombre')->get(),
            'clientes' => Cliente::orderBy('nombre')->get(),
            'iva' => VentaService::IVA,
        ]);
    }

    public function store(Request $r, VentaService $svc)
    {
        $d = $r->validate([
            'id_cliente' => ['nullable', 'exists:cliente,id_cliente'],
            'descuento' => ['nullable', 'numeric', 'min:0'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id_producto' => ['required', 'exists:producto,id_producto'],
            'items.*.cantidad' => ['required', 'numeric', 'gt:0'],
        ], ['items.required' => 'Agrega al menos un producto a la venta.']);

        $venta = $svc->registrar($r->user(), $d['id_cliente'] ?? null, $d['items'], (float) ($d['descuento'] ?? 0));

        return redirect()->route('ventas.show', $venta)->with('ok', "Venta {$venta->numero_factura} registrada.");
    }

    public function show(Request $r, Venta $venta)
    {
        if (! $r->user()->esAdministrador() && $venta->id_usuario !== $r->user()->id_usuario) {
            abort(403, 'Solo puedes ver tus propias ventas.');
        }
        $venta->load(['detalles.producto.tipoMedida', 'cliente', 'usuario']);
        return view('ventas.show', compact('venta'));
    }
}
