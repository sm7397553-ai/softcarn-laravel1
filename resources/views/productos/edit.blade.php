@extends('layouts.app')
@section('title', 'Editar producto')
@section('content')
<div class="panel"><form method="POST" action="{{ route('productos.update', $producto) }}">@csrf @method('PUT')
  @include('productos._campos')
  <p class="err">El stock no se edita aquí: se modifica con entradas de inventario y ventas.</p>
  <button class="btn btn-primary">Guardar</button> <a class="btn-sm gris" href="{{ route('productos.index') }}">Cancelar</a>
</form></div>
@endsection
