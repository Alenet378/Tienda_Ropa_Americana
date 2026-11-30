<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Talla;

class TallaController extends Controller
{
    public function index()
    {
        $tallas = Talla::orderBy('grupo_talla_id')->orderBy('orden')->get();

        return view('admin.tallas.index', compact('tallas'));
    }
}