<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GrupoTalla;
use App\Models\Talla;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class TallaController extends Controller
{
    public function index()
    {
        $tallas = Talla::with('grupoTalla')->orderBy('grupo_talla_id')->orderBy('orden')->get();
        $grupos = GrupoTalla::orderBy('nombre')->get();
        return view('admin.tallas.index', compact('tallas', 'grupos'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'grupo_talla_id' => ['required', 'integer', 'exists:grupos_talla,id'],
            'nombre'         => ['required', 'string', 'max:50'],
            'orden'          => ['required', 'integer', 'min:0'],
        ]);

        Talla::create($validated);
        return redirect()->route('admin.tallas.index')->with('success', 'Talla registrada.');
    }

    public function update(Request $request, Talla $talla)
    {
        $validated = $request->validate([
            'grupo_talla_id' => ['required', 'integer', 'exists:grupos_talla,id'],
            'nombre'         => ['required', 'string', 'max:50'],
            'orden'          => ['required', 'integer', 'min:0'],
        ]);

        $talla->update($validated);
        return redirect()->route('admin.tallas.index')->with('success', 'Talla actualizada.');
    }

    public function destroy(Talla $talla)
    {
        try {
            $talla->delete();
            return redirect()->route('admin.tallas.index')->with('success', 'Talla eliminada.');
        } catch (QueryException $e) {
            return redirect()->route('admin.tallas.index')->with('error', 'No se puede eliminar: hay prendas con esta talla.');
        }
    }
}