<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $r)
    {
        $c = $r->validate([
            'documento' => ['required', 'regex:/^\d{6,12}$/'],
            'password' => ['required', 'string'],
        ], ['documento.regex' => 'El documento debe tener entre 6 y 12 dígitos.']);

        $u = User::where('documento', $c['documento'])->first();

        if ($u && Hash::check($c['password'], $u->password) && $u->estado === 'inactivo') {
            return back()->withErrors(['documento' => 'La cuenta está inactiva.'])->onlyInput('documento');
        }

        if (Auth::attempt(['documento' => $c['documento'], 'password' => $c['password'], 'estado' => 'activo'])) {
            $r->session()->regenerate(); // evita fijación de sesión
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors(['documento' => 'Usuario o contraseña incorrectos.'])->onlyInput('documento');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    /** El registro público solo crea cajeros. */
    public function register(Request $r)
    {
        $d = $r->validate([
            'documento' => ['required', 'regex:/^\d{6,12}$/', 'unique:usuario,documento'],
            'nombres' => ['required', 'string', 'min:3', 'max:80'],
            'email' => ['required', 'email', 'max:100', 'unique:usuario,email'],
            'password' => ['required', 'confirmed', 'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/'],
        ], [
            'documento.regex' => 'Documento inválido (6 a 12 dígitos).',
            'password.regex' => 'Contraseña: mínimo 8 caracteres, 1 mayúscula, 1 minúscula y 1 número.',
        ]);

        $u = User::create($d + ['rol' => 'cajero', 'estado' => 'activo']);
        Auth::login($u);
        $r->session()->regenerate();

        return redirect()->route('dashboard')->with('ok', 'Cuenta creada. ¡Bienvenido!');
    }

    public function showForgot()
    {
        return view('auth.forgot');
    }

    /** Respuesta genérica: no revela si el correo existe (envío real de correo fuera del alcance). */
    public function forgot(Request $r)
    {
        $r->validate(['email' => ['required', 'email']]);
        return back()->with('ok', "Si {$r->email} está registrado, recibirás un enlace de recuperación.");
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect()->route('login')->with('ok', 'Sesión cerrada.');
    }
}
