@extends('layouts.app')
@section('title', 'Ventas')
@section('content')
<div class="panel">
  <form method="GET" class="row no-print">
    <div class="form-group"><label>Desde</label><input type="date" name="desde" value="{{ request('desde') }}"></div>
    <div class="form-group"><label>Hasta</label><input type="date" name="hasta" value="{{ request('hasta') }}"></div>
    <div class="form-group"><label>&nbsp;</label><button class="btn btn-secondary">Filtrar</button></div>
  </form>
  <div style="overflow-x:auto"><table class="data-table"><thead><tr><th>Factura</th><th>Fecha</th><th>Cajero</th><th>Cliente</th><th>Ítems</th><th>Total</th><th></th></tr></thead><tbody>
  @forelse($ventas as $v)
    <tr><td>{{ $v->numero_factura }}</td><td>{{ $v->fecha->format('d/m/Y') }} {{ substr($v->hora, 0, 5) }}</td><td>{{ $v->usuario->nombres }}</td>
      <td>{{ $v->cliente->nombre ?? 'Cliente ocasional' }}</td><td>{{ $v->detalles_count }}</td>
      <td>${{ number_format($v->total, 0, ',', '.') }}</td><td><a class="btn-sm gris" href="{{ route('ventas.show', $v) }}">Ver factura</a></td></tr>
  @empty<tr><td colspan="7" style="text-align:center">Sin ventas</td></tr>
  @endforelse
  </tbody></table></div></div>
@endsection
