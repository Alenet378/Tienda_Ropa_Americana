<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DropSemanal;
use App\Models\Fardo;
use App\Models\Prenda;

class DashboardController extends Controller
{
    public function index()
    {
        $prendas = Prenda::orderByDesc('id')->limit(10)->get();
        $fardos = Fardo::orderByDesc('id')->get();
        $drops = DropSemanal::orderBy('fecha_lanzamiento')->get();
        $totalPrendas = Prenda::count();

        return view('admin.dashboard', compact(
            'prendas',
            'fardos',
            'drops',
            'totalPrendas'
        ));
    }
}