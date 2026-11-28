<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UsuarioController extends Controller
{
    private const PASS = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/';

    public function index()
    {
        return view('usuarios.index', ['usuarios' => User::orderBy('nombres')->get()]);
    }

    public function store(Request $r)
    {
        $d = $r->validate([
            'documento' => ['required', 'regex:/^\d{6,12}$/', 'unique:usuario,documento'],
            'nombres' => ['required', 'string', 'min:3', 'max:80'],
            'email' => ['required', 'email', 'max:100', 'unique:usuario,email'],
            'password' => ['required', 'regex:' . self::PASS],
            'rol' => ['required', Rule::in(['administrador', 'cajero'])],
        ], ['password.regex' => 'Contraseña: mínimo 8 caracteres, 1 mayúscula, 1 minúscula y 1 número.']);

        User::create($d + ['estado' => 'activo']);
        return back()->with('ok', 'Usuario creado.');
    }

    public function edit(User $usuario)
    {
        return view('usuarios.edit', compact('usuario'));
    }

    public function update(Request $r, User $usuario)
    {
        $d = $r->validate([
            'nombres' => ['required', 'string', 'min:3', 'max:80'],
            'email' => ['required', 'email', 'max:100', Rule::unique('usuario', 'email')->ignore($usuario->id_usuario, 'id_usuario')],
            'password' => ['nullable', 'regex:' . self::PASS],
            'rol' => ['required', Rule::in(['administrador', 'cajero'])],
        ], ['password.regex' => 'Contraseña: mínimo 8 caracteres, 1 mayúscula, 1 minúscula y 1 número.']);

        if ($d['rol'] !== 'administrador' && $usuario->rol === 'administrador' && $this->ultimoAdmin($usuario)) {
            return back()->with('error', 'Debe existir al menos un Administrador activo.');
        }
        if (empty($d['password'])) {
            unset($d['password']);
        }
        $usuario->update($d);
        return redirect()->route('usuarios.index')->with('ok', 'Usuario actualizado.');
    }

    /** Activa/inactiva (no se borran usuarios: tienen ventas y movimientos asociados). */
    public function toggle(Request $r, User $usuario)
    {
        if ($usuario->estado === 'activo') {
            if ($usuario->id_usuario === $r->user()->id_usuario) {
                return back()->with('error', 'No puedes inactivarte a ti mismo.');
            }
            if ($usuario->rol === 'administrador' && $this->ultimoAdmin($usuario)) {
                return back()->with('error', 'Debe existir al menos un Administrador activo.');
            }
        }
        $usuario->update(['estado' => $usuario->estado === 'activo' ? 'inactivo' : 'activo']);
        return back()->with('ok', 'Estado actualizado.');
    }

    private function ultimoAdmin(User $u): bool
    {
        return User::where('rol', 'administrador')->where('estado', 'activo')
            ->where('id_usuario', '!=', $u->id_usuario)->doesntExist();
    }
}
