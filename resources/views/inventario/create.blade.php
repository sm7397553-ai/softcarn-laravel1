@extends('layouts.app')
@section('title', 'Entrada de inventario')
@section('content')
<div class="panel"><form method="POST" action="{{ route('inventario.store') }}">@csrf
  <div class="form-group"><label>Producto</label><select name="id_producto" required>
    @foreach($productos as $p)<option value="{{ $p->id_producto }}" @selected(old('id_producto') == $p->id_producto)>{{ $p->nombre }} ({{ $p->tipoMedida->nombre }}) · stock {{ rtrim(rtrim($p->stock_actual, '0'), '.') }}</option>@endforeach</select></div>
  <div class="form-group"><label>Cantidad</label><input type="number" name="cantidad" step="0.001" min="0.001" value="{{ old('cantidad') }}" required></div>
  <div class="form-group"><label>Fecha de vencimiento</label><input type="date" name="fecha_vencimiento" min="{{ now()->toDateString() }}" value="{{ old('fecha_vencimiento') }}" required></div>
  <div class="form-group"><label>Observación</label><input name="observacion" maxlength="150" value="{{ old('observacion') }}"></div>
  <button class="btn btn-primary">Registrar entrada</button>
</form></div>
@endsection
