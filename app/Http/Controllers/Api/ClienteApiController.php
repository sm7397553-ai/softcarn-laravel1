<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteApiController extends Controller
{
    private function reglas(): array
    {
        return [
            'documento' => 'nullable|digits_between:5,15',
            'nombre' => 'required|string|min:3|max:80',
            'telefono' => 'nullable|digits_between:7,15',
            'email' => 'nullable|email|max:100',
            'direccion' => 'nullable|string|max:120',
        ];
    }

    public function index(Request $r)
    {
        $q = Cliente::orderBy('nombre');
        if ($r->filled('q')) {
            $q->where(fn ($w) => $w->where('nombre', 'like', "%{$r->q}%")->orWhere('documento', 'like', "%{$r->q}%"));
        }
        return response()->json($q->get());
    }

    public function store(Request $r)
    {
        return response()->json(Cliente::create($r->validate($this->reglas())), 201);
    }

    public function update(Request $r, Cliente $cliente)
    {
        $cliente->update($r->validate($this->reglas()));
        return response()->json($cliente);
    }

    public function destroy(Cliente $cliente)
    {
        if ($cliente->ventas()->exists()) {
            return response()->json(['message' => 'Tiene ventas asociadas; no se puede eliminar.'], 409);
        }
        $cliente->delete();
        return response()->json(null, 204);
    }
}
