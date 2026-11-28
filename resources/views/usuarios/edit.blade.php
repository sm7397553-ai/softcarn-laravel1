@extends('layouts.app')
@section('title', 'Editar usuario')
@section('content')
<div class="panel"><form method="POST" action="{{ route('usuarios.update', $usuario) }}">@csrf @method('PUT')
  <div class="form-group"><label>Documento</label><input value="{{ $usuario->documento }}" disabled></div>
  <div class="form-group"><label>Nombres</label><input name="nombres" value="{{ old('nombres', $usuario->nombres) }}" required minlength="3" maxlength="80"></div>
  <div class="form-group"><label>Correo</label><input type="email" name="email" value="{{ old('email', $usuario->email) }}" required></div>
  <div class="form-group"><label>Nueva contraseña (opcional)</label><input type="password" name="password" minlength="8"></div>
  <div class="form-group"><label>Rol</label><select name="rol">
    <option value="cajero" @selected(old('rol', $usuario->rol) === 'cajero')>Cajero</option>
    <option value="administrador" @selected(old('rol', $usuario->rol) === 'administrador')>Administrador</option></select></div>
  <button class="btn btn-primary">Guardar</button> <a class="btn-sm gris" href="{{ route('usuarios.index') }}">Cancelar</a>
</form></div>
@endsection
