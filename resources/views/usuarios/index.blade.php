@extends('layouts.app')
@section('title', 'Gestionar usuarios')
@section('content')
<div class="panel"><h2>Nuevo usuario</h2>
  <form method="POST" action="{{ route('usuarios.store') }}" class="row">@csrf
    <div class="form-group"><label>Documento</label><input name="documento" required pattern="\d{6,12}" title="6 a 12 dígitos"></div>
    <div class="form-group"><label>Nombres</label><input name="nombres" required minlength="3" maxlength="80"></div>
    <div class="form-group"><label>Correo</label><input type="email" name="email" required></div>
    <div class="form-group">
      <label>Contraseña</label><input type="password" name="password" required minlength="8">
    </div> 
    <button type="button" onclick="mostrarPassword()"> 
    
    <div class="form-group"><label>Rol</label><select name="rol"><option value="cajero">Cajero</option><option value="administrador">Administrador</option></select></div>
    <div class="form-group"><label>&nbsp;</label><button class="btn btn-primary">Crear</button></div>
  </form></div>
<div class="panel"><h2>Usuarios</h2><div style="overflow-x:auto"><table class="data-table"><thead><tr><th>Documento</th><th>Nombres</th><th>Correo</th><th>Rol</th><th>Estado</th><th></th></tr></thead><tbody>
@foreach($usuarios as $u)
  <tr><td>{{ $u->documento }}</td><td>{{ $u->nombres }}</td><td>{{ $u->email }}</td>
    <td><span class="badge {{ $u->rol === 'administrador' ? 'badge-admin' : 'badge-cajero' }}">{{ $u->rol }}</span></td><td>{{ $u->estado }}</td>
    <td class="actions"><a class="btn-sm gris" href="{{ route('usuarios.edit', $u) }}">Editar</a>
      <form method="POST" action="{{ route('usuarios.toggle', $u) }}" data-confirm="¿Cambiar el estado del usuario?">@csrf @method('PATCH')
        <button class="btn-sm {{ $u->estado === 'activo' ? '' : 'verde' }}">{{ $u->estado === 'activo' ? 'Inactivar' : 'Activar' }}</button></form></td></tr>
@endforeach
</tbody></table></div></div>
@endsection
