@extends('layouts.app')
@section('title', 'Inicio')
@section('content')
  <div class="cards-grid">
    <div class="stat-card"><div class="label">Ventas de hoy</div><div class="value">{{ $ventasHoy }}</div></div>
    <div class="stat-card"><div class="label">Total de hoy</div><div class="value">${{ number_format($totalHoy, 0, ',', '.') }}</div></div>
    <div class="stat-card"><div class="label">Próximos a vencer</div><div class="value">{{ $vencer }}</div></div>
    <div class="stat-card"><div class="label">Productos</div><div class="value">{{ $productos }}</div></div>
  </div>
  <div class="panel">
    <h2>5 productos con menor stock</h2>
    <table class="data-table"><thead><tr><th>Producto</th><th>Stock</th></tr></thead><tbody>
      @foreach($pocoStock as $p)
        <tr><td>{{ $p->nombre }}</td><td>{{ rtrim(rtrim($p->stock_actual, '0'), '.') }} {{ $p->tipoMedida->nombre }}</td></tr>
      @endforeach
    </tbody></table>
  </div>
@endsection
