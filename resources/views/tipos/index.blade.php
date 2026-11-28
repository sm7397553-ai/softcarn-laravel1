@extends('layouts.app')
@section('title', 'Tipos de medida')
@section('content')
<div class="panel"><h2>Nuevo tipo de medida</h2>
  <form method="POST" action="{{ route('tipos-medida.store') }}" class="row">@csrf
    <div class="form-group"><label>Nombre</label><input name="nombre" required maxlength="30"></div>
    <div class="form-group"><label>&nbsp;</label><button class="btn btn-primary">Crear</button></div>
  </form></div>
<div class="panel"><h2>Listado</h2>
  <table class="data-table"><thead><tr><th>Nombre</th><th>Productos</th><th></th></tr></thead><tbody>
  @foreach($tipos as $t)
    <tr><td>{{ $t->nombre }}</td><td>{{ $t->productos_count }}</td>
    <td class="actions"><a class="btn-sm gris" href="{{ route('tipos-medida.edit', $t) }}">Editar</a>
      <form method="POST" action="{{ route('tipos-medida.destroy', $t) }}" data-confirm="¿Eliminar el tipo de medida?">@csrf @method('DELETE')<button class="btn-sm">Eliminar</button></form></td></tr>
  @endforeach
  </tbody></table></div>
@endsection
