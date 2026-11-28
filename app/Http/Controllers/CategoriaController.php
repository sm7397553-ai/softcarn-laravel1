<?php

namespace App\Http\Controllers;

use App\Models\CategoriaProducto;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoriaController extends Controller
{
    private function reglas(?int $id = null): array
    {
        return [
            'nombre' => ['required', 'string', 'max:50', Rule::unique('categoria_producto', 'nombre')->ignore($id, 'id_categoria')],
            'dias_alerta_vencimiento' => ['required', 'integer', 'min:0', 'max:365'],
        ];
    }

    public function index()
    {
        return view('categorias.index', ['categorias' => CategoriaProducto::withCount('productos')->orderBy('nombre')->get()]);
    }

    public function store(Request $r)
    {
        CategoriaProducto::create($r->validate($this->reglas()));
        return back()->with('ok', 'Categoría creada.');
    }

    public function edit(CategoriaProducto $categoria)
    {
        return view('categorias.edit', compact('categoria'));
    }

    public function update(Request $r, CategoriaProducto $categoria)
    {
        $categoria->update($r->validate($this->reglas($categoria->id_categoria)));
        return redirect()->route('categorias.index')->with('ok', 'Categoría actualizada.');
    }

    public function destroy(CategoriaProducto $categoria)
    {
        if ($categoria->productos()->exists()) {
            return back()->with('error', 'Tiene productos asociados; no se puede eliminar.');
        }
        $categoria->delete();
        return back()->with('ok', 'Categoría eliminada.');
    }
}
