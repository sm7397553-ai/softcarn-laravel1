@extends('layouts.app')
@section('title', 'Clientes')
@section('content')
<div class="panel"><h2>Registrar cliente (facturación)</h2>
  <form method="POST" action="{{ route('clientes.store') }}" class="row">@csrf
    @include('clientes._campos')
    <div class="form-group"><label>&nbsp;</label><button class="btn btn-primary">Registrar</button></div>
  </form></div>
<div class="panel"><h2>Listado</h2>
  <form method="GET" class="row no-print"><div class="form-group"><label>Buscar</label><input name="q" value="{{ request('q') }}" placeholder="Nombre o documento"></div>
    <div class="form-group"><label>&nbsp;</label><button class="btn btn-secondary">Buscar</button></div></form>
  <div style="overflow-x:auto"><table class="data-table"><thead><tr><th>Documento</th><th>Nombre</th><th>Teléfono</th><th>Correo</th><th>Dirección</th><th></th></tr></thead><tbody>
  @forelse($clientes as $c)
    <tr><td>{{ $c->documento }}</td><td>{{ $c->nombre }}</td><td>{{ $c->telefono }}</td><td>{{ $c->email }}</td><td>{{ $c->direccion }}</td>
    <td class="actions"><a class="btn-sm gris" href="{{ route('clientes.edit', $c) }}">Editar</a>
      <form method="POST" action="{{ route('clientes.destroy', $c) }}" data-confirm="¿Eliminar el cliente?">@csrf @method('DELETE')<button class="btn-sm">Eliminar</button></form></td></tr>
  @empty<tr><td colspan="6" style="text-align:center">Sin clientes</td></tr>
  @endforelse
  </tbody></table></div></div>
@endsection
