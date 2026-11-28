@extends('layouts.app')
@section('title', 'Productos próximos a vencer')
@section('content')
<div class="panel"><div style="overflow-x:auto"><table class="data-table"><thead><tr><th>Producto</th><th>Categoría</th><th>Vence</th><th>Días</th><th>Alerta (cat.)</th><th>Estado</th></tr></thead><tbody>
@forelse($filas as $f)
  <tr><td>{{ $f['entrada']->producto->nombre }}</td><td>{{ $f['entrada']->producto->categoria->nombre }}</td>
    <td>{{ $f['entrada']->fecha_vencimiento->format('d/m/Y') }}</td><td>{{ $f['dias'] }}</td><td>{{ $f['alerta'] }}</td>
    <td>{!! $f['dias'] < 0 ? '<b style="color:#C62828">Vencido</b>' : '<b style="color:#F9A825">Próximo</b>' !!}</td></tr>
@empty<tr><td colspan="6" style="text-align:center">No hay productos próximos a vencer.</td></tr>
@endforelse
</tbody></table></div></div>
@endsection
