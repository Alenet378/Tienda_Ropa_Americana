<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Prenda;

class PrendaController extends Controller
{
    public function index()
    {
        $prendas = Prenda::orderByDesc('id')->get();

        return view('admin.prendas.index', compact('prendas'));
    }
}