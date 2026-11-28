@extends('layouts.app')
@section('title', 'Editar categoría')
@section('content')
<div class="panel"><form method="POST" action="{{ route('categorias.update', $categoria) }}">@csrf @method('PUT')
  <div class="form-group"><label>Nombre</label><input name="nombre" value="{{ old('nombre', $categoria->nombre) }}" required maxlength="50"></div>
  <div class="form-group"><label>Días de alerta de vencimiento</label><input type="number" name="dias_alerta_vencimiento" value="{{ old('dias_alerta_vencimiento', $categoria->dias_alerta_vencimiento) }}" min="0" max="365" required></div>
  <button class="btn btn-primary">Guardar</button> <a class="btn-sm gris" href="{{ route('categorias.index') }}">Cancelar</a>
</form></div>
@endsection
