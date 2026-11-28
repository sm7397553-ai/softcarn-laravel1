@extends('layouts.app')
@section('title', 'Movimientos de inventario')
@section('content')
<div class="panel">
  <form method="GET" class="row no-print">
    <div class="form-group"><label>Producto</label><select name="producto"><option value="">Todos</option>
      @foreach($productos as $p)<option value="{{ $p->id_producto }}" @selected(request('producto') == $p->id_producto)>{{ $p->nombre }}</option>@endforeach</select></div>
    <div class="form-group"><label>Tipo</label><select name="tipo"><option value="">Todos</option>
      <option value="entrada" @selected(request('tipo') === 'entrada')>Entrada</option><option value="salida" @selected(request('tipo') === 'salida')>Salida</option></select></div>
    <div class="form-group"><label>&nbsp;</label><button class="btn btn-secondary">Filtrar</button></div>
  </form>
  <div style="overflow-x:auto"><table class="data-table"><thead><tr><th>Fecha</th><th>Producto</th><th>Tipo</th><th>Cantidad</th><th>Vence</th><th>Usuario</th><th>Observación</th></tr></thead><tbody>
  @forelse($movs as $m)
    <tr><td>{{ $m->fecha_movimiento->format('d/m/Y H:i') }}</td><td>{{ $m->producto->nombre }}</td><td>{{ $m->tipo_movimiento }}</td>
      <td>{{ rtrim(rtrim($m->cantidad, '0'), '.') }} {{ $m->producto->tipoMedida->nombre }}</td><td>{{ $m->fecha_vencimiento?->format('d/m/Y') ?? '—' }}</td>
      <td>{{ $m->usuario->nombres }}</td><td>{{ $m->observacion }}</td></tr>
  @empty<tr><td colspan="7" style="text-align:center">Sin movimientos</td></tr>
  @endforelse
  </tbody></table></div></div>
@endsection
