<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TipoPrenda;

class TipoPrendaController extends Controller
{
    public function index()
    {
        $tiposPrenda = TipoPrenda::orderBy('nombre')->get();

        return view('admin.tipos-prenda.index', compact('tiposPrenda'));
    }
}