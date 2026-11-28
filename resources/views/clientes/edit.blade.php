@extends('layouts.app')
@section('title', 'Editar cliente')
@section('content')
<div class="panel"><form method="POST" action="{{ route('clientes.update', $cliente) }}">@csrf @method('PUT')
  @include('clientes._campos')
  <button class="btn btn-primary">Guardar</button> <a class="btn-sm gris" href="{{ route('clientes.index') }}">Cancelar</a>
</form></div>
@endsection
