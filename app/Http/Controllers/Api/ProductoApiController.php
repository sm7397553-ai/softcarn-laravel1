<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\ProductoController;
use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoApiController extends Controller
{
    private function reglas(): array
    {
        return [
            'nombre' => 'required|string|max:80',
            'id_categoria' => 'required|exists:categoria_producto,id_categoria',
            'id_tipo_medida' => 'required|exists:tipo_medida,id_tipo_medida',
            'precio' => 'required|numeric|min:0',
        ];
    }

    public function index(Request $r)
    {
        $q = Producto::with(['categoria:id_categoria,nombre', 'tipoMedida:id_tipo_medida,nombre'])->orderBy('nombre');
        if ($r->filled('q')) {
            $q->where('nombre', 'like', '%' . $r->q . '%');
        }
        if ($r->boolean('con_stock')) {
            $q->where('stock_actual', '>', 0);
        }
        return response()->json($q->get());
    }

    public function show(Producto $producto)
    {
        return response()->json($producto->load('categoria', 'tipoMedida'));
    }

    public function store(Request $r)
    {
        $p = Producto::create($r->validate($this->reglas()) + ['stock_actual' => 0]);
        return response()->json($p->load('categoria', 'tipoMedida'), 201);
    }

    public function update(Request $r, Producto $producto)
    {
        $producto->update($r->validate($this->reglas()));
        return response()->json($producto->load('categoria', 'tipoMedida'));
    }

    public function destroy(Producto $producto)
    {
        if ($producto->detalles()->exists() || $producto->movimientos()->exists()) {
            return response()->json(['message' => 'Tiene ventas o movimientos asociados; no se puede eliminar.'], 409);
        }
        $producto->delete();
        return response()->json(null, 204);
    }

    public function vencer()
    {
        return response()->json(array_map(fn ($f) => [
            'producto' => $f['entrada']->producto->nombre,
            'categoria' => $f['entrada']->producto->categoria->nombre,
            'fecha_vencimiento' => $f['entrada']->fecha_vencimiento->toDateString(),
            'dias_restantes' => $f['dias'],
            'vencido' => $f['dias'] < 0,
        ], ProductoController::proximosAVencer()));
    }
}
