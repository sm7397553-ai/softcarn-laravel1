@extends('layouts.app')
@section('title', 'Productos')
@section('content')
@if(auth()->user()->esAdministrador())
<div class="panel"><h2>Registrar producto</h2>
  <form method="POST" action="{{ route('productos.store') }}" class="row">@csrf
    @include('productos._campos')
    <div class="form-group"><label>&nbsp;</label><button class="btn btn-primary">Registrar</button></div>
  </form></div>
@endif
<div class="panel"><h2>Inventario de productos</h2>
  <form method="GET" class="row no-print">
    <div class="form-group"><label>Buscar</label><input name="q" value="{{ request('q') }}"></div>
    <div class="form-group"><label>Categoría</label><select name="categoria"><option value="">Todas</option>
      @foreach($categorias as $c)<option value="{{ $c->id_categoria }}" @selected(request('categoria') == $c->id_categoria)>{{ $c->nombre }}</option>@endforeach</select></div>
    <div class="form-group"><label>&nbsp;</label><button class="btn btn-secondary">Filtrar</button></div>
  </form>
  <div style="overflow-x:auto"><table class="data-table"><thead><tr><th>Producto</th><th>Categoría</th><th>Medida</th><th>Precio</th><th>Stock</th>@if(auth()->user()->esAdministrador())<th></th>@endif</tr></thead><tbody>
  @forelse($productos as $p)
    <tr><td>{{ $p->nombre }}</td><td>{{ $p->categoria->nombre }}</td><td>{{ $p->tipoMedida->nombre }}</td>
      <td>${{ number_format($p->precio, 0, ',', '.') }}</td><td>{{ rtrim(rtrim($p->stock_actual, '0'), '.') }}</td>
      @if(auth()->user()->esAdministrador())
      <td class="actions"><a class="btn-sm gris" href="{{ route('productos.edit', $p) }}">Editar</a>
        <form method="POST" action="{{ route('productos.destroy', $p) }}" data-confirm="¿Eliminar el producto?">@csrf @method('DELETE')<button class="btn-sm">Eliminar</button></form></td>
      @endif</tr>
  @empty<tr><td colspan="6" style="text-align:center">Sin productos</td></tr>
  @endforelse
  </tbody></table></div></div>
@endsection
