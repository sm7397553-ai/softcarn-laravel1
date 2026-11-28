<?php

namespace App\Http\Controllers;

use App\Models\CategoriaProducto;
use App\Models\Inventario;
use App\Models\Producto;
use App\Models\TipoMedida;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    private function reglas(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:80'],
            'id_categoria' => ['required', 'exists:categoria_producto,id_categoria'],
            'id_tipo_medida' => ['required', 'exists:tipo_medida,id_tipo_medida'],
            'precio' => ['required', 'numeric', 'min:0', 'max:9999999999'],
        ];
    }

    public function index(Request $r)
    {
        $q = Producto::with(['categoria', 'tipoMedida'])->orderBy('nombre');
        if ($r->filled('q')) {
            $q->where('nombre', 'like', '%' . $r->q . '%');
        }
        if ($r->filled('categoria')) {
            $q->where('id_categoria', $r->categoria);
        }

        return view('productos.index', [
            'productos' => $q->get(),
            'categorias' => CategoriaProducto::orderBy('nombre')->get(),
            'tipos' => TipoMedida::orderBy('nombre')->get(),
        ]);
    }

    public function store(Request $r)
    {
        Producto::create($r->validate($this->reglas()) + ['stock_actual' => 0]);
        return back()->with('ok', 'Producto registrado. El stock se carga con una entrada de inventario.');
    }

    public function edit(Producto $producto)
    {
        return view('productos.edit', [
            'producto' => $producto,
            'categorias' => CategoriaProducto::orderBy('nombre')->get(),
            'tipos' => TipoMedida::orderBy('nombre')->get(),
        ]);
    }

    public function update(Request $r, Producto $producto)
    {
        $producto->update($r->validate($this->reglas()));
        return redirect()->route('productos.index')->with('ok', 'Producto actualizado.');
    }

    public function destroy(Producto $producto)
    {
        if ($producto->detalles()->exists() || $producto->movimientos()->exists()) {
            return back()->with('error', 'Tiene ventas o movimientos asociados; no se puede eliminar.');
        }
        $producto->delete();
        return back()->with('ok', 'Producto eliminado.');
    }

    /** Entradas con vencimiento dentro de los días de alerta de su categoría (incluye vencidos). */
    public static function proximosAVencer(): array
    {
        $hoy = Carbon::today();
        $filas = [];

        $entradas = Inventario::with('producto.categoria', 'producto.tipoMedida')
            ->where('tipo_movimiento', 'entrada')
            ->whereNotNull('fecha_vencimiento')
            ->get();

        foreach ($entradas as $e) {
            $dias = (int) $hoy->diffInDays($e->fecha_vencimiento->copy()->startOfDay(), false);
            $alerta = $e->producto->categoria->dias_alerta_vencimiento;
            if ($dias <= $alerta) {
                $filas[] = ['entrada' => $e, 'dias' => $dias, 'alerta' => $alerta];
            }
        }

        usort($filas, fn ($a, $b) => $a['dias'] <=> $b['dias']);
        return $filas;
    }

    public function vencer()
    {
        return view('productos.vencer', ['filas' => self::proximosAVencer()]);
    }
}
