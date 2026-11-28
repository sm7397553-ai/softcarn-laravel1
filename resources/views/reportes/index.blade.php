@extends('layouts.app')
@section('title', 'Reportes')
@section('content')
<div class="panel no-print">
  <form method="GET" class="row">
    <div class="form-group"><label>Desde</label><input type="date" name="desde" value="{{ $desde }}"></div>
    <div class="form-group"><label>Hasta</label><input type="date" name="hasta" value="{{ $hasta }}"></div>
    <div class="form-group"><label>&nbsp;</label><button class="btn btn-secondary">Consultar</button></div>
  </form>
  <a class="btn-sm verde" href="{{ route('reportes.csv', ['desde' => $desde, 'hasta' => $hasta]) }}">⬇ Exportar CSV</a>
  <button class="btn-sm gris" onclick="window.print()">🖨️ Imprimir / PDF</button>
</div>

<div class="cards-grid">
  <div class="stat-card"><div class="label">Ventas en el periodo</div><div class="value">{{ $ventas->count() }}</div></div>
  <div class="stat-card"><div class="label">Total vendido</div><div class="value">${{ number_format($totalPeriodo, 0, ',', '.') }}</div></div>
</div>

<div class="panel"><h2>Ventas por día</h2><table class="data-table"><thead><tr><th>Día</th><th>Ventas</th><th>Total</th></tr></thead><tbody>
@forelse($porDia as $dia => $r)<tr><td>{{ \Carbon\Carbon::parse($dia)->format('d/m/Y') }}</td><td>{{ $r['ventas'] }}</td><td>${{ number_format($r['total'], 0, ',', '.') }}</td></tr>
@empty<tr><td colspan="3" style="text-align:center">Sin ventas en el periodo</td></tr>@endforelse
</tbody></table></div>

<div class="panel"><h2>Clientes según volumen de ventas</h2><table class="data-table"><thead><tr><th>Cliente</th><th>Compras</th><th>Total</th><th>Clasificación</th></tr></thead><tbody>
@forelse($clientes as $c)<tr><td>{{ $c['cliente'] }}</td><td>{{ $c['compras'] }}</td><td>${{ number_format($c['total'], 0, ',', '.') }}</td><td>{{ $c['tipo'] }}</td></tr>
@empty<tr><td colspan="4" style="text-align:center">Sin datos</td></tr>@endforelse
</tbody></table></div>

<div class="panel"><h2>Rotación de inventario</h2><table class="data-table"><thead><tr><th>Producto</th><th>Vendido</th><th>Stock actual</th><th>Rotación</th></tr></thead><tbody>
@forelse($rotacion as $r)<tr><td>{{ $r['producto'] }}</td><td>{{ round($r['vendido'], 3) }} {{ $r['medida'] }}</td><td>{{ round($r['stock'], 3) }}</td><td>{{ number_format($r['rotacion'] * 100, 1) }}%</td></tr>
@empty<tr><td colspan="4" style="text-align:center">Sin datos</td></tr>@endforelse
</tbody></table><p style="font-size:.85rem;color:#5C5C5C">Rotación = vendido ÷ (vendido + stock actual).</p></div>

<div class="panel"><h2>Detalle de facturas</h2><div style="overflow-x:auto"><table class="data-table"><thead><tr><th>Factura</th><th>Fecha</th><th>Cajero</th><th>Cliente</th><th>Subtotal</th><th>Desc.</th><th>IVA</th><th>Total</th></tr></thead><tbody>
@forelse($ventas as $v)<tr><td>{{ $v->numero_factura }}</td><td>{{ $v->fecha->format('d/m/Y') }}</td><td>{{ $v->usuario->nombres }}</td><td>{{ $v->cliente->nombre ?? 'Cliente ocasional' }}</td>
<td>${{ number_format($v->subtotal, 0, ',', '.') }}</td><td>${{ number_format($v->descuento, 0, ',', '.') }}</td><td>${{ number_format($v->iva, 0, ',', '.') }}</td><td>${{ number_format($v->total, 0, ',', '.') }}</td></tr>
@empty<tr><td colspan="8" style="text-align:center">Sin ventas</td></tr>@endforelse
</tbody></table></div></div>
@endsection
