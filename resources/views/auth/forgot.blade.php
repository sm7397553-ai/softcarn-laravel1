@extends('layouts.guest')
@section('title', 'Recuperar contraseña')
@section('content')
  <h1>Recuperar contraseña</h1>
  <p class="subtitle">Te enviaremos un enlace si el correo está registrado</p>
  <form method="POST" action="{{ url('/recuperar') }}">
    @csrf
    <div class="form-group"><label>Correo</label><input type="email" name="email" value="{{ old('email') }}" required></div>
    <button class="btn btn-primary">Enviar enlace</button>
  </form>
  <div class="auth-links"><a href="{{ route('login') }}">Volver a iniciar sesión</a></div>
@endsection
