<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Condicion;

class CondicionController extends Controller
{
    public function index()
    {
        $condiciones = Condicion::orderBy('id')->get();

        return view('admin.condiciones.index', compact('condiciones'));
    }
}