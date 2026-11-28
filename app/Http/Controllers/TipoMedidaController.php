<?php

namespace App\Http\Controllers;

use App\Models\TipoMedida;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TipoMedidaController extends Controller
{
    private function reglas(?int $id = null): array
    {
        return ['nombre' => ['required', 'string', 'max:30', Rule::unique('tipo_medida', 'nombre')->ignore($id, 'id_tipo_medida')]];
    }

    public function index()
    {
        return view('tipos.index', ['tipos' => TipoMedida::withCount('productos')->orderBy('nombre')->get()]);
    }

    public function store(Request $r)
    {
        TipoMedida::create($r->validate($this->reglas()));
        return back()->with('ok', 'Tipo de medida creado.');
    }

    public function edit(TipoMedida $tipos_medida)
    {
        return view('tipos.edit', ['tipo' => $tipos_medida]);
    }

    public function update(Request $r, TipoMedida $tipos_medida)
    {
        $tipos_medida->update($r->validate($this->reglas($tipos_medida->id_tipo_medida)));
        return redirect()->route('tipos-medida.index')->with('ok', 'Tipo de medida actualizado.');
    }

    public function destroy(TipoMedida $tipos_medida)
    {
        if ($tipos_medida->productos()->exists()) {
            return back()->with('error', 'Tiene productos asociados; no se puede eliminar.');
        }
        $tipos_medida->delete();
        return back()->with('ok', 'Tipo de medida eliminado.');
    }
}
