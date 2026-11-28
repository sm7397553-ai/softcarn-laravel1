<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    private function reglas(): array
    {
        return [
            'documento' => ['nullable', 'regex:/^\d{5,15}$/'],
            'nombre' => ['required', 'string', 'min:3', 'max:80'],
            'telefono' => ['nullable', 'regex:/^\d{7,15}$/'],
            'email' => ['nullable', 'email', 'max:100'],
            'direccion' => ['nullable', 'string', 'max:120'],
        ];
    }

    public function index(Request $r)
    {
        $q = Cliente::orderBy('nombre');
        if ($r->filled('q')) {
            $q->where(fn ($w) => $w->where('nombre', 'like', "%{$r->q}%")->orWhere('documento', 'like', "%{$r->q}%"));
        }
        return view('clientes.index', ['clientes' => $q->get()]);
    }

    public function store(Request $r)
    {
        Cliente::create($r->validate($this->reglas()));
        return back()->with('ok', 'Cliente registrado.');
    }

    public function edit(Cliente $cliente)
    {
        return view('clientes.edit', compact('cliente'));
    }

    public function update(Request $r, Cliente $cliente)
    {
        $cliente->update($r->validate($this->reglas()));
        return redirect()->route('clientes.index')->with('ok', 'Cliente actualizado.');
    }

    public function destroy(Cliente $cliente)
    {
        if ($cliente->ventas()->exists()) {
            return back()->with('error', 'Tiene ventas asociadas; no se puede eliminar.');
        }
        $cliente->delete();
        return back()->with('ok', 'Cliente eliminado.');
    }
}
