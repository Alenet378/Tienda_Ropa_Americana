<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GrupoTalla;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GrupoTallaController extends Controller
{
    public function index()
    {
        $gruposTalla = GrupoTalla::orderBy('nombre')->get();
        return view('admin.grupos-talla.index', compact('gruposTalla'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:100', 'unique:grupos_talla,nombre'],
        ], ['nombre.unique' => 'Ese grupo de talla ya existe.']);

        GrupoTalla::create($validated);
        return redirect()->route('admin.grupos-talla.index')->with('success', 'Grupo de talla registrado.');
    }

    public function update(Request $request, GrupoTalla $grupoTalla)
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:100', Rule::unique('grupos_talla', 'nombre')->ignore($grupoTalla->id)],
        ], ['nombre.unique' => 'Ese grupo de talla ya existe.']);

        $grupoTalla->update($validated);
        return redirect()->route('admin.grupos-talla.index')->with('success', 'Grupo de talla actualizado.');
    }

    public function destroy(GrupoTalla $grupoTalla)
    {
        try {
            $grupoTalla->delete();
            return redirect()->route('admin.grupos-talla.index')->with('success', 'Grupo de talla eliminado.');
        } catch (QueryException $e) {
            return redirect()->route('admin.grupos-talla.index')->with('error', 'No se puede eliminar: tiene tallas o tipos de prenda asociados.');
        }
    }
}