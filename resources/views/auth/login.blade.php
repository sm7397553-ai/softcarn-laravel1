@extends('layouts.guest')
@section('title', 'Iniciar sesión')
@section('content')
  <h1>Iniciar sesión</h1>
  <p class="subtitle">Accede al sistema de gestión</p>
  <form method="POST" action="{{ url('/login') }}">
    @csrf
    <div class="form-group">
      <label for="documento">Documento</label>
      <input type="text" id="documento" name="documento" value="{{ old('documento') }}" required inputmode="numeric" placeholder="Ej: 1001001001" autocomplete="username">
    </div>
    <div class="form-group">
      <label for="password">Contraseña</label>
      <input type="password" id="password" name="password" required autocomplete="current-password">
    </div>
    <button type="submit" class="btn btn-primary">Entrar</button>
  </form>
  <div class="auth-links">
    <a href="{{ route('recuperar') }}">¿Olvidaste tu contraseña?</a><br><br>
    ¿No tienes cuenta? <a href="{{ route('registro') }}">Regístrate</a>
  </div>
  <div class="demo-box"><strong>Demo:</strong><br>Administrador: 1001001001 / Admin123<br>Cajero: 1002002002 / Cajero123</div>
@endsection
