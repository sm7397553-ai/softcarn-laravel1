<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Venta;

class DashboardController extends Controller
{
    public function index()
    {
        $hoy = Venta::whereDate('fecha', today())->get();

        return view('dashboard', [
            'ventasHoy' => $hoy->count(),
            'totalHoy' => $hoy->sum('total'),
            'productos' => Producto::count(),
            'vencer' => count(ProductoController::proximosAVencer()),
            'pocoStock' => Producto::with('tipoMedida')->orderBy('stock_actual')->limit(5)->get(),
        ]);
    }
}
