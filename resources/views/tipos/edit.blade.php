@extends('layouts.app')
@section('title', 'Editar tipo de medida')
@section('content')
<div class="panel"><form method="POST" action="{{ route('tipos-medida.update', $tipo) }}">@csrf @method('PUT')
  <div class="form-group"><label>Nombre</label><input name="nombre" value="{{ old('nombre', $tipo->nombre) }}" required maxlength="30"></div>
  <button class="btn btn-primary">Guardar</button> <a class="btn-sm gris" href="{{ route('tipos-medida.index') }}">Cancelar</a>
</form></div>
@endsection
