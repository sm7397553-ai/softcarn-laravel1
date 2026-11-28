<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SoftCarn — Sistema de Gestión para Salsamentaria</title>
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body>
  <header class="navbar">
    <a class="brand" href="{{ route('inicio') }}"><span class="icon">🥩</span> SoftCarn</a>
    <nav>
      <a class="nav-link" href="#features">Módulos</a>
      @auth
        <a class="nav-link btn-nav" href="{{ route('dashboard') }}">Ir al panel</a>
      @else
        <a class="nav-link" href="{{ route('login') }}">Iniciar sesión</a>
        <a class="nav-link btn-nav" href="{{ route('registro') }}">Registrarse</a>
      @endauth
    </nav>
  </header>
  <section class="hero"><div class="hero-content">
    <h1>Sistema de Gestión para Salsamentaria</h1>
    <p>Controla inventario, ventas y clientes de forma simple. Categorías configurables, medida por peso o unidad y alertas de vencimiento.</p>
    <div class="hero-actions">
      <a class="btn btn-outline" href="{{ route('registro') }}">Crear cuenta</a>
      <a class="btn btn-secondary" href="{{ route('login') }}">Iniciar sesión</a>
      <a class="btn btn-secondary" href="{{ url('/m/') }}">App móvil</a>
    </div>
  </div></section>
  <section class="features" id="features">
    <div class="feature-card"><div class="icon">📦</div><h3>Inventario</h3><p>Entradas con vencimiento y salidas automáticas por venta.</p></div>
    <div class="feature-card"><div class="icon">🛒</div><h3>Ventas</h3><p>Cálculo automático de subtotal, IVA y total, con factura imprimible.</p></div>
    <div class="feature-card"><div class="icon">👥</div><h3>Clientes</h3><p>Datos de facturación y clasificación por volumen de compra.</p></div>
    <div class="feature-card"><div class="icon">📊</div><h3>Reportes</h3><p>Ventas por periodo, rotación de inventario y exportación a CSV.</p></div>
  </section>
  <footer class="footer">ADSO Ficha 3478080 — Sebastián Morales Matapi — Proyecto formativo SoftCarn</footer>
</body>
</html>
