@extends('layouts.guest')
@section('title', 'Registro')
@section('content')
  <h1>Crear cuenta</h1>
  <p class="subtitle">El registro público crea usuarios con rol Cajero</p>
  <form method="POST" action="{{ url('/registro') }}">
    @csrf
    <div class="form-group"><label>Documento</label>
      <input name="documento" value="{{ old('documento') }}" required inputmode="numeric" pattern="\d{6,12}" title="6 a 12 dígitos"></div>
    <div class="form-group"><label>Nombres</label>
      <input name="nombres" value="{{ old('nombres') }}" required minlength="3" maxlength="80"></div>
    <div class="form-group"><label>Correo</label>
      <input type="email" name="email" value="{{ old('email') }}" required></div>
    <div class="form-group"><label>Contraseña</label>
      <input type="password" name="password" required minlength="8" autocomplete="new-password">
      <div class="hint">Mín. 8 caracteres, 1 mayúscula, 1 minúscula y 1 número</div></div>
    <div class="form-group"><label>Confirmar contraseña</label>
      <input type="password" name="password_confirmation" required autocomplete="new-password"></div>
    <button class="btn btn-primary">Registrarme</button>
  </form>
  <div class="auth-links">¿Ya tienes cuenta? <a href="{{ route('login') }}">Inicia sesión</a></div>
@endsection
