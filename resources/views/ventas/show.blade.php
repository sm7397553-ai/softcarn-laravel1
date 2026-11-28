@extends('layouts.app')
@section('title', 'Factura ' . $venta->numero_factura)
@section('content')
<div class="panel">
  <p><b>Fecha:</b> {{ $venta->fecha->format('d/m/Y') }} {{ substr($venta->hora, 0, 5) }} &nbsp; <b>Cajero:</b> {{ $venta->usuario->nombres }}</p>
  <p><b>Cliente:</b> {{ $venta->cliente->nombre ?? 'Cliente ocasional' }} @if($venta->cliente?->documento)(Doc. {{ $venta->cliente->documento }})@endif</p>
  <div style="overflow-x:auto"><table class="data-table"><thead><tr><th>Producto</th><th>Cantidad</th><th>Precio unit.</th><th>Subtotal</th></tr></thead><tbody>
  @foreach($venta->detalles as $d)
    <tr><td>{{ $d->producto->nombre }}</td><td>{{ rtrim(rtrim($d->cantidad, '0'), '.') }} {{ $d->producto->tipoMedida->nombre }}</td>
      <td>${{ number_format($d->precio_unitario, 0, ',', '.') }}</td><td>${{ number_format($d->subtotal, 0, ',', '.') }}</td></tr>
  @endforeach
  </tbody></table></div>
  <p style="text-align:right;margin-top:1rem">Subtotal: ${{ number_format($venta->subtotal, 0, ',', '.') }}<br>
    Descuento: -${{ number_format($venta->descuento, 0, ',', '.') }}<br>
    IVA (19%): ${{ number_format($venta->iva, 0, ',', '.') }}<br>
    <b style="font-size:1.2rem">TOTAL: ${{ number_format($venta->total, 0, ',', '.') }}</b></p>
  <p class="no-print"><button class="btn-sm" onclick="window.print()">🖨️ Imprimir</button> <a class="btn-sm gris" href="{{ route('ventas.index') }}">Volver</a></p>
</div>
@endsection
