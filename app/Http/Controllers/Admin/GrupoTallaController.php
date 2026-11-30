<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GrupoTalla;

class GrupoTallaController extends Controller
{
    public function index()
    {
        $gruposTalla = GrupoTalla::orderBy('id')->get();

        return view('admin.grupos-talla.index', compact('gruposTalla'));
    }
}