<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Marca;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MarcaController extends Controller
{
    public function index()
    {
        $marcas = Marca::orderBy('nombre')->get();
        return view('admin.marcas.index', compact('marcas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255', 'unique:marcas,nombre'],
        ]);

        Marca::create($validated);

        return redirect()->route('admin.marcas.index')->with('success', 'Marca registrada.');
    }

    public function update(Request $request, Marca $marca)
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255', Rule::unique('marcas', 'nombre')->ignore($marca->id)],
        ]);

        $marca->update($validated);

        return redirect()->route('admin.marcas.index')->with('success', 'Marca actualizada.');
    }

    public function destroy(Marca $marca)
    {
        try {
            $marca->delete();
            return redirect()->route('admin.marcas.index')->with('success', 'Marca eliminada.');
        } catch (QueryException $e) {
            return redirect()->route('admin.marcas.index')->with('error', 'No se puede eliminar: hay prendas con esta marca.');
        }
    }
}