<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fardo;

class FardoController extends Controller
{
    public function index()
    {
        $fardos = Fardo::orderByDesc('id')->get();

        return view('admin.fardos.index', compact('fardos'));
    }
}