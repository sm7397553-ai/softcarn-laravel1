<?php

namespace App\Http\Controllers;

use App\Models\Inventario;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventarioController extends Controller
{
    /** Historial de movimientos (Administrador). */
    public function index(Request $r)
    {
        $q = Inventario::with(['producto.tipoMedida', 'usuario'])->orderByDesc('id_inventario');
        if ($r->filled('producto')) {
            $q->where('id_producto', $r->producto);
        }
        if ($r->filled('tipo')) {
            $q->where('tipo_movimiento', $r->tipo);
        }
        return view('inventario.index', [
            'movs' => $q->limit(300)->get(),
            'productos' => Producto::orderBy('nombre')->get(),
        ]);
    }

    public function create()
    {
        return view('inventario.create', ['productos' => Producto::with('tipoMedida')->orderBy('nombre')->get()]);
    }

    /** Entrada de inventario: guarda el movimiento con vencimiento y suma al stock. */
    public function store(Request $r)
    {
        $d = $r->validate([
            'id_producto' => ['required', 'exists:producto,id_producto'],
            'cantidad' => ['required', 'numeric', 'gt:0', 'max:999999'],
            'fecha_vencimiento' => ['required', 'date', 'after_or_equal:today'],
            'observacion' => ['nullable', 'string', 'max:150'],
        ], ['fecha_vencimiento.after_or_equal' => 'La fecha de vencimiento no puede ser anterior a hoy.']);

        DB::transaction(function () use ($d, $r) {
            Inventario::create($d + [
                'id_usuario' => $r->user()->id_usuario,
                'tipo_movimiento' => 'entrada',
                'fecha_movimiento' => now(),
            ]);
            Producto::whereKey($d['id_producto'])->increment('stock_actual', $d['cantidad']);
        });

        return redirect()->route('inventario.create')->with('ok', 'Entrada registrada y stock actualizado.');
    }
}
