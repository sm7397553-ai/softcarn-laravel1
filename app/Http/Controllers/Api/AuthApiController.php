<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthApiController extends Controller
{
    /** POST /api/login {documento, password, device_name?} → token Bearer */
    public function login(Request $r)
    {
        $d = $r->validate(['documento' => 'required|string', 'password' => 'required|string', 'device_name' => 'nullable|string|max:60']);
        $u = User::where('documento', $d['documento'])->first();

        if (! $u || ! Hash::check($d['password'], $u->password) || $u->estado !== 'activo') {
            return response()->json(['message' => 'Credenciales inválidas o cuenta inactiva.'], 401);
        }

        return response()->json([
            'token' => $u->createToken($d['device_name'] ?? 'movil')->plainTextToken,
            'user' => ['id' => $u->id_usuario, 'nombres' => $u->nombres, 'rol' => $u->rol],
        ]);
    }

    public function logout(Request $r)
    {
        $r->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Sesión cerrada.']);
    }

    public function me(Request $r)
    {
        $u = $r->user();
        return response()->json(['id' => $u->id_usuario, 'nombres' => $u->nombres, 'documento' => $u->documento, 'rol' => $u->rol]);
    }
}
