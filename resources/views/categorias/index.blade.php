@extends('layouts.app')
@section('title', 'Categorías de producto')
@section('content')
<div class="panel"><h2>Nueva categoría</h2>
  <form method="POST" action="{{ route('categorias.store') }}" class="row">@csrf
    <div class="form-group"><label>Nombre</label><input name="nombre" required maxlength="50"></div>
    <div class="form-group"><label>Días de alerta de vencimiento</label><input type="number" name="dias_alerta_vencimiento" value="7" min="0" max="365" required></div>
    <div class="form-group"><label>&nbsp;</label><button class="btn btn-primary">Crear</button></div>
  </form></div>
<div class="panel"><h2>Listado</h2>
  <table class="data-table"><thead><tr><th>Nombre</th><th>Días alerta</th><th>Productos</th><th></th></tr></thead><tbody>
  @foreach($categorias as $c)
    <tr><td>{{ $c->nombre }}</td><td>{{ $c->dias_alerta_vencimiento }}</td><td>{{ $c->productos_count }}</td>
    <td class="actions"><a class="btn-sm gris" href="{{ route('categorias.edit', $c) }}">Editar</a>
      <form method="POST" action="{{ route('categorias.destroy', $c) }}" data-confirm="¿Eliminar la categoría?">@csrf @method('DELETE')<button class="btn-sm">Eliminar</button></form></td></tr>
  @endforeach
  </tbody></table></div>
@endsection
