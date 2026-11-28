<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title') — SoftCarn Salsamentaria</title>
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
  <header class="navbar">
    <a class="brand" href="{{ route('inicio') }}"><span class="icon">🥩</span> SoftCarn</a>
    <nav>
      <a class="nav-link" href="{{ route('login') }}">Iniciar sesión</a>
      <a class="nav-link" href="{{ route('registro') }}">Registrarse</a>
    </nav>
  </header>
  <div class="auth-wrapper">
    <div class="auth-card">
      @yield('content')
    </div>
  </div>
  <script>
    @if(session('ok'))
      Swal.fire({icon:'success',title:@json(session('ok')),confirmButtonColor:'#9B1B1B'});
    @endif
    @if($errors->any())
      Swal.fire({icon:'error',title:'Revisa los datos',html:@json(implode('<br>', array_map('e', $errors->all()))),confirmButtonColor:'#9B1B1B'});
    @endif
  </script>
</body>
</html>
