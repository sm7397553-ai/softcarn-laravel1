<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Panel') — SoftCarn Salsamentaria</title>
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    .actions form{display:inline}
    .btn-sm{background:#9B1B1B;color:#fff;border:0;padding:.4rem .75rem;border-radius:6px;cursor:pointer;font-size:.85rem;margin:.1rem;text-decoration:none;display:inline-block}
    .btn-sm.gris{background:#5C5C5C}.btn-sm.verde{background:#2E4A3E}
    .row{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:1rem}
    .err{color:#C62828;font-size:.85rem}
    .form-group textarea{width:100%;padding:.6rem;border:1px solid var(--border);border-radius:8px}
    @media print{.navbar,.sidebar,.no-print{display:none!important}.main-content{padding:0}}
  </style>
  @stack('head')
</head>
<body>
  <header class="navbar">
    <a class="brand" href="{{ route('dashboard') }}"><span class="icon">🥩</span> SoftCarn</a>
    <nav>
      <form method="POST" action="{{ route('logout') }}" style="display:inline">@csrf
        <button class="nav-link" style="background:none;border:0;color:#fff;cursor:pointer;font-size:1rem">Cerrar sesión</button>
      </form>
    </nav>
  </header>
  @php
    $u = auth()->user();
    $admin = $u->esAdministrador();
    $menu = [
      ['dashboard', '🏠 Inicio', true],
      ['ventas.create', '➕ Nueva venta', !$admin],
      ['inventario.create', '📥 Entrada de inventario', !$admin],
      ['vencer', '⏳ Próximos a vencer', true],
      ['productos.index', '📋 Productos', true],
      ['ventas.index', '🧾 Ventas', true],
      ['categorias.index', '🏷️ Categorías', $admin],
      ['tipos-medida.index', '⚖️ Tipos de medida', $admin],
      ['clientes.index', '👥 Clientes', $admin],
      ['inventario.index', '🔁 Movimientos', $admin],
      ['reportes.index', '📊 Reportes', $admin],
      ['usuarios.index', '🔐 Usuarios', $admin],
    ];
  @endphp
  <div class="dash-layout">
    <aside class="sidebar">
      <div class="user-info"><div class="name">{{ $u->nombres }}</div><div class="role">{{ $u->rol }}</div></div>
      <nav>
        @foreach($menu as [$ruta, $texto, $ver])
          @if($ver)<a href="{{ route($ruta) }}" class="{{ request()->routeIs($ruta) ? 'active' : '' }}">{{ $texto }}</a>@endif
        @endforeach
      </nav>
    </aside>
    <main class="main-content">
      <h1>@yield('title')</h1>
      @yield('content')
    </main>
  </div>

  <script>
    @if(session('ok'))
      Swal.fire({icon:'success',title:@json(session('ok')),timer:2200,showConfirmButton:false});
    @endif
    @if(session('error'))
      Swal.fire({icon:'error',title:'No se pudo',text:@json(session('error')),confirmButtonColor:'#9B1B1B'});
    @endif
    @if($errors->any())
      Swal.fire({icon:'warning',title:'Revisa los datos',html:@json(implode('<br>', array_map('e', $errors->all()))),confirmButtonColor:'#9B1B1B'});
    @endif
    // Confirmación antes de eliminar / cambiar estado
    document.querySelectorAll('form[data-confirm]').forEach(f => f.addEventListener('submit', e => {
      e.preventDefault();
      Swal.fire({title:f.dataset.confirm,icon:'question',showCancelButton:true,confirmButtonColor:'#9B1B1B',confirmButtonText:'Sí',cancelButtonText:'Cancelar'})
        .then(r => r.isConfirmed && f.submit());
    }));
  </script>
  @stack('scripts')
</body>
</html>
